<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
?>
<div class="container"><img src="/upload/preview-3.png.webp" alt=""><h1 class="preview1__title title-h2">Наши клиенты</h1><div class="preview1__text _content"><p>Наш успех - это, прежде всего, успех наших клиентов.</p><p>Коллектив PANGEYA высоко ценит ваше доверие и делает всё, чтобы работа с нами оставила только приятные впечатления и переросла в долгое плодотворное сотрудничество.</p></div></div></section>
<?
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