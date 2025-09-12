# Руководство по локализации в Bitrix

## Обзор системы локализации Bitrix

Bitrix использует мощную систему локализации, основанную на языковых файлах и функциях для работы с переводами. Основные компоненты:

- **Языковые файлы** - хранят переводы в виде массивов `$MESS`
- **Функции локализации** - `GetMessage()`, `IncludeModuleLangFile()`, `__IncludeLang()`
- **Константы языка** - `LANGUAGE_ID`, `LANG_CHARSET`
- **Структура папок** - `/lang/{язык}/` для каждого модуля/компонента

## Основные функции локализации

### 1. GetMessage() - получение перевода
```php
// Получение сообщения по коду
$text = GetMessage("MESSAGE_CODE");

// С параметрами замены
$text = GetMessage("WELCOME_MESSAGE", array("#NAME#" => $userName));

// Для конкретного языка
$text = GetMessage("MESSAGE_CODE", null, "en");
```

### 2. IncludeModuleLangFile() - подключение языкового файла модуля
```php
// Подключение языкового файла текущего файла
IncludeModuleLangFile(__FILE__);

// Подключение языкового файла другого файла
IncludeModuleLangFile($_SERVER["DOCUMENT_ROOT"]."/path/to/file.php");
```

### 3. __IncludeLang() - подключение произвольного языкового файла
```php
// Подключение языкового файла
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/template/lang/".LANGUAGE_ID."/header.php");
```

## Структура языковых файлов

### Формат языкового файла
```php
<?php
$MESS["MESSAGE_CODE"] = "Текст сообщения";
$MESS["WELCOME_MESSAGE"] = "Добро пожаловать, #NAME#!";
$MESS["ERROR_404"] = "Страница не найдена";
?>
```

### Расположение языковых файлов

1. **Модули**: `/bitrix/modules/{модуль}/lang/{язык}/`
2. **Компоненты**: `/local/components/{компонент}/lang/{язык}/`
3. **Шаблоны**: `/local/templates/{шаблон}/lang/{язык}/`
4. **Пользовательские**: `/local/php_interface/user_lang/{язык}/`

## Константы и переменные

### Основные константы
```php
LANGUAGE_ID        // Текущий язык (ru, en, de и т.д.)
LANG_CHARSET       // Кодировка языка (utf-8, windows-1251)
SITE_ID           // ID сайта
```

### Пример использования в шаблоне
```php
<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <title><?= GetMessage("PAGE_TITLE") ?></title>
</head>
```

## Практические примеры

### 1. Локализация шаблона сайта

**Создание языковых файлов для шаблона:**

`/local/templates/pangeya/lang/ru/header.php`:
```php
<?php
$MESS["SITE_TITLE"] = "PANGEYA - Выход на международные рынки";
$MESS["MENU_HOME"] = "Главная";
$MESS["MENU_ABOUT"] = "О компании";
$MESS["MENU_SERVICES"] = "Услуги";
$MESS["MENU_CONTACTS"] = "Контакты";
$MESS["PHONE_LABEL"] = "Заказать звонок";
?>
```

`/local/templates/pangeya/lang/en/header.php`:
```php
<?php
$MESS["SITE_TITLE"] = "PANGEYA - International Market Entry";
$MESS["MENU_HOME"] = "Home";
$MESS["MENU_ABOUT"] = "About";
$MESS["MENU_SERVICES"] = "Services";
$MESS["MENU_CONTACTS"] = "Contacts";
$MESS["PHONE_LABEL"] = "Request Call";
?>
```

**Использование в header.php:**
```php
<?php
// Подключаем языковой файл
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/header.php");
?>
<!DOCTYPE html>
<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <title><?= GetMessage("SITE_TITLE") ?></title>
</head>
<body>
    <nav>
        <a href="/"><?= GetMessage("MENU_HOME") ?></a>
        <a href="/about/"><?= GetMessage("MENU_ABOUT") ?></a>
        <a href="/services/"><?= GetMessage("MENU_SERVICES") ?></a>
        <a href="/contacts/"><?= GetMessage("MENU_CONTACTS") ?></a>
    </nav>
    <div class="phone">
        <a href="#request"><?= GetMessage("PHONE_LABEL") ?></a>
    </div>
</body>
</html>
```

### 2. Локализация компонента

**Создание языковых файлов для компонента:**

`/local/components/bitrix/news/lang/ru/component.php`:
```php
<?php
$MESS["NEWS_LIST_TITLE"] = "Новости";
$MESS["NEWS_DETAIL_TITLE"] = "Детальная новость";
$MESS["NEWS_DATE_FORMAT"] = "d.m.Y";
$MESS["NEWS_MORE"] = "Подробнее";
?>
```

`/local/components/bitrix/news/lang/en/component.php`:
```php
<?php
$MESS["NEWS_LIST_TITLE"] = "News";
$MESS["NEWS_DETAIL_TITLE"] = "News Detail";
$MESS["NEWS_DATE_FORMAT"] = "m/d/Y";
$MESS["NEWS_MORE"] = "Read More";
?>
```

**Использование в шаблоне компонента:**
```php
<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
IncludeModuleLangFile(__FILE__);
?>
<div class="news-list">
    <h2><?= GetMessage("NEWS_LIST_TITLE") ?></h2>
    <?php foreach ($arResult["ITEMS"] as $item): ?>
        <div class="news-item">
            <h3><?= $item["NAME"] ?></h3>
            <p class="date"><?= date(GetMessage("NEWS_DATE_FORMAT"), strtotime($item["DATE_CREATE"])) ?></p>
            <p><?= $item["PREVIEW_TEXT"] ?></p>
            <a href="<?= $item["DETAIL_PAGE_URL"] ?>"><?= GetMessage("NEWS_MORE") ?></a>
        </div>
    <?php endforeach; ?>
</div>
```

### 3. Локализация с параметрами

**Языковой файл:**
```php
<?php
$MESS["WELCOME_USER"] = "Добро пожаловать, #USER_NAME#!";
$MESS["ITEMS_COUNT"] = "Найдено #COUNT# товаров";
$MESS["PRICE_FORMAT"] = "#PRICE# руб.";
?>
```

**Использование:**
```php
<?php
$userName = "Иван";
$itemsCount = 15;
$price = 1500;

echo GetMessage("WELCOME_USER", array("#USER_NAME#" => $userName));
echo GetMessage("ITEMS_COUNT", array("#COUNT#" => $itemsCount));
echo GetMessage("PRICE_FORMAT", array("#PRICE#" => $price));
?>
```

## Настройка мультиязычности

### 1. Создание сайтов для разных языков

В административной панели:
1. Перейдите в "Настройки" → "Настройки продукта" → "Сайты"
2. Создайте новый сайт для каждого языка
3. Укажите папку для файлов (например, `/en/` для английского)
4. Выберите язык сайта

### 2. Настройка переключения языков

**Создание компонента переключения языков:**
```php
<?php
$APPLICATION->IncludeComponent(
    "bitrix:main.site.selector",
    "language_switcher",
    array(
        "SITE_LIST" => array("s1", "s2"), // ID сайтов
        "CURRENT_SITE" => SITE_ID,
        "SHOW_LANGUAGE_SELECTOR" => "Y",
        "TEMPLATE" => "language_switcher"
    )
);
?>
```

### 3. Настройка инфоблоков для мультиязычности

1. Создайте отдельные инфоблоки для каждого языка
2. Или добавьте свойство "Язык" в существующие инфоблоки
3. Используйте фильтрацию по языку в компонентах

## Лучшие практики

### 1. Организация языковых файлов
- Группируйте сообщения по функциональности
- Используйте понятные коды сообщений
- Создавайте отдельные файлы для разных разделов

### 2. Кодирование сообщений
- Используйте UTF-8 для всех языковых файлов
- Проверяйте корректность отображения символов
- Тестируйте на разных языках

### 3. Производительность
- Подключайте только необходимые языковые файлы
- Используйте кэширование для часто используемых переводов
- Избегайте избыточных подключений

### 4. Тестирование
- Проверяйте все языковые версии
- Тестируйте переключение языков
- Проверяйте корректность отображения дат и чисел

## Отладка локализации

### Проверка загруженных языковых файлов
```php
<?php
// Включить отладку языковых файлов
define("BX_MESS_LOG", $_SERVER["DOCUMENT_ROOT"]."/log/lang_debug.log");

// Проверить текущий язык
echo "Current language: " . LANGUAGE_ID;

// Проверить доступные языки
$arLanguages = array("ru", "en", "de");
foreach ($arLanguages as $lang) {
    echo "Language: " . $lang . " - " . (file_exists($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".$lang."/header.php") ? "OK" : "NOT FOUND");
}
?>
```

### Поиск неиспользуемых сообщений
```php
<?php
// Поиск всех вызовов GetMessage в проекте
$files = glob($_SERVER["DOCUMENT_ROOT"]."/**/*.php", GLOB_BRACE);
foreach ($files as $file) {
    $content = file_get_contents($file);
    if (preg_match_all('/GetMessage\("([^"]+)"\)/', $content, $matches)) {
        foreach ($matches[1] as $messageCode) {
            echo "Found message: " . $messageCode . " in " . $file . "\n";
        }
    }
}
?>
```

## Заключение

Правильная локализация в Bitrix требует:

1. **Планирования** - определите структуру языковых файлов
2. **Систематизации** - используйте единый подход к кодированию сообщений
3. **Тестирования** - проверяйте все языковые версии
4. **Оптимизации** - следите за производительностью

Следуя этому руководству, вы сможете создать качественную мультиязычную систему на Bitrix, которая будет удобна для пользователей и легко поддерживаема разработчиками.
