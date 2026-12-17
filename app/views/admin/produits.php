<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/assets/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="mt-5">
                    <table class="table table-dark">
                        <tr >
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Description</th>
                            <th>Note</th>
                            <th>Photo</th>
                            <th>Id Categorie</th>
                            <th>Nom Categorie</th>
                        </tr>
                        <?php foreach ($produits as $produit) { ?>
                            <tr class="bg-white text-dark">
                                <th><?= $produit["id"] ?></th>
                                <th><?= $produit["nom"] ?></th>
                                <th><?= $produit["prix"] ?></th>
                                <th><?= $produit["description"] ?></th>
                                <th><?= $produit["note"] ?></th>
                                <th><?= $produit["photo"] ?></th>
                                <th><?= $produit["categorie_id"] ?></th>
                                <th><?= $produit["nom_categorie"] ?></th>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>