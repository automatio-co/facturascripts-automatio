<?php

namespace FacturaScripts\Plugins\Automatio\Extension\Controller;

use Closure;
use FacturaScripts\Plugins\Automatio\Lib\Tab;

/**
 * Adds the tab "Automatio" to this page.
 */
class EditProveedor
{
    public function createViews(): Closure
    {
        return function () {
            Tab::assets();
            $this->addHtmlView(Tab::VIEW, 'Tab/AutomatioTab', 'AutomatioAnswer', 'automatio', 'fa-solid fa-magnifying-glass');
        };
    }

    public function execPreviousAction(): Closure
    {
        return function ($action) {
            if ($action !== Tab::ACTION) {
                return true;
            }
            $token = (string) $this->request->input('multireqtoken', '');
            $allowed = $this->permissions->allowUpdate && $this->multiRequestProtection->validate($token);
            $this->setTemplate(false);
            $this->response->json(Tab::answer($allowed, $this->user->nick, 'Proveedor', (string) $this->request->query('code', ''), $this->request->request->all()));
            return false;
        };
    }

    public function loadData(): Closure
    {
        return function ($viewName, $view) {
            if ($viewName === Tab::VIEW) {
                $view->cursor = Tab::saved('Proveedor', (string) $this->request->query('code', ''));
                $view->count = count($view->cursor);
                $view->settings['automatio'] = Tab::data($this->views[$this->mainTabName()]->model, $this->permissions->allowUpdate);
            }
            return true;
        };
    }
}
