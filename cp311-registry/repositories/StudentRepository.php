<?php 

require_once __DIR__ . '/../models/Postgraduate.php';
require_once __DIR__ . '/../models/Undergraduate.php';

class StudentRepository {

  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  } 


  //save
  public function save(Student $student) {

      $sql = "INSERT INTO students  
              (reg_no, full_name, email, programme, student_type, year_of_study, research_area, courses)
              VALUES (:reg_no, :full_name, :email, :programme, :student_type, :year_of_study, :research_area, :courses)";

      $stmt  = $this->pdo->prepare($sql);


      //checking the objects
      $yearOfStudy = null;
      $researchArea = null;

      if($student instanceof Undergraduate) {
        $yearOfStudy = $student->getYearOfStudy();
      } 
      elseif($student instanceof PostgraduateStudent) {
        $researchArea = $student->getResearchArea();
      } 

      //convert the course arrays to simple string.
      $coursesString = implode(',', $student->getCourses());

      $stmt->execute([
        ':reg_no'=>$student->getRegNo(),
        ':full_name'=>$student->getFullName(),
        ':email'=> $student->getEmail(),
        ':programme'=>$student->getProgramme(),
        ':student_type'=>$student->getStudentType(),
        ':year_of_study'=>$yearOfStudy,
        ':courses' =>$coursesString,
        ':research_area'=>$researchArea,
      ]);
  } 

  //Reading
  public function getAll() {
    $stmt = $this->pdo->query("SELECT * FROM students ORDER BY  id DESC");
    $rows = $stmt->fetchAll();

    $students = [];

    foreach($rows as $row) {
        if($row['student_type'] === 'undergraduate') {
            $student = new Undergraduate(
                $row['reg_no'],
                $row['full_name'],
                $row['email'],
                $row['programme'],
                $row['year_of_study']
            );
        } 

        else {
            $student = new PostgraduateStudent(
                    $row['reg_no'],
                    $row['full_name'],
                    $row['email'],
                    $row['programme'],
                    $row['research_area']
                );
        } 
         
        // Re-enroll saved courses back onto the object
            if (!empty($row['courses'])) {
                $courseList = explode(',', $row['courses']);
                foreach ($courseList as $code) {
                    $student->enrollCourse($code);
                }
            }

            // Store both the DB id and the rebuilt Student object
            $students[] = [
                'id'      => $row['id'],
                'student' => $student
            ];
        

    } 

    return $students;
  } 


  //delete 
  public function delete($id) {

  $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = ?");
  $stmt->execute([$id]);
  }
}