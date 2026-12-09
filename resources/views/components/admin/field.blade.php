{{-- A single admin-editable content field bound to section_contents via
     data-ecms-* attributes. public/js/admin.js collects every
     [data-ecms-content] field inside a panel's "Simpan Perubahan" button,
     and handles [data-ecms-image] inputs immediately on change. --}}
@props(['section', 'key', 'label', 'type' => 'text'])
<div>
  <label class="block text-xs font-semibold uppercase tracking-wide text-forest-800 mb-2">{{ $label }}</label>

  @if ($type === 'image')
    @php $current = ecms("{$section}.{$key}"); @endphp
    <div class="flex items-center gap-4" data-ecms-image-field>
      <div class="w-24 h-24 border border-sand-300 bg-sand-50 flex items-center justify-center shrink-0 overflow-hidden" data-ecms-image-preview>
        @if ($current)
          <img src="{{ asset('storage/'.$current) }}" alt="" class="w-full h-full object-cover">
        @else
          <x-icon name="camera" :size="20" stroke="#c7ab6c" />
        @endif
      </div>
      <div class="flex-1 space-y-2">
        <input type="file" accept="image/jpeg,image/png,image/webp,image/gif"
          data-ecms-image data-section="{{ $section }}" data-key="{{ $key }}"
          class="block w-full text-xs file:mr-3 file:py-2 file:px-3 file:border-0 file:bg-forest-700 file:text-sand-50 file:text-xs file:font-semibold file:uppercase">
        <p class="text-[11px] text-ink/50">{{ \App\Services\MediaService::hint() }}</p>
        @if ($current)
          <button type="button" data-ecms-image-clear data-section="{{ $section }}" data-key="{{ $key }}"
            class="text-[11px] font-semibold uppercase tracking-wide text-ink/50 hover:text-red-700">Hapus Gambar</button>
        @endif
      </div>
    </div>
  @elseif ($type === 'video')
    @php $current = ecms("{$section}.{$key}"); @endphp
    <div class="space-y-3" data-ecms-image-field>
      <div class="w-full max-w-md aspect-video border border-sand-300 bg-sand-50 flex items-center justify-center overflow-hidden" data-ecms-image-preview>
        @if ($current)
          <video src="{{ asset('storage/'.$current) }}" controls muted playsinline preload="metadata" class="w-full h-full object-cover bg-black"></video>
        @else
          <span class="text-[11px] uppercase tracking-wide text-ink/40 font-semibold">Belum ada video</span>
        @endif
      </div>
      <input type="file" accept="video/mp4,video/webm"
        data-ecms-image data-upload-field="video" data-section="{{ $section }}" data-key="{{ $key }}"
        data-max-bytes="{{ \App\Services\MediaService::VIDEO_MAX_KILOBYTES * 1024 }}"
        data-max-label="{{ \App\Services\MediaService::videoMaxLabel() }}"
        data-allowed-ext="{{ implode(',', \App\Services\MediaService::VIDEO_MIMES) }}"
        data-allowed-label="{{ \App\Services\MediaService::videoAllowedLabel() }}"
        class="block w-full text-xs file:mr-3 file:py-2 file:px-3 file:border-0 file:bg-forest-700 file:text-sand-50 file:text-xs file:font-semibold file:uppercase disabled:opacity-50">
      <p class="text-[11px] text-ink/50">{{ \App\Services\MediaService::videoHint() }} Video diputar otomatis tanpa suara di halaman Home.</p>

      {{-- Upload progress + result, driven by public/js/admin.js (uploadWithProgress). --}}
      <div class="hidden max-w-md border border-sand-300 bg-white p-3 space-y-2" data-upload-progress aria-live="polite">
        <div class="flex items-center justify-between gap-3 text-xs">
          <span class="font-semibold text-forest-800" data-upload-label>Mengunggah video…</span>
          <span class="font-bold tabular-nums text-forest-800" data-upload-percent>0%</span>
        </div>
        <div class="h-2.5 w-full bg-sand-200 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-upload-bar-wrap>
          <div class="h-full w-0 bg-forest-700 transition-[width] duration-200" data-upload-bar></div>
        </div>
        <div class="flex items-center justify-between gap-3 text-[11px] text-ink/60">
          <span class="tabular-nums" data-upload-detail></span>
          <button type="button" class="font-semibold uppercase tracking-wide text-red-700 hover:underline" data-upload-cancel>Batalkan</button>
        </div>
      </div>
      <div class="hidden max-w-md border px-3 py-2 text-xs" role="alert" data-upload-message></div>
      @if ($current)
        <button type="button" data-ecms-image-clear data-section="{{ $section }}" data-key="{{ $key }}"
          class="text-[11px] font-semibold uppercase tracking-wide text-ink/50 hover:text-red-700">Hapus Video</button>
      @endif
    </div>
  @elseif ($type === 'richtext' || $type === 'textarea')
    <textarea rows="4" data-ecms-content data-section="{{ $section }}" data-key="{{ $key }}"
      class="w-full border border-sand-300 bg-sand-50 px-4 py-3 text-sm focus:outline-none focus:border-forest-600">{{ ecms("{$section}.{$key}") }}</textarea>
  @else
    <input type="text" data-ecms-content data-section="{{ $section }}" data-key="{{ $key }}" value="{{ ecms("{$section}.{$key}") }}"
      class="w-full border border-sand-300 bg-sand-50 px-4 py-3 text-sm focus:outline-none focus:border-forest-600">
  @endif
</div>
