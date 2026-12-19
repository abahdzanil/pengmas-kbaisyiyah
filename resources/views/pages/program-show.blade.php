<x-layouts.app :title="$program->title" :description="$program->description">

<section class="pt-40 pb-12 lg:pt-48 lg:pb-16 border-b border-sand-200">
  <div class="max-w-3xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> /
      <a href="{{ route('program') }}" class="hover:text-forest-700">Program</a> /
      <span class="text-forest-700">{{ \Illuminate\Support\Str::limit($program->title, 48) }}</span>
    </p>
    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Pendampingan Tumbuh Kembang</p>
    <h1 class="font-extrabold text-3xl sm:text-4xl text-forest-800">{{ $program->title }}</h1>
    <p class="text-base leading-relaxed text-ink/70 mt-5">{{ $program->description }}</p>
  </div>
</section>

<section class="py-16">
  <article class="max-w-3xl mx-auto px-6 lg:px-8">
    <div class="aspect-video border border-sand-300 bg-gradient-to-br from-forest-100 to-sand-200 flex flex-col items-center justify-center gap-3 text-forest-700 mb-10 overflow-hidden">
      @if ($program->image_path)
        <img src="{{ asset('storage/'.$program->image_path) }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
      @else
        <x-icon name="camera" :size="30" :stroke-width="'1.4'" />
        <span class="text-[11px] font-semibold uppercase tracking-[0.14em]">Placeholder Foto Program</span>
      @endif
    </div>

    <div class="prose prose-sm sm:prose-base max-w-none text-ink/80 leading-relaxed [&>p]:mb-4 [&_h2]:font-bold [&_h2]:text-forest-800 [&_h2]:mt-8 [&_h2]:mb-3 [&_ul]:pl-6 [&_li]:mb-2">
      @if ($program->body)
        {!! $program->body !!}
      @else
        <p>{{ $program->description }}</p>
      @endif
    </div>

    @php
      $documentationPhotos = $program->photos->filter(
        fn ($photo) => basename($photo->image_path) !== basename($program->image_path)
      );
    @endphp
    @if ($documentationPhotos->isNotEmpty())
      <section class="mt-12" aria-labelledby="program-documentation-title">
        <h2 id="program-documentation-title" class="font-bold text-xl text-forest-800 mb-2">Dokumentasi Program</h2>
        <p class="text-sm leading-relaxed text-ink/65 mb-5">Foto kegiatan dari dokumentasi KB 'Aisyiyah 2 Dau.</p>
        <div class="grid sm:grid-cols-2 gap-4">
          @foreach ($documentationPhotos as $photo)
            <a href="{{ route('gallery.show', $photo) }}" class="group block border border-sand-300 bg-white">
              <div class="aspect-[4/3] overflow-hidden bg-sand-100">
                <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
              </div>
              <p class="px-4 py-3 text-sm font-semibold text-forest-800">{{ $photo->caption }}</p>
            </a>
          @endforeach
        </div>
      </section>
    @endif

    <div class="mt-12 border border-sand-300 bg-sand-50 p-7 sm:p-9">
      <h2 class="font-bold text-xl text-forest-800 mb-2">Ingin mengetahui lebih lanjut?</h2>
      <p class="text-sm leading-relaxed text-ink/70 mb-5">Hubungi kami untuk bertanya tentang kegiatan dan pendaftaran program.</p>
      <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 transition-colors">Hubungi Kami</a>
    </div>

    <a href="{{ route('program') }}" class="inline-flex items-center gap-2 mt-10 text-forest-700 hover:text-forest-500 text-sm font-semibold uppercase tracking-wide">
      <span aria-hidden="true">&larr;</span> Kembali ke Program
    </a>
  </article>
</section>

@if ($relatedPrograms->isNotEmpty())
<section class="py-16 border-t border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <h2 class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-8">Program Lainnya</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($relatedPrograms as $related)
        <a href="{{ route('program.show', $related) }}" class="group border border-sand-300 bg-white p-6 hover:border-forest-600 transition-colors">
          <h3 class="font-bold text-forest-800 group-hover:text-forest-600">{{ $related->title }}</h3>
          <p class="text-sm leading-relaxed text-ink/70 mt-2">{{ \Illuminate\Support\Str::limit($related->description, 120) }}</p>
          <span class="inline-flex items-center gap-2 mt-4 text-[11px] font-semibold uppercase tracking-wide text-forest-700">Baca Selengkapnya <span aria-hidden="true">&rarr;</span></span>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

</x-layouts.app>
