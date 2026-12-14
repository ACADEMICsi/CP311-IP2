<?php 

require_once "Student.php";

class UndergraduateStudent extends Student {
    private $academicYears; 

    public function __construct($fullName, $email, $programme, $yearOfStudy, $academicYears) {
        parent::__construct($fullName, $email, $programme, $yearOfStudy);
        $this->academicYears = $academicYears; 
    } 

    public function getAcademicYears() { 
        return $this->academicYears;
}  

public function setAcademicYears($academicYears) { 
    $this->academicYears = $academicYears;

} 

    public function displayStudentDetails() { 
       parent::displayStudentDetails();
       echo "Academic years  " . $this->academicYears;
    }

} 