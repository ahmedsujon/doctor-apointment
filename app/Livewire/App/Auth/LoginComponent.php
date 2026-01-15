<?php

namespace App\Livewire\App\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class LoginComponent extends Component {
    public $email, $password, $remember_me = 0;

    public function updated($fields) {
        $this->validateOnly($fields, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
    }

    public function userLogin() {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $getUser = User::where('email', $this->email)->first();

        if ($getUser) {
            if (Hash::check($this->password, $getUser->password)) {
                $remember = $this->remember_me == 1 ? true : false;

                if (Auth::guard('web')->attempt(['email' => $this->email, 'password' => $this->password], $remember)) {
                    if (Auth::user()->role == 'patient') {
                        return redirect()->route('patient.dashboard')->with('success', 'Login successful');
                    } elseif (Auth::user()->role == 'doctor') {
                        return redirect()->route('doctor.dashboard')->with('success', 'Login successful');
                    }
                } else {
                    session()->flash('error', 'Incorrect email or password');
                }
            } else {
                session()->flash('error', 'Incorrect email or password');
            }
        } else {
            session()->flash('error', 'Incorrect email or password');
        }
    }

    public function render() {
        return view('livewire.app.auth.login-component')->layout('livewire.app.auth.layouts.base');
    }
}
