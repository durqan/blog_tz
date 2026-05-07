<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../autoload.php';

$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/../templates/');
$smarty->setCompileDir(__DIR__ . '/../var/templates_c/');
$smarty->setCacheDir(__DIR__ . '/../var/cache/');
$smarty->setConfigDir(__DIR__ . '/../configs/');

$router = new Router($smarty);

$router->get('/', 'HomeController@index');
$router->get('/category/{id}', 'CategoryController@show');
$router->get('/article/{id}', 'ArticleController@show');

$router->dispatch();
