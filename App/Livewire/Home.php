<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Attributes\Title;


#[Title('Home')]
class Home extends Component
{
    #[Layout(name: 'components.layouts.app')]
    public function render()
    {
        return view('livewire.home');
    }
}
