<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Dashboard extends Component
{
    public $user;

    public function mount()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $this->user = Auth::user();
    }
    
     // refresh the component when change deteced
     #[On('change decteted')]
     public funCtion refreshAPP()
     {
        // method is intentionallly empty calling it trigger a re-ender
     }
    public function render()
    {
        return view('livewire.dashboard');
    }
}
