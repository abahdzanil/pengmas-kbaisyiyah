{{-- Staff/guru detail page. Deliberately professional-info only: name,
     role, photo, education history — no address/contact/location data. --}}
<x-layouts.app :title="$member->name">

<section class="pt-40 pb-16 lg:pt-48 lg:pb-20 border-b border-sand-200">
  <div class="max-w-4xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> /
      <a href="{{ route('about') }}" class="hover:text-forest-700">About Us</a> /
      <a href="{{ route('about.sdm') }}" class="hover:text-forest-700">Guru</a> /
      <span class="text-forest-700">{{ $member->name }}</span>
    </p>

    <div class="flex flex-col sm:flex-row items-center sm:items-end gap-6">
      @if ($member->photo_path)
        <img src="{{ asset('storage/'.$member->photo_path) }}" alt="{{ $member->name }}" class="w-40 h-40 sm:w-48 sm:h-48 rounded-full object-cover border-4 border-sand-100 shadow-sm shrink-0">
      @else
        <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-full bg-forest-100 border border-forest-200 text-forest-700 flex items-center justify-center text-4xl font-bold shrink-0">
          {{ $member->initials }}
        </div>
      @endif
      <div class="text-center sm:text-left">
        <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-2">{{ $member->role }}</p>
        <h1 class="font-extrabold text-3xl sm:text-5xl text-forest-800">{{ $member->name }}</h1>
        @if ($member->joined_year)
          <p class="text-sm text-ink/60 mt-3">Bergabung di KB sejak tahun {{ $member->joined_year }}</p>
        @endif
      </div>
    </div>
  </div>
</section>

<section class="py-16">
  <div class="max-w-4xl mx-auto px-6 lg:px-8">
    @if ($member->bio)
      <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-6">Profil</p>
      <p class="text-[15px] leading-relaxed text-ink/75 whitespace-pre-line mb-14">{{ $member->bio }}</p>
    @endif

    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-6">Riwayat Pendidikan</p>

    @if ($member->educationHistories->isNotEmpty())
      <div class="border border-sand-300 bg-white divide-y divide-sand-200">
        @foreach ($member->educationHistories as $education)
          <div class="p-6">
            <p class="font-bold text-forest-800 text-sm">{{ $education->degree }}</p>
            <p class="text-sm text-ink/60 mt-1">
              @if ($education->institution === 'Tidak tercantum dalam dokumen sumber')
                Institusi tidak tercantum dalam dokumen sumber
              @else
                {{ $education->institution }}
              @endif
              @if ($education->year)
                <span class="text-ink/40">&middot; {{ $education->year }}</span>
              @endif
            </p>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-sm text-ink/50">Riwayat pendidikan belum tersedia.</p>
    @endif

    @php
      $recognitions = $member->trainings->filter(fn ($item) => str_starts_with($item->name, 'Penghargaan — '));
      $trainingItems = $member->trainings->reject(fn ($item) => str_starts_with($item->name, 'Penghargaan — '));
    @endphp

    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mt-14 mb-6">Pelatihan yang Pernah Diikuti</p>
    @if ($trainingItems->isNotEmpty())
      <div class="border border-sand-300 bg-white divide-y divide-sand-200">
        @foreach ($trainingItems as $training)
          <div class="p-6">
            <p class="font-bold text-forest-800 text-sm">{{ $training->name }}
              @if ($training->year)<span class="font-normal text-ink/40">&middot; {{ $training->year }}</span>@endif
            </p>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-sm text-ink/50">Data pelatihan belum tersedia.</p>
    @endif

    @if ($recognitions->isNotEmpty())
      <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mt-14 mb-6">Penghargaan dan Kontribusi</p>
      <div class="border border-sand-300 bg-white divide-y divide-sand-200">
        @foreach ($recognitions as $recognition)
          <div class="p-6">
            <p class="font-bold text-forest-800 text-sm">{{ \Illuminate\Support\Str::after($recognition->name, 'Penghargaan — ') }}
              @if ($recognition->year)<span class="font-normal text-ink/40">&middot; {{ $recognition->year }}</span>@endif
            </p>
          </div>
        @endforeach
      </div>
    @endif

    <a href="{{ route('about.sdm') }}" class="inline-flex items-center gap-2 mt-12 text-forest-700 hover:text-forest-500 text-sm font-semibold uppercase tracking-wide">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
      Kembali ke Daftar Guru
    </a>
  </div>
</section>

</x-layouts.app>
