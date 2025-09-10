<?php

/**
 * pangeya functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package pangeya
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

if (!function_exists('pang_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function pang_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on pangeya, use a find and replace
		 * to change 'pang' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('pang', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'header' => esc_html__('Header menu', 'pang'),
				'footer' => esc_html__('Footer menu', 'pang'),
				'lang' => esc_html__('Lang menu', 'pang'),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'pang_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
	}
endif;
add_action('after_setup_theme', 'pang_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function pang_content_width()
{
	$GLOBALS['content_width'] = apply_filters('pang_content_width', 640);
}
add_action('after_setup_theme', 'pang_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function pang_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Filter', 'pang'),
			'id'            => 'sidebar-filter-ru',
			'description'   => esc_html__('Add widgets here.', 'pang'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'pang_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function pang_scripts()
{
	wp_enqueue_style('pang-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_enqueue_style('pang-swiper', '//unpkg.com/swiper@6.8.4/swiper-bundle.min.css');
	wp_enqueue_style('pang-stylesheet', get_template_directory_uri() . '/pang/css/style.min.css', array(), _S_VERSION);

	wp_deregister_script('jquery');
	wp_register_script('jquery', '//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js');

	wp_enqueue_script('pang-parallax', '//cdnjs.cloudflare.com/ajax/libs/parallax/3.1.0/parallax.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('pang-swiper-js', '//unpkg.com/swiper@6.8.4/swiper-bundle.min.js');
	wp_enqueue_script('pang-custom-js', get_template_directory_uri() . '/pang/js/script.min.js', array('jquery'), _S_VERSION, true);
}
add_action('wp_enqueue_scripts', 'pang_scripts');

/* === REGISTER POST TYPE START === */
add_action('init', 'register_post_types');
function register_post_types()
{
	register_post_type('partners', [
		'label'  => null,
		'labels' => [
			'name'               => 'Партнёры', // основное название для типа записи
			'singular_name'      => 'Партнёр', // название для одной записи этого типа
			'add_new'            => 'Добавить партнёра', // для добавления новой записи
			'add_new_item'       => 'Добавить новую запись', // заголовка у вновь создаваемой записи в админ-панели.
			'edit_item'          => 'Редактировать запись', // для редактирования типа записи
			'new_item'           => 'Новая запись', // текст новой записи
			'view_item'          => 'Смотреть запись', // для просмотра записи этого типа.
			'search_items'       => 'Искать запись', // для поиска по этим типам записи
			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
			'not_found_in_trash' => 'Не было найдено в корзине', // если не было найдено в корзине
			'parent_item_colon'  => '', // для родителей (у древовидных типов)
			'menu_name'          => 'Партнёры', // название меню
		],
		'description'         => 'Партнёры',
		'public'              => true,
		'show_in_menu'        => true, // показывать ли в меню адмнки
		'rest_base'           => null, // $post_type. C WP 4.7
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-welcome-write-blog',
		'hierarchical'        => false,
		'show_in_rest'		  => true,
		'supports'            => ['title', 'custom-fields','thumbnail',], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
		'taxonomies'          => ['category'],
		'has_archive'         => true,
		'rewrite'             => true,
		'query_var'           => true,
	]);
	register_post_type('marketplace', [
		'label'  => null,
		'labels' => [
			'name'               => 'Маркетплейсы', // основное название для типа записи
			'singular_name'      => 'Маркетплейс', // название для одной записи этого типа
			'add_new'            => 'Добавить маркетплейс', // для добавления новой записи
			'add_new_item'       => 'Добавить новую запись', // заголовка у вновь создаваемой записи в админ-панели.
			'edit_item'          => 'Редактировать запись', // для редактирования типа записи
			'new_item'           => 'Новая запись', // текст новой записи
			'view_item'          => 'Смотреть запись', // для просмотра записи этого типа.
			'search_items'       => 'Искать запись', // для поиска по этим типам записи
			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
			'not_found_in_trash' => 'Не было найдено в корзине', // если не было найдено в корзине
			'parent_item_colon'  => '', // для родителей (у древовидных типов)
			'menu_name'          => 'Маркетплейсы', // название меню
		],
		'description'         => 'Маркетплейсы',
		'public'              => true,
		'show_in_menu'        => true, // показывать ли в меню адмнки
		'capability_type'    => 'post',
		'rest_base'           => null, // $post_type. C WP 4.7
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-welcome-write-blog',
		'hierarchical'        => false,
		'show_in_rest'		  => true,
		'supports'            => ['title', 'custom-fields','thumbnail',], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
		'taxonomies'          => ['country',],
		'has_archive'         => true,
		'rewrite'             => true,
		'query_var'           => true,
	]);
	register_post_type('clients', [
		'label'  => null,
		'labels' => [
			'name'               => 'Клиенты', // основное название для типа записи
			'singular_name'      => 'Клиент', // название для одной записи этого типа
			'add_new'            => 'Добавить клиента', // для добавления новой записи
			'add_new_item'       => 'Добавить нового клиента', // заголовка у вновь создаваемой записи в админ-панели.
			'edit_item'          => 'Редактировать клиента', // для редактирования типа записи
			'new_item'           => 'Новый клиент', // текст новой записи
			'view_item'          => 'Смотреть клиента', // для просмотра записи этого типа.
			'search_items'       => 'Искать клиента', // для поиска по этим типам записи
			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
			'not_found_in_trash' => 'Не было найдено в корзине', // если не было найдено в корзине
			'parent_item_colon'  => '', // для родителей (у древовидных типов)
			'menu_name'          => 'Клиенты', // название меню
		],
		'description'         => 'Клиенты',
		'public'              => true,
		'show_in_menu'        => true, // показывать ли в меню адмнки
		'rest_base'           => null, // $post_type. C WP 4.7
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-welcome-write-blog',
		'hierarchical'        => false,
		'show_in_rest'		  => true,
		'supports'            => ['title', 'custom-fields',], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
		'taxonomies'          => [''],
		'has_archive'         => true,
		'rewrite'             => true,
		'query_var'           => true,
	]);
	register_post_type('news', [
		'label'  => null,
		'labels' => [
			'name'               => 'Новости', // основное название для типа записи
			'singular_name'      => 'Новость', // название для одной записи этого типа
			'add_new'            => 'Добавить новость', // для добавления новой записи
			'add_new_item'       => 'Добавить новую новость', // заголовка у вновь создаваемой записи в админ-панели.
			'edit_item'          => 'Редактировать новость', // для редактирования типа записи
			'new_item'           => 'Новая новость', // текст новой записи
			'view_item'          => 'Смотреть новость', // для просмотра записи этого типа.
			'search_items'       => 'Искать новость', // для поиска по этим типам записи
			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
			'not_found_in_trash' => 'Не было найдено в корзине', // если не было найдено в корзине
			'parent_item_colon'  => '', // для родителей (у древовидных типов)
			'menu_name'          => 'Новости', // название меню
		],
		'description'         => 'Новости',
		'public'              => true,
		'show_in_menu'        => true, // показывать ли в меню адмнки
		'rest_base'           => null, // $post_type. C WP 4.7
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-welcome-write-blog',
		'hierarchical'        => false,
		'show_in_rest'		  => true,
		'supports'            => ['title', 'editor', 'custom-fields',], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
		'taxonomies'          => ['theme'],
		'has_archive'         => true,
		'rewrite'             => true,
		'query_var'           => true,
	]);
}
/* === REGISTER POST TYPE EVENT END === */

/* === REGISTER TAXONOMY FOR CUSTOM POST TYPE END === */
add_action('init', 'create_taxonomy');
function create_taxonomy()
{
	// список параметров: wp-kama.ru/function/get_taxonomy_labels
	register_taxonomy('theme', ['news'], [
		'label'                 => '', // определяется параметром $labels->name
		'labels'                => [
			'name'              => 'Тема',
			'singular_name'     => 'Тема',
			'search_items'      => 'Искать тему',
			'all_items'         => 'Все темы',
			'view_item '        => 'Смотреть тему',
			'parent_item'       => 'Родительская тема',
			'parent_item_colon' => 'Родительская тема:',
			'edit_item'         => 'Редактировать тему',
			'update_item'       => 'Обновить тему',
			'add_new_item'      => 'Добавить новую тему',
			'new_item_name'     => 'Новая тема',
			'menu_name'         => 'Рубрики',
		],
		'description'           => 'Темы', // описание таксономии
		'public'                => true,
		'publicly_queryable'    => null, // равен аргументу public
		'show_in_nav_menus'     => true, // равен аргументу public
		'show_ui'               => true, // равен аргументу public
		'show_in_menu'          => true, // равен аргументу show_ui
		'show_tagcloud'         => true, // равен аргументу show_ui
		'show_in_quick_edit'    => true, // равен аргументу show_ui
		'show_admin_column'		=> true,
		'show_in_rest'			=> true,
		'hierarchical'          => true,
		'rewrite'               => true,
	]);
	register_taxonomy('category', ['partners',], [
		'label'                 => '', // определяется параметром $labels->name
		'labels'                => [
			'name'              => 'Категория',
			'singular_name'     => 'Категория',
			'search_items'      => 'Искать категорию',
			'all_items'         => 'Все категории',
			'view_item '        => 'Смотреть категорию',
			'parent_item'       => 'Родительская категория',
			'parent_item_colon' => 'Родительская категория:',
			'edit_item'         => 'Редактировать категорию',
			'update_item'       => 'Обновить категорию',
			'add_new_item'      => 'Добавить новую категорию',
			'new_item_name'     => 'Новая категория',
			'menu_name'         => 'Категории',
		],
		'description'           => 'Категории', // описание таксономии
		'public'                => true,
		'publicly_queryable'    => null, // равен аргументу public
		'show_in_nav_menus'     => true, // равен аргументу public
		'show_ui'               => true, // равен аргументу public
		'show_in_menu'          => true, // равен аргументу show_ui
		'show_tagcloud'         => true, // равен аргументу show_ui
		'show_in_quick_edit'    => true, // равен аргументу show_ui
		'show_admin_column'		=> true,
		'show_in_rest'			=> true,
		'hierarchical'          => true,
		'rewrite'               => true,
	]);
	register_taxonomy('country', ['marketplace'], [
		'label'                 => '', // определяется параметром $labels->name
		'labels'                => [
			'name'              => 'Страны присутствия',
			'singular_name'     => 'Страна',
			'search_items'      => 'Искать страну',
			'all_items'         => 'Все страны',
			'view_item '        => 'Смотреть страну',
			'parent_item'       => 'Родительская страна',
			'parent_item_colon' => 'Родительская страна:',
			'edit_item'         => 'Редактировать страну',
			'update_item'       => 'Обновить страну',
			'add_new_item'      => 'Добавить новую страну',
			'new_item_name'     => 'Новая страна',
			'menu_name'         => 'Страны',
		],
		'description'           => 'Страны', // описание таксономии
		'public'                => true,
		'publicly_queryable'    => null, // равен аргументу public
		'show_in_nav_menus'     => true, // равен аргументу public
		'show_ui'               => true, // равен аргументу public
		'show_in_menu'          => true, // равен аргументу show_ui
		'show_tagcloud'         => true, // равен аргументу show_ui
		'show_in_quick_edit'    => true, // равен аргументу show_ui
		'show_admin_column'		=> true,
		'show_in_rest'			=> true,
		'hierarchical'          => true,
		'rewrite'               => true,
	]);
	register_taxonomy('marketplace-category', ['marketplace',], [
		'label'                 => '', // определяется параметром $labels->name
		'labels'                => [
			'name'              => 'Категория товаров',
			'singular_name'     => 'Категория',
			'search_items'      => 'Искать категорию',
			'all_items'         => 'Все категории',
			'view_item '        => 'Смотреть категорию',
			'parent_item'       => 'Родительская категория',
			'parent_item_colon' => 'Родительская категория:',
			'edit_item'         => 'Редактировать категорию',
			'update_item'       => 'Обновить категорию',
			'add_new_item'      => 'Добавить новую категорию',
			'new_item_name'     => 'Новая категория',
			'menu_name'         => 'Категории товаров',
		],
		'description'           => 'Категории', // описание таксономии
		'public'                => true,
		'publicly_queryable'    => null, // равен аргументу public
		'show_in_nav_menus'     => true, // равен аргументу public
		'show_ui'               => true, // равен аргументу public
		'show_in_menu'          => true, // равен аргументу show_ui
		'show_tagcloud'         => true, // равен аргументу show_ui
		'show_in_quick_edit'    => true, // равен аргументу show_ui
		'show_admin_column'		=> true,
		'show_in_rest'			=> true,
		'hierarchical'          => true,
		'rewrite'               => true,
	]);
}
/* === REGISTER TAXONOMY FOR CUSTOM POST TYPE END === */

/* === ACF OPTIONS PAGE START === */
if (function_exists('acf_add_options_page')) {
	// Main Theme Settings Page
	$parent = acf_add_options_page(array(
		'page_title' => 'Основные настройки темы',
		'menu_title' => 'Настройки темы',
		'redirect'   => 'Theme Settings',
	));

	acf_add_options_sub_page(array(
		'page_title' => 'Глобальные настройки',
		'menu_title' => __('Глобальные настройки', 'text-domain'),
		'menu_slug'  => "acf-options",
		'parent'     => $parent['menu_slug']
	));

	$languages = array('ru', 'en');

	foreach ($languages as $lang) {
		acf_add_options_sub_page(array(
			'page_title' => 'Настройки (' . strtoupper($lang) . ')',
			'menu_title' => __('Настройки (' . strtoupper($lang) . ')', 'text-domain'),
			'menu_slug'  => "options-${lang}",
			'post_id'    => $lang,
			'parent'     => $parent['menu_slug']
		));
	}
}
/* === ACF OPTIONS PAGE END === */

/* === Advanced Custom Fields Modifications START === */
function PREFIX_apply_acf_modifications()
{
?>
	<style>
		.acf-editor-wrap iframe {
			min-height: 0;
		}
	</style>
	<script>
		(function($) {
			// (filter called before the tinyMCE instance is created)
			acf.add_filter('wysiwyg_tinymce_settings', function(mceInit, id, $field) {
				// enable autoresizing of the WYSIWYG editor
				mceInit.wp_autoresize_on = true;
				return mceInit;
			});
			// (action called when a WYSIWYG tinymce element has been initialized)
			acf.add_action('wysiwyg_tinymce_init', function(ed, id, mceInit, $field) {
				// reduce tinymce's min-height settings
				ed.settings.autoresize_min_height = 200;
				// reduce iframe's 'height' style to match tinymce settings
				$('.acf-editor-wrap iframe').css('height', '200px');
			});
		})(jQuery)
	</script>
<?php
}
add_action('acf/input/admin_footer', 'PREFIX_apply_acf_modifications');
/* === Advanced Custom Fields Modifications END === */

/* === Хлебные крошки для WordPress (breadcrumbs) START === */
include 'php-components/breadcrumbs.php';
/* === Хлебные крошки для WordPress (breadcrumbs) END === */

/* === Add leads from Contact Form 7 & Quiz And Survey Master to Bx24  START === */
require_once ($_SERVER['DOCUMENT_ROOT'].'/wp-includes/bx24_rest/crest.php');
function bx24_addlead_from_cf7_form( $contact_form ) {
	$form_id = $contact_form->id;
   	$form_title = $contact_form->title;
   	$posted_data = $contact_form->posted_data;

	$arTests = array();
	$arTests['date'] = date('d.m.Y H:i:s');
	$arTests['id'] = $form_id;
	$arTests['title'] = $form_title;
	$arTests['posted_data_before'] = $posted_data;
	
	$submission = WPCF7_Submission::get_instance();
	$posted_data = $submission->get_posted_data();
	$arTests['posted_data_after'] = $posted_data;
	
	
	/*****************
	--------------
	Main form

	имя, емейл, телефон
	Name
	[your-name]
		
	Email
	[your-email]

	Phone
	[requestPhone]

	---------------
	Footer subscribe form 

	Email
	[footerRequestEmail]

	---------------
	UTM-метки
	[
		utm_source
		utm_medium
		utm_campaign
		utm_term
		utm_content
	]
	****************/

	
	$userName = '';
	$userMail = '';
	$userPhone = '';

	$utm_source = '';
	$utm_medium = '';
	$utm_campaign = '';
	$utm_term = '';
	$utm_content = '';
	
	$userName = $posted_data['your-name'];
	if($posted_data['footerRequestEmail']){
		$userMail = $posted_data['footerRequestEmail'];
		$userName = $userMail;
	}else{
		$userMail = $posted_data['your-email'];
		$userPhone = $posted_data['requestPhone'];
	}
		
	$utm_source = $posted_data['utm_source'];
	$utm_medium = $posted_data['utm_medium'];
	$utm_campaign = $posted_data['utm_campaign'];
	$utm_term = $posted_data['utm_term'];
	$utm_content = $posted_data['utm_content'];

	$lead_id = '';
	
	// Create a lead
	$arFieldsLead = [
		"NAME" => $userName,
		"LAST_NAME" => "",
		"SECOND_NAME" => "",
		"OPENED" => "Y",

		'UTM_SOURCE' => $utm_source,
		'UTM_CAMPAIGN' => $utm_campaign,
		'UTM_CONTENT' => $utm_content,
		'UTM_MEDIUM' => $utm_medium,
		'UTM_TERM' => $utm_term,

		"SOURCE_ID" => "WEBFORM",
		"STATUS_ID" => "NEW",
		"ASSIGNED_BY_ID" => 42,
		"CREATED_BY_ID" => 42,
		"TITLE" => "Обращение с формы '".$form_title."'",
	];
		
	if($userMail){
		$arFieldsLead["TITLE"] = "Обращение с формы '".$form_title."' - ".$userMail;
	}
	
	if($userMail){
		$arFieldsLead["EMAIL"] = array(
			array(
				"VALUE" => $userMail,
				"VALUE_TYPE" => "OTHER"
			)
		);
	}
	
	
	if($posted_data['mailing'][0]){
		$arFieldsLead["UF_CRM_1633080966"] = 1;
	}
	
	if($userPhone){
		$arFieldsLead["PHONE"] = array(
			array(
				"VALUE" => $userPhone,
				"VALUE_TYPE" => "OTHER"
			)
		);
	}
	
	$resAddLead = CRest::call(
		"crm.lead.add",
		[
			"fields" => $arFieldsLead,
			"params" => ["REGISTER_SONET_EVENT" => "Y"]
		]
	);
	$arTests['resAddLead'] = $resAddLead;
	
	$arTests['arFieldsLead'] = $arFieldsLead;
	file_put_contents($_SERVER['DOCUMENT_ROOT']."/wp-includes/bx24_rest/add_lead_cf7.log", print_r($arTests, true), FILE_APPEND);
}

add_action('wpcf7_mail_sent', 'bx24_addlead_from_cf7_form');

//do_action('qsm_quiz_submitted', $results_array, $results_id, $qmn_quiz_options, $qmn_array_for_variables);
function bx24_addlead_from_qiuz_form($results_array, $results_id, $qmn_quiz_options, $qmn_array_for_variables){
	$arTests = array();
	$arTests['date'] = date('d.m.Y H:i:s');
	$arTests['results_array'] = $results_array;
	$arTests['results_id'] = $results_id;
	//$arTests['qmn_quiz_options'] = $qmn_quiz_options;
	$arTests['qmn_array_for_variables'] = $qmn_array_for_variables;

	$form_title = $qmn_array_for_variables['quiz_name'];
	$userName = $qmn_array_for_variables['user_name'];
	$userMail = $qmn_array_for_variables['user_email'];
	$userPhone = $qmn_array_for_variables['user_phone'];

	$arMessage = "Результаты опроса:  \r\n \r\n";
	foreach($qmn_array_for_variables['question_answers_array'] as $question){
		$arMessage .= $question['question_title']." \r\n";

		if($question[3]){
			$arMessage .= $question[3]." \r\n \r\n";
		}elseif($question[1]){
			$arMessage .= $question[1]." \r\n \r\n";
		}elseif($question[2]){
			$arMessage .= $question[2]." \r\n \r\n";
		}

		$arMessage .= " \r\n";
	}

	$utm_source = $qmn_array_for_variables['parameters']['utm_source'];
	$utm_medium = $qmn_array_for_variables['parameters']['utm_medium'];
	$utm_campaign = $qmn_array_for_variables['parameters']['utm_campaign'];
	$utm_term = $qmn_array_for_variables['parameters']['utm_term'];
	$utm_content = $qmn_array_for_variables['parameters']['utm_content'];

	$arFieldsLead = [
		"NAME" => $userName,
		"LAST_NAME" => "",
		"SECOND_NAME" => "",
		"OPENED" => "Y",

		'UTM_SOURCE' => $utm_source,
		'UTM_CAMPAIGN' => $utm_campaign,
		'UTM_CONTENT' => $utm_content,
		'UTM_MEDIUM' => $utm_medium,
		'UTM_TERM' => $utm_term,

		"SOURCE_ID" => "1",
		"STATUS_ID" => "NEW",
		"ASSIGNED_BY_ID" => 42,
		"CREATED_BY_ID" => 42,
		"TITLE" => "Обращение с квиза '".$form_title."'",
	];
	if($userMail){
		$arFieldsLead["TITLE"] = "Обращение с квиза '".$form_title."' - ".$userMail;
	}
	
	if($userMail){
		$arFieldsLead["EMAIL"] = array(
			array(
				"VALUE" => $userMail,
				"VALUE_TYPE" => "OTHER"
			)
		);
	}
	if($userPhone){
		$arFieldsLead["PHONE"] = array(
			array(
				"VALUE" => $userPhone,
				"VALUE_TYPE" => "OTHER"
			)
		);
	}
	foreach($qmn_array_for_variables['contact'] as $cont){
		if($cont['label'] == "Согласен получать новостную рассылку" && $cont['value'] !== "None" ){
			$arFieldsLead["UF_CRM_1633080966"] = 1;
		}
	}

	$resAddLead = CRest::call(
		"crm.lead.add",
		[
			"fields" => $arFieldsLead,
			"params" => ["REGISTER_SONET_EVENT" => "Y"]
		]
	);
	$lead_id = $resAddLead['result'];
	$arTests['resAddLead'] = $resAddLead;

	if($lead_id){
		$lead_message = CRest::call("crm.livefeedmessage.add", [
			"fields" => array(
				"POST_TITLE" => 'Результаты квиза',
				"MESSAGE" => $arMessage,
				"SPERM" => array(
					"CRMLEAD" => array("CRMLEAD".$lead_id),
					"U" => array("U42"),
				),
				"ENTITYTYPEID" => 1,
				"ENTITYID"  => $lead_id
			)
		]);
		$arTests['lead_message'] = $lead_message;
	}
	
	$arTests['arFieldsLead'] = $arFieldsLead;
	file_put_contents($_SERVER['DOCUMENT_ROOT']."/wp-includes/bx24_rest/add_lead_quiz.log", print_r($arTests, true), FILE_APPEND);
}
add_action('qsm_quiz_submitted', 'bx24_addlead_from_qiuz_form', 10, 4);
/* === Add leads from Contact Form 7 & Quiz And Survey Master to Bx24  END === */