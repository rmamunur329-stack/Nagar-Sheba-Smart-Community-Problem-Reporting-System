<?php
class ReportFilter {
    public static $statuses = ["All", "Pending", "In Progress", "Resolved", "Rejected"];

    public $status;
    public $search;

    public function __construct($status, $search) {
        $this->status = $status;
        $this->search = $search;
    }
}
