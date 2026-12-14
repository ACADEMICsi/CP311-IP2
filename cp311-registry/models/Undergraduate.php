<?php 

require_once __DIR__  . "/Student.php"; 

class Undergraduate extends Student {

  private $yearOfStudy;

  public function __construct($regNo, $fullName, $email, $programme, $yearOfStudy) {
    parent::__construct($regNo,$fullName, $email, $programme);
    $this->yearOfStudy = $yearOfStudy; 
    
  } 

  public function getYearOfStudy() {
    return $this->yearOfStudy;
  } 

  public function getStudentType() {
    return 'undergraduate';
  } 

  public function displayStudentDetails() {
    return parent::displayStudentDetails() . " | Undergrad (year {$this->yearOfStudy})";
  }
}