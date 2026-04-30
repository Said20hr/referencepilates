<x-layouts.client>
  <div class="container-fluid min-h-screen px-6 pt-32 pb-24 bg-gradient-to-b from-violet-50 md:from-violet-50">
    <div>
      <!-- title -->
      <div class="mb-4">
        <div class="text-4xl font-semibold text-purple-900"> Liste des messages </div>
        @if(count($messages)>0)
        <div class="text-base text-gray-600 mt-3">
          Voici la liste de vos messages envoyés.</div>
        @else
        <div class="text-base text-gray-600 mt-3">
          Vous n'avez envoyé aucun message.</div>
        @endif
      </div>
    </div>
    @if(count($messages)>0)
        <div class="table-auto">
            <table class="sm:table-fixed w-full border-b bg-white">
                <thead>
                <tr class="bg-gray-50 sm:text-base text-sm text-black border-b">
                    <th class="w-2/12 p-3 font-medium">Sujet</th>
                    <th class="w-4/12 p-3 font-medium">Question</th>
                    <th class="w-2/12 p-3 font-medium">Message lu</th>
                    <th class="w-4/12 p-3 font-medium">Réponse</th>
                </tr>
                </thead>
                <tbody>
                @foreach($messages as $message)
                    <tr>
                        <td class="p-3 md:px-6"> {{ $message->subject }} </td>
                        <td class="p-3 md:px-6"> {{ $message->question }} </td>
                        <td class="p-3 md:px-6">
                            <div class="switch-container">
                                <label class="switch"><input type="checkbox" disabled @if($message->read) checked @endif ><span
                                        class="switch-button -mt-2"></span>
                                </label>
                            </div>
                        </td>
                        <td class="p-3 md:px-6"> {{ $message->answer ? $message->answer : "Vous n'avez pas encore de réponse" }} </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    @endif

  </div>
</x-layouts.client>
