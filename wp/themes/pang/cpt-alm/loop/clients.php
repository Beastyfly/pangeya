<?php 
    $dummy = get_field('not-found', 'option');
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
?>