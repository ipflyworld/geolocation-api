<?php
// SPDX-License-Identifier: GPL-2.0-or-later
namespace IPFly\Plugin\System\Ipfly\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

final class CountryRules extends CMSPlugin implements SubscriberInterface {
    public static function getSubscribedEvents(): array {
        return ['onAfterInitialise' => 'applyRule'];
    }

    private function validPath(string $path): bool {
        return (bool) preg_match('~^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]*$~D', $path);
    }

    public function applyRule(): void {
        $app = $this->getApplication();
        if (!$app->isClient('site') || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') return;
        $action = $this->params->get('action', 'off');
        $source = trim((string) $this->params->get('source', ''));
        $target = trim((string) $this->params->get('target', ''));
        if (!in_array($action, ['redirect', 'block'], true) || !$this->validPath($source)) return;
        if (explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0] !== $source) return;
        if ($action === 'redirect' && (!$this->validPath($target) ||
            strcasecmp(rtrim($source, '/'), rtrim($target, '/')) === 0)) return;

        $codes = array_map('trim', explode(',', strtoupper((string) $this->params->get('countries', ''))));
        foreach ($codes as $code) {
            if (!preg_match('/^[A-Z]{2}$/D', $code)) return;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $token = trim((string) getenv('IPFLY_TOKEN'));
        if (!$token || !function_exists('curl_init') || headers_sent() ||
            !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return;

        $url = 'https://ipfly.world/api?' . http_build_query([
            'token' => $token, 'ip' => $ip, 'fields' => 'country_code2',
        ]);
        $curl = curl_init($url);
        if (!$curl) return;
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 1, CURLOPT_TIMEOUT => 2,
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($status !== 200 || !is_string($body)) return;
        $country = json_decode($body, true)['country_code2'] ?? null;
        if (!in_array($country, $codes, true)) return;

        header('Cache-Control: private, no-store');
        if ($action === 'redirect') {
            header('Location: ' . $target, true, 302);
        } else {
            http_response_code(403);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'This page is unavailable in your region.';
        }
        $app->close();
    }
}
