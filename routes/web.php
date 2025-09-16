<?php

use App\Http\Controllers\BookAppointmentController;
use App\Http\Controllers\CreateAppointmentController;
use App\Http\Controllers\DashboardLecturerController;
use App\Http\Controllers\DashboardstudentController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\LoginLecturerController;
use App\Http\Controllers\LoginStudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileLecturerController;
use App\Http\Controllers\SignupLecturerController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\SignupStudentController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome'); // Loads the EduConnect Scheduler landing page
})->name('home');

Route::get('/signup_lecturer', function () {
    return view('signup_lecturer');
})->name('signup_lecturer');

Route::get('/signup_student', function () {
    return view('signup_student');
})->name('signup_student');

Route::get('/dashboard_student', function () {
    return view('dashboard_student');
})->name('student.dashboard');

Route::get('/dashboard_lecturer', function () {
    return view('dashboard_lecturer');
})->name('lecturer.dashboard');

Route::get('/report', function () {
    return view('report'); // Report page
})->name('report');

Route::get('/newappointment', function () {
    return view('newappointment'); // Appointment booking page
})->name('newappointment');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Profile management routes (only accessible when logged in)
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
//     Route::get('/profile/get', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::resource('/profile',ProfileController::class)->names(['index' => 'profile.index']);

//Sign up for student & lecturer
Route::resource('signup_student',SignupStudentController::class);
Route::resource('signup_lecturer',SignupLecturerController::class);

// Student Login & Logout
Route::get('/student/login', function () {
    return view('login_student');
})->name('student.login');

Route::post('/student/login', [LoginStudentController::class, 'login'])->name('student.login');
Route::post('/student/logout', [LoginStudentController::class, 'logout'])->name('student.logout');

// Lecturer Login & Logout
Route::get('/lecturer/login', function () {
    return view('login_lecturer');
})->name('lecturer.login');

Route::post('/lecturer/login', [LoginLecturerController::class, 'login'])->name('lecturer.login');
Route::post('/lecturer/logout', [LoginLecturerController::class, 'logout'])->name('lecturer.logout');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('/dashboard_student',DashboardstudentController::class)->names(['index' => 'student.dashboard']);

    Route::resource('/dashboard_lecturer',DashboardLecturerController::class)->names(['index' => 'lecturer.dashboard']);
});

Route::get('/book_appointment/book/{id}',[BookAppointmentController::class,'book'])->name('book.create');
Route::resource('/book_appointment',BookAppointmentController::class)->names(['index' => 'book_appointment.index']);
Route::post('/confirm_book',[BookAppointmentController::class,'confirm'])->name('book.confirm');
Route::get('/book/success/{id}',[BookAppointmentController::class,'success'])->name('book.success');
Route::put('/book/{id}/done',[BookAppointmentController::class,'done'])->name('book.done');
Route::get('/book/{id}/edit-booking', [BookAppointmentController::class, 'editBooking'])->name('book.edit.booking');

Route::resource('/create_appointment',CreateAppointmentController::class)->names(['index' => 'create_appointment.index']);
Route::resource('/profile_lecturer',controller: ProfileLecturerController::class)->names(['index' => 'profile_lecturer.index']);
Route::get('/lecturer_profile',[ProfileLecturerController::class,'profile'])->name('lecturer.profile');


// Include Laravel authentication routes
require __DIR__.'/auth.php';

