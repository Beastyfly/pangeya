<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

// Проверяем инфоблок маркетплейсов (ID = 8)
$iblockId = 8;

echo '<h2>Проверка инфоблока маркетплейсов</h2>';

// Проверяем существование инфоблока
$iblock = CIBlock::GetByID($iblockId)->GetNext();
if ($iblock) {
    echo '<p><strong>Инфоблок найден:</strong> ' . $iblock['NAME'] . ' (ID: ' . $iblock['ID'] . ')</p>';
    echo '<p><strong>Код инфоблока:</strong> ' . $iblock['CODE'] . '</p>';
    echo '<p><strong>Тип инфоблока:</strong> ' . $iblock['IBLOCK_TYPE_ID'] . '</p>';
} else {
    echo '<p><strong style="color: red;">Инфоблок с ID ' . $iblockId . ' не найден!</strong></p>';
    exit;
}

// Проверяем количество элементов
$elementCount = CIBlockElement::GetList(
    [],
    ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
    []
);
echo '<p><strong>Количество активных элементов:</strong> ' . $elementCount . '</p>';

// Получаем первые 5 элементов для проверки
$rsElements = CIBlockElement::GetList(
    ['SORT' => 'ASC'],
    ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
    false,
    ['nTopCount' => 5],
    ['ID', 'NAME', 'CODE', 'PREVIEW_PICTURE', 'DETAIL_PAGE_URL']
);

echo '<h3>Первые 5 элементов:</h3>';
echo '<ul>';
while ($element = $rsElements->GetNext()) {
    echo '<li>';
    echo '<strong>ID:</strong> ' . $element['ID'] . '<br>';
    echo '<strong>Название:</strong> ' . $element['NAME'] . '<br>';
    echo '<strong>Код:</strong> ' . $element['CODE'] . '<br>';
    echo '<strong>Картинка:</strong> ' . ($element['PREVIEW_PICTURE'] ? 'Есть' : 'Нет') . '<br>';
    echo '<strong>URL:</strong> ' . $element['DETAIL_PAGE_URL'] . '<br>';
    echo '</li>';
}
echo '</ul>';

// Проверяем свойства
echo '<h3>Проверка свойств:</h3>';
$rsProps = CIBlockProperty::GetList(
    ['SORT' => 'ASC'],
    ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y']
);

echo '<ul>';
while ($prop = $rsProps->GetNext()) {
    echo '<li>';
    echo '<strong>Код:</strong> ' . $prop['CODE'] . '<br>';
    echo '<strong>Название:</strong> ' . $prop['NAME'] . '<br>';
    echo '<strong>Тип:</strong> ' . $prop['PROPERTY_TYPE'] . '<br>';
    echo '</li>';
}
echo '</ul>';

// Проверяем инфоблоки категорий и стран
echo '<h3>Проверка связанных инфоблоков:</h3>';

// Категории
$categoryIblock = CIBlock::GetList([], ['CODE' => 'category_market'])->GetNext();
if ($categoryIblock) {
    echo '<p><strong>Инфоблок категорий найден:</strong> ' . $categoryIblock['NAME'] . ' (ID: ' . $categoryIblock['ID'] . ')</p>';
    $categoryCount = CIBlockElement::GetList([], ['IBLOCK_ID' => $categoryIblock['ID'], 'ACTIVE' => 'Y'], []);
    echo '<p><strong>Количество категорий:</strong> ' . $categoryCount . '</p>';
} else {
    echo '<p><strong style="color: red;">Инфоблок категорий не найден!</strong></p>';
}

// Страны
$countryIblock = CIBlock::GetList([], ['CODE' => 'country_market'])->GetNext();
if ($countryIblock) {
    echo '<p><strong>Инфоблок стран найден:</strong> ' . $countryIblock['NAME'] . ' (ID: ' . $countryIblock['ID'] . ')</p>';
    $countryCount = CIBlockElement::GetList([], ['IBLOCK_ID' => $countryIblock['ID'], 'ACTIVE' => 'Y'], []);
    echo '<p><strong>Количество стран:</strong> ' . $countryCount . '</p>';
} else {
    echo '<p><strong style="color: red;">Инфоблок стран не найден!</strong></p>';
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?> 