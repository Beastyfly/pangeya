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
            echo '<span class="breadcrumbs__title">'. get_field('breadcrumbs_clients', pll_current_language('slug')) .'</span>';
       echo '</div>';
   echo '</div>';
    /*=====   BREADCRUMBS END   ======*/
    
    /*=====   PREVIEW1 START   ======*/
    $headerBg = get_field('archive-clients_bg', pll_current_language('slug'));
    $headerTitle = get_field('front-clients_title', pll_current_language('slug'));
    $headerText1 = get_field('front-clients_success-title', pll_current_language('slug'));
    $headerText2 = get_field('front-clients_success-text', pll_current_language('slug'));
    
    if ( $headerBg ) :
        echo '<section class="archiver-clients-preview preview1 ibg">';
            echo '<div class="container">';
                echo '<img src="'. $headerBg['url'] .'" alt="'. $headerBg['alt'] .'">';
                
                echo ($headerTitle != '' ? '<h1 class="preview1__title title-h2">'. $headerTitle .'</h1>' : '');
                if ( $headerText1 || $headerText2 ) :
                    echo '<div class="preview1__text _content">';
                        echo ($headerText1 != '' ? '<p>'. $headerText1 .'</p>' : '');
                        echo ($headerText2 != '' ? '<p>'. $headerText2 .'</p>' : '');
                    echo '</div>';
                endif;
            echo '</div>';
        echo '</section>';
    endif;
    /*=====   PREVIEW1 END   ======*/

    /*=====   CLIENTS LIST START   ======*/
    $dummy = get_field('not-found', 'option');

    echo '<section class="archive-clients">';
        echo '<div class="container">';
            echo '<div class="clients__list clients__list--desktop">';
                // параметры по умолчанию
                $posts = get_posts(array(
                    'numberposts' => -1,
                    'post_type'   => 'clients',
                    'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
                ));

                $postsLength = count($posts);

                $postCount = 1;
                foreach ($posts as $post) :
                    setup_postdata($post);
                    $img = get_field('client-img');
                    echo '<div class="clients__item">';
                        echo '<div class="clients__item-wrapper">';
                            echo '<a href="'. get_field('client_link') .'" class="clients__item-photo" target="_blank">';
                                if ($img) :
                                    echo '<img src="' . $img['url'] . '" alt="' . $img['alt'] . '">';
                                else :
                                    echo '<img src="' . $dummy['url'] . '" alt="' . $dummy['alt'] . '">';
                                endif;
                                echo '<div class="text-link clients__item-link">'. get_field('client_link-text', pll_current_language('slug')) .'</div>';
                            echo '</a>';
                            echo '<a href="'. get_field('client_link') .'" class="clients__item-title" target="_blank">'. get_the_title() .'</a>';
                            echo '<div class="clients__item-text">'. get_field('client_text') .'</div>';
                        echo '</div>';
                    echo '</div>';

                    if ( $postCount == $postsLength / 2 ) :
                        $actions = get_field('archive-clients_actions', pll_current_language('slug'));

                        $actionsBg = $actions['archive-clients_actions-bg'];
                        $actionsTitle = $actions['archive-clients_actions-title'];
                        $actionsText = $actions['archive-clients_actions-tekst'];

                        $actionsBtnGroup = $actions['archive-clients_actions-btn'];
                        $groupBtnSelect = $actionsBtnGroup['front-solutions_btn-group-select'];
                        $groupBtnLink = $actionsBtnGroup['front-solutions_btn-link'];

                        if ( $actionsBg ) :
                            echo '<div class="archive-clients-actions clients__item">';
                                echo '<div class="clients__item-wrapper ibg">';
                                    echo '<img src="' . $actionsBg['url'] . '" alt="' . $actionsBg['alt'] . '">';
                                    echo ($actionsTitle != '' ? '<h2 class="archive-clients-actions__title title-h2">'. $actionsTitle .'</h2>' : '');
                                    echo ($actionsText != '' ? '<div class="archive-clients-actions__text">'. $actionsText .'</div>' : '');
                                    if ( $groupBtnSelect == "Ссылка") :
                                        echo '<div class="archive-clients-actions__btn">';
                                            echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link" target="'. $groupBtnLink['target'] .'">'. $groupBtnLink['title'] .'</a>';
                                        echo '</div>';
                                    elseif ( $groupBtnSelect == "Всплывающее окно" ) :
                                        echo '<div class="archive-clients-actions__btn">';
                                            echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link">'. $groupBtnLink['title'] .'</a>';
                                        echo '</div>';
                                    endif;
                                echo '</div>';
                            echo '</div>';
                        endif;
                    endif;
                    $postCount++;
                endforeach;
                wp_reset_postdata(); // сброс
            echo '</div>';
            echo '<div class="clients__list clients__list--tablet">';
                $archiveClientsBtn = get_field('archive-clients_btn', pll_current_language('slug'));
                $args = array(
                    'post_type' => 'clients',
                    'taxonomy '	=> 'category',
                    'template' => 'clients',
                    'init_load' => '6',
                    'posts_per_page' => '6',
                    'button_text' => $archiveClientsBtn,
                );
                echo cpt_alm_render($args); 
                
                $actions = get_field('archive-clients_actions', pll_current_language('slug'));

                $actionsBg = $actions['archive-clients_actions-bg'];
                $actionsTitle = $actions['archive-clients_actions-title'];
                $actionsText = $actions['archive-clients_actions-tekst'];

                $actionsBtnGroup = $actions['archive-clients_actions-btn'];
                $groupBtnSelect = $actionsBtnGroup['front-solutions_btn-group-select'];
                $groupBtnLink = $actionsBtnGroup['front-solutions_btn-link'];

                if ( $actionsBg ) :
                    echo '<div class="archive-clients-actions">';
                        echo '<div class="clients__item-wrapper ibg">';
                            echo '<img src="' . $actionsBg['url'] . '" alt="' . $actionsBg['alt'] . '">';
                            echo ($actionsTitle != '' ? '<h2 class="archive-clients-actions__title title-h2">'. $actionsTitle .'</h2>' : '');
                            echo ($actionsText != '' ? '<div class="archive-clients-actions__text">'. $actionsText .'</div>' : '');
                            if ( $groupBtnSelect == "Ссылка") :
                                echo '<div class="archive-clients-actions__btn">';
                                    echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link" target="'. $groupBtnLink['target'] .'">'. $groupBtnLink['title'] .'</a>';
                                echo '</div>';
                            elseif ( $groupBtnSelect == "Всплывающее окно" ) :
                                echo '<div class="archive-clients-actions__btn">';
                                    echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link">'. $groupBtnLink['title'] .'</a>';
                                echo '</div>';
                            endif;
                        echo '</div>';
                    echo '</div>';
                endif;
            echo '</div>';
        echo '</div>';
    echo '</section>';
    /*=====   CLIENTS LIST END   ======*/

    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();
