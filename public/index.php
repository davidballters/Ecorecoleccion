<?php

use Illuminate\Http\Request; // <-- ¡Esta línea es la solución!

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is maintenance mode via the "down" command we will
| require this file so that any static should be served by the app
| instead of simply throwing an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader
| for our application. We just need to utilize it! We'll simply require
| it into the script here so we don't have to worry about manual
| loading. We hope you enjoy unleashing your creativity and innovation!
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| We will get the application instance from the bootstrap file. This
| is the mechanism that allows us to render the exception pages and
| works in the same way as the public folder.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Handle The Incoming Request
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request
| through the kernel, and send the associated response back to
| the client's browser allowing them to enjoy the cool content.
|
*/

$response = $app->handle(
    $request = Request::capture()
);

$response->send();

$app->terminate();
