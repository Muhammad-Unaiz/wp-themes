<?php
/**
 * The footer for the Unice Hair theme.
 *
 * @package Unice_Hair
 */

// Helper: safe term link
function unice_term_link( $slug, $taxonomy ) {
	$link = get_term_link( $slug, $taxonomy );
	return ( ! is_wp_error( $link ) ) ? $link : home_url( '/' );
}
?>

<!-- ========== FOOTER ========== -->

<div class="footer">
	<div class="footer-grid">
		<div class="footer-col">
			<h5>Help Center</h5>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/help-center/' ) ); ?>">Help Center</a></li>
				<li><a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>">Delivery & Returns</a></li>
				<li><a href="<?php echo esc_url( home_url( '/payment-faqs/' ) ); ?>">Payment FAQs</a></li>
				<li><a href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>">Accessibility</a></li>
			</ul>
		</div>
		<div class="footer-col">
			<h5>Shop By</h5>
			<ul>
				<li><a href="<?php echo esc_url( unice_term_link( 'honey-blonde', 'hair-color' ) ); ?>">Honey Blonde</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( '613-blonde', 'hair-color' ) ); ?>">#613 Blonde</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'body-wave', 'hair-texture' ) ); ?>">Body Wave</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'deep-wave', 'hair-texture' ) ); ?>">Deep Wave</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'bob-cut', 'hairstyle-desing' ) ); ?>">Bob Cut</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'curtain-bangs', 'hairstyle-desing' ) ); ?>">Curtain Bangs</a></li>
			</ul>
		</div>
		<div class="footer-col">
			<h5>Wig Specs</h5>
			<ul>
				<li><a href="<?php echo esc_url( unice_term_link( '5x5-lace-closure', 'lace-size' ) ); ?>">5×5 Lace Closure</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( '6x4-lace-closure', 'lace-size' ) ); ?>">6×4 Lace Closure</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'transparent-lace', 'lace-material' ) ); ?>">Transparent Lace</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'hd-lace', 'lace-material' ) ); ?>">HD Lace</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'secure-everyday-hold', 'hold-level' ) ); ?>">Secure Everyday Hold</a></li>
				<li><a href="<?php echo esc_url( unice_term_link( 'glueless', 'installation-method' ) ); ?>">Glueless</a></li>
			</ul>
		</div>
		<div class="footer-col">
			<h5>Work With Us</h5>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/affiliate/' ) ); ?>">Be Our Affiliate</a></li>
				<li><a href="<?php echo esc_url( home_url( '/brand-ambassador/' ) ); ?>">Be Our Brand Ambassador</a></li>
				<li><a href="<?php echo esc_url( home_url( '/hairstylist/' ) ); ?>">Hairstylist Invitation</a></li>
			</ul>
		</div>
		<div class="footer-col">
			<h5>Our Policies</h5>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">Terms & Conditions</a></li>
				<li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacy</a></li>
				<li><a href="<?php echo esc_url( home_url( '/safety-quality/' ) ); ?>">Safety & Quality</a></li>
			</ul>
			<div class="footer-social" style="margin-top:16px;">
				<a href="https://youtube.com" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a>
				<a href="https://twitter.com" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a>
				<a href="https://facebook.com" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
				<a href="https://instagram.com" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
				<a href="https://pinterest.com" target="_blank" rel="noopener"><i class="fa-brands fa-pinterest-p"></i></a>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="footer-payments">
			<span class="pm pm-visa" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#1a1f71;color:#fff;">VISA</span>
			<span class="pm pm-mc" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#eb001b;color:#fff;">MC</span>
			<span class="pm pm-amex" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#016fd0;color:#fff;">AMEX</span>
			<span class="pm pm-discover" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#ff6000;color:#fff;">DISC</span>
			<span class="pm pm-klarna" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#ffb3c7;color:#1a1a1a;">Klarna</span>
			<span class="pm pm-apple" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#000;color:#fff;">Apple</span>
			<span class="pm pm-afterpay" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#b2fce4;color:#1a3c2f;">Afterpay</span>
			<span class="pm pm-paypal" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#003087;color:#fff;">PayPal</span>
			<span class="pm pm-affirm" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#4a3aff;color:#fff;">affirm</span>
			<span class="pm pm-zip" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#7b68ee;color:#fff;">ZIP</span>
			<span class="pm pm-sezzle" style="height:22px;padding:0 6px;border-radius:3px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;background:#390097;color:#fff;">Sezzle</span>
		</div>
		<div class="footer-legal">
            Company Name: Brazilian Hair<br>
            Company Address: South Africa
        </div>

	</div>
</div>

<button class="back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'Back to top', 'unice-hair' ); ?>">
	<i class="fa fa-chevron-up"></i>
</button>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- MINI CART DRAWER -->
<div class="cart-drawer" id="cartDrawer">
	<div class="cart-drawer-header">
		<h3><?php echo esc_html( sprintf( __( 'Your Cart (%d)', 'unice-hair' ), WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ) ); ?></h3>
		<button id="cartDrawerClose" aria-label="<?php esc_attr_e( 'Close cart', 'unice-hair' ); ?>"><i class="fa fa-times"></i></button>
	</div>
	<div class="cart-drawer-body">
		<?php woocommerce_mini_cart(); ?>
	</div>
</div>
<div class="cart-overlay" id="cartOverlay"></div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.querySelector('.header-search-toggle');
    const searchBox = document.getElementById('headerSearchBox');
    const closeBtn = document.getElementById('headerSearchClose');
    const input = document.getElementById('headerSearchInput');

    if (!toggle || !searchBox) {
        return;
    }

    toggle.addEventListener('click', function () {
        searchBox.classList.toggle('active');

        if (searchBox.classList.contains('active') && input) {
            setTimeout(function () {
                input.focus();
            }, 200);
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            searchBox.classList.remove('active');
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            searchBox.classList.remove('active');
        }
    });

});
</script>
<?php wp_footer(); ?>
</body>
</html>