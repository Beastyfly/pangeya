<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pangeya
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	
<head>
	<meta name="yandex-verification" content="c88973edd058f3df" />
    <meta name="google-site-verification" content="5C41MfvGxby0X7My9ByPivTTW_bDDhzVvBSv8na5pcA" />
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-W26H3CJ');</script>
<!-- End Google Tag Manager -->
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	

	<?php wp_head(); ?>
	<script src="https://s.sdelka.biz/19641782.js" async></script>
</head>

<body <?php body_class(); ?>>
	<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W26H3CJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
	<?php wp_body_open(); ?>
	<div class="site__wrap">
		<header class="site__header header lock-padding">
			<div class="header__container container">
				<div class="header__body">
					<div class="header__logo logo">
						<a href="<?php echo home_url('/') ?>" class="logo__link">
							<?php $logo = get_field('logo', 'option'); ?>
							<div class="logo__img">
								<?php include 'php-components/logo.php'; ?>
							</div>
						</a>
					</div>

					<div class="header__wrapper">
						<div class="header__language header__language--mobile menu">
							<?php
							wp_nav_menu([
								'theme_location'  => 'lang',
								// 'menu'			  => 'Header mobile lang menu',
								'menu'			  => 'Lang menu',
								'container'       => false,
								'menu_class'      => "",
							]);
							?>
						</div>

						<div class="header__burger">
							<div class="header__burger-inner">
								<span></span>
							</div>
						</div>
					</div>

					<nav class="header__menu menu">
						<?php
						wp_nav_menu([
							'theme_location'  => 'header',
							'menu'            => '',
							'container'       => false,
							'menu_class'      => "header__list menu__list",
						]);
						?>

						<div class="header__language header__language--desk menu">
							<?php
							wp_nav_menu([
								'theme_location'  => 'lang',
								'menu'			  => 'Lang menu',
								'container'       => false,
								'menu_class'      => "",
							]);
							?>
						</div>

						<div class="header__phone">
							<div class="header__phone-icon">
								<img src="<?php the_field('header_phone-icon', pll_current_language('slug')); ?>" alt="">
							</div>
							<div class="header__phone-content">
								<?php $phone = get_field('header_phone-link', pll_current_language('slug'));
								$phone =  preg_replace("/[^0-9]/", '', $phone); ?>
								<a href="tel:<?php print_r('+' . $phone); ?>" class="header__phone-link"><?php the_field('header_phone-link', pll_current_language('slug')); ?></a>
								<a href="#request" class="header__phone-label popup-link"><?php the_field('header_phone-label', pll_current_language('slug')); ?></a>
							</div>
						</div>


					</nav>
				</div>
			</div>
		</header>