<?php
/**
 * Single post template.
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
			<div style="font-size:13px; font-weight:600; color:#9BA0B8; margin-bottom:12px;"><?php echo esc_html( get_the_date() ); ?></div>
			<h1 style="font-size:44px; font-weight:800; letter-spacing:-1.3px; line-height:1.06; margin:0 0 28px; color:#0C1024;"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="border-radius:20px; overflow:hidden; margin:0 0 32px;"><?php the_post_thumbnail( 'large', array( 'style' => 'width:100%; height:auto; display:block;' ) ); ?></div>
			<?php endif; ?>
			<div class="afx-content" style="font-size:17px; line-height:1.75; color:#2B2F45;">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
