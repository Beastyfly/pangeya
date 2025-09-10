const swiper = new Swiper('.front-partners__list .swiper-container', {
    watchOverflow: true,
    slidesPerView: 2,
    spaceBetween: 20,
    autoHeight: false,
    pagination: {
        el: '.front-partners__list .swiper__pagination',
        type: 'bullets',
        clickable: true,
    },
    navigation: {
        nextEl: '.front-partners__list .swiper__button-next',
        prevEl: '.front-partners__list .swiper__button-prev',
    },
    breakpoints: {
        "650": {
            slidesPerView: 2,
            autoHeight: false,
        },
        "992": {
            slidesPerView: 4,
            slidesPerGroup: 4,
            autoHeight: false,
        },
    }
});

const clientsSwiper = new Swiper('.front-clients .swiper-container', {
    watchOverflow: true,
    slidesPerView: 2,
    autoHeight: true,
    breakpoints: {
        "768": {
            slidesPerView: 3,
            autoHeight: false,
        },
        "992": {
            slidesPerView: 6,
            autoHeight: false,
        },
    }
});

const newsSwiper = new Swiper('.front-news .swiper-container', {
    watchOverflow: true,
    slidesPerView: 1.1,
    breakpoints: {
        "575": {
            slidesPerView: 2,
        },
        "992": {
            slidesPerView: 3,
        },
    }
});

const partnersSlider = new Swiper('.partners-archive__slider .swiper-container', {
    watchOverflow: true,
    autoHeight: false,
    height: '155px',
    slidesPerView: 5,
    slidesPerGroup: 5,
    spaceBetween: 10,
    loop: false,
    direction: 'vertical',
    allowTouchMove: false,

    observer: true,
    observeParents: true,
    observeSlideChildren: true,

    pagination: {
        el: '.partners-archive__slider .swiper__pagination',
        type: 'bullets',
        clickable: true,
        renderBullet: function (index, className) {
            return '<span class="' + className + '">' + (index + 1) + '</span>';
        },
    },

    navigation: {
        nextEl: '.partners-archive__slider .swiper__button-next',
        prevEl: '.partners-archive__slider .swiper__button-prev',
    },
});

const sliders = document.querySelectorAll('.partners-archive__slider .swiper-container');

if (sliders.length > 0) {
    for (let index = 0; index < sliders.length; index++) {
        const element = sliders[index];
        const elementLength = element.querySelectorAll('.partners-archive__item').length;

        if (elementLength <= 5) {
            element.classList.add('_without-controlls')
            element.querySelector('.swiper__controlls').classList.add('_disabled');
        }
    }
}

const partnersArchiveTabs = document.querySelectorAll('#partnersArchiveTabs .tabs__triggers-item');

if (partnersArchiveTabs.length > 0) {
    let activeTabItems = document.querySelectorAll('.tabs__content-item--active .partners-archive__item');

    let sumHeight = 0;

    for (let index = 0; index < activeTabItems.length; index++) {
        const archiveElement = activeTabItems[index];
        const archiveItemStyle = getComputedStyle(archiveElement);
        const itemMargin = parseInt(archiveItemStyle.marginBottom);
        const itemHeight = parseInt(archiveItemStyle.height);

        if (index < 5) {
            sumHeight += itemHeight + itemMargin;
        }
    }

    if (!document.querySelector('.tabs__content-item--active .swiper-container').classList.contains('_without-controlls')) {
        sumHeight += 75;
    }

    document.querySelectorAll('.tabs__content-item--active .swiper-container')[0].style.height = `${sumHeight}px`;
}

for (let index = 0; index < partnersArchiveTabs.length; index++) {
    const element = partnersArchiveTabs[index];

    element.addEventListener('click', function () {
        let activeTabItems = document.querySelectorAll('.tabs__content-item--active .partners-archive__item');

        let sumHeight = 0;

        for (let index = 0; index < activeTabItems.length; index++) {
            const archiveElement = activeTabItems[index];
            const archiveItemStyle = getComputedStyle(archiveElement);
            const itemMargin = parseInt(archiveItemStyle.marginBottom);
            const itemHeight = parseInt(archiveItemStyle.height);

            if (index < 5) {
                sumHeight += itemHeight + itemMargin;
            }
        }

        if (!document.querySelector('.tabs__content-item--active .swiper-container').classList.contains('_without-controlls')) {
            sumHeight += 75;
        }

        document.querySelectorAll('.tabs__content-item--active .swiper-container')[0].style.height = `${sumHeight}px`;
    })
}