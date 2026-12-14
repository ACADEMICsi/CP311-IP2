<?php 
require_once __DIR__ . '/Student.php';

class PostgraduateStudent extends Student {
     
    private $researchArea; 

    public function __construct($regNo, $fullName, $email, $programme, $researchArea) {

    parent::__construct($regNo, $fullName, $email, $programme);
    $this->researchArea=$researchArea;
    } 

    public function getResearchArea() {
        return $this->researchArea;
    } 

    public function getStudentType() {
        return 'postgraduate';
    } 
    public function displayStudentDetails() {
        return parent::displayStudentDetails() . " | Postgrad (research {$this->researchArea})";
    }
}
