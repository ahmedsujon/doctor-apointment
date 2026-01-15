<?php

namespace App\Livewire\App\Patient\Reviews;

use Livewire\Component;

class ReviewComponent extends Component
{
    public function render()
    {
        return view('livewire.app.patient.reviews.review-component')->layout('livewire.app.patient.layouts.base');
    }
}
