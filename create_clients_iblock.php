<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

echo "<h2>Создание инфоблока клиентов</h2>";

// Проверяем, существует ли уже инфоблок клиентов
$rsIBlock = CIBlock::GetList(
    [],
    [
        'TYPE' => 'content',
        'CODE' => 'clients',
        'ACTIVE' => 'Y'
    ]
);

if ($existingIBlock = $rsIBlock->Fetch()) {
    echo "<p style='color: orange;'>⚠️ Инфоблок клиентов уже существует (ID: {$existingIBlock['ID']}, Название: {$existingIBlock['NAME']})</p>";
    echo "<p>Если нужно пересоздать инфоблок, сначала удалите существующий в административной панели.</p>";
    exit;
}

try {
    // Создаем инфоблок
    $iblock = new CIBlock();
    
    $arFields = [
        "ACTIVE" => "Y",
        "NAME" => "Клиенты",
        "CODE" => "clients",
        "IBLOCK_TYPE_ID" => "content",
        "LID" => "s1",
        "SORT" => 500,
        "DESCRIPTION" => "Инфоблок для хранения информации о клиентах компании",
        "DESCRIPTION_TYPE" => "text",
        "LIST_PAGE_URL" => "/clients/",
        "DETAIL_PAGE_URL" => "/clients/#ELEMENT_CODE#/",
        "SECTION_PAGE_URL" => "",
        "CANONICAL_PAGE_URL" => "",
        "PICTURE" => "",
        "DESCRIPTION_TYPE" => "text",
        "RSS_TTL" => 24,
        "RSS_ACTIVE" => "Y",
        "RSS_FILE_ACTIVE" => "N",
        "RSS_FILE_LIMIT" => "",
        "RSS_FILE_DAYS" => "",
        "RSS_YANDEX_ACTIVE" => "N",
        "XML_ID" => "clients",
        "TMP_ID" => "",
        "INDEX_ELEMENT" => "Y",
        "INDEX_SECTION" => "N",
        "WORKFLOW" => "Y",
        "BIZPROC" => "N",
        "SECTION_CHOOSER" => "N",
        "LIST_MODE" => "",
        "RIGHTS_MODE" => "S",
        "SECTION_PROPERTY" => "N",
        "PROPERTY_INDEX" => "N",
        "VERSION" => 1,
        "LAST_CONV_ELEMENT" => 0,
        "SOCNET_GROUP_ID" => "",
        "EDIT_FILE_BEFORE" => "",
        "EDIT_FILE_AFTER" => "",
        "SECTIONS_NAME" => "Разделы",
        "SECTION_NAME" => "Раздел",
        "ELEMENTS_NAME" => "Клиенты",
        "ELEMENT_NAME" => "Клиент",
        "FULLTEXT_INDEX" => "N",
        "FIELDS" => [
            "ACTIVE" => [
                "IS_REQUIRED" => "Y",
                "DEFAULT_VALUE" => "Y"
            ],
            "NAME" => [
                "IS_REQUIRED" => "Y",
                "DEFAULT_VALUE" => ""
            ],
            "SORT" => [
                "IS_REQUIRED" => "N",
                "DEFAULT_VALUE" => "500"
            ],
            "PREVIEW_PICTURE" => [
                "IS_REQUIRED" => "N",
                "DEFAULT_VALUE" => ""
            ],
            "PREVIEW_TEXT" => [
                "IS_REQUIRED" => "N",
                "DEFAULT_VALUE" => ""
            ]
        ]
    ];
    
    $iblockId = $iblock->Add($arFields);
    
    if ($iblockId) {
        echo "<p style='color: green;'>✅ Инфоблок успешно создан (ID: $iblockId)</p>";
        
        // Создаем свойство "Сайт"
        $prop = new CIBlockProperty();
        $property = [
            "IBLOCK_ID" => $iblockId,
            "NAME" => "Сайт",
            "CODE" => "SITE",
            "PROPERTY_TYPE" => "S",
            "SORT" => 100,
            "IS_REQUIRED" => "N",
            "FILTRABLE" => "Y",
            "SEARCHABLE" => "Y",
            "HINT" => "URL сайта клиента"
        ];
        
        if ($propId = $prop->Add($property)) {
            echo "<p style='color: green;'>✅ Создано свойство: {$property['NAME']} (ID: $propId)</p>";
            echo "<hr>";
            echo "<h3>Результаты создания инфоблока:</h3>";
            echo "<p><strong>Инфоблок:</strong> Создан (ID: $iblockId)</p>";
            echo "<p><strong>Свойство:</strong> Создано (Сайт)</p>";
            echo "<p style='color: green;'><strong>✅ Инфоблок клиентов полностью настроен!</strong></p>";
            echo "<p><strong>Следующие шаги:</strong></p>";
            echo "<ul>";
            echo "<li>Обновите файл <code>clients/index.php</code>, заменив IBLOCK_ID на $iblockId</li>";
            echo "<li>Запустите скрипт <code>import_new_clients.php</code> для добавления данных</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>❌ Ошибка создания свойства: {$prop->LAST_ERROR}</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Ошибка создания инфоблока: {$iblock->LAST_ERROR}</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Исключение: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Информация о созданном инфоблоке:</h3>";
echo "<ul>";
echo "<li><strong>Тип:</strong> content</li>";
echo "<li><strong>Код:</strong> clients</li>";
echo "<li><strong>Название:</strong> Клиенты</li>";
echo "<li><strong>Элементы:</strong> Клиенты</li>";
echo "<li><strong>Поля:</strong> NAME, PREVIEW_TEXT, PREVIEW_PICTURE</li>";
echo "<li><strong>Свойства:</strong> SITE</li>";
echo "</ul>";
?>
