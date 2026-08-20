<?php
/**
 * Template Name: Hair Academy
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
.page-hero::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1600&auto=format&fit=crop') center/cover no-repeat; opacity:.1; pointer-events:none; }
.page-hero-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.page-hero-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:#e91e8c; margin-bottom:12px; }
.page-hero h1 { font-family:'Rector','Georgia',serif; font-size:48px; font-weight:700; color:#fff; margin:0 0 12px; line-height:1.1; }
.page-hero p { font-size:16px; color:rgba(255,255,255,.65); margin:0; }
@media(max-width:768px){ .page-hero { padding:50px 20px; } .page-hero h1 { font-size:34px; } }

.content-section { background:#fffbf5; padding:60px 0 80px; }
.container { max-width:1440px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.course-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
@media(max-width:900px){ .course-grid { grid-template-columns:1fr; } }

.course-card { background:#fff; border-radius:16px; overflow:hidden; border:1px solid #eee; transition:transform .2s,box-shadow .2s; }
.course-card:hover { transform:translateY(-4px); box-shadow:0 20px 60px rgba(0,0,0,.08); }
.course-img { aspect-ratio:16/10; background:#f5f5f5; overflow:hidden; }
.course-img img { width:100%; height:100%; object-fit:cover; }
.course-body { padding:24px; }
.course-tag { display:inline-block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#e91e8c; background:#fff0f6; padding:4px 10px; border-radius:4px; margin-bottom:10px; }
.course-body h3 { font-family:'Rector','Georgia',serif; font-size:20px; font-weight:700; color:#1a1a1a; margin:0 0 8px; }
.course-body p { font-size:14px; color:#777; margin:0 0 16px; line-height:1.5; }
.course-meta { display:flex; justify-content:space-between; align-items:center; font-size:13px; color:#999; }
.course-meta .btn { background:#1a1a1a; color:#fff; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; padding:8px 16px; border-radius:6px; text-decoration:none; transition:background .2s; }
.course-meta .btn:hover { background:#e91e8c; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Learn</span>
		<h1>Unice Hair Academy</h1>
		<p>Master the art of hair with expert-led courses designed for every skill level.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Hair Academy</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<div class="course-grid">
			<div class="course-card">
				<div class="course-img">
					<img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600&auto=format&fit=crop" alt="Wig Basics">
				</div>
				<div class="course-body">
					<span class="course-tag">Beginner</span>
					<h3>Wig Installation 101</h3>
					<p>Learn the fundamentals of lace front application, cutting, and blending for a flawless finish.</p>
					<div class="course-meta">
						<span>45 min</span>
						<a href="#" class="btn">Start</a>
					</div>
				</div>
			</div>
			<div class="course-card">
				<div class="course-img">
					<img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?w=600&auto=format&fit=crop" alt="Coloring">
				</div>
				<div class="course-body">
					<span class="course-tag">Intermediate</span>
					<h3>Custom Color Mastery</h3>
					<p>From balayage to bold fashion colors — learn how to safely dye and tone virgin human hair.</p>
					<div class="course-meta">
						<span>60 min</span>
						<a href="#" class="btn">Start</a>
					</div>
				</div>
			</div>
			<div class="course-card">
				<div class="course-img">
					<img src="https://images.unsplash.com/photo-1620331311520-246422fd82f9?w=600&auto=format&fit=crop" alt="Business">
				</div>
				<div class="course-body">
					<span class="course-tag">Advanced</span>
					<h3>Building Your Hair Business</h3>
					<p>Marketing, pricing, and client retention strategies to grow a thriving hair extension business.</p>
					<div class="course-meta">
						<span>90 min</span>
						<a href="#" class="btn">Start</a>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>

<?php get_footer(); ?>