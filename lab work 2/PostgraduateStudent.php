<?php 

class PostgraduateStudent extends Student { 

private $researchArea; 

public function __construct($fullName, $email, $programme, $yearOfStudy,$researchArea) { 
   parent::__construct($fullName, $email, $programme,$yearOfStudy); 
   $this->researchArea = $researchArea;
}  

public function getResearchArea() { 
    return $this->researchArea;
} 
public function setResearchArea($researchArea) { 
    $this->researchArea = $researchArea;
} 
    public function displayStudentDetails() { 
       parent::displayStudentDetails();
       echo "Academic years  " . $this->researchArea;
    }

}