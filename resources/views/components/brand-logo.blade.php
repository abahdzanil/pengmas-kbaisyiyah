@props(['class' => 'h-10 w-10'])

<img
  src="{{ asset('storage/ecms/branding/logo-aisyiyah.png') }}"
  alt="Logo Aisyiyah"
  {{ $attributes->merge(['class' => $class.' object-contain']) }}
  width="512"
  height="482"
  decoding="async"
>
