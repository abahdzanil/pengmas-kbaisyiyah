<x-layouts.app>

<!-- ============ HERO ============ -->
<section class="pt-40 pb-24 lg:pt-48 lg:pb-32 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8 grid lg:grid-cols-12 gap-14 items-center">

    <div class="lg:col-span-7">
      <x-ecms.text section="home" key="hero_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-5" />
      <x-ecms.text section="home" key="hero_title" tag="h1" class="font-extrabold text-[2.4rem] leading-[1.12] sm:text-5xl sm:leading-[1.1] text-forest-800 mb-6" />
      <x-ecms.richtext section="home" key="hero_subtitle" tag="p" class="text-[17px] leading-relaxed text-ink/80 max-w-xl mb-10" />

      <div class="flex flex-wrap items-center gap-4 mb-14">
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-7 py-3.5 rounded-sm transition-colors">
          {{ ecms('home.hero_button1_label', 'Hubungi Kami') }}
        </a>
        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 border border-forest-700 text-forest-800 hover:bg-forest-700 hover:text-sand-50 text-sm font-semibold uppercase tracking-wide px-7 py-3.5 rounded-sm transition-colors">
          {{ ecms('home.hero_button2_label', 'Tentang Kami') }}
        </a>
      </div>

      <dl class="grid grid-cols-3 gap-6 max-w-lg border-t border-sand-200 pt-8">
        <div>
          <dt class="text-[11px] uppercase tracking-wide text-ink/50 mb-1">Usia Anak</dt>
          <dd class="font-bold text-forest-800">{{ ecms('home.stat_usia_value') }}</dd>
        </div>
        <div>
          <dt class="text-[11px] uppercase tracking-wide text-ink/50 mb-1">Naungan</dt>
          <dd class="font-bold text-forest-800">{{ ecms('home.stat_naungan_value') }}</dd>
        </div>
        <div>
          <dt class="text-[11px] uppercase tracking-wide text-ink/50 mb-1">Lokasi</dt>
          <dd class="font-bold text-forest-800">{{ ecms('home.stat_lokasi_value') }}</dd>
        </div>
      </dl>
    </div>

    <div class="lg:col-span-5">
      <div class="relative">
        <div class="border border-sand-300 bg-white p-5">
          <x-ecms.image section="home" key="hero_image" alt="Hero" class="aspect-[4/5] w-full object-cover">
            <div class="aspect-[4/5] bg-forest-100 border border-forest-200 flex flex-col items-center justify-center gap-3 text-center px-6">
              <x-icon name="logo" :size="30" stroke="#264a34" :stroke-width="'1.4'" />
              <p class="text-[11px] uppercase tracking-[0.14em] text-forest-700 font-semibold">Ruang Bermain &amp; Belajar</p>
              <p class="text-xs text-forest-600">{{ $settings->site_name ?? "KB 'Aisyiyah 2 Dau" }}</p>
            </div>
          </x-ecms.image>
        </div>
        {{-- Small card overlapping the hero: the newest published photo of the
             "Kegiatan Harian" gallery category (config: ecms.home_activity_card),
             so filling that category in the admin panel updates the homepage. --}}
        @php $activityLabel = config('ecms.home_activity_card.category_name'); @endphp
        <a href="{{ route('gallery') }}" class="hidden sm:block group absolute -bottom-8 -left-8 w-40 border border-sand-300 bg-white p-3 shadow-sm hover:border-forest-600 transition-colors">
          @if ($activityPhoto)
            <div class="aspect-square overflow-hidden border border-sand-300 bg-sand-200">
              <img src="{{ asset('storage/'.$activityPhoto->image_path) }}"
                alt="{{ $activityPhoto->caption ?: $activityLabel }}"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
            </div>
            <p class="mt-2 text-[10px] uppercase tracking-wide text-sand-700 font-semibold truncate">{{ $activityPhoto->caption ?: $activityLabel }}</p>
          @else
            <div class="aspect-square bg-sand-200 border border-sand-300 flex flex-col items-center justify-center gap-2 text-center px-3">
              <x-icon name="camera" :size="20" stroke="#9c7838" />
              <p class="text-[10px] uppercase tracking-wide text-sand-700 font-semibold">{{ $activityLabel }}</p>
            </div>
          @endif
        </a>
      </div>
    </div>

  </div>
</section>

<!-- ============ VIDEO PROFIL ============ -->
{{-- Uploaded from Admin → Kelola Home. Browsers only autoplay video
     that is muted, so it starts silent; the controls let visitors turn
     the sound on. Hidden until a video has been uploaded. --}}
@php $profileVideo = ecms('home.profile_video'); @endphp
@if ($profileVideo)
<section class="py-24 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="max-w-2xl mb-10">
      <x-ecms.text section="home" key="video_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4" />
      <x-ecms.text section="home" key="video_title" tag="h2" class="font-extrabold text-3xl sm:text-4xl text-forest-800" />
    </div>
    <div class="border border-sand-300 bg-white p-3 sm:p-4">
      <video src="{{ asset('storage/'.$profileVideo) }}"
        class="w-full aspect-video bg-black object-contain"
        autoplay muted playsinline controls preload="auto"
        aria-label="{{ ecms('home.video_title', 'Video profil') }}">
        Browser Anda tidak mendukung pemutaran video.
      </video>
    </div>
  </div>
</section>
@endif

<!-- ============ KEUNGGULAN ============ -->
<section class="py-24 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="max-w-2xl mb-14">
      <x-ecms.text section="home" key="keunggulan_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4" />
      <x-ecms.text section="home" key="keunggulan_title" tag="h2" class="font-extrabold text-3xl sm:text-4xl text-forest-800" />
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-px bg-sand-200 border border-sand-200">
      @foreach ($features as $feature)
        <div class="bg-sand-50 p-8">
          <x-icon :name="$feature->icon ?? 'book'" :size="26" stroke="#2f5d40" :stroke-width="'1.5'" class="mb-5" />
          <h3 class="font-bold text-forest-800 mb-2">{{ $feature->title }}</h3>
          <p class="text-sm leading-relaxed text-ink/70">{{ $feature->description }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ============ FASILITAS SEKOLAH ============ -->
@if ($facilities->isNotEmpty())
<section id="fasilitas" class="py-24 border-b border-sand-200 bg-sand-100/60">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-6 mb-14">
      <div class="max-w-2xl">
        <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Lingkungan Sekolah</p>
        <h2 class="font-extrabold text-3xl sm:text-4xl text-forest-800">Fasilitas KB 'Aisyiyah 2 Dau</h2>
        <p class="text-sm leading-relaxed text-ink/70 mt-4">Kenali sarana belajar dan lingkungan sekolah melalui informasi serta dokumentasi yang tersedia.</p>
      </div>
      <a href="{{ route('about') }}" class="inline-flex items-center gap-2 border border-forest-700 text-forest-800 hover:bg-forest-700 hover:text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 rounded-sm transition-colors shrink-0">
        Tentang Sekolah
      </a>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      @foreach ($facilities as $facility)
        <a href="{{ route('facilities.show', $facility) }}" class="group block border border-sand-300 bg-white hover:border-forest-600 transition-colors">
          @if ($facility->image_path)
            <div class="aspect-[4/3] overflow-hidden bg-sand-100">
              <img src="{{ asset('storage/'.$facility->image_path) }}" alt="{{ $facility->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
            </div>
          @endif
          <div class="p-6">
            <h3 class="font-bold text-forest-800 group-hover:text-forest-600">{{ $facility->title }}</h3>
            <p class="text-sm leading-relaxed text-ink/70 mt-2">{{ $facility->description }}</p>
            <span class="inline-flex items-center gap-2 mt-4 text-[11px] font-semibold uppercase tracking-wide text-forest-700">Lihat Detail <span aria-hidden="true">&rarr;</span></span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- ============ ABOUT TEASER ============ -->
<section class="py-24 border-b border-sand-200 bg-forest-800 text-sand-50">
  <div class="max-w-6xl mx-auto px-6 lg:px-8 grid lg:grid-cols-12 gap-14 items-center">
    <div class="lg:col-span-7">
      <x-ecms.text section="home" key="about_teaser_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-300 mb-4" />
      <x-ecms.text section="home" key="about_teaser_title" tag="h2" class="font-extrabold text-3xl sm:text-4xl mb-6" />
      <x-ecms.richtext section="home" key="about_teaser_body" tag="p" class="text-[15px] leading-relaxed text-sand-100/90 mb-8 max-w-xl" />
      <a href="{{ route('about') }}" class="inline-flex items-center gap-2 border border-sand-50/40 hover:bg-sand-50 hover:text-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-7 py-3.5 rounded-sm transition-colors">
        Selengkapnya Tentang Kami
      </a>
    </div>
    <div class="lg:col-span-5">
      <div class="border border-sand-50/20 p-8">
        <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-300 mb-3">Visi</p>
        <p class="text-lg leading-relaxed font-medium">
          &ldquo;{{ ecms('home.about_teaser_visi') }}&rdquo;
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ============ TESTIMONI ============ -->
<section class="py-24 border-b border-sand-200 bg-sand-100/60">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="max-w-2xl mb-14">
      <x-ecms.text section="home" key="testimoni_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4" />
      <x-ecms.text section="home" key="testimoni_title" tag="h2" class="font-extrabold text-3xl sm:text-4xl text-forest-800" />
    </div>

    @if ($testimonials->isEmpty())
      <p class="border border-dashed border-sand-300 bg-white px-8 py-10 text-center text-sm text-ink/60">Belum ada testimoni yang ditampilkan.</p>
    @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($testimonials as $testimonial)
        <figure class="border border-sand-300 bg-white p-8 flex flex-col">
          <span aria-hidden="true" class="font-extrabold text-5xl leading-none text-sand-400 mb-2">&ldquo;</span>
          <blockquote class="text-[15px] leading-relaxed text-ink/80 flex-1 whitespace-pre-line">{{ $testimonial->content }}</blockquote>
          <figcaption class="flex items-center gap-4 mt-8 pt-6 border-t border-sand-200">
            @if ($testimonial->photo_path)
              <img src="{{ asset('storage/'.$testimonial->photo_path) }}" alt="{{ $testimonial->name }}"
                class="w-14 h-14 rounded-full object-cover border border-sand-300 shrink-0">
            @else
              <span class="w-14 h-14 rounded-full bg-forest-100 border border-forest-200 text-forest-700 font-bold flex items-center justify-center shrink-0">{{ $testimonial->initials() }}</span>
            @endif
            <span class="min-w-0">
              <span class="block font-bold text-forest-800">{{ $testimonial->name }}</span>
              @if ($testimonial->role)
                <span class="block text-xs uppercase tracking-wide text-ink/50 mt-0.5">{{ $testimonial->role }}</span>
              @endif
            </span>
          </figcaption>
        </figure>
      @endforeach
    </div>
    @endif
  </div>
</section>

<!-- ============ PROGRAM TEASER ============ -->
@if ($programs->isNotEmpty())
<section class="py-24 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-6 mb-14">
      <div class="max-w-xl">
        <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Pendampingan Tumbuh Kembang</p>
        <h2 class="font-extrabold text-3xl sm:text-4xl text-forest-800">Program Unggulan untuk Si Kecil</h2>
      </div>
      <a href="{{ route('program') }}" class="inline-flex items-center gap-2 border border-forest-700 text-forest-800 hover:bg-forest-700 hover:text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 rounded-sm transition-colors shrink-0">
        Lihat Semua Program
      </a>
    </div>
    <div class="grid sm:grid-cols-3 gap-6">
      @foreach ($programs as $program)
        <a href="{{ route('program.show', $program) }}" class="group border border-sand-300 bg-white p-7 block hover:border-forest-600 transition-colors">
          <h3 class="font-bold text-forest-800 mb-2 group-hover:text-forest-600 transition-colors">{{ $program->title }}</h3>
          <p class="text-sm leading-relaxed text-ink/70">{{ \Illuminate\Support\Str::limit($program->description, 140) }}</p>
          <span class="inline-flex items-center gap-2 mt-4 text-[11px] font-semibold uppercase tracking-wide text-forest-700">Baca Selengkapnya <span aria-hidden="true">&rarr;</span></span>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- ============ GALLERY TEASER ============ -->
<section class="py-24 border-b border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-6 mb-14">
      <div class="max-w-xl">
        <x-ecms.text section="home" key="gallery_teaser_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4" />
        <x-ecms.text section="home" key="gallery_teaser_title" tag="h2" class="font-extrabold text-3xl sm:text-4xl text-forest-800" />
      </div>
      <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 border border-forest-700 text-forest-800 hover:bg-forest-700 hover:text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 rounded-sm transition-colors shrink-0">
        Lihat Galeri Lengkap
      </a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach ($latestPhotos as $photo)
        <a href="{{ route('gallery') }}" class="group aspect-square overflow-hidden border border-sand-300 bg-sand-100 block">
          <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption }}"
            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
        </a>
      @endforeach
    </div>
  </div>
</section>

<!-- ============ BERITA DAN ARTIKEL ============ -->
<section class="py-24 border-b border-sand-200" aria-labelledby="latest-articles-title">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-6 mb-12">
      <div class="max-w-xl">
        <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Berita dan Cerita Sekolah</p>
        <h2 id="latest-articles-title" class="font-extrabold text-3xl sm:text-4xl text-forest-800">Kabar Terbaru KB 'Aisyiyah 2 Dau</h2>
      </div>
      <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-2 border border-forest-700 text-forest-800 hover:bg-forest-700 hover:text-sand-50 text-sm font-semibold uppercase tracking-wide px-6 py-3 rounded-sm transition-colors shrink-0">
        Lihat Semua Berita
      </a>
    </div>

    @if ($latestArticles->isNotEmpty())
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($latestArticles as $article)
          <a href="{{ route('artikel.show', $article) }}" class="group border border-sand-300 bg-white flex flex-col hover:border-forest-600 transition-colors">
            <div class="aspect-video overflow-hidden bg-sand-100">
              @if ($article->cover_image)
                <img src="{{ asset('storage/'.$article->cover_image) }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
              @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-forest-100 to-sand-200 text-forest-700">
                  <x-icon name="book" :size="30" :stroke-width="'1.4'" />
                </div>
              @endif
            </div>
            <div class="p-6 flex flex-1 flex-col">
              <p class="text-xs text-ink/45 mb-2">{{ $article->published_at?->translatedFormat('d F Y') }}</p>
              <h3 class="font-bold text-forest-800 mb-2 group-hover:text-forest-600 transition-colors">{{ $article->title }}</h3>
              <p class="text-sm leading-relaxed text-ink/65 flex-1">{{ \Illuminate\Support\Str::limit($article->excerpt, 130) }}</p>
              <span class="inline-flex items-center gap-2 mt-5 text-[11px] font-semibold uppercase tracking-wide text-forest-700">Baca Berita <span aria-hidden="true">&rarr;</span></span>
            </div>
          </a>
        @endforeach
      </div>
    @else
      <p class="border border-dashed border-sand-300 bg-white px-8 py-10 text-center text-sm text-ink/60">Belum ada berita yang dipublikasikan.</p>
    @endif
  </div>
</section>

<!-- ============ MEDIA SOSIAL ============ -->
<section class="py-24 border-b border-sand-200" aria-labelledby="social-media-title">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="max-w-2xl mb-12">
      <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">Ikuti Kegiatan Kami</p>
      <h2 id="social-media-title" class="font-extrabold text-3xl sm:text-4xl text-forest-800">Cerita Sekolah di Media Sosial</h2>
      <p class="text-[15px] text-ink/70 mt-4">Lihat unggahan Instagram dan putar video dari kanal YouTube KB 'Aisyiyah 2 Dau.</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-8 items-start">
      <article class="border border-sand-300 bg-white p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4 mb-5">
          <h3 class="font-bold text-lg text-forest-800">Instagram</h3>
          <a href="https://www.instagram.com/kb_aisyiyah2.dau/" target="_blank" rel="noopener noreferrer"
            class="text-xs font-semibold uppercase tracking-wide text-forest-700 hover:text-forest-500">@kb_aisyiyah2.dau ↗</a>
        </div>
        <div class="mx-auto max-w-[540px] overflow-hidden border border-sand-200 bg-white">
          <iframe
            src="https://www.instagram.com/kb_aisyiyah2.dau/embed/"
            title="Galeri postingan Instagram KB Aisyiyah 2 Dau"
            class="h-[640px] w-full"
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"
            allowtransparency="true"></iframe>
        </div>
        <p class="text-sm text-ink/60 mt-4">Geser dan pilih unggahan pada galeri Instagram untuk melihat postingan.</p>
      </article>

      <article class="border border-sand-300 bg-white p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4 mb-5">
          <h3 class="font-bold text-lg text-forest-800">Video YouTube</h3>
          <a href="https://www.youtube.com/@KB_Aisyiyah2Dau" target="_blank" rel="noopener noreferrer"
            class="text-xs font-semibold uppercase tracking-wide text-forest-700 hover:text-forest-500">Kunjungi kanal ↗</a>
        </div>
        @php($featuredYoutubeVideo = $youtubeVideos[0])
        <div class="aspect-video overflow-hidden bg-ink">
          <iframe
            data-youtube-player
            src="https://www.youtube.com/embed/{{ $featuredYoutubeVideo['id'] }}?hl=id&amp;rel=0"
            title="{{ $featuredYoutubeVideo['title'] }}"
            class="w-full h-full"
            loading="lazy"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin"
            allowfullscreen></iframe>
        </div>
        <div class="grid grid-cols-2 gap-3 mt-4">
          @foreach ($youtubeVideos as $index => $video)
            <button type="button"
              data-youtube-video
              data-youtube-video-id="{{ $video['id'] }}"
              data-youtube-title="{{ $video['title'] }}"
              aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
              class="group overflow-hidden border {{ $index === 0 ? 'border-forest-700 ring-2 ring-forest-700' : 'border-sand-300' }} bg-white text-left transition hover:border-forest-600">
              <span class="block aspect-video overflow-hidden bg-sand-100">
                <img src="https://i.ytimg.com/vi/{{ $video['id'] }}/mqdefault.jpg"
                  alt="" loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105">
              </span>
              <span class="block p-3 text-xs font-semibold leading-relaxed text-forest-800">{{ $video['title'] }}</span>
            </button>
          @endforeach
        </div>
        <p class="text-sm text-ink/60 mt-4">Pilih video untuk memutarnya pada pemutar di atas.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ CONTACT CTA ============ -->
<section class="py-24">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <div class="border border-sand-300 bg-white p-10 sm:p-14 grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-8">
        <x-ecms.text section="home" key="contact_cta_eyebrow" tag="p" class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4" />
        <x-ecms.text section="home" key="contact_cta_title" tag="h2" class="font-extrabold text-2xl sm:text-3xl text-forest-800 mb-3" />
        <x-ecms.text section="home" key="contact_cta_body" tag="p" class="text-[15px] text-ink/70 max-w-xl" />
      </div>
      <div class="lg:col-span-4 flex lg:justify-end">
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-sand-50 text-sm font-semibold uppercase tracking-wide px-7 py-3.5 rounded-sm transition-colors">
          Hubungi Kami
        </a>
      </div>
    </div>
  </div>
</section>

</x-layouts.app>
