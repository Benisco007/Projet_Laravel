@php
    $nombreNonLues = auth()->user()?->unreadNotifications()->count() ?? 0;
@endphp
<a href="{{ route('validation.notifications.index') }}"
   class="relative inline-flex items-center justify-center p-2 rounded-full text-white/90 hover:text-white hover:bg-[#2563eb] transition focus:outline-none"
   title="Notifications" aria-label="Notifications">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
    </svg>
    @if ($nombreNonLues > 0)
        <span class="absolute top-0.5 right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#f5c518] text-[#1e3a8a] font-bold text-[10px] flex items-center justify-center shadow">
            {{ $nombreNonLues > 99 ? '99+' : $nombreNonLues }}
        </span>
    @endif
</a>
