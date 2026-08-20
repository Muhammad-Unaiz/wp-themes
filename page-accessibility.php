<?php
/**
 * Template Name: Accessibility
 *
 * @package Unice_Hair
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<style>
.unice-breadcrumb { background:#fffbf5; border-bottom:1px solid #eee; padding:14px 0; font-size:13px; color:#666; }
.unice-breadcrumb .container { max-width:1440px; margin:0 auto; padding:0 40px; display:flex; align-items:center; gap:0; }
@media(max-width:1024px){ .unice-breadcrumb .container { padding:0 20px; } }
.unice-breadcrumb a { color:#666; text-decoration:none; transition:color .2s; }
.unice-breadcrumb a:hover { color:#e91e8c; }
.unice-breadcrumb .sep { margin:0 12px; color:#ccc; }
.unice-breadcrumb .current { color:#999; }

.page-hero { background:#1a1a1a; position:relative; overflow:hidden; text-align:center; padding:60px 20px; }
.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
.page-hero h1 { font-family:'Rector','Georgia',serif; font-size:42px; font-weight:700; color:#fff; margin:0 0 8px; line-height:1.1; }
.page-hero p { font-size:15px; color:rgba(255,255,255,.6); margin:0; }
@media(max-width:768px){ .page-hero h1 { font-size:30px; } }

.content-section { background:#fffbf5; padding:60px 0 80px; }
.container { max-width:800px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.content-section h2 { font-family:'Rector','Georgia',serif; font-size:24px; font-weight:700; color:#1a1a1a; margin:36px 0 14px; padding-bottom:10px; border-bottom:1px solid #eee; }
.content-section h2:first-of-type { margin-top:0; }
.content-section p, .content-section li { font-size:15px; color:#555; line-height:1.8; }
.content-section ul { padding-left:20px; margin:12px 0; }
.content-section li { margin-bottom:8px; }
.content-section strong { color:#1a1a1a; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Commitment</span>
		<h1>Accessibility Statement</h1>
		<p>Unice Hair is committed to ensuring digital accessibility for all.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Accessibility</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<h2>Our Commitment</h2>
		<p>Unice Hair is dedicated to making our website accessible and user-friendly for everyone. We believe all our customers should be able to easily access our products, services, and information, regardless of ability or technology.</p>

		<h2>Accessibility Features</h2>
		<ul>
			<li><strong>Keyboard Navigation:</strong> Our site is fully navigable using only a keyboard.</li>
			<li><strong>Screen Reader Compatible:</strong> We use semantic HTML and ARIA labels to support screen readers.</li>
			<li><strong>Text Scaling:</strong> Content remains readable when zoomed up to 200%.</li>
			<li><strong>Color Contrast:</strong> We maintain WCAG AA contrast ratios for text readability.</li>
			<li><strong>Alt Text:</strong> All product images include descriptive alternative text.</li>
			<li><strong>Focus Indicators:</strong> Visible focus states help users track their position on the page.</li>
		</ul>

		<h2>Standards We Follow</h2>
		<p>We aim to conform to the Web Content Accessibility Guidelines (WCAG) 2.1 Level AA standards. Our team regularly audits the site to identify and resolve accessibility barriers.</p>

		<h2>Third-Party Content</h2>
		<p>Some pages may contain content from third-party providers (e.g., payment processors, review widgets). While we cannot control their accessibility, we encourage partners who share our commitment to inclusion.</p>

		<h2>Feedback & Assistance</h2>
		<p>If you experience any difficulty accessing content on our site, or if you have suggestions for improvement, please contact us:</p>
		<p><strong>Email:</strong> <a href="mailto:accessibility@unicehair.com" style="color:#e91e8c;">accessibility@unicehair.com</a><br>
		<strong>Phone:</strong> <a href="tel:+18001234567" style="color:#e91e8c;">+1 (800) 123-4567</a></p>
		<p>We take your feedback seriously and will make every reasonable effort to address your concerns.</p>

		<h2>Continuous Improvement</h2>
		<p>Accessibility is an ongoing effort. As technology evolves, so do our practices. We are committed to regular testing, training, and updates to ensure an inclusive experience for all.</p>

	</div>
</section>

<?php get_footer(); ?>