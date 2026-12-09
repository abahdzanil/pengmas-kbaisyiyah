<?php

namespace App\Services;

use App\Models\SectionContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class ContentService
{
    public function __construct(
        private readonly MediaService $media,
        private readonly RichTextSanitizer $sanitizer,
    ) {}

    /**
     * Update a single-instance content field. Text/richtext fields take a
     * plain string; image fields take an uploaded file (or a `clear` flag
     * to remove the current image).
     */
    public function update(SectionContent $content, ?string $value, ?UploadedFile $file, bool $clear): SectionContent
    {
        if (in_array($content->type, ['image', 'video'], true)) {
            $isVideo = $content->type === 'video';

            if ($file) {
                $content->value = $this->media->replace($file, "ecms/{$content->section}", $content->value);
            } elseif ($clear) {
                $this->media->delete($content->value);
                $content->value = null;
            } else {
                // No file and no clear flag: PHP dropped the whole request
                // body because it exceeded post_max_size, so validation saw
                // no 'image' key at all and 'nullable' let it through. Fail
                // loudly instead of reporting a save that changed nothing.
                throw ValidationException::withMessages($isVideo
                    ? ['video' => 'Video gagal diunggah — ukuran file terlalu besar. Maksimal '.MediaService::videoMaxLabel().'.']
                    : ['image' => 'Gambar gagal diunggah — ukuran file terlalu besar. Maksimal '.MediaService::maxLabel().'.']);
            }
        } else {
            if ($value === null) {
                throw ValidationException::withMessages(['value' => 'Nilai wajib diisi.']);
            }

            $content->value = $content->type === 'richtext' ? $this->sanitizer->sanitize($value) : $value;
        }

        $content->save();

        return $content;
    }
}
