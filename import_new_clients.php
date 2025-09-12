<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

// ID инфоблока для клиентов (из clients/index.php видно, что используется IBLOCK_ID = "3")
$iblockId = 3;

// Данные клиентов, извлеченные из предоставленного HTML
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

echo "<h2>Импорт новых клиентов</h2>";
echo "<p>Начинаем добавление " . count($clients) . " клиентов в инфоблок ID: $iblockId</p>";

$successCount = 0;
$errorCount = 0;

foreach ($clients as $index => $client) {
    echo "<div style='margin: 10px 0; padding: 10px; border: 1px solid #ddd;'>";
    echo "<strong>" . ($index + 1) . ". " . htmlspecialchars($client['NAME']) . "</strong><br>";
    echo "Сайт: " . htmlspecialchars($client['SITE']) . "<br>";
    
    try {
        // Скачиваем картинку во временный файл
        $tmpFile = tempnam(sys_get_temp_dir(), 'client_img_' . $index);
        
        // Загружаем изображение с внешнего URL
        $imageContent = file_get_contents($client['PREVIEW_PICTURE']);
        if ($imageContent === false) {
            throw new Exception("Не удалось загрузить изображение");
        }
        
        file_put_contents($tmpFile, $imageContent);
        
        // Создаем массив файла для Bitrix
        $arPicture = CFile::MakeFileArray($tmpFile);
        $arPicture['name'] = basename($client['PREVIEW_PICTURE']);
        
        // Проверяем, существует ли уже такой клиент
        $rsElements = CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => $iblockId,
                'NAME' => $client['NAME']
            ],
            false,
            false,
            ['ID', 'NAME']
        );
        
        if ($existingElement = $rsElements->Fetch()) {
            echo "<span style='color: orange;'>⚠️ Клиент уже существует (ID: {$existingElement['ID']})</span><br>";
            unlink($tmpFile);
            continue;
        }
        
        // Создаем новый элемент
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
            echo "<span style='color: green;'>✅ Успешно добавлен (ID: $PRODUCT_ID)</span><br>";
            $successCount++;
        } else {
            echo "<span style='color: red;'>❌ Ошибка: " . $el->LAST_ERROR . "</span><br>";
            $errorCount++;
        }
        
        // Удаляем временный файл
        unlink($tmpFile);
        
    } catch (Exception $e) {
        echo "<span style='color: red;'>❌ Ошибка: " . $e->getMessage() . "</span><br>";
        $errorCount++;
        
        // Удаляем временный файл в случае ошибки
        if (isset($tmpFile) && file_exists($tmpFile)) {
            unlink($tmpFile);
        }
    }
    
    echo "</div>";
}

echo "<hr>";
echo "<h3>Результаты импорта:</h3>";
echo "<p><strong>Успешно добавлено:</strong> $successCount клиентов</p>";
echo "<p><strong>Ошибок:</strong> $errorCount</p>";
echo "<p><strong>Всего обработано:</strong> " . count($clients) . " клиентов</p>";

if ($successCount > 0) {
    echo "<p style='color: green;'><strong>Импорт завершен успешно!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>Импорт завершен с ошибками.</strong></p>";
}
?>
