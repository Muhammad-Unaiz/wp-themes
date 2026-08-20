<?php
/**
 * Template Name: Shipping & Returns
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
	.page-hero::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1600&auto=format&fit=crop') center/cover no-repeat; opacity:.12; pointer-events:none; }
	.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
	.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
	.page-hero h1 { font-family:'Rector',serif; font-size:42px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
	.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
	@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:30px; } }

	.policy-section { background:#fffbf5; padding:60px 0 80px; }
	.container { max-width:900px; margin:0 auto; padding:0 40px; }
	@media(max-width:1024px){ .container { padding:0 20px; } }

	.policy-block { margin-bottom:48px; }
	.policy-block:last-child { margin-bottom:0; }
	.policy-block h2 { font-family:'Rector',serif; font-size:26px; font-weight:700; color:#1a1a1a; margin:0 0 16px; display:flex; align-items:center; gap:12px; }
	.policy-block h2 .icon { width:36px; height:36px; background:#fff0f6; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#e91e8c; flex-shrink:0; }
	.policy-block h2 .icon svg { width:18px; height:18px; }
	.policy-block p, .policy-block li { font-size:15px; color:#555; line-height:1.8; }
	.policy-block ul { padding-left:20px; margin:12px 0; }
	.policy-block li { margin-bottom:8px; }

	.shipping-table { width:100%; border-collapse:collapse; margin:20px 0; background:#fff; border-radius:12px; overflow:hidden; border:1px solid #eee; }
	.shipping-table th, .shipping-table td { padding:14px 18px; text-align:left; font-size:14px; border-bottom:1px solid #eee; }
	.shipping-table th { background:#1a1a1a; color:#fff; font-weight:600; text-transform:uppercase; font-size:12px; letter-spacing:1px; }
	.shipping-table tr:last-child td { border-bottom:none; }
	.shipping-table td { color:#555; }
	.shipping-table td strong { color:#1a1a1a; }

	.highlight-box { background:#fff; border-radius:12px; padding:24px; border-left:4px solid #e91e8c; margin:20px 0; }
	.highlight-box p { margin:0; font-size:14px; color:#666; }

	.timeline { display:flex; gap:16px; margin:24px 0; }
	@media(max-width:600px){ .timeline { flex-direction:column; } }
	.timeline-step { flex:1; background:#fff; border-radius:12px; padding:20px; border:1px solid #eee; text-align:center; }
	.timeline-step .num { width:32px; height:32px; background:#e91e8c; color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:700; margin:0 auto 10px; }
	.timeline-step h4 { font-size:14px; font-weight:700; color:#1a1a1a; margin:0 0 6px; }
	.timeline-step p { font-size:13px; color:#888; margin:0; }
</style>

<div class="unice-breadcrumb">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Shipping & Returns</span>
	</div>
</div>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Policies</span>
		<h1>Shipping & Returns</h1>
		<p>Fast, reliable delivery and hassle-free returns. Because shopping should be simple.</p>
	</div>
</section>

<section class="policy-section">
	<div class="container">

		<div class="policy-block">
			<h2>
				<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg></span>
				Shipping Information
			</h2>
			<p>We ship worldwide from our fulfillment centers in Los Angeles and New York. All orders are processed within 1–2 business days. You will receive a confirmation email with tracking information once your order ships.</p>

			<table class="shipping-table">
				<thead>
					<tr><th>Method</th><th>Timeframe</th><th>Cost</th></tr>
				</thead>
				<tbody>
					<tr><td><strong>Standard Shipping</strong></td><td>5–8 business days</td><td>$6.99 (Free over $99)</td></tr>
					<tr><td><strong>Express Shipping</strong></td><td>2–4 business days</td><td>$14.99</td></tr>
					<tr><td><strong>Overnight Shipping</strong></td><td>1–2 business days</td><td>$24.99</td></tr>
					<tr><td><strong>International</strong></td><td>10–15 business days</td><td>Calculated at checkout</td></tr>
				</tbody>
			</table>

			<div class="highlight-box">
				<p><strong>Free Shipping:</strong> All orders over $99 within the United States qualify for free standard shipping. International free shipping thresholds vary by country.</p>
			</div>
		</div>

		<div class="policy-block">
			<h2>
				<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg></span>
				Return Policy
			</h2>
			<p>Your satisfaction is our priority. If you're not completely happy with your purchase, we accept returns within <strong>30 days</strong> of delivery.</p>
			<ul>
				<li>Items must be unused, unwashed, and in original packaging with all tags attached.</li>
				<li>Wigs or hairpieces that have been worn, cut, or altered are not eligible for return due to hygiene standards.</li>
				<li>Sale items and gift cards are final sale and cannot be returned.</li>
				<li>Return shipping is free for domestic orders. International customers are responsible for return postage.</li>
			</ul>

			<h3 style="font-size:16px; font-weight:700; color:#1a1a1a; margin:24px 0 12px;">How to Return</h3>
			<div class="timeline">
				<div class="timeline-step">
					<div class="num">1</div>
					<h4>Request</h4>
					<p>Email support with your order number</p>
				</div>
				<div class="timeline-step">
					<div class="num">2</div>
					<h4>Ship</h4>
					<p>Use the prepaid label we send you</p>
				</div>
				<div class="timeline-step">
					<div class="num">3</div>
					<h4>Refund</h4>
					<p>Processed within 5–7 business days</p>
				</div>
			</div>
		</div>

		<div class="policy-block">
			<h2>
				<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg></span>
				Important Notes
			</h2>
			<ul>
				<li><strong>Custom Orders:</strong> Custom-colored or custom-length wigs are made to order and cannot be returned unless defective.</li>
				<li><strong>Damaged Items:</strong> If your order arrives damaged, please contact us within 48 hours with photos. We will replace it at no cost.</li>
				<li><strong>Lost Packages:</strong> If your tracking shows delivered but you haven't received it, contact us within 7 days so we can investigate with the carrier.</li>
				<li><strong>Exchanges:</strong> We offer exchanges for different colors or lengths within 30 days, subject to availability.</li>
			</ul>
		</div>

	</div>
</section>

<?php get_footer(); ?>