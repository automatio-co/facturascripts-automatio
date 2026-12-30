<?php
// For PHP's own small server: everything goes through FacturaScripts, files too.
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'] . '/index.php';
