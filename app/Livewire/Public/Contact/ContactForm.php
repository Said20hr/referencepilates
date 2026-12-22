<?php

namespace App\Livewire\Public\Contact;

use Livewire\Component;
use App\Models\Appointment;
use App\Mail\AdminContact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class ContactForm extends Component
{

    public $user_id;
    public $firstName;
    public $lastName;
    public $email;
    public $phone;
    public $subject;
    public $question;



    public function render()
    {
        return view('livewire.public.contact.contact-form');
    }

    public function submit()
    {
        if (Auth::check()) {

            $validatedData = $this->validate([
                'phone' => 'nullable|regex:/(0)[0-9]{9}/',
                'subject' => 'nullable|min:3|max:1000',
                'question' => 'nullable|min:3||max:1000',
            ]);

            $appointment = Appointment::create([
                'phone' => $validatedData['phone'],
                'subject' => $validatedData['subject'],
                'question' => $validatedData['question'],
                'read' => 0,
            ]);


            $appointment->user_id = auth()->user()->id;
            $appointment->firstName = auth()->user()->firstName;
            $appointment->lastName = auth()->user()->lastName;
            $appointment->email = auth()->user()->email;
            $appointment->save();
            $mailInfo = [
                'firstName' => auth()->user()->firstName,
                'lastName' => auth()->user()->lastName,
                'email' => auth()->user()->email,
                'phone' => $validatedData['phone'],
                'subject' => $validatedData['subject'],
                'question' => $validatedData['question'],
            ];
            Mail::to(config('mail.admin_address') ?: 'contact@referencepilates.com')
                ->send(new AdminContact($mailInfo));
        } else {

            $validatedData = $this->validate([
                'firstName' => 'required|max:100',
                'lastName' => 'required|max:100',
                'email' => 'required|email',
                'phone' => 'nullable|regex:/(0)[0-9]{9}/',
                'subject' => 'nullable|min:3|max:1000',
                'question' => 'nullable|min:3||max:1000',
            ]);


            $appointment = Appointment::create([
                'firstName' => $this->firstName,
                'lastName' => $this->lastName,
                'email' => $this->email,
                'phone' => $this->phone,
                'subject' => $this->subject,
                'question' => $this->question,
                'read' => 0,
            ]);
            $mailInfo = [
                'firstName' => $this->firstName,
                'lastName' => $this->lastName,
                'email' => $this->email,
                'phone' => $this->phone,
                'subject' => $this->subject,
                'question' => $this->question,
            ];
            Mail::send(new AdminContact($mailInfo));
        }

        // \Log::info($appointment);

        $this->reset();

        $this->dispatch('saved');
    }
}
