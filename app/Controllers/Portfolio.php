<?php
namespace App\Controllers;

use App\Libraries\Contact;
use App\Libraries\Developer;
use App\Libraries\Project;
use CodeIgniter\HTTP\RedirectResponse;

class Portfolio extends BaseController
{
    private function members(): array
    {
        return [
            'angelo' => new Developer('Angelo M. Sarmiento', 'I am a BSIS student interested in web development, programming, and building useful digital solutions while continuously improving my technical, problem-solving, and leadership skills. A motivated learner and student leader committed to personal growth and innovation.', 'assets/portfolio/angelo/profile.jpg', 'BSIS', '3-B', ['PHP','HTML','CSS','JavaScript','Bootstrap','MySQL (basic)']),
            'jhaisylyn' => new Developer('Jhaisylyn Joy Badillo', 'I am a BSIS student who enjoys creativity, technology, and learning new skills. I love exploring new ideas, creating organized digital experiences, and improving my abilities in design and technology. I am a motivated and creative individual who values growth, collaboration, and continuous learning.', 'assets/portfolio/jhaisylyn/profile.jpg', 'BSIS', '3-B', ['HTML','CSS','JavaScript','Bootstrap','UI Design','Documentation']),
        ];
    }

    private function projectItems(): array
    {
        return [
            new Project('Stockify – Inventory & Sales System', 'A proposed web-based system for managing inventory, sales, and fabrication workflow for a hardware and construction supply business.', ['PHP','MySQL','HTML','CSS','JavaScript'], 'assets/portfolio/project-placeholder.svg'),
            new Project('School Room Management System', 'A learning project concept for viewing room availability and managing room reservations.', ['PHP','Bootstrap','MySQL'], 'assets/portfolio/project-placeholder.svg'),
            new Project('Personal Portfolio Website', 'A responsive portfolio website showcasing the members, skills, and group projects.', ['PHP','Bootstrap 5','JavaScript'], 'assets/portfolio/project-placeholder.svg'),
        ];
    }

    public function index(): string
    {
        return view('portfolio/home', ['title'=>'Home & About', 'member'=>$this->members()['angelo'], 'activeMember'=>'angelo']);
    }
    public function member(string $slug)
    {
        $members=$this->members();
        if (!isset($members[$slug])) return $this->response->setStatusCode(404)->setBody('Portfolio member not found.');
        return view('portfolio/member_fragment', ['member'=>$members[$slug], 'activeMember'=>$slug]);
    }
    public function projects(): string
    { return view('portfolio/projects', ['title'=>'Projects', 'projects'=>$this->projectItems()]); }
    public function contact(): string
    { return view('portfolio/contact', ['title'=>'Contact']); }
    public function contactSubmit()
    {
        $contact=new Contact((string)$this->request->getPost('name'), (string)$this->request->getPost('email'), (string)$this->request->getPost('subject'), (string)$this->request->getPost('message'));
        $errors=$contact->validate();
        if ($errors) return $this->response->setStatusCode(422)->setJSON(['success'=>false,'errors'=>$errors,'message'=>'Please correct the highlighted fields.']);
        return $this->response->setJSON(['success'=>true,'message'=>'Validation successful. This demo does not send or store your message.']);
    }
    public function school(): string
    { return view('portfolio/school', ['title'=>'Our School']); }
    public function developerInfo(): string
    { return view('portfolio/developer_info', ['title'=>'Developer Info', 'members'=>$this->members()]); }
}
