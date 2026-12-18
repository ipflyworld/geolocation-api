# IPFly IP Geolocation for Microsoft Excel

Task pane · 1.0.0

Select up to 25 addresses in one column. Create a new worksheet with city, region, country, coordinates, time zone, currency and network details. Repeated addresses share one lookup per run.

## Setup

Upload the manifest through your Excel add-in manager, then open the task pane.

    manifest.xml → IPFly IP Geolocation

Enter your own key and select only public IP addresses you have permission to look up.

Use Excel with ExcelApi 1.9 or later and permission to sideload add-ins. In Excel on the web, open Add-ins, choose More Add-ins and upload manifest.xml if your organization allows it. Otherwise ask your administrator to deploy the manifest.

The manifest loads a hosted pane from https://ipfly.world/assets/office/ and Microsoft's Office.js runtime. An internet connection is required to load it. Source files are included for inspection. Read/write access lets the pane read your selection when clicked and create a separate result sheet. Try a test workbook first. Exclude column headers from the selection.

[Excel sideloading guide](https://learn.microsoft.com/en-us/office/dev/add-ins/testing/sideload-office-add-ins-for-testing)

The pane sends your key only to IPFly and does not save it. Missing plan fields are blank. Close the pane when finished.

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
