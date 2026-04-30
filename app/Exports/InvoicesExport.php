<?php

namespace App\Exports;

use App\Models\Subscription;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoicesExport implements FromQuery,WithMapping
{
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($start_date , $end_date )
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function query()
    {
        return Subscription::query()->whereBetween('created_at',[ $this->start_date,$this->end_date]);
    }

    /**
     * @var Invoice $invoice
     */
    public function map($invoice): array
    {
        return [
            $invoice->id,
            $invoice->user ? $invoice->user->id : 'Utilisateur introuvable',
            $invoice->user ? $invoice->user->name." ".$invoice->user->lastname : 'Utilisateur introuvable',
            $invoice->price_paid." €",
            $invoice->created_at->format('d/m/Y'),
        ];
    }
    public function headings(): array
    {
        return [
            '#',
            'NUMÉRO DU TICKET',
            'ID PARTICIPANT',
            'NOM PARTICIPANT',
            'PRIX',
            'DATE',
        ];
    }

}
