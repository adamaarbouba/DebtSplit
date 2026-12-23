@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-[#3E3E3A] dark:bg-white/5 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}>
