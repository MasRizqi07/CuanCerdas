<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-risk-600 border border-transparent rounded-xl font-bold text-sm text-white tracking-wide hover:bg-risk-500 active:bg-risk-700 focus:outline-none focus:ring-2 focus:ring-risk-500 focus:ring-offset-2 dark:focus:ring-offset-dark-bg transition-all duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
