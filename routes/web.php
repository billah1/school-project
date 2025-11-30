<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/about',[HomeController::class,'about'])->name('about');
Route::get('/school-information',[HomeController::class,'schoolInformation'])->name('schoolInformation');
Route::get('/corner-message',[HomeController::class,'cornerMessage'])->name('cornerMessage');
Route::get('/exam',[HomeController::class,'exam'])->name('exam');
Route::get('/school-internal-exam',[HomeController::class,'internalexam'])->name('internalexam');
Route::get('/school-teachers',[HomeController::class,'schoolTeachers'])->name('schoolTeachers');
Route::get('/school-committee',[HomeController::class,'schoolCommittee'])->name('schoolCommittee');
Route::get('/running-student',[HomeController::class,'runningStudent'])->name('runningStudent');
Route::get('/student-list',[HomeController::class,'StudentList'])->name('StudentList');
Route::get('/gallery',[HomeController::class,'gallery'])->name('gallery');
Route::get('/contact',[HomeController::class,'contact'])->name('contact');

Route::get('/blog',[HomeController::class,'blog'])->name('blog');
Route::get('/blog-details',[HomeController::class,'blogDetails'])->name('blogDetails');
Route::get('/notice-board',[HomeController::class,'noticeBoard'])->name('noticeBoard');
Route::get('/notice-board-details',[HomeController::class,'noticeBoardDetails'])->name('noticeBoardDetails');
Route::get('/teacher-details',[HomeController::class,'teacherDetails'])->name('teacherDetails');





