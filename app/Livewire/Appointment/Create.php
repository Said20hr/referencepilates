<?php

namespace App\Livewire\Appointment;
use App\Models\Appointment;
use Livewire\Component;

class Create extends Component
{

    public $subject, $date, $user_id, $coach_id,$question,$coach;

    public function store()
    {
        //
    }
    public function render()
    {
        return view('livewire.appointment.create');
    }
}
