<?php
/**
 * Plugin Name: Flash Sale Global + Countdown Carousel
 * Description: Hiển thị mục Flash Sale (sản phẩm đang sale, kể cả biến thể) kèm đồng hồ đếm ngược dưới dạng carousel.
 * Version: 2.1
 * Author: ĐMK
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Flash_Sale_Global_Countdown_Carousel {

    public function __construct() {
       // add_action( 'wp_footer', [ $this, 'inject_flashsale_js' ] );
        add_action( 'woocommerce_before_shop_loop', [ $this, 'maybe_render_shop_flash_sale' ], 5 );
        add_action( 'wp_footer', [ $this, 'countdown_script' ] );
    }

    private function get_sale_end_date( $product ) {
        if ( $product->is_type('simple') || $product->is_type('variation') ) {
            return get_post_meta( $product->get_id(), '_sale_price_dates_to', true );
        }

        if ( $product->is_type('variable') ) {
            $variations = $product->get_children();
            $closest_date = null;

            foreach ( $variations as $variation_id ) {
                $date_to = get_post_meta( $variation_id, '_sale_price_dates_to', true );
                if ( $date_to && ( ! $closest_date || $date_to < $closest_date ) ) {
                    $closest_date = $date_to;
                }
            }
            return $closest_date;
        }

        return false;
    }

    public function render_flash_sale() {
        if ( ! class_exists( 'WooCommerce' ) ) return;

        $on_sale_ids = wc_get_product_ids_on_sale();
        if ( empty( $on_sale_ids ) ) return;

        $products = wc_get_products([
            'limit'    => 10,
            'status'   => 'publish',
            'include'  => $on_sale_ids,
        ]);

        if ( empty( $products ) ) return;

        ob_start();
        ?>
        <!-- Swiper -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <div class="flash-sale-carousel" style="padding:20px;background:#fff;margin:20px auto;max-width:1200px;">
            <h2 style="margin-bottom:20px;color:#e11d48;">🔥 Flash Sale</h2>
            <div class="swiper flashsale-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ( $products as $product ) :
                        $link  = get_permalink( $product->get_id() );
                        $title = esc_html( $product->get_name() );
                        $price = $product->get_price_html();
                        $img   = wp_get_attachment_image_src( $product->get_image_id(), 'medium' );
                        $thumb = $img ? $img[0] : wc_placeholder_img_src();
                        $date_to = $this->get_sale_end_date( $product );
                    ?>
                        <div class="swiper-slide" style="border:1px solid #ddd;padding:10px;text-align:center;border-radius:8px;background:#fff;">
                            <a href="<?php echo esc_url($link); ?>">
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($title); ?>" style="max-width:100%;height:auto;border-radius:5px;">
                            </a>
                            <h3 style="font-size:16px;margin:10px 0;">
                                <a href="<?php echo esc_url($link); ?>"><?php echo $title; ?></a>
                            </h3>
                            <div style="color:#e11d48;font-weight:bold;"><?php echo $price; ?></div>
                            <?php if ( $date_to ) : 
                                $end_date = date( 'Y/m/d H:i:s', $date_to ); ?>
                                <div class="scwc-countdown" data-time="<?php echo esc_attr($end_date); ?>" style="margin-top:8px;"></div>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
                               class="button add_to_cart_button ajax_add_to_cart"
                               data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
                               data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
                               aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"
                               rel="nofollow"
                               style="margin-top:10px;display:inline-block;background:#e11d48;color:#fff;padding:6px 12px;border-radius:4px;">
                               🛒 Thêm vào giỏ
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
        document.addEventListener("DOMContentLoaded", function(){
            new Swiper(".flashsale-swiper", {
                slidesPerView: 4,
                spaceBetween: 20,
                loop: true,
                autoplay: { delay: 3000, disableOnInteraction: false },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                breakpoints: {
                    320: { slidesPerView: 1 },
                    640: { slidesPerView: 2 },
                    1024: { slidesPerView: 4 }
                }
            });
        });
        </script>
        <?php
        return ob_get_clean();
    }

    public function maybe_render_shop_flash_sale() {
        if ( is_shop() || is_product_category() ) {
            echo $this->render_flash_sale();
        }
    }

    public function inject_flashsale_js() {
        if ( ! is_front_page() ) return;

        $flashsale_html = $this->render_flash_sale();
        if ( ! $flashsale_html ) return;

        echo $flashsale_html;
    }

    public function countdown_script() {
        ?>
        <style>
            .scwc-countdown {
                background: #e11d48;
                color: #fff;
                font-size: 13px;
                font-weight: bold;
                padding: 5px 10px;
                border-radius: 4px;
                display: inline-block;
            }
        </style>
        <script>
        document.addEventListener("DOMContentLoaded", function(){
            const countdowns = document.querySelectorAll(".scwc-countdown");
            countdowns.forEach(function(countdown){
                const endTime = new Date(countdown.getAttribute("data-time")).getTime();
                const timer = setInterval(function(){
                    let now = new Date().getTime();
                    let distance = endTime - now;

                    if(distance < 0){
                        clearInterval(timer);
                        countdown.innerHTML = "⏰ Hết hạn!";
                        return;
                    }

                    let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    countdown.innerHTML = "⏰ Còn: " + days + " ngày " + hours + "h " + minutes + "m " + seconds + "s";
                }, 1000);
            });
        });
        </script>
        <?php
    }
}

new Flash_Sale_Global_Countdown_Carousel();   
