<?php
/**
 * Template Name: Coupon Collection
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
.container { max-width:900px; margin:0 auto; padding:0 40px; }
@media(max-width:1024px){ .container { padding:0 20px; } }

.coupon-grid { display:flex; flex-direction:column; gap:16px; }

.coupon-card { background:#fff; border-radius:12px; padding:24px 28px; border:1px solid #eee; display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap; }
@media(max-width:600px){ .coupon-card { flex-direction:column; align-items:flex-start; } }

.coupon-info h3 { font-family:'Rector','Georgia',serif; font-size:20px; font-weight:700; color:#1a1a1a; margin:0 0 4px; }
.coupon-info p { font-size:13px; color:#888; margin:0; }
.coupon-code { display:flex; align-items:center; gap:12px; }
.code-box { background:#f5f5f5; border:2px dashed #ddd; border-radius:8px; padding:10px 18px; font-family:monospace; font-size:16px; font-weight:700; color:#1a1a1a; letter-spacing:1px; }
.copy-btn { background:#e91e8c; color:#fff; border:none; border-radius:8px; padding:10px 18px; font-size:13px; font-weight:700; cursor:pointer; transition:background .2s; }
.copy-btn:hover { background:#d11a7d; }
.copy-btn.copied { background:#1a1a1a; }
</style>

<section class="page-hero">
	<div class="page-hero-inner">
		<span class="page-hero-label">Save</span>
		<h1>Coupon Collection</h1>
		<p>Exclusive codes and deals, updated weekly.</p>
	</div>
</section>

<div class="unice-breadcrumb" style="background:#fff;">
	<div class="container">
		<a href="<?php echo esc_url(home_url()); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current">Coupons</span>
	</div>
</div>

<section class="content-section">
	<div class="container">

		<div class="coupon-grid">
			<div class="coupon-card">
				<div class="coupon-info">
					<h3>20% Off Your First Order</h3>
					<p>Valid for new customers only. No minimum purchase.</p>
				</div>
				<div class="coupon-code">
					<div class="code-box" id="code1">WELCOME20</div>
					<button class="copy-btn" onclick="copyCode('code1',this)">Copy</button>
				</div>
			</div>
			<div class="coupon-card">
				<div class="coupon-info">
					<h3>$15 Off Orders Over $150</h3>
					<p>Limited time offer. Expires end of month.</p>
				</div>
				<div class="coupon-code">
					<div class="code-box" id="code2">SAVE15NOW</div>
					<button class="copy-btn" onclick="copyCode('code2',this)">Copy</button>
				</div>
			</div>
		</div>

	</div>
</section>

<script>
function copyCode(id,btn){
	var code=document.getElementById(id).innerText;
	navigator.clipboard.writeText(code).then(function(){
		btn.innerText='Copied';
		btn.classList.add('copied');
		setTimeout(function(){ btn.innerText='Copy'; btn.classList.remove('copied'); },2000);
	});
}
</script>

<?php get_footer(); ?>