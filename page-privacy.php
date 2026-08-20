<?php
/**
 * Template Name: Privacy Policy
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
		<span class="current">Privacy Policy</span>
	</div>
</div>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Legal</span>
		<h1>Privacy Policy</h1>
		<p>Last updated: August 10, 2026</p>
	</div>
</section>

<section class="policy-section">
	<div class="container">
		<p class="last-updated">This Privacy Policy describes how Unice Hair collects, uses, and protects your personal information when you visit our website or make a purchase.</p>

		<h2>1. Information We Collect</h2>
		<p>When you visit our site, place an order, or contact us, we may collect the following information:</p>
		<ul>
			<li><strong>Personal Information:</strong> Name, email address, phone number, shipping and billing addresses.</li>
			<li><strong>Payment Information:</strong> Credit card details or other payment method information (processed securely by our payment providers).</li>
			<li><strong>Order Information:</strong> Products purchased, order history, and preferences.</li>
			<li><strong>Device Information:</strong> IP address, browser type, operating system, and browsing behavior.</li>
		</ul>

		<h2>2. How We Use Your Information</h2>
		<p>We use the information we collect to:</p>
		<ul>
			<li>Process and fulfill your orders, including shipping and returns.</li>
			<li>Communicate with you about your order, account, or customer service inquiries.</li>
			<li>Send marketing communications (only if you have opted in).</li>
			<li>Improve our website, products, and services.</li>
			<li>Detect and prevent fraud or unauthorized transactions.</li>
		</ul>

		<h2>3. Sharing Your Information</h2>
		<p>We do not sell your personal information. We only share your data with trusted third parties necessary to operate our business:</p>
		<ul>
			<li><strong>Payment Processors:</strong> To securely process your transactions.</li>
			<li><strong>Shipping Carriers:</strong> To deliver your orders (UPS, FedEx, USPS, DHL).</li>
			<li><strong>Analytics Providers:</strong> To help us understand website traffic and usage (Google Analytics).</li>
			<li><strong>Legal Compliance:</strong> When required by law or to protect our rights.</li>
		</ul>

		<h2>4. Cookies & Tracking</h2>
		<p>We use cookies and similar technologies to enhance your browsing experience, remember your preferences, and analyze site traffic. You can manage cookie preferences through your browser settings.</p>

		<h2>5. Data Security</h2>
		<p>We implement industry-standard security measures including SSL encryption, secure payment processing, and restricted access to personal data. However, no method of transmission over the internet is 100% secure.</p>

		<h2>6. Your Rights</h2>
		<p>Depending on your location, you may have the right to:</p>
		<ul>
			<li>Access, correct, or delete your personal information.</li>
			<li>Opt out of marketing communications at any time.</li>
			<li>Request a copy of the data we hold about you.</li>
			<li>Withdraw consent where processing is based on consent.</li>
		</ul>
		<p>To exercise these rights, contact us at <strong>privacy@unicehair.com</strong>.</p>

		<h2>7. Children's Privacy</h2>
		<p>Our website is not intended for children under 13. We do not knowingly collect personal information from children under 13.</p>

		<h2>8. Changes to This Policy</h2>
		<p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated effective date.</p>

		<h2>9. Contact Us</h2>
		<p>If you have any questions about this Privacy Policy, please contact us at <strong>privacy@unicehair.com</strong> or through our <a href="<?php echo esc_url(home_url('/contact')); ?>" style="color:#e91e8c;">Contact Page</a>.</p>
	</div>
</section>

<?php get_footer(); ?>