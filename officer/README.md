# Department Officer part

Pages: registration, login, dashboard, review reports, report details, assign worker, verify resolution, department reports.

- `auth.php`: session, CSRF token and the officer page guard
- `Model/`: database queries for officers and reports
- `Controller/`: form checks, JSON API (`reports_api.php`) and protected photos
- `View/`: pages
- `uploads/idcards/`: office ID cards, blocked from direct access

Tables used: `users`, `officers`, `departments`, `categories`, `reports`, `report_updates`.
