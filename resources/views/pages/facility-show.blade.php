<x-layouts.app :title="$facility->title" :description="$facility->description">

<section class="pt-40 pb-12 lg:pt-48 lg:pb-16 border-b border-sand-200">
  <div class="max-w-3xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> /
      <a href="{{ route('about') }}" class="hover:text-forest-700">Tentang Kami</a> /
      <span class="text-forest-700">{{ $facility->title }}</span>
    </p>
    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Fasilitas Sekolah</p>
    <h1 class="font-extrabold text-3xl sm:text-4xl text-forest-800">{{ $facility->title }}</h1>
    <p class="text-base leading-relaxed text-ink/70 mt-5">{{ $facility->description }}</p>
  </div>
</section>

<section class="py-16">
  <article class="max-w-3xl mx-auto px-6 lg:px-8">
    @php
      $facilityImages = collect(array_merge([$facility->image_path], $facility->gallery_images ?? []))
        ->filter()
        ->unique()
        ->values();
    @endphp
    @if ($facilityImages->isNotEmpty())
      <div class="grid sm:grid-cols-2 gap-4 mb-10">
        @foreach ($facilityImages as $imagePath)
          <figure class="border border-sand-300 bg-white p-2 {{ $loop->first && $facilityImages->count() === 1 ? 'sm:col-span-2' : '' }}">
            <img src="{{ asset('storage/'.$imagePath) }}" alt="{{ $facility->title }} KB 'Aisyiyah 2 Dau" class="w-full aspect-[4/3] object-cover">
            <figcaption class="px-3 py-2 text-xs text-ink/55">Dokumentasi {{ strtolower($facility->title) }} KB 'Aisyiyah 2 Dau.</figcaption>
          </figure>
        @endforeach
      </div>
    @endif

    <div class="text-[15px] leading-8 text-ink/80 whitespace-pre-line">{!! nl2br(e($facility->detail ?: $facility->description)) !!}</div>

    <div class="mt-12 border border-sand-300 bg-sand-50 p-7 sm:p-9">
      <h2 class="font-bold text-xl text-forest-800 mb-2">Ingin mengetahui lebih lanjut?</h2>
      <p class="text-sm leading-relaxed text-ink/70 mb-5">Hubungi sekolah untuk mendapatkan informasi terbaru mengenai fasilitas dan lingkungan belajar.</p>
      <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 transition-colors">Hubungi Kami</a>
    </div>

    <a href="{{ route('home') }}#fasilitas" class="inline-flex items-center gap-2 mt-10 text-forest-700 hover:text-forest-500 text-sm font-semibold uppercase tracking-wide">
      <span aria-hidden="true">&larr;</span> Kembali ke Fasilitas
    </a>
  </article>
</section>

</x-layouts.app>
