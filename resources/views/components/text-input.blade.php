@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 rounded-md shadow-sm focus:border-[#2952a3] focus:ring-2 focus:ring-[#2952a3] focus:ring-opacity-40 transition text-sm text-[#374151]']) }}>
