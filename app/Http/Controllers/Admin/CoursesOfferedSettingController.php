<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoursesOfferedSettingRequest;
use App\Models\CoursesOfferedSetting;

class CoursesOfferedSettingController extends Controller
{
    /**
     * [READ] Display the Courses Offered section settings form.
     */
    public function index()
    {
        $setting = CoursesOfferedSetting::first();

        if (!$setting) {
            $setting = new CoursesOfferedSetting([
                'title' => 'Courses Offered',
                'subtitle' => 'Every child explores, questions, creates and grows at their own pace.',
                'badge_title' => 'IIT / JEE & NEET',
                'badge_subtitle' => 'Foundation Programme',
                'badge_icon' => 'bi bi-award',
                'classes_heading' => 'CLASSES',
                'classes_badge' => 'NURSERY – GRADE 12',
                'classes_icon' => 'bi bi-book',
                'streams_heading' => 'INTERMEDIATE STREAMS',
                'streams_badge' => 'CLASSES 11–12',
                'streams_icon' => 'bi bi-mortarboard',
                'is_active' => true,
            ]);
        }

        return view('admin.courses-offered.settings', compact('setting'));
    }

    /**
     * [UPDATE] Save Courses Offered section settings.
     */
    public function update(CoursesOfferedSettingRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        $setting = CoursesOfferedSetting::first();

        if ($setting) {
            $setting->update($data);
        } else {
            CoursesOfferedSetting::create($data);
        }

        flash()->success('Courses Offered section settings updated successfully.');

        return redirect()->route('admin.courses-offered.settings.index')
            ->with('success', 'Courses Offered section settings updated successfully.');
    }
}
