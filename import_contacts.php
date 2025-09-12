<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

// ID инфоблока для контактов (из contacts/index.php видно, что используется IBLOCK_ID = "5")
$iblockId = 5;

// Данные контактов, извлеченные из предоставленного HTML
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

echo "<h2>Импорт контактов</h2>";
echo "<p>Начинаем добавление " . count($contacts) . " контактов в инфоблок ID: $iblockId</p>";

$successCount = 0;
$errorCount = 0;

foreach ($contacts as $index => $contact) {
    echo "<div style='margin: 10px 0; padding: 10px; border: 1px solid #ddd;'>";
    echo "<strong>" . ($index + 1) . ". " . htmlspecialchars($contact['NAME']) . "</strong><br>";
    
    if ($contact['PHONE']) {
        echo "Телефон: " . htmlspecialchars($contact['PHONE']) . "<br>";
    }
    if ($contact['EMAIL']) {
        echo "Email: " . htmlspecialchars($contact['EMAIL']) . "<br>";
    }
    if ($contact['ADDRESS']) {
        echo "Адрес: " . htmlspecialchars($contact['ADDRESS']) . "<br>";
    }
    if ($contact['ADDRESS_LINK']) {
        echo "Ссылка на карту: " . htmlspecialchars($contact['ADDRESS_LINK']) . "<br>";
    }
    
    try {
        // Проверяем, существует ли уже такой контакт
        $rsElements = CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => $iblockId,
                'NAME' => $contact['NAME']
            ],
            false,
            false,
            ['ID', 'NAME']
        );
        
        if ($existingElement = $rsElements->Fetch()) {
            echo "<span style='color: orange;'>⚠️ Контакт уже существует (ID: {$existingElement['ID']})</span><br>";
            continue;
        }
        
        // Создаем новый элемент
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
            echo "<span style='color: green;'>✅ Успешно добавлен (ID: $PRODUCT_ID)</span><br>";
            $successCount++;
        } else {
            echo "<span style='color: red;'>❌ Ошибка: " . $el->LAST_ERROR . "</span><br>";
            $errorCount++;
        }
        
    } catch (Exception $e) {
        echo "<span style='color: red;'>❌ Ошибка: " . $e->getMessage() . "</span><br>";
        $errorCount++;
    }
    
    echo "</div>";
}

echo "<hr>";
echo "<h3>Результаты импорта контактов:</h3>";
echo "<p><strong>Успешно добавлено:</strong> $successCount контактов</p>";
echo "<p><strong>Ошибок:</strong> $errorCount</p>";
echo "<p><strong>Всего обработано:</strong> " . count($contacts) . " контактов</p>";

if ($successCount > 0) {
    echo "<p style='color: green;'><strong>Импорт контактов завершен успешно!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>Импорт контактов завершен с ошибками.</strong></p>";
}

echo "<hr>";
echo "<h3>Примечание:</h3>";
echo "<p>Социальные сети (Facebook, Instagram, VK, LinkedIn) в данном скрипте не импортируются, так как они захардкожены в шаблоне <code>contacts/template.php</code>.</p>";
echo "<p>Если нужно сделать их динамическими, потребуется создать отдельный инфоблок для социальных сетей.</p>";
?>
