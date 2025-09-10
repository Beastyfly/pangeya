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
                    echo '<span itemprop="name">'. get_field('breadcrumbs_marketplace', pll_current_language('slug')) .'</span>';
                echo '</a>';
            echo '</span>';
            echo '<span class="breadcrumbs__separator"><i class="icon-breadcrumbs"></i></span>';
            echo '<span class="breadcrumbs__title">'. get_the_title() .'</span>';
       echo '</div>';
   echo '</div>';
    /*=====   BREADCRUMBS END   ======*/
    
    /*=====   PREVIEW1 START   ======*/
    $privew = get_field('marketplace-archive_preview', pll_current_language('slug'));
    $privewBg = $privew['preview_bg'];
    $privewTitle = $privew['preview_title'];
    $privewText = $privew['preview_text2'];
    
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

    /*=====   PARTNERS SINGLE START   ======*/
    echo '<section class="partners-single">';
        echo '<div class="container">';
            $logo = get_the_post_thumbnail();
            $description = get_field('partner-description');
            $link = get_field('partner-link');
            $benefits = get_field('partner-benefits');
            $special = get_field('partner-special');
            $specialTitle = $special['special_title'];
            $specialText = $special['special_text'];
            $specialBg = $special['special_bg'];
            $content = get_field('partner-content');


            if ( $logo || $description || $link ) :
                echo '<div class="partners-single__heading">';
                    echo ($logo != '' ? '<div class="partners-single__logo">'. $logo .'</div>' : '');
                    echo ($description != '' ? '<div class="partners-single__description _content">'. $description .'</div>' : '');
                    echo ($link != '' ? '<div class="partners-single__link"><a href="'. $link['url'] .'" target="'. $link['target'] .'">'. $link['title'] .'</a></div>' : '');
                echo '</div>';
            endif;

            if ( $benefits ) :
                echo '<div class="partners-single__benefits">';
                    foreach ( $benefits as $benefit ) :
                        $benefitTitle = $benefit['partner-benefit_title'];
                        $benefitText = $benefit['partner-benefit_text'];

                        echo '<div class="partners-single__benefit">';
                            echo '<div class="partners-single__benefit-title">'. $benefitTitle .'</div>';
                            echo '<div class="partners-single__benefit-text">'. $benefitText .'</div>';
                        echo '</div>';
                    endforeach;
                echo '</div>';
            endif;

            if ( $specialTitle || $specialText || $content ) :
                echo '<div class="partners-single__special">';
                    if ( $content ) :
                        echo '<div class="partners-single__special-column partners-single__special-content">';
                            echo '<div class="partners-single__special-content-wrapper _content">'. $content .'</div>';
                        echo '</div>';
                    endif;
                    
                    if ( $specialTitle || $specialText ) :
                        echo '<div class="partners-single__special-column partners-single__special-group">';
                            if ( $specialTitle ) :
                                echo '<div class="partners-single__group-title" style="background: url('. $specialBg .') no-repeat center/cover;">';
                                    echo '<div class="partners-single__group-title-wrapper">'. $specialTitle .'</div>';
                                echo '</div>';
                            endif;

                            $postId = get_the_ID();
                            $terms = get_the_terms($postId, 'country');

                            if ( $terms ) :
                                echo '<div class="partners-single__group-text">';
                                    foreach ($terms as $tearm) :
                                        $i++;
                                        if ( $i < sizeof($terms) ) :
                                            echo $tearm->name . ', ';
                                        else:
                                            echo $tearm->name . '.';
                                        endif;
                                    endforeach;
                                echo '</div>';
                            endif;
                        echo '</div>';
                    endif;
                echo '</div>';
            endif;
        echo '</div>';
    echo '</section>';
    /*=====   PARTNERS SINGLE END   ======*/


    /*=====   FEEDBACK START   ======*/
    include 'php-components/front-feeadback.php';
    /*=====   FEEDBACK END   ======*/
echo '</main>';

get_footer();
