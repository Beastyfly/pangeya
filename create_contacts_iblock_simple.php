<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

// Создаем инфоблок
$iblock = new CIBlock();

$arFields = [
    "ACTIVE" => "Y",
    "NAME" => "Контакты",
    "CODE" => "contacts",
    "IBLOCK_TYPE_ID" => "content",
    "LID" => "s1",
    "SORT" => 500,
    "DESCRIPTION" => "Инфоблок для хранения контактной информации компании",
    "DESCRIPTION_TYPE" => "text",
    "LIST_PAGE_URL" => "/contacts/",
    "DETAIL_PAGE_URL" => "/contacts/#ELEMENT_CODE#/",
    "XML_ID" => "contacts",
    "INDEX_ELEMENT" => "Y",
    "INDEX_SECTION" => "N",
    "WORKFLOW" => "Y",
    "BIZPROC" => "N",
    "RIGHTS_MODE" => "S",
    "SECTION_PROPERTY" => "N",
    "PROPERTY_INDEX" => "N",
    "VERSION" => 1,
    "ELEMENTS_NAME" => "Контакты",
    "ELEMENT_NAME" => "Контакт"
];

$iblockId = $iblock->Add($arFields);

if ($iblockId) {
    echo "Инфоблок создан с ID: $iblockId<br>";
    
    // Создаем свойства
    $properties = [
        ["NAME" => "Телефон", "CODE" => "PHONE", "PROPERTY_TYPE" => "S"],
        ["NAME" => "Email", "CODE" => "EMAIL", "PROPERTY_TYPE" => "S"],
        ["NAME" => "Адрес", "CODE" => "ADDRESS", "PROPERTY_TYPE" => "S"],
        ["NAME" => "Ссылка на карту", "CODE" => "ADDRESS_LINK", "PROPERTY_TYPE" => "S"]
    ];
    
    foreach ($properties as $property) {
        $prop = new CIBlockProperty();
        $property['IBLOCK_ID'] = $iblockId;
        
        if ($propId = $prop->Add($property)) {
            echo "Создано свойство: {$property['NAME']} (ID: $propId)<br>";
        } else {
            echo "Ошибка создания свойства {$property['NAME']}: {$prop->LAST_ERROR}<br>";
        }
    }
} else {
    echo "Ошибка создания инфоблока: {$iblock->LAST_ERROR}<br>";
}
?>
