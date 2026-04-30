<?php

namespace App\Http\Controllers\Admin;

use App\Exports\InvoicesExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class invoicesConteroller extends Controller
{
    public function export(Request $request)
    {
        dd($request->start_date,$request->end_date);
        return (new InvoicesExport($request->start_date,$request->end_date))->download('factures.pdf', \Maatwebsite\Excel\Excel::MPDF);
    }
}
