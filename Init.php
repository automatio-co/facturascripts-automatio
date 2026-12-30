<?php

namespace FacturaScripts\Plugins\Automatio;

use FacturaScripts\Core\Template\InitClass;

final class Init extends InitClass
{
    public function init(): void
    {
        $this->loadExtension(new Extension\Controller\EditCliente());
        $this->loadExtension(new Extension\Controller\EditProveedor());
    }

    public function uninstall(): void
    {
        Lib\Settings::saveKey('');
    }

    public function update(): void
    {
    }
}
