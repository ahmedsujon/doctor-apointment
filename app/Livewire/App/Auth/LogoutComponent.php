<?php

namespace App\Livewire\App\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LogoutComponent extends Component {
    public function adminLogout() {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    public function userLogout() {
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }

    public function render() {
        return view('livewire.app.auth.logout-component');
    }
}
