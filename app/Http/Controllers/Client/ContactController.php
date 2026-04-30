<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\User;
use App\Mail\UserMessage;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $messages = Appointment::where('user_id', auth()->user()->id)->get();
        return view('client.contacts',compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'subject' => 'required',
            'question' => 'required|string',
        ]);
        Appointment::create(([
            'subject' =>  $request->subject,
            'question' =>  $request->question,
            'user_id' => auth()->user()->id,
        ]));
        $mailInfo = [
            'name' =>  auth()->user()->name,
            'email' =>   auth()->user()->email,
        ];
        $admin= User::where('role_id','1')->select('email')->get();
        Mail::to($admin )->send(new UserMessage($mailInfo));

        return redirect()->route('dashboard.contacts.index')->with('success_message', 'Nous avons bien reçu votre message, nous reviendrons vers dans un bref délai');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
