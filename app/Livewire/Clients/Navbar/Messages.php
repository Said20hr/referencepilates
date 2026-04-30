<?php

namespace App\Livewire\Clients\Navbar;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class Messages extends Component
{
    public bool $weeklyTrainingType = false;
    protected $listeners = ['changeTrainingType'];
    public $messages;


    public function markMessagesRead()
    {
        auth()->user()->notifications->markAsRead();
    }

    public function changeTrainingType()
    {
        $this->weeklyTrainingType = !$this->weeklyTrainingType;
    }

    public function deleteMessages()
    {
        $user = User::find(auth()->user()->id);
        $user->notifications()->delete();
    }



    public function render()
    {
        $this->messages = auth()->user()->notifications;
        Log::debug($this->messages);
        return view('livewire.clients.navbar.messages');
    }
}
