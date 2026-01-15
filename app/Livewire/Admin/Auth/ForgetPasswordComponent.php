<?php

namespace App\Livewire\Admin\Auth;

use Carbon\Carbon;
use App\Models\Admin;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ForgetPasswordComponent extends Component
{
    public $email;

    public function sendEmail()
    {
        $this->validate([
            'email' => 'required',
        ]);

        $getAdmin = Admin::where('email', $this->email)->first();
        if ($getAdmin != '') {
            $this->send($this->email);
            session()->flash('success', 'We’ve sent a password reset link to your email. Please check your inbox and click the link to reset your password.');
        } else {
            session()->flash('error', 'No user available in this email.');
        }
    }

    public function send($email)
    {
        $data['email'] = $email;
        $data['token'] = $this->createToken($email);

        Mail::send('emails.password_reset', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->subject('Reset Password');
        });
    }

    public function createToken($email)
    {
        $oldToken = DB::table('password_resets')->where('email', $email)->first();

        if ($oldToken) {
            return $oldToken->token;
        } else {
            $token = Str::random(40);

            DB::table('password_resets')->insert([
                'email' => $email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]);
            return $token;
        }
    }

    public function render()
    {
        return view('livewire.admin.auth.forget-password-component')->layout('livewire.admin.auth.layouts.base');
    }
}
