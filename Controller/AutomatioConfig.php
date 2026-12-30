<?php

namespace FacturaScripts\Plugins\Automatio\Controller;

use FacturaScripts\Core\Template\Controller;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Automatio\Lib\Automatio\AutomatioException;
use FacturaScripts\Plugins\Automatio\Lib\Messages;
use FacturaScripts\Plugins\Automatio\Lib\Settings;

/**
 * The page where an administrator saves the API key. The key is checked first and never shown again.
 */
class AutomatioConfig extends Controller
{
    /** @var bool */
    public $hasKey = false;

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'admin';
        $data['title'] = 'automatio';
        $data['icon'] = 'fa-solid fa-magnifying-glass';
        return $data;
    }

    public function run(): void
    {
        parent::run();
        $action = $this->request()->input('action', '');
        if (in_array($action, ['save', 'remove'], true) && $this->validateFormToken()) {
            if ($this->permissions->allowUpdate) {
                $this->save($action === 'remove' ? '' : trim((string)$this->request()->input('key', '')), $action);
            } else {
                Tools::log()->warning('not-allowed-modify');
            }
        }
        $this->hasKey = Settings::key() !== '';
        $this->view('AutomatioConfig.html.twig');
    }

    private function save(string $key, string $action): void
    {
        if ($action === 'save') {
            if ($key === '') {
                return;
            }
            try {
                Settings::client($key)->key();
            } catch (AutomatioException $e) {
                Tools::log()->error(Messages::translate($e->getMessage()));
                return;
            }
        }
        if (Settings::saveKey($key)) {
            Tools::log()->notice($key === '' ? 'automatio-key-removed' : 'automatio-key-saved');
        } else {
            Tools::log()->error('automatio-key-not-saved');
        }
    }
}
