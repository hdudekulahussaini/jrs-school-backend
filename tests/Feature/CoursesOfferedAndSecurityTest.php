<?php

use App\Http\Controllers\Admin\CoursesOfferedItemController;
use App\Http\Controllers\Admin\CoursesOfferedSettingController;
use App\Http\Controllers\Api\CoursesOfferedApiController;
use App\Http\Requests\CoursesOfferedItemRequest;
use App\Http\Requests\CoursesOfferedSettingRequest;
use App\Models\AdmissionEnquiry;
use App\Models\CoursesOfferedItem;
use App\Models\CoursesOfferedSetting;
use Database\Seeders\CoursesOfferedSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

uses()->beforeEach(function () {
    Config::set('database.default', 'sqlite');
    Config::set('database.connections.sqlite.database', ':memory:');
    Config::set('session.driver', 'array');
    \Illuminate\Support\Facades\DB::purge('sqlite');

    $m1 = require database_path('migrations/2026_12_21_000001_create_courses_offered_settings_table.php');
    $m2 = require database_path('migrations/2026_12_21_000002_create_courses_offered_items_table.php');
    $m1->up();
    $m2->up();
});

test('courses offered schema excludes link and badge_link columns', function () {
    expect(Schema::hasColumn('courses_offered_settings', 'badge_link'))->toBeFalse();
    expect(Schema::hasColumn('courses_offered_items', 'link'))->toBeFalse();
});

test('courses offered seeder populates defaults and preserves existing admin edits', function () {
    (new CoursesOfferedSeeder)->run();

    expect(CoursesOfferedSetting::count())->toBe(1);
    expect(CoursesOfferedItem::count())->toBe(10);

    $setting = CoursesOfferedSetting::firstOrFail();
    $setting->update(['title' => 'Admin Edited Courses']);

    $mpc = CoursesOfferedItem::where('code', 'MPC')->firstOrFail();
    $mpc->update(['subtitle' => 'Custom Engineering Track']);

    (new CoursesOfferedSeeder)->run();

    expect(CoursesOfferedSetting::count())->toBe(1);
    expect(CoursesOfferedItem::count())->toBe(10);
    expect($setting->fresh()->title)->toBe('Admin Edited Courses');
    expect($mpc->fresh()->subtitle)->toBe('Custom Engineering Track');
});

test('courses offered full CRUD and API work in isolated sqlite', function () {
    $app = app();
    $session = $app->make('session.store');
    $session->start();
    $app->make('request')->setLaravelSession($session);

    $settingController = new CoursesOfferedSettingController;
    $settingReq = CoursesOfferedSettingRequest::create('/admin/courses-offered/settings', 'PUT', [
        'title' => 'Courses Offered Live',
        'subtitle' => 'Subtitle text',
        'badge_title' => 'IIT / JEE & NEET',
        'badge_subtitle' => 'Foundation',
        'badge_icon' => 'bi bi-award',
        'classes_heading' => 'CLASSES',
        'classes_badge' => 'NURSERY - 12',
        'classes_icon' => 'bi bi-book',
        'streams_heading' => 'STREAMS',
        'streams_badge' => '11-12',
        'streams_icon' => 'bi bi-mortarboard',
        'is_active' => '1',
    ]);
    $settingReq->setContainer($app)->setValidator(
        Validator::make($settingReq->all(), $settingReq->rules())
    );
    $settingController->update($settingReq);
    expect(CoursesOfferedSetting::first()->title)->toBe('Courses Offered Live');

    $itemController = new CoursesOfferedItemController;
    $createReq = CoursesOfferedItemRequest::create('/admin/courses-offered', 'POST', [
        'type' => 'class',
        'code' => '01',
        'title' => 'Pre-Primary',
        'subtitle' => 'Nursery, PP1, PP2',
        'sort_order' => 1,
        'is_active' => '1',
    ]);
    $createReq->setContainer($app)->setValidator(
        Validator::make($createReq->all(), $createReq->rules())
    );
    $itemController->store($createReq);
    $item = CoursesOfferedItem::firstOrFail();

    $updateReq = CoursesOfferedItemRequest::create('/admin/courses-offered/' . $item->id, 'PUT', [
        'type' => 'stream',
        'code' => 'MPC',
        'title' => 'Maths, Physics, Chemistry',
        'subtitle' => 'Engineering',
        'sort_order' => 2,
        'is_active' => '1',
    ]);
    $updateReq->setContainer($app)->setValidator(
        Validator::make($updateReq->all(), $updateReq->rules())
    );
    $itemController->update($updateReq, $item->id);
    expect($item->fresh()->code)->toBe('MPC');

    $apiRes = (new CoursesOfferedApiController)->index();
    expect($apiRes->getStatusCode())->toBe(200);
    $json = $apiRes->getData(true);
    expect($json['success'])->toBeTrue();
    expect($json['counts']['streams'])->toBe(1);
    expect($json['data']['settings']['featured_badge'])->not->toHaveKey('link');
    expect($json['data']['streams'][0])->not->toHaveKey('link');

    $itemController->toggle($item->id);
    expect($item->fresh()->is_active)->toBeFalse();

    $itemController->destroy($item->id);
    expect(CoursesOfferedItem::count())->toBe(0);
});

test('security hardening: cors, rate limits, config mail keys, and admission enquiry fillable', function () {
    expect(config('cors.allowed_origins'))->not->toContain('*');
    expect(config('cors.allowed_origins'))->toContain('https://jrs-school.vercel.app');
    expect(config('mail.admission_notification_email'))->not->toBeEmpty();
    expect(config('mail.contact_notification_email'))->not->toBeEmpty();
    expect((new AdmissionEnquiry)->getFillable())->not->toContain('country_code');

    $routes = Route::getRoutes();
    $loginRoute = $routes->getByName('admin.login.submit');
    expect($loginRoute->gatherMiddleware())->toContain('throttle:5,1');

    $contactRoute = collect($routes->get('POST'))->first(fn ($r) => $r->uri() === 'api/contact/inquiry');
    expect($contactRoute->gatherMiddleware())->toContain('throttle:10,1');

    $admissionRoute = collect($routes->get('POST'))->first(fn ($r) => $r->uri() === 'api/admission-enquiries');
    expect($admissionRoute->gatherMiddleware())->toContain('throttle:10,1');
});
