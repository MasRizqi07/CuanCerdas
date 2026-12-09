<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-risk-600 hover:bg-risk-700 active:bg-risk-800 border border-transparent rounded-lg font-bold text-sm text-white tracking-wide transition-colors duration-150 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
