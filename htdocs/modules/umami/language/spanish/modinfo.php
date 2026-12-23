<?php
$catalog = require dirname(__DIR__, 2) . '/locale/es/modinfo.php';
foreach ($catalog as $key => $value) { defined($key) || define($key, $value); }
unset($catalog, $key, $value);
