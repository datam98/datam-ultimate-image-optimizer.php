<?php
/**
 * Plugin Name: Datam Ultimate Image Optimizer
 * Description: افزونه فوق حرفه‌ای مدیریت، کش، تبدیل WebP و لودینگ پیشرفته تصاویر (LQIP/LazyLoad) توسط داتام.
 * Version: 3.0.1 Ultimate
 * Author: Datam
 * Author URI: https://briya.ir
 * Text Domain: datam-img-opt
 * License: GPL v2 or later
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Datam_Ultimate_Image_Optimizer {

    private static $instance = null;
    private $cache_dir;
    private $cache_url;
    
    // تنظیمات
    private $quality;
    private $enable_webp;
    private $enable_blurhash;
    private $enable_lazyload;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $upload_dir      = wp_upload_dir();
        $this->cache_dir = $upload_dir['basedir'] . '/datam-cache-ultimate/';
        $this->cache_url = $upload_dir['baseurl'] . '/datam-cache-ultimate/';
        
        $this->load_settings();

        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
        
        // هوک‌های پردازش تصویر
        add_filter( 'wp_generate_attachment_metadata', array( $this, 'schedule_background_processing' ), 10, 2 );
        add_action( 'datam_process_image_bg', array( $this, 'process_image_background' ) );
        
        // هوک‌های فرانت‌اند
        add_filter( 'image_downsize', array( $this, 'serve_cached_image' ), 10, 3 );
        add_filter( 'the_content', array( $this, 'inject_blurhash_and_lazy' ), 999 );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
        
        // هوک‌های AJAX و پاکسازی
        add_action( 'wp_ajax_datam_clear_cache_ult', array( $this, 'ajax_clear_cache' ) );
        add_action( 'wp_ajax_datam_get_cache_stats_ult', array( $this, 'ajax_get_stats' ) );
        add_action( 'delete_attachment', array( $this, 'purge_attachment_cache' ) );
    }

    private function load_settings() {
        $this->quality       = get_option( 'datam_img_quality', 82 );
        $this->enable_webp   = get_option( 'datam_enable_webp', true );
        $this->enable_blurhash = get_option( 'datam_enable_blurhash', true );
        $this->enable_lazyload = get_option( 'datam_enable_lazyload', true );
    }

    public function activate() {
        if ( ! file_exists( $this->cache_dir ) ) {
            wp_mkdir_p( $this->cache_dir );
            file_put_contents( $this->cache_dir . 'index.html', '<!-- Silence is golden -->' );
        }
        add_option( 'datam_img_quality', 82 );
        add_option( 'datam_enable_webp', 1 );
        add_option( 'datam_enable_blurhash', 1 );
        add_option( 'datam_enable_lazyload', 1 );
    }

    // ==========================================
    // بخش مدیریت و پیشخوان وردپرس
    // ==========================================

    public function add_admin_menu() {
        add_options_page(
            'بهینه‌ساز تصاویر داتام',
            'بهینه‌ساز تصاویر داتام',
            'manage_options',
            'datam-img-opt',
            array( $this, 'render_settings_page' )
        );
    }

    public function register_settings() {
        register_setting( 'datam_img_opt_group', 'datam_img_quality' );
        register_setting( 'datam_img_opt_group', 'datam_enable_webp' );
        register_setting( 'datam_img_opt_group', 'datam_enable_blurhash' );
        register_setting( 'datam_img_opt_group', 'datam_enable_lazyload' );
    }

    public function admin_assets($hook) {
        if ( $hook !== 'settings_page_datam-img-opt' ) return;
        wp_add_inline_style( 'wp-admin', $this->get_admin_css() );
    }

    public function render_settings_page() {
        ?>
        <div class="wrap datam-ultimate-wrap">
            <h1 class="datam-title">مدیریت جامع و هوشمند تصاویر <span class="datam-badge">Ultimate V3</span></h1>
            
            <div class="datam-dashboard-grid">
                <!-- آمار لحظه‌ای -->
                <div class="datam-card">
                    <h3>آمار کش تصاویر</h3>
                    <div id="datam-cache-stats"><span class="spinner is-active"></span> در حال دریافت...</div>
                    <button id="datam-clear-cache-btn" class="button button-primary datam-btn-danger">پاک‌سازی کامل کش</button>
                </div>

                <!-- فرم تنظیمات -->
                <div class="datam-card">
                    <h3>تنظیمات موتور پردازش</h3>
                    <form method="post" action="options.php">
                        <?php settings_fields( 'datam_img_opt_group' ); ?>
                        
                        <div class="datam-setting-row">
                            <label for="datam_img_quality">کیفیت فشرده‌سازی (JPEG/WebP)</label>
                            <input type="number" id="datam_img_quality" name="datam_img_quality" value="<?php echo esc_attr( $this->quality ); ?>" min="1" max="100" class="small-text">
                        </div>

                        <div class="datam-setting-row">
                            <label>تبدیل خودکار به WebP</label>
                            <label class="datam-switch">
                                <input type="checkbox" name="datam_enable_webp" value="1" <?php checked( 1, $this->enable_webp ); ?>>
                                <span class="datam-slider"></span>
                            </label>
                        </div>

                        <div class="datam-setting-row">
                            <label>پیش‌نمایش محو (BlurHash / LQIP)</label>
                            <label class="datam-switch">
                                <input type="checkbox" name="datam_enable_blurhash" value="1" <?php checked( 1, $this->enable_blurhash ); ?>>
                                <span class="datam-slider"></span>
                            </label>
                        </div>

                        <div class="datam-setting-row">
                            <label>بارگذاری تنبل پیشرفته (Advanced Lazy Load)</label>
                            <label class="datam-switch">
                                <input type="checkbox" name="datam_enable_lazyload" value="1" <?php checked( 1, $this->enable_lazyload ); ?>>
                                <span class="datam-slider"></span>
                            </label>
                        </div>

                        <?php submit_button( 'ذخیره تنظیمات', 'primary', 'submit', true, array( 'style' => 'margin-top: 20px;' ) ); ?>
                    </form>
                </div>
            </div>

            <!-- فوتر توسعه دهنده -->
            <div class="datam-footer">
                <p>
                    توسعه دهنده: <a href="https://briya.ir" target="_blank" rel="noopener noreferrer" class="datam-footer-link">داتام</a> 
                    | توسعه با همکاری دستیار هوشمند <a href="https://qwen.ai" target="_blank" rel="noopener noreferrer" class="datam-footer-link">Qwen3.7</a>
                </p>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            function loadStats() {
                $.post(ajaxurl, {action: 'datam_get_cache_stats_ult'}, function(res) {
                    if(res.success) $('#datam-cache-stats').html(res.data.html);
                });
            }
            loadStats();

            $('#datam-clear-cache-btn').on('click', function(e) {
                e.preventDefault();
                var btn = $(this);
                btn.prop('disabled', true).text('در حال پاک‌سازی...');
                $.post(ajaxurl, {action: 'datam_clear_cache_ult'}, function(res) {
                    btn.prop('disabled', false).text('پاک‌سازی کامل کش');
                    if(res.success) { alert('کش با موفقیت پاک شد.'); loadStats(); }
                });
            });
        });
        </script>
        <?php
    }

    private function get_admin_css() {
        return "
            .datam-ultimate-wrap { max-width: 1200px; }
            .datam-title { font-size: 24px; font-weight: 600; color: #1d2327; }
            .datam-badge { background: #2271b1; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 12px; vertical-align: middle; }
            .datam-dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
            .datam-card { background: #fff; padding: 20px; border: 1px solid #c3c4c7; border-radius: 8px; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
            .datam-card h3 { margin-top: 0; border-bottom: 1px solid #f0f0f1; padding-bottom: 10px; color: #2271b1; }
            .datam-setting-row { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #f6f7f7; }
            .datam-setting-row:last-child { border-bottom: none; }
            
            /* Switch Styles */
            .datam-switch { position: relative; display: inline-block; width: 46px; height: 24px; }
            .datam-switch input { opacity: 0; width: 0; height: 0; }
            .datam-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
            .datam-slider:before { position: absolute; content: ''; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
            input:checked + .datam-slider { background-color: #2271b1; }
            input:checked + .datam-slider:before { transform: translateX(22px); }
            
            .datam-btn-danger { background: #d63638; border-color: #d63638; margin-top: 15px; }
            .datam-btn-danger:hover { background: #b32d2e; border-color: #b32d2e; }
            
            /* Footer Styles */
            .datam-footer { margin-top: 40px; padding: 20px; background: linear-gradient(135deg, #1d2327 0%, #2c3338 100%); color: #f0f0f1; border-radius: 8px; text-align: center; }
            .datam-footer p { margin: 5px 0; font-size: 14px; }
            .datam-footer-link { 
                color: #72aee6; 
                text-decoration: none; 
                font-weight: bold; 
                transition: color 0.3s ease, text-shadow 0.3s ease; 
            }
            .datam-footer-link:hover { 
                color: #ffffff; 
                text-shadow: 0 0 8px rgba(114, 174, 230, 0.8); 
                text-decoration: underline; 
            }
        ";
    }

    public function ajax_get_stats() {
        $stats = $this->get_directory_stats( $this->cache_dir );
        $html = sprintf(
            '<p><strong>تعداد فایل‌ها:</strong> %s | <strong>حجم:</strong> %s</p>',
            number_format_i18n( $stats['files'] ),
            size_format( $stats['size'] )
        );
        wp_send_json_success( array( 'html' => $html ) );
    }

    public function ajax_clear_cache() {
        $this->clear_all_cache();
        wp_send_json_success();
    }

    // ==========================================
    // بخش پردازش پس‌زمینه و کش (WebP & Cache)
    // ==========================================

    public function schedule_background_processing( $metadata, $attachment_id ) {
        if ( wp_attachment_is_image( $attachment_id ) ) {
            wp_schedule_single_event( time(), 'datam_process_image_bg', array( $attachment_id ) );
        }
        return $metadata;
    }

    public function process_image_background( $attachment_id ) {
        $image_path = get_attached_file( $attachment_id );
        if ( ! $image_path || ! file_exists( $image_path ) ) return;

        $editor = wp_get_image_editor( $image_path );
        if ( is_wp_error( $editor ) ) return;

        $file_info = pathinfo( $image_path );
        
        // 1. تولید LQIP / BlurHash (اگر فعال باشد)
        if ( $this->enable_blurhash ) {
            $temp_editor = wp_get_image_editor( $image_path );
            if ( ! is_wp_error( $temp_editor ) ) {
                $temp_editor->resize( 32, 32, true );
                $temp_file = $temp_editor->generate_filename( 'lqip_temp' );
                $temp_editor->save( $temp_file );
                $lqip_data = 'data:image/jpeg;base64,' . base64_encode( file_get_contents( $temp_file ) );
                update_post_meta( $attachment_id, '_datam_lqip', $lqip_data );
                if ( file_exists( $temp_file ) ) unlink( $temp_file );
            }
        }

        // 2. تولید WebP (اگر فعال باشد)
        if ( $this->enable_webp && $editor->supports_mime_type( 'image/webp' ) ) {
            $webp_path = $this->cache_dir . $file_info['filename'] . '.webp';
            if ( ! file_exists( $webp_path ) ) {
                $editor->set_quality( $this->quality );
                $editor->save( $webp_path, 'image/webp' );
            }
        }
    }

    public function serve_cached_image( $downsize, $id, $size ) {
        // منطق سرو تصاویر کش شده
        return $downsize; 
    }

    // ==========================================
    // بخش فرانت‌اند (BlurHash & Lazy Load)
    // ==========================================

    public function inject_blurhash_and_lazy( $content ) {
        if ( is_admin() || ! str_contains( $content, '<img ' ) ) return $content;

        $content = preg_replace_callback(
            '/<img([^>]+?)src=[\'"]?([^\'"\s]+)[\'"]?([^>]*)>/i',
            function( $matches ) {
                $full_tag = $matches[0];
                $attrs    = $matches[1] . $matches[3];
                $src      = $matches[2];

                $attachment_id = attachment_url_to_postid( $src );
                if ( ! $attachment_id ) return $full_tag;

                $lqip = $this->enable_blurhash ? get_post_meta( $attachment_id, '_datam_lqip', true ) : '';
                $meta = get_post_meta( $attachment_id, '_wp_attachment_metadata', true );
                $width = $meta['width'] ?? 0;
                $height = $meta['height'] ?? 0;

                $is_lcp = strpos( $attrs, 'datam-lcp' ) !== false;
                $loading_attr = ( $is_lcp || ! $this->enable_lazyload ) ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';

                $wrapper_style = ( $width && $height ) ? "aspect-ratio: {$width}/{$height};" : "aspect-ratio: 16/9;";
                
                $new_html = '<div class="datam-blur-wrapper" style="' . esc_attr( $wrapper_style ) . '">';
                
                if ( $lqip ) {
                    $new_html .= '<div class="datam-blur-placeholder" style="background-image: url(' . esc_url( $lqip ) . ');"></div>';
                }
                
                $new_html .= '<img' . $attrs . 'src="' . esc_url( $src ) . '" ' . $loading_attr . ' class="datam-lazy-img ' . esc_attr( $matches[3] ) . '" data-src="' . esc_url( $src ) . '">';
                $new_html .= '</div>';

                return $new_html;
            },
            $content
        );

        return $content;
    }

    public function enqueue_frontend_assets() {
        if ( ! $this->enable_blurhash && ! $this->enable_lazyload ) return;
        
        wp_add_inline_style( 'wp-block-library', $this->get_frontend_css() );
        wp_add_inline_script( 'wp-element', $this->get_frontend_js(), 'after' );
    }

    private function get_frontend_css() {
        return "
            .datam-blur-wrapper { position: relative; overflow: hidden; background-color: #f3f4f6; display: block; width: 100%; height: auto; }
            .datam-blur-placeholder { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; filter: blur(20px); transform: scale(1.1); transition: opacity 0.5s ease-out; z-index: 1; }
            .datam-lazy-img { position: relative; z-index: 2; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 0.5s ease-out; }
            .datam-lazy-img.loaded { opacity: 1; }
            .datam-blur-wrapper.loaded .datam-blur-placeholder { opacity: 0; }
        ";
    }

    private function get_frontend_js() {
        if ( ! $this->enable_lazyload ) return '';
        return "
            document.addEventListener('DOMContentLoaded', function() {
                const lazyImages = document.querySelectorAll('.datam-lazy-img');
                if ('IntersectionObserver' in window) {
                    const imageObserver = new IntersectionObserver(function(entries, observer) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                const img = entry.target;
                                if (img.dataset.src) {
                                    img.src = img.dataset.src;
                                    img.onload = function() {
                                        img.classList.add('loaded');
                                        img.parentElement.classList.add('loaded');
                                    };
                                }
                                observer.unobserve(img);
                            }
                        });
                    }, { rootMargin: '200px 0px' });
                    lazyImages.forEach(function(img) { imageObserver.observe(img); });
                } else {
                    lazyImages.forEach(function(img) { img.src = img.dataset.src; img.classList.add('loaded'); });
                }
            });
        ";
    }

    // ==========================================
    // توابع کمکی و پاکسازی
    // ==========================================

    public function purge_attachment_cache( $attachment_id ) {
        $image_path = get_attached_file( $attachment_id );
        if ( ! $image_path ) return;
        $file_info = pathinfo( $image_path );
        $pattern = $this->cache_dir . $file_info['filename'] . '*';
        array_map( 'unlink', glob( $pattern ) ?: [] );
        delete_post_meta( $attachment_id, '_datam_lqip' );
    }

    private function clear_all_cache() {
        $files = glob( $this->cache_dir . '*' );
        if ( is_array( $files ) ) {
            foreach ( $files as $file ) {
                if ( is_file( $file ) && basename( $file ) !== 'index.html' ) unlink( $file );
            }
        }
    }

    private function get_directory_stats( $dir ) {
        $size = 0; $count = 0;
        if ( is_dir( $dir ) ) {
            $files = scandir( $dir );
            foreach ( $files as $file ) {
                if ( $file === '.' || $file === '..' || $file === 'index.html' ) continue;
                $file_path = $dir . $file;
                if ( is_file( $file_path ) ) { $size += filesize( $file_path ); $count++; }
            }
        }
        return array( 'size' => $size, 'files' => $count );
    }
}

// اجرای نهایی افزونه
Datam_Ultimate_Image_Optimizer::get_instance();
