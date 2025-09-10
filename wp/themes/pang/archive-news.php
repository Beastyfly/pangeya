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
            echo '<span class="breadcrumbs__title">'. get_field('breadcrumbs_news', pll_current_language('slug')) .'</span>';
       echo '</div>';
   echo '</div>';
    /*=====   BREADCRUMBS END   ======*/

    /*=====   CLIENTS LIST START   ======*/
    $dummy = get_field('not-found', 'option');

    echo '<section class="front-news news 123">';
        echo '<div class="container">';
            echo '<div class="news__list">';
                $posts = get_posts(array(
                    'numberposts' => -1,
                    'post_type'   => 'news',
                    'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
                ));

                foreach ($posts as $post) {
                    setup_postdata($post);
                    $img = get_field('article_preview');
                    $excerpt = get_field('article_excerpt');
                    echo '<div class="news__item">';
                        echo '<div class="news__item-wrapper">';
                            echo '<div class="news__item-content">';
                                echo '<div class="news__item-rubrics">';
                                    $taxonomies = get_taxonomies('', 'theme');
                                    $id = get_the_ID();
                                    echo get_the_term_list($id, 'theme');
                                echo '</div>';
                                echo '<a href="'. get_the_permalink() .'" class="news__item-title">';
                                    echo '<h3>'. get_the_title() .'</h3>';
                                echo '</a>';
                                echo '<div class="news__item-excerpt">';
                                    if ($excerpt) :
                                        echo $excerpt;
                                    else :
                                        the_content();
                                    endif;
                                echo '</div>';
                                echo '<div class="news__item-btn"><a href="'. get_the_permalink() .'" class="btn btn-wh">'. get_field('news_item-btn', pll_current_language('slug')) .'</a></div>';
                            echo '</div>';
                            echo '<a href="'. get_the_permalink() .'" class="news__item-thumbnail">';
                                if ($img) :
                                    echo '<img src="' . $img['url'] . '" alt="' . $img['alt'] . '">';
                                else :
                                    echo '<img src="' . $dummy['url'] . '" alt="' . $dummy['alt'] . '">';
                                endif;
                            echo '</a>';
                        echo '</div>';
                    echo '</div>';
                }
                wp_reset_postdata(); // сброс
            echo '</div>';
        echo '</div>';
    echo '</section>';
    /*=====   CLIENTS LIST END   ======*/

    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();
