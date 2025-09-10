<?php
/**
 * Практические примеры кода для Битрикс разработки
 * Для Java-разработчиков, переходящих на Битрикс
 */

// ============================================================================
// 1. БАЗОВЫЕ ПРИМЕРЫ
// ============================================================================

/**
 * Пример 1: Простой компонент (аналог Spring @Component)
 */
class SimpleComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        // Получаем параметры (аналог @Value в Spring)
        $this->arResult['TITLE'] = $this->arParams['TITLE'] ?? 'Заголовок по умолчанию';
        
        // Получаем данные
        $this->arResult['ITEMS'] = $this->getItems();
        
        // Подключаем шаблон
        $this->includeComponentTemplate();
    }
    
    private function getItems()
    {
        return [
            ['id' => 1, 'name' => 'Элемент 1'],
            ['id' => 2, 'name' => 'Элемент 2'],
            ['id' => 3, 'name' => 'Элемент 3']
        ];
    }
}

// ============================================================================
// 2. РАБОТА С ДАННЫМИ (аналог JPA Repository)
// ============================================================================

/**
 * Пример 2: Работа с инфоблоками (старый API)
 */
function getNewsItemsOld($limit = 10)
{
    $arSelect = ['ID', 'NAME', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 'DATE_ACTIVE_FROM'];
    $arFilter = [
        'IBLOCK_TYPE' => 'news',
        'IBLOCK_ID' => 1,
        'ACTIVE' => 'Y',
        'ACTIVE_DATE' => 'Y'
    ];
    
    $rsElements = CIBlockElement::GetList(
        ['DATE_ACTIVE_FROM' => 'DESC'],
        $arFilter,
        false,
        ['nTopCount' => $limit],
        $arSelect
    );
    
    $items = [];
    while ($element = $rsElements->GetNext()) {
        $items[] = $element;
    }
    
    return $items;
}

/**
 * Пример 3: Работа с инфоблоками (новый D7 API)
 */
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Type\DateTime;

function getNewsItemsD7($limit = 10)
{
    $elements = ElementTable::getList([
        'select' => ['ID', 'NAME', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 'DATE_ACTIVE_FROM'],
        'filter' => [
            'IBLOCK_ID' => 1,
            'ACTIVE' => 'Y',
            'ACTIVE_DATE' => 'Y'
        ],
        'order' => ['DATE_ACTIVE_FROM' => 'DESC'],
        'limit' => $limit
    ]);
    
    return $elements->fetchAll();
}

// ============================================================================
// 3. AJAX КОМПОНЕНТЫ (аналог @RestController в Spring)
// ============================================================================

/**
 * Пример 4: AJAX компонент с D7
 */
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter;

class AjaxComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions()
    {
        return [
            'getData' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET])
                ]
            ],
            'saveData' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST])
                ]
            ]
        ];
    }
    
    public function getDataAction($id = null)
    {
        try {
            $items = getNewsItemsD7(5);
            return [
                'success' => true,
                'data' => $items
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function saveDataAction($data)
    {
        try {
            // Валидация данных
            if (empty($data['name'])) {
                throw new \Exception('Имя обязательно');
            }
            
            // Сохранение в инфоблок
            $element = new CIBlockElement();
            $result = $element->Add([
                'IBLOCK_ID' => 1,
                'NAME' => $data['name'],
                'PREVIEW_TEXT' => $data['description'] ?? '',
                'ACTIVE' => 'Y'
            ]);
            
            if ($result) {
                return ['success' => true, 'id' => $result];
            } else {
                throw new \Exception($element->LAST_ERROR);
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}

// ============================================================================
// 4. АУТЕНТИФИКАЦИЯ И АВТОРИЗАЦИЯ
// ============================================================================

/**
 * Пример 5: Проверка прав доступа
 */
function checkUserPermissions()
{
    global $USER;
    
    // Проверка авторизации
    if (!$USER->IsAuthorized()) {
        return ['authorized' => false, 'message' => 'Необходима авторизация'];
    }
    
    $userId = $USER->GetID();
    $userGroups = $USER->GetUserGroupArray();
    
    // Проверка ролей
    $isAdmin = $USER->IsAdmin();
    $isModerator = in_array(2, $userGroups); // ID группы модераторов
    
    return [
        'authorized' => true,
        'userId' => $userId,
        'isAdmin' => $isAdmin,
        'isModerator' => $isModerator,
        'groups' => $userGroups
    ];
}

// ============================================================================
// 5. КЭШИРОВАНИЕ (аналог @Cacheable в Spring)
// ============================================================================

/**
 * Пример 6: Кэширование в компоненте
 */
class CachedComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        // Настройки кэша
        $cacheTime = 3600; // 1 час
        $cacheId = 'news_list_' . md5(serialize($this->arParams));
        
        if ($this->startResultCache($cacheTime, $cacheId)) {
            // Получаем данные
            $this->arResult['ITEMS'] = getNewsItemsD7(10);
            
            // Сохраняем в кэш
            $this->endResultCache();
        }
        
        $this->includeComponentTemplate();
    }
}

// ============================================================================
// 6. РАБОТА С ФАЙЛАМИ
// ============================================================================

/**
 * Пример 7: Загрузка файлов
 */
function uploadFile($file, $iblockId = 1)
{
    // Проверка файла
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new \Exception('Файл не был загружен');
    }
    
    // Проверка типа файла
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new \Exception('Неподдерживаемый тип файла');
    }
    
    // Загрузка файла
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/upload/';
    $fileName = uniqid() . '_' . $file['name'];
    $filePath = $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return [
            'success' => true,
            'path' => '/upload/' . $fileName,
            'name' => $fileName
        ];
    } else {
        throw new \Exception('Ошибка при сохранении файла');
    }
}

// ============================================================================
// 7. СОБЫТИЯ (аналог @EventListener в Spring)
// ============================================================================

/**
 * Пример 8: Обработчик событий
 */
class EventHandler
{
    public static function onAfterElementAdd($arFields)
    {
        // Логирование добавления элемента
        $logMessage = sprintf(
            'Добавлен элемент ID: %d, Название: %s',
            $arFields['ID'],
            $arFields['NAME']
        );
        
        // Запись в лог
        AddMessage2Log($logMessage, 'iblock');
        
        // Отправка уведомления
        if ($arFields['IBLOCK_ID'] == 1) { // Новости
            self::sendNotification($arFields);
        }
    }
    
    private static function sendNotification($element)
    {
        // Отправка email уведомления
        $to = 'admin@example.com';
        $subject = 'Новая новость: ' . $element['NAME'];
        $message = 'Добавлена новая новость: ' . $element['NAME'];
        
        mail($to, $subject, $message);
    }
}

// Регистрация обработчика событий
AddEventHandler('iblock', 'OnAfterIBlockElementAdd', ['EventHandler', 'onAfterElementAdd']);

// ============================================================================
// 8. ВАЛИДАЦИЯ ДАННЫХ
// ============================================================================

/**
 * Пример 9: Валидация данных
 */
class DataValidator
{
    public static function validateNewsData($data)
    {
        $errors = [];
        
        // Проверка названия
        if (empty($data['NAME'])) {
            $errors[] = 'Название обязательно для заполнения';
        } elseif (strlen($data['NAME']) > 255) {
            $errors[] = 'Название не должно превышать 255 символов';
        }
        
        // Проверка описания
        if (!empty($data['PREVIEW_TEXT']) && strlen($data['PREVIEW_TEXT']) > 1000) {
            $errors[] = 'Описание не должно превышать 1000 символов';
        }
        
        // Проверка даты
        if (!empty($data['DATE_ACTIVE_FROM'])) {
            $date = DateTime::createFromFormat('d.m.Y H:i:s', $data['DATE_ACTIVE_FROM']);
            if (!$date) {
                $errors[] = 'Неверный формат даты';
            }
        }
        
        return $errors;
    }
}

// ============================================================================
// 9. ПАГИНАЦИЯ
// ============================================================================

/**
 * Пример 10: Пагинация с навигацией
 */
function getNewsWithPagination($page = 1, $perPage = 10)
{
    $arSelect = ['ID', 'NAME', 'PREVIEW_TEXT', 'DATE_ACTIVE_FROM'];
    $arFilter = [
        'IBLOCK_ID' => 1,
        'ACTIVE' => 'Y'
    ];
    
    // Подсчет общего количества
    $rsElements = CIBlockElement::GetList(
        ['DATE_ACTIVE_FROM' => 'DESC'],
        $arFilter,
        false,
        false,
        ['ID']
    );
    
    $totalCount = $rsElements->SelectedRowsCount();
    $totalPages = ceil($totalCount / $perPage);
    
    // Получение элементов для текущей страницы
    $rsElements = CIBlockElement::GetList(
        ['DATE_ACTIVE_FROM' => 'DESC'],
        $arFilter,
        false,
        [
            'nPageSize' => $perPage,
            'iNumPage' => $page
        ],
        $arSelect
    );
    
    $items = [];
    while ($element = $rsElements->GetNext()) {
        $items[] = $element;
    }
    
    return [
        'items' => $items,
        'pagination' => [
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'perPage' => $perPage
        ]
    ];
}

// ============================================================================
// 10. ПОИСК
// ============================================================================

/**
 * Пример 11: Поиск по инфоблоку
 */
function searchNews($query, $limit = 20)
{
    if (empty($query)) {
        return [];
    }
    
    $arSelect = ['ID', 'NAME', 'PREVIEW_TEXT', 'DATE_ACTIVE_FROM'];
    $arFilter = [
        'IBLOCK_ID' => 1,
        'ACTIVE' => 'Y',
        '%NAME' => $query // Поиск по названию
    ];
    
    $rsElements = CIBlockElement::GetList(
        ['DATE_ACTIVE_FROM' => 'DESC'],
        $arFilter,
        false,
        ['nTopCount' => $limit],
        $arSelect
    );
    
    $items = [];
    while ($element = $rsElements->GetNext()) {
        $items[] = $element;
    }
    
    return $items;
}

// ============================================================================
// ИСПОЛЬЗОВАНИЕ ПРИМЕРОВ
// ============================================================================

// Пример использования компонента
/*
$APPLICATION->IncludeComponent(
    "pang:simple",
    "",
    [
        "TITLE" => "Мой заголовок",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600"
    ]
);
*/

// Пример AJAX вызова
/*
BX.ajax.runComponentAction('pang:ajax', 'getData', {
    mode: 'class',
    data: { id: 1 }
}).then(function(response) {
    console.log(response.data);
});
*/

?> 