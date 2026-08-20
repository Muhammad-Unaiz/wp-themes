<?php
/**
 * The header for the Unice Hair theme.
 *
 * @package Unice_Hair
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="profile" href="https://gmpg.org/xfn/11">
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
		<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
		<?php wp_head(); ?>
	</head>
	<body <?php body_class(); ?>>
		<?php wp_body_open(); ?>

		<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'unice-hair' ); ?></a>

		<!-- ========== TOP PROMO BARS ========== -->
		<div class="promo-bars">
			<div class="promo-bar">
				<span>Down To $59 | Glueless Wig <a href="/installation-method/glueless/">Grab Now</a></span>
				<span>Secure Everyday Hold for Every Style <a href="/hold-level/secure-everyday-hold/">Shop Now</a></span>
			</div>
		</div>

		<!-- ========== HEADER ========== -->
		<header class="header">
			<div class="header-left">
				<button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open Menu">
					<i class="fa fa-bars"></i>
				</button>
				<div class="logo">

					<?php 
					if ( has_custom_logo() ) {
						the_custom_logo();
					} 
					?>
				</div>
				<nav class="nav-links">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav-links-list',
						'fallback_cb'    => false,
						'depth'          => 0,
					) );
					?>
				</nav>
			</div>
			<div class="header-right">
				<button
						type="button"
						class="header-search-toggle"
						id="headerSearchToggle"
						aria-label="Search"
						aria-expanded="false"
						aria-controls="headerSearchBox"
						>
					<i class="fa-user fa-solid fa-magnifying-glass header-icon"></i>
				</button>

				<div class="header-search-box" id="headerSearchBox">

					<form
						  action="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
						  method="get"
						  >

						<div class="header-search-inner">

							<input
								   type="search"
								   name="s"
								   id="headerSearchInput"
								   placeholder="Search wigs, bundles, closures..."
								   autocomplete="off"
								   >

							<input
								   type="hidden"
								   name="post_type"
								   value="product"
								   >

							<button
									type="submit"
									aria-label="Search"
									>
								<i class="fa-solid fa-magnifying-glass"></i>
							</button>

							<button
									type="button"
									id="headerSearchClose"
									class="header-search-close"
									aria-label="Close search"
									>
								<i class="fa-solid fa-xmark"></i>
							</button>

						</div>

					</form>

				</div>
				<a href="/my-account/"><i class="fa-regular fa-user header-icon"></i></a>
				<!--         <i class="fa-regular fa-heart header-icon"></i> -->
				<?php unice_header_cart(); ?>
			</div>
		</header>

		<!-- MOBILE NAV PANEL -->
		<div class="mobile-nav-panel" id="mobileNavPanel">
			<div class="mobile-nav-header">
				<span class="logo" style="font-size:20px;">
					<?php 
					if ( has_custom_logo() ) {
						the_custom_logo();
					} 
					?>
				</span>
				<button id="mobileNavClose" aria-label="<?php esc_attr_e( 'Close menu', 'unice-hair' ); ?>"><i class="fa fa-times"></i></button>
			</div>
			<div>
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul>%3$s</ul>',
						'menu_id'        => 'mobile-primary-menu',
					) );
				} else {
					unice_default_menu();
				}
				?>
			</div>
		</div>
		<div class="mobile-overlay" id="mobileOverlay"></div>