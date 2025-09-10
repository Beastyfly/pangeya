<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Новости банка");
// Добавляем hero-блок главной страницы
$APPLICATION->IncludeFile(
	"/local/templates/pangeya/include/front-main.php",
	[],
	["SHOW_BORDER" => false, "MODE" => "php"]
);

$APPLICATION->IncludeFile(
	"/local/templates/pangeya/include/front-horizons.php",
	[],
	["SHOW_BORDER" => false, "MODE" => "php"]
);

$APPLICATION->IncludeFile(
	"/local/templates/pangeya/include/front-partners.php",
	[],
	["SHOW_BORDER" => false, "MODE" => "php"]
);

$APPLICATION->IncludeFile(
	"/local/templates/pangeya/include/front-services.php",
	[],
	["SHOW_BORDER" => false, "MODE" => "php"]
);
?>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>