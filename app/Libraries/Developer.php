<?php
namespace App\Libraries;

class Developer extends Person
{
    private string $course;
    private string $section;
    private array $skills;

    public function __construct(string $name, string $bio, string $image, string $course, string $section, array $skills)
    {
        parent::__construct($name, $bio, $image);
        $this->course = $course; $this->section = $section; $this->skills = $skills;
    }
    public function getCourse(): string { return $this->course; }
    public function getSection(): string { return $this->section; }
    public function getSkills(): array { return $this->skills; }
    public function setSkills(array $skills): void { $this->skills = $skills; }
    public function introduce(): string { return 'I am ' . $this->getName() . ', a ' . $this->course . ' student.'; }
}
