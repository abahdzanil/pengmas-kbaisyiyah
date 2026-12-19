<x-layouts.app title="Program">

<section class="pt-40 pb-16 lg:pt-48 lg:pb-20 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5"><a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> / <span class="text-forest-700">Program</span></p>
    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Pendampingan Tumbuh Kembang</p>
    <x-ecms.text section="program" key="page_title" tag="h1" class="font-extrabold text-3xl sm:text-5xl text-forest-800 max-w-2xl mb-6" />
    <x-ecms.richtext section="program" key="intro_text" tag="p" class="text-[15px] text-ink/70 max-w-xl" />
  </div>
</section>

<section class="py-24 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    @if ($programs->isEmpty())
      <p class="border border-dashed border-sand-300 bg-white px-8 py-10 text-center text-sm text-ink/60">Program belum tersedia.</p>
    @else
      <div class="grid sm:grid-cols-2 gap-6">
        @foreach ($programs as $program)
          <a href="{{ route('program.show', $program) }}" class="group border border-sand-300 bg-white block hover:border-forest-600 transition-colors">
            @if ($program->image_path)
              <img src="{{ asset('storage/'.$program->image_path) }}" alt="{{ $program->title }}" class="w-full aspect-video object-cover">
            @else
              <div class="w-full aspect-video bg-gradient-to-br from-forest-100 to-sand-200 flex flex-col items-center justify-center gap-3 text-forest-700" aria-label="Placeholder foto program">
                <x-icon name="camera" :size="30" :stroke-width="'1.4'" />
                <span class="text-[11px] font-semibold uppercase tracking-[0.14em]">Placeholder Foto Program</span>
              </div>
            @endif
            <div class="p-8">
              <h2 class="font-bold text-lg text-forest-800 mb-3 group-hover:text-forest-600 transition-colors">{{ $program->title }}</h2>
              <p class="text-sm leading-relaxed text-ink/70 whitespace-pre-line">{{ $program->description }}</p>
              <span class="inline-flex items-center gap-2 mt-5 text-[11px] font-semibold uppercase tracking-wide text-forest-700">Baca Selengkapnya <span aria-hidden="true">&rarr;</span></span>
            </div>
          </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

<section class="py-24 bg-forest-800 text-sand-50">
  <div class="max-w-6xl mx-auto px-6 lg:px-8 max-w-3xl">
    <x-ecms.text section="program" key="advantage_title" tag="h2" class="font-extrabold text-2xl sm:text-3xl mb-5" />
    <x-ecms.richtext section="program" key="advantage_body" tag="p" class="text-[15px] leading-relaxed text-sand-100/90" />
  </div>
</section>

</x-layouts.app>
