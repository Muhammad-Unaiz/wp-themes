<?php
/**
 * Template Name: Help Center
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
.page-hero::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600&auto=format&fit=crop') center/cover no-repeat; opacity:.1; pointer-events:none; }
.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
.page-hero h1 { font-family:'Rector','Georgia',serif; font-size:48px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:34px; } }

.content-section { background:#fffbf5; padding:60px 0 80px; }
.container { max-width:1440px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.help-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-bottom:48px; }
@media(max-width:900px){ .help-grid { grid-template-columns:1fr; } }

.help-card { background:#fff; border-radius:16px; padding:32px; border:1px solid #eee; text-align:center; transition:transform .2s,box-shadow .2s; text-decoration:none; color:inherit; display:block; }
.help-card:hover { transform:translateY(-4px); box-shadow:0 20px 60px rgba(0,0,0,.08); }
.help-icon { width:56px; height:56px; background:#fff0f6; border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; color:#e91e8c; }
.help-icon svg { width:24px; height:24px; }
.help-card h3 { font-family:'Rector','Georgia',serif; font-size:22px; font-weight:700; color:#1a1a1a; margin:0 0 8px; }
.help-card p { font-size:14px; color:#777; margin:0; line-height:1.5; }

.faq-section { max-width:800px; margin:0 auto; }
.faq-section h2 { font-family:'Rector','Georgia',serif; font-size:28px; font-weight:700; color:#1a1a1a; margin:0 0 24px; text-align:center; }
.faq-item { background:#fff; border-radius:12px; border:1px solid #eee; margin-bottom:12px; overflow:hidden; }
.faq-question { width:100%; display:flex; justify-content:space-between; align-items:center; padding:18px 24px; background:none; border:none; font-size:15px; font-weight:600; color:#1a1a1a; cursor:pointer; text-align:left; font-family:inherit; }
.faq-question .chevron { width:16px; height:16px; transition:transform .2s; flex-shrink:0; color:#999; }
.faq-item.open .chevron { transform:rotate(180deg); color:#e91e8c; }
.faq-answer { display:none; padding:0 24px 18px; font-size:14px; color:#666; line-height:1.7; }
.faq-item.open .faq-answer { display:block; }

.contact-strip { background:#1a1a1a; border-radius:16px; padding:40px; text-align:center; margin-top:48px; }
.contact-strip h3 { font-family:'Rector','Georgia',serif; font-size:28px; font-weight:700; color:#fff; margin:0 0 8px; }
.contact-strip p { font-size:14px; color:rgba(255,255,255,.6); margin:0 0 20px; }
.contact-strip a { display:inline-block; background:#e91e8c; color:#fff; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:1px; padding:12px 28px; border-radius:8px; text-decoration:none; transition:background .2s; }
.contact-strip a:hover { background:#d11a7d; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Support</span>
		<h1>How Can We Help?</h1>
		<p>Find answers, track orders, and get the support you need.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Help Center</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<div class="help-grid">
			<a href="<?php echo esc_url(home_url('/order-tracking')); ?>" class="help-card">
				<div class="help-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
				</div>
				<h3>Order Tracking</h3>
				<p>Track your shipment in real-time.</p>
			</a>
			<a href="<?php echo esc_url(home_url('/shipping-returns')); ?>" class="help-card">
				<div class="help-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
				</div>
				<h3>Delivery & Returns</h3>
				<p>Shipping info and return policies.</p>
			</a>
			<a href="<?php echo esc_url(home_url('/payment-faqs')); ?>" class="help-card">
				<div class="help-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
				</div>
				<h3>Payment FAQs</h3>
				<p>Payment methods and billing help.</p>
			</a>
		</div>

		<div class="faq-section">
			<h2>Frequently Asked Questions</h2>

			<div class="faq-item open">
				<button class="faq-question" type="button">
					How do I track my order?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Once your order ships, you will receive an email with a tracking number. You can also track your order on our <a href="<?php echo esc_url(home_url('/order-tracking')); ?>" style="color:#e91e8c;">Order Tracking</a> page.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					What is your return policy?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">We accept returns within 30 days for unused items in original packaging. Wigs that have been worn or altered are not eligible due to hygiene standards.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How long does shipping take?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Standard shipping takes 5–8 business days. Express shipping delivers within 2–4 business days. International orders may take 10–15 business days.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					Is your hair 100% human hair?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Yes. All Unice Hair products are made from 100% virgin human hair, ethically sourced and cuticle-aligned.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					What payment methods do you accept?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">We accept Visa, Mastercard, Amex, Discover, PayPal, Apple Pay, Google Pay, Klarna, Afterpay, Affirm, Zip, and Sezzle.</div>
			</div>
		</div>

		<div class="contact-strip">
			<h3>Still Need Help?</h3>
			<p>Our support team is available 24/7 to assist you.</p>
			<a href="<?php echo esc_url(home_url('/contact')); ?>">Contact Us</a>
		</div>

	</div>
</section>

<script>
document.querySelectorAll('.faq-question').forEach(function(btn){
	btn.addEventListener('click',function(){
		btn.closest('.faq-item').classList.toggle('open');
	});
});
</script>

<?php get_footer(); ?>