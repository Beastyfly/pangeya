<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>


<?php

use Bitrix\Main\Page\Asset;
print_r($arResult);
// Подключаем jQuery через CDN ДО других скриптов
Asset::getInstance()->addString("<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>");

// Подключаем Swiper (нужен старым скриптам сайта)
Asset::getInstance()->addString("<link rel='stylesheet' href='https://unpkg.com/swiper@8/swiper-bundle.min.css' />");
Asset::getInstance()->addString("<script src='https://unpkg.com/swiper@8/swiper-bundle.min.js'></script>");

// Подключаем Vue и наш скрипт
Asset::getInstance()->addJs('https://unpkg.com/vue@3/dist/vue.global.prod.js');
Asset::getInstance()->addJs($templateFolder . '/script.js');
Asset::getInstance()->addCss($templateFolder . '/style.css');
?>

<div style="display:none"><div class="swiper"><div class="swiper-wrapper"></div></div></div>

<div id="marketplace-app">
    <!-- Vue-приложение отрендерится здесь -->
</div> 