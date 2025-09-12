<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

$iblockId = 5; // ID инфоблока контактов

$contacts = [
    [
        'NAME' => 'Отдел продаж',
        'PHONE' => '',
        'EMAIL' => 'sales@pangeyagroup.com',
        'ADDRESS' => '',
        'ADDRESS_LINK' => '',
    ],
    [
        'NAME' => 'Европа',
        'PHONE' => '+37255508488',
        'EMAIL' => 'europe@pangeyagroup.com',
        'ADDRESS' => 'Address: Harju maakond, Tallinn, Kesklinna linnaosa, Narva mnt 5, 10117',
        'ADDRESS_LINK' => 'https://goo.gl/maps/RvoBji5AHo4hsJwA8',
    ],
    [
        'NAME' => 'США',
        'PHONE' => '+37255508488',
        'EMAIL' => 'usa@pangeyagroup.com',
        'ADDRESS' => 'Address: 12520 SW Gem lale Beaverton, OR 97005-1363',
        'ADDRESS_LINK' => '',
    ],
    [
        'NAME' => 'Латинская Америка',
        'PHONE' => '+551130145768',
        'EMAIL' => 'southamerica@pangeyagroup.com',
        'ADDRESS' => 'Address: CEP: 09715-250  Rua Itagibá de Almeida, 54 - Cebtro São Bernardo do Campo/São Paulo - Brasil',
        'ADDRESS_LINK' => '',
    ],
    [
        'NAME' => 'Азия',
        'PHONE' => '+37255508488',
        'EMAIL' => 'asia@pangeyagroup.com',
        'ADDRESS' => 'Address: KAITAK TOWER, 47/352 Popular Rd., Banmai, Pakkret, Nonthaburi, Thailand, 11120',
        'ADDRESS_LINK' => 'https://goo.gl/maps/JgsXrVJNRYvUMok37',
    ],
];

foreach ($contacts as $contact) {
    $el = new CIBlockElement;
    $arLoadProductArray = [
        "IBLOCK_ID"      => $iblockId,
        "NAME"           => $contact['NAME'],
        "ACTIVE"         => "Y",
        "PROPERTY_VALUES"=> [
            "PHONE" => $contact['PHONE'],
            "EMAIL" => $contact['EMAIL'],
            "ADDRESS" => $contact['ADDRESS'],
            "ADDRESS_LINK" => $contact['ADDRESS_LINK'],
        ],
    ];
    if ($PRODUCT_ID = $el->Add($arLoadProductArray)) {
        echo "Добавлен контакт: {$contact['NAME']}<br>";
    } else {
        echo "Ошибка: {$el->LAST_ERROR}<br>";
    }
}
?>
