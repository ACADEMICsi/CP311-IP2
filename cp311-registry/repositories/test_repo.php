<?php 

require_once __DIR__ . '/StudentRepository.php';
require_once __DIR__ . '/../config/Database.php';

$db= new Database();
$repo = new StudentRepository($db->connect());

//two students
$s1 = new Undergraduate('T23-101', 'Neema Kweka', 'neema@udom.ac.tz', 'BSc Software Engineering', 4);
$s1->enrollCourse('CP 311');
$s1->enrollCourse('CS 312');

$s2 = new PostgraduateStudent('PG25-202', 'Baraka Mushi', 'baraka@udom.ac.tz', 'MSc Information Systems', 'Cloud Security');
$s2->enrollCourse('IS 604'); 

$repo->save($s1);
$repo->save($s2);
echo "Saved 2 Students to the database<br>\n";

$records = $repo->getAll();
foreach($records as $item) {
    $studentObject = $item['student'];
    echo "DB ID #{$item['id']}: " . $studentObject->displayStudentDetails() . "<br>\n";
}
