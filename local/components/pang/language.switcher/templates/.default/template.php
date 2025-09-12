<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

// Подключаем языковые файлы
__IncludeLang($_SERVER["DOCUMENT_ROOT"]."/local/templates/pangeya/lang/".LANGUAGE_ID."/header.php");
?>

<div class="language-switcher">
    <div class="language-switcher__current">
        <?php foreach ($arResult as $language): ?>
            <?php if ($language["IS_CURRENT"]): ?>
                <a href="#" class="language-switcher__link language-switcher__link--current">
                    <img src="/wp-content/polylang/<?= $language["LANGUAGE_ID"] ?>_<?= strtoupper($language["LANGUAGE_ID"]) ?>.png" 
                         alt="<?= $language["LANGUAGE_ID"] ?>" 
                         title="<?= $language["LANGUAGE_ID"] ?>">
                    <span><?= strtoupper($language["LANGUAGE_ID"]) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    
    <div class="language-switcher__dropdown">
        <?php foreach ($arResult as $language): ?>
            <a href="<?= $language["URL"] ?>" 
               class="language-switcher__link <?= $language["IS_CURRENT"] ? "language-switcher__link--current" : "" ?>"
               hreflang="<?= $language["LANGUAGE_ID"] ?>">
                <img src="/wp-content/polylang/<?= $language["LANGUAGE_ID"] ?>_<?= strtoupper($language["LANGUAGE_ID"]) ?>.png" 
                     alt="<?= $language["LANGUAGE_ID"] ?>" 
                     title="<?= $language["LANGUAGE_ID"] ?>">
                <span><?= strtoupper($language["LANGUAGE_ID"]) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<style>
.language-switcher {
    position: relative;
    display: inline-block;
}

.language-switcher__current {
    cursor: pointer;
}

.language-switcher__dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: none;
    z-index: 1000;
}

.language-switcher:hover .language-switcher__dropdown {
    display: block;
}

.language-switcher__link {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
    transition: background-color 0.2s;
}

.language-switcher__link:hover {
    background-color: #f5f5f5;
}

.language-switcher__link--current {
    background-color: #e3f2fd;
}

.language-switcher__link img {
    width: 20px;
    height: 15px;
    margin-right: 8px;
}

.language-switcher__link span {
    font-size: 14px;
    font-weight: 500;
}
</style>
