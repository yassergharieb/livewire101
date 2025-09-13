<?php

namespace App\Livewire;

use Livewire\Component;

class HelloWorld extends Component
{


    public array $names = ['ahmed', 'sayed', 'mohamed', 'slim'];
    public string $name = '';
    public function render()
    {
        return view('livewire.hello-world');
    }

    public function sayHello()
    {
        dd('hello');
    }


    public function addName()
    {
        $this->names[] = $this->name;
        $this->reset('name');
    }
}
