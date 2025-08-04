<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("keywords", "Keywords+");
$APPLICATION->SetPageProperty("description", "Description+");
$APPLICATION->SetPageProperty("TITLE", "Вторая страница");
$APPLICATION->SetTitle("Тестирую страницу");
?>
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
	"AREA_FILE_SHOW" => "file",
	"AREA_FILE_SUFFIX" => "inc",
	"EDIT_TEMPLATE" => "",
	"PATH" => "/test/test.php"
));?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>