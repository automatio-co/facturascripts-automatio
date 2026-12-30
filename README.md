# Automatio para FacturaScripts

Haz una pregunta a un agente de IA desde la ficha de un cliente o de un proveedor. El agente abre páginas web reales y responde con sus fuentes. ([English below](#english))

![Una pregunta y su respuesta en la ficha de un cliente](docs/respuesta.png)

## Qué hace

El plugin añade la pestaña "Automatio" a la ficha de cada cliente y proveedor, con cuatro botones:

- **Hacer una pregunta.** Por ejemplo: `¿Desde qué fecha es obligatorio VeriFactu para una sociedad limitada?` Una respuesta tarda entre medio minuto y unos minutos. Puedes salir de la página y volver.
- **Escribir un texto.** Di para quién es y qué debe contener. Tú lo copias y lo envías: el plugin no envía nada a nadie.
- **Comprobar un texto.** El agente compara cada afirmación con fuentes públicas.
- **Leer una página.** Pega una dirección y recibe su texto.

"Guardar en la ficha" conserva la respuesta en la ficha, con la fecha y el usuario.

![La respuesta guardada](docs/guardada.png)

## Instalar

Necesitas FacturaScripts 2026.8 o posterior y PHP 8.1 o posterior.

1. Descarga `Automatio.zip` de la [última versión](https://github.com/automatio-co/facturascripts-automatio/releases).
2. Abre Administrador > Plugins, sube el archivo y activa el plugin.
3. Crea una cuenta en https://automatio.ai (gratis para empezar, con 1.000 créditos y sin tarjeta) y [una clave de API](https://automatio.ai/integrations?tab=api-keys). Marca "Agent runs", limita la clave a "Web & SEO" y "Browser" y fija un presupuesto.
4. Abre Administrador > Automatio, pega la clave y guarda. El plugin la comprueba antes de guardarla.

## Qué se envía

Solo el texto que escribes en el cuadro. El botón "Añadir los datos de la empresa" escribe el nombre, la web, la ciudad y el país de la empresa en el cuadro, donde los ves antes de enviarlos; no aparece en las fichas de personas físicas. El texto va a Automatio, un servicio externo ([privacidad](https://automatio.ai/privacy)). La clave se guarda cifrada y nunca llega al navegador.

Cada pregunta gasta créditos de la cuenta de Automatio a la que pertenece la clave. La página muestra cuántos.

Pueden preguntar los usuarios que tienen permiso para modificar la ficha.

## English

The plugin adds the tab "Automatio" to every customer and supplier in FacturaScripts. Ask a question and an AI agent opens real web pages and answers with its sources. It can also write a text, check the statements in a text and read a web page. An answer can be saved with the record.

You need FacturaScripts 2026.8 and PHP 8.1 or newer. Upload `Automatio.zip` from the [latest release](https://github.com/automatio-co/facturascripts-automatio/releases) under Administrator > Plugins, then paste your [Automatio API key](https://automatio.ai/integrations?tab=api-keys) under Administrator > Automatio. The account is free to start with 1,000 credits, no card. Only the text in the box is sent. The key is stored encrypted and never reaches the browser.

## Tests

[CI](.github/workflows/ci.yml) puts the zip in a real FacturaScripts and works it in a real browser.

The folder `Lib/Automatio` holds [automatio-php](https://github.com/automatio-co/automatio-php), the PHP client.

Ayuda / help: support@automatio.ai or an [issue](https://github.com/automatio-co/facturascripts-automatio/issues). Licencia / licence: MIT.
