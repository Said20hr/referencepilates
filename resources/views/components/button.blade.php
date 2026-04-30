<button {{ $attributes->merge(['type' => 'submit', 'class' => '
w-full bg-gray-900 hover:bg-gray-700 text-white text-sm font-semibold py-3
                            rounded-[50px] transition-colors duration-150 flex items-center justify-center']) }}>
    {{ $slot }}
</button>
