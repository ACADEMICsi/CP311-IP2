<?php 

class Student implements Enrollable {
    private $studentId, $fullName, $email, $programme,$yearOfStudy,$courses=[]; 
   
    public function __construct( $fullName, $email, $programme,$yearOfStudy)
     {
     // $this->studentId = $studentId;
      $this->fullName = $fullName;
      $this->email = $email;
      $this->programme = $programme;
      $this->yearOfStudy = $yearOfStudy;
      
    } 

    public function getFullName() { 
        return $this->fullName; 
    } 

    public function getEmail() { 
        return $this->email;
}   
       public function getProgramme() { 
        return $this->programme;

} 

public function getYearOfStudy() { 
    return $this->yearOfStudy;
}
//setters 
     public function setFullName($fullName) {
        $this->fullName = $fullName;
     } 

     public function setEmail($email) { 
        $this->email = $email;
     } 

     public function setProgramme($programme) { 
        $this->programme = $programme;
     } 
     public function setYearOfStudy($yearOfStudy) { 
        $this->yearOfStudy = $yearOfStudy;
     } 

     public function displayStudentDetails() {
        echo " Student Name : " . $this->fullName  . " Student Email " . $this->email . "\n<br>"; 
     } 
 

     public function enrollCourse($courseCode) {

       if (in_array($courseCode,$this->courses,true)) {
        echo "You Already register this course";
       }  
       else {
        $this->courses =(string) $courseCode;
        echo "Course Registered successfully";
       }
             
     }

} 


