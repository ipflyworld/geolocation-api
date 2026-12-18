<?php
namespace IPFly\WP1;
defined('ABSPATH') || exit;

final class Traffic {
    private const OPTION = 'ipfly_recent_v1';

    public static function add($slug,$title,$shortcode,$file) {
        Suite::add($slug,$title,"Use [$shortcode] in a Shortcode block. The admin preview works with public display off.",[
            'track'=>['check','Enable shared visitor history','Record up to 100 recent locations of signed-out readers. Disabling clears history for both plugins.'],
            'publish_'.$shortcode=>['check','Show '.$title.' publicly','Makes approximate locations and times available to everyone. Enable only with appropriate permission.'],
        ]);
        add_shortcode($shortcode, static function () use ($shortcode,$file) {
            $preview = is_admin() && current_user_can('manage_options') && ($GLOBALS['pagenow'] ?? '') === 'options-general.php' && ($_GET['page'] ?? '') === 'ipfly-wp';
            if (!Suite::get('track') || (!$preview && !Suite::get('publish_'.$shortcode))) return '';
            Suite::personalized();
            $live = $shortcode === 'ipfly_live';
            $rows = self::rows($live);
            $attr = '';
            if ($live && !$preview) {
                wp_enqueue_script('ipfly-live',plugins_url('live.js',$file),[], '1.0.0', true);
                $attr = ' data-ipfly-live="'.esc_url(rest_url('ipfly/v1/live')).'"';
            }
            $html = '<section'.$attr.'><h3>'.($live ? 'Visitors in the last five minutes' : 'Recent visitor locations').'</h3>';
            if (!$live) {
                $html .= '<div aria-hidden="true" style="position:relative;aspect-ratio:2;background:#11161d url('.esc_url(plugins_url('world.svg',$file)).') center / contain no-repeat">';
                foreach ($rows as $row) {
                    if (!isset($row['x'])) continue;
                    $html .= '<span style="position:absolute;width:8px;height:8px;transform:translate(-50%,-50%);border-radius:50%;background:#44eeb6;box-shadow:0 0 0 3px #44eeb63b;left:'.$row['x'].'%;top:'.$row['y'].'%"></span>';
                }
                $html .= '</div>';
            }
            $html .= '<div style="overflow:auto"><table style="width:100%"><thead><tr><th>Location</th><th>Last visit (site time)</th></tr></thead><tbody>';
            foreach ($rows as $row) $html .= '<tr><td>'.esc_html($row['place']).'</td><td>'.esc_html($row['time']).'</td></tr>';
            if (!$rows) $html .= '<tr><td colspan="2">No recent visits</td></tr>';
            return $html.'</tbody></table></div></section>';
        });
        if ($shortcode === 'ipfly_live') {
            add_action('rest_api_init', static function () {
                register_rest_route('ipfly/v1','/live',[
                    'methods'=>'GET',
                    'permission_callback'=>static fn()=>Suite::get('track') && Suite::get('publish_ipfly_live'),
                    'callback'=>static fn()=>new \WP_REST_Response(self::rows(true),200,['Cache-Control'=>'private, no-store']),
                ]);
            });
        }
    }

    public static function record() {
        if (!Suite::get('track') || !Suite::normalPage() || !is_singular() || is_user_logged_in()
            || ($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1'
            || !Suite::ip() || !apply_filters('ipfly_allow_lookup',true)) return;
        $key = hash_hmac('sha256',Suite::ip(),wp_salt('secure_auth'));
        $history = (array)get_option(self::OPTION,[]);
        if (($history[$key]['at'] ?? 0) > time()-60) return;
        $geo = Suite::locate();
        if (!$geo) return;
        $place = implode(', ',array_unique(array_filter([$geo['city'],$geo['state_prov'],$geo['country_name'] ?: $geo['country_code2']])));
        $row = ['place'=>$place,'at'=>time()];
        if (is_numeric($geo['latitude']) && is_numeric($geo['longitude']) && abs($geo['latitude'])<=90 && abs($geo['longitude'])<=180) {
            $row['x'] = round((180 + round($geo['longitude'],1))/3.6,2);
            $row['y'] = round((90 - round($geo['latitude'],1))/1.8,2);
        }
        update_option(self::OPTION,array_slice([$key=>$row]+$history,0,100,true),false);
    }

    private static function rows($live) {
        $rows = [];
        foreach ((array)get_option(self::OPTION,[]) as $row) {
            if ($live && $row['at'] < time()-300) continue;
            $public = ['place'=>$row['place'],'time'=>wp_date('M j, H:i',$row['at'])];
            if (!$live && isset($row['x'])) $public += ['x'=>(float)$row['x'],'y'=>(float)$row['y']];
            $rows[] = $public;
        }
        return $rows;
    }
}
add_action('template_redirect',[Traffic::class,'record'],20);
