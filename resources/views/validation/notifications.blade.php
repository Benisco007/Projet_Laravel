<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1a2f6e] leading-tight">
                    Mes Notifications
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Alertes académiques, statuts de mémoire et décisions du comité
                </p>
            </div>

            @if ($nombreNonLues > 0)
                <form method="POST" action="{{ route('validation.notifications.tout-lire') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-md bg-[#2952a3] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-[#1a2f6e] transition">
                        <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Tout marquer comme lu ({{ $nombreNonLues }})
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')

        <div class="space-y-3">
            @forelse ($notifications as $notification)
                @php
                    $isLue = (bool) $notification->read_at;
                @endphp
                <div class="rounded-lg border p-4 shadow-sm transition {{ $isLue ? 'bg-white border-gray-200' : 'bg-[#eff6ff] border-[#2952a3]/30 border-l-4 border-l-[#2952a3]' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $isLue ? 'bg-gray-100 text-gray-500' : 'bg-[#1a2f6e] text-[#f5c518]' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[#1a2f6e]">{{ $notification->data['message'] ?? '' }}</p>

                                @if (!empty($notification->data['motif_rejet']))
                                    <div class="mt-2 text-xs text-[#991b1b] bg-[#fee2e2] p-2.5 rounded border border-red-200">
                                        <strong>Motif notifié :</strong> {{ $notification->data['motif_rejet'] }}
                                    </div>
                                @endif

                                <div class="mt-1 text-xs text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }} ({{ $notification->created_at->format('d/m/Y à H:i') }})
                                </div>
                            </div>
                        </div>

                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('validation.notifications.lue', $notification->id) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="text-xs text-[#2952a3] hover:text-[#1a2f6e] font-semibold hover:underline">
                                    Marquer comme lue
                                </button>
                            </form>
                        @endunless
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-gray-200 bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <h4 class="text-base font-semibold text-[#1a2f6e]">Aucune notification</h4>
                    <p class="text-xs text-gray-500 mt-1">Vous n'avez aucune notification en attente pour le moment.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
