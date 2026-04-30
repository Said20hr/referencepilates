<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn inline-flex items-center px-4 py-3 bg-rose-400 hover:bg-rose-300 border border-gray-300 rounded-md font-semibold text-sm text-gray-200 uppercase tracking-widest shadow-sm hover:text-gray-200 focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition']) }}>
    {{ $slot }}
</button>
