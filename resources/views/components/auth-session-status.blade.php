@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'bg-[#dcfce7] border-l-4 border-green-500 text-[#166534] p-3 rounded-r-md text-sm font-medium shadow-sm']) }}>
        {{ $status }}
    </div>
@endif
