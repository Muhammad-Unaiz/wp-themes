<?php
/**
 * Template Name: Safety & Quality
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

.badge-row { display:flex; gap:16px; flex-wrap:wrap; margin:20px 0; }
.quality-badge { background:#fff; border-radius:10px; padding:16px 20px; border:1px solid #eee; font-size:13px; font-weight:700; color:#1a1a1a; display:flex; align-items:center; gap:10px; }
.quality-badge::before { content:''; width:8px; height:8px; background:#e91e8c; border-radius:50%; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Trust</span>
		<h1>Safety & Quality</h1>
		<p>Our promise to deliver only the safest, highest-quality products.</p>
	</div>
</section>

<div class="unice-breadcrumb"  style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Safety & Quality</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<h2>100% Virgin Human Hair</h2>
		<p>Every strand we sell is 100% virgin human hair — never synthetic, never blended. Our hair is ethically sourced and undergoes rigorous inspection before it reaches you.</p>

		<div class="badge-row">
			<div class="quality-badge">No Chemical Processing</div>
			<div class="quality-badge">Cuticle Aligned</div>
			<div class="quality-badge">Tangle-Free Guarantee</div>
			<div class="quality-badge">Shedding Resistant</div>
		</div>

		<h2>Quality Control Process</h2>
		<ul>
			<li><strong>Sourcing:</strong> Hair is collected from single donors to ensure consistency in texture and quality.</li>
			<li><strong>Inspection:</strong> Each bundle is hand-checked for split ends, grey hairs, and lice.</li>
			<li><strong>Washing:</strong> Gently cleansed with purified water and natural conditioners — no harsh chemicals.</li>
			<li><strong>Wefting:</strong> Double-machine wefted for durability and minimal shedding.</li>
			<li><strong>Final Check:</strong> Every product is inspected again before packaging and shipping.</li>
		</ul>

		<h2>Hygiene & Safety Standards</h2>
		<p>Your health and safety are our top priorities. Our manufacturing facilities follow strict hygiene protocols:</p>
		<ul>
			<li>All workers wear protective gear during handling and packaging.</li>
			<li>Products are sealed in tamper-evident packaging.</li>
			<li>Warehouse is climate-controlled to prevent mold or moisture damage.</li>
			<li>Regular third-party audits ensure compliance with international safety standards.</li>
		</ul>

		<h2>Product Testing</h2>
		<p>Before any new product launches, we conduct extensive testing including:</p>
		<ul>
			<li>Heat resistance testing up to 400°F (200°C)</li>
			<li>Color fastness and dye absorption tests</li>
			<li>Wash cycle durability (30+ washes)</li>
			<li>Allergen and irritant screening</li>
		</ul>

		<h2>Certifications</h2>
		<p>Unice Hair products meet or exceed industry standards. We are committed to transparency and continuous improvement in our quality assurance practices.</p>

		<h2>Report a Quality Issue</h2>
		<p>If you ever receive a product that does not meet our standards, please contact us immediately at <a href="mailto:quality@unicehair.com" style="color:#e91e8c;">quality@unicehair.com</a> with photos and your order number. We will replace it at no cost.</p>

	</div>
</section>

<?php get_footer(); ?>