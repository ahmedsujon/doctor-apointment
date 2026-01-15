<?php

namespace App\Livewire\Admin\Earnings;

use Livewire\Component;

class EarningsComponent extends Component
{
    public function render()
    {
        return view('livewire.admin.earnings.earnings-component')->layout('livewire.admin.layouts.base');
    }
}
