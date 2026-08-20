<?php
/**
 * Template Name: Hairstylist Invitation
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

.page-hero { background:#1a1a1a; position:relative; overflow:hidden; text-align:center; padding:80px 20px; }
.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
.page-hero h1 { font-family:'Rector','Georgia',serif; font-size:48px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:34px; } }

.content-section { background:#fffbf5; padding:60px 0 80px; }
.container { max-width:800px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.stylist-intro { text-align:center; margin-bottom:40px; }
.stylist-intro h2 { font-family:'Rector','Georgia',serif; font-size:28px; font-weight:700; color:#1a1a1a; margin:0 0 12px; }
.stylist-intro p { font-size:15px; color:#666; line-height:1.7; max-width:600px; margin:0 auto; }

.benefits-row { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:40px; }
@media(max-width:700px){ .benefits-row { grid-template-columns:1fr; } }

.ben { background:#fff; border-radius:12px; padding:24px; text-align:center; border:1px solid #eee; }
.ben h4 { font-size:15px; font-weight:700; color:#1a1a1a; margin:0 0 6px; }
.ben p { font-size:13px; color:#888; margin:0; }

.form-card { background:#fff; border-radius:16px; padding:36px; border:1px solid #eee; }
.form-card h3 { font-family:'Rector','Georgia',serif; font-size:24px; font-weight:700; color:#1a1a1a; margin:0 0 24px; text-align:center; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
@media(max-width:480px){ .form-row { grid-template-columns:1fr; } }
.form-group { margin-bottom:16px; }
.form-group label { display:block; font-size:12px; font-weight:600; color:#1a1a1a; margin-bottom:6px; text-transform:uppercase; letter-spacing:.5px; }
.form-group input, .form-group textarea { width:100%; padding:12px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; color:#333; background:#fafafa; transition:border-color .2s,box-shadow .2s; }
.form-group input:focus, .form-group textarea:focus { outline:none; border-color:#e91e8c; box-shadow:0 0 0 3px rgba(233,30,140,.08); background:#fff; }
.form-group textarea { min-height:100px; resize:vertical; }
.btn-submit { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; background:#e91e8c; color:#fff; font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:1px; padding:14px; border-radius:10px; border:none; cursor:pointer; transition:background .2s; }
.btn-submit:hover { background:#d11a7d; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Pros</span>
		<h1>Hairstylist Program</h1>
		<p>Exclusive tools, education, and pricing for licensed professionals.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container" style="max-width:1440px;">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Hairstylist Invitation</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<div class="stylist-intro">
			<h2>Created for Stylists, By Stylists</h2>
			<p>Join our professional community and get access to industry-leading products, hands-on training, and a supportive network of top-tier stylists.</p>
		</div>

		<div class="benefits-row">
			<div class="ben">
				<h4>Pro Pricing</h4>
				<p>Up to 40% off retail on all products</p>
			</div>
			<div class="ben">
				<h4>Education</h4>
				<p>Free access to Hair Academy courses</p>
			</div>
			<div class="ben">
				<h4>Certification</h4>
				<p>Become a certified Unice installer</p>
			</div>
		</div>

		<div class="form-card">
			<h3>Request Your Pro Account</h3>
			<form action="#" method="post">
				<div class="form-row">
					<div class="form-group">
						<label>Full Name</label>
						<input type="text" name="name" required>
					</div>
					<div class="form-group">
						<label>Email</label>
						<input type="email" name="email" required>
					</div>
				</div>
				<div class="form-group">
					<label>Salon Name</label>
					<input type="text" name="salon" placeholder="Your Salon LLC">
				</div>
				<div class="form-row">
					<div class="form-group">
						<label>License Number</label>
						<input type="text" name="license" placeholder="State License #" required>
					</div>
					<div class="form-group">
						<label>Years of Experience</label>
						<input type="text" name="experience" placeholder="e.g. 5 years">
					</div>
				</div>
				<div class="form-group">
					<label>Why do you want to join?</label>
					<textarea name="message" placeholder="Tell us about your work and goals..."></textarea>
				</div>
				<button type="submit" class="btn-submit">Submit Application</button>
			</form>
		</div>

	</div>
</section>

<?php get_footer(); ?>