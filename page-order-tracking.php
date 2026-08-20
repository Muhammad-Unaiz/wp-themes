<?php
/**
 * Template Name: Order Tracking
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
.container { max-width:600px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.track-card { background:#fff; border-radius:16px; padding:40px; border:1px solid #eee; text-align:center; }
.track-icon { width:64px; height:64px; background:#fff0f6; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; color:#e91e8c; }
.track-icon svg { width:28px; height:28px; }
.track-card h2 { font-family:'Rector','Georgia',serif; font-size:28px; font-weight:700; color:#1a1a1a; margin:0 0 8px; }
.track-card > p { font-size:15px; color:#777; margin:0 0 28px; }

.form-group { margin-bottom:20px; text-align:left; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#1a1a1a; margin-bottom:6px; text-transform:uppercase; letter-spacing:.5px; }
.form-group input { width:100%; padding:14px 16px; border:1px solid #ddd; border-radius:10px; font-size:15px; color:#333; background:#fafafa; transition:border-color .2s,box-shadow .2s; }
.form-group input:focus { outline:none; border-color:#e91e8c; box-shadow:0 0 0 3px rgba(233,30,140,.08); background:#fff; }
.btn-submit { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; background:#e91e8c; color:#fff; font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:1px; padding:16px; border-radius:10px; border:none; cursor:pointer; transition:background .2s; }
.btn-submit:hover { background:#d11a7d; }

.help-links { display:flex; justify-content:center; gap:24px; margin-top:24px; }
.help-links a { font-size:14px; color:#666; text-decoration:none; }
.help-links a:hover { color:#e91e8c; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Track</span>
		<h1>Track Your Order</h1>
		<p>Enter your order details to see real-time shipping updates.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container" style="max-width:1440px;">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Order Tracking</span>
	</div>
</div>

<section class="content-section">
	<div class="container">
		<div class="track-card">
			<div class="track-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
			</div>
			<h2>Find Your Package</h2>
			<p>Enter your order number and email address below.</p>

			<form action="#" method="post">
				<div class="form-group">
					<label for="order_number">Order Number</label>
					<input type="text" id="order_number" name="order_number" placeholder="e.g. UN-12345678" required>
				</div>
				<div class="form-group">
					<label for="order_email">Email Address</label>
					<input type="email" id="order_email" name="order_email" placeholder="jane@example.com" required>
				</div>
				<button type="submit" class="btn-submit">Track Order</button>
			</form>

			<div class="help-links">
				<a href="<?php echo esc_url(home_url('/shipping-returns')); ?>">Shipping Info</a>
				<a href="<?php echo esc_url(home_url('/contact')); ?>">Need Help?</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>