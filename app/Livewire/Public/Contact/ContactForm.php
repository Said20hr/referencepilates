<?php

namespace App\Livewire\Public\Contact;

use Livewire\Component;
use App\Models\Appointment;
use App\Mail\AdminContact;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();

        $rules = [
            'phone'    => 'nullable|regex:/(0)[0-9]{9}/',
            'subject'  => 'nullable|min:3|max:255',
            'question' => 'required|min:3|max:5000',
        ];
        if (! $user) {
            $rules += [
                'firstName' => 'required|max:100',
                'lastName'  => 'nullable|max:100', // the form has a single "nom" field (firstName)
                'email'     => 'required|email|max:255',
            ];
        }
        $data = $this->validate($rules);

        $info = [
            'firstName' => $user ? $user->firstName : $data['firstName'],
            'lastName'  => $user ? $user->lastName : ($data['lastName'] ?? null),
            'email'     => $user ? $user->email : $data['email'],
            'phone'     => $data['phone'] ?? null,
            'subject'   => ($data['subject'] ?? null) ?: 'Message depuis le site',
            'question'  => $data['question'],
        ];

        // Save first: the message must never be lost, even if the email fails.
        Appointment::create($info + [
            'user_id' => $user?->id,
            'read'    => 0,
            'source'  => 'contact',
        ]);

        try {
            Mail::to(config('mail.admin_address') ?: config('mail.from.address'))
                ->send(new AdminContact($info));
        } catch (\Throwable $e) {
            report($e);
        }

        $this->reset();

        $this->dispatch('saved');
    }
}
