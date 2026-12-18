<?php
// SPDX-License-Identifier: GPL-2.0-or-later
namespace Drupal\ipfly;

use Drupal\Core\Site\Settings;
use GuzzleHttp\ClientInterface;
use Symfony\Component\HttpFoundation\RequestStack;

final class VisitorCountry {
  public function __construct(
    private RequestStack $requests,
    private ClientInterface $http,
  ) {}

  /** ISO alpha-2 country, or NULL when the lookup is unavailable. */
  public function code(): ?string {
    $request = $this->requests->getMainRequest();
    $token = Settings::get('ipfly_token');
    if (!$request || !is_string($token) || trim($token) === '') {
      return NULL;
    }
    $ip = $request->getClientIp();
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
      return NULL;
    }
    // Cache failures too. Never reuse a country between requests.
    $cache = '_ipfly_country';
    if (!$request->attributes->has($cache)) {
      $code = NULL;
      try {
        $response = $this->http->request('GET', 'https://ipfly.world/api', [
          'query' => ['ip' => $ip, 'token' => trim($token), 'fields' => 'country_code2'],
          'timeout' => 2, 'connect_timeout' => 1, 'allow_redirects' => FALSE, 'http_errors' => FALSE,
        ]);
        if ($response->getStatusCode() === 200) {
          $country = json_decode((string) $response->getBody(), TRUE)['country_code2'] ?? NULL;
          if (is_string($country) && preg_match('/^[A-Z]{2}$/D', $country)) {
            $code = $country;
          }
        }
      }
      catch (\Exception) {
        // HTTP exceptions can contain a credentialed URL. Fall back quietly.
      }
      $request->attributes->set($cache, $code);
    }
    return $request->attributes->get($cache);
  }
}
