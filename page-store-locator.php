<?php
/**
 * Template Name: Store Locator
 *
 * @package Unice_Hair
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&display=swap');

.unice-breadcrumb { background:#fffbf5; border-bottom:1px solid #eee; padding:14px 0; font-size:13px; color:#666; }
.unice-breadcrumb .container { max-width:1440px; margin:0 auto; padding:0 40px; display:flex; align-items:center; gap:0; }
@media(max-width:1024px){ .unice-breadcrumb .container { padding:0 20px; } }
.unice-breadcrumb a { color:#666; text-decoration:none; transition:color .2s; }
.unice-breadcrumb a:hover { color:#e91e8c; }
.unice-breadcrumb .sep { margin:0 12px; color:#ccc; }
.unice-breadcrumb .current { color:#999; }

.page-hero { background:#1a1a1a; position:relative; overflow:hidden; text-align:center; padding:80px 20px; }
.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
.page-hero h1 { font-family:'Cormorant Garamond','Georgia',serif; font-size:48px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:34px; } }

.content-section { background:#fffbf5; padding:60px 0 80px; }
.container { max-width:1440px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.locator-grid { display:grid; grid-template-columns:360px 1fr; gap:32px; align-items:start; }
@media(max-width:900px){ .locator-grid { grid-template-columns:1fr; } }

.store-list { display:flex; flex-direction:column; gap:16px; }
.store-card { background:#fff; border-radius:12px; padding:24px; border:1px solid #eee; cursor:pointer; transition:border-color .2s; }
.store-card:hover, .store-card.active { border-color:#e91e8c; }
.store-card h4 { font-size:16px; font-weight:700; color:#1a1a1a; margin:0 0 6px; }
.store-card p { font-size:13px; color:#888; margin:0 0 12px; line-height:1.5; }
.store-meta { display:flex; gap:16px; font-size:12px; color:#999; }
.store-meta span { display:flex; align-items:center; gap:4px; }

.map-wrap { background:#f5f5f5; border-radius:16px; overflow:hidden; height:600px; border:1px solid #eee; }
.map-wrap iframe { width:100%; height:100%; border:0; filter:grayscale(20%) contrast(1.05); }
@media(max-width:900px){ .map-wrap { height:400px; } }
</style>

<div class="unice-breadcrumb">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Store Locator</span>
	</div>
</div>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Visit Us</span>
		<h1>Find a Store</h1>
		<p>Experience our products in person at a location near you.</p>
	</div>
</section>

<section class="content-section">
	<div class="container">
		<div class="locator-grid">
			<div class="store-list">
				<div class="store-card active">
					<h4>Unice Hair Los Angeles</h4>
					<p>123 Beauty Boulevard, Suite 400<br>Los Angeles, CA 90028</p>
					<div class="store-meta">
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> Mon–Sat 10am–8pm</span>
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> (800) 123-4567</span>
					</div>
				</div>
				<div class="store-card">
					<h4>Unice Hair New York</h4>
					<p>456 Fashion Avenue, Floor 2<br>New York, NY 10018</p>
					<div class="store-meta">
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> Mon–Sat 10am–8pm</span>
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> (212) 555-0199</span>
					</div>
				</div>
				<div class="store-card">
					<h4>Unice Hair Atlanta</h4>
					<p>789 Peachtree Street NE<br>Atlanta, GA 30308</p>
					<div class="store-meta">
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> Mon–Sat 10am–7pm</span>
						<span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> (404) 555-0134</span>
					</div>
				</div>
			</div>
			<div class="map-wrap">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.715220363292!2d-118.245320184986!3d34.052234180606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDAzJzA4LjAiTiAxMTjCsDE0JzM1LjIiVw!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>