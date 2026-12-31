<?php
class Login {
    public static $userTypes = ["Citizen", "Officer", "Field Worker", "Administrator"];
    public static $otherLogins = [
        "Officer" => "../../officer/View/officer-login.php",
        "Field Worker" => "../../worker/View/auth/login.php",
        "Administrator" => "../../admin/View/login.php"
    ];
    public static $otherRegistrations = [
        "Officer" => "../../officer/View/officer-register.php",
        "Field Worker" => "../../worker/View/auth/register.php",
        "Administrator" => "../../admin/View/register.php"
    ];

    public $userType;
    public $name;

    public function __construct($userType, $name) {
        $this->userType = $userType;
        $this->name = $name;
    }
}
