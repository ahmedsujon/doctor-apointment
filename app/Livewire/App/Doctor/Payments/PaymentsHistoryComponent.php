<?php

namespace App\Livewire\App\Doctor\Payments;

use App\Models\Payment;
use Livewire\Component;

class PaymentsHistoryComponent extends Component
{
    public function render()
    {
        $paymentHistory = Payment::where('user_id', user()->id)
            ->orderBy('created_at', 'DESC')
            ->get();
        return view('livewire.app.doctor.payments.payments-history-component', ['paymentHistory' => $paymentHistory])->layout('livewire.app.doctor.layouts.base');
    }
}
