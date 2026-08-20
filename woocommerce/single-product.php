<?php
defined('ABSPATH') || exit;

get_header('shop');

global $product;

if (!$product) {
    return;
}
?>

<main class="single-product-page">

    <?php
    get_template_part(
        'woocommerce/single/gallery'
    );

    get_template_part(
        'woocommerce/single/summary'
    );

    get_template_part(
        'woocommerce/single/tabs'
    );

    get_template_part(
        'woocommerce/single/related'
    );

    get_template_part(
        'woocommerce/single/sticky-bar'
    );
    ?>

</main>

<?php
get_footer('shop');