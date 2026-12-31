# Citizen part

Pages: registration, login, dashboard, create report, my reports, feedbacks.

- `Controller/`: every page opens here; it checks the form and shows the View
- `Model/`: database queries, session, location lists and JSON helper
- `View/`: pages
- `assets/`: one CSS and one JavaScript file for each page, and `ajax.js`

JSON controllers: `location.php`, `reports-data1.php`, `feedbacks-data1.php`.
Tables used: `users`, `citizens`, `categories`, `reports`, `report_updates`, `settings`. Only a hash of the NID is saved.
