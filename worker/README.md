# Field Worker part

Pages: registration, login, dashboard, assigned tasks, task details, update task, task history.

- `auth.php`: session, CSRF token and the worker page guard
- `Model/`: database queries for workers and tasks
- `Controller/auth/`: login, registration and logout
- `Controller/field_worker/`: task update, AJAX search and protected photos
- `View/`: pages

A task is a report that an officer assigned to the worker. T101 in this part is R101 in the officer part.
Tables used: `users`, `workers`, `departments`, `reports`, `report_updates`. Photos are saved in `uploads/reports/` of the main folder.
