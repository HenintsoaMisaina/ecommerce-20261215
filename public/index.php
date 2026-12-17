<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

use app\models\categories;
use app\models\produits;
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.handle_errors', false);
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});


function page(string $vue, array $donnees, string $titre): void
{
    $modelCategorie = new categories(Flight::db());
    $listeCategories = $modelCategorie->liste_categories();

    Flight::render('partials/header', ['categories' => $listeCategories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}
;

Flight::route('/', function () {
    page('home', [], 'Accueil');
});

Flight::route('/produit/@id:[0-9]+', function ($id) {

    $modelProduit = new produits(Flight::db());
    $produit = $modelProduit->fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', ['produit' => $produit], 'Fiche produit');
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $modelProduits = new produits(Flight::db());
    $produits = $modelProduits->produits_par_categorie($id);
    page('list', ['produits' => $produits], 'Produits');
});
Flight::start();
