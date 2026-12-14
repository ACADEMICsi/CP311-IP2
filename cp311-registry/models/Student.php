<?php 

require_once __DIR__ . '/Enrollable.php';

class Student implements Enrollable {
  
    private $regNo;
    private $fullName;
    private $email;
    private $programme;
    private $courses = [];


    public function __construct($regNo, $fullName, $email, $programme) {
        $this->regNo = $regNo;
        $this->fullName = $fullName;
        $this->email =  $email;
        $this->programme = $programme;
    } 


    //Getters
    public function getRegNo() { return $this->regNo; } 
    public function getFullName() {return $this->fullName; }
    public function getEmail() { return $this->email; }
    public function getProgramme() { return $this->programme; }
    public function getCourses() { return $this->courses;} 

    //Setters with validation
    public function setEmail($email) {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address: " . $email);
        } 
        $this->email = $email;
    }  

    //overrindg the required method
    public function enrollCourse($courseCode) {

    $courseCode = strtoupper(trim($courseCode));
    if (in_array($courseCode, $this->courses)) {
        return false;
    } 

    $this->courses[] = $courseCode;
    return true;
    } 

    public function getStudentType() {
        return 'student';
    } 

    //base method to ovveride on children
    public function displayStudentDetails() {
        $courseList = empty($this->courses) ? 'None' : implode(',', $this->courses);
        return "[{$this->regNo}] {$this->fullName} ({$this->programme}) - Courses: {$courseList}";
    }



}