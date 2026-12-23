<?php

use App\Http\Controllers\Api\AboutApiController;
use App\Http\Controllers\Api\AcademicJourneyApiController;
use App\Http\Controllers\Api\AcademicProgramApiController;
use App\Http\Controllers\Api\CoursesOfferedApiController;
use App\Http\Controllers\Api\BeyondClassroomApiController;
use App\Http\Controllers\Api\NccSectionApiController;
use App\Http\Controllers\Api\NccTrainingHighlightApiController;
use App\Http\Controllers\Api\NccActivityApiController;
use App\Http\Controllers\Api\CareerApiController;
use App\Http\Controllers\Api\FacilityApiController;
use App\Http\Controllers\Api\HeroSliderApiController;
use App\Http\Controllers\Api\HomeFeatureApiController;
use App\Http\Controllers\Api\HomeStatApiController;
use App\Http\Controllers\Api\HomeBannerApiController;
use App\Http\Controllers\Api\NewsTickerApiController;
use App\Http\Controllers\Api\SchoolEventApiController;
use App\Http\Controllers\Api\EventPageApiController;
use App\Http\Controllers\Api\VisionMissionApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CampusLifeApiController;
use App\Http\Controllers\Api\WhyChooseApiController;
use App\Http\Controllers\Api\PtaMemberApiController;
use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\NewsMediaApiController;
use App\Http\Controllers\Api\TopBarApiController;
use App\Http\Controllers\Api\AdmissionBannerApiController;
use App\Http\Controllers\Api\AdmissionBrochureApiController;
use App\Http\Controllers\Api\AdmissionPopupApiController;
use App\Http\Controllers\Api\ChairmanMessageApiController;
use App\Http\Controllers\Api\PrincipalMessageApiController;
use App\Http\Controllers\Api\EducationalSocietyApiController;
use App\Http\Controllers\Api\SchoolManagementCommitteeApiController;
use App\Http\Controllers\Api\MandatoryDisclosureApiController;
use App\Http\Controllers\Api\AdmissionStepApiController;
use App\Http\Controllers\Api\AdmissionCriterionApiController;
use App\Http\Controllers\Api\AdmissionFaqApiController;
use App\Http\Controllers\Api\AdmissionHeroApiController;
use App\Http\Controllers\Api\AdmissionEnquiryApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\BreadcrumbBannerApiController;
use App\Http\Controllers\Api\SwaggerApiController;

// Swagger OpenAPI JSON Specification
Route::get('/swagger.json', [SwaggerApiController::class, 'json']);
Route::get('/docs.json', [SwaggerApiController::class, 'json']);

// Header Top Bar GET Endpoint (Global Phone, Email, CBSE Affiliation & Documents)
Route::get('/top-bar', [TopBarApiController::class, 'getTopBar']);

// News Ticker Endpoints (Frontend Read-Only)
Route::get('/news-ticker', [NewsTickerApiController::class, 'getTickers']);

// Hero Slider Endpoints (Frontend Read-Only)
Route::get('/hero-slider', [HeroSliderApiController::class, 'getActiveSliders']);

// Home Page Banner Endpoint (Promotional Image Banner: e.g. IIT | JEE | NEET / Olympiad)
Route::get('/home-banner', [HomeBannerApiController::class, 'getBanner']);

// Campus Amenities / Facilities Endpoints (Frontend Read-Only)
Route::get('/facilities', [FacilityApiController::class, 'getActiveFacilities']);
Route::get('/amenities-cta', [FacilityApiController::class, 'getCta']);

// Academic Programs Endpoint (Frontend Read-Only)
Route::get('/academic-programs', [AcademicProgramApiController::class, 'getActivePrograms']);

// Academics Page (Academic Journeys) GET Endpoint (Read-Only GET for React site)
Route::get('/academic-journeys', [AcademicJourneyApiController::class, 'index']);

// Courses Offered (Classes & Intermediate Streams + Section Settings) GET Endpoint
Route::get('/courses-offered', [CoursesOfferedApiController::class, 'index']);

// About JRS Homepage Section GET Endpoint
Route::get('/about', [AboutApiController::class, 'getAbout']);

// Vision & Mission Cards GET Endpoint
Route::get('/vision-mission', [VisionMissionApiController::class, 'index']);

// Beyond Classroom Activities & CTA GET Endpoints (Frontend Read-Only)
Route::get('/beyond-classrooms', [BeyondClassroomApiController::class, 'getActiveActivities']);
Route::get('/beyond-classroom-cta', [BeyondClassroomApiController::class, 'getCta']);

// NCC Wing Section, Training Highlights & Activities GET Endpoints (Frontend Read-Only)
Route::get('/ncc', [NccSectionApiController::class, 'index']);
Route::get('/ncc-training-highlights', [NccTrainingHighlightApiController::class, 'index']);
Route::get('/ncc-activities', [NccActivityApiController::class, 'index']);

// Latest Events GET Endpoint (for React Homepage)
Route::get('/events', [SchoolEventApiController::class, 'getActiveEvents']);

// Key Features GET Endpoint (for React Homepage)
Route::get('/features', [HomeFeatureApiController::class, 'getActiveFeatures']);

// Stats Section GET Endpoint (for React Homepage)
Route::get('/stats', [HomeStatApiController::class, 'getActiveStats']);

// Careers Page GET Endpoints (Read-Only GET for React site & Careers page)
Route::get('/careers/teaching', [CareerApiController::class, 'getTeachingSection']);
Route::get('/careers/benefits', [CareerApiController::class, 'getBenefits']);
Route::get('/careers/how-to-apply', [CareerApiController::class, 'getApplicationProcess']);
Route::get('/careers/openings', [CareerApiController::class, 'getJobOpenings']);

// Campus Tour & Life At JRS
Route::get('/campus-tour', [CampusLifeApiController::class, 'index']);

// Why Choose JRS ("What Makes JRS Different?")
Route::get('/why-choose', [WhyChooseApiController::class, 'index']);

// Parent Teacher Association (PTA)
Route::get('/pta-members', [PtaMemberApiController::class, 'index']);

// Gallery Page Endpoints (Separate Read-Only APIs for Photo Gallery, Video Gallery, 360 Campus)
Route::get('/photo-gallery', [GalleryApiController::class, 'getPhotoGallery']);
Route::get('/video-gallery', [GalleryApiController::class, 'getVideoGallery']);
Route::get('/360-campus', [GalleryApiController::class, 'get360Campus']);

// News & Media Endpoints (Press Coverage & Achievements for React Frontend)
Route::get('/news-media', [NewsMediaApiController::class, 'getItems']);

// Educational Society Managing Committee
Route::get('/educational-society', [EducationalSocietyApiController::class, 'index']);

// School Management Committee (SMC)
Route::get('/school-management-committee', [SchoolManagementCommitteeApiController::class, 'index']);

// Admission & Campus Tour CTA Banner (About Page)
Route::get('/admission-banner', [AdmissionBannerApiController::class, 'index']);

// Chairman of JRS - Leadership Page
Route::get('/chairman', [ChairmanMessageApiController::class, 'index']);

// Principal of JRS - Leadership Page
Route::get('/principal', [PrincipalMessageApiController::class, 'index']);

// Mandatory Public Disclosure (CBSE Compliance & Statutory Certificates)
Route::get('/mandatory-disclosure', [MandatoryDisclosureApiController::class, 'index']);

// Admission Open Hero Section (Header) - Admission Page
Route::get('/admission-hero', [AdmissionHeroApiController::class, 'index']);

// Admission Process (6 Steps) - Admission Page
Route::get('/admission-process', [AdmissionStepApiController::class, 'index']);

// Admission Criteria & Guidelines - Admission Page
Route::get('/admission-criteria', [AdmissionCriterionApiController::class, 'index']);

// Admission FAQs - Admission Page
Route::get('/admission-faqs', [AdmissionFaqApiController::class, 'index']);

// Admission Brochure (PDF & Link) - Admission Page
Route::get('/admission-brochure', [AdmissionBrochureApiController::class, 'index']);

// Admission Popup Image - GET Endpoint
Route::get('/admission-popup', [AdmissionPopupApiController::class, 'getPopup']);

// Contact Us & Campus Location
Route::get('/contact', [ContactApiController::class, 'index']);
Route::post('/contact/inquiry', [ContactApiController::class, 'storeInquiry'])->middleware('throttle:10,1');
Route::get('/contact/grades', [ContactApiController::class, 'grades']);

// Admission Form Enquiries (Submission & Options)
Route::post('/admission-enquiries', [AdmissionEnquiryApiController::class, 'store'])->middleware('throttle:10,1');
Route::get('/admission-enquiries/options', [AdmissionEnquiryApiController::class, 'options']);

// Breadcrumb Banners Endpoint (Single Read-Only API)
Route::get('/breadcrumb-banners', [BreadcrumbBannerApiController::class, 'index']);

// Separate Events Page Endpoints (JRS Schools Tabs & Sub-tabs with Images/Videos)
Route::get('/events-page', [EventPageApiController::class, 'index']);
Route::get('/events-page/{slug}', [EventPageApiController::class, 'showBySlug']);
