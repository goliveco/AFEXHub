<?php
/**
 * Header: <head>, shared nav.
 *
 * @package AFEXHub
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php if ( is_front_page() ) : ?>
	<?php
	/*
	 * SEO meta for the landing page. If you run an SEO plugin (Yoast, Rank Math,
	 * etc.), it may emit its own canonical/OG tags — remove this block to avoid
	 * duplicates, or disable the plugin's output for the home page.
	 */
	?>
	<meta name="description" content="Kenya's premier university admissions &amp; SAT strategy firm. 300+ Ivy &amp; elite offers and $32M+ in scholarships. Book a consultation today.">
	<meta name="robots" content="index, follow">
	<link rel="canonical" href="https://afexhub.co.ke/">
	<meta name="theme-color" content="#0000A8">
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="AFEX Hub">
	<meta property="og:title" content="AFEX Hub — University Admissions &amp; SAT Prep in Kenya">
	<meta property="og:description" content="Kenya's premier university admissions &amp; SAT strategy firm. 300+ Ivy &amp; elite offers and $32M+ in scholarships. Book a consultation today.">
	<meta property="og:url" content="https://afexhub.co.ke/">
	<meta property="og:image" content="https://afexhub.co.ke/uploads/logo.jpg">
	<meta property="og:locale" content="en_KE">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="AFEX Hub — University Admissions &amp; SAT Prep in Kenya">
	<meta name="twitter:description" content="Kenya's premier university admissions &amp; SAT strategy firm. 300+ Ivy &amp; elite offers and $32M+ in scholarships. Book a consultation today.">
	<meta name="twitter:image" content="https://afexhub.co.ke/uploads/logo.jpg">
	<script type="application/ld+json">[{"@context":"https://schema.org","@type":"EducationalOrganization","name":"AFEX Hub","url":"https://afexhub.co.ke/","logo":"https://afexhub.co.ke/uploads/logo.jpg","description":"Kenya's premier university admissions and SAT strategy firm, guiding East African students to world-class universities since 2018.","telephone":"+254704904500","email":"info.kenya@afexhub.co.ke","address":{"@type":"PostalAddress","addressLocality":"Nairobi","addressCountry":"KE"},"sameAs":["https://www.facebook.com/profile.php?id=61590665281439","https://www.instagram.com/afexhubke/","https://x.com/afexhubke","https://www.linkedin.com/company/afex-hub-centre/","https://www.tiktok.com/@afexhub"]},{"@context":"https://schema.org","@type":"WebSite","name":"AFEX Hub","url":"https://afexhub.co.ke/"}]</script>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-afex-active="home">
<?php wp_body_open(); ?>

<div class="afx-page" data-afex-enter="">

	<nav class="afx-nav<?php echo is_front_page() ? '' : ' afx-nav--solid'; ?>" aria-label="<?php esc_attr_e( 'Primary', 'afexhub' ); ?>">
		<div class="afx-nav-inner">
			<a class="afx-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
				<img src="https://afexhub.co.ke/uploads/logo.jpg" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> logo">
				<span><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'AFEX Hub' ); ?></span>
			</a>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'afx-links',
					'fallback_cb'    => 'afexhub_primary_fallback',
					'depth'          => 1,
				)
			);
			?>
			<a class="afx-nav-cta" href="<?php echo esc_url( afexhub_consultation_url() ); ?>">Book a Consultation →</a>
			<button type="button" class="afx-burger" data-burger aria-label="<?php esc_attr_e( 'Open menu', 'afexhub' ); ?>" aria-expanded="false"><span></span></button>
		</div>
		<div class="afx-mobile" id="afx-mobile">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => '',
					'fallback_cb'    => 'afexhub_mobile_fallback',
					'depth'          => 1,
				)
			);
			?>
			<a class="afx-nav-cta" href="<?php echo esc_url( afexhub_consultation_url() ); ?>">Book a Consultation →</a>
		</div>
	</nav>
