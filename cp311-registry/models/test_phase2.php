<?php 
require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/Undergraduate.php';
require_once __DIR__ . "/Postgraduate.php";


function displayStudent(Student $student) {
    echo $student->displayStudentDetails() . "<br>\n";
} 

$undergraduate = new Undergraduate("T23-001", "Aisha Juma","asha@udom.ac.tz","BSc software Engineering", 4);
$undergraduate->enrollCourse('CP 311');
$undergraduate->enrollCourse('CP 311');
$undergraduate->enrollCourse('TN 316');


$postgraduate = new PostgraduateStudent('PG25-009', 'Musa Ali', 'musa@udom.ac.tz', 'MSc Computer Science', 'Artificial Intelligence');
$postgraduate->enrollcourse('CS 601'); 

displayStudent($undergraduate);
displayStudent($postgraduate); 
