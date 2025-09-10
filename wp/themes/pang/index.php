<?php 
get_header(); 

echo '<main class="site__main">';
    /*=====   BREADCRUMBS START   ======*/
    if (!is_front_page()) :
        echo '<div class="breadcrumbs container">';
            echo '<div class="breadcrumbs__wrapper" itemscope="" itemtype="http://schema.org/BreadcrumbList">';
                echo '<span class="breadcrumbs__link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">';
                    echo '<a href="'. home_url('') .'" itemprop="item">';
                        echo '<span itemprop="name">'. get_field('breadcrumbs_home', pll_current_language('slug')) .'</span>';
                    echo '</a>';
                echo '</span>';
                echo '<span class="breadcrumbs__separator"><i class="icon-breadcrumbs"></i></span>';
                echo '<span class="breadcrumbs__title">'. get_the_title() .'</span>';
            echo '</div>';
        echo '</div>';
    endif;
    /*=====   BREADCRUMBS END   ======*/
	
	include 'blocks.php';
echo '</main>';

get_footer();
