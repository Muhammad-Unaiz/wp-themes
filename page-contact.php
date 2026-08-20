<?php
/**
 * Template Name: Contact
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

	.page-hero { background:#000; position:relative; overflow:hidden; text-align:center; padding:80px 20px; }
	.page-hero::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1600&auto=format&fit=crop') center/cover no-repeat; opacity:.30; pointer-events:none; }
	.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
	.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
	.page-hero h1 { font-family:'Rector',serif; font-size:42px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
	.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
	@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:30px; } }

	.contact-section { background:#fffbf5; padding:60px 0 80px; }
	.container { max-width:1440px; margin:0 auto; padding:0 40px; }
	@media(max-width:1024px){ .container { padding:0 20px; } }

	.contact-grid { display:grid; grid-template-columns:1fr 1.2fr; gap:48px; align-items:start; }
	@media(max-width:900px){ .contact-grid { grid-template-columns:1fr; } }

	.contact-info-card { background:#fff; border-radius:16px; padding:36px; border:1px solid #eee; }
	.contact-info-card h3 { font-family:'Rector',serif; font-size:22px; font-weight:700; color:#1a1a1a; margin:0 0 24px; }
	.info-item { display:flex; align-items:flex-start; gap:16px; margin-bottom:24px; }
	.info-item:last-child { margin-bottom:0; }
	.info-icon { width:44px; height:44px; background:#fff0f6; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#e91e8c; }
	.info-icon svg { width:20px; height:20px; }
	.info-item h4 { font-size:14px; font-weight:700; color:#1a1a1a; margin:0 0 4px; text-transform:uppercase; letter-spacing:1px; }
	.info-item p, .info-item a { font-size:14px; color:#666; line-height:1.6; margin:0; text-decoration:none; }
	.info-item a:hover { color:#e91e8c; }

	.contact-form-card { background:#fff; border-radius:16px; padding:36px; border:1px solid #eee; }
	.contact-form-card h3 { font-family:'Rector',serif; font-size:22px; font-weight:700; color:#1a1a1a; margin:0 0 24px; }
	.form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
	@media(max-width:480px){ .form-row { grid-template-columns:1fr; } }
	.form-group { margin-bottom:16px; }
	.form-group label { display:block; font-size:13px; font-weight:600; color:#1a1a1a; margin-bottom:6px; text-transform:uppercase; letter-spacing:.5px; }
	.form-group input, .form-group textarea, .form-group select {
		width:100%; padding:12px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; color:#333;
		background:#fafafa; transition:border-color .2s, box-shadow .2s;
	}
	.form-group input:focus, .form-group textarea:focus, .form-group select:focus {
		outline:none; border-color:#e91e8c; box-shadow:0 0 0 3px rgba(233,30,140,.08); background:#fff;
	}
	.form-group textarea { min-height:140px; resize:vertical; }
	.btn-submit {
		display:inline-flex; align-items:center; gap:8px; background:#e91e8c; color:#fff;
		font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:1px;
		padding:14px 32px; border-radius:10px; border:none; cursor:pointer; transition:background .2s, transform .2s;
	}
	.btn-submit:hover { background:#d11a7d; transform:translateY(-2px); }

	.map-wrap { margin-top:24px; border-radius:12px; overflow:hidden; border:1px solid #eee; height:280px; }
	.map-wrap iframe { width:100%; height:100%; border:0; filter: grayscale(30%) contrast(1.1); }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Get in Touch</span>
		<h1>We'd Love to Hear From You</h1>
		<p>Have a question about your order, a product, or just want to say hello? Our team is here to help.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Contact Us</span>
	</div>
</div>

<section class="contact-section">
	<div class="container">
		<div class="contact-grid">
			<div class="contact-info-card">
				<h3>Contact Information</h3>

				<div class="info-item">
					<div class="info-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
					</div>
					<div>
						<h4>Email</h4>
						<p><a href="mailto:support@unicehair.com">support@unicehair.com</a></p>
						<p><a href="mailto:wholesale@unicehair.com">wholesale@unicehair.com</a></p>
					</div>
				</div>

				<div class="info-item">
					<div class="info-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
					</div>
					<div>
						<h4>Phone</h4>
						<p><a href="tel:+18001234567">+1 (800) 123-4567</a></p>
						<p style="font-size:12px; color:#999; margin-top:2px;">Mon–Fri, 9am–6pm EST</p>
					</div>
				</div>

				<div class="info-item">
					<div class="info-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
					</div>
					<div>
						<h4>Address</h4>
						<p>123 Beauty Boulevard, Suite 400<br>Los Angeles, CA 90028</p>
					</div>
				</div>

				<div class="info-item">
					<div class="info-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
					</div>
					<div>
						<h4>Business Hours</h4>
						<p>Monday – Friday: 9:00 AM – 6:00 PM<br>Saturday: 10:00 AM – 4:00 PM<br>Sunday: Closed</p>
					</div>
				</div>

				<div class="map-wrap">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.715220363292!2d-118.245320184986!3d34.052234180606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDAzJzA4LjAiTiAxMTjCsDE0JzM1LjIiVw!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
				</div>
			</div>

			<div class="contact-form-card">
				<h3>Send Us a Message</h3>
				<form action="#" method="post">
					<div class="form-row">
						<div class="form-group">
							<label for="fname">First Name</label>
							<input type="text" id="fname" name="fname" placeholder="Jane" required>
						</div>
						<div class="form-group">
							<label for="lname">Last Name</label>
							<input type="text" id="lname" name="lname" placeholder="Doe" required>
						</div>
					</div>
					<div class="form-group">
						<label for="email">Email Address</label>
						<input type="email" id="email" name="email" placeholder="jane@example.com" required>
					</div>
					<div class="form-group">
						<label for="subject">Subject</label>
						<select id="subject" name="subject">
							<option>Order Inquiry</option>
							<option>Product Question</option>
							<option>Return / Exchange</option>
							<option>Wholesale</option>
							<option>Other</option>
						</select>
					</div>
					<div class="form-group">
						<label for="message">Message</label>
						<textarea id="message" name="message" placeholder="How can we help you today?" required></textarea>
					</div>
					<button type="submit" class="btn-submit">Send Message</button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>