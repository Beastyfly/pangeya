<?php 
echo '<section id="preview1-'. $id .'" class="preview1 ibg">';
    echo '<div class="container">';
        $title = get_sub_field('preview1_title');
        $text = get_sub_field('preview1_text');
        $bg = get_sub_field('preview1_bg');

        echo '<img src="'. $bg['url'] .'" alt="'. $bg['alt'] .'">';
        echo ($title != '' ? '<h1 class="preview1__title title-h2">'. $title .'</h1>' : '');
        echo ($text != '' ? '<div class="preview1__text _content">'. $text .'</div>' : '');
    echo '</div>';
echo '</section>';
?>