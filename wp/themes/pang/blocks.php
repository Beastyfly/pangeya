<?php 
    if (have_rows('all_blocks')) :
        $id=1;
        while (have_rows('all_blocks')) : the_row();
            if (get_row_layout() == 'preview1') :
                include 'php-components/preview1.php';
            elseif (get_row_layout() == 'block1') :
                echo '<section id="front-main-'. $id .'" class="front-main">';
                    $top = get_sub_field('front-main_top');
                    if($top) :
                        $subtitle = $top['front-main_subtitle'];
                        $title = $top['front-main_title'];
                        $btnText = $top['front-main_btn'];
                        $btnAnim = $top['front-main_btn-anim'];

                        echo '<div class="front-main__top">';
                            echo '<div class="image-full">';
                                echo '<div class="front-main__top-content image-full__content">';
                                    echo '<div class="container">';
                                        echo '<div class="image-full__body">';
                                            echo ($subtitle != '' ? '<div class="front-main__subtitle title-subtitle-h1">'. $subtitle .'</div>' : '');
                                            echo ($title != '' ? '<h1 class="front-main__title title-h2">'. $title .'</h1>' : '');
                                            if($btnText || $btnAnim) :
                                                echo '<div class="front-main__btn">';
                                                    echo ($btnText != '' ? '<a href="#request" class="popup-link btn btn-bg">'. $btnText .'</a>' : '');
                                                    echo ($btnAnim != '' ? '<div class="front-main__btn-anim"><img src="'. $btnAnim .'" alt=""></div>' : '');
                                                echo '</div>';
                                            endif;
                                        echo '</div>';
                                    echo '</div>';
                                echo '</div>';
                                echo '<div class="front-main__top-planet image-full__image">';
                                    include('php-components/planet.php');
                                echo '</div>';
                            echo '</div>';
    
                            $rows = get_sub_field('front-main_features');
                            if ($rows) :
                                echo '<div class="front-main__features container">';
                                    foreach ($rows as $row) :
                                        $icon = $row['front-main_features-item-icon'];
                                        $link = $row['front-main_features-item-link'];
                                        $title = $row['front-main_features-item-label'];
                                        $text = $row['front-main_features-item-text'];
                                        echo '<div class="front-main__features-item">';
                                            echo '<div class="front-main__features-item-wrapper">';
                                                echo $icon != '' ? '<div class="front-main__features-item-icon"><img src="' . $icon . '" alt=""></div>' : '';
    
                                                echo '<div class="front-main__features-item-content">';
                                                    echo ($title != '' ? '<div class="front-main__features-item-label">'. $title .'</div>' : '');
                                                    echo ($text != '' ? '<div class="front-main__features-item-text">'. $text .'</div>' : '');
                                                    echo $link != '' ? '<div class="front-main__features-item-link"><a href="' . $link['url'] . '" class="text-link popup-link" target="' . $link['target'] . '">' . $link['title'] . '</a></div>' : '';
                                                echo '</div>';
                                            echo '</div>';
                                        echo '</div>';
                                    endforeach;
                                echo '</div>';
                            endif;
                        echo '</div>';
                    endif;

                    $bottom = get_sub_field('front-main_bottom');
                    if($bottom) :
                        $title = $bottom['front-main_about-title'];
                        $achievements = $bottom['front-main_about-achievements'];
                        $achievementsText = $bottom['front-main_about-achievement-text'];

                        echo '<div class="front-main__bottom">';
                            echo '<div class="container">';
                                echo ($title != '' ? '<h3 class="front-main__about-title title-h2">'. $title .'</h3>' : '');
                                if($achievements || $achievementsText) :
                                    echo '<div class="front-main__about-achievements-row">';
                                        if($achievements) :
                                            echo '<div class="front-main__about-achievements-left">';
                                                echo '<div class="front-main__about-achievements-label">'. $achievements .'</div>';
                                            echo '</div>';
                                        endif;
                                        echo ($achievementsText != '' ? '<div class="front-main__about-achievements-right">'. $achievementsText .'</div>' : '');
                                    echo '</div>';
                                endif;
                            echo '</div>';
                        echo '</div>';
                    endif;
                echo '</section>';
            elseif (get_row_layout() == 'block2') :
                $subtitle = get_sub_field('front-horizons_subtitle');
                $title = get_sub_field('front-horizons_title');

                echo '<section id="front-horizons-'. $id .'" class="front-horizons" style="background-image: url('. get_sub_field('front-horizons_geography-bg') .');">';
                    echo '<div class="container">';
                        echo '<div class="front-horizons__wrapper">';
                            echo ($subtitle != '' ? '<h2 class="front-horizons__subtitle title-subtitle-h1">'. $subtitle .'</h2>' : '');
                            echo ($title != '' ? '<h2 class="front-horizons__title title-h2">'. $title .'</h2>' : '');
                        echo '</div>';
                        $rows = get_sub_field('front-horizons_geography');
                        if ($rows) {
                            echo '<div class="front-horizons__geography">';
                                foreach ($rows as $row) {
                                    $val = $row['front-horizons_geography-val'];
                                    $label = $row['front-horizons_geography-label'];
                                    $text = $row['front-horizons_geography-text'];

                                    echo '<div class="front-horizons__geography-item">';
                                        if($val || $label) :
                                            echo '<div class="front-horizons__geography-item-title">';
                                                echo ($val != '' ? '<span class="front-horizons__geography-item-val">'. $val .'&nbsp;</span>' : '');
                                                echo ($label != '' ? '<span class="front-horizons__geography-item-label">'. $label .'</span>' : '');
                                            echo '</div>';
                                        endif;
                                        echo ($text != '' ? '<div class="front-horizons__geography-item-text">'. $text .'</div>' : '');
                                    echo '</div>';
                                }
                            echo '</div>';
                        }
                        $link = get_sub_field('front-horizons_geography-link');
                        echo ($link != '' ? '<div class="front-horizons__link"><a href="'. $link['url'] .'" class="text-link" target="'. $link['target'] .'">'. $link['title'] .'</a></div>' : '');
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block3') :
                echo '<section id="front-target-'. $id .'" class="front-target">';
                    echo '<div class="container">';
                        $title = get_sub_field('front-target_title');
                        echo ($title != '' ? '<h2 class="front-target__title title-h2">'. $title .'</h2>' : '');
                        echo '<div id="frontTargetTabs" class="tabs">';
                            $rows = get_sub_field('front-target_tabs');
                            echo '<div class="tabs__triggers">';
                                $i = 1;
                                foreach ($rows as $row) {
                                    echo '<a href="#frontTargetTab-' . $i . '" class="tabs__triggers-item"><div class="tabs__triggers-item-wrapper">' . $row['front-target_tab-trigger'] . '</div></a>';
                                    $i++;
                                }
                            echo '</div>';

                            echo '<div class="tabs__content">';
                                $i = 1;
                                foreach ($rows as $row) {
                                    $btn = $row['front-target_tab-btn'];
                                    echo '<div id="frontTargetTab-' . $i . '" class="tabs__content-item">';
                                        echo '<div class="front-target__content">' . $row['front-target_tab-content'] . '</div>';
                                        echo $btn != '' ? '<div class="front-target__btn"><a href="' . $btn['url'] . '" class="btn btn-bg popup-link" target="' . $btn['target'] . '">' . $btn['title'] . '</a></div>' : '';
                                    echo '</div>';
                                    $i++;
                                }
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block4') :
                echo '<section id="front-entity-'. $id .'" class="front-entity">';
                    echo '<div class="container">';
                        $title = get_sub_field('front-entity_title');
                        echo ($title != '' ? '<h2 class="front-entity__title title-h2">'. $title .'</h2>' : '');

                        echo '<div class="front-entity__launches">';
                            echo '<div class="front-entity__launch front-entity__self-launch">';
                                $rows = get_sub_field('front-entity_self-launch');
                                if ($rows) :
                                    $i = 0;
                                    foreach ($rows as $row) :
                                        echo '<div class="front-entity__launch-item">';
                                            echo '<div class="front-entity__launch-item-num">';
                                                if ($i == 0) :
                                                    echo '<i class="icon-entity-close"></i>';
                                                else :
                                                    echo $i;
                                                endif;
                                            echo '</div>';

                                            echo '<div class="front-entity__launch-item-text">' . $row['front-entity_self-launch-item'] . '</div>';
                                        echo '</div>';
                                        $i++;
                                    endforeach;
                                endif;
                            echo '</div>';

                            echo '<div class="front-entity__launch front-entity__pang-launch" style="background-image: url('. get_sub_field('front-entity_pang-launch-bg') .');">';
                                echo '<div class="front-entity__pang-launch-wrapper">';
                                    $rows = get_sub_field('front-entity_pang-launch');
                                    $btn = get_sub_field('front-entity_pang-launch-btn');
                                    if ($rows) {
                                        $i = 0;
                                        foreach ($rows as $row) {
                                            echo '<div class="front-entity__launch-item">';
                                                echo '<div class="front-entity__launch-item-num">';
                                                    if ($i == 0) :
                                                        echo '<i class="icon-entity-accept"></i>';
                                                    else :
                                                        echo $i;
                                                    endif;
                                                echo '</div>';

                                                echo '<div class="front-entity__launch-item-text">' . $row['front-entity_pang-launch-item'] . '</div>';
                                            echo '</div>';
                                            $i++;
                                        }
                                    }
                                echo '</div>';
                                if ($btn) :
                                    echo '<div class="front-entity__launch-btn"><a href="' . $btn['url'] . '" class="btn btn-bg popup-link" target="' . $btn['target'] . '">' . $btn['title'] . '</a></div>';
                                endif; 
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block5') :
                $bgColor = get_sub_field('block5_bg');
                echo '<section id="block5-'. $id .'" class="block5" style="background-color:'. $bgColor .'">';
                    echo '<div class="container">';
                        echo '<div class="block5__row">';
                            $heading = get_sub_field( 'block5_heading' );
                            $title = $heading[ 'block5_title' ];
                            $text = $heading[ 'block5_text' ];
                            if ( $heading ) :
                                echo '<div class="block5__item">';
                                    echo $title != '' ? '<h2 class="block5__title title-subtitle-h1">'. $title .'</h2>' : '';
                                    echo $text != '' ? '<div class="block5__text _content">'. $text .'</div>' : '';
                                echo '</div>';
                            endif;
                            $rows = get_sub_field( 'block5_list' );
                            if ( $rows ) :
                                foreach ( $rows as $row ) :
                                    $itemIcon = $row['block5_item-icon'];
                                    $itemTitle = $row['block5_item-title'];
                                    $itemText = $row['block5_item-text'];

                                    echo '<div class="block5__item">';
                                        echo '<div class="block5__item-row">';
                                            echo $itemIcon != '' ? '<div class="block5__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                            echo '<div class="block5__item-wrapper">';
                                                echo $itemTitle != '' ? '<h3 class="block5__item-title title-subtitle-h2">'. $itemTitle .'</h3>' : '';
                                                echo $itemText != '' ? '<div class="block5__item-text _content">'. $itemText .'</div>' : '';
                                            echo '</div>';
                                        echo '</div>';
                                    echo '</div>';
                                endforeach;
                            endif;
                        echo '</div>';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block6') :
                $bgColor = get_sub_field('block5_bg');
                echo '<section id="block5-'. $id .'" class="block6 block5">';
                    $title = get_sub_field('block6_title');
                    $rows = get_sub_field( 'block5_list' );

                    echo '<div class="block6__title-wrapper container">';
                        echo $title != '' ? '<h2 class="block6__title title-h2">'. $title .'</h2>' : '';
                    echo '</div>';
                    if ( $rows ) :
                    echo '<div class="block5__row container" style="background-color:'. $bgColor .'">';
                            foreach ( $rows as $row ) :
                                $itemIcon = $row['block5_item-icon'];
                                $itemTitle = $row['block5_item-title'];
                                $itemText = $row['block5_item-text'];

                                echo '<div class="block5__item">';
                                    echo '<div class="block5__item-row">';
                                        echo $itemIcon != '' ? '<div class="block5__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                        echo '<div class="block5__item-wrapper">';
                                            echo $itemTitle != '' ? '<h3 class="block5__item-title title-subtitle-h2">'. $itemTitle .'</h3>' : '';
                                            echo $itemText != '' ? '<div class="block5__item-text _content">'. $itemText .'</div>' : '';
                                        echo '</div>';
                                    echo '</div>';
                                echo '</div>';
                            endforeach;
                        echo '</div>';
                    endif;
                echo '</section>';
            elseif (get_row_layout() == 'block7') :
                echo '<section id="block7-'. $id .'" class="block7">';
                    echo '<div class="container">';
                        $heading = get_sub_field('block7_heading');
                        if( $heading ) :
                            $icon = $heading['block7_icon'];
                            $title = $heading['block7_title'];

                            echo '<div class="block7__heading">';
                                echo $icon != '' ? '<div class="block7__icon"><img src="'. $icon['url'] .'" alt="'. $icon['alt'] .'"></div>' : '';
                                echo $title != '' ? '<h2 class="block7__title title-subtitle-h2">'. $title .'</h2>' : '';
                            echo '</div>';
                        endif;

                        $rows = get_sub_field('block7_list');
                        if ( $rows ) :
                            echo '<div class="block7__row">';
                                foreach ( $rows as $row ) :
                                    echo '<div class="block7__item">';
                                        $bgSelect = $row['block7_bgSelect'];
                                        if ($bgSelect == 'Фоновый цвет') :
                                            $bgColor = $row['block7_bg-color'];
                                            echo '<div class="block7__item-wrapper" style="background-color: '. $bgColor .';">';
                                        else :
                                            $bgImage = $row['block7_bg-image'];
                                            echo '<div class="block7__item-wrapper" style="background: url('. $bgImage['url'] .') no-repeat center/cover;">';
                                        endif;
                                                $itemIcon = $row['block7_item-icon'];
                                                $itemTitle = $row['block7_item-title'];
                                                $itemGroup = $row['block7_link-group'];

                                                echo $itemIcon != '' ? '<div class="block7__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                                echo '<div class="block7__content">';
                                                    echo $itemTitle != '' ? '<h3 class="block7__item-title _content">'. $itemTitle .'</h3>' : '';
                                                    $itemGroupLinkSelect = $itemGroup['block7_link-group-select'];
                                                    $itemGroupLink = $itemGroup['block7_item-link'];
                                                    
                                                    if ( $itemGroupLinkSelect == "Ссылка" && $itemGroupLink ) :
                                                        echo '<div class="block7__item-link"><a href="'. $itemGroupLink['url'] .'" class="text-link" target="'. $itemGroupLink['target'] .'">'. $itemGroupLink['title'] .'</a></div>';
                                                    elseif( $itemGroupLinkSelect == "Всплывающее окно" && $itemGroupLink ) :
                                                        echo '<div class="block7__item-link"><a href="'. $itemGroupLink['url'] .'" class="text-link popup-link">'. $itemGroupLink['title'] .'</a></div>';
                                                    endif;
                                                echo '</div>';
                                            echo '</div>';
                                    echo '</div>';
                                endforeach;
                            echo '</div>';
                        endif;
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block8') :
                echo '<section id="block8-'. $id .'" class="block8">';
                    echo '<div class="container">';
                        $rows = get_sub_field('block8_list');
                        if ( $rows ) :
                            echo '<div class="block8__row">';
                                foreach ( $rows as $row ) :
                                    $itemIcon = $row['block8_item-icon'];
                                    $itemText = $row['block8_item-text'];

                                    echo '<div class="block8__item">';
                                        echo '<div class="block8__item-wrapper">';
                                            echo $itemIcon != '' ? '<div class="block8__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                            echo $itemText != '' ? '<h3 class="block8__item-text">'. $itemText .'</h3>' : '';
                                        echo '</div>';
                                    echo '</div>';
                                endforeach;
                            echo '</div>';
                        endif;
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block9') :
                echo '<section id="front-entity-'. $id .'" class="block9 front-entity">';
                    echo '<div class="container">';
                        echo '<div class="front-entity__launches">';
                            echo '<div class="front-entity__launch">';
                                $rows = get_sub_field('front-entity_self-launch');
                                if ($rows) :
                                    $i=0;
                                    foreach ($rows as $row) :
                                        echo '<div class="front-entity__launch-item">';
                                            echo '<div class="front-entity__launch-item-num">'. $i .'</div>';
                                            echo '<div class="front-entity__launch-item-text">' . $row['front-entity_self-launch-item'] . '</div>';
                                        echo '</div>';
                                        $i++;
                                    endforeach;
                                endif;
                            echo '</div>';

                            echo '<div class="front-entity__launch">';
                                echo '<div class="front-entity__pang-launch-wrapper">';
                                    $rows = get_sub_field('front-entity_pang-launch');
                                    if ($rows) {
                                        $i = 0;
                                        foreach ($rows as $row) {
                                            echo '<div class="front-entity__launch-item">';
                                                echo '<div class="front-entity__launch-item-num">'. $i .'</div>';
                                                echo '<div class="front-entity__launch-item-text">' . $row['front-entity_pang-launch-item'] . '</div>';
                                            echo '</div>';
                                            $i++;
                                        }
                                    }
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block10') :
                echo '<section id="block10-'. $id .'" class="block10">';
                    echo '<div class="container">';
                        $tabs = get_sub_field('block10_tabs');
                        echo '<div id="block10Tabs-'. $id .'" class="tabs">';
                            echo '<div class="tabs__triggers">';
                                $tabsId = 1;
                                foreach ( $tabs as $tab ) :
                                    echo '<a href="#block10-'. $id .'Tab-'. $tabsId .'" class="tabs__triggers-item"><div class="tabs__triggers-item-wrapper">'. $tab['block10_tabs-trigger'] .'</div></a>';
                                    $tabsId++;
                                endforeach;
                            echo '</div>';
                            echo '<div class="tabs__content">';
                                $tabsId = 1;
                                foreach ( $tabs as $tab ) :
                                    echo '<div id="block10-'. $id .'Tab-'. $tabsId .'" class="tabs__content-item">';
                                        $tabContent = $tab['block10_tabs-content'];
                                        if ($tabContent) :
                                            for ( $i=0; $i < count($tabContent); $i++ ) : 
                                                if ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block1') :
                                                    $rows = $tabContent[$i]['tabs-block1_list'];
                                                    echo '<div id="tabs-block1-'. $i .'" class="tabs-block1">';
                                                        echo '<div class="tabs-block1__row">';
                                                            $num = 1;
                                                            foreach ($rows as $row) :
                                                                $itemIcon = $row['tabs-block1_item-icon'];
                                                                $itemTitle = $row['tabs-block1_item-title'];

                                                                echo '<div class="tabs-block1__item">';
                                                                    echo '<div class="tabs-block1__item-wrapper">';
                                                                        if ( $itemIcon ) :
                                                                            echo '<div class="tabs-block1__item-icon">';
                                                                                echo '<span class="tabs-block1__item-icon-num">'. ($num < 10 ? '0' . $num :  $num) .'</span>';
                                                                                echo '<span class="tabs-block1__item-icon-image"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></span>';
                                                                            echo '</div>';
                                                                        endif;
                                                                        echo $itemTitle != '' ? '<h3 class="tabs-block1__item-title title-subtitle-h2">'. $itemTitle .'</h3>' : '';
                                                                    echo '</div>';
                                                                echo '</div>';
                                                                $num ++;
                                                            endforeach;
                                                        echo '</div>';
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block2' ) :
                                                    echo '<div id="tabs-block2-'. $i .'" class="tabs-block2">';
                                                        $rows = $tabContent[$i]['tabs-block2_list'];
                                                        if ( $rows ) :
                                                            foreach ( $rows as $row ) :
                                                                $itemIcon = $row['tabs-block2_item-icon'];
                                                                $itemText = $row['tabs-block2_item-text'];
                                                                $itemBtn = $row['tabs-block2_item-btn'];

                                                                echo '<div class="tabs-block2__item">';
                                                                    echo '<div class="tabs-block2__item-wrapper">';
                                                                        if ( $itemIcon || $itemText) :
                                                                        endif;
                                                                        echo $itemIcon != '' ? '<div class="tabs-block2__item-column tabs-block2__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                                                        echo $itemText != '' ? '<div class="tabs-block2__item-column tabs-block2__item-title title-subtitle-h2">'. $itemText .'</div>' : '';
                                                                        echo $itemBtn != '' ? '<div class="tabs-block2__item-column tabs-block2__item-btn"><a href="#request" class="btn btn-bg popup-link">'. $itemBtn .'</a></div>' : '';
                                                                    echo '</div>';
                                                                echo '</div>';
                                                            endforeach;
                                                        endif;
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block3' ) :
                                                    echo '<div id="tabs-block3-'. $i .'" class="tabs-block3">';
                                                        $rows = $tabContent[$i]['tabs-block3_list'];
                                                        if ( $rows ) :
                                                            echo '<div class="block8__row">';
                                                                foreach ( $rows as $row ) :
                                                                    $itemIcon = $row['block8_item-icon'];
                                                                    $itemText = $row['block8_item-text'];
                                
                                                                    echo '<div class="block8__item">';
                                                                        echo '<div class="block8__item-wrapper">';
                                                                            echo $itemIcon != '' ? '<div class="block8__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                                                            echo $itemText != '' ? '<h3 class="block8__item-text title-subtitle-h2">'. $itemText .'</h3>' : '';
                                                                        echo '</div>';
                                                                    echo '</div>';
                                                                endforeach;
                                                            echo '</div>';
                                                        endif;
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block4' ) :
                                                    echo '<div id="tabs-block4-'. $i .'" class="tabs-block4">';
                                                        $secTitle = $tabContent[$i]['tabs-block4_title'];
                                                        $rows = $tabContent[$i]['tabs-block4_list'];
                                                        $note = $tabContent[$i]['tabs-block4_note'];
                                                        $noteIcon = $note['tabs-block4_note-icon'];
                                                        $noteText = $note['tabs-block4_note-text'];

                                                        echo $secTitle != '' ? '<h3 class="tabs-block4__title title-subtitle-h2">'. $secTitle .'</h3>' : '';
                                                        if ( $rows || $noteIcon || $noteText ) :
                                                            echo '<div class="tabs-block4__row">';
                                                                if ( $rows ) :
                                                                    echo '<div class="tabs-block4__column tabs-block4__list">';
                                                                        foreach ( $rows as $row ) :
                                                                            $itemIcon = $row['tabs-block4_item-logo'];
                                        
                                                                            echo '<div class="tabs-block4__item">';
                                                                                echo $itemIcon != '' ? '<div class="tabs-block4__item-icon"><img src="'. $itemIcon['url'] .'" alt="'. $itemIcon['alt'] .'"></div>' : '';
                                                                            echo '</div>';
                                                                        endforeach;
                                                                    echo '</div>';
                                                                endif;

                                                                if (  $noteIcon || $noteText ) :
                                                                    echo '<div class="tabs-block4__column tabs-block4__note">';
                                                                        echo '<div class="tabs-block4__note-wrapper">';
                                                                            echo $noteIcon != '' ? '<div class="tabs-block4__note-icon"><img src="'. $noteIcon['url'] .'" alt="'. $noteIcon['alt'] .'"></div>' : '';
                                                                            echo $noteText != '' ? '<h3 class="tabs-block4__note-title title-subtitle-h2">'. $noteText .'</h3>' : '';
                                                                        echo '</div>';
                                                                    echo '</div>';
                                                                endif;
                                                            echo '</div>';
                                                        endif;
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block5' ) :
                                                    echo '<div id="tabs-block5-'. $i .'" class="tabs-block5">';
                                                        $secTitle = $tabContent[$i]['tabs-block5_title'];
                                                        $subtitleIcon = $tabContent[$i]['tabs-block5_icon'];
                                                        $subtitle = $tabContent[$i]['tabs-block5_subtitle'];
                                                        $table = $tabContent[$i]['tabs-block5_table'];
                                                        $tableNote = $tabContent[$i]['tabs-block5_table-note'];

                                                        echo $secTitle != '' ? '<h3 class="tabs-block5__title title-h2">'. $secTitle .'</h3>' : '';
                                                        if (  $subtitle ) :
                                                            echo '<div class="tabs-block5__subtitle-wrapper">';
                                                                echo $subtitleIcon != '' ? '<div class="tabs-block5__subtitle-icon"><img src="'. $subtitleIcon['url'] .'" alt="'. $subtitleIcon['alt'] .'"></div>' : '';
                                                                echo $subtitle != '' ? '<div class="tabs-block5__subtitle">'. $subtitle .'</div>' : '';
                                                            echo '</div>';
                                                        endif;

                                                        if (!empty($table)) :
                                                            echo '<table class="tabs-block5__table tabs-block5__table--desk">';
                                                                if ( !empty($table['header']) ) :
                                                                    echo '<thead>';
                                                                        echo '<tr>';
                                                                            foreach ( $table['header'] as $th ) :
                                                                                echo '<th>'. $th['c'] .'</th>';
                                                                            endforeach;
                                                                        echo '</tr>';
                                                                    echo '</thead>';
                                                                endif;
                                                                echo '<tbody>';
                                                                    foreach ( $table['body'] as $tr ) :
                                                                        echo '<tr>';
                                                                            foreach ( $tr as $td ) :
                                                                                echo '<td>'. $td['c'] .'</td>';
                                                                            endforeach;
                                                                        echo '</tr>';
                                                                    endforeach;
                                                                echo '</tbody>';
                                                            echo '</table>';

                                                            echo '<div class="tabs-block5__table tabs-block5__table--mob">';
                                                                foreach ( $table['body'] as $tr ) :
                                                                    echo '<div class="tabs-block5__table-small">';
                                                                        echo '<div class="tabs-block5__table-small-heading">'. $tr[0]['c'] .'</div>';
                                                                        echo '<div class="tabs-block5__table-body">';
                                                                            $k=1;
                                                                            foreach ( $table['header'] as $th ) :
                                                                                if ( $th['c'] != '' ) :
                                                                                    echo '<div class="tabs-block5__table-row">';
                                                                                        echo '<div class="tabs-block5__table-td">'. $th['c'] .'</div>';
                                                                                        echo '<div class="tabs-block5__table-td">'. $tr[$k]['c'] .'</div>';
                                                                                    echo '</div>';
                                                                                    $k++;
                                                                                endif;
                                                                            endforeach;
                                                                        echo '</div>';
                                                                    echo '</div>';
                                                                endforeach;
                                                            echo '</div>';
                                                        endif;

                                                        echo $tableNote != '' ? '<div class="tabs-block5__table-note">'. $tableNote .'</div>' : '';
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block6' ) :
                                                    echo '<div id="tabs-block6-'. $i .'" class="tabs-block6">';
                                                        echo '<div class="tabs-block6__wrapper ibg">';
                                                            $bg =  $tabContent[$i]['tabs-block6_bg'];
                                                            $secTitle =  $tabContent[$i]['tabs-block6_title'];
                                                            $secText =  $tabContent[$i]['tabs-block6_text'];

                                                            echo '<img src="'. $bg['url'] .'" alt="'. $bg['alt'] .'">';
                                                            if ( $secTitle || $secText ) :
                                                                echo '<div class="tabs-block6__content">';
                                                                    echo $secTitle != '' ? '<h2 class="tabs-block6__title title-h2 _content">'. $secTitle .'</h2>' : '';
                                                                    echo $secText != '' ? '<div class="tabs-block6__text _content">'. $secText .'</div>' : '';
                                                                echo '</div>';
                                                            endif;
                                                        echo '</div>';
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block7' ) :
                                                    echo '<div id="tabs-block7-'. $i .'" class="tabs-block7">';
                                                        $rows = $tabContent[$i]['tabs-block7_list'];
                                                        $note = $tabContent[$i]['tabs-block7_note'];

                                                        if ( $rows ) :
                                                            echo '<div class="tabs-block7__list">';
                                                                foreach ( $rows as $row ) :
                                                                    $itemTitle = $row['tabs-block7_item-title'];
                                                                    $itemText = $row['tabs-block7-item-text'];

                                                                    echo '<div class="tabs-block7__item">';
                                                                        echo '<div class="tabs-block7__item-wrapper">';
                                                                            echo $itemTitle != '' ? '<h2 class="tabs-block7__item-title title-subtitle-h2">'. $itemTitle .'</h2>' : '';
                                                                            echo $itemText != '' ? '<div class="tabs-block7__item-text _content">'. $itemText .'</div>' : '';
                                                                        echo '</div>';
                                                                    echo '</div>';
                                                                endforeach;
                                                            echo '</div>';
                                                        endif;

                                                        echo $note != '' ? '<div class="tabs-block7__note _note _content">'. $note .'</div>' : '';
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block8' ) :
                                                    echo '<div id="tabs-block8-'. $i .'" class="tabs-block8">';
                                                        $secTitle = $tabContent[$i]['tabs-block8_title'];
                                                        $rows = $tabContent[$i]['tabs-block8_list'];
                                                        $note = $tabContent[$i]['tabs-block8_note'];
                                                        $noteIcon = $note['tabs-block8_note-icon'];
                                                        $noteContent = $note['tabs-block8_note-content'];

                                                        if ( $rows || $noteContent ) :
                                                            echo '<div class="tabs-block8__row">';
                                                                if ( $rows ) :
                                                                    echo '<div class="tabs-block8__left tabs-block8__column">';
                                                                        echo $secTitle != '' ? '<h2 class="tabs-block8__title title-subtitle-h1">'. $secTitle .'</h2>' : '';
                                                                        $i=1;
                                                                        foreach ( $rows as $row ) :
                                                                            echo '<div class="tabs-block8__item front-entity__launch-item">';
                                                                                echo '<div class="tabs-block8__item-num front-entity__launch-item-num">'. $i .'</div>';
                                                                                echo '<div class="tabs-block8__item-text front-entity__launch-item-text">' . $row['tabs-block8_item-title'] . '</div>';
                                                                            echo '</div>';
                                                                            $i++;
                                                                        endforeach;
                                                                    echo '</div>';
                                                                endif;

                                                                if ( $noteContent ) :
                                                                    echo '<div class="tabs-block8__note tabs-block8__column">';
                                                                        echo '<div class="tabs-block8__note-wrapper">';
                                                                            echo $noteIcon != '' ? '<div class="tabs-block8__note-icon"><img src="'. $noteIcon['url'] .'" alt="'. $noteIcon['alt'] .'"></div>' : '';
                                                                            echo '<div class="tabs-block8__note-text _content">' . $noteContent . '</div>';
                                                                        echo '</div>';
                                                                    echo '</div>';
                                                                endif;
                                                            echo '</div>';
                                                        endif;
                                                    echo '</div>';
                                                elseif ( $tabContent[$i]["acf_fc_layout"] == 'tabs-block' ) :
                                                    echo '<div id="tabs-block-'. $i .'" class="tabs-block">';
                                                        
                                                    echo '</div>';
                                                endif;
                                            endfor;
                                        endif;
                                    echo '</div>';
                                    $tabsId++;
                                endforeach;
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block11') :
                echo '<section id="block11-'. $id .'" class="block11">';
                    echo '<div class="container">';
                        $heading = get_sub_field('block11_header');
                        $phoneIcon = get_sub_field('block11_contact-phone');
                        $mailIcon = get_sub_field('block11_contact-mail');
                        $adrIcon = get_sub_field('block11_contact-address');
                        $rows = get_sub_field('block11_list');
                        $socialGr = get_sub_field('block11_social');
                        $socialList = get_field('social_items', pll_current_language('slug'));

                        echo $heading != '' ? '<div class="block11__heading _content">'. $heading .'</div>' : '';

                        if ( $rows || $socialList ) :
                            echo '<div data-spollers="767,max" class="block11__list accordion">';
                                foreach ( $rows as $row ) :
                                    $itemTitle = $row['block11_item-title'];
                                    $itemContacts = $row['block11_contacts'];

                                    echo '<div class="block11__item accordion__item">';
                                        echo '<div class="block11__item-wrapper">';
                                            echo '<button tabindex="-1" type="button" data-spoller class="block11__item-title accordion__title">'. $itemTitle .'</button>';
                                            echo '<div class="block11__item-body accordion__text">';
                                                foreach ( $itemContacts as $contact ) :
                                                    $contactType = $contact['block11_contact-select'];
                                                    $contactText = $contact['block11_contact-text'];
                                                    $contactLink = $contact['block11_contact-link'];

                                                    echo '<div class="block11__item-contact">';
                                                        if ( $contactType == 'Номер телефона' ) :
                                                            echo '<a href="tel:'. $contactLink .'" class="block11__item-contact-phone">';
                                                                echo '<img src="'. $phoneIcon['url'] .'" alt="'. $phoneIcon['alt'] .'">';
                                                                echo '<span>'. $contactText .'</span>';
                                                            echo '</a>';
                                                        elseif ( $contactType == 'Почтовый адрес' ) :
                                                            echo '<a href="mailto:'. $contactText .'" class="">';
                                                                echo '<img src="'. $mailIcon['url'] .'" alt="'. $mailIcon['alt'] .'">';
                                                                echo '<span>'. $contactText .'</span>';
                                                            echo '</a>';
                                                        else :
                                                            if ( $contactLink ) :
                                                                echo '<a href="'. $contactLink .'" class="block11__item-contact-location">';
                                                                    echo '<img src="'. $adrIcon['url'] .'" alt="'. $adrIcon['alt'] .'">';
                                                                    echo '<span>'. $contactText .'</span>';
                                                                echo '</a>';
                                                            else:
                                                                echo '<div class="block11__item-contact-location">';
                                                                    echo '<img src="'. $adrIcon['url'] .'" alt="'. $adrIcon['alt'] .'">';
                                                                    echo '<span>'. $contactText .'</span>';
                                                                echo '</div>';
                                                            endif;
                                                        endif;
                                                    echo '</div>';
                                                endforeach;
                                            echo '</div>';
                                        echo '</div>';
                                    echo '</div>';
                                endforeach;

                                if ( $socialList ) :
                                    $socialBg = $socialGr['block11_social-bg'];
                                    $socialTitle = $socialGr['block11_social-title'];
                                    echo '<div class="block11__item block11__social">';
                                        echo '<div class="block11__item-wrapper" style="background: url('. $socialBg['url'] .') no-repeat center/cover;">';
                                            echo '<h2 class="block11__social-title">'. $socialTitle .'</h2>';
                                            echo '<div class="block11__social-items">';
                                                foreach ( $socialList as $socialItem) :
                                                    echo '<div class="block11__social-item">';
                                                        echo '<a href="' . $socialItem['social_item-link'] . '" class="block11__social-link" target="_blank">';
                                                            echo '<img src="' . $socialItem['social_item-icon2'] . '" alt="">';
                                                            echo '<span>'. $socialItem['social_item-text'] .'</span>';
                                                        echo '</a>';
                                                    echo '</div>';
                                                endforeach;
                                            echo '</div>';
                                        echo '</div>';
                                    echo '</div>';
                                endif;
                            echo '</div>';
                        endif;
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'block7') :
                echo '<section id="block7-'. $id .'" class="block7">';
                    echo '<div class="container">';
                    echo '</div>';
                echo '</section>';
            elseif (get_row_layout() == 'repeating_block') :
                $select = get_sub_field('select_block');
                if ($select == 'Партнёры') :
                    echo '<section id="front-partners-'. $id .'" class="front-partners">';
                        echo '<div class="container">';
                            $subtitle = get_field('front-partners_subtitle', pll_current_language('slug'));
                            $title = get_field('front-partners_title', pll_current_language('slug'));

                            echo ($subtitle != '' ? '<h2 class="front-partners__subtitle title-subtitle-h2">'. $subtitle .'</h2>' : '');
                            echo ($title != '' ? '<h2 class="front-partners__title title-h2">'. $title .'</h2>' : '');

                            $featureTitle = get_field('front-partners_feature-title', pll_current_language('slug'));
                            $featureText = get_field('front-partners_feature-text', pll_current_language('slug'));
                            $featureBtn = get_field('front-partners_btn', pll_current_language('slug'));

                            if ($featureTitle || $featureText || $featureBtn) :
                                echo '<div class="front-partners__feature">';
                                    if ($featureTitle || $featureText) :
                                        echo '<div class="front-partners__feature-content">';
                                            echo ($featureTitle != '' ? '<div class="front-partners__feature-title title-subtitle-h2">'. $featureTitle .'</div>' : '');
                                            echo ($featureText != '' ? '<div class="front-partners__feature-text">'. $featureText .'</div>' : '');
                                        echo '</div>';
                                    endif;
                                    echo ($featureBtn != '' ? '<div class="front-partners__feature-btn"> <a href="'. $featureBtn['url'] .'" class="btn btn-bg popup-link" target="'. $featureBtn['target'] .'">'. $featureBtn['title'] .'</a> </div>' : '');
                                echo '</div>';
                            endif;

                            $rows = get_field('front-partners_list', pll_current_language('slug'));

                            if ($rows) :
                                echo '<div class="front-partners__list">';
                                    echo '<div class="swiper-container">';
                                        echo '<div class="swiper-wrapper">';
                                            foreach ($rows as $row) :
                                                $image = $row['front-partners_item-icon'];
                                                $text = $row['front-partners_item-text'];

                                                echo '<div class="front-partners__item swiper-slide">';
                                                    echo '<div class="front-partners__item-wrapper">';
                                                        if ($image) :
                                                            echo '<div class="front-partners__item-icon">';
                                                                echo '<img src="'. $image['url'] .'" alt="'. $image['alt'] .'">';
                                                            echo '</div>';
                                                        endif;
                                                        echo ($text != '' ? '<div class="front-partners__item-text">'. $text .'</div>' : '');
                                                    echo '</div>';
                                                echo '</div>';
                                            endforeach;
                                        echo '</div>';
                                        echo '<div class="swiper__controlls">';
                                            echo '<div class="swiper__arrows">';
                                                echo '<div class="swiper__button swiper__button-prev"><i class="icon-slider-arrow-left"></i></div>';
                                                echo '<div class="swiper__pagination"></div>';
                                                echo '<div class="swiper__button swiper__button-next"><i class="icon-slider-arrow-right"></i></div>';
                                            echo '</div>';
                                        echo '</div>';
                                    echo '</div>';
                                echo '</div>';
                            endif;

                            $another = get_field('front-partners_another', pll_current_language('slug'));
                            if($another):
                                echo '<div class="front-partners__another">';
                                    echo '<div class="front-partners__another-wrapper ibg">';
                                        $anotherTitle = $another['front-partners_another-title'];
                                        $anotherLink = $another['front-partners_another-link'];
                                        $anotherBg = $another['front-partners_another-bg'];

                                        echo ($anotherTitle != '' ? '<h2 class="front-partners__another-title title-subtitle-h1">'. $anotherTitle .'</h2>' : '');
                                        if($anotherLink):
                                            echo '<div class="front-partners__another-link"><a href="'.$anotherLink['url'].'" class="btn btn-bg" target="'.$anotherLink['target'].'">'.$anotherLink['title'].'</a></div>';
                                        endif;
                                        echo '<img src="'.$anotherBg['url'].'" alt="'.$anotherBg['alt'].'">';
                                    echo '</div>';
                                echo '</div>';
                            endif;
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Наши решения') :
                    echo '<section id="front-servies-'. $id .'" class="front-services">';
                        echo '<div class="container">';
                            $title = get_field('front-services_title', pll_current_language('slug'));
                            echo ($title != '' ? '<h2 class="front-services__title title-h2">'. $title .'</h2>' : '');

                            $rows = get_field('front-services_list', pll_current_language('slug'));
                            if ($rows) {
                                echo '<div class="front-services__list">';
                                foreach ($rows as $row) {
                                    $icon = $row['front-services_item-icon'];
                                    $link = $row['front-services_item-link'];

                                    echo '<div class="front-services__item">';
                                        echo '<div class="front-services__item-wrapper">';
                                            echo '<div class="front-services__item-icon"><img src="'. $icon['url'] .'" alt="'. $icon['alt'] .'"></div>';
                                            echo '<a href="'. $link['url'] .'" class="front-services__item-title" target="'. $link['target'] .'">'. $link['title'] .'</a>';
                                            echo '<div class="front-services__item-btn"><a href="'. $link['url'] .'" class="btn btn-bg" target="'. $link['target'] .'">'. $row['front-services_item-btn'] .'</a></div>';
                                        echo '</div>';
                                    echo '</div>';
                                }
                                echo '</div>';
                            }
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Готовые решения') :
                    $group = get_sub_field('front-solutions_group');
                    $groupBg = $group['front-solutions_bg'];
                    $groupText = $group['front-solutions_text'];
                    $groupBtn = $group['front-solutions_btn-group'];
                    $groupBtnSelect = $groupBtn['front-solutions_btn-group-select'];
                    $groupBtnLink = $groupBtn['front-solutions_btn-link'];
                    $title = get_field('front-solutions_title', pll_current_language('slug'));
                    $text = get_field('front-solutions_text', pll_current_language('slug'));

                    if ($groupBg) :
                    echo '<section id="solutions-'. $id .'" class="solutions" style="background-image: url('. $groupBg .');">';
                    else :
                    echo '<section id="solutions-'. $id .'" class="solutions" style="background-image: url('. get_field('front-solutions_bg', pll_current_language('slug')) .');">';
                    endif;
                        echo '<div class="container">';
                            echo '<div class="solutions__row">';
                                if ( $title) :
                                    echo '<div class="solutions__left">';
                                        echo '<h2 class="solutions__title title-h2 _content">'. $title .'</h2>';
                                    echo '</div>';
                                endif;
                                echo '<div class="solutions__right">';
                                    echo ($groupText != '' ? '<div class="solutions__text title-subtitle-h2">'. $groupText .'</div>' : '<div class="solutions__text title-subtitle-h2">'. $text .'</div>');

                                    if ( $groupBtnLink ) :
                                        if ( $groupBtnSelect == "Ссылка") :
                                            echo '<div class="solutions__btn">';
                                                echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link" target="'. $groupBtnLink['target'] .'">'. $groupBtnLink['title'] .'</a>';
                                            echo '</div>';
                                        elseif ( $groupBtnSelect == "Всплывающее окно" ) :
                                            echo '<div class="solutions__btn">';
                                                echo '<a href="'. $groupBtnLink['url'] .'" class="btn btn-bg popup-link">'. $groupBtnLink['title'] .'</a>';
                                            echo '</div>';
                                        endif;
                                    else:
                                        $link = get_field('front-solutions_btn', pll_current_language('slug'));
                                        if ($link) :
                                            echo '<div class="solutions__btn">';
                                                echo '<a href="'. $link['url'] .'" class="btn btn-bg popup-link" target="'. $link['target'] .'">'. $link['title'] .'</a>';
                                            echo '</div>';
                                        endif;
                                    endif;
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Как мы работаем') :
                    echo '<section id="front-steps-'. $id .'" class="front-steps">';
                        echo '<div class="container">';
                            $heading = get_sub_field('front-steps_heading');
                            $headingIcon = $heading['front-steps_heading-icon'];
                            $headingText = $heading['front-steps_heading-text'];

                            if ( $headingIcon || $headingText ) :
                                echo '<div class="front-steps__heading">';
                                    echo ($headingIcon != '' ? '<div class="front-steps__heading-icon"><img src="'. $headingIcon['url'] .'" alt="'. $headingIcon['alt'] .'"></div>' : '');
                                    echo ($title != '' ? '<h2 class="front-steps__heading-title title-subtitle-h2 _content">'. $headingText .'</h2>' : '');
                                echo '</div>';
                            else:
                                $title = get_field('front-steps_title', pll_current_language('slug'));
                                echo ($title != '' ? '<h2 class="front-steps__title title-h2">'. $title .'</h2>' : '');
                            endif;

                            $table = get_field('front-steps_table', pll_current_language('slug'));
                            $steps = get_field('front-steps_list', pll_current_language('slug'));

                            if (!empty($steps)) {
                                echo '<table class="front-steps__table">';
                                    echo '<thead>';
                                        echo '<tr>';
                                            echo '<th></th>';
                                            foreach ($steps as $step) :
                                                $itemIcon = $step['front-steps_item-icon'];
                                                $itemStep = $step['front-steps_item-step'];
                                                $itemText = $step['front-steps_item-text'];
                                                $itemTimeText = $step['front-steps_item-time'];

                                                echo '<th>';
                                                    echo '<div class="front-steps__item">';
                                                        if ($itemIcon || $itemStep) :
                                                            echo '<div class="front-steps__item-header">';
                                                                echo ($itemIcon != '' ? '<div class="front-steps__item-icon"><img src="'. $itemIcon .'" alt=""></div>' : '');
                                                                echo ($itemStep != '' ? '<div class="front-steps__item-step">'. $itemStep .'</div>' : '');
                                                            echo '</div>';
                                                        endif;
                                                        echo ($itemText != '' ? '<div class="front-steps__item-text">'. $itemText .'</div>' : '');
                                                        if ($itemTimeText) :
                                                            echo '<div class="front-steps__item-time">';
                                                                echo '<div class="front-steps__item-time-icon"></div>';
                                                                echo '<div class="front-steps__item-time-text">'. $itemTimeText .'</div>';
                                                            echo '</div>';
                                                        endif;
                                                    echo '</div>';
                                                echo '</th>';
                                            endforeach;
                                        echo '</tr>';
                                    echo '</thead>';

                                    echo '<tbody>';
                                        foreach ($table['body'] as $tr) :
                                            echo '<tr>';
                                                foreach ($tr as $td) {
                                                    if ($td['c'] == "+") :
                                                        echo '<td class="front-steps__table-td front-steps__table-td--orange"></td>';
                                                    elseif ($td['c'] == "-") :
                                                        echo '<td class="front-steps__table-td front-steps__table-td--gray"></td>';
                                                    else :
                                                        echo '<td>' . $td['c'] . '</td>';
                                                    endif;
                                                }
                                            echo '</tr>';
                                        endforeach;
                                    echo '</tbody>';
                                echo '</table>';
                            }

                            $note = get_field('front-steps_note', pll_current_language('slug'));
                            echo $note != '' ? '<div class="front-steps__note">'. $note .'</div>' : '';
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Клиенты') :
                    $title = get_field('front-clients_title', pll_current_language('slug'));
                    $icon = get_field('front-clients_success-icon', pll_current_language('slug'));
                    $successTitle = get_field('front-clients_success-title', pll_current_language('slug'));
                    $successText = get_field('front-clients_success-text', pll_current_language('slug'));
                    
                    echo '<section id="front-clients-'. $id .'" class="front-clients clients">';
                        echo '<div class="container">';
                            echo '<div class="front-clients__heading">';
                                echo ($title != '' ? '<h2 class="front-clients__title title-h2">'. $title .'</h2>' : '');
                                echo '<div class="front-clients__success">';
                                    echo ($icon != '' ? '<div class="front-clients__success-icon"><img src="'. $icon .'" alt=""></div>' : '');
                                    if($successTitle || $successText) :
                                        echo '<div class="front-clients__success-body">';
                                            echo ($successTitle != '' ? '<div class="front-clients__success-title">'. $successTitle .'</div>' : '');
                                            echo ($successText != '' ? '<div class="front-clients__success-text">'. $successText .'</div>' : '');
                                        echo '</div>';
                                    endif;
                                echo '</div>';
                            echo '</div>';
                            echo '<div class="clients__list swiper-container">';
                                echo '<div class="swiper-wrapper">';
                                    $dummy = get_field('not-found', 'option');
                                    // параметры по умолчанию
                                    $posts = get_posts(array(
                                        'numberposts' => 6,
                                        'post_type'   => 'clients',
                                        'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
                                    ));

                                    foreach ($posts as $post) {
                                        setup_postdata($post);
                                        $img = get_field('client-img');
                                        echo '<div class="clients__item swiper-slide">';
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
                                    }
                                    wp_reset_postdata(); // сброс
                                echo '</div>';
                            echo '</div>';
                            echo '<div class="front-clients__btn">';
                                echo '<a href="'. get_post_type_archive_link('clients') .'" class="btn btn-wh">'. get_field('front-clients_btn', pll_current_language('slug')) .'</a>';
                            echo '</div>';
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Новые рынки') :
                    include 'php-components/front-market.php';
                elseif ($select == 'Новости') :
                    $title = get_field('news_item-title', pll_current_language('slug'));
                    echo '<section id="front-news-'. $id .'" class="front-news news">';
                        echo '<div class="container">';
                            echo ($title != '' ? '<h2 class="front-news__title news__title title-h2">'. $title .'</h2>' : '');
                            echo '<div class="news__list swiper-container">';
                                echo '<div class="swiper-wrapper">';
                                    $posts = get_posts(array(
                                        'numberposts' => 3,
                                        'post_type'   => 'news',
                                        'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
                                    ));

                                    foreach ($posts as $post) {
                                        setup_postdata($post);
                                        $img = get_field('article_preview');
                                        $excerpt = get_field('article_excerpt');
                                        echo '<div class="news__item swiper-slide">';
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
                        echo '</div>';
                    echo '</section>';
                elseif ($select == 'Часто задаваемые вопросы') :
                    $isFull = get_sub_field('front-faq_isFull');
                    $title = get_field('front-faq_title', pll_current_language('slug'));

                    echo '<section id="front-faq-'. $id .'" class="front-faq">';
                        echo '<div class="container">';
                            if ($isFull == 'Показывать только 4 элемента') :
                                echo ($title != '' ? '<h2 class="front-faq__title title-h2">'. $title .'</h2>' : '');
                            endif;

                            echo '<div id="frontFaqAccordion" data-spollers="" data-one-spoller class="front-faq__list accordion accordion-one">';
                                $rows = get_field('front-faq_list', pll_current_language('slug'));
                                if ($rows) {
                                    $i = 1;
                                    foreach ($rows as $row) {
                                        if ($isFull == 'Показывать только 4 элемента' && $i > 4) : break; endif;
                                        echo '<div class="accordion__item">';
                                            echo '<button tabindex="-1" type="button" data-spoller class="accordion__title">';
                                                echo '<span>'. $row['question'] .'</span>';
                                                echo '<i class="icon-accordion-arrow"></i>';
                                            echo '</button>';
                                            echo '<div class="accordion__text _content">'. $row['answer'] .'</div>';
                                        echo '</div>';
                                        $i++;
                                    }
                                }
                            echo '</div>';
                            if ($isFull == 'Показывать только 4 элемента') :
                                $link = get_field('front-faq_link', pll_current_language('slug'));
                                echo ($link != '' ? '<div class="front-faq__btn"> <a href="'. $link['url'] .'" class="btn btn-bg" target="'. $link['target'] .'">'. $link['title'] .'</a> </div>' : '');
                            endif;
                        echo '</div>';
                    echo '</section>';
					
				//Копия вопросов для реализации страницы вакансий
				elseif ($select == 'Вакансии') :
                    $isFull = get_sub_field('front-faq_isFull');
                    $title = get_field('front-vacancy_title', pll_current_language('slug'));

                    echo '<section id="front-faq-'. $id .'" class="front-faq">';
                        echo '<div class="container">';
                            if ($isFull == 'Показывать только 4 элемента') :
                                echo ($title != '' ? '<h2 class="front-faq__title title-h2">'. $title .'</h2>' : '');
                            endif;

                            echo '<div id="frontFaqAccordion" data-spollers="" data-one-spoller class="front-faq__list accordion accordion-one">';
                                $rows = get_field('front-vacancy_list', pll_current_language('slug'));
                                if ($rows) {
                                    $i = 1;
                                    foreach ($rows as $row) {
                                        if ($isFull == 'Показывать только 4 элемента' && $i > 4) : break; endif;
                                        echo '<div class="accordion__item">';
                                            echo '<button tabindex="-1" type="button" data-spoller class="accordion__title">';
                                                echo '<span>'. $row['name'] .'</span>';
                                                echo '<i class="icon-accordion-arrow"></i>';
                                            echo '</button>';
                                            echo '<div class="accordion__text _content">'. $row['description'] .'</div>';
                                        echo '</div>';
                                        $i++;
                                    }
                                }
                            echo '</div>';
                            if ($isFull == 'Показывать только 4 элемента') :
                                $link = get_field('front-vacancy_link', pll_current_language('slug'));
                                echo ($link != '' ? '<div class="front-faq__btn"> <a href="'. $link['url'] .'" class="btn btn-bg" target="'. $link['target'] .'">'. $link['title'] .'</a> </div>' : '');
                            endif;
                        echo '</div>';
                    echo '</section>';	
					
					
                elseif ($select == 'Обратная связь') :
                    include 'php-components/front-feeadback.php';
                endif;
            else :
                echo '<section class="single-content">';
                    echo '<div class="container">';
                        echo '<h1 class="single-content__title">'.get_the_title().'</h1>';
                        echo '<div class="single-content__text _content">'.get_the_content().'</div>';
                    echo '</div>';
                echo '</section>';
            endif;
            $id++;
        endwhile;
    else:
        echo '<section class="single-content">';
            echo '<div class="container">';
                echo '<h1 class="single-content__title title-h3">'.get_the_title().'</h1>';
                echo '<div class="single-content__text _content">'.get_the_content().'</div>';
            echo '</div>';
        echo '</section>';
    endif;
?>