<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Маркетплейсы");
?>
    <section class="preview1 ibg" style="background-image: url('/upload/2021/08/preview-4.png');"><div class="container"><img src="https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/08/preview-4.png.webp" alt=""><h1 class="preview1__title title-h2">Маркетплейсы</h1><div class="preview1__text _content"><p>Выберите страны и категории товаров — посмотрите, какие торговые площадки соответствуют вашим потребностям</p>
            </div></div></section>
<?php
// Список маркетплейсов из инфоблока «Маркетплейсы» (ID = 8)
$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'marketplace',          // используем новый шаблон
    [
        'IBLOCK_TYPE'   => 'marketPlace', // тип инфоблока
        'IBLOCK_ID'     => '8',           // ID инфоблока «Маркетплейсы»

        // Параметры выборки
        'NEWS_COUNT'          => '1000',
        'SORT_BY1'            => 'SORT',
        'SORT_ORDER1'         => 'ASC',
        'SORT_BY2'            => 'ID',
        'SORT_ORDER2'         => 'DESC',

        // Не используем фильтр
        'FILTER_NAME'         => '',

        // Поля/свойства, необходимые в шаблоне
        'FIELD_CODE'          => ['ID', 'NAME', 'PREVIEW_PICTURE', 'DETAIL_PAGE_URL'],
        'PROPERTY_CODE'       => ['CATEGORY', 'COUNTRY'], // Оставляем оба свойства для фильтрации

        // Остальные стандартные настройки
        'CHECK_DATES'         => 'Y',
        'CACHE_TYPE'          => 'A',
        'CACHE_TIME'          => '36000000',
        'CACHE_FILTER'        => 'N',
        'CACHE_GROUPS'        => 'Y',

        'SET_TITLE'           => 'Y',
        'SET_BROWSER_TITLE'   => 'N',
        'SET_META_KEYWORDS'   => 'N',
        'SET_META_DESCRIPTION'=> 'N',
        'SET_LAST_MODIFIED'   => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'ADD_SECTIONS_CHAIN'  => 'N',

        'DISPLAY_TOP_PAGER'   => 'N',
        'DISPLAY_BOTTOM_PAGER'=> 'Y',
        'PAGER_SHOW_ALWAYS'   => 'N',
        'PAGER_TEMPLATE'      => '',
    ],
    false
);
?>
    <section id="solutions" class="solutions" style="background-image: url('upload/2021/05/solutions-sm-scaled.jpg');"><div class="container"><div class="solutions__row"><div class="solutions__left"><h2 class="solutions__title title-h2 _content"><p><span style="color: #ffe600;">Готовые решения<br>
</span>найдутся для каждого!</p>
                    </h2></div><div class="solutions__right"><div class="solutions__text title-subtitle-h2">Нам есть что предложить как крупным участникам рынка, так и развивающимся брендам.</div><div class="solutions__btn"><a href="#quiz" class="btn btn-bg popup-link" target="">Подобрать оптимальный пакет услуг</a></div></div></div></div></section>

    <?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>