<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-primary-600 hover:bg-primary-700 active:bg-primary-800 border border-transparent rounded-lg font-bold text-sm text-white tracking-wide transition-colors duration-150 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
