<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Page\Asset;
?><!doctype html>

<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="c88973edd058f3df"/>
    <meta name="google-site-verification" content="5C41MfvGxby0X7My9ByPivTTW_bDDhzVvBSv8na5pcA"/>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-W26H3CJ');</script>
    <!-- End Google Tag Manager -->
    <?php
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/style.css");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/script.js");
    $APPLICATION->ShowHead();
    echo '<link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/css/style.css">';
    ?>
    <script src="https://s.sdelka.biz/19641782.js" async></script>
</head>
<body>
<?php $APPLICATION->ShowPanel(); ?>
<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W26H3CJ"
            height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="site__wrap">
    <header class="site__header header lock-padding">
        <div class="header__container container">
            <div class="header__body">
                <div class="header__logo logo">
                    <a href="/" class="logo__link">
                        <div class="logo__img">
                            <?php include($_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/php-components/logo.php"); ?>
                        </div>
                    </a>
                </div>
                <div class="header__wrapper">
                    <div class="header__language header__language--mobile menu">
                        <?php
                        // Здесь можно подключить компонент меню для языков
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
                    $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "header",
                        array(
                            "ROOT_MENU_TYPE" => "top",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_CACHE_GET_VARS" => array(),
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "",
                            "USE_EXT" => "N",
                            "DELAY" => "N",
                            "ALLOW_MULTI_SELECT" => "N"
                        ),
                        false
                    );
                    ?>
                    <div class="header__language header__language--desk menu">
                        <ul id="menu-lang-menu-1" class="">
                            <li class="pll-parent-menu-item menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-26">
                                <a href="#pll_switcher"><img src="/wp-content/polylang/ru_RU.png" title="Рус" alt="Рус"><span
                                            style="margin-left:0.3em;">Рус</span></a>
                                <ul class="sub-menu">
                                    <li class="lang-item lang-item-2 lang-item-ru lang-item-first current-lang menu-item menu-item-type-custom menu-item-object-custom menu-item-26-ru">
                                        <a href="https://pangeyagroup.com/ru/news/samovyvoz-dostupen-v-bolshinstve-krupnyh-evropejskih-internet-magazinov/"
                                           hreflang="ru-RU" lang="ru-RU"><img src="https://pangeyagroup.com/wp-content/polylang/ru_RU.png"
                                                                              title="Рус" alt="Рус"><span
                                                    style="margin-left:0.3em;">Рус</span></a></li>
                                    <li class="lang-item lang-item-5 lang-item-en no-translation menu-item menu-item-type-custom menu-item-object-custom menu-item-26-en">
                                        <a href="https://pangeyagroup.com/en/" hreflang="en-US" lang="en-US"><img
                                                    src="https://pangeyagroup.com/wp-content/polylang/en_US.png" title="En" alt="En"><span
                                                    style="margin-left:0.3em;">En</span></a></li>
                                </ul>
                                <span class="menu__arrow"><i class="icon-menu-arrow"></i></span></li>
                        </ul>
                    </div>
                    <div class="header__phone">
                        <div class="header__phone-icon">
                            <img src="<?= SITE_TEMPLATE_PATH ?>/img/phone-icon.png" alt="">
                        </div>
                        <div class="header__phone-content">
                            <a href="tel:+79999999999" class="header__phone-link">+7 (999) 999-99-99</a>
                            <a href="#request" class="header__phone-label popup-link">Заказать звонок</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <main class="site__main">
        <div class="content">