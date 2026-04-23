<?php
declare(strict_types=1);

define('ROOT_PATH', __DIR__);

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (str_ends_with($scriptDir, '/public')) {
    $scriptDir = substr($scriptDir, 0, -7);
}
define('BASE_URL', $scriptDir);

require_once ROOT_PATH . '/vendor/autoload.php';

$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

session_start();

use Core\Router;

$router = new Router();

$router->add('GET',  '/',                          'AuthController',         'login');
$router->add('POST', '/',                          'AuthController',         'login');
$router->add('GET',  '/logout',                    'AuthController',         'logout');
$router->add('GET',  '/forgot-password',           'AuthController',         'forgotPassword');
$router->add('POST', '/forgot-password',           'AuthController',         'forgotPassword');

$router->add('GET',  '/dashboard',                 'DashboardController',    'index');

$router->add('GET',  '/admin',                     'AdminController',        'index');
$router->add('GET',  '/admin/samples',             'AdminController',        'samples');
$router->add('GET',  '/admin/export-csv',          'AdminController',        'exportCsv');
$router->add('GET',  '/admin/password-hash',       'AdminController',        'passwordHash');
$router->add('POST', '/admin/password-hash',       'AdminController',        'passwordHash');

$router->add('GET',  '/reports',                   'ReportController',       'index');
$router->add('GET',  '/reports/create',            'ReportController',       'create');
$router->add('POST', '/reports/store',             'ReportController',       'store');
$router->add('GET',  '/reports/admin',             'ReportController',       'adminList');
$router->add('GET',  '/reports/region',            'ReportController',       'regionList');
$router->add('GET',  '/reports/{id}',              'ReportController',       'show');

$router->add('GET',  '/users',                     'UserController',         'index');
$router->add('GET',  '/users/create',              'UserController',         'create');
$router->add('POST', '/users/store',               'UserController',         'store');
$router->add('GET',  '/users/{id}/edit',           'UserController',         'edit');
$router->add('POST', '/users/{id}/update',         'UserController',         'update');
$router->add('POST', '/users/{id}/delete',         'UserController',         'delete');

$router->add('GET',  '/account',                   'UserController',         'account');
$router->add('POST', '/account',                   'UserController',         'account');

$router->add('GET',  '/practitioners',             'PractitionerController', 'index');
$router->add('POST', '/practitioners/store',       'PractitionerController', 'store');
$router->add('POST', '/practitioners/{id}/delete', 'PractitionerController', 'delete');

$router->add('GET',  '/medicaments',               'MedicamentController',   'index');
$router->add('POST', '/medicaments/store',         'MedicamentController',   'store');
$router->add('POST', '/medicaments/{id}/delete',   'MedicamentController',   'delete');

$router->add('GET',  '/resources',                 'ResourceController',     'index');

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
