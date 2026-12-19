<x-layouts.app title="Daycare">

<section class="pt-40 pb-16 lg:pt-48 lg:pb-20 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5"><a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> / <span class="text-forest-700">Daycare</span></p>
    <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Layanan</p>
    <x-ecms.text section="daycare" key="page_title" tag="h1" class="font-extrabold text-3xl sm:text-5xl text-forest-800 max-w-2xl mb-6" />
    <x-ecms.richtext section="daycare" key="intro_text" tag="p" class="text-[15px] text-ink/70 max-w-xl" />
  </div>
</section>

<section class="py-24 border-b border-sand-200">
  <div class="max-w-3xl mx-auto px-6 lg:px-8">
    <x-ecms.text section="daycare" key="about_title" tag="h2" class="font-extrabold text-2xl sm:text-3xl text-forest-800 mb-5" />
    <x-ecms.richtext section="daycare" key="about_body" tag="p" class="text-[15px] leading-relaxed text-ink/75 mb-5" />
    @if ($settings->operational_hours)
      <p class="text-sm text-ink/60">Jam operasional: <span class="font-semibold text-forest-800">{{ $settings->operational_hours }}</span></p>
    @endif
  </div>
</section>

<section class="py-24 border-b border-sand-200 bg-sand-100/60">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="max-w-2xl mb-14">
      <x-ecms.text section="daycare" key="registration_title" tag="h2" class="font-extrabold text-2xl sm:text-3xl text-forest-800 mb-4" />
      <x-ecms.richtext section="daycare" key="registration_body" tag="p" class="text-[15px] leading-relaxed text-ink/70" />
    </div>
    <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @foreach ($steps as $step)
        <li class="border border-sand-300 bg-white p-7">
          <span class="inline-flex w-9 h-9 rounded-full bg-forest-700 text-sand-50 text-sm font-bold items-center justify-center mb-4">{{ $loop->iteration }}</span>
          <h3 class="font-bold text-forest-800 mb-2">{{ $step->title }}</h3>
          <p class="text-sm leading-relaxed text-ink/70">{{ $step->description }}</p>
        </li>
      @endforeach
    </ol>
  </div>
</section>

<section class="py-24">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="border border-sand-300 bg-white p-10 sm:p-14 grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-8">
        <h2 class="font-extrabold text-2xl sm:text-3xl text-forest-800 mb-3">Ada Pertanyaan tentang Daycare?</h2>
        <p class="text-[15px] text-ink/70 max-w-xl">Hubungi kami melalui nomor kontak, atau kirim email untuk pertanyaan yang panjang.</p>
      </div>
      <div class="lg:col-span-4 flex lg:justify-end">
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-7 py-3.5 rounded-sm transition-colors">Hubungi Kami</a>
      </div>
    </div>
  </div>
</section>

</x-layouts.app>
