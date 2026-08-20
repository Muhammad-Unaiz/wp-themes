<?php
/**
 * Template Name: About
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<style>
	/* ════════════════════════════════════════
	   HERO
	════════════════════════════════════════ */
	.about-hero {
		position: relative;
		width: 100%;
		background: #1a1a1a;
		overflow: hidden;
	}
	.about-hero::before {
		content: '';
		position: absolute;
		inset: 0;
		background: url('https://kimi-web-img.kimi.ai/img/levwigs.com/7a038c3d74ed48e76ee5fdfa91335fb96c7a6cb6.webp') center/cover no-repeat;
		opacity: .2;
		pointer-events: none;
	}
	.about-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 1440px;
		margin: 0 auto;
		padding: 100px 40px;
		text-align: center;
	}
	@media (max-width: 768px) {
		.about-hero-inner { padding: 60px 20px; }
	}

	.about-hero-label {
		display: inline-block;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: 3px;
		text-transform: uppercase;
		color: #e91e8c;
		margin-bottom: 16px;
	}
	.about-hero h1 {
		font-family: 'Rector', 'Times New Roman', serif;
		font-size: 52px;
		font-weight: 700;
		color: #fff;
		margin: 0 0 20px;
		line-height: 1.1;
		letter-spacing: 1px;
	}
	.about-hero p {
		font-size: 17px;
		color: rgba(255,255,255,.7);
		max-width: 640px;
		margin: 0 auto;
		line-height: 1.7;
	}
	@media (max-width: 768px) {
		.about-hero h1 { font-size: 34px; }
		.about-hero p { font-size: 15px; }
	}

	/* ════════════════════════════════════════
	   BREADCRUMB
	════════════════════════════════════════ */
	.unice-breadcrumb {
		background: #fffbf5;
		border-bottom: 1px solid #eee;
		padding: 14px 0;
		font-size: 13px;
		color: #666;
	}
	.unice-breadcrumb .container {
		max-width: 1440px;
		margin: 0 auto;
		padding: 0 40px;
		display: flex;
		align-items: center;
		gap: 0;
	}
	@media (max-width: 1024px) {
		.unice-breadcrumb .container { padding: 0 20px; }
	}
	.unice-breadcrumb a {
		color: #666;
		text-decoration: none;
		transition: color .2s;
	}
	.unice-breadcrumb a:hover { color: #e91e8c; }
	.unice-breadcrumb .sep {
		margin: 0 12px;
		color: #ccc;
	}
	.unice-breadcrumb .current { color: #999; }

	/* ════════════════════════════════════════
	   SECTIONS BASE
	════════════════════════════════════════ */
	.about-section {
		background: #fffbf5;
		padding: 80px 0;
	}
	@media (max-width: 768px) {
		.about-section { padding: 50px 0; }
	}
	.container {
		max-width: 1440px;
		margin: 0 auto;
		padding: 0 40px;
	}
	@media (max-width: 1024px) {
		.container { padding: 0 20px; }
	}

	.section-label {
		display: inline-block;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: 3px;
		text-transform: uppercase;
		color: #e91e8c;
		margin-bottom: 12px;
	}
	.section-title {
		font-family: 'Rector', 'Times New Roman', serif;
		font-size: 36px;
		font-weight: 700;
		color: #1a1a1a;
		margin: 0 0 20px;
		line-height: 1.2;
	}
	.section-desc {
		font-size: 16px;
		color: #666;
		line-height: 1.7;
		max-width: 640px;
	}
	@media (max-width: 768px) {
		.section-title { font-size: 28px; }
	}

	/* ════════════════════════════════════════
	   STORY SECTION (2-col)
	════════════════════════════════════════ */
	.story-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 60px;
		align-items: center;
	}
	@media (max-width: 900px) {
		.story-grid { grid-template-columns: 1fr; gap: 40px; }
	}

	.story-image-wrap {
		position: relative;
		border-radius: 16px;
		overflow: hidden;
		aspect-ratio: 4/3;
		background: #f5f5f5;
	}
	.story-image-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.story-image-badge {
		position: absolute;
		bottom: 24px;
		left: 24px;
		background: #fff;
		padding: 16px 24px;
		border-radius: 12px;
		box-shadow: 0 10px 40px rgba(0,0,0,.15);
	}
	.story-image-badge .num {
		font-family: 'Rector', serif;
		font-size: 32px;
		font-weight: 700;
		color: #e91e8c;
		line-height: 1;
	}
	.story-image-badge .txt {
		font-size: 12px;
		color: #666;
		text-transform: uppercase;
		letter-spacing: 1px;
		margin-top: 4px;
	}

	.story-content p {
		font-size: 15px;
		color: #555;
		line-height: 1.8;
		margin-bottom: 16px;
	}
	.story-content p:last-child { margin-bottom: 0; }

	/* ════════════════════════════════════════
	   VALUES GRID
	════════════════════════════════════════ */
	.values-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 24px;
		margin-top: 48px;
	}
	@media (max-width: 900px) {
		.values-grid { grid-template-columns: 1fr; }
	}

	.value-card {
		background: #fff;
		border-radius: 16px;
		padding: 36px 32px;
		border: 1px solid #eee;
		transition: transform .2s, box-shadow .2s;
	}
	.value-card:hover {
		transform: translateY(-4px);
		box-shadow: 0 20px 60px rgba(0,0,0,.08);
	}
	.value-icon {
		width: 48px;
		height: 48px;
		background: #fff0f6;
		border-radius: 12px;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-bottom: 20px;
		color: #e91e8c;
	}
	.value-icon svg {
		width: 24px;
		height: 24px;
	}
	.value-card h3 {
		font-size: 18px;
		font-weight: 700;
		color: #1a1a1a;
		margin: 0 0 10px;
	}
	.value-card p {
		font-size: 14px;
		color: #777;
		line-height: 1.6;
		margin: 0;
	}

	/* ════════════════════════════════════════
	   STATS BAR
	════════════════════════════════════════ */
	.stats-bar {
		background: #1a1a1a;
		padding: 60px 0;
	}
	.stats-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 32px;
		text-align: center;
	}
	@media (max-width: 900px) {
		.stats-grid { grid-template-columns: repeat(2, 1fr); }
	}
	@media (max-width: 480px) {
		.stats-grid { grid-template-columns: 1fr; gap: 24px; }
	}

	.stat-item .stat-num {
		font-family: 'Rector', serif;
		font-size: 48px;
		font-weight: 700;
		color: #c9a227;
		line-height: 1;
		margin-bottom: 8px;
	}
	.stat-item .stat-label {
		font-size: 13px;
		color: rgba(255,255,255,.6);
		text-transform: uppercase;
		letter-spacing: 2px;
	}

	/* ════════════════════════════════════════
	   TEAM SECTION
	════════════════════════════════════════ */
	.team-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 24px;
		margin-top: 48px;
	}
	@media (max-width: 1024px) {
		.team-grid { grid-template-columns: repeat(2, 1fr); }
	}
	@media (max-width: 480px) {
		.team-grid { grid-template-columns: 1fr; }
	}

	.team-card {
		background: #fff;
		border-radius: 16px;
		overflow: hidden;
		border: 1px solid #eee;
	}
	.team-card-img {
		aspect-ratio: 1;
		background: #f5f5f5;
		overflow: hidden;
	}
	.team-card-img img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.team-card-body {
		padding: 20px;
		text-align: center;
	}
	.team-card-body h4 {
		font-size: 16px;
		font-weight: 700;
		color: #1a1a1a;
		margin: 0 0 4px;
	}
	.team-card-body span {
		font-size: 13px;
		color: #e91e8c;
		text-transform: uppercase;
		letter-spacing: 1px;
	}

	/* ════════════════════════════════════════
	   TRUST / FEATURES ROW
	════════════════════════════════════════ */
	.trust-row {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 24px;
	}
	@media (max-width: 900px) {
		.trust-row { grid-template-columns: repeat(2, 1fr); }
	}
	@media (max-width: 480px) {
		.trust-row { grid-template-columns: 1fr; }
	}

	.trust-item {
		display: flex;
		align-items: flex-start;
		gap: 16px;
		padding: 24px;
		background: #fff;
		border-radius: 12px;
		border: 1px solid #eee;
	}
	.trust-item-icon {
		width: 44px;
		height: 44px;
		background: #fffbf5;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		color: #c9a227;
	}
	.trust-item-icon svg {
		width: 22px;
		height: 22px;
	}
	.trust-item h4 {
		font-size: 15px;
		font-weight: 700;
		color: #1a1a1a;
		margin: 0 0 4px;
	}
	.trust-item p {
		font-size: 13px;
		color: #888;
		margin: 0;
		line-height: 1.5;
	}

	/* ════════════════════════════════════════
	   CTA SECTION
	════════════════════════════════════════ */
	.about-cta {
		background: #1a1a1a;
		padding: 80px 0;
		text-align: center;
		position: relative;
		overflow: hidden;
	}
	.about-cta::before {
		content: '';
		position: absolute;
		inset: 0;
		background: url('https://kimi-web-img.kimi.ai/img/thebeautifulhairboutique.com/5987d55ea36dd185a532fc088f0d245d5549d7a1.jpg') center/cover no-repeat;
		opacity: .1;
		pointer-events: none;
	}
	.about-cta-inner {
		position: relative;
		z-index: 2;
		max-width: 700px;
		margin: 0 auto;
		padding: 0 20px;
	}
	.about-cta h2 {
		font-family: 'Rector', serif;
		font-size: 36px;
		font-weight: 700;
		color: #fff;
		margin: 0 0 16px;
	}
	.about-cta p {
		font-size: 16px;
		color: rgba(255,255,255,.6);
		margin: 0 0 32px;
		line-height: 1.7;
	}
	.btn-primary {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		background: #e91e8c;
		color: #fff;
		font-size: 14px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 1px;
		padding: 16px 36px;
		border-radius: 10px;
		text-decoration: none;
		transition: background .2s, transform .2s;
		border: none;
		cursor: pointer;
	}
	.btn-primary:hover {
		background: #d11a7d;
		transform: translateY(-2px);
	}
	@media (max-width: 768px) {
		.about-cta h2 { font-size: 28px; }
	}
</style>

<!-- ════════════════════════════════════════
	 HERO
	 ════════════════════════════════════════ -->
<section class="about-hero">
	<div class="about-hero-inner">
		<span class="about-hero-label">Our Story</span>
		<h1>Crafted for Confidence,<br>Designed for You</h1>
		<p>For over a decade, Unice Hair has been empowering women worldwide with premium, ethically sourced hair extensions and wigs that look and feel undeniably real.</p>
	</div>
</section>

<!-- ════════════════════════════════════════
	 BREADCRUMB
	 ════════════════════════════════════════ -->
<div class="unice-breadcrumb">
	<div class="container">
		<a href="<?php echo esc_url( home_url() ); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">About Us</span>
	</div>
</div>

<!-- ════════════════════════════════════════
	 STORY SECTION
	 ════════════════════════════════════════ -->
<section class="about-section">
	<div class="container">
		<div class="story-grid">
			<div class="story-image-wrap">
				<img src="https://kimi-web-img.kimi.ai/img/thumbs.dreamstime.com/1b670a3ff148300baee0ba10674f5eb5dce29714.jpg" alt="Unice Hair craftsmanship workshop">
				<div class="story-image-badge">
					<div class="num">10+</div>
					<div class="txt">Years of Excellence</div>
				</div>
			</div>
			<div class="story-content">
				<span class="section-label">Who We Are</span>
				<h2 class="section-title">Redefining Beauty Standards Since 2015</h2>
				<p>What started as a small passion project in a single studio has grown into a global movement. At Unice Hair, we believe every woman deserves to feel confident, powerful, and beautiful in her own skin — and hair.</p>
				<p>We partner directly with ethical suppliers and master artisans to deliver 100% virgin human hair that maintains its integrity from root to tip. No synthetic blends, no hidden shortcuts — just pure, luxurious hair that moves, shines, and lasts.</p>
				<p>Our mission goes beyond products. We're building a community where self-expression knows no bounds, and where quality never compromises affordability.</p>
			</div>
		</div>
	</div>
</section>

<!-- ════════════════════════════════════════
	 STATS BAR
	 ════════════════════════════════════════ -->
<section class="stats-bar">
	<div class="container">
		<div class="stats-grid">
			<div class="stat-item">
				<div class="stat-num">2M+</div>
				<div class="stat-label">Happy Customers</div>
			</div>
			<div class="stat-item">
				<div class="stat-num">150+</div>
				<div class="stat-label">Countries Shipped</div>
			</div>
			<div class="stat-item">
				<div class="stat-num">500K</div>
				<div class="stat-label">Wigs Sold</div>
			</div>
			<div class="stat-item">
				<div class="stat-num">4.9</div>
				<div class="stat-label">Average Rating</div>
			</div>
		</div>
	</div>
</section>

<!-- ════════════════════════════════════════
	 VALUES SECTION
	 ════════════════════════════════════════ -->
<section class="about-section">
	<div class="container">
		<span class="section-label">Our Promise</span>
		<h2 class="section-title">What We Stand For</h2>
		<p class="section-desc">Every strand we sell is backed by values that matter — to us, to you, and to the planet.</p>

		<div class="values-grid">
			<div class="value-card">
				<div class="value-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
				</div>
				<h3>Ethically Sourced</h3>
				<p>We partner only with suppliers who uphold fair labor practices and transparent sourcing standards.</p>
			</div>
			<div class="value-card">
				<div class="value-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>
				</div>
				<h3>Premium Quality</h3>
				<p>100% virgin human hair, meticulously inspected. Cuticle-aligned, tangle-free, and built to last 12+ months.</p>
			</div>
			<div class="value-card">
				<div class="value-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
				</div>
				<h3>Customer First</h3>
				<p>24/7 support, hassle-free returns, and a dedicated team that treats every order like it's their own.</p>
			</div>
		</div>
	</div>
</section>

<!-- ════════════════════════════════════════
	 TRUST / WHY CHOOSE US
	 ════════════════════════════════════════ -->
<section class="about-section" style="background:#fff; padding:60px 0;">
	<div class="container">
		<div class="trust-row">
			<div class="trust-item">
				<div class="trust-item-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
				</div>
				<div>
					<h4>Free Worldwide Shipping</h4>
					<p>On all orders over $99. Tracked and insured.</p>
				</div>
			</div>
			<div class="trust-item">
				<div class="trust-item-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
				</div>
				<div>
					<h4>30-Day Guarantee</h4>
					<p>Not satisfied? Return it. No questions asked.</p>
				</div>
			</div>
			<div class="trust-item">
				<div class="trust-item-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
				</div>
				<div>
					<h4>Secure Checkout</h4>
					<p>256-bit SSL encryption. Your data is safe.</p>
				</div>
			</div>
			<div class="trust-item">
				<div class="trust-item-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
				</div>
				<div>
					<h4>Expert Support</h4>
					<p>Real humans, real help. Available 24/7.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ════════════════════════════════════════
	 TEAM SECTION
	 ════════════════════════════════════════ -->
<section class="about-section">
	<div class="container">
		<span class="section-label">The People</span>
		<h2 class="section-title">Meet the Team</h2>
		<p class="section-desc">Passionate stylists, engineers, and dreamers working to transform how the world experiences hair.</p>

		<div class="team-grid">
			<div class="team-card">
				<div class="team-card-img">
					<img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop&crop=face" alt="Sarah Chen">
				</div>
				<div class="team-card-body">
					<h4>Sarah Chen</h4>
					<span>Founder & CEO</span>
				</div>
			</div>
			<div class="team-card">
				<div class="team-card-img">
					<img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face" alt="Marcus Johnson">
				</div>
				<div class="team-card-body">
					<h4>Marcus Johnson</h4>
					<span>Head of Product</span>
				</div>
			</div>
			<div class="team-card">
				<div class="team-card-img">
					<img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=400&fit=crop&crop=face" alt="Aisha Patel">
				</div>
				<div class="team-card-body">
					<h4>Aisha Patel</h4>
					<span>Creative Director</span>
				</div>
			</div>
			<div class="team-card">
				<div class="team-card-img">
					<img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop&crop=face" alt="David Kim">
				</div>
				<div class="team-card-body">
					<h4>David Kim</h4>
					<span>Operations Lead</span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ════════════════════════════════════════
	 CTA SECTION
	 ════════════════════════════════════════ -->
<section class="about-cta">
	<div class="about-cta-inner">
		<h2>Ready to Transform Your Look?</h2>
		<p>Join millions of women who trust Unice Hair for their everyday confidence. Browse our latest collections and find your perfect match today.</p>
		<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary">
			Shop Now
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
		</a>
	</div>
</section>

<?php get_footer(); ?>