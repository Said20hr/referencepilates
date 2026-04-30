<x-layouts.client>
    <div class="container-fluid px-12 pt-24 pb-40 bg-gradient-to-b from-violet-50 md:from-violet-50 min-h-screen">
        @if(count($invoices)>0)
            <div>
                <!-- title -->
                <div class="mb-4">
                    <div class="text-4xl font-semibold text-purple-900"> Liste des paiements </div>
                        <div class="text-base text-gray-600 mt-3">
                            Voici la liste de vos paiements .
                        </div>
                </div>
            </div>
            <table class="sm:table-fixed w-full border-b bg-white">
                    <thead>
                    <tr class="bg-gray-50 sm:text-base text-sm text-black border-b">
                        <th class="w-4/12 p-3 font-medium">Raison</th>
                        <th class="w-3/12 p-3 font-medium">Date</th>
                        <th class="w-2/12 p-3 font-medium">Prix</th>
                        <th class="w-2/12 p-3 font-medium">Plan</th>
                        <th class="w-3/12 p-3 font-medium">Status</th>
                        <th class="w-2/12 p-3 font-medium">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($invoices as $invoice)
                        <tr>
                            <td class="p-3"> {{ $invoice->billing_reason == 'subscription_create' ? 'création  d\'abonnement' : 'cycle d\'abonnement' }} </td>
                            <td class="p-3"> {{ $invoice->date()->toFormattedDateString() }} </td>
                            <td class="p-3"> {{ $invoice->total/100}}€ </td>
                            <td class="p-3"> Mensuel  </td>
                            <td class="p-3">
                                <span class="rounded-sm py-1 px-2 text-sm text-white {{ $invoice->status  =='paid' &&  $invoice->total > 0 ? 'bg-emerald-400 ': 'bg-yellow-300'}} ">
                                    {{ $invoice->status}}
                                </span>
                            </td>
                            <td class="p-3"> <a href="{{$invoice->hosted_invoice_url}}" target="_blank">Télécharger</a> </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
        @endif
    </div>
</x-layouts.client>
