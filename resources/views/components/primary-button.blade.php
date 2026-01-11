<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => '
        inline-flex items-center justify-center
        px-4 py-2
        rounded-lg
        font-semibold text-white
        bg-campus-primary
        hover:bg-campus-primaryDark
        focus:outline-none
        focus:ring-2 focus:ring-campus-accent
        transition
    '
]) }}>
    {{ $slot }}
</button>
