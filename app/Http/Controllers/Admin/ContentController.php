<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContentRequest;
use App\Models\SectionContent;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContentController extends Controller
{
    public function update(UpdateContentRequest $request, string $section, string $key, ContentService $service): JsonResponse
    {
        $content = SectionContent::query()
            ->where('section', $section)
            ->where('key', $key)
            ->firstOrFail();

        $content = $service->update(
            $content,
            $request->input('value'),
            // A 'video' content row (the home profile video) uploads under
            // its own field name so it gets the video rules, not the image ones.
            $request->file($content->type === 'video' ? 'video' : 'image'),
            $request->boolean('clear')
        );

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil diperbarui.',
            'data' => $content,
            'errors' => null,
        ]);
    }

    /**
     * Save every text field of an admin panel in one request.
     *
     * "Simpan Perubahan" used to send one PATCH per field all at once
     * (~20 for Kelola Home). On shared hosting each request is its own PHP
     * process with its own MySQL connection, and that burst ran past the
     * account's process limit, so part of the save failed with
     * "SQLSTATE[HY000] [2002] Operation not permitted". One request keeps
     * it to one process and one connection, and the transaction means a
     * panel is either saved whole or not at all.
     */
    public function bulkUpdate(Request $request, ContentService $service): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'max:100'],
            'items.*.section' => ['required', 'string', 'max:50'],
            'items.*.key' => ['required', 'string', 'max:100'],
            'items.*.value' => ['present', 'nullable', 'string', 'max:20000'],
        ]);

        $items = collect($validated['items']);
        $sections = $items->pluck('section')->unique();

        $contents = SectionContent::query()
            ->whereIn('section', $sections)
            ->whereIn('key', $items->pluck('key')->unique())
            ->get()
            ->keyBy(fn (SectionContent $content) => "{$content->section}.{$content->key}");

        foreach ($items as $i => $item) {
            $content = $contents->get("{$item['section']}.{$item['key']}");
            if (! $content || in_array($content->type, ['image', 'video'], true)) {
                throw ValidationException::withMessages([
                    "items.{$i}.key" => "Kolom {$item['section']}.{$item['key']} tidak dapat disimpan di sini.",
                ]);
            }
        }

        DB::transaction(function () use ($items, $contents, $service) {
            foreach ($items as $item) {
                $service->update($contents->get("{$item['section']}.{$item['key']}"), $item['value'] ?? '', null, false);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil diperbarui.',
            'data' => null,
            'errors' => null,
        ]);
    }
}
