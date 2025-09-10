<?php 
get_header(); 

echo '<main class="site__main">';
    /*=====   BREADCRUMBS START   ======*/
    $postType = get_post_type();

    echo '<div class="breadcrumbs container">';
        echo '<div class="breadcrumbs__wrapper" itemscope="" itemtype="http://schema.org/BreadcrumbList">';
            echo '<span class="breadcrumbs__link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">';
                echo '<a href="'. home_url('') .'" itemprop="item">';
                    echo '<span itemprop="name">'. get_field('breadcrumbs_home', pll_current_language('slug')) .'</span>';
                echo '</a>';
            echo '</span>';
            echo '<span class="breadcrumbs__separator"><i class="icon-breadcrumbs"></i></span>';
            echo '<span class="breadcrumbs__link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">';
                echo '<a href="'. get_post_type_archive_link($postType) .'" itemprop="item">';
                    echo '<span itemprop="name">'. get_field('breadcrumbs_news', pll_current_language('slug')) .'</span>';
                echo '</a>';
            echo '</span>';
            echo '<span class="breadcrumbs__separator"><i class="icon-breadcrumbs"></i></span>';
            echo '<span class="breadcrumbs__title">'. get_the_title() .'</span>';
       echo '</div>';
   echo '</div>';
    /*=====   BREADCRUMBS END   ======*/
    
    /*=====   PREVIEW1 START   ======*/
    $headerBg = get_field('archive-clients_bg', pll_current_language('slug'));
    if ( $headerBg ) :
        echo '<section class="archiver-clients-preview preview1" style="background-color: #020240;">';
            echo '<div class="container">';
                echo '<h1 class="preview1__title title-h2 w100">'. get_the_title() .'</h1>';
            echo '</div>';
        echo '</section>';
    endif;
    /*=====   PREVIEW1 END   ======*/
    
    /*=====   MAIN START  ======*/
    echo '<section class="single-content">';
        echo '<div class="container">';
            echo '<div class="single-content__text _content">'.get_the_content().'</div>';
        echo '</div>';
    echo '</section>';
    /*=====   MAIN END   ======*/
    
    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();