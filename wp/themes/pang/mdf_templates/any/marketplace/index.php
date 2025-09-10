<?php 
if (!defined('ABSPATH')) die('No direct access allowed');
global $mdf_loop;
MDTF_SORT_PANEL::mdtf_catalog_ordering();

echo '<div class="marketplace__items">';
    while ($mdf_loop->have_posts()) : $mdf_loop->the_post();
        $logo = get_the_post_thumbnail();
        $id = $post->ID;
        echo '<div class="marketplace__item">';
            echo '<a href="'. get_the_permalink() .'" class="marketplace__item-wrapper" target="_blank">';
                if( $logo ) :
                    echo '<div class="marketplace__item-image">';
                        the_post_thumbnail();
                    echo '</div>';
                endif;
            echo '</a>';
        echo '</div>';
    endwhile;
echo '</div>';
