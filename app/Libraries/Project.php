<?php
namespace App\Libraries;

class Project
{
    private string $title; private string $description; private array $technologies; private string $image;
    public function __construct(string $title, string $description, array $technologies, string $image)
    { $this->title=$title; $this->description=$description; $this->technologies=$technologies; $this->image=$image; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getTechnologies(): array { return $this->technologies; }
    public function getImage(): string { return $this->image; }
}
