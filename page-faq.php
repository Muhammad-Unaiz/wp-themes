<?php
/**
 * Template Name: FAQ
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
	.page-hero::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600&auto=format&fit=crop') center/cover no-repeat; opacity:.12; pointer-events:none; }
	.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
	.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
	.page-hero h1 { font-family: 'Rector'; font-size:42px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
	.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
	@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:30px; } }

	.faq-section { background:#fffbf5; padding:60px 0 80px; }
	.container { max-width:900px; margin:0 auto; padding:0 40px; }
	@media(max-width:1024px){ .container { padding:0 20px; } }

	.faq-tabs { display:flex; gap:8px; margin-bottom:40px; flex-wrap:wrap; justify-content:center; }
	.faq-tab {
		padding:10px 20px; border-radius:20px; border:1px solid #ddd; background:#fff;
		font-size:13px; font-weight:600; color:#555; cursor:pointer; transition:all .2s;
	}
	.faq-tab.active { background:#1a1a1a; color:#fff; border-color:#1a1a1a; }
	.faq-tab:hover:not(.active) { border-color:#e91e8c; color:#e91e8c; }

	.faq-group { margin-bottom:40px; }
	.faq-group-title { font-family: 'Rector'; font-size:22px; font-weight:700; color:#1a1a1a; margin:0 0 20px; padding-bottom:12px; border-bottom:2px solid #eee; }

	.faq-item { background:#fff; border-radius:12px; border:1px solid #eee; margin-bottom:12px; overflow:hidden; }
	.faq-question {
		width:100%; display:flex; justify-content:space-between; align-items:center;
		padding:18px 24px; background:none; border:none; font-size:15px; font-weight:600;
		color:#1a1a1a; cursor:pointer; text-align:left;
	}
	.faq-question .chevron { width:16px; height:16px; transition:transform .2s; flex-shrink:0; color:#999; }
	.faq-question .chevron svg { width:100%; height:100%; }
	.faq-item.open .chevron { transform:rotate(180deg); color:#e91e8c; }
	.faq-answer { display:none; padding:0 24px 18px; font-size:14px; color:#666; line-height:1.7; }
	.faq-item.open .faq-answer { display:block; }

	.faq-cta { background:#1a1a1a; border-radius:16px; padding:40px; text-align:center; margin-top:48px; }
	.faq-cta h3 { font-family: 'Rector'; font-size:24px; font-weight:700; color:#fff; margin:0 0 8px; }
	.faq-cta p { font-size:14px; color:rgba(255,255,255,.6); margin:0 0 20px; }
	.faq-cta a {
		display:inline-block; background:#e91e8c; color:#fff; font-size:13px; font-weight:700;
		text-transform:uppercase; letter-spacing:1px; padding:12px 28px; border-radius:8px; text-decoration:none;
		transition:background .2s;
	}
	.faq-cta a:hover { background:#d11a7d; }
</style>

<div class="unice-breadcrumb">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">FAQ</span>
	</div>
</div>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Help Center</span>
		<h1>Frequently Asked Questions</h1>
		<p>Everything you need to know about our products, shipping, and returns.</p>
	</div>
</section>

<section class="faq-section">
	<div class="container">

		<div class="faq-tabs">
			<button class="faq-tab active" data-group="all">All</button>
			<button class="faq-tab" data-group="orders">Orders</button>
			<button class="faq-tab" data-group="shipping">Shipping</button>
			<button class="faq-tab" data-group="returns">Returns</button>
			<button class="faq-tab" data-group="products">Products</button>
		</div>

		<!-- ORDERS -->
		<div class="faq-group" data-group="orders">
			<h3 class="faq-group-title">Orders & Payments</h3>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How do I place an order?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Simply browse our collections, select your desired product, choose the color and length, and click "Add to Cart." When you're ready, proceed to checkout and follow the prompts to complete your purchase.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					Can I modify or cancel my order after placing it?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Orders can be modified or cancelled within 2 hours of placement. Please contact our support team immediately at support@unicehair.com with your order number.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					What payment methods do you accept?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">We accept all major credit cards (Visa, Mastercard, American Express, Discover), PayPal, Apple Pay, Google Pay, and Afterpay for installment payments.</div>
			</div>
		</div>

		<!-- SHIPPING -->
		<div class="faq-group" data-group="shipping">
			<h3 class="faq-group-title">Shipping & Delivery</h3>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How long does shipping take?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Standard shipping takes 5–8 business days. Express shipping delivers within 2–4 business days. International orders may take 10–15 business days depending on customs.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					Do you offer free shipping?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Yes! We offer free standard shipping on all orders over $99 within the United States. Free shipping thresholds vary for international orders.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How can I track my order?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Once your order ships, you will receive an email with a tracking number. You can also track your order by logging into your account and visiting the "My Orders" section.</div>
			</div>
		</div>

		<!-- RETURNS -->
		<div class="faq-group" data-group="returns">
			<h3 class="faq-group-title">Returns & Exchanges</h3>

			<div class="faq-item">
				<button class="faq-question" type="button">
					What is your return policy?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">We accept returns within 30 days of delivery. Items must be unused, in original packaging, and with all tags attached. Wigs that have been worn, washed, or altered are not eligible for return due to hygiene reasons.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How do I start a return?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Contact our support team with your order number to request a return authorization. We will provide a prepaid return label for domestic orders. Refunds are processed within 5–7 business days of receiving your return.</div>
			</div>
		</div>

		<!-- PRODUCTS -->
		<div class="faq-group" data-group="products">
			<h3 class="faq-group-title">Products & Care</h3>

			<div class="faq-item">
				<button class="faq-question" type="button">
					Is your hair 100% human hair?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Yes. All Unice Hair products are made from 100% virgin human hair. Our hair is ethically sourced, cuticle-aligned, and has never been chemically processed.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					How long does the hair last?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">With proper care, our hair can last 12 months or longer. We recommend using sulfate-free products, deep conditioning weekly, and storing wigs on a mannequin head when not in use.</div>
			</div>

			<div class="faq-item">
				<button class="faq-question" type="button">
					Can I dye or style the hair?
					<span class="chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
				</button>
				<div class="faq-answer">Absolutely. Our virgin hair can be dyed, bleached, curled, and straightened. We recommend consulting a professional stylist for major color changes to maintain hair integrity.</div>
			</div>
		</div>

		<div class="faq-cta">
			<h3>Still have questions?</h3>
			<p>Can't find the answer you're looking for? Our support team is happy to help.</p>
			<a href="<?php echo esc_url(home_url('/contact')); ?>">Contact Support</a>
		</div>

	</div>
</section>

<script>
document.querySelectorAll('.faq-question').forEach(function(btn){
	btn.addEventListener('click',function(){
		var item = btn.closest('.faq-item');
		item.classList.toggle('open');
	});
});

document.querySelectorAll('.faq-tab').forEach(function(tab){
	tab.addEventListener('click',function(){
		document.querySelectorAll('.faq-tab').forEach(function(t){ t.classList.remove('active'); });
		tab.classList.add('active');
		var group = tab.dataset.group;
		document.querySelectorAll('.faq-group').forEach(function(g){
			if(group === 'all' || g.dataset.group === group){
				g.style.display = 'block';
			} else {
				g.style.display = 'none';
			}
		});
	});
});
</script>

<?php get_footer(); ?>