# Краткий курс Битрикс разработки для Java-разработчика

## 🎯 Введение

Добро пожаловать в мир Битрикс! Если вы Java-разработчик, то этот курс поможет вам быстро адаптироваться к экосистеме Битрикс24/1С-Битрикс.

## 📚 Основные различия Java vs Битрикс

### Язык программирования
- **Java**: Статически типизированный, ООП, JVM
- **Битрикс**: PHP, динамическая типизация, процедурный + ООП

### Архитектура
- **Java**: Spring Boot, Maven/Gradle, микросервисы
- **Битрикс**: Монолитная архитектура, компонентная система, модули

## 🏗️ Структура проекта Битрикс

```
pangeya/
├── local/                    # Ваш код (аналог src/ в Java)
│   ├── components/          # Компоненты (аналог @Component в Spring)
│   ├── templates/           # Шаблоны сайта
│   └── scripts/            # Скрипты
├── bitrix/                  # Ядро Битрикс (не трогать!)
├── upload/                  # Загруженные файлы
└── index.php               # Точка входа
```

## 🔧 Основные концепции

### 1. Компоненты (Components)
Аналог Spring Components, но с другой логикой:

```php
<?php
// local/components/pang/marketplace/class.php
class PangMarketplaceComponent extends CBitrixComponent 
{
    public function executeComponent()
    {
        // Логика компонента
        $this->includeComponentTemplate();
    }
}
```

### 2. Подключение компонентов
```php
// Вместо @Autowired в Java
$APPLICATION->IncludeComponent(
    "bitrix:news.list",     // Имя компонента
    "bootstrap_v4",         // Шаблон
    [
        "IBLOCK_ID" => 1,   // Параметры
        "NEWS_COUNT" => 10
    ]
);
```

### 3. Шаблоны (Templates)
Аналог Thymeleaf/FreeMarker в Java:

```php
// local/templates/pangeya/header.php
<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<!doctype html>
<html>
<head>
    <?php $APPLICATION->ShowHead(); ?>
</head>
```

## 🗄️ Работа с данными

### Инфоблоки (аналог Entity в JPA)
```php
// Получение данных из инфоблока
$arSelect = ['ID', 'NAME', 'PREVIEW_PICTURE'];
$arFilter = [
    'IBLOCK_ID' => 8,
    'ACTIVE' => 'Y'
];

$rsElements = CIBlockElement::GetList(
    ['SORT' => 'ASC'],
    $arFilter,
    false,
    false,
    $arSelect
);
```

### Современный подход (D7)
```php
use Bitrix\Iblock\ElementTable;

$elements = ElementTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['IBLOCK_ID' => 8, 'ACTIVE' => 'Y']
]);
```

## 🎨 Frontend в Битрикс

### Подключение ресурсов
```php
// В header.php
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/style.css");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/script.js");
```

### AJAX в компонентах
```php
use Bitrix\Main\Engine\Contract\Controllerable;

class MyComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions()
    {
        return [
            'getData' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET])
                ]
            ]
        ];
    }

    public function getDataAction()
    {
        return ['success' => true, 'data' => []];
    }
}
```

## 🔐 Аутентификация и авторизация

### Проверка пользователя
```php
global $USER;

if ($USER->IsAuthorized()) {
    $userId = $USER->GetID();
    $userGroups = $USER->GetUserGroupArray();
}
```

### Проверка прав доступа
```php
if ($USER->IsAdmin()) {
    // Администратор
}

if (in_array(1, $USER->GetUserGroupArray())) {
    // Группа администраторов
}
```

## 📝 Практические примеры

### 1. Создание простого компонента
```php
// local/components/pang/simple/class.php
<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

class PangSimpleComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        // Получаем данные
        $this->arResult['ITEMS'] = $this->getItems();
        
        // Подключаем шаблон
        $this->includeComponentTemplate();
    }
    
    private function getItems()
    {
        return [
            ['id' => 1, 'name' => 'Item 1'],
            ['id' => 2, 'name' => 'Item 2']
        ];
    }
}
```

### 2. Шаблон компонента
```php
// local/components/pang/simple/templates/.default/template.php
<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<div class="simple-component">
    <?php foreach ($arResult['ITEMS'] as $item): ?>
        <div class="item">
            <h3><?= htmlspecialchars($item['name']) ?></h3>
        </div>
    <?php endforeach; ?>
</div>
```

### 3. Использование компонента
```php
// В любом PHP файле
$APPLICATION->IncludeComponent(
    "pang:simple",
    "",
    [
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600"
    ]
);
```

## 🛠️ Полезные инструменты

### 1. Отладка
```php
// Аналог System.out.println в Java
echo '<pre>';
print_r($variable);
echo '</pre>';

// Или
var_dump($variable);
```

### 2. Логирование
```php
use Bitrix\Main\Diag\Debug;

Debug::writeToFile($data, 'debug.log');
```

### 3. Кэширование
```php
if ($this->startResultCache()) {
    // Ваш код
    $this->endResultCache();
}
```

## 📋 Чек-лист для быстрого старта

### ✅ Неделя 1: Основы
- [ ] Изучить структуру проекта
- [ ] Понять концепцию компонентов
- [ ] Написать простой компонент
- [ ] Изучить работу с инфоблоками

### ✅ Неделя 2: Продвинутые темы
- [ ] Изучить D7 API
- [ ] Настроить AJAX в компонентах
- [ ] Работа с правами доступа
- [ ] Изучить кэширование

### ✅ Неделя 3: Практика
- [ ] Создать полноценный компонент
- [ ] Настроить шаблоны
- [ ] Интеграция с внешними API
- [ ] Оптимизация производительности

## 🔗 Полезные ресурсы

1. **Документация Битрикс**: https://dev.1c-bitrix.ru/
2. **API D7**: https://dev.1c-bitrix.ru/api_d7/
3. **Компоненты**: https://dev.1c-bitrix.ru/api_help/main/reference/cutil/classes/bitrix/component/
4. **Форум разработчиков**: https://dev.1c-bitrix.ru/community/

## 💡 Советы от Java-разработчика

1. **Используйте современный D7 API** вместо старого API
2. **Следуйте принципам SOLID** даже в PHP
3. **Используйте кэширование** для производительности
4. **Изучите встроенные компоненты** перед написанием своих
5. **Используйте IDE с поддержкой PHP** (PhpStorm, VS Code)

## 🚀 Следующие шаги

После освоения основ:
1. Изучите модули Битрикс
2. Освойте REST API
3. Изучите интеграцию с 1С
4. Познакомьтесь с облачной версией Битрикс24

---

**Удачи в освоении Битрикс!** 🎉 