# Administrator part

Pages: registration, login, dashboard, users, departments, categories, audit logs, settings, invite admin.

- `auth.php`: session, CSRF token, page guard and the dashboard of each role
- `Model/`: database queries
- `Controller/`: form checks, AJAX and uploads
- `View/`: pages
- `uploads/`: photos, icons and the logo, blocked from direct access

A new administrator needs a referral code from Invite Admin. Registration without a code creates a citizen.
Closing registration or turning on maintenance mode in Settings also works in the citizen part.
