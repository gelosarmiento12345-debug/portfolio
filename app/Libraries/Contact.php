<?php
namespace App\Libraries;

class Contact
{
    private string $name; private string $email; private string $subject; private string $message;
    public function __construct(string $name, string $email, string $subject, string $message)
    { $this->name=trim($name); $this->email=trim($email); $this->subject=trim($subject); $this->message=trim($message); }
    public function validate(): array
    {
        $errors=[];
        if ($this->name==='') $errors['name']='Please enter your full name.';
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) $errors['email']='Please enter a valid email address.';
        if ($this->subject==='') $errors['subject']='Please enter a subject.';
        if ($this->message==='') $errors['message']='Please enter a message.';
        return $errors;
    }
}
