# Руководство по внедрению локализации в проект PANGEYA

## Что уже создано

### 1. Языковые файлы
- `/local/templates/pangeya/lang/ru/header.php` - русские переводы для шапки
- `/local/templates/pangeya/lang/en/header.php` - английские переводы для шапки  
- `/local/templates/pangeya/lang/ru/faq.php` - русские переводы для FAQ
- `/local/templates/pangeya/lang/en/faq.php` - английские переводы для FAQ

### 2. Примеры локализованных файлов
- `/local/templates/pangeya/header_localized.php` - пример локализованной шапки
- `/chasto-zadavaemye-voprosy/index_localized.php` - пример локализованной страницы FAQ

### 3. Компонент переключения языков
- `/local/components/pang/language.switcher/` - компонент для переключения языков

## Пошаговое внедрение

### Шаг 1: Настройка сайтов в админке

1. Зайдите в админку Bitrix
2. Перейдите в "Настройки" → "Настройки продукта" → "Сайты"
3. Создайте новый сайт для английской версии:
   - **ID сайта**: s2
   - **Название**: PANGEYA English
   - **Папка**: /en/
   - **Язык**: en
   - **Кодировка**: UTF-8

### Шаг 2: Создание языковых файлов для всех страниц

Создайте языковые файлы для каждой страницы:

```bash
# Создайте структуру папок
mkdir -p local/templates/pangeya/lang/ru
mkdir -p local/templates/pangeya/lang/en

# Создайте файлы для каждой страницы
touch local/templates/pangeya/lang/ru/about.php
touch local/templates/pangeya/lang/en/about.php
touch local/templates/pangeya/lang/ru/services.php
touch local/templates/pangeya/lang/en/services.php
touch local/templates/pangeya/lang/ru/contacts.php
touch local/templates/pangeya/lang/en/contacts.php
```

### Шаг 3: Обновление существующих файлов

#### Обновление header.php
```php
<?php
// Добавьте в начало файла
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/header.php");
?>

<!-- Замените хардкод на GetMessage() -->
<title><?= GetMessage("SITE_TITLE") ?></title>

<!-- В меню -->
<a href="/"><?= GetMessage("MENU_HOME") ?></a>
<a href="/about/"><?= GetMessage("MENU_ABOUT") ?></a>
<a href="/services/"><?= GetMessage("MENU_SERVICES") ?></a>
<a href="/contacts/"><?= GetMessage("MENU_CONTACTS") ?></a>

<!-- В телефоне -->
<a href="tel:<?= GetMessage("PHONE_NUMBER") ?>"><?= GetMessage("PHONE_NUMBER") ?></a>
<a href="#request"><?= GetMessage("PHONE_LABEL") ?></a>
```

#### Обновление страниц
```php
<?php
// В начале каждой страницы
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/header.php");
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/page_name.php");

$APPLICATION->SetTitle(GetMessage("PAGE_TITLE"));
?>

<!-- В хлебных крошках -->
<span class="breadcrumbs__link">
    <a href="/"><?= GetMessage("BREADCRUMBS_HOME") ?></a>
</span>
<span class="breadcrumbs__separator"><?= GetMessage("BREADCRUMBS_SEPARATOR") ?></span>
<span class="breadcrumbs__title"><?= GetMessage("PAGE_TITLE") ?></span>

<!-- В контенте -->
<h1><?= GetMessage("PAGE_TITLE") ?></h1>
<p><?= GetMessage("PAGE_CONTENT") ?></p>
```

### Шаг 4: Настройка переключения языков

#### Добавление компонента в header.php
```php
<?php
$APPLICATION->IncludeComponent(
    "pang:language.switcher",
    ".default",
    array(
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "SHOW_CURRENT_LANGUAGE" => "Y"
    ),
    false
);
?>
```

### Шаг 5: Настройка инфоблоков

1. Создайте отдельные инфоблоки для каждого языка
2. Или добавьте свойство "Язык" в существующие инфоблоки
3. Настройте фильтрацию по языку в компонентах

### Шаг 6: Тестирование

1. Проверьте переключение языков
2. Убедитесь, что все тексты переводятся
3. Проверьте корректность отображения дат и чисел
4. Протестируйте на разных устройствах

## Структура языковых файлов

### Пример структуры для страницы "О компании"
`/local/templates/pangeya/lang/ru/about.php`:
```php
<?php
$MESS["ABOUT_TITLE"] = "О компании";
$MESS["ABOUT_SUBTITLE"] = "Мы помогаем компаниям выходить на международные рынки";
$MESS["ABOUT_MISSION"] = "Наша миссия";
$MESS["ABOUT_HISTORY"] = "История компании";
$MESS["ABOUT_MANAGEMENT"] = "Руководство";
$MESS["ABOUT_VACANCIES"] = "Вакансии";
?>
```

`/local/templates/pangeya/lang/en/about.php`:
```php
<?php
$MESS["ABOUT_TITLE"] = "About Company";
$MESS["ABOUT_SUBTITLE"] = "We help companies enter international markets";
$MESS["ABOUT_MISSION"] = "Our Mission";
$MESS["ABOUT_HISTORY"] = "Company History";
$MESS["ABOUT_MANAGEMENT"] = "Management";
$MESS["ABOUT_VACANCIES"] = "Vacancies";
?>
```

## Автоматизация процесса

### Скрипт для создания языковых файлов
```php
<?php
// create_lang_files.php
$pages = array('about', 'services', 'contacts', 'news', 'clients');
$languages = array('ru', 'en');

foreach ($pages as $page) {
    foreach ($languages as $lang) {
        $dir = "local/templates/pangeya/lang/{$lang}";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $file = "{$dir}/{$page}.php";
        if (!file_exists($file)) {
            $content = "<?php\n";
            $content .= "// Языковой файл для страницы {$page} ({$lang})\n";
            $content .= "// Добавьте здесь переводы для страницы {$page}\n";
            $content .= "?>";
            
            file_put_contents($file, $content);
            echo "Created: {$file}\n";
        }
    }
}
?>
```

## Проверка качества локализации

### Чек-лист
- [ ] Все тексты переведены
- [ ] Даты отображаются в правильном формате
- [ ] Числа форматируются корректно
- [ ] Переключение языков работает
- [ ] URL структура корректна
- [ ] SEO мета-теги локализованы
- [ ] Формы работают на всех языках
- [ ] Поиск работает на всех языках

### Тестирование
1. Откройте сайт на разных языках
2. Проверьте все страницы
3. Протестируйте формы и поиск
4. Проверьте на мобильных устройствах
5. Убедитесь в корректности переключения языков

## Поддержка и обновления

### Добавление новых языков
1. Создайте новый сайт в админке
2. Скопируйте языковые файлы
3. Переведите все тексты
4. Обновите компонент переключения языков

### Добавление новых страниц
1. Создайте языковые файлы для новой страницы
2. Добавьте переводы на все языки
3. Обновите меню и навигацию
4. Протестируйте на всех языках

## Заключение

Следуя этому руководству, вы сможете:
- Создать качественную мультиязычную систему
- Обеспечить удобство для пользователей
- Упростить поддержку и обновления
- Повысить SEO эффективность сайта

Помните: локализация - это не только перевод текстов, но и адаптация контента под культурные особенности разных стран.
