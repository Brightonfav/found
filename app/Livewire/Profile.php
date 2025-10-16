<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Profile extends Component
{
    public $fullname;
    public $email_address;

    //
    public function mount()
    {
        $user = Auth::user();

        $this->fullname =$user->fullname;
        $this->email_address = $user->email_address;
    }
    public function updateCredentials()
    {
        $user = Auth::user();

        //validate input
        $this->validate([
            'fullname' => 'required|string|min:3',
            'email_address' => 'required|email|unique:users,email_address,'. $user->id,
        ]);

        //update and save 
        $user->update([
            'fullname' => $this->fullname,
            'email_address' => $this->email_address,
        ]);

        session()->flash('message', 'Profile updated successfully.');

        $this->dispatch('change dectected');
    }
    public function render()
    {
        return view('livewire.profile');
    }
}
