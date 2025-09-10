<?php
// Блок «Партнёры-маркетплейсы»
?>
<section id="front-partners-3" class="front-partners">
    <div class="container">
        <h2 class="front-partners__title title-h2"><p>Ведущие мировые торговые онлайн площадки</p></h2>

        <div class="front-partners__feature">
            <div class="front-partners__feature-content">
                <div class="front-partners__feature-title title-subtitle-h2">Будущее за&nbsp;маркетплейсами</div>
                <div class="front-partners__feature-text">Последние 2&nbsp;года более 60% онлайн-покупок совершается на маркетплейсах, и эта цифра растёт</div>
            </div>
            <div class="front-partners__feature-btn">
                <a href="#request" class="btn btn-bg popup-link">Начните осваивать новые рынки</a>
            </div>
        </div>

        <!-- Слайдер партнёров (без JS пока статично) -->
        <div class="front-partners__list">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php
                    $partners = [
                        ["img" => "/upload/2021/07/partner-4.jpg",               "text" => "Наиболее популярный маркетплейс среди пользователей Интернета по всему миру"],
                        ["img" => "/upload/2023/07/tradeindia.svg",               "text" => "Ведущая B2B-платформа электронной коммерции в&nbsp;Индии"],
                        ["img" => "/upload/2021/09/ebay.png",                    "text" => "Крупнейший международный интернет-аукцион"],
                        ["img" => "/upload/2021/09/etsy.png",                    "text" => "Крупнейший маркетплейс с&nbsp;товарами ручной работы"],
                        ["img" => "/upload/2021/07/partner-6.jpg",               "text" => "Лидер электронной коммерции в&nbsp;Латинской Америке"],
                        ["img" => "/upload/2023/07/trendyol2023.png",            "text" => "Ведущая компания e-commerce в&nbsp;Турции"],
                        ["img" => "/upload/2021/09/lazada.png",                 "text" => "Крупнейшая площадка Юго-Восточной Азии"],
                    ];
                    foreach ($partners as $p): ?>
                        <div class="front-partners__item swiper-slide">
                            <div class="front-partners__item-wrapper">
                                <div class="front-partners__item-icon"><img src="<?= $p["img"] ?>" alt=""></div>
                                <div class="front-partners__item-text"><?= $p["text"] ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- стрелки / пагинация при инициализации Swiper из js -->
                <div class="swiper__controlls">
                    <div class="swiper__arrows">
                        <div class="swiper__button swiper__button-prev"><i class="icon-slider-arrow-left"></i></div>
                        <div class="swiper__pagination"></div>
                        <div class="swiper__button swiper__button-next"><i class="icon-slider-arrow-right"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Блок «и другие…» -->
        <div class="front-partners__another">
            <div class="front-partners__another-wrapper ibg" style="background-image:url(/upload/2021/07/partners-another-bg.jpg);">
                <h2 class="front-partners__another-title title-subtitle-h1">И другие маркетплейсы мира</h2>
                <div class="front-partners__another-link"><a href="/marketplace/" class="btn btn-bg">Посмотреть все</a></div>
                <img src="/upload/2021/07/partners-another-bg.jpg" alt="">
            </div>
        </div>
    </div>
</section> 