<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\View\Components\layouts\auth;
use Illuminate\Http\Request;
use App\Models\Payment;

class HistoriqueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $invoices = auth()->user()->invoicesIncludingPending();
        return view('client/historique-payments',compact('invoices'));
    }

    public function download($invoice = null)
    {
        // Invoices are downloaded from the billing page (one link per invoice).
        if (! is_object($invoice)) {
            return redirect()->route('dashboard.billing.index');
        }
        $invoices = auth()->user()->invoices();

        return  auth()->user()->downloadInvoice($invoice->id, [
            'vendor'  => 'Référance pilates',
            'product' => 'Mensuel',
        ]);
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
        //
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
