<?php
/**
 * Single page template.
 *
 * @package AFEXHub
 */

get_header();
?>
<main style="max-width:820px; margin:0 auto; padding:60px 24px 90px;">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article>
			<h1 style="font-size:46px; font-weight:800; letter-spacing:-1.4px; line-height:1.05; margin:0 0 28px; color:#0C1024;"><?php the_title(); ?></h1>
			<div class="afx-content" style="font-size:17px; line-height:1.75; color:#2B2F45;">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
