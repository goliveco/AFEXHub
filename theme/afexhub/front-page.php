<?php
/**
 * Front page: the AFEX Lead SAT landing design.
 *
 * @package AFEXHub
 */

get_header();

$consult = afexhub_consultation_url();
$students = home_url( '/students/' );
?>

	<!-- ============ VIDEO MODAL ============ -->
	<div id="afx-video" style="display:none; position:fixed; inset:0; z-index:200; background:rgba(3,5,40,.86); backdrop-filter:blur(6px); align-items:center; justify-content:center; padding:24px;">
		<div style="width:100%; max-width:920px; background:#05084F; border-radius:20px; overflow:hidden; box-shadow:0 50px 100px -30px rgba(0,0,0,.7);">
			<div style="position:relative; aspect-ratio:16/9; background:#000;">
				<iframe id="afx-video-frame" src="" title="AFEX Hub story" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen="" style="width:100%; height:100%; border:0;"></iframe>
				<button type="button" data-close-video aria-label="Close" style="position:absolute; top:14px; right:14px; width:40px; height:40px; border-radius:50%; border:none; cursor:pointer; background:rgba(0,0,0,.55); color:#fff; font-size:20px; display:flex; align-items:center; justify-content:center;">✕</button>
			</div>
			<div style="display:flex; align-items:center; justify-content:space-between; gap:18px; padding:20px 26px; flex-wrap:wrap;">
				<div style="font-size:17px; font-weight:700; color:#fff;">Ready to begin your journey?</div>
				<a href="<?php echo esc_url( $consult ); ?>" style="text-decoration:none; background:#C7FE11; color:#0C1024; font-size:15px; font-weight:800; padding:13px 26px; border-radius:44px;">Book a Consultation →</a>
			</div>
		</div>
	</div>

	<!-- ============ HERO ============ -->
	<div style="position:relative; overflow:hidden; background:#05084F;">
		<div style="position:absolute; inset:0; background-image:url('https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Fat_African-American_Student_In_Library_original_371366-2048x1365.jpg'); background-size:cover; background-position:center 28%;"></div>
		<div style="position:absolute; inset:0; background:linear-gradient(90deg, rgba(3,5,40,.93) 0%, rgba(3,5,40,.74) 40%, rgba(3,5,40,.32) 72%, rgba(3,5,40,.12) 100%);"></div>
		<div style="position:absolute; inset:0; background:linear-gradient(180deg, rgba(3,5,40,.55) 0%, rgba(3,5,40,0) 22%, rgba(3,5,40,0) 58%, rgba(3,5,40,.62) 100%);"></div>

		<div data-pad="" style="position:relative; max-width:1240px; margin:0 auto; padding:104px 32px 56px; min-height:88vh; display:flex; flex-direction:column;">
			<div style="max-width:700px; margin-top:42px;">
				<div style="font-style:normal; font-weight:500; font-size:23px; color:#C7FE11; margin-bottom:20px;">Where Big Dreams Meet Trusted Guidance</div>
				<h1 style="font-size:70px; font-weight:800; line-height:1.0; letter-spacing:-2.4px; margin:0 0 22px; color:#fff;">Your Trusted Gateway to World Class Education</h1>
				<p style="font-size:20px; font-weight:400; line-height:1.6; color:#D7DAF0; margin:0 0 34px; max-width:520px;">From choosing the right path to securing world-class opportunities, we support students and families every step of the way.</p>
				<div style="display:flex; gap:14px; align-items:center; flex-wrap:wrap;">
					<a href="<?php echo esc_url( $consult ); ?>" style="text-decoration:none; display:inline-block; background:#C7FE11; color:#0C1024; font-size:16px; font-weight:700; padding:16px 30px; border-radius:44px; box-shadow:0 18px 38px -12px rgba(0,0,0,.5);">Book a Consultation →</a>
					<button type="button" data-open-video style="cursor:pointer; background:none; font-family:inherit; display:inline-flex; align-items:center; gap:10px; border:1.5px solid rgba(255,255,255,.55); color:#fff; font-size:16px; font-weight:700; padding:15px 26px; border-radius:44px;">
						<span style="width:24px; height:24px; border-radius:50%; background:rgb(199,254,17); color:rgb(5,8,79); display:inline-flex; align-items:center; justify-content:center; font-size:10px;">▶</span>
						Watch our Story</button>
				</div>
			</div>
			<div style="margin-top:auto; padding-top:54px;">
				<div style="font-size:12px; font-weight:700; letter-spacing:2.5px; color:rgba(255,255,255,.55); margin-bottom:18px;">PROVEN RESULTS SINCE 2018</div>
				<div data-r="herostats" style="display:flex; gap:54px; flex-wrap:wrap;">
					<div><div style="font-size:38px; font-weight:800; letter-spacing:-1.5px; line-height:1; color:#fff;">$32M+</div><div style="font-size:14px; font-weight:500; color:#B7BBE0; margin-top:7px;">In scholarships secured</div></div>
					<div><div style="font-size:38px; font-weight:800; letter-spacing:-1.5px; line-height:1; color:#fff;">300+</div><div style="font-size:14px; font-weight:500; color:#B7BBE0; margin-top:7px;">Ivy &amp; elite admissions</div></div>
					<div><div style="font-size:38px; font-weight:800; letter-spacing:-1.5px; line-height:1; color:#fff;">95%</div><div style="font-size:14px; font-weight:500; color:#B7BBE0; margin-top:7px;">Programme success rate</div></div>
				</div>
			</div>
		</div>
	</div>

	<!-- ============ UNIVERSITY LOGOS ============ -->
	<div style="background:#fff; border-top:1px solid #ECEEF6; border-bottom:1px solid #ECEEF6;">
		<div style="padding:42px 0 40px;">
			<div style="text-align:center; font-size:12px; font-weight:700; letter-spacing:2.5px; color:#9BA0B8; margin-bottom:30px;">WHERE OUR STUDENTS EARN THEIR PLACES</div>
			<div data-marquee="" style="overflow:hidden; -webkit-mask-image:linear-gradient(90deg,transparent 0,#000 7%,#000 93%,transparent 100%); mask-image:linear-gradient(90deg,transparent 0,#000 7%,#000 93%,transparent 100%);">
				<div data-track="" style="display:flex; align-items:center; gap:30px; width:max-content; animation:afexscroll 46s linear infinite;">
					<?php
					$unis = array( 'Harvard', 'Princeton', 'Yale', 'Columbia', 'Stanford', 'Cornell', 'NYU', 'University of Toronto', 'McGill', 'Georgetown', 'Bryn Mawr', 'Bucknell' );
					// Two passes for a seamless loop. Logo art ships under /logos as <slug>.webp.
					for ( $pass = 0; $pass < 2; $pass++ ) {
						foreach ( $unis as $u ) {
							printf(
								'<div title="%1$s"%2$s style="flex:none; height:56px; display:flex; align-items:center; justify-content:center; padding:0 18px; font-size:19px; font-weight:800; letter-spacing:-.4px; color:#9BA0B8; white-space:nowrap;">%1$s</div>',
								esc_attr( $u ),
								$pass ? ' aria-hidden="true"' : ''
							);
						}
					}
					?>
				</div>
			</div>
		</div>
	</div>

	<!-- ============ PROOF / OUTCOMES BAND ============ -->
	<div style="background:#05084F; color:#fff; position:relative; overflow:hidden;">
		<div style="max-width:1240px; margin:0 auto; padding:74px 32px;">
			<div style="display:flex; justify-content:space-between; align-items:flex-end; gap:30px; flex-wrap:wrap; margin-bottom:42px;">
				<div style="max-width:560px;">
					<div style="font-size:13px; font-weight:700; letter-spacing:2px; color:#C7FE11; margin-bottom:14px;">THE NUMBERS DON'T LIE</div>
					<h2 style="font-size:44px; font-weight:800; line-height:1.05; letter-spacing:-1.2px; margin:0;">East Africa's most trusted admissions firm.</h2>
				</div>
				<p style="font-size:17px; font-weight:400; line-height:1.6; color:#B7BBE0; max-width:380px; margin:0;">Seven years guiding students through the most competitive admissions cycles in history — with financial aid built into every application from day one.</p>
			</div>
			<div data-r="c4" style="display:grid; grid-template-columns:repeat(4,1fr); gap:26px;">
				<?php
				$stats = array(
					array( '$32M+', 'In scholarships secured' ),
					array( '300+', 'Ivy &amp; elite admissions' ),
					array( '95%', 'Programme success rate' ),
					array( '300+', 'Students since 2018' ),
				);
				foreach ( $stats as $s ) {
					echo '<div style="border-top:2px solid rgba(199,254,17,.6); padding-top:18px;"><div style="font-size:52px; font-weight:800; letter-spacing:-2px; line-height:1; color:#fff;">' . esc_html( $s[0] ) . '</div><div style="font-size:15px; font-weight:500; color:#B7BBE0; margin-top:10px;">' . wp_kses_post( $s[1] ) . '</div></div>';
				}
				?>
			</div>
		</div>
	</div>

	<!-- ============ THE THREE SERVICES ============ -->
	<div style="background:#fff;">
		<div style="max-width:1240px; margin:0 auto; padding:90px 32px 30px; text-align:center;">
			<div style="font-size:13px; font-weight:700; letter-spacing:2px; color:#0000A8; margin-bottom:14px;">WHAT WE DO</div>
			<h2 style="font-size:48px; font-weight:800; line-height:1.04; letter-spacing:-1.5px; margin:0 auto 18px; max-width:680px;">Three services. One path in.</h2>
			<p style="font-size:19px; font-weight:400; color:#565B73; line-height:1.6; max-width:560px; margin:0 auto;">Every student moves through one connected system — from a first score to a final offer.</p>
		</div>

		<div style="max-width:1240px; margin:0 auto; padding:40px 32px 80px; display:flex; flex-direction:column; gap:34px;">
			<?php
			$img = array(
				'pose' => 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Smart_African_Student_Posing_At._original_602026-scaled.jpg',
				'lib1' => 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/African-American_Student_In_Library_original_552888-scaled.jpg',
				'lib2' => 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Guy_In_Library_original_377530-scaled.jpg',
			);
			$services = array(
				array(
					'n'      => '01',
					'kicker' => 'SAT TEST PREP',
					'title'  => 'SAT Performance Program',
					'desc'   => 'Diagnostic-driven coaching that turns a starting score into an offer-winning one.',
					'img'    => $img['lib2'],
					'href'   => $students . '#sat',
					'cta'    => 'Explore SAT Prep',
					'bullets' => array( 'Full diagnostic assessment', 'Instructor-led Math + R/W', 'Timed practice-test suite', 'Test-day performance coaching' ),
				),
				array(
					'n'      => '02',
					'kicker' => 'UNIVERSITY APPLICATION',
					'title'  => 'University Admissions Strategy',
					'desc'   => 'A tailored roadmap and relentless advocacy — from your first draft to your final offer.',
					'img'    => $img['lib1'],
					'href'   => $students . '#admissions',
					'cta'    => 'Explore Admissions',
					'bullets' => array( 'School selection for 12 institutions', 'Essay development &amp; coaching', 'Interview preparation', 'Scholarship &amp; aid strategy' ),
				),
				array(
					'n'      => '03',
					'kicker' => 'EDUCATION CONSULTANCY',
					'title'  => 'Strategic Education Consultation',
					'desc'   => 'A 60–90 minute expert session that maps the path from where you are to where you want to be.',
					'img'    => $img['pose'],
					'href'   => $consult,
					'cta'    => 'Book a Consultation',
					'bullets' => array( 'Academic profile review', 'Target-school assessment', 'SAT strategy &amp; timeline', 'Personalised action plan' ),
				),
			);

			foreach ( $services as $i => $s ) {
				$flip        = ( 1 === $i % 2 );
				$media_order = $flip ? 2 : 1;
				$text_order  = $flip ? 1 : 2;
				$card_bg     = 'linear-gradient(rgba(5,8,79,.90), rgba(5,8,79,.94)), url(\'' . esc_url( $s['img'] ) . '\')';
				?>
				<div data-r="svcrow" style="display:grid; grid-template-columns:1.05fr 1fr; gap:50px; align-items:center; background:<?php echo $card_bg; // phpcs:ignore ?>; background-size:cover; background-position:center; border:1px solid rgba(255,255,255,.12); border-radius:28px; padding:34px; box-shadow:0 30px 60px -34px rgba(5,8,79,.55);">
					<div style="order:<?php echo (int) $media_order; ?>; position:relative; border-radius:20px; overflow:hidden; aspect-ratio:16/11; background:#0000A8; background-image:url('<?php echo esc_url( $s['img'] ); ?>'); background-size:cover; background-position:center;">
						<div style="position:absolute; top:16px; left:16px; background:rgba(255,255,255,.94); width:48px; height:48px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:18px; color:#0000A8;"><?php echo esc_html( $s['n'] ); ?></div>
					</div>
					<div style="order:<?php echo (int) $text_order; ?>;">
						<div style="font-size:13px; font-weight:700; letter-spacing:1.6px; color:#C7FE11; margin-bottom:10px;"><?php echo esc_html( $s['kicker'] ); ?></div>
						<h3 style="font-size:34px; font-weight:800; line-height:1.05; letter-spacing:-1px; margin:0 0 14px; color:#fff;"><?php echo esc_html( $s['title'] ); ?></h3>
						<p style="font-size:18px; font-weight:400; line-height:1.6; color:#C8CBEA; margin:0 0 22px; max-width:440px;"><?php echo esc_html( $s['desc'] ); ?></p>
						<div style="display:grid; grid-template-columns:1fr 1fr; gap:11px 22px; margin-bottom:28px;">
							<?php foreach ( $s['bullets'] as $b ) : ?>
								<div style="display:flex; gap:10px; align-items:flex-start; font-size:15.5px; font-weight:500; color:#E3E6F5;"><span style="flex:none; width:20px; height:20px; border-radius:50%; background:rgba(199,254,17,.18); color:#C7FE11; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; margin-top:1px;">✓</span><span><?php echo wp_kses_post( $b ); ?></span></div>
							<?php endforeach; ?>
						</div>
						<a href="<?php echo esc_url( $s['href'] ); ?>" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; background:#C7FE11; color:#0C1024; font-size:15px; font-weight:700; padding:13px 26px; border-radius:40px; box-shadow:0 12px 26px -12px rgba(0,0,168,.4);"><?php echo esc_html( $s['cta'] ); ?> →</a>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>

	<!-- ============ HOW IT WORKS ============ -->
	<div style="background:#F4F6FF; border-top:1px solid #ECEEF6;">
		<div style="max-width:1240px; margin:0 auto; padding:84px 32px;">
			<div style="display:flex; align-items:flex-end; justify-content:space-between; gap:30px; flex-wrap:wrap; margin-bottom:44px;">
				<div>
					<div style="font-size:13px; font-weight:700; letter-spacing:2px; color:#0000A8; margin-bottom:14px;">THE PROCESS</div>
					<h2 style="font-size:44px; font-weight:800; line-height:1.05; letter-spacing:-1.2px; margin:0;">From where you are to where you want to be.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/parents/#how' ) ); ?>" style="text-decoration:none; background:#fff; border:1.5px solid #0C1024; color:#0C1024; font-size:15px; font-weight:700; padding:13px 24px; border-radius:40px; white-space:nowrap;">See full timeline →</a>
			</div>
			<div data-r="c4" style="display:grid; grid-template-columns:repeat(4,1fr); gap:22px;">
				<?php
				$steps = array(
					array( 'STEP 01', 'Book a Consultation', 'Meet a senior consultant who reviews your profile and maps an honest plan.' ),
					array( 'STEP 02', 'Profile &amp; Strategy', 'A deep audit becomes your school list, positioning, and application timeline.' ),
					array( 'STEP 03', 'Application &amp; Essays', 'We refine every essay and short answer until each word earns its place.' ),
					array( 'STEP 04', 'Offers, Aid &amp; Enrolment', 'Compare aid packages, appeal waitlists, and decide with full clarity.' ),
				);
				foreach ( $steps as $st ) {
					echo '<div style="background:#fff; border:1px solid #ECEEF6; border-radius:20px; padding:26px 24px; box-shadow:0 20px 40px -30px rgba(12,16,36,.4);"><div style="font-size:15px; font-weight:800; color:#0000A8; margin-bottom:18px;">' . esc_html( $st[0] ) . '</div><div style="height:1px; background:#ECEEF6; margin-bottom:18px;"></div><div style="font-size:20px; font-weight:700; letter-spacing:-.4px; margin-bottom:10px;">' . wp_kses_post( $st[1] ) . '</div><div style="font-size:15px; font-weight:400; line-height:1.55; color:#565B73;">' . wp_kses_post( $st[2] ) . '</div></div>';
				}
				?>
			</div>
		</div>
	</div>

	<!-- ============ STUDENT STORIES ============ -->
	<div style="background:#fff;">
		<div style="max-width:1240px; margin:0 auto; padding:88px 32px;">
			<div style="text-align:center; margin-bottom:48px;">
				<div style="font-size:13px; font-weight:700; letter-spacing:2px; color:#0000A8; margin-bottom:14px;">STUDENT OUTCOMES</div>
				<h2 style="font-size:48px; font-weight:800; line-height:1.04; letter-spacing:-1.5px; margin:0;">They got in. You can too.</h2>
			</div>
			<div data-r="c3" style="display:grid; grid-template-columns:repeat(3,1fr); gap:26px;">
				<?php
				$stories = array(
					array( 'Whitney Njogu', 'Princeton', '1320 → 1500 SAT', $img['lib1'], 'AFEX prepped me with lessons and materials that gave me the concepts to ace the test. I came on the brink of giving up — and left with a 1500.' ),
					array( 'Jackeline Masetu', 'Bucknell', 'Full application support', $img['lib2'], 'I didn’t know much about applying to the US or Canada. AFEX guided me through school selection and essays until I secured my place.' ),
					array( 'Purity Wanjiku', 'Bryn Mawr', 'Early-deadline strategy', $img['pose'], 'The milestones and early deadlines they set meant I never rushed — which greatly contributed to my acceptance.' ),
				);
				foreach ( $stories as $t ) {
					?>
					<div style="border:1px solid #ECEEF6; border-radius:24px; overflow:hidden; box-shadow:0 30px 60px -42px rgba(12,16,36,.35); display:flex; flex-direction:column;">
						<div style="position:relative; aspect-ratio:16/10; background:#0000A8; background-image:url('<?php echo esc_url( $t[3] ); ?>'); background-size:cover; background-position:center;">
							<div style="position:absolute; left:16px; top:16px; background:#05084F; color:#fff; font-size:12px; font-weight:700; padding:6px 12px; border-radius:30px;">Accepted to <?php echo esc_html( $t[1] ); ?></div>
						</div>
						<div style="padding:24px; display:flex; flex-direction:column; flex:1;">
							<div style="display:inline-flex; align-self:flex-start; background:#EAEDFF; color:#0000A8; font-size:12px; font-weight:700; padding:5px 12px; border-radius:30px; margin-bottom:16px;"><?php echo esc_html( $t[2] ); ?></div>
							<p style="font-size:16px; font-weight:500; line-height:1.55; color:#2B2F45; margin:0 0 20px; flex:1;">“<?php echo esc_html( $t[4] ); ?>”</p>
							<div style="font-size:16px; font-weight:800; color:#0C1024;"><?php echo esc_html( $t[0] ); ?></div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</div>

	<!-- ============ NEWS ============ -->
	<div style="background:#F4F6FF; border-top:1px solid #ECEEF6;">
		<div style="max-width:1240px; margin:0 auto; padding:80px 32px;">
			<div style="display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:40px; flex-wrap:wrap;">
				<h2 style="font-size:40px; font-weight:800; letter-spacing:-1.2px; margin:0;">News &amp; articles</h2>
				<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" style="text-decoration:none; font-size:15px; font-weight:700; color:#0000A8;">View all articles →</a>
			</div>
			<div data-r="c3" style="display:grid; grid-template-columns:repeat(3,1fr); gap:26px;">
				<?php
				$news_img  = 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/511.jpg';
				$wide_img  = 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Fat_African-American_Student_In_Library_original_371366-2048x1365.jpg';
				$news      = array();

				// Prefer real WordPress posts when they exist; otherwise show the designed defaults.
				$recent = get_posts( array( 'numberposts' => 3 ) );
				if ( $recent ) {
					foreach ( $recent as $p ) {
						$thumb = get_the_post_thumbnail_url( $p, 'large' );
						$news[] = array(
							'date'  => get_the_date( 'F j, Y', $p ),
							'title' => get_the_title( $p ),
							'img'   => $thumb ? $thumb : $news_img,
							'href'  => get_permalink( $p ),
						);
					}
				} else {
					$news = array(
						array( 'date' => 'February 10, 2026', 'title' => 'Choosing the Right University: Why “Best-Fit” Matters More Than “Best-Ranked”', 'img' => $wide_img, 'href' => home_url( '/?a=best-fit' ) ),
						array( 'date' => 'February 10, 2026', 'title' => 'When Should You Start Preparing for University Applications?', 'img' => $news_img, 'href' => home_url( '/?a=when-to-start' ) ),
						array( 'date' => 'February 9, 2026', 'title' => 'University Applications Are No Longer About Grades Alone', 'img' => $news_img, 'href' => home_url( '/?a=beyond-grades' ) ),
					);
				}

				foreach ( $news as $a ) {
					?>
					<a href="<?php echo esc_url( $a['href'] ); ?>" style="text-decoration:none; color:inherit; background:#fff; border:1px solid #ECEEF6; border-radius:20px; overflow:hidden; display:block;">
						<div style="aspect-ratio:16/10; background:#0000A8; background-image:url('<?php echo esc_url( $a['img'] ); ?>'); background-size:cover; background-position:center; overflow:hidden;"></div>
						<div style="padding:22px;">
							<div style="font-size:13px; font-weight:600; color:#9BA0B8; margin-bottom:10px;"><?php echo esc_html( $a['date'] ); ?></div>
							<div style="font-size:18px; font-weight:700; line-height:1.3; letter-spacing:-.3px; color:#0C1024;"><?php echo esc_html( $a['title'] ); ?></div>
							<div style="font-size:14px; font-weight:700; color:#0000A8; margin-top:14px;">Read article →</div>
						</div>
					</a>
					<?php
				}
				?>
			</div>
		</div>
	</div>

	<!-- ============ FINAL CTA ============ -->
	<div style="background:#fff; padding:30px 32px 90px;">
		<div data-pad="" style="max-width:1240px; margin:0 auto; position:relative; overflow:hidden; background:#0000A8; border-radius:32px; padding:74px 60px; text-align:center;">
			<div style="position:absolute; width:340px; height:340px; border-radius:50%; background:rgba(199,254,17,.16); top:-120px; right:-60px;"></div>
			<div style="position:absolute; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.07); bottom:-110px; left:-40px;"></div>
			<div style="position:relative;">
				<h2 style="font-size:46px; font-weight:800; line-height:1.05; letter-spacing:-1.4px; color:#fff; margin:0 auto 16px; max-width:640px;">Ready to build your admissions strategy?</h2>
				<p style="font-size:18px; font-weight:400; color:#C8CBEA; margin:0 auto 32px; max-width:480px;">Book a strategic consultation and let us map the path from where you are to where you want to be.</p>
				<a href="<?php echo esc_url( $consult ); ?>" style="text-decoration:none; display:inline-block; background:#C7FE11; color:#0C1024; font-size:17px; font-weight:800; padding:17px 36px; border-radius:46px; box-shadow:0 18px 40px -14px rgba(0,0,0,.4);">Book a Consultation</a>
			</div>
		</div>
	</div>

<?php
get_footer();
