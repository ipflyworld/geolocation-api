# IPFly IPv4 Converter for Microsoft Excel

Task pane · 1.0.0

Turn dotted IPv4 addresses into unsigned decimal numbers or reverse the conversion. Mix both formats in one selection and keep the original sheet intact.

## Setup

Load the manifest in Excel and select up to 1,000 rows in one column.

    192.0.2.1 ↔ 3221225985

Conversion runs inside Excel without sending cell values to IPFly.

Use Excel with ExcelApi 1.9 or later and permission to sideload add-ins. In Excel on the web, open Add-ins, choose More Add-ins and upload manifest.xml if your organization allows it. Otherwise ask your administrator to deploy the manifest.

The manifest loads a hosted pane from https://ipfly.world/assets/office/ and Microsoft's Office.js runtime. An internet connection is required to load it. Source files are included for inspection. Read/write access lets the pane read your selection when clicked and create a separate result sheet. Try a test workbook first. Exclude column headers from the selection.

[Excel sideloading guide](https://learn.microsoft.com/en-us/office/dev/add-ins/testing/sideload-office-add-ins-for-testing)

Use plain dotted decimal with no leading zeros or whole numbers from 0 through 4294967295. Format input as text to prevent automatic date conversion.

## Data and limits

No API key is needed to run this tool. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
