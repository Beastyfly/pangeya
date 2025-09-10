<?php 
get_header(); 

echo '<main class="site__main">';
    /*=====   BREADCRUMBS START   ======*/
    echo '<div class="breadcrumbs container">';
        echo '<div class="breadcrumbs__wrapper" itemscope="" itemtype="http://schema.org/BreadcrumbList">';
            echo '<span class="breadcrumbs__link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">';
                echo '<a href="'. home_url('') .'" itemprop="item">';
                    echo '<span itemprop="name">'. get_field('breadcrumbs_home', pll_current_language('slug')) .'</span>';
                echo '</a>';
            echo '</span>';
            echo '<span class="breadcrumbs__separator"><i class="icon-breadcrumbs"></i></span>';
            echo '<span class="breadcrumbs__title">'. get_field('breadcrumbs_partners', pll_current_language('slug')) .'</span>';
        echo '</div>';
    echo '</div>';
    /*=====   BREADCRUMBS END   ======*/
    
    /*=====   PREVIEW1 START   ======*/
    $privew = get_field('partners-archive_preview', pll_current_language('slug'));
    $privewBg = $privew['preview_bg'];
    $privewTitle = $privew['preview_title'];
    
    if ( $privewBg ) :
        echo '<section class="preview1 ibg">';
            echo '<div class="container">';
                echo '<img src="'. $privewBg['url'] .'" alt="'. $privewBg['alt'] .'">';
                
                echo ($privewTitle != '' ? '<h1 class="preview1__title title-h2">'. $privewTitle .'</h1>' : '');
            echo '</div>';
        echo '</section>';
    endif;
    /*=====   PREVIEW1 END   ======*/

    /*=====   MAIN LIST START   ======*/
    $main = get_field('partners-archive_main', pll_current_language('slug'));
    $mainTitle = $main['main_title'];
    $benefits = $main['main_benefits'];

    echo ($mainTitle != '' ? '<h2 class="partners-archive-main__title container">'. $mainTitle .'</h2>' : '');

    echo '<section class="partners-archive-main">';
        echo '<div class="container">';
            if ( $benefits ) :
                echo '<div class="partners-archive-main__benefits partners-benefits">';
                    foreach ( $benefits as $benefit ) :
                        $benefitIcon = $benefit['main_benefit-icon'];
                        $benefitText = $benefit['main_benefit-text'];

                        echo '<div class="partners-benefits__item">';
                            echo ($benefitIcon != '' ? '<div class="partners-benefits__item-icon"><img src="'. $benefitIcon['url'] .'" alt="'. $benefitIcon['alt'] .'"></div>' : '');
                            echo ($benefitText != '' ? '<div class="partners-benefits__item-text _content">'. $benefitText .'</div>' : '');
                        echo '</div>';
                    endforeach;
                echo '</div>';
            endif;


            echo '<div id="partnersArchiveTabs" class="partners-archive__tabs tabs">';
                $categories = get_categories([
                    'taxonomy'     => 'category',
                    'orderby'      => 'id',
                    'order'        => 'ASC',
                    'hide_empty'   => 1,
                ]);
                echo '<div class="tabs__triggers">';
                    $i = 0;
                    foreach( $categories as $cat ) :
                        echo '<div class="tabs__trigger-wrapper">';
                            echo '<a href="#partnersArchiveTab-'. $i .'" class="tabs__triggers-item">';
                                echo $cat->name;
                            echo '</a>';
                        echo '</div>';
                        $i++;
                    endforeach;
                echo '</div>';
                echo '<div class="tabs__content">';
                    $i = 0;
                    foreach( $categories as $cat ) :
                        echo '<div id="partnersArchiveTab-'. $i .'" class="tabs__content-item">';
                            echo '<div class="partners-archive__slider">';
                                echo '<div class="swiper-container">';
                                    echo '<div class="swiper-wrapper">';
                                        $query  = new WP_Query([
                                            'post_type' => 'partners',
                                            'taxonomy '	=> 'category',
                                            'posts_per_page' => -1,
                                            'category' => $cat->slug,
                                        ]);
                                        
                                        if ( $query -> have_posts() ) : 
                                            while ( $query -> have_posts()) : 
                                                $query -> the_post();
                                                $logo = get_the_post_thumbnail();
                                                $description = get_field('partner-description');

                                                echo '<div class="partners-archive__item swiper-slide">';
                                                    echo '<div class="partners-archive__item-wrapper">';
                                                        if ( $logo ) :
                                                            echo '<div class="partners-archive__item-column partners-archive__item-logo">';
                                                                the_post_thumbnail();
                                                            echo '</div>';
                                                        endif;

                                                        if ( $description ) :
                                                            echo '<div class="partners-archive__item-column partners-archive__item-description _content">'. $description . '</div>';
                                                        endif;

                                                        echo '<div class="partners-archive__item-column partners-archive__item-btn">';
                                                            echo '<a href="'. get_the_permalink() .'" class="btn btn-wh">';
                                                                echo '<span>'. get_field('partners-archive_link', pll_current_language('slug')) .'</span>';
                                                                echo '<i class="icon-breadcrumbs"></i>';
                                                            echo '</a>';
                                                        echo '</div>';
                                                    echo '</div>';
                                                echo '</div>';
                                            endwhile;
                                        endif;
                                    echo '</div>';
                                    echo '<div class="swiper__controlls">';
                                        echo '<div class="swiper__arrows">';
                                            echo '<div class="swiper__button swiper__button-prev"><i class="icon-slider-arrow-left-2"></i></div>';
                                            echo '<div class="swiper__pagination"></div>';
                                            echo '<div class="swiper__button swiper__button-next"><i class="icon-slider-arrow-right-2"></i></div>';
                                        echo '</div>';
                                    echo '</div>';
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                        $i++;
                    endforeach;
                echo '</div>';
            echo '</div>';
        echo '</div>';
    echo '</section>';
    /*=====   MAIN LIST END   ======*/

    /*=====   FRONT-MARKET START   ======*/
    include 'php-components/front-market.php';
    /*=====   FRONT-MARKET END   ======*/

    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();
