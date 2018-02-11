<?php

use Symfony\Component\HttpFoundation\Request;

/** @var \Composer\Autoload\ClassLoader $loader */
if ($_SERVER['SERVER_ADDR'] == '94.152.13.96')
    $loader = require __DIR__.'/../../marcinszylko.pl/vendor/autoload.php';
else
    $loader = require __DIR__.'/../vendor/autoload.php';
if (PHP_VERSION_ID < 70000) {
    if ($_SERVER['SERVER_ADDR'] == '94.152.13.96')
        include_once __DIR__.'/../../marcinszylko.pl/var/bootstrap.php.cache';
    else
        include_once __DIR__.'/../var/bootstrap.php.cache';
}

$kernel = new AppKernel('prod', false);
if (PHP_VERSION_ID < 70000) {
    $kernel->loadClassCache();
}
//$kernel = new AppCache($kernel);

// When using the HttpCache, you need to call the method in your front controller instead of relying on the configuration parameter
//Request::enableHttpMethodParameterOverride();
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
