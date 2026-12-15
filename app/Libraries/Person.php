<?php
namespace App\Libraries;

class Person
{
    private string $name;
    private string $bio;
    private string $image;

    public function __construct(string $name, string $bio, string $image)
    {
        $this->setName($name); $this->setBio($bio); $this->setImage($image);
    }
    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = trim($name); }
    public function getBio(): string { return $this->bio; }
    public function setBio(string $bio): void { $this->bio = trim($bio); }
    public function getImage(): string { return $this->image; }
    public function setImage(string $image): void { $this->image = trim($image); }
    public function introduce(): string { return 'Hello, I am ' . $this->name . '.'; }
}
