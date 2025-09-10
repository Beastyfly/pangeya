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
            echo '<span class="breadcrumbs__title">'. get_field('breadcrumbs_marketplace', pll_current_language('slug')) .'</span>';
        echo '</div>';
    echo '</div>';
    /*=====   BREADCRUMBS END   ======*/
    
    /*=====   PREVIEW1 START   ======*/
    $privew = get_field('marketplace-archive_preview', pll_current_language('slug'));
    $privewBg = $privew['preview_bg'];
    $privewTitle = $privew['preview_title'];
    $privewText = $privew['preview_text'];
    
    if ( $privewBg ) :
        echo '<section class="preview1 ibg">';
            echo '<div class="container">';
                echo '<img src="'. $privewBg['url'] .'" alt="'. $privewBg['alt'] .'">';
                
                echo ($privewTitle != '' ? '<h1 class="preview1__title title-h2">'. $privewTitle .'</h1>' : '');
                echo ($privewText != '' ? '<div class="preview1__text _content">'. $privewText .'</div>' : '');
            echo '</div>';
        echo '</section>';
    endif;
    /*=====   PREVIEW1 END   ======*/

    /*=====   MAIN LIST START   ======*/
    echo '<section class="marketplace">';
        $features = get_field('marketplace-archive_features', pll_current_language('slug'));
        $numbers = get_field('marketplace-archive_numbers', pll_current_language('slug'));

        echo '<div class="container">';
            if( $features || $numbers ) :
                echo '<div class="marketplace__benefits">';
                    if ( $features ) :
                        echo '<div class="marketplace__features">';
                            foreach ( $features as $item) :
                                $icon = $item['marketplace-archive_feature-icon'];
                                $text = $item['marketplace-archive_feature-text'];

                                echo '<div class="marketplace__features-item">';
                                    echo $icon != '' ? '<div class="marketplace__features-item-icon"><img src="'. $icon .'" alt="'. $text .'"></div>' : '';
                                    echo $text != '' ? '<div class="marketplace__features-item-text">'. $text .'</div>' : '';
                                echo '</div>';
                            endforeach;
                        echo '</div>';
                    endif;

                    if ( $numbers ) :
                        echo '<div class="marketplace__numbers">';
                            foreach ( $numbers as $item) :
                                echo '<div class="marketplace__numbers-item">';
                                    echo '<div class="marketplace__numbers-item-wrapper">'. $item['marketplace-archive_number'] .'</div>';
                                echo '</div>';
                            endforeach;
                        echo '</div>';
                    endif;
                echo '</div>';
            endif;

            echo '<div class="marketplace__row">';
                // popup end 
                echo '<div id="marketplace-filter" class="marketplace__filter">';
                    $shortcode = get_field('marketplace_search', pll_current_language('slug'));

                    echo '<div class="marketplace__filter-wrapper">';
                        echo '<div class="marketplace__filter-inner">';
                            echo '<a href="" class="marketplace__filter-close" >'. get_field('marketplace_filter', pll_current_language('slug')) .'</a>';

                            echo '<div class="marketplace__search--mobile">';
                                echo do_shortcode($shortcode);
                            echo '</div>';

                            echo '<a href="" class="marketplace__list-link marketplace__list-link--open">'. get_field('marketplace_all', pll_current_language('slug')) .'</a>';

                            echo '<div class="marketplace__sidebar--mobile marketplace__sidebar--ru">';
                                dynamic_sidebar( 'sidebar-filter-ru' );
                            echo '</div>';
                        echo '</div>';
                        echo '<div class="marketplace__filter-controls">';
                            echo '<div class="marketplace__filter-accept"><a class="btn btn-wh" href="">'. get_field('marketplace_filter-accept', pll_current_language('slug')) .'</a></div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';

                echo '<div id="marketplace-list" class="marketplace__list">';
                    echo '<div class="marketplace__list-wrapper">';
                        echo '<a href="" class="marketplace__list-link marketplace__list-link--close" >'. get_field('marketplace_all', pll_current_language('slug')) .'</a>';
                        
                        $posts = get_posts(array(
                            'numberposts' => -1,
                            'post_type'   => 'marketplace',
                            'orderby'     => 'title',
                            'order'		  => 'ASC',
                        ));

                        foreach ( $posts as $post ) :
                            $id = $post->ID;
                            $phrasesMob[$id]['name'] = $post->post_title;
                            $phrasesMob[$id]['url'] = get_permalink($id);
                        endforeach;

                        foreach($phrasesMob as $phrase){
                            mb_internal_encoding("UTF-8");
                            $firstLetter = mb_substr($phrase['name'], 0, 1);
                            $groupsMob[$firstLetter][] = $phrase;
                        }

                        echo '<div data-spollers="767,max" class="list-of-marketplaces__items accordion">';
                            foreach( $groupsMob as $list ) :
                                echo '<div class="accordion__item">';
                                    echo '<button tabindex="-1" type="button" data-spoller class="accordion__title"><span>'. mb_substr($list[0]['name'], 0, 1) .'</span></button>';
                                    echo '<div class="list-of-marketplaces__column accordion__text">';
                                        foreach ( $list as $item ) :
                                            echo '<div class="list-of-marketplaces__item">';
                                                echo '<a href="'. $item['url'] .'" class="">'. $item['name'] .'</a>';
                                            echo '</div>';
                                        endforeach;
                                    echo '</div>';
                                echo '</div>';
                            endforeach;
                            wp_reset_postdata();
                        echo '</div>';
                    echo '</div>';
                echo '</div>';

                ?>
                <div id="list-of-marketplaces" class="popup list-of-marketplaces">
                    <div class="popup__body">
                        <div class="popup__content">
                            <a href="" class="popup__close"></a>
                            <?php 
                                foreach ( $posts as $post ) :
                                    $id = $post->ID;
                                    $phrases[$id]['name'] = $post->post_title;
                                    $phrases[$id]['url'] = get_permalink($id);
                                endforeach;

                                

                                $i=0;
                                foreach($phrases as $phrase){
                                    mb_internal_encoding("UTF-8");
                                    $firstLetter = mb_substr($phrase['name'], 0, 1);
                                    
                                    $groups[$firstLetter][$i][] = $phrase;

                                    $i++;
                                }
                                

                                echo '<div class="list-of-marketplaces__items">';
                                    foreach( $groups as $list ) :
                                        
                                        echo '<div class="list-of-marketplaces__column">';
                                            foreach ( $list as $item ) :
                                                echo '<div class="list-of-marketplaces__item">';
                                                    echo '<a href="'. $item[0]['url'] .'" class="">'. $item[0]['name'] .'</a>';
                                                echo '</div>';
                                            endforeach;
                                        echo '</div>';
                                    endforeach;
                                    wp_reset_postdata();
                                echo '</div>';
                            ?>
                        </div>
                    </div>
                </div>
                <?php
                // popup end

                echo '<aside class="marketplace__sidebar">';
                    echo '<div class="marketplace__all">';
                        echo '<a href="#list-of-marketplaces" class="marketplace__item-wrapper popup-link">';
                            echo '<i class="icon-list"></i>';
                            echo '<span>'. get_field('marketplace_all', pll_current_language('slug')) .'</span>';
                        echo '</a>';
                    echo '</div>';
                    echo '<div class="marketplace__sidebar--desktop">';
                        dynamic_sidebar( 'sidebar-filter-ru' );
                    echo '</div>';
                echo '</aside>';
                echo '<div class="marketplace__body">';
                    echo '<div class="marketplace__search--desktop">';
                        echo do_shortcode($shortcode);
                    echo '</div>';
                    echo '<a href="" class="marketplace__filter-btn" >'. get_field('marketplace_filter', pll_current_language('slug')) .'</a>';
                    echo do_shortcode('[mdf_results_by_ajax shortcode="mdf_custom template=any/marketplace post_type=marketplace per_page=555 pagination=b" animate=0]');
                    // echo do_shortcode('[mdf_custom template=any/marketplace post_type=marketplace per_page=15 pagination=b]');
                echo '</div>';
            echo '</div>';
        echo '</div>';
    echo '</section>';    
    /*=====   MAIN LIST END   ======*/

    /*=====   SOLUTIONS START   ======*/
    $title = get_field('front-solutions_title', pll_current_language('slug'));
    $text = get_field('front-solutions_text', pll_current_language('slug'));

    echo '<section id="solutions" class="solutions" style="background-image: url('. get_field('front-solutions_bg', pll_current_language('slug')) .');">';
        echo '<div class="container">';
            echo '<div class="solutions__row">';
                if ( $title) :
                    echo '<div class="solutions__left">';
                        echo '<h2 class="solutions__title title-h2 _content">'. $title .'</h2>';
                    echo '</div>';
                endif;
                echo '<div class="solutions__right">';
                    echo ($groupText != '' ? '<div class="solutions__text title-subtitle-h2">'. $groupText .'</div>' : '<div class="solutions__text title-subtitle-h2">'. $text .'</div>');
                    $link = get_field('front-solutions_btn', pll_current_language('slug'));
                    if ($link) :
                        echo '<div class="solutions__btn">';
                            echo '<a href="'. $link['url'] .'" class="btn btn-bg popup-link" target="'. $link['target'] .'">'. $link['title'] .'</a>';
                        echo '</div>';
                    endif;
                echo '</div>';
            echo '</div>';
        echo '</div>';
    echo '</section>';
    /*=====   SOLUTIONS END   ======*/
    
    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();
