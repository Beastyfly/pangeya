<?php 
echo '<section id="front-feeadback-'. $id .'" class="front-feeadback">';
    echo '<div class="container">';
        echo '<h2 class="front-feeadback__title title-h2">'. get_field('front-feedback_title', pll_current_language('slug')) .'</h2>';

        echo '<div class="front-feeadback__list">';
            $rows = get_field('front-feedback_items', pll_current_language('slug'));
            if ($rows) {
                $i = 1;
                foreach ($rows as $row) {
                    $btn = $row['front-feedback_item-btn'];
                    echo '<div class="front-feeadback__item">';
                        echo '<div class="front-feeadback__item-wrapper">';
                            echo '<div class="front-feeadback__item-text">' . $row['front-feedback_item-text'] . '</div>';
                            echo '<div class="front-feeadback__item-btn"><a href="' . $btn['url'] . '" class="btn popup-link '. ($i==1 ? 'btn-bg' : 'btn-wh') .'" target="' . $btn['target'] . '">' . $btn['title'] . '</a></div>';
                        echo '</div>';
                    echo '</div>';
                    $i++;
                }
            }
        echo '</div>';
    echo '</div>';
echo '</section>';
?>