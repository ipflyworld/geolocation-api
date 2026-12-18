# Show a regional message in Flask and Jinja using one lookup

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=flask-geolocation-jinja-request-context)

Add IPFly to a Flask application factory, read location from g in a view and verify that one request’s suggestion never leaks into the next.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Flask Geolocation | [Source](flask-geo/) | [ZIP](../../downloads/ipfly-flask-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#flask-geo) |
| Flask Security | [Source](flask-security/) | [ZIP](../../downloads/ipfly-flask-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#flask-security) |

A course catalog has an optional banner for learners in India. On some visits the country will be missing. The page must still render, and the next visitor should never inherit the previous country. Flask’s request context gives the banner a natural lifetime.

## Install in the application factory

The extensions target Flask 3.x and Python 3.13+. Put `ipfly_geo.py` and `ipfly_security.py` beside the application module. Set `IPFLY_TOKEN` for the worker process. Register the modules before returning the app from your factory.

~~~python
from flask import Flask, g, render_template
import ipfly_geo
import ipfly_security

def create_app():
    app = Flask(__name__)
    ipfly_geo.install(app, paths=["/courses"])
    ipfly_security.install(app, paths=["/courses/review"])

    @app.get("/courses")
    def courses():
        country = g.ipfly_geo.get("country_code2")
        return render_template("courses.html", show_india=country == "IN")

    return app
~~~

## Keep the template simple

In `templates/courses.html`, show an optional link to a regional schedule. The full course directory remains available to every visitor.

~~~
{% if show_india %}
  <a href="/schedules/india">See class times for India</a>
{% endif %}
~~~

Both modules can share a lookup on overlapping paths. In a private review view, read `g.ipfly_security.get("is_proxy")` and handle missing values explicitly. The public banner only needs a boolean.

## Check isolation between requests

Run two separate test requests. Supply an Indian country code on the first and an empty dictionary on the second. Verify that the second response omits the banner. Then test a route outside `/courses` and confirm it consumes no lookup.

If the wrong banner persists, look for a module-level variable or a full-page cache serving the first response. A shared template fragment containing the link also needs a cache key that distinguishes its two states.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/flask-geolocation-jinja-request-context.json)
