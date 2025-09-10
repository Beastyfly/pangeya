# Глоссарий терминов Битрикс для Java-разработчика

## 🔤 Основные термины

| Термин Битрикс | Аналог в Java | Описание |
|----------------|----------------|----------|
| **Компонент** | `@Component` (Spring) | Переиспользуемый блок функциональности |
| **Шаблон** | `template` (Thymeleaf) | Файл для отображения HTML |
| **Инфоблок** | `Entity` (JPA) | Структура для хранения данных |
| **Элемент** | `Entity instance` | Конкретная запись в инфоблоке |
| **Свойство** | `@Column` | Поле элемента инфоблока |
| **Секция** | `Category` | Группа элементов |
| **Модуль** | `Module` (OSGi) | Функциональный блок системы |
| **Событие** | `@EventListener` | Обработчик системных событий |
| **Кэш** | `@Cacheable` | Механизм кэширования |
| **Пользователь** | `User` | Пользователь системы |
| **Группа** | `Role` | Роль пользователя |

## 🏗️ Архитектурные термины

| Термин | Описание | Аналог в Java |
|--------|----------|---------------|
| **D7** | Современный API Битрикс | Spring Boot |
| **Старый API** | Устаревший API | Legacy Java |
| **Ядро** | Системные файлы Битрикс | Spring Framework |
| **local/** | Пользовательский код | src/main/java |
| **bitrix/** | Системные файлы | Spring Boot JAR |
| **upload/** | Загруженные файлы | static/ |

## 📁 Структура файлов

```
pangeya/
├── local/                    # Ваш код
│   ├── components/          # Компоненты
│   │   ├── bitrix/         # Стандартные компоненты
│   │   └── pang/           # Ваши компоненты
│   ├── templates/           # Шаблоны сайта
│   │   └── pangeya/        # Ваш шаблон
│   └── scripts/            # Скрипты
├── bitrix/                  # Ядро (не трогать!)
├── upload/                  # Файлы
└── index.php               # Точка входа
```

## 🔧 API и методы

### Старый API (аналог Legacy Java)
```php
// Получение элементов
$rsElements = CIBlockElement::GetList($order, $filter, $group, $nav, $select);

// Добавление элемента
$element = new CIBlockElement();
$result = $element->Add($fields);

// Обновление элемента
$element->Update($id, $fields);

// Удаление элемента
$element->Delete($id);
```

### Новый D7 API (аналог Spring Data)
```php
use Bitrix\Iblock\ElementTable;

// Получение элементов
$elements = ElementTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['IBLOCK_ID' => 1],
    'order' => ['ID' => 'DESC']
]);

// Добавление элемента
$result = ElementTable::add($fields);

// Обновление элемента
$result = ElementTable::update($id, $fields);

// Удаление элемента
$result = ElementTable::delete($id);
```

## 🎨 Frontend термины

| Термин | Описание | Аналог в Java |
|--------|----------|---------------|
| **Asset** | Подключение CSS/JS | WebJars |
| **AJAX** | Асинхронные запросы | REST API |
| **Template** | Шаблон отображения | Thymeleaf |
| **IncludeFile** | Подключение файла | @Include |
| **ShowHead** | Мета-теги | Meta tags |

## 🔐 Безопасность

| Термин | Описание | Аналог в Java |
|--------|----------|---------------|
| **$USER** | Объект пользователя | SecurityContext |
| **IsAuthorized()** | Проверка авторизации | isAuthenticated() |
| **IsAdmin()** | Проверка админа | hasRole('ADMIN') |
| **GetUserGroupArray()** | Группы пользователя | getAuthorities() |

## 📊 Работа с данными

### Фильтры (аналог WHERE в SQL)
```php
$arFilter = [
    'IBLOCK_ID' => 1,           // WHERE iblock_id = 1
    'ACTIVE' => 'Y',            // AND active = 'Y'
    '>=DATE_ACTIVE_FROM' => '01.01.2024', // AND date >= '2024-01-01'
    '%NAME' => 'поиск',         // AND name LIKE '%поиск%'
    '!ID' => [1, 2, 3]         // AND id NOT IN (1,2,3)
];
```

### Сортировка (аналог ORDER BY)
```php
$arOrder = [
    'DATE_ACTIVE_FROM' => 'DESC',  // ORDER BY date DESC
    'SORT' => 'ASC'                // ORDER BY sort ASC
];
```

### Выборка полей (аналог SELECT)
```php
$arSelect = [
    'ID',                    // SELECT id
    'NAME',                  // SELECT name
    'PREVIEW_TEXT',          // SELECT preview_text
    'PROPERTY_PRICE'         // SELECT property_price
];
```

## 🚀 Компоненты

### Структура компонента
```
local/components/pang/mycomponent/
├── class.php              # Логика компонента
├── templates/             # Шаблоны
│   ├── .default/         # Шаблон по умолчанию
│   │   └── template.php  # Файл шаблона
│   └── custom/           # Кастомный шаблон
│       └── template.php
└── .description.php      # Описание параметров
```

### Подключение компонента
```php
$APPLICATION->IncludeComponent(
    "pang:mycomponent",    # Имя компонента
    "custom",              # Шаблон
    [                      # Параметры
        "IBLOCK_ID" => 1,
        "CACHE_TYPE" => "A"
    ]
);
```

## 🔄 События (Events)

### Регистрация обработчика
```php
AddEventHandler('iblock', 'OnAfterIBlockElementAdd', ['MyClass', 'myMethod']);
```

### Типы событий
- `OnBeforeIBlockElementAdd` - Перед добавлением
- `OnAfterIBlockElementAdd` - После добавления
- `OnBeforeIBlockElementUpdate` - Перед обновлением
- `OnAfterIBlockElementUpdate` - После обновления
- `OnBeforeIBlockElementDelete` - Перед удалением
- `OnAfterIBlockElementDelete` - После удаления

## 💾 Кэширование

### Кэш компонента
```php
if ($this->startResultCache($cacheTime, $cacheId)) {
    // Ваш код
    $this->endResultCache();
}
```

### Типы кэша
- `A` - Автоматический
- `Y` - Кэшировать
- `N` - Не кэшировать

## 🎯 AJAX в компонентах

### Настройка действий
```php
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
```

### JavaScript вызов
```javascript
BX.ajax.runComponentAction('pang:component', 'getData', {
    mode: 'class',
    data: { id: 1 }
}).then(function(response) {
    console.log(response.data);
});
```

## 📝 Полезные функции

### Отладка
```php
// Вывод переменной
echo '<pre>';
print_r($variable);
echo '</pre>';

// Логирование
AddMessage2Log($message, 'module');
```

### Работа с URL
```php
// Текущая страница
$currentPage = $APPLICATION->GetCurPage();

// Параметры запроса
$request = \Bitrix\Main\Context::getCurrent()->getRequest();
$param = $request->get('param');
```

### Работа с сессией
```php
// Сохранение в сессию
$_SESSION['key'] = 'value';

// Получение из сессии
$value = $_SESSION['key'] ?? null;
```

## 🔗 Полезные ссылки

- [Документация D7](https://dev.1c-bitrix.ru/api_d7/)
- [Справочник компонентов](https://dev.1c-bitrix.ru/api_help/main/reference/cutil/classes/bitrix/component/)
- [События инфоблоков](https://dev.1c-bitrix.ru/api_help/iblock/events/)
- [Кэширование](https://dev.1c-bitrix.ru/api_help/main/reference/cutil/classes/bitrix/component/cbitrixcomponent/startresultcache.php)

---

**Запомните**: Битрикс - это экосистема, а не просто фреймворк. Изучайте встроенные компоненты перед написанием своих! 