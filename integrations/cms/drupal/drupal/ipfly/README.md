# IPFly Visitor Country for Drupal 10 and 11

1. Extract ipfly into web/modules/custom (or modules/custom under the Drupal root).
2. Create a dedicated IPFly key at https://ipfly.world/billing/ and set IPFLY_TOKEN in the PHP environment. In sites/default/settings.php add
   $settings['ipfly_token'] = getenv('IPFLY_TOKEN');
3. Enable IPFly Visitor Country under Extend and rebuild caches. No database import is needed.
4. Inject ipfly.country into your controller or custom module. In a procedural hook use
   $country = \Drupal::service('ipfly.country')->code();
   $region = $country === 'CA' ? 'canada' : 'global';

The service makes one request on first use in a Drupal request. It returns NULL for private addresses, missing configuration, or failed lookups. Use a generic fallback. Render personalized content only in an uncached response or a correctly varied placeholder. Test with two distinct public networks. If using a proxy, configure Drupal's trusted proxy settings first.

Only use this service where your site may send a visitor IP to IPFly. API plan limits apply. Redact outbound request URLs from logs. See https://ipfly.world/privacy and https://ipfly.world/documentation.

License GPL-2.0-or-later. https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
