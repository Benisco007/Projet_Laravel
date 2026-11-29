<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-white border border-[#2563eb] rounded-md font-semibold text-xs text-[#2563eb] uppercase tracking-wider shadow-sm hover:bg-[#2563eb] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
