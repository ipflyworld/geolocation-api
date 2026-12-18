<?php
// Shared by the independently installable IPFly WordPress plugins, version 1.
namespace IPFly\WP1;
defined('ABSPATH') || exit;

final class Suite {
    private static $modules = [];
    private static $memo = [];

    public static function add($slug, $title, $help, $fields = []) {
        self::$modules[$slug] = compact('title','help','fields');
    }

    public static function get($key) {
        if ($key === 'token' && defined('IPFLY_TOKEN')) return trim((string) IPFLY_TOKEN);
        $options = get_option('ipfly_wp1', []);
        return (string) ($options[$key] ?? '');
    }

    public static function save($input) {
        $saved = (array) get_option('ipfly_wp1', []);
        if (!is_array($input) || !current_user_can('manage_options')) return $saved;
        if (!defined('IPFLY_TOKEN')) {
            if (!empty($input['clear_key'])) unset($saved['token']);
            elseif (isset($input['token']) && is_string($input['token']) && trim($input['token']) !== '') {
                $saved['token'] = trim($input['token']);
            }
        }
        foreach (self::$modules as $module) {
            foreach ($module['fields'] as $key => [$type]) {
                $value = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
                if ($type === 'check') $saved[$key] = $value === '1' ? '1' : '';
                elseif ($type === 'lines') $saved[$key] = sanitize_textarea_field($value);
                else $saved[$key] = sanitize_text_field($value);
            }
        }
        if (!empty($input['clear_history']) || (isset($saved['track']) && !$saved['track'])) {
            delete_option('ipfly_recent_v1');
        }
        return $saved;
    }

    public static function settings() {
        if (!current_user_can('manage_options')) return;
        $tracking = isset(self::$modules['visitor-map']) || isset(self::$modules['live-visitors']);
        echo '<div class="wrap"><h1>IPFly · WordPress plugins</h1>';
        settings_errors('ipfly_wp1');
        echo '<form method="post" action="options.php">';
        settings_fields('ipfly_wp1_group');
        if (count(self::$modules) > 1 || !isset(self::$modules['world-clock'])) {
            echo '<h2>Geolocation API</h2><p>Lookups send the visitor IP to <a href="https://ipfly.world/privacy">IPFly</a> and use your plan quota. Keep personalized pages out of shared caches. Use a dedicated key and redact outbound URLs in server logs.</p>';
            if (defined('IPFLY_TOKEN')) {
                echo '<p>API key managed by IPFLY_TOKEN in wp-config.php</p>';
            } else {
                echo '<label>API key <input type="password" autocomplete="new-password" class="regular-text" name="ipfly_wp1[token]" placeholder="' . (self::get('token') ? 'Saved · leave blank to keep' : 'Paste your IPFly API key') . '"></label> ';
                echo '<label><input type="checkbox" name="ipfly_wp1[clear_key]" value="1"> Remove saved key</label>';
                echo '<p class="description">Stored in WordPress options. Alternatively define IPFLY_TOKEN in wp-config.php. <a href="https://ipfly.world/billing/">Get a key</a></p>';
            }
        }
        $seen = [];
        foreach (self::$modules as $module) {
            echo '<hr><h2>'.esc_html($module['title']).'</h2><p>'.esc_html($module['help']).'</p>';
            foreach ($module['fields'] as $key => [$type,$label,$hint]) {
                if (isset($seen[$key])) continue;
                $seen[$key] = true;
                $name = 'ipfly_wp1['.esc_attr($key).']';
                $value = self::get($key);
                echo '<p><label>';
                if ($type === 'check') {
                    echo '<input type="checkbox" name="'.$name.'" value="1" '.checked($value,'1',false).'> '.esc_html($label);
                } else {
                    echo esc_html($label).'<br>';
                    if ($type === 'lines') echo '<textarea class="large-text code" rows="4" name="'.$name.'">'.esc_textarea($value).'</textarea>';
                    else echo '<input class="regular-text" type="text" name="'.$name.'" value="'.esc_attr($value).'">';
                }
                echo '</label><br><span class="description">'.esc_html($hint).'</span></p>';
            }
        }
        if ($tracking) echo '<label><input type="checkbox" name="ipfly_wp1[clear_history]" value="1"> Clear stored visitor history on save</label>';
        submit_button();
        echo '</form>';
        if ($tracking && self::get('track')) {
            foreach (['live-visitors'=>'ipfly_live','visitor-map'=>'ipfly_map'] as $slug=>$shortcode) {
                if (isset(self::$modules[$slug])) echo do_shortcode('['.$shortcode.']');
            }
        }
        echo '</div>';
    }

    public static function normalPage() {
        return !is_admin() && !wp_doing_ajax() && !wp_doing_cron() && !is_feed() && !is_preview()
            && !is_404() && !is_trackback() && !defined('REST_REQUEST')
            && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET';
    }

    public static function ip() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        return filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) ?: '';
    }

    public static function locate() {
        $token = self::get('token');
        $ip = self::ip();
        if (!$ip || !$token || !apply_filters('ipfly_allow_lookup', true)) return [];
        $hash = hash_hmac('sha256',$ip,wp_salt('auth').$token);
        $key = 'ipfly_loc_'.$hash;
        if (isset(self::$memo[$key])) return self::$memo[$key];
        $cached = get_transient($key);
        if (is_array($cached)) return self::$memo[$key] = $cached;
        $fields = ['country_code2','country_name','state_prov','city','latitude','longitude','time_zone.name'];
        $query = http_build_query(['token'=>$token,'ip'=>$ip,'fields'=>implode(',',$fields)],'', '&',PHP_QUERY_RFC3986);
        $geo = [];
        try {
            $response = wp_remote_get('https://ipfly.world/api?'.$query, [
                'timeout'=>3,'redirection'=>0,'limit_response_size'=>65536,
            ]);
            if (wp_remote_retrieve_response_code($response) === 200) {
                $data = json_decode(wp_remote_retrieve_body($response),true);
                $cc = $data['country_code2'] ?? null;
                if (is_string($cc) && preg_match('/^[A-Z]{2}$/D',$cc)) {
                    foreach ($fields as $field) {
                        $value = $field === 'time_zone.name' ? ($data['time_zone']['name'] ?? '') : ($data[$field] ?? '');
                        $geo[$field] = is_scalar($value) ? sanitize_text_field((string)$value) : '';
                    }
                }
            }
        } catch (\Exception $e) {
            // The error may contain the outbound URL, including the token.
        }
        set_transient($key, $geo, $geo ? 30 * MINUTE_IN_SECONDS : 60);
        return self::$memo[$key] = $geo;
    }

    public static function countries($list) {
        $codes = array_map('trim',explode(',',strtoupper((string)$list)));
        foreach ($codes as $c) if (!preg_match('/^[A-Z]{2}$/D',$c)) return [];
        return $codes;
    }

    public static function personalized() {
        if (!is_admin() && !headers_sent()) nocache_headers();
    }
}

add_action('admin_init',static function () {
    register_setting('ipfly_wp1_group', 'ipfly_wp1', ['type'=>'array','sanitize_callback'=>[Suite::class, 'save']]);
});
add_action('admin_menu',static function () {
    add_options_page('IPFly','IPFly','manage_options','ipfly-wp',[Suite::class, 'settings']);
});
