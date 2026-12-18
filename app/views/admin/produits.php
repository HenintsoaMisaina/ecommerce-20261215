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
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Description</th>
                            <th>Note</th>
                            <th>Photo</th>
                            <th>Id Categorie</th>
                            <th>Nom Categorie</th>
                            <th>Modifier</th>
                        </tr>
                        <?php foreach ($produits as $produit) { ?>
                            <?php foreach ($produits as $produit) { ?>
                                <tr>
                                    <td><?= $produit["id"] ?></td>
                                    <td><?= htmlspecialchars($produit["nom"]) ?></td>
                                    <td><?= $produit["prix"] ?></td>
                                    <td><?= htmlspecialchars($produit["description"]) ?></td>
                                    <td><?= $produit["note"] ?></td>
                                    <td><?= htmlspecialchars($produit["photo"]) ?></td>
                                    <td><?= $produit["categorie_id"] ?></td>
                                    <td><?= htmlspecialchars($produit["nom_categorie"]) ?></td>
                                    <td><a href="/admin/produits/<?= $produit["id"] ?>">Modifier</a></td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>