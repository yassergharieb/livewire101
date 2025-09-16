<?php

namespace App\Livewire;

use App\Models\Student;
use Livewire\Attributes\Validate;
use Livewire\Component;

class StudentForm extends Component
{
    #[Validate('required|string|min:2')]
    public string $name = '';

    #[Validate('required|email|unique:students,email')]
    public string $email = '';

    public ?string $phone = null;
    public ?string $address = null;
    public ?string $dob = null; // Y-m-d

    public function save(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'dob' => 'nullable|date',
        ]);

        Student::create($validated);

        $this->reset(['name','email','phone','address','dob']);
        session()->flash('status', 'Student created successfully.');
    }

    public function render()
    {
        return view('livewire.student-form');
    }
}
