<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Setting; // <-- 1. Tambahkan ini
use App\Models\Transaction;

class CourseController extends Controller {
    public function index() {
        $courses = Course::all();

        // <-- 2. Tambahkan 3 baris ini
        $registrationOpen = Setting::isRegistrationOpen();
        $registrationEndDate = Setting::registrationEndDateFormatted();
        $registrationExpired = Setting::isRegistrationExpired();

        // <-- 3. Kirim ke view courses.index
        return view('courses.index', compact(
            'courses',
            'registrationOpen',
            'registrationEndDate',
            'registrationExpired'
        ));
    }

    public function show(Course $course) {
        $isUnlocked = false;

        if (auth()->check()) {
            $isUnlocked = Transaction::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->where('status', 'approved')
                ->exists();
        }

        $questionBanks = $isUnlocked ? $course->questionBanks : collect();

        return view('courses.show', compact('course', 'isUnlocked', 'questionBanks'));
    }
}