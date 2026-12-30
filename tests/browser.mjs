// Works the plugin in a real FacturaScripts in a real browser. The calls to Automatio end at tests/fake-api.mjs.
//   node browser.mjs [address] [address of the stand-in] ; FacturaScripts with tests/demo.php done, user admin
import assert from "node:assert/strict";
import { mkdirSync } from "node:fs";
import { chromium } from "playwright";

const base = process.argv[2] ?? "http://127.0.0.1:8016";
const api = process.argv[3] ?? "http://127.0.0.1:8099";
mkdirSync("shots", { recursive: true });
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1360, height: 900 }, locale: "es-ES" });
const problems = [];
page.on("pageerror", (e) => problems.push(e.message));
const shot = (name) => page.screenshot({ path: `shots/${name}.png` });
page.on("load", async () => {
  const text = await page.locator("body").innerText().catch(() => "");
  const notice = text.match(/^.*(Deprecated|Warning|Notice|Fatal error)\b.*Automatio.*$/m);
  if (notice) {
    problems.push(notice[0]);
  }
});
const tab = "/EditCliente?code=1&activetab=AutomatioTab";

try {
  await page.goto(`${base}/login`);
  await page.locator("[name=fsNick]").fill("admin");
  await page.locator("[name=fsPassword]").fill("Automatio-demo-1");
  await page.locator("[name=fsPassword]").press("Enter");
  await page.waitForLoadState("networkidle");

  // Without a key the tab says so. A run before this one may have left a key.
  await page.goto(`${base}/AutomatioConfig`);
  const remove = page.getByRole("button", { name: "Quitar la clave" });
  if (await remove.count()) {
    await remove.click();
    await page.getByText("La clave se ha quitado.").first().waitFor();
  }
  await page.goto(base + tab);
  await page.getByText("Falta la clave de API de Automatio.").waitFor();

  // A wrong key is refused, the right one is kept and never sent back.
  await page.goto(`${base}/AutomatioConfig`);
  await page.locator("#automatio-key").fill("wrong-key");
  await page.locator("#automatio-key").press("Enter");
  await page.getByText("Automatio no acepta esta clave de API.").first().waitFor();
  await page.locator("#automatio-key").fill("test-key");
  await page.locator("#automatio-key").press("Enter");
  await page.getByText("La clave funciona y está guardada.").first().waitFor();
  // A fresh load: in debug mode FacturaScripts itself shows what was just posted.
  await page.goto(`${base}/AutomatioConfig`);
  assert.ok(!(await page.content()).includes("test-key"), "the key is in the settings page");
  await shot("settings");

  // Ask with the company's facts.
  await page.goto(base + tab);
  assert.ok(!(await page.content()).includes("test-key"), "the key is in the tab");
  const box = page.locator(".automatio-desk__text");
  await box.fill("¿Qué vende esta empresa? [hostile]");
  await page.getByRole("button", { name: "Añadir los datos de la empresa" }).click();
  assert.match(await box.inputValue(), /Kettle Shop Demo, https:\/\/shop\.example\.com/);
  await page.getByRole("button", { name: "Preguntar", exact: true }).click();
  await page.locator(".automatio-desk__answer").getByText("A heat pump moves heat").waitFor({ timeout: 30000 });
  await shot("answer");
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined);
  assert.equal(await page.locator('.automatio-desk__answer script, .automatio-desk__answer img, .automatio-desk__answer a[href^="javascript"]').count(), 0);

  // Save it on the page of the customer.
  await page.getByRole("button", { name: "Guardar en la ficha" }).click();
  await page.getByRole("link", { name: "Ver la respuesta guardada" }).click();
  await page.locator(".automatio-saved summary").getByText("Heat pumps in short").click();
  await page.locator(".automatio-saved").getByText("It takes heat from the air").waitFor();
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined);
  await shot("saved");

  // The other customer sees nothing of it, and a private person's data is not offered.
  await page.goto(`${base}/EditCliente?code=2&activetab=AutomatioTab`);
  await page.locator(".automatio-desk__text").waitFor();
  assert.equal(await page.locator(".automatio-saved").count(), 0);
  assert.equal(await page.locator(".automatio-take").count(), 0);

  // Read a page beside a supplier.
  await page.goto(`${base}/EditProveedor?code=1&activetab=AutomatioTab`);
  await page.getByRole("button", { name: "Leer una página" }).click();
  await page.locator(".automatio-desk__text").fill("https://example.com/");
  await page.getByRole("button", { name: "Preguntar", exact: true }).click();
  await page.locator(".automatio-desk__answer").getByText("This page is for examples.").waitFor();

  // Calls without a form token, for a task of another customer, or without a session are refused.
  const send = (code, form) => page.evaluate(([url, body]) => fetch(url, { method: "POST", body: new URLSearchParams(body) }).then((r) => r.text()), [`${base}/EditCliente?code=${code}`, form]);
  const token = JSON.parse(await page.locator("[data-automatio-desk]").getAttribute("data-fields")).multireqtoken;
  const intent = "0123456789abcdef0123456789abcdef";
  assert.equal(JSON.parse(await send(1, { action: "automatio", do: "ask", kind: "research", text: "x", intent })).ok, false);
  assert.equal(JSON.parse(await send(1, { action: "automatio", multireqtoken: "x|y", do: "ask", kind: "research", text: "x", intent })).ok, false);
  const mine = JSON.parse(await send(1, { action: "automatio", multireqtoken: token, do: "ask", kind: "research", text: "x", intent }));
  assert.equal(mine.ok, true);
  assert.equal(JSON.parse(await send(1, { action: "automatio", multireqtoken: token, do: "look", ref: mine.ref })).ok, true);
  assert.equal(JSON.parse(await send(2, { action: "automatio", multireqtoken: token, do: "look", ref: mine.ref })).ok, false);
  const before = (await (await fetch(`${api}/calls`)).json()).length;
  const stranger = await fetch(`${base}/EditCliente?code=1`, { method: "POST", body: new URLSearchParams({ action: "automatio", multireqtoken: token, do: "ask", kind: "research", text: "x", intent }) });
  assert.doesNotMatch(await stranger.text(), /"ok":true/);
  assert.equal((await (await fetch(`${api}/calls`)).json()).length, before);

  // Delete the saved answer. Another customer's page cannot do it.
  await page.goto(base + tab);
  const id = await page.locator(".automatio-saved").getAttribute("data-id");
  assert.equal(JSON.parse(await send(2, { action: "automatio", multireqtoken: token, do: "delete", id })).ok, false);
  await page.locator(".automatio-saved summary").click();
  await page.locator(".automatio-delete").click();
  await page.locator(".automatio-saved").waitFor({ state: "detached" });
  await page.reload();
  assert.equal(await page.locator(".automatio-saved").count(), 0);

  // Remove the key.
  await page.goto(`${base}/AutomatioConfig`);
  await remove.click();
  await page.getByText("La clave se ha quitado.").first().waitFor();
  assert.deepEqual(problems, []);
  console.log("The plugin works in FacturaScripts.");
} catch (error) {
  await shot("failed");
  throw error;
} finally {
  await browser.close();
}
