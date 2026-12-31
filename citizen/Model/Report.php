<?php
require_once __DIR__ . "/Json.php";
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Input.php";

class Report {
    public $reportType;
    public $location;
    public $details;

    public function __construct($reportType, $location, $details) {
        $this->reportType = $reportType;
        $this->location = $location;
        $this->details = $details;
    }

    public static function types() {
        return array_column(Database::select(
            "SELECT categories.name FROM categories
             JOIN departments ON departments.id = categories.department_id
             WHERE categories.status = 'active' AND departments.status = 'active'
             ORDER BY categories.id"
        ), "name");
    }

    public function save($citizenId) {
        $title = preg_replace('/\s+/u', " ", $this->details);
        if (Input::length($title) > 60) {
            $title = Input::cut($title, 57) . "...";
        }
        return Database::insert(
            "INSERT INTO reports
             (citizen_id, category_id, department_id, title, location, description, created_at)
             SELECT ?, id, department_id, ?, ?, ?, ? FROM categories WHERE name = ?",
            "isssss", [
                $citizenId, $title, $this->location, $this->details,
                date("Y-m-d"), $this->reportType
            ]
        );
    }

    public static function countOf($citizenId) {
        $rows = Database::select(
            "SELECT COUNT(*) AS total FROM reports WHERE citizen_id = ?", "i", [$citizenId]
        );
        return (int) $rows[0]["total"];
    }

    public static function allOf($citizenId) {
        return Database::select(
            "SELECT reports.id, categories.name AS type, reports.description AS details,
             reports.created_at AS date,
             CASE WHEN reports.status IN ('pending', 'info_needed') THEN 'Pending'
                  WHEN reports.status = 'resolved' THEN 'Resolved'
                  WHEN reports.status = 'rejected' THEN 'Rejected'
                  ELSE 'In Progress' END AS status
             FROM reports JOIN categories ON categories.id = reports.category_id
             WHERE reports.citizen_id = ? ORDER BY reports.id",
            "i", [$citizenId]
        );
    }

    public static function feedbackOf($citizenId) {
        return Database::select(
            "SELECT categories.name AS type, users.name AS officer,
             report_updates.created_at AS date,
             CONCAT('Report R', reports.id, ' - ',
                 CASE report_updates.status
                     WHEN 'info_needed' THEN 'More information needed'
                     WHEN 'in_progress' THEN 'In progress'
                     ELSE CONCAT(UPPER(LEFT(report_updates.status, 1)), SUBSTRING(report_updates.status, 2))
                 END,
                 CASE WHEN report_updates.status = 'assigned' THEN ': A field worker will visit the place.'
                      WHEN report_updates.note = '' THEN '.'
                      ELSE CONCAT(': ', report_updates.note)
                 END) AS message
             FROM report_updates
             JOIN reports ON reports.id = report_updates.report_id
             JOIN categories ON categories.id = reports.category_id
             JOIN users ON users.id = report_updates.user_id
             WHERE reports.citizen_id = ? AND users.role = 'officer'
             ORDER BY report_updates.id DESC",
            "i", [$citizenId]
        );
    }
}
