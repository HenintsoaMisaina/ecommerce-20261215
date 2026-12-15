<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

$page = function (string $vue, array $donnees) use ($app): void {
	$app->render('partials/header', [], 'header');
	$app->render('partials/footer', [], 'footer');
	$app->render($vue, $donnees, 'contenu');
    $titre = "Hexashop Ecommerce";
	$app->render('layout', ['titre' => $titre]);
};

$router->group('', function(Router $router) use ($app, $page) {

	// Accueil
	$router->get('/', function() use ($page) {
		$page('home', []);
	});

}, [ SecurityHeadersMiddleware::class ]);