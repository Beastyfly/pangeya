<?php
// Блок «Наши решения» (services)
?>
<section id="front-servies-4" class="front-services">
    <div class="container">
        <h2 class="front-services__title title-h2"><p>Наши решения</p></h2>
        <div class="front-services__list">
            <?php
            $services = [
                [
                    'icon'  => '/upload/2021/05/services-1.svg',
                    'href'  => '/uslugi/#block10-2Tab-2',
                    'title' => 'Реализация ваших товаров через магазины PANGEYA на маркетплейсах',
                ],
                [
                    'icon'  => '/upload/2021/05/services-3.svg',
                    'href'  => '/uslugi/#block10-2Tab-1',
                    'title' => 'Услуги по логистике и хранению вашей продукции в других странах',
                ],
                [
                    'icon'  => '/upload/2021/05/services-4.svg',
                    'href'  => '/uslugi/#block10-2Tab-4',
                    'title' => 'Аналитика на маркетплейсах и маркетинговые исследования',
                ],
                [
                    'icon'  => '/upload/2021/08/services-5.svg',
                    'href'  => '/uslugi/#block10-2Tab-3',
                    'title' => 'Обучение работе на маркетплейсах и консалтинг по экспорту',
                ],
            ];
            foreach ($services as $s): ?>
                <div class="front-services__item">
                    <div class="front-services__item-wrapper">
                        <div class="front-services__item-icon"><img src="<?= $s['icon'] ?>" alt=""></div>
                        <a href="<?= $s['href'] ?>" class="front-services__item-title" target=""><?= $s['title'] ?></a>
                        <div class="front-services__item-btn"><a href="<?= $s['href'] ?>" class="btn btn-bg" target="">Узнать больше</a></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section> 