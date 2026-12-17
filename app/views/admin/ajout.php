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
            <div class="col-md-9  mx-auto">
                <div class="mt-5">
                    <h2 class="text-center">AJOUT PRODUITS</h2>
                    <form action="#" method="post">
                        <div class="mb-3">
                            <label class="form-label" for="nom">Nom</label>
                            <input class="form-control" type="text" id="nom" name="nom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="prix">Prix</label>
                            <input class="form-control" type="number" step="any" id="prix" name="prix" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Note</label>
                            <select id="note" name="note" class="form-select">
                                <option selected>Choisir</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="categorie" class="form-label">Categorie</label>
                            <select id="categorie" name="categorie" class="form-select">
                                <option selected>Choisir</option>
                                <?php foreach ($categories as $categorie) { ?>
                                    <option value="<?= $categorie['id'] ?>"><?= $categorie['nom'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="text" class="form-control" id="photo" name="photo">
                        </div>
                        <input type="submit" class="btn btn-dark w-25" value="ajouter">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>