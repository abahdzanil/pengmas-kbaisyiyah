<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentAspect;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\GalleryCategory;
use App\Models\MissionPoint;
use App\Models\Photo;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'features' => Feature::published()->ordered()->get(),
            'latestPhotos' => Photo::published()->ordered()->whereNotNull('image_path')->take(4)->get(),
            'activityPhoto' => $this->activityCardPhoto(),
            'testimonials' => Testimonial::published()->ordered()->get(),
        ]);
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
        ]);
    }

    public function strukturOrganisasi(): View
    {
        return view('pages.struktur-organisasi');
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
            'member' => $staff->load('educationHistories'),
        ]);
    }

    public function gallery(): View
    {
        return view('pages.gallery', [
            'categories' => GalleryCategory::query()->ordered()->get(),
            'photos' => Photo::published()->ordered()->whereNotNull('image_path')->get(),
        ]);
    }
}
