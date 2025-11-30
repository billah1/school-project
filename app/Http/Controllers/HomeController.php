<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('frontend.home.home');
    }
    public function about(){
        return view('frontend.gallery.about');
    }
    public function schoolInformation(){
        return view('frontend.gallery.schoolInformation');
    }
     public function cornerMessage(){
        return view('frontend.gallery.cornerMessage');
    }

    
    

    public function gallery(){
        return view('frontend.gallery.gallery');
    }

    public function exam(){
        return view('frontend.gallery.exam');
    }
    public function internalexam(){
        return view('frontend.gallery.internalexam');
    }
    public function contact(){
        return view('frontend.gallery.contact');
    }
    public function runningStudent(){
        return view('frontend.gallery.runningStudent');
    }
    public function StudentList(){
        return view('frontend.gallery.StudentList');
    }
    public function schoolTeachers(){
        return view('frontend.gallery.schoolTeachers');
    }
    public function schoolCommittee(){
        return view('frontend.gallery.schoolCommittee');
    }


    public function teacherDetails(){
        return view('frontend.gallery.teacherDetails');
    }
    public function blog(){
        return view('frontend.gallery.blog');
    }
    public function blogDetails(){
        return view('frontend.gallery.blogDetails');
    }

    public function noticeBoard(){
        return view('frontend.gallery.noticeBoard');
    }

    public function noticeBoardDetails(){
        return view('frontend.gallery.noticeBoardDetails');
    }

    

    

    

}
