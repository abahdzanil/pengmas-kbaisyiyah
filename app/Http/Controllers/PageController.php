<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\DaycareStep;
use App\Models\DevelopmentAspect;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\GalleryCategory;
use App\Models\MissionPoint;
use App\Models\OrganizationMember;
use App\Models\Photo;
use App\Models\Program;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class PageController extends Controller
{
    private const YOUTUBE_CHANNEL_ID = 'UCUERi7cxbJZAxzwcOIrbTBw';

    public function home(): View
    {
        return view('pages.home', [
            'features' => Feature::published()->ordered()->get(),
            'facilities' => Facility::published()->ordered()->get(),
            'latestPhotos' => Photo::published()->ordered()->whereNotNull('image_path')->take(4)->get(),
            'latestArticles' => Article::published()->ordered()->take(3)->get(),
            'activityPhoto' => $this->activityCardPhoto(),
            'testimonials' => Testimonial::published()->ordered()->get(),
            'programs' => Program::published()->ordered()->take(3)->get(),
            'youtubeVideos' => $this->recentYouTubeVideos(),
        ]);
    }

    /** @return list<array{id: string, title: string, published_at: string}> */
    private function recentYouTubeVideos(): array
    {
        return Cache::remember('home.youtube.uploads.'.self::YOUTUBE_CHANNEL_ID, now()->addHours(6), function (): array {
            $fallback = [[
                'id' => 'lNEIEANHffo',
                'title' => 'Outing Class ke Dinas Pemadam Kebakaran dan Penyelamatan Kota Batu',
                'published_at' => '',
            ]];

            try {
                $response = Http::timeout(4)->get('https://www.youtube.com/feeds/videos.xml', [
                    'channel_id' => self::YOUTUBE_CHANNEL_ID,
                ]);

                if (! $response->successful()) {
                    return $fallback;
                }

                $feed = @simplexml_load_string($response->body());
                if (! $feed instanceof \SimpleXMLElement) {
                    return $fallback;
                }

                $videos = [];
                foreach ($feed->children('http://www.w3.org/2005/Atom')->entry as $entry) {
                    $videoId = (string) $entry->children('http://www.youtube.com/xml/schemas/2015')->videoId;

                    if (! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                        continue;
                    }

                    $atom = $entry->children('http://www.w3.org/2005/Atom');
                    $videos[] = [
                        'id' => $videoId,
                        'title' => (string) $atom->title,
                        'published_at' => (string) $atom->published,
                    ];

                    if (count($videos) === 4) {
                        break;
                    }
                }

                return $videos ?: $fallback;
            } catch (Throwable) {
                return $fallback;
            }
        });
    }

    /**
     * Newest published photo for the hero's small activity card. Returns
     * null when the configured category is missing or has no published
     * photo yet, and the view then renders a plain placeholder.
     */
    private function activityCardPhoto(): ?Photo
    {
        // The photo the admin picked for the card, if any.
        $chosen = Photo::published()
            ->where('is_home_activity', true)
            ->whereNotNull('image_path')
            ->latest('updated_at')
            ->first();
        if ($chosen) {
            return $chosen;
        }

        $config = config('ecms.home_activity_card');

        $category = GalleryCategory::query()
            ->where('slug', $config['category_slug'])
            ->orWhere('name', $config['category_name'])
            ->first();

        if (! $category) {
            return null;
        }

        return $category->photos()
            ->published()
            ->whereNotNull('image_path')
            ->latest('created_at')
            ->latest('id')
            ->first();
    }

    public function about(): View
    {
        return view('pages.about', [
            'missionPoints' => MissionPoint::published()->ordered()->get(),
            'developmentAspects' => DevelopmentAspect::published()->ordered()->get(),
            'facilities' => Facility::published()->ordered()->get(),
            'extracurriculars' => Extracurricular::published()->ordered()->get(),
        ]);
    }

    public function facilityShow(Facility $facility): View
    {
        abort_unless($facility->status === 'published', 404);

        return view('pages.facility-show', compact('facility'));
    }

    public function strukturOrganisasi(): View
    {
        return view('pages.struktur-organisasi', [
            'members' => OrganizationMember::published()->ordered()->get(),
        ]);
    }

    public function sdm(): View
    {
        return view('pages.sdm', [
            'staff' => StaffMember::published()->ordered()->get(),
        ]);
    }

    public function sdmShow(StaffMember $staff): View
    {
        abort_unless($staff->status === 'published', 404);

        return view('pages.sdm-show', [
            'member' => $staff->load(['educationHistories', 'trainings']),
        ]);
    }

    public function program(): View
    {
        return view('pages.program', [
            'programs' => Program::published()->ordered()->get(),
        ]);
    }

    public function programShow(Program $program): View
    {
        abort_unless($program->status === 'published', 404);

        return view('pages.program-show', [
            'program' => $program->load(['photos' => fn ($query) => $query
                ->published()
                ->whereNotNull('image_path')
                ->ordered()]),
            'relatedPrograms' => Program::published()
                ->ordered()
                ->whereKeyNot($program->id)
                ->take(3)
                ->get(),
        ]);
    }

    public function daycare(): View
    {
        return view('pages.daycare', [
            'steps' => DaycareStep::published()->ordered()->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('pages.gallery', [
            'categories' => GalleryCategory::query()->ordered()->get(),
            'photos' => Photo::published()->ordered()->whereNotNull('image_path')->get(),
        ]);
    }

    public function galleryShow(Photo $photo): View
    {
        abort_unless($photo->status === 'published' && filled($photo->image_path), 404);

        return view('pages.gallery-show', [
            'photo' => $photo->load('category'),
            'relatedPhotos' => Photo::published()
                ->whereNotNull('image_path')
                ->whereKeyNot($photo->id)
                ->when($photo->gallery_category_id, fn ($query) => $query->where('gallery_category_id', $photo->gallery_category_id))
                ->ordered()
                ->take(4)
                ->get(),
        ]);
    }
}
