<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class LanguageSwitcherComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        $arParams["CACHE_TYPE"] = $arParams["CACHE_TYPE"] ?? "A";
        $arParams["CACHE_TIME"] = $arParams["CACHE_TIME"] ?? 3600;
        $arParams["SHOW_CURRENT_LANGUAGE"] = $arParams["SHOW_CURRENT_LANGUAGE"] ?? "Y";
        
        return $arParams;
    }

    public function executeComponent()
    {
        if ($this->startResultCache()) {
            $this->arResult = $this->getLanguages();
            $this->includeComponentTemplate();
        }
    }

    private function getLanguages()
    {
        $arLanguages = array();
        
        // Получаем список сайтов
        $rsSites = CSite::GetList($by = "sort", $order = "asc", array("ACTIVE" => "Y"));
        while ($arSite = $rsSites->Fetch()) {
            $arLanguages[] = array(
                "ID" => $arSite["ID"],
                "NAME" => $arSite["NAME"],
                "LANGUAGE_ID" => $arSite["LANGUAGE_ID"],
                "DIR" => $arSite["DIR"],
                "SERVER_NAME" => $arSite["SERVER_NAME"],
                "IS_CURRENT" => $arSite["ID"] == SITE_ID,
                "URL" => $this->getLanguageUrl($arSite)
            );
        }
        
        return $arLanguages;
    }
    
    private function getLanguageUrl($arSite)
    {
        $protocol = CMain::IsHTTPS() ? "https://" : "http://";
        $serverName = $arSite["SERVER_NAME"] ?: $_SERVER["SERVER_NAME"];
        $dir = $arSite["DIR"];
        
        // Получаем текущий путь без языка
        $currentPath = $_SERVER["REQUEST_URI"];
        if (strpos($currentPath, "/" . LANGUAGE_ID . "/") === 0) {
            $currentPath = substr($currentPath, 3);
        }
        
        return $protocol . $serverName . $dir . $currentPath;
    }
}
?>
