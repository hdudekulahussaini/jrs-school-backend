<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\AcademicJourneyController;
use App\Http\Controllers\Admin\AcademicProgramController;
use App\Http\Controllers\Admin\CoursesOfferedItemController;
use App\Http\Controllers\Admin\CoursesOfferedSettingController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BeyondClassroomController;
use App\Http\Controllers\Admin\BeyondClassroomCtaController;
use App\Http\Controllers\Admin\NccSectionController;
use App\Http\Controllers\Admin\NccTrainingHighlightController;
use App\Http\Controllers\Admin\NccActivityController;
use App\Http\Controllers\Admin\CareerBenefitController;
use App\Http\Controllers\Admin\CareerOpportunityController;
use App\Http\Controllers\Admin\CareerSectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\HomeFeatureController;
use App\Http\Controllers\Admin\HomeStatController;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\NewsTickerController;
use App\Http\Controllers\Admin\SchoolEventController;
use App\Http\Controllers\Admin\EventTabController;
use App\Http\Controllers\Admin\EventSubTabController;
use App\Http\Controllers\Admin\VisionMissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CampusLifeController;
use App\Http\Controllers\Admin\WhyChooseController;
use App\Http\Controllers\Admin\PtaMemberController;
use App\Http\Controllers\Admin\AmenityCtaController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\GalleryVideoController;
use App\Http\Controllers\Admin\Gallery360Controller;
use App\Http\Controllers\Admin\NewsMediaController;
use App\Http\Controllers\Admin\TopBarController;
use App\Http\Controllers\Admin\AdmissionBannerController;
use App\Http\Controllers\Admin\AdmissionBrochureController;
use App\Http\Controllers\Admin\AdmissionHeroController;
use App\Http\Controllers\Admin\AdmissionStepController;
use App\Http\Controllers\Admin\AdmissionCriterionController;
use App\Http\Controllers\Admin\AdmissionFaqController;
use App\Http\Controllers\Admin\AdmissionEnquiryController;
use App\Http\Controllers\Admin\ContactSettingController;
use App\Http\Controllers\Admin\ContactInquiryController;
use App\Http\Controllers\Admin\ChairmanMessageController;
use App\Http\Controllers\Admin\PrincipalMessageController;
use App\Http\Controllers\Admin\EducationalSocietyController;
use App\Http\Controllers\Admin\SchoolManagementCommitteeController;
use App\Http\Controllers\Admin\MandatoryDisclosureController;
use App\Http\Controllers\Admin\BreadcrumbBannerController;
use App\Http\Controllers\Admin\AdmissionPopupController;
use App\Http\Controllers\Admin\ProfileController;


/*
|--------------------------------------------------------------------------
| Web Routes - JRS International School Admin Dashboard
|--------------------------------------------------------------------------
*/



// Root redirect to Admin Dashboard
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Authentication Routes (Only /admin/login exists)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Swagger API Documentation (http://127.0.0.1:8000/swagger)
Route::get('/swagger', function () {
    return view('admin.swagger');
})->name('swagger');

// Protected Admin Dashboard Routes
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Admin Profile Management (Update Profile, Email, Password)
    Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('admin.profile.email');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');

    Route::get('/top-bar', [TopBarController::class, 'index'])->name('admin.top-bar.index');
    Route::get('/top-bar/edit', [TopBarController::class, 'edit'])->name('admin.top-bar.edit');
    Route::post('/top-bar', [TopBarController::class, 'update'])->name('admin.top-bar.update');

    // News Tickers Full CRUD Resource
    Route::resource('/tickers', NewsTickerController::class)->names('admin.tickers');

    // Hero Sliders (Single Section with Multiple Background Images)
    Route::post('/sliders/remove-image', [HeroSliderController::class, 'removeImage'])->name('admin.sliders.remove-image');
    Route::delete('/sliders/{id}', [HeroSliderController::class, 'destroy'])->name('admin.sliders.delete.direct');
    Route::resource('/sliders', HeroSliderController::class)->names('admin.sliders');

    // Home Banner (Single Promotional Banner with ONLY Image Field)
    Route::get('/home-banner', [HomeBannerController::class, 'index'])->name('admin.home-banner.index');
    Route::post('/home-banner', [HomeBannerController::class, 'store'])->name('admin.home-banner.store');
    Route::delete('/home-banner/{id?}', [HomeBannerController::class, 'destroy'])->name('admin.home-banner.destroy');
    Route::resource('/home-banners', HomeBannerController::class)->only(['index', 'store', 'destroy'])->names('admin.home-banners');

    // Key Features Full CRUD Resource
    Route::resource('/features', HomeFeatureController::class)->names('admin.features');
    Route::post('/features/{id}/toggle', [HomeFeatureController::class, 'toggle'])->name('admin.features.toggle');

    // Stats Section Full CRUD Resource (Homepage Impact Numbers)
    Route::resource('/stats', HomeStatController::class)->names('admin.stats');
    Route::post('/stats/{id}/toggle', [HomeStatController::class, 'toggle'])->name('admin.stats.toggle');

    // Campus Amenities / Facilities Full CRUD Resource
    Route::resource('/facilities', FacilityController::class)->names('admin.facilities');
    Route::post('/facilities/{id}/toggle', [FacilityController::class, 'toggle'])->name('admin.facilities.toggle');
    Route::resource('/amenities', FacilityController::class)->names('admin.amenities');
    Route::post('/amenities/{id}/toggle', [FacilityController::class, 'toggle'])->name('admin.amenities.toggle');
    Route::resource('/amenities-cta', AmenityCtaController::class)->names('admin.amenities-cta');
    Route::post('/amenities-cta/{id}/toggle', [AmenityCtaController::class, 'toggle'])->name('admin.amenities-cta.toggle');

    // About JRS Section Full CRUD Resource
    Route::resource('/about', AboutSectionController::class)->names('admin.about');
    Route::post('/about/{id}/toggle', [AboutSectionController::class, 'toggle'])->name('admin.about.toggle');

    // Vision & Mission Full CRUD Resource
    Route::resource('/vision-mission', VisionMissionController::class)->names('admin.vision-mission');

    // Campus Tour & Life Full CRUD Resource
    Route::resource('/campus-life', CampusLifeController::class)->names('admin.campus-life');

    // Why Choose JRS Full CRUD Resource
    Route::resource('/why-choose', WhyChooseController::class)->names('admin.why-choose');

    // Parent Teacher Association (PTA) Full CRUD Resource
    Route::resource('/pta-members', PtaMemberController::class)->names('admin.pta-members');

    // Educational Society Managing Committee Full CRUD Resource
    Route::resource('/educational-society', EducationalSocietyController::class)->names('admin.educational-society');

    // School Management Committee (SMC) Full CRUD Resource
    Route::resource('/school-management-committee', SchoolManagementCommitteeController::class)->names('admin.school-management-committee');

    // Admission & Campus Tour CTA Banner (About Page)
    Route::resource('/admission-banner', AdmissionBannerController::class)->names('admin.admission-banner');

    // Mandatory Disclosure (About Page) Full CRUD Resource
    Route::resource('/mandatory-disclosure', MandatoryDisclosureController::class)->names('admin.mandatory-disclosure');
    Route::post('/mandatory-disclosure/{id}/toggle', [MandatoryDisclosureController::class, 'toggle'])->name('admin.mandatory-disclosure.toggle');
    // Admission Open Hero Section (Header)
    Route::get('/admission-hero', [AdmissionHeroController::class, 'index'])->name('admin.admission-hero.index');
    Route::put('/admission-hero', [AdmissionHeroController::class, 'update'])->name('admin.admission-hero.update');

    // Admission Process (6 Steps) Full CRUD Resource
    Route::resource('/admission-steps', AdmissionStepController::class)->names('admin.admission-steps');

    // Admission Criteria & Guidelines Full CRUD Resource
    Route::resource('/admission-criteria', AdmissionCriterionController::class)->names('admin.admission-criteria');

    // Admission FAQs Full CRUD Resource
    Route::resource('/admission-faqs', AdmissionFaqController::class)->names('admin.admission-faqs');

    // Admission Brochure (PDF & Link)
    Route::get('/admission-brochure', [AdmissionBrochureController::class, 'index'])->name('admin.admission-brochure.index');
    Route::put('/admission-brochure', [AdmissionBrochureController::class, 'update'])->name('admin.admission-brochure.update');

    // Admission Popup (Modal Design)
    Route::get('/admission-popup', [AdmissionPopupController::class, 'index'])->name('admin.admission-popup.index');
    Route::put('/admission-popup', [AdmissionPopupController::class, 'update'])->name('admin.admission-popup.update');
    Route::post('/admission-popup/toggle', [AdmissionPopupController::class, 'toggle'])->name('admin.admission-popup.toggle');

    // Admission Form Enquiries CRM
    Route::delete('/admission-enquiries/bulk-delete', [AdmissionEnquiryController::class, 'bulkDestroy'])->name('admin.admission-enquiries.bulk-destroy');
    Route::resource('/admission-enquiries', AdmissionEnquiryController::class)->only(['index', 'show', 'update', 'destroy'])->names('admin.admission-enquiries');

    // Chairman of JRS - Leadership Page Sections
    Route::get('/chairman', [ChairmanMessageController::class, 'index'])->name('admin.chairman.index');
    Route::get('/chairman/create', [ChairmanMessageController::class, 'create'])->name('admin.chairman.create');
    Route::post('/chairman', [ChairmanMessageController::class, 'store'])->name('admin.chairman.store');
    Route::get('/chairman/{id}/edit', [ChairmanMessageController::class, 'edit'])->name('admin.chairman.edit');
    Route::put('/chairman/{id}', [ChairmanMessageController::class, 'update'])->name('admin.chairman.update');
    Route::delete('/chairman/{id}', [ChairmanMessageController::class, 'destroy'])->name('admin.chairman.destroy');
    Route::post('/chairman/{id}/toggle', [ChairmanMessageController::class, 'toggle'])->name('admin.chairman.toggle');

    // Principal of JRS - Leadership Page Sections
    Route::get('/principal', [PrincipalMessageController::class, 'index'])->name('admin.principal.index');
    Route::get('/principal/create', [PrincipalMessageController::class, 'create'])->name('admin.principal.create');
    Route::post('/principal', [PrincipalMessageController::class, 'store'])->name('admin.principal.store');
    Route::get('/principal/{id}/edit', [PrincipalMessageController::class, 'edit'])->name('admin.principal.edit');
    Route::put('/principal/{id}', [PrincipalMessageController::class, 'update'])->name('admin.principal.update');
    Route::delete('/principal/{id}', [PrincipalMessageController::class, 'destroy'])->name('admin.principal.destroy');
    Route::post('/principal/{id}/toggle', [PrincipalMessageController::class, 'toggle'])->name('admin.principal.toggle');

    // Academic Programs Full CRUD Resource
    Route::resource('/programs', AcademicProgramController::class)->names('admin.programs');
    Route::post('/programs/{id}/toggle', [AcademicProgramController::class, 'toggle'])->name('admin.programs.toggle');

    // Academics Page (Academic Journeys) Full CRUD Resource
    Route::resource('/academic-journeys', AcademicJourneyController::class)->except(['show'])->names('admin.academic-journeys');
    Route::post('/academic-journeys/{id}/toggle', [AcademicJourneyController::class, 'toggle'])->name('admin.academic-journeys.toggle');

    // Courses Offered (Classes & Intermediate Streams + Section Settings)
    Route::get('/courses-offered/settings', [CoursesOfferedSettingController::class, 'index'])->name('admin.courses-offered.settings.index');
    Route::put('/courses-offered/settings', [CoursesOfferedSettingController::class, 'update'])->name('admin.courses-offered.settings.update');
    Route::post('/courses-offered/{id}/toggle', [CoursesOfferedItemController::class, 'toggle'])->name('admin.courses-offered.toggle');
    Route::resource('/courses-offered', CoursesOfferedItemController::class)->except(['show'])->names('admin.courses-offered');

    // Beyond Classroom Full CRUD Resource
    Route::resource('/beyond-classrooms', BeyondClassroomController::class)->names('admin.beyond-classrooms');
    Route::post('/beyond-classrooms/{id}/toggle', [BeyondClassroomController::class, 'toggle'])->name('admin.beyond-classrooms.toggle');

    // Beyond Classroom CTA Banner Full CRUD Resource
    Route::resource('/beyond-classroom-cta', BeyondClassroomCtaController::class)->names('admin.beyond-classroom-cta');
    Route::post('/beyond-classroom-cta/{id}/toggle', [BeyondClassroomCtaController::class, 'toggle'])->name('admin.beyond-classroom-cta.toggle');

    // NCC Wing Section Full CRUD Resource
    Route::resource('/ncc', NccSectionController::class)->except(['show'])->names('admin.ncc');

    // NCC Training Highlights Full CRUD Resource
    Route::post('/ncc-training-highlights/{id}/toggle', [NccTrainingHighlightController::class, 'toggle'])->name('admin.ncc-training-highlights.toggle');
    Route::resource('/ncc-training-highlights', NccTrainingHighlightController::class)->except(['show'])->names('admin.ncc-training-highlights');

    // NCC Activities (Glimpses of NCC Activities Gallery — Add & Delete Only)
    Route::resource('/ncc-activities', NccActivityController::class)->only(['index', 'create', 'store', 'destroy'])->names('admin.ncc-activities');

    // Latest Events Full CRUD Resource
    Route::resource('/events', SchoolEventController::class)->names('admin.events');
    Route::post('/events/{id}/toggle', [SchoolEventController::class, 'toggle'])->name('admin.events.toggle');

    // JRS Schools Separate Events Page (Level 1 Tabs with Slug + Level 2 & 3 Sub-tabs & Media)
    Route::resource('/event-tabs', EventTabController::class)->names('admin.event-tabs');
    Route::post('/event-tabs/{id}/toggle', [EventTabController::class, 'toggle'])->name('admin.event-tabs.toggle');
    Route::resource('/event-sub-tabs', EventSubTabController::class)->names('admin.event-sub-tabs');
    Route::post('/event-sub-tabs/{id}/toggle', [EventSubTabController::class, 'toggle'])->name('admin.event-sub-tabs.toggle');

    // Careers Page - Teaching at JRS Overview Full CRUD Resource
    Route::resource('/careers-teaching', CareerSectionController::class)->names('admin.careers-teaching');
    Route::post('/careers-teaching/{id}/toggle', [CareerSectionController::class, 'toggle'])->name('admin.careers-teaching.toggle');

    // Careers Page - Work Culture & Benefits Full CRUD Resource
    Route::resource('/careers-benefits', CareerBenefitController::class)->names('admin.careers-benefits');
    Route::post('/careers-benefits/{id}/toggle', [CareerBenefitController::class, 'toggle'])->name('admin.careers-benefits.toggle');

    // Careers Page - Career Opportunities & How To Apply Full CRUD Resource
    Route::resource('/careers-opportunities', CareerOpportunityController::class)->names('admin.careers-opportunities');
    Route::post('/careers-opportunities/{id}/toggle', [CareerOpportunityController::class, 'toggle'])->name('admin.careers-opportunities.toggle');

    // Gallery Page Full CRUD Resource (Albums & Photos/Videos & News Media)
    Route::resource('/gallery-albums', GalleryAlbumController::class)->names('admin.gallery-albums');
    Route::post('/gallery-albums/{id}/toggle', [GalleryAlbumController::class, 'toggle'])->name('admin.gallery-albums.toggle');
    Route::resource('/gallery-items', GalleryItemController::class)->names('admin.gallery-items');
    Route::post('/gallery-items/{id}/toggle', [GalleryItemController::class, 'toggle'])->name('admin.gallery-items.toggle');
    Route::get('/gallery-videos', [GalleryVideoController::class, 'index'])->name('admin.gallery-videos.index');
    Route::post('/gallery-videos', [GalleryVideoController::class, 'store'])->name('admin.gallery-videos.store');
    Route::get('/gallery-360', [Gallery360Controller::class, 'index'])->name('admin.gallery-360.index');
    Route::post('/gallery-360', [Gallery360Controller::class, 'store'])->name('admin.gallery-360.store');
    Route::resource('/news-media', NewsMediaController::class)->names('admin.news-media');
    Route::post('/news-media/{id}/toggle', [NewsMediaController::class, 'toggle'])->name('admin.news-media.toggle');

    // Contact Us Settings
    Route::get('/contact-settings', [ContactSettingController::class, 'index'])->name('admin.contact-settings.index');
    Route::put('/contact-settings', [ContactSettingController::class, 'update'])->name('admin.contact-settings.update');

    // Contact Us Online Inquiries CRM
    Route::delete('/contact-inquiries/bulk-delete', [ContactInquiryController::class, 'bulkDestroy'])->name('admin.contact-inquiries.bulk-destroy');
    Route::resource('/contact-inquiries', ContactInquiryController::class)->only(['index', 'show', 'update', 'destroy'])->names('admin.contact-inquiries');

    // Breadcrumb Banners Full CRUD Resource
    Route::post('/breadcrumb-banners/{id}/toggle', [BreadcrumbBannerController::class, 'toggle'])->name('admin.breadcrumb-banners.toggle');
    Route::resource('/breadcrumb-banners', BreadcrumbBannerController::class)->names('admin.breadcrumb-banners');

});
