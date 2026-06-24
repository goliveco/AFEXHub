<?php
/**
 * Footer: shared footer, closing tags.
 *
 * @package AFEXHub
 */

?>
	<!-- ============ FOOTER (shared) ============ -->
	<footer style="background:#05084F; color:#fff;">
		<div style="max-width:1240px; margin:0 auto; padding:72px 32px 40px; display:grid; grid-template-columns:1.4fr 1fr 1fr 1fr; gap:40px;" data-r="c4">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex; align-items:center; gap:12px; text-decoration:none; margin-bottom:18px;">
					<img src="https://afexhub.co.ke/uploads/logo.jpg" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> logo" style="width:42px; height:42px; border-radius:10px; object-fit:cover; background:#fff;">
					<span style="font-size:21px; font-weight:800; letter-spacing:-.5px; color:#fff;"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'AFEX Hub' ); ?></span>
				</a>
				<p style="font-size:15px; font-weight:400; line-height:1.6; color:#B7BBE0; margin:0 0 20px; max-width:300px;">Kenya's premier university admissions &amp; SAT strategy firm — guiding East African students to world-class universities since 2018.</p>
				<div style="font-size:14px; color:#B7BBE0; line-height:1.9;">
					<a href="tel:+254704904500" style="text-decoration:none; color:#E3E6F5;">+254 704 904 500</a><br>
					<a href="mailto:info.kenya@afexhub.co.ke" style="text-decoration:none; color:#E3E6F5;">info.kenya@afexhub.co.ke</a><br>
					Nairobi, Kenya
				</div>
				<div style="display:flex; gap:10px; margin-top:20px;">
					<a href="https://www.facebook.com/profile.php?id=61590665281439" aria-label="Facebook" style="width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; font-size:14px; font-weight:800;">f</a>
					<a href="https://www.instagram.com/afexhubke/" aria-label="Instagram" style="width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; font-size:12px; font-weight:800;">IG</a>
					<a href="https://www.tiktok.com/@afexhub" aria-label="TikTok" style="width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; font-size:12px; font-weight:800;">TT</a>
					<a href="https://x.com/afexhubke" aria-label="X" style="width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; font-size:13px; font-weight:800;">X</a>
					<a href="https://www.linkedin.com/company/afex-hub-centre/" aria-label="LinkedIn" style="width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; font-size:12px; font-weight:800;">in</a>
				</div>
			</div>

			<div>
				<div style="font-size:13px; font-weight:700; letter-spacing:1.5px; color:#C7FE11; margin-bottom:18px;">STUDENTS</div>
				<div style="display:flex; flex-direction:column; gap:12px; font-size:15px; color:#B7BBE0;">
					<a href="<?php echo esc_url( home_url( '/students/' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Overview</a>
					<a href="<?php echo esc_url( home_url( '/students/#admissions' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Admissions Strategy</a>
					<a href="<?php echo esc_url( home_url( '/students/#sat' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">SAT Programme</a>
					<a href="<?php echo esc_url( afexhub_consultation_url() ); ?>" style="text-decoration:none; color:#B7BBE0;">Consultation</a>
					<a href="<?php echo esc_url( home_url( '/students/#results' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Results</a>
				</div>
			</div>

			<div>
				<div style="font-size:13px; font-weight:700; letter-spacing:1.5px; color:#C7FE11; margin-bottom:18px;">PARENTS</div>
				<div style="display:flex; flex-direction:column; gap:12px; font-size:15px; color:#B7BBE0;">
					<a href="<?php echo esc_url( home_url( '/parents/' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Overview</a>
					<a href="<?php echo esc_url( home_url( '/parents/#how' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">How It Works</a>
					<a href="<?php echo esc_url( home_url( '/parents/#pricing' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Pricing</a>
					<a href="<?php echo esc_url( home_url( '/parents/#results' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Results</a>
					<a href="<?php echo esc_url( home_url( '/parents/#faqs' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">FAQs</a>
				</div>
			</div>

			<div>
				<div style="font-size:13px; font-weight:700; letter-spacing:1.5px; color:#C7FE11; margin-bottom:18px;">ABOUT &amp; APPLY</div>
				<div style="display:flex; flex-direction:column; gap:12px; font-size:15px; color:#B7BBE0;">
					<a href="<?php echo esc_url( home_url( '/about/#mission' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Our Mission</a>
					<a href="<?php echo esc_url( home_url( '/about/#method' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Our Method</a>
					<a href="<?php echo esc_url( home_url( '/about/#why' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Why AFEX Hub</a>
					<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">University Application</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="text-decoration:none; color:#B7BBE0;">Contact</a>
				</div>
			</div>
		</div>
		<div style="border-top:1px solid rgba(255,255,255,.1);">
			<div style="max-width:1240px; margin:0 auto; padding:22px 32px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; font-size:13px; color:#8A8FB5;">
				<div>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'AFEX Hub' ); ?>. All rights reserved.</div>
				<div style="display:flex; gap:22px;">
					<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" style="text-decoration:none; color:#8A8FB5;">Privacy Policy</a>
					<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>" style="text-decoration:none; color:#8A8FB5;">Terms of Service</a>
				</div>
			</div>
		</div>
	</footer>

</div><!-- .afx-page -->

<?php wp_footer(); ?>
</body>
</html>
