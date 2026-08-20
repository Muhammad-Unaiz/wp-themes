<?php
/**
 * Template Name: Wholesale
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
.container { max-width:1440px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.wholesale-grid { display:grid; grid-template-columns:1fr 1.1fr; gap:48px; align-items:start; }
@media(max-width:900px){ .wholesale-grid { grid-template-columns:1fr; } }

.benefits-list { display:flex; flex-direction:column; gap:20px; }
.benefit-item { display:flex; align-items:flex-start; gap:16px; background:#fff; border-radius:12px; padding:24px; border:1px solid #eee; }
.benefit-icon { width:44px; height:44px; background:#fff0f6; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#e91e8c; }
.benefit-icon svg { width:20px; height:20px; }
.benefit-item h4 { font-size:16px; font-weight:700; color:#1a1a1a; margin:0 0 4px; }
.benefit-item p { font-size:14px; color:#777; margin:0; line-height:1.5; }

.form-card { background:#fff; border-radius:16px; padding:36px; border:1px solid #eee; }
.form-card h3 { font-family:'Rector','Georgia',serif; font-size:24px; font-weight:700; color:#1a1a1a; margin:0 0 24px; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
@media(max-width:480px){ .form-row { grid-template-columns:1fr; } }
.form-group { margin-bottom:16px; }
.form-group label { display:block; font-size:12px; font-weight:600; color:#1a1a1a; margin-bottom:6px; text-transform:uppercase; letter-spacing:.5px; }
.form-group input, .form-group textarea, .form-group select { width:100%; padding:12px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; color:#333; background:#fafafa; transition:border-color .2s,box-shadow .2s; }
.form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline:none; border-color:#e91e8c; box-shadow:0 0 0 3px rgba(233,30,140,.08); background:#fff; }
.form-group textarea { min-height:100px; resize:vertical; }
.btn-submit { display:inline-flex; align-items:center; gap:8px; background:#e91e8c; color:#fff; font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:1px; padding:14px 32px; border-radius:10px; border:none; cursor:pointer; transition:background .2s; }
.btn-submit:hover { background:#d11a7d; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Partners</span>
		<h1>Wholesale Program</h1>
		<p>Partner with Unice Hair and offer premium products to your customers at competitive rates.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Wholesale</span>
	</div>
</div>

<section class="content-section">
	<div class="container">
		<div class="wholesale-grid">
			<div class="benefits-list">
				<div class="benefit-item">
					<div class="benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
					</div>
					<div>
						<h4>Exclusive Pricing</h4>
						<p>Up to 50% off retail prices with tiered volume discounts.</p>
					</div>
				</div>
				<div class="benefit-item">
					<div class="benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
					</div>
					<div>
						<h4>Drop Shipping Available</h4>
						<p>We ship directly to your customers with your branding.</p>
					</div>
				</div>
				<div class="benefit-item">
					<div class="benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>
					</div>
					<div>
						<h4>Dedicated Account Manager</h4>
						<p>Personal support to help grow your business.</p>
					</div>
				</div>
				<div class="benefit-item">
					<div class="benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
					</div>
					<div>
						<h4>No Minimum Order</h4>
						<p>Start small and scale at your own pace.</p>
					</div>
				</div>
			</div>

			<div class="form-card">
				<h3>Apply for a Wholesale Account</h3>
				<form action="#" method="post">
					<div class="form-row">
						<div class="form-group">
							<label>First Name</label>
							<input type="text" name="fname" placeholder="Jane" required>
						</div>
						<div class="form-group">
							<label>Last Name</label>
							<input type="text" name="lname" placeholder="Doe" required>
						</div>
					</div>
					<div class="form-group">
						<label>Business Name</label>
						<input type="text" name="business" placeholder="Your Business LLC" required>
					</div>
					<div class="form-row">
						<div class="form-group">
							<label>Email</label>
							<input type="email" name="email" placeholder="jane@business.com" required>
						</div>
						<div class="form-group">
							<label>Phone</label>
							<input type="tel" name="phone" placeholder="+1 (555) 000-0000">
						</div>
					</div>
					<div class="form-group">
						<label>Business Type</label>
						<select name="type">
							<option>Salon / Beauty Supply</option>
							<option>Online Store</option>
							<option>Hair Stylist</option>
							<option>Other</option>
						</select>
					</div>
					<div class="form-group">
						<label>Message</label>
						<textarea name="message" placeholder="Tell us about your business and goals..."></textarea>
					</div>
					<button type="submit" class="btn-submit">Submit Application</button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>