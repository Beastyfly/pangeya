<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

echo "<h2>Создание инфоблока контактов</h2>";

// Проверяем, существует ли уже инфоблок контактов
$rsIBlock = CIBlock::GetList(
    [],
    [
        'TYPE' => 'content',
        'CODE' => 'contacts',
        'ACTIVE' => 'Y'
    ]
);

if ($existingIBlock = $rsIBlock->Fetch()) {
    echo "<p style='color: orange;'>⚠️ Инфоблок контактов уже существует (ID: {$existingIBlock['ID']}, Название: {$existingIBlock['NAME']})</p>";
    echo "<p>Если нужно пересоздать инфоблок, сначала удалите существующий в административной панели.</p>";
    exit;
}

try {
    // Создаем инфоблок
    $iblock = new CIBlock();
    
    $arFields = [
        "ACTIVE" => "Y",
        "NAME" => "Контакты",
        "CODE" => "contacts",
        "IBLOCK_TYPE_ID" => "content",
        "LID" => "s1", // ID сайта, обычно s1
        "SORT" => 500,
        "DESCRIPTION" => "Инфоблок для хранения контактной информации компании",
        "DESCRIPTION_TYPE" => "text",
        "LIST_PAGE_URL" => "/contacts/",
        "DETAIL_PAGE_URL" => "/contacts/#ELEMENT_CODE#/",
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
        "XML_ID" => "contacts",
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
        "ELEMENTS_NAME" => "Контакты",
        "ELEMENT_NAME" => "Контакт",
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
            ]
        ]
    ];
    
    $iblockId = $iblock->Add($arFields);
    
    if ($iblockId) {
        echo "<p style='color: green;'>✅ Инфоблок успешно создан (ID: $iblockId)</p>";
        
        // Создаем свойства инфоблока
        $properties = [
            [
                "NAME" => "Телефон",
                "CODE" => "PHONE",
                "PROPERTY_TYPE" => "S",
                "SORT" => 100,
                "IS_REQUIRED" => "N",
                "FILTRABLE" => "Y",
                "SEARCHABLE" => "Y",
                "HINT" => "Номер телефона для связи"
            ],
            [
                "NAME" => "Email",
                "CODE" => "EMAIL",
                "PROPERTY_TYPE" => "S",
                "SORT" => 200,
                "IS_REQUIRED" => "N",
                "FILTRABLE" => "Y",
                "SEARCHABLE" => "Y",
                "HINT" => "Адрес электронной почты"
            ],
            [
                "NAME" => "Адрес",
                "CODE" => "ADDRESS",
                "PROPERTY_TYPE" => "S",
                "SORT" => 300,
                "IS_REQUIRED" => "N",
                "FILTRABLE" => "Y",
                "SEARCHABLE" => "Y",
                "HINT" => "Физический адрес"
            ],
            [
                "NAME" => "Ссылка на карту",
                "CODE" => "ADDRESS_LINK",
                "PROPERTY_TYPE" => "S",
                "SORT" => 400,
                "IS_REQUIRED" => "N",
                "FILTRABLE" => "N",
                "SEARCHABLE" => "N",
                "HINT" => "Ссылка на карту (Google Maps, Yandex Maps и т.д.)"
            ]
        ];
        
        echo "<h3>Создание свойств инфоблока:</h3>";
        $propSuccessCount = 0;
        
        foreach ($properties as $property) {
            $prop = new CIBlockProperty();
            $property['IBLOCK_ID'] = $iblockId;
            
            if ($propId = $prop->Add($property)) {
                echo "<p style='color: green;'>✅ Создано свойство: {$property['NAME']} (ID: $propId)</p>";
                $propSuccessCount++;
            } else {
                echo "<p style='color: red;'>❌ Ошибка создания свойства {$property['NAME']}: {$prop->LAST_ERROR}</p>";
            }
        }
        
        echo "<hr>";
        echo "<h3>Результаты создания инфоблока:</h3>";
        echo "<p><strong>Инфоблок:</strong> Создан (ID: $iblockId)</p>";
        echo "<p><strong>Свойства:</strong> Создано $propSuccessCount из " . count($properties) . "</p>";
        
        if ($propSuccessCount == count($properties)) {
            echo "<p style='color: green;'><strong>✅ Инфоблок контактов полностью настроен!</strong></p>";
            echo "<p><strong>Следующие шаги:</strong></p>";
            echo "<ul>";
            echo "<li>Обновите файл <code>contacts/index.php</code>, заменив IBLOCK_ID на $iblockId</li>";
            echo "<li>Запустите скрипт <code>import_contacts.php</code> для добавления данных</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: orange;'><strong>⚠️ Инфоблок создан, но не все свойства добавлены</strong></p>";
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
echo "<li><strong>Код:</strong> contacts</li>";
echo "<li><strong>Название:</strong> Контакты</li>";
echo "<li><strong>Элементы:</strong> Контакты</li>";
echo "<li><strong>Свойства:</strong> PHONE, EMAIL, ADDRESS, ADDRESS_LINK</li>";
echo "</ul>";
?>
