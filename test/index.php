<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Разработка для Жени");
$name = "fio";

$arResult = [
    'name' => 'Dima',
    'phone' => '89185874347',
];

function getSumm($a, $b){
    $result = $a + $b;
    return $result;
}

$number_a = 12;
$number_b = 15;

$number_sum = getSumm($number_a, $number_b);
echo $number_sum;



function getName(){
    $name = "Chips";
    return $name;
}
$str = getName();
echo $str;
echo "<br>";

function getText($str1, $str2){
    $promResult = $str1 . "Hello";
    $result = $promResult . $str2;
    return $result;
}

$str1 = "aaa";
$str2 = "ooo";

$str3 = getText($str1, $str2);
echo $str3;
echo "<br>";

echo $str3;
function getFinalResult(){

}
?>
<style>
    .name {
        color: red;
    }
    .phone {
        color: green;
    }
</style>
<div class="wrapper" style="width: 50%; display: flex; flex-direction: row; justify-content: center; align-items: center;">
    <div class="user_info">
        <div class="name" ><?=$arResult['name'];?></div>
        <div class="phone"><?=$arResult['phone'];?></div>
    </div>
</div>
