<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Подключаем языковые файлы
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/header.php");
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/faq.php");

$APPLICATION->SetTitle(GetMessage("FAQ_TITLE"));
?>
    <div class="breadcrumbs container">
        <div class="breadcrumbs__wrapper" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <span class="breadcrumbs__link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                <a href="/" itemprop="item">
                    <span itemprop="name"><?= GetMessage("BREADCRUMBS_HOME") ?></span>
                </a>
            </span>
            <span class="breadcrumbs__separator">
                <i class="icon-breadcrumbs"></i>
            </span>
            <span class="breadcrumbs__title"><?= GetMessage("FAQ_TITLE") ?></span>
        </div>
    </div>
    
    <section id="preview1-1" class="preview1 ibg" style="background-image: url('/upload/preview-5-scaled.jpg.webp');">
        <div class="container">
            <img src="https://pangeyagroup.com/wp-content/webp-express/webp-images/uploads/2021/09/preview-5-scaled.jpg.webp" alt="">
            <h1 class="preview1__title title-h2">
                <p><?= GetMessage("FAQ_TITLE") ?></p>
            </h1>
            <div class="preview1__text _content">
                <p><?= GetMessage("FAQ_SUBTITLE") ?></p>
            </div>
        </div>
    </section>
    
    <section id="front-faq-2" class="front-faq">
        <div class="container">
            <div id="frontFaqAccordion" data-spollers="" data-one-spoller="" class="front-faq__list accordion accordion-one _init">
                
                <div class="accordion__item">
                    <button type="button" data-spoller="" class="accordion__title">
                        <span><?= GetMessage("FAQ_QUESTION_1") ?></span>
                        <i class="icon-accordion-arrow"></i>
                    </button>
                    <div class="accordion__text _content" style="" hidden="">
                        <p>PANGEYA предлагает комплексные решения для выхода компаний на международные рынки:</p>
                        <ul>
                            <li>Технический импорт и сопровождение продаж с полным соблюдением законодательных требований выбранных стран</li>
                            <li>Реализация продукции через собственную инфраструктуру PANGEYA и глобальные торговые площадки</li>
                            <li>Предоставление торговой и сервисной инфраструктуры для самостоятельной работы компаний за рубежом</li>
                            <li>Маркетинговое продвижение: реклама, PR и поддержка бренда на международных рынках</li>
                        </ul>
                        <p>Мы создаём полный цикл сопровождения, помогая компаниям уверенно выходить на новые рынки и масштабировать продажи.</p>
                    </div>
                </div>
                
                <div class="accordion__item">
                    <button type="button" data-spoller="" class="accordion__title">
                        <span><?= GetMessage("FAQ_QUESTION_2") ?></span>
                        <i class="icon-accordion-arrow"></i>
                    </button>
                    <div class="accordion__text _content" style="" hidden="">
                        <p>Наша компания поможет вам не просто продавать, а масштабировать бизнес.<br>Мы:</p>
                        <ul>
                            <li>Расширяем географию продаж — вы сможете выйти на новые регионы и страны без лишних затрат и сложностей</li>
                            <li>Увеличиваем количество каналов сбыта — подключаем дополнительные площадки, что повышает охват и продажи</li>
                            <li>Работаем с продвижением продукции — настраиваем рекламу, оптимизируем карточки товаров и повышаем видимость бренда</li>
                        </ul>
                        <p>В итоге вы не ограничиваетесь текущими площадками и получаете больше клиентов и прибыли.</p>
                    </div>
                </div>
                
                <div class="accordion__item">
                    <button type="button" data-spoller="" class="accordion__title">
                        <span><?= GetMessage("FAQ_QUESTION_3") ?></span>
                        <i class="icon-accordion-arrow"></i>
                    </button>
                    <div class="accordion__text _content" hidden="">
                        <p>Всё зависит от специфики вашей продукции. Для разных категорий товаров эффективными могут быть разные площадки. Иногда наиболее выгодным решением может оказаться вовсе не маркетплейс, а альтернативные каналы продаж.<br>Чтобы определить оптимальную стратегию, важно проанализировать:</p>
                        <ul>
                            <li>особенности вашего товара и спрос на него</li>
                            <li>целевую аудиторию и регионы с наибольшим потенциалом</li>
                            <li>возможности логистики в другие регионы или страны</li>
                        </ul>
                    </div>
                </div>
                
                <div class="accordion__item">
                    <button type="button" data-spoller="" class="accordion__title">
                        <span><?= GetMessage("FAQ_QUESTION_4") ?></span>
                        <i class="icon-accordion-arrow"></i>
                    </button>
                    <div class="accordion__text _content" hidden="">
                        <p>Срок выхода зависит от множества факторов: готовности контента и документов, количества товаров, сложности интеграции и выбранных площадок. В среднем процесс занимает от нескольких недель до нескольких месяцев.</p>
                        <p>Мы анализируем вашу ситуацию, готовим стратегию выхода и сопровождаем процесс, чтобы максимально ускорить запуск.</p>
                    </div>
                </div>
                
                <div class="accordion__item">
                    <button type="button" data-spoller="" class="accordion__title">
                        <span><?= GetMessage("FAQ_QUESTION_5") ?></span>
                        <i class="icon-accordion-arrow"></i>
                    </button>
                    <div class="accordion__text _content" hidden="">
                        <p>Если для выхода на выбранный рынок сертификаты необходимы, мы можем помочь оформить их.</p>
                        <p>В случае, если процедура получения сертификатов будет сложной и затратной, мы подберём альтернативные рынки и регионы, где есть перспективы продаж вашей продукции без обязательной сертификации.</p>
                    </div>
                </div>
                
                <!-- Добавьте остальные вопросы аналогично -->
                
            </div>
        </div>
    </section>

<style>
.accordion__text {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    will-change: max-height;
}
.accordion__item.active .accordion__text {
    /* max-height выставляется через JS */
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Сначала скрываем все .accordion__text
    document.querySelectorAll('.accordion__text').forEach(function(el) {
        el.removeAttribute('hidden');
        el.style.maxHeight = '0px';
    });
    // Открываем те, что должны быть открыты по умолчанию
    document.querySelectorAll('.accordion__item.active .accordion__text').forEach(function(content) {
        content.style.maxHeight = content.scrollHeight + 'px';
    });

    document.querySelectorAll('.accordion__title').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const item = btn.closest('.accordion__item');
            const content = item.querySelector('.accordion__text');
            const accordion = item.closest('.accordion');
            const one = accordion && (accordion.classList.contains('accordion-one') || accordion.hasAttribute('data-one-spoller'));

            if (!item || !content) return;

            if (one && accordion) {
                accordion.querySelectorAll('.accordion__item').forEach(function(otherItem) {
                    if (otherItem !== item) {
                        const otherContent = otherItem.querySelector('.accordion__text');
                        if (otherContent && otherItem.classList.contains('active')) {
                            otherContent.style.maxHeight = '0px';
                            otherItem.classList.remove('active');
                        }
                    }
                });
            }

            if (!item.classList.contains('active')) {
                // Открыть с анимацией
                content.style.maxHeight = content.scrollHeight + 'px';
                item.classList.add('active');
            } else {
                // Закрыть с анимацией
                content.style.maxHeight = '0px';
                item.classList.remove('active');
            }
        });
    });
});
</script>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
