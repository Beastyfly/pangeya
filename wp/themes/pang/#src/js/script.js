$(document).ready(function () {
    @@include('index.js');

    var requestScene = document.getElementById('scene');

    if ($(requestScene).length > 0) {
        var parallaxInstance = new Parallax(requestScene);
    }

    $('.mainland-surface--africa').mouseover(function () {
        $('.mainland-surface--africa, .company--africa').addClass('active');
    })

    $('.mainland-surface--eurasia').mouseover(function () {
        $('.mainland-surface--eurasia, .company--eurasia').addClass('active');
    })

    $('.mainland-surface--sa').mouseover(function () {
        $('.mainland-surface--sa, .company--sa').addClass('active');
    })

    $('.mainland-surface--na').mouseover(function () {
        $('.mainland-surface--na, .company--na').addClass('active');
    })

    $('.mainland-surface').mouseout(function () {
        $('.mainland-surface, .company--small').removeClass('active');
    })

    if ($('.mainland-surface--sa').length > 0) {
        showMainland();

        function showMainland() {
            $('.mainland-surface, .company--small').removeClass('active');
            $('.mainland-surface--africa, .company--africa').addClass('active');

            setTimeout(() => {
                $('.mainland-surface--africa, .company--africa').removeClass('active');
                $('.mainland-surface--eurasia, .company--eurasia').addClass('active');
            }, 3000);
            setTimeout(() => {
                $('.mainland-surface--eurasia, .company--eurasia').removeClass('active');
                $('.mainland-surface--sa, .company--sa').addClass('active');
            }, 6000);
            setTimeout(() => {
                $('.mainland-surface--sa, .company--sa').removeClass('active');
                $('.mainland-surface--na, .company--na').addClass('active');
            }, 9000);
        }

        setInterval(() => {
            showMainland();
        }, 12000);
    }


    // === FORM PHONE MASK START ===
    var input = document.querySelector(".form__input--phone");
    var input2 = document.querySelector(".mlwPhoneNumber");
    window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: function (callback) {
            $.get('https://ipinfo.io', function () { }, "jsonp").always(function (resp) {
                var countryCode = (resp && resp.country) ? resp.country : "us";
                callback(countryCode);
            });
        },
        preferredCountries: ["ru", "by", "kz", "de", "us", "gb"]
    });
    window.intlTelInput(input2, {
        initialCountry: "auto",
        allowDropdown: false,
        geoIpLookup: function (callback) {
            $.get('https://ipinfo.io', function () { }, "jsonp").always(function (resp) {
                var countryCode = (resp && resp.country) ? resp.country : "us";
                callback(countryCode);
            });
        },
        preferredCountries: ["ru", "by", "kz", "de", "us", "gb"]
    });
    // === FORM PHONE MASK END ===

    // === FORM PHONE MASK START ===
    $('.marketplace__filter-btn').click(function (e) {
        e.preventDefault();
        $('#marketplace-filter').addClass('_active');
        bodyLock();
    })

    $('.marketplace__filter-close, .marketplace__filter-accept a').click(function (e) {
        e.preventDefault();
        $('#marketplace-filter').removeClass('_active');
        bodyUnLock();
    })

    $('.marketplace__list-link--open').click(function (e) {
        e.preventDefault();
        $('#marketplace-list').addClass('_active');
    })
    $('.marketplace__list-link--close').click(function (e) {
        e.preventDefault();
        $('#marketplace-list').removeClass('_active');
    })
    // === FORM PHONE MASK END ===

    // === QUIZ END ===
    const quizQuestion = $('.quiz_section');
    for (let index = 0; index < quizQuestion.length; index++) {
        const element = quizQuestion[index];
        const commentInput = $(element).find('.qsm-question-comment__wrapper');
        const answers = $(element).find('.qmn_radio_answers');

        if (commentInput.length > 0) {
            $(answers).append(commentInput);
        }
    }

    $('.qsm-question-comment').on('change', function () {
        if ($(this).val() == 0) {
            $(this).parent('.qsm-question-comment__wrapper').removeClass('_active');
        }
        else {
            $(this).parent('.qsm-question-comment__wrapper').addClass('_active');
            $(this).closest('.qmn_radio_answers').find('.qmn_quiz_radio').prop('checked', true);
        }
    });

    $('.qsm-question-comment').on('focus', function () {
        $(this).parent('.qsm-question-comment__wrapper').addClass('_active');
        $(this).closest('.qmn_radio_answers').addClass('_comment');
    })
    $('.qsm-question-comment').on('focusout', function () {
        if ($(this).val() == 0) {
            $(this).parent('.qsm-question-comment__wrapper').removeClass('_active');
            $(this).closest('.qmn_radio_answers').removeClass('_comment');
        }
    })
    $('.qmn_quiz_radio').click(function () {
        $(this).closest('.qmn_radio_answers').removeClass('_comment');
        $(this).closest('.qmn_radio_answers').find('.qsm-question-comment__wrapper').removeClass('_active');
    })

    const quizLink = $('#quizLink');
    if (quizLink.length > 0) {
        var isClicked = true;
        console.log(isClicked);

        $('.popup-link.btn').on("click", function () {
            isClicked = false;
        })

        let vistits = sessionStorage.getItem('visits');

        setTimeout(() => {
            console.log(isClicked);

            if (vistits <= 1 && isClicked) {
                quizLink[0].click();
            }
        }, 45000);

        sessionStorage.setItem('visits', 2);
    }
    // === QUIZ END ===

    // === FRONT-SERVICES__ITEM-BTN START ===
    var myHash = location.hash;
    location.hash = '';

    if (myHash[1] != undefined) {
        $(`.tabs__triggers-item[href="${myHash}"]`)[0].click();
    };
    // === FRONT-SERVICES__ITEM-BTN END ===
})