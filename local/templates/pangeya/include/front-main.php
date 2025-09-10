<?php
// Первый блок главной страницы (hero-секция)
?>
<section class="front-main">
    <!-- Top (hero) -->
    <div class="front-main__top">
        <div class="image-full">
            <div class="front-main__top-content image-full__content">
                <div class="container">
                    <div class="image-full__body">
                        <div class="front-main__subtitle title-subtitle-h1">
                            <p><b>PANGEYA</b></p>
                            <p>Объединяя континенты</p>
                        </div>
                        <h1 class="front-main__title title-h2">
                            <p>Выход на маркетплейсы мира <span style="color: #ffe600;">в один клик</span></p>
                        </h1>
                        <div class="front-main__btn">
                            <a href="#request" class="popup-link btn btn-bg">Оставить заявку</a>
                            <div class="front-main__btn-anim">
                                <img src="/upload/2021/05/text-anim-2.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Планета -->
            <div class="front-main__top-planet image-full__image">
                <?php
                // SVG иллюстрация планеты (скопирована из WP-темы)
                @include $_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/include/planet.php";
                ?>
            </div>
        </div>

        <!-- Features (иконки + текст) -->
        <div class="front-main__features container">
            <div class="front-main__features-item">
                <div class="front-main__features-item-wrapper">
                    <div class="front-main__features-item-icon">
                        <img src="/upload/2021/05/front-main_features-icon-1-1.svg" alt="Готовые решения">
                    </div>
                    <div class="front-main__features-item-content">
                        <div class="front-main__features-item-label">Готовые решения</div>
                        <div class="front-main__features-item-text">для экспортных продаж и&nbsp;масштабирования бизнеса</div>
                    </div>
                </div>
            </div>
            <div class="front-main__features-item">
                <div class="front-main__features-item-wrapper">
                    <div class="front-main__features-item-icon">
                        <img src="/upload/2021/05/front-main_features-icon-2-1.svg" alt="Профессиональное продвижение">
                    </div>
                    <div class="front-main__features-item-content">
                        <div class="front-main__features-item-label">Профессиональное продвижение</div>
                    </div>
                </div>
            </div>
            <div class="front-main__features-item">
                <div class="front-main__features-item-wrapper">
                    <div class="front-main__features-item-icon">
                        <img src="/upload/2021/05/front-main_features-icon-3-2.svg" alt="Поддержка 24/7">
                    </div>
                    <div class="front-main__features-item-content">
                        <div class="front-main__features-item-label">Поддержка 24/7</div>
                    </div>
                </div>
            </div>
            <div class="front-main__features-item">
                <div class="front-main__features-item-wrapper">
                    <div class="front-main__features-item-content">
                        <div class="front-main__features-item-label">Начните осваивать новые рынки</div>
                        <div class="front-main__features-item-link">
                            <a href="#request" class="text-link popup-link">Начать сейчас</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom (о компании) -->
    <div class="front-main__bottom">
        <div class="container">
            <h3 class="front-main__about-title title-h2">О нас</h3>
            <div class="front-main__about-achievements-row">
                <div class="front-main__about-achievements-left">
                    <div class="front-main__about-achievements-label">
                        <p><strong>PANGEYA</strong> — компания по управлению международными продажами</p>
                    </div>
                </div>
                <div class="front-main__about-achievements-right">
                    <p>Мы стремимся, чтобы любой производитель имел возможность продавать товары на всех континентах планеты.<br>
                    В нашем подходе к масштабированию ваших продаж на международном рынке мы используем маркетплейсы, торговые сети, интернет-магазины, работу с&nbsp;дистрибьюторами, осуществляем поиск покупателей, шаг за&nbsp;шагом помогая развиваться в&nbsp;выбранном регионе</p>
                </div>
            </div>
        </div>
    </div>
</section> 