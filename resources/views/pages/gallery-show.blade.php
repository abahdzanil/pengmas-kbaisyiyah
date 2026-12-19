<x-layouts.app :title="$photo->caption" :description="$photo->category?->name">

<section class="pt-40 pb-12 lg:pt-48 lg:pb-16 border-b border-sand-200">
  <div class="max-w-3xl mx-auto px-6 lg:px-8">
    <p class="text-xs text-ink/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-forest-700">Home</a> /
      <a href="{{ route('gallery') }}" class="hover:text-forest-700">Gallery</a> /
      <span class="text-forest-700">{{ \Illuminate\Support\Str::limit($photo->caption, 48) }}</span>
    </p>
    @if ($photo->category)
      <p class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-4">{{ $photo->category->name }}</p>
    @endif
    <h1 class="font-extrabold text-3xl sm:text-4xl text-forest-800">{{ $photo->caption }}</h1>
  </div>
</section>

<section class="py-16">
  <article class="max-w-3xl mx-auto px-6 lg:px-8">
    <figure class="mb-10">
      <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption }}" class="w-full max-h-[70vh] object-contain border border-sand-300 bg-sand-100">
      <figcaption class="text-xs text-ink/50 mt-3">{{ $photo->caption }}</figcaption>
    </figure>

    <div class="prose prose-sm sm:prose-base max-w-none text-ink/80 leading-relaxed [&>p]:mb-4 [&_h2]:font-bold [&_h2]:text-forest-800 [&_h2]:mt-8 [&_h2]:mb-3 [&_ul]:pl-6 [&_li]:mb-2">
      @if ($photo->description)
        {!! $photo->description !!}
      @else
        <p>Deskripsi lengkap untuk foto ini belum tersedia.</p>
      @endif
    </div>

    <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 mt-12 text-forest-700 hover:text-forest-500 text-sm font-semibold uppercase tracking-wide">
      <span aria-hidden="true">&larr;</span> Kembali ke Gallery
    </a>
  </article>
</section>

@if ($relatedPhotos->isNotEmpty())
<section class="py-16 border-t border-sand-200">
  <div class="max-w-6xl mx-auto px-6 lg:px-8">
    <h2 class="text-[12px] font-semibold uppercase tracking-[0.18em] text-sand-600 mb-8">Foto Kegiatan Lainnya</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach ($relatedPhotos as $related)
        <a href="{{ route('gallery.show', $related) }}" class="group border border-sand-300 bg-white">
          <img src="{{ asset('storage/'.$related->image_path) }}" alt="{{ $related->caption }}" class="w-full aspect-square object-cover">
          <span class="block p-4 text-sm font-semibold text-forest-800 group-hover:text-forest-600">{{ $related->caption }}</span>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

</x-layouts.app>
