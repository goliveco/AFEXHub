<?php
/**
 * Fallback template (blog index / archives).
 *
 * @package AFEXHub
 */

get_header();
?>
<main style="max-width:1100px; margin:0 auto; padding:60px 32px 80px;">
	<?php if ( have_posts() ) : ?>
		<?php if ( ! is_front_page() && ( is_home() || is_archive() || is_search() ) ) : ?>
			<h1 style="font-size:40px; font-weight:800; letter-spacing:-1.2px; margin:0 0 32px;">
				<?php
				if ( is_search() ) {
					/* translators: %s: search query. */
					printf( esc_html__( 'Search results for: %s', 'afexhub' ), '<span style="color:#0000A8;">' . esc_html( get_search_query() ) . '</span>' );
				} elseif ( is_archive() ) {
					the_archive_title();
				} else {
					echo esc_html__( 'News &amp; articles', 'afexhub' );
				}
				?>
			</h1>
		<?php endif; ?>

		<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:26px;" data-r="c3">
			<?php
			while ( have_posts() ) :
				the_post();
				$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
				?>
				<a href="<?php the_permalink(); ?>" style="text-decoration:none; color:inherit; background:#fff; border:1px solid #ECEEF6; border-radius:20px; overflow:hidden; display:block;">
					<div style="aspect-ratio:16/10; background:#0000A8; <?php echo $thumb ? "background-image:url('" . esc_url( $thumb ) . "'); background-size:cover; background-position:center;" : ''; ?>"></div>
					<div style="padding:22px;">
						<div style="font-size:13px; font-weight:600; color:#9BA0B8; margin-bottom:10px;"><?php echo esc_html( get_the_date() ); ?></div>
						<div style="font-size:18px; font-weight:700; line-height:1.3; letter-spacing:-.3px; color:#0C1024;"><?php the_title(); ?></div>
						<div style="font-size:14px; font-weight:700; color:#0000A8; margin-top:14px;">Read article →</div>
					</div>
				</a>
			<?php endwhile; ?>
		</div>

		<div style="margin-top:40px;"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p style="font-size:18px; color:#565B73;"><?php esc_html_e( 'Nothing found.', 'afexhub' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
