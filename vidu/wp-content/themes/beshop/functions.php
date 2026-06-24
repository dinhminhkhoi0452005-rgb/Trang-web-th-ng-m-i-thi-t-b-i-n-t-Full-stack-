<?php

/**
 * BeShop functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package BeShop
 */
$beshop_theme = wp_get_theme();
$beshop_theme_version = $beshop_theme->get('Version');
$beshop_theme_domain = $beshop_theme->get('TextDomain');
if (!defined('BESHOP_VERSION')) {
	// Replace the version number of the theme on each release.
	define('BESHOP_VERSION', $beshop_theme_version);
}

if (!function_exists('beshop_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function beshop_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on BeShop, use a find and replace
		 * to change 'beshop' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('beshop', get_template_directory() . '/languages');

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
				'btop-menu' => esc_html__('Top Menu', 'beshop'),
				'menu-1' => esc_html__('Primary', 'beshop'),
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


		// Add support for Block Styles.
		add_theme_support('wp-block-styles');

		// Add support for full and wide align images.
		add_theme_support('align-wide');

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'beshop_custom_background_args',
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
add_action('after_setup_theme', 'beshop_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function beshop_content_width()
{
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters('beshop_content_width', 1170);
}
add_action('after_setup_theme', 'beshop_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function beshop_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'beshop'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'beshop'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__('Footer Widget', 'beshop'),
			'id'            => 'footer-widget',
			'description'   => esc_html__('Add Footer widgets here.', 'beshop'),
			'before_widget' => '<div class="col-lg-3"><div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action('widgets_init', 'beshop_widgets_init');

function beshop_gb_block_style()
{

	wp_enqueue_style('beshop-gb-block', get_theme_file_uri('/assets/css/admin-block.css'), false, '1.0', 'all');
}
add_action('enqueue_block_assets', 'beshop_gb_block_style');



/**
 * Beshop Google fonts fuction
 */
if (!function_exists('beshop_fonts_url')) :
	function beshop_fonts_url()
	{
		$beshop_theme_fonts = get_theme_mod('beshop_theme_fonts', 'Montserrat');
		$beshop_theme_font_head = get_theme_mod('beshop_theme_font_head', 'Noto Serif');

		$fonts_url = '';

		$font_families = array();
		if ($beshop_theme_fonts == $beshop_theme_font_head) {
			$font_families[] = $beshop_theme_fonts . ':300,400,500,600,700,800';
		} else {
			$font_families[] = $beshop_theme_fonts . ':300,400,500,600,700,800';
			$font_families[] = $beshop_theme_font_head . ':300,400,500,600,700,800';
		}

		$query_args = array(
			'family' => urlencode(implode('|', $font_families)),
			'subset' => urlencode('latin,latin-ext'),
		);
		$fonts_url = add_query_arg($query_args, 'https://fonts.googleapis.com/css');

		return esc_url_raw($fonts_url);
	}
endif;

/**
 * Enqueue scripts and styles.
 */
function beshop_scripts()
{
	wp_enqueue_style('beshop-google-font', beshop_fonts_url(), array(), null);
	wp_enqueue_style('beshop-default', get_template_directory_uri() . '/assets/css/default.css', array(), BESHOP_VERSION, 'all');
	wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.2.0', 'all');
	wp_enqueue_style('font-awesome-five-all', get_template_directory_uri() . '/assets/css/all.css', array(), '5.14.0', 'all');
	wp_enqueue_style('beshop-block-style', get_template_directory_uri() . '/assets/css/block.css', array(), '1.0');
	wp_enqueue_style('beshop-main', get_template_directory_uri() . '/assets/css/beshop-main.css', array(), BESHOP_VERSION, 'all');
	wp_enqueue_style('beshop-style', get_stylesheet_uri(), array(), BESHOP_VERSION);

	wp_enqueue_script('jquery');
	wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/js/bootstrap.bundle.js', array('jquery'), '5.2.0', true);
	wp_enqueue_script('beshop-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), BESHOP_VERSION, true);
	wp_enqueue_script('beshop-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array(), BESHOP_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'beshop_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';
/**
 * add inline style
 */
require get_template_directory() . '/inc/inline-style.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/class-walker-nav-menu.php';
require get_template_directory() . '/inc/class-beshop-walker-page.php';
/**
 * customizer
 */
require get_template_directory() . '/inc/customizer/customizer.php';
require get_template_directory() . '/inc/customizer/customizer-helper.php';
/**
 * Recommend plugin 
 */
require get_template_directory() . '/inc/class-tgm-plugin-activation.php';
require get_template_directory() . '/inc/plugin-recomend.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if (class_exists('WooCommerce')) {
	require get_template_directory() . '/inc/woo-items/beshop-woocommerce.php';
}

if (is_admin()) {
	require get_template_directory() . '/inc/about/class.about.php';
	require get_template_directory() . '/inc/about/about.php';
}
require get_template_directory() . '/inc/info/class-customize.php';


if (!function_exists('beshop_is_woocommerce_activated')) {
	function beshop_is_woocommerce_activated()
	{
		if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
			return true;
		}
		return false;
	}
}


/**
 * Filter the except length to 20 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
add_filter('excerpt_more', 'beshop_exerpt_empty_string', 999);
function beshop_exerpt_empty_string($more)
{
	$beshop_blog_readmore = get_theme_mod('beshop_blog_readmore', esc_html__('Read More', 'beshop'));
	$readmore_text = sprintf('<a href="%s" class="d-block breadmore">%s</a>
', get_the_permalink(get_the_ID()), $beshop_blog_readmore);
	if (is_admin()) {
		return $more;
	}
	return $readmore_text;
}
function beshop_excerpt_length($length)
{
	if (is_admin()) {
		return $length;
	}
	return 30;
}
add_filter('excerpt_length', 'beshop_excerpt_length', 999);

add_filter( 'gettext', 'custom_translate_texts', 20, 3 );
function custom_translate_texts( $translated, $text, $domain ) {
    $translations = array(
        'Cart' => 'Giỏ hàng',
        'Checkout' => 'Thanh toán',
        'My account' => 'Tài khoản của tôi',
        'Add to cart' => 'Thêm vào giỏ',
        'Place order' => 'Đặt hàng',
		'Description' => 'Mô tả',
		'Reviews' => 'Đánh giá',
		'Related products' => 'Sản phẩm liên quan',
		'There are no reviews yet.' => 'Chưa có đánh giá nào',
		'Be the first to review' => 'Hãy là người đầu tiên đánh giá',
		'Your rating' => 'Đánh giá của bạn',
		'Your review' => 'Viết đánh giá',
		'SUBMIT' => 'Gửi',
		'Your cart' => 'Giỏ hàng của bạn',
		'Subtotal' => 'Tổng phụ',
		'Shipping, taxes, and discounts calculated at checkout.' => 'Phí vận chuyển, thuế và chiết khấu được tính khi thanh toán.',
		'Shop'=>'Cửa hàng',
		'Default sorting'=>'Mặc định',
		'Sort by popularity'=>'Sắp xếp theo độ phổ biến',
		'Sort by average rating'=>'Sắp xếp theo đánh giá trung bình',
		'Sort by latest'=>'Sắp xếp theo sản phẩm mới nhất',
		'Sort by price: low to high'=>'Sắp xếp theo giá: thấp đến cao',
		'Sort by price: high to low'=>'Sắp xếp theo giá: cao đến thấp',
		'Choose options'=>'Chọn tùy chọn',
		'Additional information'=>'Thông tin bổ sung',
		'Reviews'=>'Đánh giá',
		'My account'=>'Tài khoảng của tôi',
		'Shopping Cart'=>'Giỏ hàng',
		'Subtotal'=>'Tạm tính',
		'View cart'=>'xem giỏ hàng',
		'No products in the cart'=>'Giỏ hàng của bạn hiện đang trống.',
		'PRODUCT'=>'Sản phẩm',
		'CART TOTALS'=>'Tổng giỏ hàng',
		'Add coupons'=>'Thêm mã giảm giá',
		'Estimated total'=>'Tổng tạm tính',
		'Proceed to Checkout'=>'Tiến hành thanh toán',
		'Select options'=>'Chọn tùy chọn',
		'Home'=>'Trang chủ',
		'Your cart is currently empty!'=>'Giỏ hàng của bạn hiện đang trống!',
		'New in store'=>'Sản phẩm mới',
		
    );

    if ( isset( $translations[ $text ] ) ) {
        $translated = $translations[ $text ];
    }

    return $translated;
}

// // ======= NÚT MUA NGAY KHÔNG GÂY LỖI TRÙNG =======
// add_action('woocommerce_after_shop_loop_item', 'beshop_add_buy_now_button', 15);
// function beshop_add_buy_now_button() {
//     global $product;

//     // Tạo URL riêng biệt không trùng với hành vi AJAX
//     $checkout_url = add_query_arg(
//         array('buy_now_product' => $product->get_id()),
//         home_url('/')
//     );

//     echo '<a href="' . esc_url($checkout_url) . '" 
//         class="button buy-now-btn" 
//         style="margin-top:5px;display:block;text-align:center;background:#ff6f61;color:#fff;font-weight:bold;border-radius:6px;">
//         Mua ngay
//     </a>';
// }

// add_action('template_redirect', 'beshop_process_buy_now_button');
// function beshop_process_buy_now_button() {
//     if (!isset($_GET['buy_now_product'])) return;

//     $product_id = intval($_GET['buy_now_product']);
//     if (!$product_id) return;

//     // Xóa giỏ cũ, thêm 1 sản phẩm, chuyển đến thanh toán
//     WC()->cart->empty_cart();
//     WC()->cart->add_to_cart($product_id);

//     wp_safe_redirect(wc_get_checkout_url());
//     exit;
// }

// ====== LIVE VIEW COUNTER CHO TRANG CHI TIẾT SẢN PHẨM ======
add_action('woocommerce_single_product_summary', function() {
    echo '<div id="live-view-counter" data-min="5" data-max="25"
              style="transition: opacity 0.4s ease; font-weight: 500; margin-top: 10px; color:#ff5722; line-height:1.6;">
              <div>👁️ 10 người đang xem sản phẩm này</div>
              <div>🔥 5 người vừa thêm sản phẩm này vào giỏ hàng</div>
              <div>⚡ 8 người đang xem và 3 người đã mua trong 24h qua</div>
          </div>';
}, 25);

add_action('wp_footer', function() {
    if (is_product()) : ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
          const container = document.getElementById('live-view-counter');
          if (!container) return;

          const min = parseInt(container.getAttribute('data-min')) || 5;
          const max = parseInt(container.getAttribute('data-max')) || 20;

          const messages = [
            '👁️ {num} người đang xem sản phẩm này',
            '🔥 Có {num} người vừa thêm sản phẩm này vào giỏ hàng',
            '⚡ {num} người đang xem và {sold} người đã mua trong 24h qua',
            '💥 {num} người đang quan tâm sản phẩm này',
            '🛒 {num} lượt thêm vào giỏ trong 1 giờ qua',
          ];

          function randomInt(min, max) {
            return Math.floor(Math.random() * (max - min + 1)) + min;
          }

          function generateMessage() {
            const num = randomInt(min, max);
            const sold = randomInt(1, Math.floor(num / 2));
            const template = messages[randomInt(0, messages.length - 1)];
            return template.replace('{num}', num).replace('{sold}', sold);
          }

          function updateMessages() {
            container.style.opacity = 0;
            setTimeout(() => {
              container.innerHTML = '';
              for (let i = 0; i < 3; i++) {
                const div = document.createElement('div');
                div.textContent = generateMessage();
                container.appendChild(div);
              }
              container.style.opacity = 1;
            }, 400);
          }

          // Khởi tạo và cập nhật mỗi 6 giây
          updateMessages();
          setInterval(updateMessages, 6000);
        });
        </script>
    <?php endif;
});

// 🧾 Giới hạn mức giảm tối đa cho mã GIAM50 trong WooCommerce
add_filter('woocommerce_coupon_get_discount_amount', function($so_giam, $so_tien_dang_tinh, $san_pham, $don_gian, $coupon) {

    // 🔍 Kiểm tra xem mã giảm giá hiện tại có phải là "GIAM50" không
    if (strtolower($coupon->get_code()) === 'giam50') {

        // 💰 Mức giảm tối đa cho phép (5 triệu đồng)
        $giam_toi_da = 5000000;

        // 🧮 Biến lưu tổng số tiền đã giảm (chạy cộng dồn)
        static $tong_giam = 0;

        // 💡 Tính số tiền giảm còn lại được phép
        $giam_con_lai = max(0, $giam_toi_da - $tong_giam);

        // ⚖️ Nếu số giảm hiện tại lớn hơn phần còn lại, giới hạn lại
        $so_giam = min($so_giam, $giam_con_lai);

        // ➕ Cộng dồn số tiền giảm
        $tong_giam += $so_giam;
    }

    // 🔁 Trả kết quả cuối cùng cho WooCommerce xử lý
    return $so_giam;

}, 10, 5);
