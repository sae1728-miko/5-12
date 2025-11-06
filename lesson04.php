<?php
class person {
    protected $name;
    protected $age;

    public function __construct($name,$age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce() {
        echo "私は{$this->name}です。年齢は{$this->age}歳です。\n";
    }
}

class Teacher extends Person {
    private $subject;

    public function __construct($name, $age, $subject) {
        parent::__construct($name, $age);
        $this->subject = $subject;
    }

    public function introduce() {
        echo "私は{$this->name}です。{$this->subject}を教えています。\n";
    }
}

class Student extends Person {
    private $studentId;

    public function __construct($namem, $age, $studentId) {
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }

    public function introduce() {
        echo "私は{$this->name}です。学生IDは{$this->studentId}です。\n";
    }
}

$teacher = new Teacher("佐藤", 35, "数学");
$student = new Student("田中", 20, "S12345");

$teacher->introduce();
$student->introduce();
?>