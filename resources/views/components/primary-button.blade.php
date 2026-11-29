<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-[#2563eb] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-wider hover:bg-[#1e3a8a] focus:bg-[#1e3a8a] active:bg-[#1e3a8a] focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 shadow-sm transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
