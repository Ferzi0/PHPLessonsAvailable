<?php

require("./vendor/autoload.php");

use \App\Student;
use \App\Tutor;
use \App\Person;

$person = new Person();

$student1 = new Student("Владимир", 18, [3, 2, 4, 6, 5]);
$student1->setAge(122);
print($student1->getAge());
$student1->live();

//print($student1->name);
//print($student1->age);
//print_r($student1->marks);
//$student1->addMark(5)->addMark(4)->addMark(4);
//print_r($student1->marks);
//print($student1->addMark(3)->addMark(3)->avgMarks());
//print($student1->study());

//$tutor = new Tutor("Олеся", 20, [4,5], "П-11");
//print($tutor->group);
//$tutor->study();

?>