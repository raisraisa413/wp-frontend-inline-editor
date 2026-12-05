<?php
/**
 * Admin Settings for Live Frontend Text Editor
 */

if (!defined('ABSPATH')) exit;

class WFIE_Admin_Settings {

    const OPTION_NAME = 'wfie_settings';

    public static function init() {
        add_action('admin_menu', [__CLASS__, 'add_settings_page']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
    }

    public static function get_options() {
        $defaults = [
            'enabled_post_types' => ['page', 'post'],
            'title_selector'     => 'h1.entry-title, h1.page-title, .entry-title, h1:first-of-type',
            'content_selector'   => '.ppb-article-body, .bk-page-wrapper, .entry-content, .post-content, main article, main, .bk-content-wrap',
            'min_capability'     => 'edit_posts',
        ];
        return wp_parse_args(get_option(self::OPTION_NAME, []), $defaults);
    }

    public static function add_settings_page() {
        add_options_page(
            'Pengaturan Frontend Text Editor',
            'Frontend Text Editor',
            'manage_options',
            'wfie-settings',
            [__CLASS__, 'render_settings_page']
        );

        // Integrasi otomatis ke menu Portal PPB FIP jika plugin BK Connect Core aktif
        global $menu;
        $has_ppb_hub = false;
        if (is_array($menu)) {
            foreach ($menu as $item) {
                if (!empty($item[2]) && $item[2] === 'ppb-portal-hub') {
                    $has_ppb_hub = true;
                    break;
                }
            }
        }
        if ($has_ppb_hub || function_exists('ppb_register_portal_hub_menu')) {
            add_submenu_page(
                'ppb-portal-hub',
                'Pengaturan Live Frontend Text Editor',
                '✏️ Live Frontend Editor',
                'manage_options',
                'wfie-settings',
                [__CLASS__, 'render_settings_page']
            );
        }
    }

    public static function register_settings() {
        register_setting('wfie_settings_group', self::OPTION_NAME, [
            'sanitize_callback' => [__CLASS__, 'sanitize_settings'],
        ]);
    }

    public static function sanitize_settings($input) {
        $clean = [];
        $clean['enabled_post_types'] = !empty($input['enabled_post_types']) && is_array($input['enabled_post_types'])
            ? array_map('sanitize_key', $input['enabled_post_types'])
            : ['page', 'post'];
        $clean['title_selector']   = sanitize_text_field($input['title_selector'] ?? '');
        $clean['content_selector'] = sanitize_text_field($input['content_selector'] ?? '');
        $clean['min_capability']   = sanitize_text_field($input['min_capability'] ?? 'edit_posts');
        return $clean;
    }

    public static function render_settings_page() {
        $options = self::get_options();
        $post_types = get_post_types(['public' => true], 'objects');
        $def_title_sel   = 'h1.entry-title, h1.page-title, .entry-title, h1:first-of-type';
        $def_content_sel = '.ppb-article-body, .bk-page-wrapper, .entry-content, .post-content, main article, main, .bk-content-wrap';
        ?>
        <style id="wfie-sc-fallback-css">
            .wfie-sc-wrap { --shadcn-primary:#0D3B22; --shadcn-card:#ffffff; --shadcn-foreground:#09090b; --shadcn-muted:#f4f4f5; --shadcn-muted-foreground:#71717a; --shadcn-border:#e4e4e7; --shadcn-input:#e4e4e7; --shadcn-radius:10px; --shadcn-radius-sm:6px; --shadcn-shadow-sm:0 1px 2px 0 rgba(0,0,0,0.05); width:100%; max-width:var(--shadcn-container-max, 1280px); margin:16px auto 28px; box-sizing:border-box; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; color:var(--shadcn-foreground); }
            .wfie-sc-wrap .ppb-sc-page-header { background:var(--shadcn-card); border:1px solid var(--shadcn-border); border-radius:var(--shadcn-radius); padding:20px 24px; margin-bottom:18px; box-shadow:var(--shadcn-shadow-sm); display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-start; gap:14px; }
            .wfie-sc-wrap .ppb-sc-page-kicker { display:inline-flex; align-items:center; gap:6px; background:var(--shadcn-muted); color:var(--shadcn-primary); border:1px solid var(--shadcn-border); border-radius:9999px; padding:2px 10px; font-size:11px; font-weight:600; margin-bottom:8px; }
            .wfie-sc-wrap .ppb-sc-page-title { margin:0 0 6px; color:var(--shadcn-foreground); font-size:22px; font-weight:700; line-height:1.25; letter-spacing:-0.02em; }
            .wfie-sc-wrap .ppb-sc-page-desc { margin:0; color:var(--shadcn-muted-foreground); font-size:13px; line-height:1.5; }
            .wfie-sc-wrap .ppb-sc-card { background:var(--shadcn-card); border:1px solid var(--shadcn-border); border-radius:var(--shadcn-radius); overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.04); }
            .wfie-sc-wrap .ppb-sc-card-header { padding:18px 22px; border-bottom:1px solid var(--shadcn-border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
            .wfie-sc-wrap .ppb-sc-card-title { margin:0 0 4px; font-size:16px; font-weight:700; }
            .wfie-sc-wrap .ppb-sc-card-desc { margin:0; font-size:12.5px; color:var(--shadcn-muted-foreground); }
            .wfie-sc-wrap .ppb-sc-card-body { padding:20px 22px; display:flex; flex-direction:column; gap:16px; }
            .wfie-sc-wrap .ppb-sc-card-footer { padding:14px 22px; border-top:1px solid var(--shadcn-border); background:var(--shadcn-muted); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
            .wfie-sc-wrap .ppb-sc-field { display:flex; flex-direction:column; gap:6px; }
            .wfie-sc-wrap .ppb-sc-field-label { font-size:12.5px; font-weight:700; color:var(--shadcn-foreground); }
            .wfie-sc-wrap .ppb-sc-field-desc { margin:0; font-size:12px; color:var(--shadcn-muted-foreground); }
            .wfie-sc-wrap .ppb-sc-input { width:100%; border:1px solid var(--shadcn-input); border-radius:var(--shadcn-radius-sm); padding:8px 11px; font-size:13px; background:#fff; box-sizing:border-box; }
            .wfie-sc-wrap .ppb-sc-mono { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:12.5px; }
            .wfie-sc-wrap .ppb-sc-divider { height:1px; background:var(--shadcn-border); margin:4px 0; }
            .wfie-sc-wrap .ppb-sc-chip-grid { display:flex; flex-wrap:wrap; gap:8px; }
            .wfie-sc-wrap .ppb-sc-chip { display:inline-flex; align-items:center; gap:7px; padding:7px 12px; border:1px solid var(--shadcn-border); border-radius:8px; background:#fafafa; font-size:12.5px; font-weight:600; cursor:pointer; }
            .wfie-sc-wrap .ppb-sc-chip input:checked + span { color:var(--shadcn-primary); font-weight:700; }
            .wfie-sc-wrap .ppb-sc-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; border-radius:var(--shadcn-radius-sm); font-size:13px; font-weight:600; padding:8px 16px; cursor:pointer; border:1px solid transparent; }
            .wfie-sc-wrap .ppb-sc-btn-primary { background:#0D3B22; color:#fff; border-color:#0D3B22; }
            .wfie-sc-wrap .ppb-sc-btn-outline { background:#fff; color:var(--shadcn-foreground); border-color:var(--shadcn-border); }
        </style>
        <div class="wrap ppb-sc-wrap wfie-sc-wrap">
            <div class="ppb-sc-page-header">
                <div>
                    <span class="ppb-sc-page-kicker">WP Frontend Inline Editor</span>
                    <h1 class="ppb-sc-page-title">✏️ Pengaturan Live Frontend Text Editor</h1>
                    <p class="ppb-sc-page-desc">Konfigurasikan tipe konten dan target selector CSS yang dapat diedit langsung di tampilan depan situs.</p>
                </div>
            </div>

            <form method="post" action="options.php" class="ppb-sc-card">
                <?php settings_fields('wfie_settings_group'); ?>
                <div class="ppb-sc-card-header">
                    <div>
                        <h2 class="ppb-sc-card-title">Target Post Type &amp; DOM Selector</h2>
                        <p class="ppb-sc-card-desc">Gunakan CSS selector yang cocok dengan struktur tema aktif agar tombol edit muncul akurat.</p>
                    </div>
                    <button type="button" id="wfie-reset-selectors-btn" class="ppb-sc-btn ppb-sc-btn-outline">↺ Reset Default Selector</button>
                </div>

                <div class="ppb-sc-card-body">
                    <div class="ppb-sc-field">
                        <label class="ppb-sc-field-label">Tipe Konten yang Diaktifkan</label>
                        <div class="ppb-sc-chip-grid">
                            <?php foreach ($post_types as $pt) : ?>
                                <label class="ppb-sc-chip">
                                    <input type="checkbox" name="<?php echo self::OPTION_NAME; ?>[enabled_post_types][]" value="<?php echo esc_attr($pt->name); ?>" <?php checked(in_array($pt->name, $options['enabled_post_types'])); ?>>
                                    <span><?php echo esc_html($pt->label); ?> <code class="ppb-sc-mono">(<?php echo esc_html($pt->name); ?>)</code></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="ppb-sc-field-desc">Pilih jenis postingan yang tombol "Mode Edit Frontend"-nya akan aktif.</p>
                    </div>

                    <div class="ppb-sc-divider"></div>

                    <div class="ppb-sc-field">
                        <label class="ppb-sc-field-label" for="title_selector">CSS Selector Judul Halaman</label>
                        <input type="text" id="title_selector" name="<?php echo self::OPTION_NAME; ?>[title_selector]" value="<?php echo esc_attr($options['title_selector']); ?>" class="ppb-sc-input ppb-sc-mono" data-wfie-default="<?php echo esc_attr($def_title_sel); ?>">
                        <p class="ppb-sc-field-desc">Selector CSS untuk menemukan judul artikel/halaman. Default: <code class="ppb-sc-mono"><?php echo esc_html($def_title_sel); ?></code></p>
                    </div>

                    <div class="ppb-sc-field">
                        <label class="ppb-sc-field-label" for="content_selector">CSS Selector Konten Utama</label>
                        <input type="text" id="content_selector" name="<?php echo self::OPTION_NAME; ?>[content_selector]" value="<?php echo esc_attr($options['content_selector']); ?>" class="ppb-sc-input ppb-sc-mono" data-wfie-default="<?php echo esc_attr($def_content_sel); ?>">
                        <p class="ppb-sc-field-desc">Selector CSS untuk menemukan area konten artikel. Default: <code class="ppb-sc-mono"><?php echo esc_html($def_content_sel); ?></code></p>
                    </div>
                </div>

                <div class="ppb-sc-card-footer">
                    <span class="ppb-sc-field-desc">Tersimpan pada opsi <code class="ppb-sc-mono"><?php echo esc_html(self::OPTION_NAME); ?></code>.</span>
                    <button type="submit" name="submit" id="submit" class="ppb-sc-btn ppb-sc-btn-primary">💾 Simpan Pengaturan</button>
                </div>
            </form>
        </div>
        <script>
        (function(){
            var btn = document.getElementById('wfie-reset-selectors-btn');
            if (!btn) return;
            btn.addEventListener('click', function(){
                var t = document.getElementById('title_selector');
                var c = document.getElementById('content_selector');
                if (t && t.getAttribute('data-wfie-default')) t.value = t.getAttribute('data-wfie-default');
                if (c && c.getAttribute('data-wfie-default')) c.value = c.getAttribute('data-wfie-default');
            });
        })();
        </script>
        <?php
    }
}
