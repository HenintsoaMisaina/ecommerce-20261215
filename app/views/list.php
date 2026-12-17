<!-- ***** Products Area Starts ***** -->
<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Our Latest Products</h2>
                    <span>Check out all of our products.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <?php foreach ($produits as $produit) { ?>
                <div class="col-lg-4">
                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="/produit/<?= $produit["id"] ?>"><i class="fa fa-eye"></i></a></li>
                                    <li><a href=""><i class="fa fa-star"></i></a></li>
                                    <li><a href=""><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <img src="/assets/images/<?= $produit['photo'] ?>" alt="image">
                        </div>
                        <div class="down-content">
                            <h4><?= $produit['nom'] ?></h4>
                            <span>$<?= $produit['prix'] ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < $produit['note']; $i++) { ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</section>
<!-- ***** Products Area Ends ***** -->