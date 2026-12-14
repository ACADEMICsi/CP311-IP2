<?php 

require_once "UndergraduateStudent.php";
require_once "PostgraduateStudent.php";
function displayStudent(Student $student) { 

$student->displayStudentDetails();  

} 

$student1 = new UndergraduateStudent("Jane Doe", "janedoe@example.com", "BSC-SWE","3", "4");
$student2 = new PostgraduateStudent("John Doe", "johndoe@example.com", "Computer Science","1","AI"); 

displayStudent($student1);
echo "\n";
displayStudent($student2); 

echo "\n";
if($student1 instanceof Student) {
    echo "It is True";
} 

else {
    echo "It is false";
}