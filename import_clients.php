<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule("iblock")) {
    die("Модуль инфоблоков не подключен");
}

$iblockId = 4; // ID вашего инфоблока

$clients = [
    [
        'NAME' => 'Plinar',
        'SITE' => 'https://plinar.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/uploads/2024/02/plinar.webp',
        'PREVIEW_TEXT' => 'Разработка дополненной реальности для бизнеса, образования, маркетинга, промышленности, ритейла и др.',
    ],
    [
        'NAME' => 'ООО ТД Авитрон',
        'SITE' => 'https://tdavitron.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2024/02/ooo-td-avitron.jpg.webp',
        'PREVIEW_TEXT' => 'Производство и продажа электробритв. Реализация мелкой электробытовой техники от производителя.',
    ],
    [
        'NAME' => 'L`Micelle',
        'SITE' => 'https://nano-micelle.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2024/02/lmicelle.jpg.webp',
        'PREVIEW_TEXT' => "L`Micelle — это косметическая продукция на основе уникальой рецептуры, сочетающей природную силу растений и инновационные разработки.\nОсновные направления компании:\n— Производство мицеллярных масел в ассортименте\n— Наноэмульсии с размером частиц 20-200 нм.\n— Средства с повышенной трансдермальной проницаемостью.\n— Косметические средства для кожи.",
    ],
    [
        'NAME' => 'Altay seligor',
        'SITE' => 'https://www.altay-seligor.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2024/02/altaj-seligor.png.webp',
        'PREVIEW_TEXT' => 'Производственная компания «Алтай-Селигор» основана в 1991 году в Бийске. Компания производит продукцию для здорового и правильного питания из растительного сырья с высокогорий Алтая в ассортименте: безалкогольные бальзамы; сиропы шиповника; травяные чаи; знаменитый алтайский мёд; орехи и ягоды; пищевые сыродавленные масла. Все продукты производятся исключительно из натуральных компонентов, без синтетических консервантов, усилителей вкуса и ароматизаторов.',
    ],
    [
        'NAME' => 'Bodo',
        'SITE' => 'https://bodo.su/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2024/02/bodo.jpg.webp',
        'PREVIEW_TEXT' => 'Российский производитель качественной, стильной и удобной одежды для детей и подростков. Выпускают капсульные коллекции 2-3 раза в месяц, все модели в коллекции сочетаются между собой. Базовые модели, всегда в наличии в разных цветах. Уделяют большое внимание аксессуаром. Также ежегодно выпускаем школьную коллекцию и новогоднюю. Постоянные участники в выставке детская мода в г Москва.',
    ],
    [
        'NAME' => 'Иван Поле',
        'SITE' => 'https://ivan-pole.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/06/2021-09-16_12-54-26.png.webp',
        'PREVIEW_TEXT' => 'Здоровый образ жизни и осознанное питание. Каждый продукт бренда Иван-поле дополняет правильный и продуманный рацион. Собственная сырьевая база позволяет создать не только качественный, но и диетический продукт по выгодной цене.',
    ],
    [
        'NAME' => 'Cимбат',
        'SITE' => 'https://igr.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/06/0a477a4182e07d5c6f8c5efd6d5578f6.jpg.webp',
        'PREVIEW_TEXT' => 'Есть такая работа — дарить детям радость. Компания «Симбат» на рынке игрушек с 1995 года. Сегодня ассортимент компании — более 15 000 различных товаров для детей, произведенных в России, Польше, Китае, Тайване и Гонконге.',
    ],
    [
        'NAME' => 'Napapijri',
        'SITE' => 'https://www.napapijri.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/06/napa.png.webp',
        'PREVIEW_TEXT' => 'Бренд, вдохновленный изысканностью великих экспедиций и бесстрашными исследователями. Продукция Napapijri — повседневная одежда, сумки, обувь и аксессуары премиум-класса.',
    ],
    [
        'NAME' => 'Bossa Nova',
        'SITE' => 'https://bossanovakids.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/plate.png.webp',
        'PREVIEW_TEXT' => 'Безупречное качество и оригинальный дизайн. «Bossa Nova» – российский бренд детской одежды. Производством вещей для маленьких модников занимается с 1999 года. Доступные цены и безопасность вещей для детского здоровья — бренд зарекомендовал себя не только на отечественном рынке, но и за рубежом.',
    ],
    [
        'NAME' => 'Aresa',
        'SITE' => 'http://aresa-techno.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/06/adikj_d5cri.jpg.webp',
        'PREVIEW_TEXT' => 'Надёжную технику в каждый дом! Компания «ARESA» – один из лидеров продаж в странах Восточной Европы, Прибалтики, Кавказа, Центральной Азии и, конечно, в России. Бренд создан в 2006 году как совместный белорусско-немецкий проект, сегодня прочно удерживает свои позиции на рынке бытовой техники.',
    ],
    [
        'NAME' => 'Artie',
        'SITE' => 'https://artie-kids.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/section2-4.jpg.webp',
        'PREVIEW_TEXT' => 'Комфорт, уют и безопасность. «Artie» – производитель стильной одежды для новорожденных и детей младшего возраста. Бренд отдает предпочтение натуральным тканям и пряже, использует гипоаллергенные красители. Сезонные коллекции «Artie» презентует на CJF Moscow, INDX Kidswear UK, Playtime Paris.',
    ],
    [
        'NAME' => 'Hell Energy Drink',
        'SITE' => 'https://www.wildberries.ru/brands/hell-energy-drink',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/2021-06-10_16-17-21.png.webp',
        'PREVIEW_TEXT' => 'Заряд бодрости и энергии. Венгерские энергетические напитки не содержат ГМО и консерванты. Безалкогольная продукция Hell Energy — это премиальное качество по честной цене. В ассортименте лучшие ароматы: тутти-фрутти, красный виноград, яблоко и мультивитаминный напиток со смешанными фруктами.',
    ],
    [
        'NAME' => 'Облако',
        'SITE' => 'http://oblako.store/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/06/oblako-img.jpg.webp',
        'PREVIEW_TEXT' => 'Широкий ассортимент продукции для кальянных любителей. Более года «Облако» производит чаши для кальянов, покорившие просторы нашей страны и всего мира: Греция, Чехия, Германия, Казахстан, Белоруссия, США.',
    ],
    [
        'NAME' => 'La'Dor',
        'SITE' => 'https://koreatrade.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/05/2021-06-10_16-09-08.png.webp',
        'PREVIEW_TEXT' => 'Только лучшее для ваших волос. Продукция La`dor — средства по уходу за локонами и кожным покровом головы из Южной Кореи. С 2008 года компания разрабатывает новую косметику, для того чтобы каждая девушка смогла обеспечить себя профессиональным уходом в домашних условиях.',
    ],
    [
        'NAME' => 'Алтайская пенка',
        'SITE' => 'https://aproduct22.com/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/6060347076.jpg.webp',
        'PREVIEW_TEXT' => 'Ключевые ингредиенты для создания напитков и вкусных блюд. Какао-порошок, сухое молоко, заменитель сливок, смеси для коктейлей, мороженого и многое другое. Компания особенно гордится своим производством, ведь оно находится в России, на территории Алтайского края.',
    ],
    [
        'NAME' => 'MAYER & BOCH',
        'SITE' => 'http://mayer-boch.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/05/362934_0.jpg.webp',
        'PREVIEW_TEXT' => 'Столетняя история богатого арсенала технологических решений. MAYER & BOCH зарекомендовала себя надежным поставщиком товаров для кухни и дома среднего ценового диапазона. Ассортимент из > 8000 товарных наименований: нержавеющая, керамическая, доломитовая посуда, бытовая техника и многое другое.',
    ],
    [
        'NAME' => 'Ура-Пастила',
        'SITE' => 'https://agro07.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/2021-06-10_15-49-21.jpg.webp',
        'PREVIEW_TEXT' => 'Надежность в качестве и экологической чистоте продукции. Натуральная фруктовая пастила без сахара — любимое лакомство как для детей, так и взрослых. С 2007 года компания развивается и ежегодно увеличивает производственные мощности и сельскохозяйственные площади.',
    ],
    [
        'NAME' => 'Мясничий',
        'SITE' => 'https://www.wildberries.ru/brands/myasnichiy',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/05/2021-06-08_08-34-52.png.webp',
        'PREVIEW_TEXT' => 'Уникальная линейка томленого мяса диких животных. В ассортименте бренда 50+ SKU: паштеты, халяль, диковинная сибирь, фитнес-меню, блюда народов мира и классическая ГОСТ консервация. Только натуральные ингредиенты с повышенным содержанием белка.',
    ],
    [
        'NAME' => 'Veliy',
        'SITE' => 'https://veliy-carpets.ru/',
        'PREVIEW_PICTURE' => 'https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/05/9804.jpg.webp',
        'PREVIEW_TEXT' => 'Уютный и ухоженный вид вашего интерьера. Влаговпитывающие придверные коврики Veliy защищают помещения от уличной пыли, грязи, снега и песка. А главное — исключают риск поскользнуться на твердых поверхностях полов.',
    ],
];

foreach ($clients as $client) {
    // Скачиваем картинку во временный файл
    $tmpFile = tempnam(sys_get_temp_dir(), 'client_img');
    file_put_contents($tmpFile, file_get_contents($client['PREVIEW_PICTURE']));
    $arPicture = CFile::MakeFileArray($tmpFile);
    $arPicture['name'] = basename($client['PREVIEW_PICTURE']);

    $el = new CIBlockElement;
    $arLoadProductArray = [
        "IBLOCK_ID"      => $iblockId,
        "NAME"           => $client['NAME'],
        "ACTIVE"         => "Y",
        "PREVIEW_TEXT"   => $client['PREVIEW_TEXT'],
        "PREVIEW_PICTURE"=> $arPicture,
        "PROPERTY_VALUES"=> [
            "SITE" => $client['SITE'],
        ],
    ];
    if ($PRODUCT_ID = $el->Add($arLoadProductArray)) {
        echo "Добавлен: {$client['NAME']}<br>";
    } else {
        echo "Ошибка: {$el->LAST_ERROR}<br>";
    }
    unlink($tmpFile);
} 