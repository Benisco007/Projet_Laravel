<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-[#2952a3] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-wider hover:bg-[#1a2f6e] focus:bg-[#1a2f6e] active:bg-[#1a2f6e] focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 shadow-sm transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
