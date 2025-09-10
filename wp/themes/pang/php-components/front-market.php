<?php 
echo '<section id="front-market-'. $id .'" class="front-market" style="background-image: url('. get_field('front-market_bg', pll_current_language('slug')) .');">';
    echo '<div class="container">';
        echo '<div class="front-market__body">';
            $title = get_field('front-market_title', pll_current_language('slug'));
            $text = get_field('front-market_text', pll_current_language('slug'));
            $link = get_field('front-market_btn', pll_current_language('slug'));

            echo ($title != '' ? '<h2 class="front-market__title title-h2">'. $title .'</h2>' : '');
            echo ($text != '' ? '<div class="front-market__text">'. $text .'</div>' : '');

            if ($link) :
                echo '<div class="front-market__btn">';
                    echo '<a href="'. $link['url'] .'" class="btn btn-bg popup-link" target="'. $link['target'] .'">'. $link['title'] .'</a>';
                echo '</div>';
            endif;
        echo '</div>';
        echo '<div class="front-market__parallax">';
            echo '<ul id="scene">';
                echo '<li class="layer" data-depth="0.4"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-1.svg" alt="" class="swing-1"></li>';
                echo '<li class="layer" data-depth="-0.22"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-2.svg" alt="" class="swing-2"></li>';
                echo '<li class="layer" data-depth=".25"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-3.svg" alt="" class="swing-3"></li>';
                echo '<li class="layer" data-depth="-.44"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-4.svg" alt="" class="swing-4"></li>';
                echo '<li class="layer" data-depth=".2"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-5.svg" alt="" class="swing-5"></li>';
                echo '<li class="layer" data-depth="-.33"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-6.svg" alt="" class="swing-6"></li>';
                echo '<li class="layer" data-depth="-.16"><img src="'. get_template_directory_uri() .'/pang/img/home/parallax/parallax-7.svg" alt="" class="swing-7"></li>';
            echo '</ul>';
        echo '</div>';
    echo '</div>';
echo '</section>';
?>