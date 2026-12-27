<?php

namespace App\Services;

use App\Models\Article;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class InstagramNewsSyncService
{
    public function syncLatest(): int
    {
        $userId = (string) config('services.instagram.user_id');
        $accessToken = (string) config('services.instagram.access_token');

        if (! ctype_digit($userId) || $accessToken === '') {
            throw new RuntimeException('Instagram API belum dikonfigurasi. Isi INSTAGRAM_USER_ID dan INSTAGRAM_ACCESS_TOKEN.');
        }

        $version = trim((string) config('services.instagram.api_version', 'v27.0'), '/');
        $response = Http::acceptJson()
            ->timeout(20)
            ->get("https://graph.instagram.com/{$version}/{$userId}/media", [
                'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
                'limit' => (int) config('services.instagram.sync_limit', 10),
                'access_token' => $accessToken,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Instagram API gagal mengambil posting terbaru (HTTP '.$response->status().').');
        }

        $created = 0;

        foreach ($response->json('data', []) as $media) {
            $mediaId = (string) ($media['id'] ?? '');
            $permalink = (string) ($media['permalink'] ?? '');

            if ($mediaId === '' || ! ctype_digit($mediaId) || ! $this->isInstagramPermalink($permalink)) {
                continue;
            }

            $slug = 'instagram-'.$mediaId;
            if (Article::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }

            $caption = trim((string) ($media['caption'] ?? ''));
            $title = $this->titleFromCaption($caption, $media['timestamp'] ?? null);
            $plainCaption = $caption !== '' ? preg_replace('/\s+/u', ' ', $caption) : 'Posting Instagram terbaru KB Aisyiyah 2 Dau.';
            $body = $this->bodyFromCaption($caption, $permalink);

            Article::query()->create([
                'title' => Str::limit($title, 250, ''),
                'slug' => $slug,
                'cover_image' => $this->downloadCover($media, $mediaId),
                'excerpt' => Str::limit($plainCaption, 240),
                'body' => $body,
                'published_at' => isset($media['timestamp'])
                    ? CarbonImmutable::parse($media['timestamp'])->toDateString()
                    : now()->toDateString(),
                'is_highlight' => false,
                'status' => 'published',
            ]);

            $created++;
        }

        return $created;
    }

    /** @param array<string, mixed> $media */
    private function downloadCover(array $media, string $mediaId): ?string
    {
        $mediaType = strtoupper((string) ($media['media_type'] ?? ''));
        $url = $mediaType === 'VIDEO'
            ? ($media['thumbnail_url'] ?? null)
            : ($media['media_url'] ?? $media['thumbnail_url'] ?? null);

        if (! is_string($url) || ! str_starts_with($url, 'https://')) {
            return null;
        }

        $response = Http::timeout(20)->get($url);
        if (! $response->successful()) {
            return null;
        }

        $extension = match (strtolower(trim(explode(';', $response->header('Content-Type', ''))[0]))) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };

        if ($extension === null || strlen($response->body()) > 15 * 1024 * 1024) {
            return null;
        }

        $path = "ecms/instagram/{$mediaId}.{$extension}";
        Storage::disk('public')->put($path, $response->body());

        return $path;
    }

    private function titleFromCaption(string $caption, mixed $timestamp): string
    {
        $firstLine = collect(preg_split('/\R/u', $caption) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->first(fn (string $line): bool => $line !== '');

        if (is_string($firstLine)) {
            $title = trim($firstLine, " \t\n\r\0\x0B#");
            if ($title !== '') {
                return $title;
            }
        }

        $date = is_string($timestamp) ? CarbonImmutable::parse($timestamp)->format('d M Y') : now()->format('d M Y');

        return "Kabar KB 'Aisyiyah 2 Dau — {$date}";
    }

    private function bodyFromCaption(string $caption, string $permalink): string
    {
        $paragraphs = collect(preg_split('/\R{2,}/u', $caption) ?: [])
            ->map(fn (string $paragraph): string => trim($paragraph))
            ->filter()
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e($paragraph), false).'</p>')
            ->implode('');

        if ($paragraphs === '') {
            $paragraphs = '<p>Informasi kegiatan terbaru dari akun Instagram resmi KB Aisyiyah 2 Dau.</p>';
        }

        return $paragraphs.'<p><a href="'.e($permalink).'" target="_blank" rel="noopener noreferrer">Lihat postingan asli di Instagram</a></p>';
    }

    private function isInstagramPermalink(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return in_array($host, ['instagram.com', 'www.instagram.com'], true);
    }
}
