<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\UserMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $messages = Appointment::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Count pending (unanswered) messages
        $pendingCount = $messages->whereNull('answer')->count();

        return view('client.contacts', compact('messages', 'pendingCount'));
    }

    public function store(Request $request)
    {
        // Block if user already has 2+ unanswered messages
        $pendingCount = Appointment::where('user_id', auth()->user()->id)
            ->whereNull('answer')
            ->count();

        if ($pendingCount >= 2) {
            return redirect()->route('dashboard.contacts.index')
                ->with('error_message', 'Vous avez déjà 2 messages en attente de réponse. Merci de patienter que nos coachs vous répondent avant d\'envoyer un nouveau message.');
        }

        $this->validate($request, [
            'subject'  => 'required|string|max:120',
            'question' => 'required|string|max:2000',
        ]);

        Appointment::create([
            'subject'  => $request->subject,
            'question' => $request->question,
            'user_id'  => auth()->user()->id,
        ]);

        // Notify all admins
        $admins = User::where('role_id', 1)->pluck('email');
        Mail::to($admins)->send(new UserMessage([
            'name'     => auth()->user()->name,
            'email'    => auth()->user()->email,
            'subject'  => $request->subject,
            'question' => $request->question,
        ]));

        return redirect()->route('dashboard.contacts.index')
            ->with('success_message', 'Votre message a bien été envoyé. Saïda ou Cyrille vous répondra sous 24 à 48h.');
    }
}
