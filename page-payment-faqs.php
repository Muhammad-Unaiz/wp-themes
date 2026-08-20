<?php
/**
 * Template Name: Payment FAQs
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

.payment-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:40px; }
@media(max-width:700px){ .payment-grid { grid-template-columns:repeat(2,1fr); } }

.pay-badge { background:#fff; border-radius:10px; padding:16px; text-align:center; border:1px solid #eee; font-size:13px; font-weight:600; color:#1a1a1a; }

.faq-item { background:#fff; border-radius:12px; border:1px solid #eee; margin-bottom:12px; overflow:hidden; }
.faq-question { width:100%; display:flex; justify-content:space-between; align-items:center; padding:18px 24px; background:none; border:none; font-size:15px; font-weight:600; color:#1a1a1a; cursor:pointer; text-align:left; font-family:inherit; }
.faq-question .chevron { width:16px; height:16px; transition:transform .2s; flex-shrink:0; color:#999; }
.faq-item.open .chevron { transform:rotate(180deg); color:#e91e8c; }
.faq-answer { display:none; padding:0 24px 18px; font-size:14px; color:#666; line-height:1.7; }
.faq-item.open .faq-answer { display:block; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Billing</span>
		<h1>Payment FAQs</h1>
		<p>Everything you need to know about payments, security, and financing.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;"> 
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Payment FAQs</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<div class="payment-grid">
			<div class="pay-badge">Visa</div>
			<div class="pay-badge">Mastercard</div>
			<div class="pay-badge">Amex</div>
			<div class="pay-badge">Discover</div>
			<div class="pay-badge">PayPal</div>
			<div class="pay-badge">Apple Pay</div>
			<div class="pay-badge">Google Pay</div>
			<div class="pay-badge">Klarna</div>
		</div>

		<div class="faq-item open">
			<button class="faq-question" type="button">
				Is my payment information secure?
				<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
			</button>
			<div class="faq-answer">Yes. We use 256-bit SSL encryption and PCI-DSS compliant payment processors. Your card details are never stored on our servers.</div>
		</div>

		<div class="faq-item">
			<button class="faq-question" type="button">
				Can I pay in installments?
				<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
			</button>
			<div class="faq-answer">Yes. We offer Buy Now, Pay Later options through Klarna, Afterpay, Affirm, Zip, and Sezzle. Select your preferred option at checkout.</div>
		</div>

		<div class="faq-item">
			<button class="faq-question" type="button">
				When will my card be charged?
				<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
			</button>
			<div class="faq-answer">Your card is charged at the time of purchase. For pre-order items, you may be charged a deposit or the full amount depending on the item.</div>
		</div>

		<div class="faq-item">
			<button class="faq-question" type="button">
				Why was my payment declined?
				<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
			</button>
			<div class="faq-answer">Common reasons include insufficient funds, incorrect billing address, or bank security blocks. Contact your bank or try a different payment method.</div>
		</div>

		<div class="faq-item">
			<button class="faq-question" type="button">
				Do you charge sales tax?
				<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
			</button>
			<div class="faq-answer">Sales tax is applied based on your shipping address and local tax laws. The exact amount will be shown at checkout before you confirm your order.</div>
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