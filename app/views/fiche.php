<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2>Single Product Page</h2>
                    <span>Awesome &amp; Creative HTML CSS layout by TemplateMo</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** Product Area Starts ***** -->
<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="/assets/images/<?= htmlspecialchars($produit["photo"]) ?>" alt="">
                    <img src="/assets/images/single-product-02.jpg" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit["nom"]) ?></h4>
                    <span class="price"><?= (float) $produit["prix"] ?></span>
                    <ul class="stars">

                        <?php
                        $i = 0;
                        while ($i < (int) $produit['note']) { ?>
                            <li><i class="fa fa-star"></i></li>
                            <?php
                            $i++;
                        } ?>

                    </ul>
                    <span><?= htmlspecialchars($produit["description"]) ?></span>
                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        <p>Atoroko anao ty fika ty, tode hita eny am mpivarotra mahazatra anao ihany, de mahazo kaly tena mlaaaay be!</p>
                    </div>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="text" step="1" min="1" max=""
                                    name="quantity" value="1" title="Qty" class="input-text qty text" size="4"
                                    pattern="" inputmode=""><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4>Total: $<b id="total"><?= $produit["prix"] ?></b></h4>
                        <div class="main-border-button"><a href="#">Add To Cart</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    window.addEventListener('load', function () {
        var prix = <?= (float) $produit["prix"] ?>;
        jQuery('.qty').on('change', function () {
            jQuery('#total').text((prix * (parseInt(this.value) || 1)).toFixed(2));
        });
    });
</script>
<!-- ***** Product Area Ends ***** -->