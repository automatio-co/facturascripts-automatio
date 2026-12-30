<?php

namespace FacturaScripts\Plugins\Automatio\Lib;

use FacturaScripts\Core\AppKey;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Automatio\Lib\Automatio\Client;

/**
 * The API key of this installation. It is stored encrypted and never sent to the browser.
 */
class Settings
{
    private const GROUP = 'automatio';
    private const PURPOSE = 'automatio-api-key';

    public static function client(?string $key = null): Client
    {
        return new Client($key ?? self::key(), null, 'facturascripts');
    }

    public static function key(): string
    {
        return AppKey::decrypt(self::PURPOSE, Tools::settings(self::GROUP, 'key', '')) ?? '';
    }

    public static function saveKey(string $key): bool
    {
        $value = $key === '' ? '' : AppKey::encrypt(self::PURPOSE, $key);
        if ($value === null) {
            return false;
        }
        Tools::settingsSet(self::GROUP, 'key', $value);
        return Tools::settingsSave();
    }
}
