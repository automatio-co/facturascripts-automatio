<?php
// php demo.php <folder of FacturaScripts>: finishes the setup, switches the plugin on and makes one customer and one supplier.
use FacturaScripts\Core\Kernel;
use FacturaScripts\Core\Plugins;
use FacturaScripts\Core\Tools;

define('FS_FOLDER', realpath($argv[1]));
chdir(FS_FOLDER);
require 'vendor/autoload.php';
require 'config.php';
Kernel::init();
$db = new FacturaScripts\Core\Base\DataBase();
$db->connect();
Plugins::deploy();
// The setup wizard would make these tables.
foreach (['User', 'LogMessage', 'IdentificadorFiscal', 'Provincia', 'Ciudad', 'CodigoPostal'] as $name) {
    $class = 'FacturaScripts\\Core\\Model\\' . $name;
    new $class();
}
if (!Plugins::isEnabled('Automatio') && !Plugins::enable('Automatio')) {
    print_r(Tools::log()::read());
    exit(1);
}
foreach ([['Cliente', 'Kettle Shop Demo', false], ['Cliente', 'Ana Prueba', true], ['Proveedor', 'Hervidores Demo', false]] as [$name, $title, $person]) {
    $class = 'FacturaScripts\\Dinamic\\Model\\' . $name;
    $one = new $class();
    $one->nombre = $one->razonsocial = $title;
    $one->personafisica = $person;
    $one->cifnif = '';
    $one->web = $person ? '' : 'https://shop.example.com';
    echo $name, ' ', $one->save() ? $one->primaryColumnValue() : 'failed ' . json_encode(Tools::log()::read()), PHP_EOL;
}
$db->close();
