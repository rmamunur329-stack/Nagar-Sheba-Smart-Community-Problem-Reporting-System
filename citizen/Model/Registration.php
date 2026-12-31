<?php
class Registration {
    public $name;
    public $division;
    public $district;
    public $upazila;
    public $userType;

    public function __construct($name, $division, $district, $upazila, $userType) {
        $this->name = $name;
        $this->division = $division;
        $this->district = $district;
        $this->upazila = $upazila;
        $this->userType = $userType;
    }
}
