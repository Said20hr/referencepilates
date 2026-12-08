<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\UserMessage;
use Illuminate\Support\Facades\Mail;
use App\Services\SupportAssistant;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function index()
    {
        $messages = Appointment::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Count pending (unanswered) messages
        $pendingCount = $messages->whereNull('answer')->count();

        // Opening the page marks answer notifications as read.
        auth()->user()->unreadNotifications()
            ->where('type', \App\Notifications\MessageAnswered::class)
            ->update(['read_at' => now()]);

        return view('client.contacts', compact('messages', 'pendingCount'));
    }

    public function store(Request $request)
    {
        // Block if user already has 2+ unanswered messages
        $pendingCount = Appointment::where('user_id', auth()->user()->id)
            ->whereNull('answer')
            ->count();

        if ($pendingCount >= 2) {
            return redirect()->route('dashboard.contacts.index', $request->boolean('embed') ? ['embed' => 1] : [])
                ->with('error_message', 'Vous avez déjà 2 messages en attente de réponse. Merci de patienter que nos coachs vous répondent avant d\'envoyer un nouveau message.');
        }

        $this->validate($request, [
            'subject'  => 'required|string|max:120',
            'question' => 'required|string|max:2000',
        ]);

        Appointment::create([
            'subject'  => \Illuminate\Support\Str::limit($request->subject, 120, '…'),
            'question' => $request->question,
            'user_id'  => auth()->user()->id,
            'email'    => auth()->user()->email,
            'source'   => 'chat',
        ]);

        // Notify all admins (a mail failure must not lose the member's message)
        try {
            $admins = User::where('role_id', 1)->pluck('email');
            Mail::to($admins)->send(new UserMessage([
                'name'     => auth()->user()->name,
                'email'    => auth()->user()->email,
                'subject'  => $request->subject,
                'question' => $request->question,
            ]));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('dashboard.contacts.index', $request->boolean('embed') ? ['embed' => 1] : [])
            ->with('success_message', 'Votre message a bien été envoyé. Saïda ou Cyrille vous répondra sous 24 à 48h.');
    }

    /** Instant answer from the assistant for a typed question. */
    public function ask(Request $request, SupportAssistant $assistant): JsonResponse
    {
        $data = $request->validate(['question' => ['required', 'string', 'max:2000']]);

        return response()->json($assistant->answer($data['question'], $request->user()));
    }
}
