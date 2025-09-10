<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Contract\Controllerable;

class PangMarketplaceComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions()
    {
        return [
            'getList' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                ],
            ],
            'getFilters' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                ],
            ],
            'getDetail' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                ],
            ],
        ];
    }

    public function executeComponent()
    {
        $this->includeComponentTemplate();
    }

    private const IBLOCK_MARKETPLACE = 8;   // Маркетплейсы
    private const IBLOCK_COUNTRY     = 9;   // Страны присутствия
    private const IBLOCK_CATEGORY    = 10;  // Категории товаров

    // Получение списка маркетплейсов с фильтрами
    public function getListAction($search = '', $country = [], $category = [])
    {
        if (!Loader::includeModule('iblock')) {
            return ['items' => []];
        }

        $arSelect = [
            'ID', 'NAME', 'PREVIEW_PICTURE',
            'PROPERTY_URL', 'PROPERTY_COUNT', 'PROPERTY_COUNTRY', 'PROPERTY_CATEGORY',
        ];

        $arFilter = [
            'IBLOCK_ID' => self::IBLOCK_MARKETPLACE,
            'ACTIVE'    => 'Y',
        ];

        // Поиск по названию (частичный)
        if ($search !== '') {
            $arFilter['%NAME'] = trim($search);
        }

        // Фильтр по странам
        if (!empty($country)) {
            $arFilter['PROPERTY_COUNTRY'] = $country; // массив ID
        }

        // Фильтр по категориям
        if (!empty($category)) {
            $arFilter['PROPERTY_CATEGORY'] = $category; // массив ID
        }

        $items = [];

        $rs = CIBlockElement::GetList(
            ['SORT' => 'ASC'],
            $arFilter,
            false,
            false,
            $arSelect
        );
        while ($ar = $rs->GetNext()) {
            $items[] = [
                'ID'       => (int)$ar['ID'],
                'NAME'     => $ar['NAME'],
                'URL'      => $ar['PROPERTY_URL_VALUE'],
                'COUNT'    => $ar['PROPERTY_COUNT_VALUE'],
                'COUNTRY'  => $ar['PROPERTY_COUNTRY_VALUE'] ?: [],
                'CATEGORY' => $ar['PROPERTY_CATEGORY_VALUE'] ?: [],
                'IMAGE'    => $ar['PREVIEW_PICTURE'] ? CFile::GetPath($ar['PREVIEW_PICTURE']) : null,
            ];
        }

        return ['items' => $items];
    }

    // Получение фильтров (страны и категории)
    public function getFiltersAction()
    {
        if (!Loader::includeModule('iblock')) {
            return ['countries' => [], 'categories' => []];
        }

        $countries = $this->getElementsForFilter(self::IBLOCK_COUNTRY);
        $categories = $this->getElementsForFilter(self::IBLOCK_CATEGORY);

        return [
            'countries'  => $countries,
            'categories' => $categories,
        ];
    }

    // Получение детальной информации по элементу
    public function getDetailAction($id)
    {
        $id = (int)$id;
        if ($id <= 0 || !Loader::includeModule('iblock')) {
            return ['item' => null];
        }

        $arSelect = [
            'ID', 'NAME', 'PREVIEW_PICTURE',
            'PROPERTY_URL', 'PROPERTY_COUNT', 'PROPERTY_COUNTRY', 'PROPERTY_CATEGORY',
        ];

        $arFilter = [
            'IBLOCK_ID' => self::IBLOCK_MARKETPLACE,
            'ACTIVE'    => 'Y',
            'ID'        => $id,
        ];

        $rs = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        if ($ar = $rs->GetNext()) {
            $item = [
                'ID'       => (int)$ar['ID'],
                'NAME'     => $ar['NAME'],
                'URL'      => $ar['PROPERTY_URL_VALUE'],
                'COUNT'    => $ar['PROPERTY_COUNT_VALUE'],
                'COUNTRY'  => $ar['PROPERTY_COUNTRY_VALUE'] ?: [],
                'CATEGORY' => $ar['PROPERTY_CATEGORY_VALUE'] ?: [],
                'IMAGE'    => $ar['PREVIEW_PICTURE'] ? CFile::GetPath($ar['PREVIEW_PICTURE']) : null,
            ];
            return ['item' => $item];
        }

        return ['item' => null];
    }

    /**
     * Вспомогательный метод: возвращает элементы инфоблока для фильтра
     * @param int $iblockId
     * @return array
     */
    private function getElementsForFilter(int $iblockId): array
    {
        $result = [];

        $rs = CIBlockElement::GetList(
            ['NAME' => 'ASC'],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
            false,
            false,
            ['ID', 'NAME']
        );
        while ($ar = $rs->GetNext()) {
            $result[] = [
                'ID'   => (int)$ar['ID'],
                'NAME' => $ar['NAME'],
            ];
        }
        return $result;
    }
}