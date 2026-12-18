# Register IP geolocation as a Yii 2 application component

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=yii2-geolocation-application-components)

Configure IPFly in Yii 2, read the visitor country through a named component and diagnose empty results separately from component registration errors.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Yii Geolocation | [Source](yii-geo/) | [ZIP](../../downloads/ipfly-yii-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#yii-geo) |
| Yii Security | [Source](yii-security/) | [ZIP](../../downloads/ipfly-yii-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#yii-security) |

A Yii application has a public events calendar and a private account review screen. The calendar needs a country suggestion. The review screen may need proxy indicators. Two named components let each controller request only the data its page uses.

## Register the services in the web configuration

Use Yii 2.x with PHP 8.2+ and cURL. Copy `IpflyGeo.php` and `IpflySecurity.php` into `components/`. The example assumes the standard `app` namespace. Adjust both class references if your application uses another namespace.

Add these entries inside the existing `components` array in `config/web.php`. Preserve the current database, request and other component definitions.

~~~
'ipflyGeo' => \app\components\IpflyGeo::class,
'ipflySecurity' => \app\components\IpflySecurity::class,
~~~

Provide `IPFLY_TOKEN` in the web process environment. A successful console check only tells you what that shell can read.

## Suggest the calendar without saving a preference

~~~php
$ip = Yii::$app->request->userIP;
$geo = Yii::$app->ipflyGeo->lookup($ip);
$country = $geo['country_code2'] ?? null;
$calendar = $country === 'DE' ? 'germany' : 'global';
~~~

Use the suggestion only while the user has no selected calendar. A German network can serve people interested in events anywhere. Keep regional fragments outside a shared cache unless the result varies correctly.

## Tell configuration errors from empty data

If Yii cannot find `ipflyGeo`, check the component ID, namespace and web configuration file first. If the call succeeds but returns an empty array, check the PHP environment, trusted proxies and whether the test address is public.

In your private review action, read `Yii::$app->ipflySecurity->lookup($ip)` using that request’s address. Preserve a missing `is_proxy` as `null`. Compare a missing field with a fixture that explicitly contains `false` so the UI can distinguish “unknown” from “no proxy reported.”

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/yii2-geolocation-application-components.json)
