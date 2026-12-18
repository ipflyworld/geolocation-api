# Reuse an IP lookup across a Rails controller and its views

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=rails-request-scoped-ip-geolocation)

Use IPFly’s Ruby on Rails services to suggest a regional edition, reuse request data and keep optional network signals out of shared fragments.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Ruby on Rails Geolocation | [Source](rails-geo/) | [ZIP](../../downloads/ipfly-rails-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#rails-geo) |
| Ruby on Rails Security | [Source](rails-security/) | [ZIP](../../downloads/ipfly-rails-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#rails-security) |

A news site shows an edition suggestion in the masthead and a regional newsletter link below each story. If the two components choose their edition independently, they can disagree or spend quota twice. Calculate the edition once in the controller.

## Add the services to Rails

The Ruby packages target Rails 7+ and Ruby 3.1+ with Net::HTTP, IPAddr, JSON and OpenSSL. Copy `app/services/ipfly_geo.rb` into your application. Add `app/services/ipfly_security.rb` for actions that require network indicators.

Set `IPFLY_TOKEN` in the server environment and restart the application. Rails autoloads the service classes from their filenames.

## Pass a small result to the view

In the controller action, prefer an edition the reader has explicitly selected. Only request a location if that choice is absent.

~~~ruby
@edition = session[:edition]
unless %w[global canada].include?(@edition)
  geo = IpflyGeo.for_request(request)
  @edition = geo["country_code2"] == "CA" ? "canada" : "global"
end
~~~

The service stores its result in `request.env` during this request. If another component calls `IpflyGeo.for_request(request)` it can reuse the result. The next request has its own state.

## Choose a fragment cache key

If the newsletter block only varies between two editions, use the edition in its fragment key. Do not cache a full location response or a raw address with the article. Check the two variants using the same article ID.

A private support action can read `IpflySecurity.for_request(request)["is_vpn"]` separately. Keep `nil` distinct from `false`. A security lookup serves a different purpose and can use additional quota.

## Test the next request

Render the masthead and newsletter together with a Canadian fixture. Then load the same story with an empty location result and no saved preference. Expect both components to use the global edition. If just one changes, inspect its fragment cache before changing the IP service.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/rails-request-scoped-ip-geolocation.json)
