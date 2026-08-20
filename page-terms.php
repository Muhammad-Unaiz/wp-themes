<?php
/**
 * Template Name: Terms of Service
 *
 * @package Brazillian Hair_Hair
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
	.page-hero h1 { font-family:'Rector',serif; font-size:36px; font-weight:700; color:#fff; margin:0 0 8px; line-height:1.1; }
	.page-hero p { font-size:14px; color:rgba(255,255,255,.5); margin:0; }
	@media(max-width:768px){ .page-hero h1 { font-size:28px; } }

	.policy-section { background:#fffbf5; padding:60px 0 80px; }
	.container { max-width:800px; margin:0 auto; padding:0 40px; }
	@media(max-width:1024px){ .container { padding:0 20px; } }

	.policy-section h2 { font-family:'Rector',serif; font-size:22px; font-weight:700; color:#1a1a1a; margin:40px 0 14px; padding-bottom:10px; border-bottom:1px solid #eee; }
	.policy-section h2:first-of-type { margin-top:0; }
	.policy-section p, .policy-section li { font-size:15px; color:#555; line-height:1.8; }
	.policy-section ul { padding-left:20px; margin:12px 0; }
	.policy-section li { margin-bottom:8px; }
	.policy-section strong { color:#1a1a1a; }
	.last-updated { font-size:13px; color:#999; font-style:italic; margin-bottom:32px; }
</style>

<div class="unice-breadcrumb">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Terms of Service</span>
	</div>
</div>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Legal</span>
		<h1>Terms of Service</h1>
		<p>Last updated: August 10, 2026</p>
	</div>
</section>

<section class="policy-section">
	<div class="container">
		<p class="last-updated">Please read these Terms of Service carefully before using the Brazillian Hair Hair website. By accessing or placing an order, you agree to be bound by these terms.</p>

		<h2>1. General Terms</h2>
		<p>By accessing our website, you confirm that you are at least 18 years old or have parental consent to use this site. We reserve the right to refuse service to anyone for any reason at any time.</p>

		<h2>2. Products & Pricing</h2>
		<p>All products are subject to availability. We make every effort to display colors and images accurately, but we cannot guarantee that your monitor's display will be exact. Prices are subject to change without notice.</p>
		<ul>
			<li>We reserve the right to limit quantities of any products.</li>
			<li>All descriptions and prices are subject to correction for errors or omissions.</li>
			<li>Promotional codes cannot be combined unless explicitly stated.</li>
		</ul>

		<h2>3. Orders & Payment</h2>
		<p>When you place an order, you agree to provide current, complete, and accurate purchase and account information. We accept the payment methods listed at checkout.</p>
		<ul>
			<li>Orders are not considered accepted until we send an order confirmation email.</li>
			<li>We reserve the right to cancel any order suspected of fraud or unauthorized activity.</li>
			<li>Prices do not include taxes or duties for international orders — these are the responsibility of the customer.</li>
		</ul>

		<h2>4. Shipping & Delivery</h2>
		<p>Delivery times are estimates and not guaranteed. We are not liable for delays caused by carriers, customs, or events outside our control. Risk of loss passes to you upon delivery to the carrier.</p>

		<h2>5. Returns & Refunds</h2>
		<p>Our return policy allows returns within 30 days of delivery for unused items in original condition. See our <a href="<?php echo esc_url(home_url('/shipping-returns')); ?>" style="color:#e91e8c;">Shipping & Returns</a> page for full details. Refunds are issued to the original payment method.</p>

		<h2>6. Intellectual Property</h2>
		<p>All content on this site — including text, graphics, logos, images, and software — is the property of Brazillian Hair Hair and protected by copyright and trademark laws. You may not reproduce, distribute, or create derivative works without our written permission.</p>

		<h2>7. User Conduct</h2>
		<p>You agree not to use our site for any unlawful purpose or to:</p>
		<ul>
			<li>Transmit any malicious code, viruses, or harmful material.</li>
			<li>Attempt to gain unauthorized access to our systems.</li>
			<li>Impersonate another person or misrepresent your affiliation.</li>
			<li>Harvest or collect user information without consent.</li>
		</ul>

		<h2>8. Limitation of Liability</h2>
		<p>Brazillian Hair Hair shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of our products or website. Our total liability shall not exceed the amount you paid for the specific product giving rise to the claim.</p>

		<h2>9. Indemnification</h2>
		<p>You agree to indemnify and hold harmless Brazillian Hair Hair and its affiliates from any claims, damages, or expenses arising from your violation of these terms or your use of the site.</p>

		<h2>10. Governing Law</h2>
		<p>These terms shall be governed by and construed in accordance with the laws of the State of California, without regard to its conflict of law provisions. Any disputes shall be resolved in the courts of Los Angeles County.</p>

		<h2>11. Changes to Terms</h2>
		<p>We reserve the right to update or modify these terms at any time. Changes will be effective immediately upon posting. Continued use of the site constitutes acceptance of the revised terms.</p>

		<h2>12. Contact</h2>
		<p>For questions about these Terms of Service, contact us at <strong>legal@brazilianhair.co.za</strong>.</p>
	</div>
</section>

<?php get_footer(); ?>