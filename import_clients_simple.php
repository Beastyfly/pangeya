<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

$iblockId = 3; // ID инфоблока клиентов

$clients = [
    [
        'NAME' => 'Yandex AppMetrica',
        'SITE' => 'https://appmetrica.yandex.ru/about',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.44.42.png.webp',
        'PREVIEW_TEXT' => 'AppMetrica — бесплатная платформа от Yandex для аналитики мобильных приложений и отслеживания рекламы в реальном времени.',
    ],
    [
        'NAME' => 'Social Links',
        'SITE' => 'https://sociallinks.io/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.41.05.png.webp',
        'PREVIEW_TEXT' => 'Social Links — международная компания, специализирующаяся на поиске и анализе данных из открытых источников (OSINT).',
    ],
    [
        'NAME' => 'Intis Telecom',
        'SITE' => 'https://www.intistele.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.35.00.png.webp',
        'PREVIEW_TEXT' => 'Intis Telecom — международная телекоммуникационная компания, специализирующаяся на SMS- и бизнес-месседжинге.',
    ],
    [
        'NAME' => 'RockDale',
        'SITE' => 'https://rockdale.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.18.48.png.webp',
        'PREVIEW_TEXT' => 'Rockdale — бренд современных музыкальных инструментов и аксессуаров, объединяющий качество, стиль и доступность.',
    ],
    [
        'NAME' => 'La\'dor',
        'SITE' => 'https://en.lador.co.kr/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.27.03.png.webp',
        'PREVIEW_TEXT' => 'La\'dor —южнокорейская компания, специализирующаяся на производстве профессиональных средств для ухода за волосами и кожей головы.',
    ],
    [
        'NAME' => 'Hell Energy',
        'SITE' => 'https://www.hellenergy.com/in/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2025/09/snimok-ekrana-2025-09-05-v-19.24.52.png.webp',
        'PREVIEW_TEXT' => 'HELL ENERGY — международная компания, специализирующаяся на производстве энергетических напитков, кофейных напитков и газированных безалкогольных напитков.',
    ],
    [
        'NAME' => 'Napapijri',
        'SITE' => 'https://www.napapijri.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/snimok-ekrana-2025-09-05-v-19.23.13.png.webp',
        'PREVIEW_TEXT' => 'Бренд, вдохновленный изысканностью великих экспедиций и бесстрашными исследователями. Продукция Napapijri — повседневная одежда, сумки, обувь и аксессуары премиум-класса.',
    ],
];

foreach ($clients as $client) {
    $tmpFile = tempnam(sys_get_temp_dir(), 'client_img');
    file_put_contents($tmpFile, file_get_contents($client['PREVIEW_PICTURE']));
    $arPicture = CFile::MakeFileArray($tmpFile);
    $arPicture['name'] = basename($client['PREVIEW_PICTURE']);

    $el = new CIBlockElement;
    $arLoadProductArray = [
        "IBLOCK_ID"      => $iblockId,
        "NAME"           => $client['NAME'],
        "ACTIVE"         => "Y",
        "PREVIEW_TEXT"   => $client['PREVIEW_TEXT'],
        "PREVIEW_PICTURE"=> $arPicture,
        "PROPERTY_VALUES"=> [
            "SITE" => $client['SITE'],
        ],
    ];
    if ($PRODUCT_ID = $el->Add($arLoadProductArray)) {
        echo "Добавлен: {$client['NAME']}<br>";
    } else {
        echo "Ошибка: {$el->LAST_ERROR}<br>";
    }
    unlink($tmpFile);
}
?>
