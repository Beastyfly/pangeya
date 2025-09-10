<footer class="site__footer footer">
	
	<div class="footer__top">
		<a href="#success" class="popup-link" id="successBtn" style="opacity: 0; overflow: hidden; height: 0; width: 0;"></a>
		<div class="container">
			<div class="footer__info">
				<div class="footer__logo logo">
					<a href="<?php echo home_url('/') ?>" class="logo__link">
						<?php $logo = get_field('logo', 'option'); ?>
						<div class="logo__img">
							<?php include 'php-components/logo.php'; ?>
						</div>
					</a>
				</div>

				<div class="footer__contacts">
					<?php
					$rows = get_field('footer_contacts', pll_current_language('slug'));
					if ($rows) {
						echo '<div class="footer__contacts-list">';
						foreach ($rows as $row) {
					?>
							<div class="footer__contacts-item">
								<div class="footer__contacts-item-label"><?php echo $row['footer_contacts-item-label']; ?></div>

								<?php
								$subrow = $row['footer_contact'];
								if ($subrow) {
									foreach ($subrow as $subrow) {
										$type = $subrow['footer_contact-type'];
										echo '<div class="footer__contact">';
										if ($type == 'Телефон') :
											$phone = $subrow['footer_contact-link'];
											$regPhone =  preg_replace("/[^0-9]/", '', $phone);
											echo '<a href="tel:+' . $regPhone . '" class="footer__contacts-item-link footer__contacts-item-link--phone"><img src="' . get_field('contact-icon-phone', pll_current_language('slug')) . '" alt="">' . $phone . '</a>';
										elseif ($type == 'Почта') :
											echo '<a href="mailto:' . $subrow['footer_contact-link'] . '" class="footer__contacts-item-link footer__contacts-item-link--mail"><img src="' . get_field('contact-icon-mail', pll_current_language('slug')) . '" alt="">' . $subrow['footer_contact-link'] . '</a>';
										else :
											echo '<div class="footer__contacts-item-link"><img src="' . get_field('contact-icon-address', pll_current_language('slug')) . '" alt="">' . $subrow['footer_contact-link'] . '</div>';
										endif;
										echo '</div>';
									}
								}
								?>
							</div>
					<?php
						}
						echo '</div>';
					}
					?>

				</div>
				<div class="footer__social">
					<div class="footer__contacts-item-label"><?php the_field('social_label', pll_current_language('slug')); ?></div>
					<div class="footer__social-items">
						<?php
						$rows = get_field('social_items', pll_current_language('slug'));
						if ($rows) {
							foreach ($rows as $row) {
								$icon = $row['social_item-icon'];

								echo '<a href="' . $row['social_item-link'] . '" class="footer__social-item" target="_blank">';
								echo '<img src="' . $row['social_item-icon'] . '" alt="">';
								echo '</a>';
							}
						}
						?>
					</div>
				</div>
			</div>

			<div class="footer__top-bottom">
				<div class="footer__menu menu">
					<?php 
					$label = get_field('footer_menu-label', pll_current_language('slug'));
					if ( $label ) :
						echo '<div class="footer__menu-label footer__contacts-item-label">'. $label .'</div>';
					endif;
					
					wp_nav_menu([
						'theme_location'  => 'footer',
						'menu'            => '',
						'container'       => false,
						'menu_class'      => "footer__list menu__list",
					]);
					?>
				</div>

				<?php
				$rows = get_field('footer_contacts-country', pll_current_language('slug'));
				if ($rows) {
					echo '<div class="footer__contacts-country">';
					foreach ($rows as $row) {
						echo '<div class="footer__contacts-country-item">';
						echo '<div class="footer__contacts-country-item-label footer__contacts-item-label"> ' . $row['footer_contacts-country-label'] . '</div>';
						echo '<div class="footer__contacts-country-item-text"> ' . $row['footer_contacts-country-text'] . '</div>';
						echo '</div>';
					}
					echo '</div>';
				}
				?>

				<div class="footer__request">
					<div class="footer__request-label footer__contacts-item-label"><?php the_field('footer_request-label', pll_current_language('slug')); ?></div>
					<div class="footer__request-text"><?php the_field('footer_request-text', pll_current_language('slug')); ?></div>
					<?php 
						$emailShort = get_field('footer_request-shortcode', pll_current_language('slug'));
						echo do_shortcode($emailShort); 
					?>
				</div>
			</div>
		</div>
		<a id="quizLink" href="#quizRequest" class="quiz-link popup-link"></a>
	</div>
	<div class="footer__bottom">
		<div class="container">
			<div class="footer__copyright">@&nbsp;<?php echo date('Y'); ?></div>


			<?php
			$rows = get_field('footer_policy', pll_current_language('slug'));
			if ($rows) {
				echo '<div class="footer__policy">';
				foreach ($rows as $row) {
					$link = $row['footer_policy-link'];
					echo '<div class="footer__policy-link"><a href="' . $link['url'] . '">' . $link['title'] . '</a></div>';
				}
				echo '</div>';
			}
			?>
		</div>
	</div>
</footer>

<div class="modals">
	<div id="request" class="popup request">
		<div class="popup__body">
			<div class="popup__content">
				<a href="" class="popup__close"></a>
				<div class="request__form">
				<?php 
					$requestShort = get_field('front-feedback_shortcode', pll_current_language('slug'));
					echo do_shortcode($requestShort); 
				?>
				</div>
			</div>
		</div>
	</div>
	<div id="quiz" class="popup quiz">
		<div class="popup__body">
			<div class="popup__content">
				<a href="" class="popup__close"></a>
				<div class="quiz__form">
				<?php 
					$quizShort = get_field('quiz-request_shortcode', pll_current_language('slug'));
					echo do_shortcode($quizShort); 
				?>
				</div>
			</div>
		</div>
	</div>
	<div id="quizRequest" class="popup quiz quiz-request">
		<div class="popup__body">
			<div class="popup__content">
				<?php $image = get_field('quiz-request_image', pll_current_language('slug')); ?>
				<a href="" class="popup__close"></a>
				<div class="quiz-request__row">
					<div class="quiz-request__body">
						<h3 class="quiz-request__title popup__title"><?php the_field('quiz-request_title', pll_current_language('slug')); ?></h3>
						<div class="quiz-request__text _content"><?php the_field('quiz-request_text', pll_current_language('slug')); ?></div>
						<a href="#quiz" class="quiz-request__btn btn btn-bg popup-link"><?php the_field('quiz-request_btn', pll_current_language('slug')); ?></a>
					</div>
					<div class="quiz-request__image"><img src="<?php echo $image['url'] ?>" alt="<?php echo $image['alt'] ?>"></div>
				</div>
			</div>
		</div>
	</div>
	<div id="success" class="popup success">
		<div class="popup__body">
			<div class="popup__content">
				<a href="" class="popup__close"></a>

				<h2 class="success__title request__title title-subtitle-h1 popup__title"><?php the_field('success_title', pll_current_language('slug')); ?></h2>
				<div class="success__text request__text"><?php the_field('success_text', pll_current_language('slug')); ?></div>
				<a href="/" class="success__link form__button btn btn-bg"><?php the_field('success_link', pll_current_language('slug')); ?></a>
			</div>
		</div>
	</div>
</div>

</div>

<?php wp_footer(); ?>

<!-- Rating Mail.ru counter -->
<script type="text/javascript">
var _tmr = window._tmr || (window._tmr = []);
_tmr.push({id: "3237928", type: "pageView", start: (new Date()).getTime(), pid: "USER_ID"});
(function (d, w, id) {
  if (d.getElementById(id)) return;
  var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
  ts.src = "https://top-fwz1.mail.ru/js/code.js";
  var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
  if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
})(document, window, "topmailru-code");
</script><noscript><div>
<img src="https://top-fwz1.mail.ru/counter?id=3237928;js=na" style="border:0;position:absolute;left:-9999px;" alt="Top.Mail.Ru" />
</div></noscript>
<!-- //Rating Mail.ru counter -->

</body>

</html>