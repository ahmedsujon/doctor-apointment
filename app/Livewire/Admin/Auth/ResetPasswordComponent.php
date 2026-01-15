<?php

namespace App\Livewire\Admin\Auth;

use App\Models\Admin;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordComponent extends Component
{

    public $token, $email, $password, $confirm_password;

    public function mount()
    {
        $this->token = request()->token;
    }

    public function changePassword()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
            'confirm_password' => 'required|min:8|same:password',
        ]);

        $getRequest = DB::table('password_resets')->where('email', $this->email)->where('token', $this->token)->first();
        if ($getRequest) {
            $admin = Admin::where('email', $this->email)->first();
            $admin->password = Hash::make($this->password);
            $admin->save();

            DB::table('password_resets')->where('email', $this->email)->where('token', $this->token)->delete();
            session()->flash('success', 'Password resect successfully!');
            return redirect()->route('admin.changePasswordSuccess');
        } else {
            session()->flash('error', 'Something went to wrong!');
        }
    }

    public function render()
    {
        return view('livewire.admin.auth.reset-password-component')->layout('livewire.admin.auth.layouts.base');
    }
}
