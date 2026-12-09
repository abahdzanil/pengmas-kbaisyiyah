<x-layouts.app title="Guru">

<!-- ============ PAGE HEADER ============ -->
<section class="pt-40 pb-16 lg:pt-48 lg:pb-20 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> /
      <a href="{{ route('about') }}" class="hover:text-forest-700">About Us</a> /
      <span class="text-forest-700">Guru</span>
    </p>
    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">About Us</p>
    <x-ecms.text section="sdm" key="page_title" tag="h1" class="font-extrabold text-3xl sm:text-5xl text-forest-800 max-w-2xl mb-6" />
    <x-ecms.richtext section="sdm" key="intro_text" tag="p" class="text-[15px] text-ink/70 max-w-xl" />
  </div>
</section>

<!-- ============ DAFTAR GURU ============ -->
<section class="py-24">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($staff as $i => $member)
        <a href="{{ route('about.sdm.show', $member) }}" class="group border border-sand-300 bg-white p-8 text-center hover:border-forest-600 transition-colors">
          @if ($member->photo_path)
            <img src="{{ asset('storage/'.$member->photo_path) }}" alt="{{ $member->name }}" class="w-36 h-36 sm:w-40 sm:h-40 rounded-full object-cover mx-auto mb-6 border-4 border-sand-100 shadow-sm">
          @else
            <div class="w-36 h-36 sm:w-40 sm:h-40 rounded-full {{ $i % 2 === 0 ? 'bg-forest-100 border border-forest-200 text-forest-700' : 'bg-sand-200 border border-sand-300 text-sand-700' }} mx-auto mb-6 flex items-center justify-center font-bold text-4xl">
              {{ $member->initials }}
            </div>
          @endif
          <p class="font-extrabold text-xl sm:text-2xl leading-snug text-forest-800 group-hover:text-forest-600 transition-colors">{{ $member->name }}</p>
          <p class="text-sm font-semibold uppercase tracking-wide text-sand-700 mt-2">{{ $member->role }}</p>
          <span class="inline-flex items-center gap-1.5 mt-4 text-[11px] font-semibold uppercase tracking-wide text-forest-700">
            Lihat Profil
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>
      @endforeach
    </div>
  </div>
</section>

</x-layouts.app>
