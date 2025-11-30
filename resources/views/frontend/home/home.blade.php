@extends('frontend.master')


@section('title','Home Page')

@section('body')
    <!-- Hero Area -->
     <section class="hero-area">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="hero-slider">
               <!-- Hero Single Slider -->
               <div class="hero-single-slider background-image" style="
                  background-image: url('{{asset('/')}}frontend/assets/images/hero-images/slider-img-1.png');
                ">
                 <div class="row justify-content-center">
                   <div class="col-lg-6 col-md-8 col-12 align-self-end">
                     <div class="hero-content">
                       <h3 class="hero-content-title">
                        _্_া___ এক্সওয়াইজেধ স্কুল এবং কলেজ __ পক্ষ থেকে!
                       </h3>
                     </div>
                   </div>
                 </div>
               </div>
               <!-- Hero Single Slider -->
               <div class="hero-single-slider background-image" style="
                  background-image: url('{{asset('/')}}frontend/assets/images/hero-images/slider-img-2.png');
                ">
                 <div class="row justify-content-center">
                   <div class="col-lg-6 col-md-8 col-12 align-self-end">
                     <div class="hero-content">
                       <h3 class="hero-content-title">
                        _্_া___ এক্সওয়াইজেধ স্কুল এবং কলেজ __ পক্ষ থেকে!
                       </h3>
                     </div>
                   </div>
                 </div>
               </div>
               <!-- Hero Single Slider -->
               <div class="hero-single-slider background-image" style="
                  background-image: url('{{asset('/')}}frontend/assets/images/hero-images/slider-img-3.png');
                ">
                 <div class="row justify-content-center">
                   <div class="col-lg-6 col-md-8 col-12 align-self-end">
                     <div class="hero-content">
                       <h3 class="hero-content-title">
                        _্_া___ এক্সওয়াইজেধ স্কুল এবং কলেজ __ পক্ষ থেকে!
                       </h3>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Hero Area -->

     <!-- Page Main Area -->
     <section class="home-page-main-area">
       <div class="container">
         <div class="row">
           <div class="col-lg-8 col-12">
             <div class="home-page-main-left">
               <!-- About Us Area -->
               <div class="about-us-area section-padding">
                 <div class="about-us-img">
                   <img src="{{asset('/')}}frontend/assets/images/about-img.png" alt="#" />
                 </div>
                 <div class="about-content">
                   <h3 class="about-cont-title">প্রতিষ্ঠান সম্পর্কে </h3>
                   <span class="title-seperetor"></span>
                   <p class="about-cont-text">
                    এক্সওয়াইজেধ স্কুল এবং কলেজ __ অতীত গৌরবোজ্জ্বল বর্তমান
                    প্রশংসনীয়। ২০২৩ _ং_ে_ী_ ২০ শে জানুয়ারী এক্সওয়াইজেধ _্_ু_ এবং
                    কলেজ এর স্থানীয় ম্যাজিষ্ট্রেট __ি_ে_ তৎকালীন প্রধান কারণিক
                    মি: এক্সওয়াইজেধ __্_ৃ_ প্রতিষ্ঠিত। তখন এটা এক্সওয়াইজেধ
                    গভর্ণমেন্ট _্_ু_ নামে পরিচিত ছিল। ৯ __ বাংলাদেশী, ১ জন
                    হিন্দু ও ৮ জন মুসলমান বিদ্যোৎসাহী ব্যক্তির ___ি কমিটির উপর
                    এর পরিচালনার দায়িত্ব _্_া_্_ ছিল। এদেশের অধিবাসীদের বাংলায়
                    শিক্ষায় _ি_্_ি_ করার জন্য এ বিদ্যালয় _া_ু করা হয়। ২০২৩
                    ইংরেজির ১ _ মে মি: এক্সওয়াইজেধ বিদ্যালয়ের _্__া_ শিক্ষক
                    নিযুক্ত হন।
                   </p>
                   <div class="about-cont-btn">
                     <a href="#" class="theme-btn secondary">বিস্তারিত পড়ুন </a>
                   </div>
                 </div>
               </div>
               <!-- Corner Message Area -->
               <div class="corner-message-area">
                 <div class="row">
                   <div class="col-12">
                     <div class="section-head">
                       <h3 class="section-head-title">
                        _্_ু_ পরিচালকদের বাণী <span class="title-line style-4"></span>
                       </h3>
                     </div>
                   </div>
                 </div>
                 <div class="row">
                   <div class="col-12">
                     <div class="corner-message-slider">
                       <!-- Single Corner Message -->
                       <div class="single-corner-message">
                         <div class="corner-message-top">
                           <div class="corner-message-img">
                             <img src="{{asset('/')}}frontend/assets/images/corner-message/img-1.png" alt="#" />
                           </div>
                           <div class="corner-message-info">
                             <img src="{{asset('/')}}frontend/assets/images/icons/quote.svg" alt="#" />
                             <h4 class="corner-message-info-title">
                              অধ্যক্ষের বাণী
                             </h4>
                             <span class="c-message-title-seperetor"></span>
                             <p class="corner-message-info-name">
                              মোঃ মোস্তফা কামাল ভূঁইয়া
                             </p>
                           </div>
                         </div>
                         <div class="corner-message-bottom">
                           <p class="corner-message-text">
                            প্রিয় _ি_্_া_্_ী_ৃ_্_, আজ আমি আপনাদের সামনে
                            দাঁড়িয়েছি একজন শিক্ষক _ি_ে_ে, একজন অভিভাবক হিসেবে,
                            এবং একজন বন্ধু হিসেবে। __ি আপনাদেরকে বলতে চাই যে,
                            আপনারা সকলেই সক্ষম। ___া_া সকলেই আপনার সম্পূর্ণ
                            সম্ভাবনায় পৌঁছাতে পারেন। আপনাদেরকে _ু_ু_া_্_ কঠোর
                            পরিশ্রম ___ে হবে, সৎ হতে হবে, __ং অন্যদের প্রতি
                            _্__্_া_ী_ হতে হবে। আপনাদেরকে নিজের ___ বিশ্বাস
                            রাখতে __ে এবং কখনই থেমে থাকতে __ে না। <br /><br />
                            আমি ___া_ে_ জন্য শুভকামনা জানাই। আমি __া করি আপনারা
                            ___ে_ একজন ভালো মানুষ হিসেবে __়ে উঠবেন এবং আপনারা
                            আপনার লক্ষ্য অর্জনে সফল __ে_। ধন্যবাদ।
                           </p>
                           <div class="corner-message-btn">
                             <a href="corner-message.html" class="theme-btn secondary">আরো পড়ুন <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                       <!-- Single Corner Message -->
                       <div class="single-corner-message">
                         <div class="corner-message-top">
                           <div class="corner-message-img">
                             <img src="{{asset('/')}}frontend/assets/images/corner-message/img-2.png" alt="#" />
                           </div>
                           <div class="corner-message-info">
                             <img src="{{asset('/')}}frontend/assets/images/icons/quote.svg" alt="#" />
                             <h4 class="corner-message-info-title">
                              উপাধ্যক্ষের বাণী
                             </h4>
                             <span class="c-message-title-seperetor"></span>
                             <p class="corner-message-info-name">
                              মিসেস শিউলী আক্তার
                             </p>
                           </div>
                         </div>
                         <div class="corner-message-bottom">
                           <p class="corner-message-text">
                            আমাদের _্_ু_ে_ লক্ষ্য হল শিক্ষার্থীদের একটি _ু_্__ ও
                            সুস্থ __ি_ে_ে মানসম্মত শিক্ষা প্রদান করা। ___া
                            শিক্ষার্থীদেরকে একজন _া_ো মানুষ হিসেবে গড়ে তোলার
                            লক্ষ্যে কাজ করছি। __া_ে_ স্কুলের উদ্দেশ্য হল
                            শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় _ৌঁ_া_ে
                            সাহায্য করা। ___া শিক্ষার্থীদেরকে তাদের মেধা ও
                            প্রতিভা বিকাশের সুযোগ __ে দিচ্ছি। <br /><br />
                            আমরা _ি_্_া_্_ী_ে_ কাছ থেকে আশা করি _া_া কঠোর
                            পরিশ্রম ___ে, সৎ হবে, এবং অন্যদের _্__ি শ্রদ্ধাশীল
                            হবে। ___া চাই শিক্ষার্থীরা স্কুল থেকে _ে_ি_়ে এসে
                            একজন _া_ো মানুষ হিসেবে পরিণত হবে।
                           </p>

                           <div class="corner-message-btn">
                             <a href="corner-message.html" class="theme-btn secondary">আরো পড়ুন <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
               <!-- Teachers Area -->
               <div class="teachers-area">
                 <div class="row">
                   <div class="col-12">
                     <div class="section-head">
                       <h3 class="section-head-title">
                        _্_ু_ শিক্ষক মন্ডলী <span class="title-line"></span>
                       </h3>
                     </div>
                   </div>
                 </div>
                 <div class="row">
                   <div class="col-12">
                     <div class="teachers-card-group">
                       <!-- Single Teachers Card -->
                       <div class="single-teachers">
                         <div class="teachers-img">
                           <img src="{{asset('/')}}frontend/assets/images/teachers/img-1.png" alt="#" />
                         </div>
                         <div class="teachers-content">
                           <h4 class="teachers-name">আবদুল্লাহ আল নোমান </h4>
                           <p class="teachers-designation">
                            (সিনিয়র _াং_া শিক্ষক)
                           </p>
                           <ul class="teachers-social">
                             <li>
                               <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                             </li>
                           </ul>
                           <div class="teachers-btn">
                             <a href="{{ route('teacherDetails') }}" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                       <!-- Single Teachers Card -->
                       <div class="single-teachers">
                         <div class="teachers-img">
                           <img src="{{asset('/')}}frontend/assets/images/teachers/img-2.png" alt="#" />
                         </div>
                         <div class="teachers-content">
                           <h4 class="teachers-name">মাহবুব সরকার </h4>
                           <p class="teachers-designation">
                            (সিনিয়র _ং_ে_ি শিক্ষক)
                           </p>
                           <ul class="teachers-social">
                             <li>
                               <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                             </li>
                           </ul>
                           <div class="teachers-btn">
                             <a href="{{ route('teacherDetails') }}" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                       <!-- Single Teachers Card -->
                       <div class="single-teachers">
                         <div class="teachers-img">
                           <img src="{{asset('/')}}frontend/assets/images/teachers/img-3.png" alt="#" />
                         </div>
                         <div class="teachers-content">
                           <h4 class="teachers-name">সোনিয়া আক্তার </h4>
                           <p class="teachers-designation">(গনিত শিক্ষিকা) </p>
                           <ul class="teachers-social">
                             <li>
                               <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                             </li>
                           </ul>
                           <div class="teachers-btn">
                             <a href="{{ route('teacherDetails') }}" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                       <!-- Single Teachers Card -->
                       <div class="single-teachers">
                         <div class="teachers-img">
                           <img src="{{asset('/')}}frontend/assets/images/teachers/img-4.png" alt="#" />
                         </div>
                         <div class="teachers-content">
                           <h4 class="teachers-name">তাসনিম জারা শাওন </h4>
                           <p class="teachers-designation">
                            (সিনিয়র _ি_্_া_ শিক্ষিকা)
                           </p>
                           <ul class="teachers-social">
                             <li>
                               <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                             </li>
                             <li>
                               <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                             </li>
                           </ul>
                           <div class="teachers-btn">
                             <a href="{{ route('teacherDetails') }}" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
                 <div class="row">
                   <div class="col-12">
                     <div class="section-bottom-btn">
                       <a href="{{ route('schoolTeachers') }}" class="theme-btn secondary">সকল শিক্ষকবৃন্দ <i class="fi-rr-arrow-right"></i></a>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-12">
             <div class="home-page-main-right">
               <!-- Single Sidebar Widget -->
               <div class="home-sidebar-widget notice-board">
                 <h4 class="home-sidebar-widget-title">
                   <img src="{{asset('/')}}frontend/assets/images/icons/mike.svg" alt="#" />নোটিশ
                  বোর্ড
                 </h4>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/info-2.svg" alt="#" />
                     <p>
                      আগামীকাল মহান _্_া_ী__া দিবস উপলক্ষে স্কুল এবং __ে_ বন্ধ
                      থাক..
                     </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="{{ route('noticeBoardDetails') }}" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/info-2.svg" alt="#" />
                     <p>২০২৪ ভর্তি সংক্রান্ত জরুরী _ি_্__্_ী! </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="{{ route('noticeBoardDetails') }}" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/info-2.svg" alt="#" />
                     <p>সকল শ্রেনির ১ম সেমিষ্টার __ী_্_া_ রুটিন </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="{{ route('noticeBoardDetails') }}" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/info-2.svg" alt="#" />
                     <p>বেতন সংক্রান্ত জরুরী বিজ্ঞপ্তী! </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="{{ route('noticeBoardDetails') }}" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/info-2.svg" alt="#" />
                     <p>
                      পহেলা বৈশাখ ____্_ে আগামীকাল স্কুল ও কলেজ __্_ থাকিবে।
                     </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="{{ route('noticeBoardDetails') }}" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                   </div>
                 </div>
                 <div class="home-sidebar-widget-btn">
                   <a href="{{ route('noticeBoard') }}" class="theme-btn">সকল নোটিশ <i class="fi-rr-arrow-right"></i></a>
                 </div>
               </div>
               <!-- Single Sidebar Widget -->
               <div class="home-sidebar-widget important-links">
                 <h4 class="home-sidebar-widget-title">
                   <img src="{{asset('/')}}frontend/assets/images/icons/book.svg" alt="#" />গুরুত্বপূর্ণ লিঙ্ক সমূহ
                 </h4>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>শিক্ষা মন্ত্রনালয় </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>মাধ্যমিক ও উচ্চ মাধ্যমিক _ি_্_া.. </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>পরীক্ষার রেজাল্ট </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>ব্যানবেইস </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>নায়েম </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>এনসিটিবি </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>শিক্ষক বাতায়ন </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>কিশোর বাতায়ন </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
               </div>
               <!-- Single Sidebar Widget -->
               <div class="home-sidebar-widget important-links">
                 <h4 class="home-sidebar-widget-title">
                   <img src="{{asset('/')}}frontend/assets/images/icons/book.svg" alt="#" />অন্যান্য
                  লিঙ্ক __ূ_
                 </h4>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>ওয়েব মেইল লগিন </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>ভর্তি পরীক্ষার আবেদন </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>পিডিএস (সরকারি মাধ্যমিক) </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>ই-স্কুল </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>আমাদের সাথে যোগাযোগ </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
                 <!-- Single Widget List -->
                 <div class="sidebar-widget-list">
                   <div class="sidebar-widget-list-content">
                     <img src="{{asset('/')}}frontend/assets/images/icons/link.svg" alt="#" />
                     <p>ছবি এবং ভিডির গ্যালারী </p>
                   </div>
                   <div class="sidebar-widget-list-btn">
                     <a href="#" target="_blank" class="theme-btn secondary">ভিজিট করুন </a>
                   </div>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Page Main Area -->

     <!-- Gallery Area -->
     <section class="gallery-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                ছবি এবং ভিডিও _্_া_া_ী <span class="title-line style-3"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="gallery-slider">
               <!-- Single Gallery -->
               <div class="single-gallery">
                 <div class="gallery-img">
                   <img src="{{asset('/')}}frontend/assets/images/gallery/img-1.png" alt="#" />
                   <a href="{{asset('/')}}frontend/assets/images/gallery/img-1.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                 </div>
                 <div class="gallery-content">
                   <h4 class="gallery-content-title">
                    বিদ্যালয়ের ভিতরের ছবির একাংশ। __্___া__ে_ স্কুল এবং কলেজ
                   </h4>
                 </div>
               </div>
               <!-- Single Gallery -->
               <div class="single-gallery">
                 <div class="gallery-img">
                   <img src="{{asset('/')}}frontend/assets/images/gallery/img-2.png" alt="#" />
                   <a href="https://www.youtube.com/watch?v=gyGsPlt06bo" class="video-popup-img popup-video image-view-btn"><i class="fi fi-br-play"></i></a>
                 </div>
                 <div class="gallery-content">
                   <h4 class="gallery-content-title">
                    বার্ষিক ক্রীড়া অনুষ্ঠানের ছবির __াং_
                   </h4>
                 </div>
               </div>
               <!-- Single Gallery -->
               <div class="single-gallery">
                 <div class="gallery-img">
                   <img src="{{asset('/')}}frontend/assets/images/gallery/img-3.png" alt="#" />
                   <a href="{{asset('/')}}frontend/assets/images/gallery/img-3.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                 </div>
                 <div class="gallery-content">
                   <h4 class="gallery-content-title">বিদ্যালয়ের সামনের ছবি </h4>
                 </div>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="section-bottom-btn">
               <a href="#" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Gallery Area -->

     <!-- School Committe Area -->
     <section class="school-committe-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                স্কুল কমিটির সদস্যবৃন্দ <span class="title-line"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row school-committe-group">
           <!-- Single School Committe -->
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <div class="school-commite-card">
               <div class="school-commite-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-1.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">আব্দুল লতিফ খান </h4>
                 <p class="s-commite-member-designation">(স্কুল সভাপতি) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ জানুয়ারী, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ জানুয়ারী, ২০২৭ </span></li>
                 </ul>
                 <ul class="s-commite-card-social">
                   <li>
                     <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                   </li>
                 </ul>
               </div>
             </div>
           </div>
           <!-- Single School Committe -->
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <div class="school-commite-card">
               <div class="school-commite-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-2.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">হাসমত উল্লাহ </h4>
                 <p class="s-commite-member-designation">(স্কুল সহ-সভাপতি) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ জানুয়ারী, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ জানুয়ারী, ২০২৭ </span></li>
                 </ul>
                 <ul class="s-commite-card-social">
                   <li>
                     <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                   </li>
                 </ul>
               </div>
             </div>
           </div>
           <!-- Single School Committe -->
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <div class="school-commite-card">
               <div class="school-commite-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-3.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">রেজাউল ইসলাম </h4>
                 <p class="s-commite-member-designation">(স্কুল ক্যাশিয়ার) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ জানুয়ারী, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ জানুয়ারী, ২০২৭ </span></li>
                 </ul>
                 <ul class="s-commite-card-social">
                   <li>
                     <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                   </li>
                 </ul>
               </div>
             </div>
           </div>
           <!-- Single School Committe -->
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <div class="school-commite-card">
               <div class="school-commite-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-4.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">মাহবুব আলম </h4>
                 <p class="s-commite-member-designation">(স্কুল সেক্রেটারী) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ জানুয়ারী, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ জানুয়ারী, ২০২৭ </span></li>
                 </ul>
                 <ul class="s-commite-card-social">
                   <li>
                     <a href="#" target="_blank"><i class="icofont-ui-call"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-envelope"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-facebook"></i></a>
                   </li>
                   <li>
                     <a href="#" target="_blank"><i class="icofont-linkedin"></i></a>
                   </li>
                 </ul>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="section-bottom-btn">
               <a href="{{ route('schoolCommittee') }}" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End School Committe Area -->

     <!-- Total School Area -->
     <section class="total-students-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                ছাত্র/ছাত্রীদের পরিসংখান <span class="title-line"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="total-students-group">
               <!-- Single Total Student -->
               <div class="total-students-card">
                 <h3 class="total-students-number counter">120 </h3>
                 <p class="total-students-text">Total Students </p>
                 <span class="total-students-class">Class Ten </span>
               </div>
               <!-- Single Total Student -->
               <div class="total-students-card">
                 <h3 class="total-students-number counter">95 </h3>
                 <p class="total-students-text">Total Students </p>
                 <span class="total-students-class">Class Nine </span>
               </div>
               <!-- Single Total Student -->
               <div class="total-students-card">
                 <h3 class="total-students-number counter">80 </h3>
                 <p class="total-students-text">Total Students </p>
                 <span class="total-students-class">Class Eight </span>
               </div>
               <!-- Single Total Student -->
               <div class="total-students-card">
                 <h3 class="total-students-number counter">160 </h3>
                 <p class="total-students-text">Total Students </p>
                 <span class="total-students-class">Class Seven </span>
               </div>
               <!-- Single Total Student -->
               <div class="total-students-card">
                 <h3 class="total-students-number counter">110 </h3>
                 <p class="total-students-text">Total Students </p>
                 <span class="total-students-class">Class Six </span>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End School Committe Area -->

     <!-- Students Area -->
     <section class="students-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                সেরা ছাত্র/ছাত্রী  <span class="title-line style-2"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="students-slider">
               <!-- Single Student Card -->
               <div class="students-card">
                 <div class="students-card-img">
                   <img src="{{asset('/')}}frontend/assets/images/students-img/img-1.png" alt="#" />
                 </div>
                 <div class="students-card-info">
                   <h4>নাহিদুল ইসলাম </h4>
                   <span>(ক্লাস টেন) </span>
                   <ul>
                     <li>রোল নং: <span>১ </span></li>
                     <li>সময়: <span>২০২৩ </span></li>
                   </ul>
                 </div>
               </div>
               <!-- Single Student Card -->
               <div class="students-card">
                 <div class="students-card-img">
                   <img src="{{asset('/')}}frontend/assets/images/students-img/img-2.png" alt="#" />
                 </div>
                 <div class="students-card-info">
                   <h4>তানিয়া আক্তার </h4>
                   <span>(ক্লাস টেন) </span>
                   <ul>
                     <li>রোল নং: <span>2 </span></li>
                     <li>সময়: <span>২০২৩ </span></li>
                   </ul>
                 </div>
               </div>
               <!-- Single Student Card -->
               <div class="students-card">
                 <div class="students-card-img">
                   <img src="{{asset('/')}}frontend/assets/images/students-img/img-3.png" alt="#" />
                 </div>
                 <div class="students-card-info">
                   <h4>মাজেদুল ইসলাম </h4>
                   <span>(ক্লাস নাইন) </span>
                   <ul>
                     <li>রোল নং: <span>১ </span></li>
                     <li>সময়: <span>২০২৩ </span></li>
                   </ul>
                 </div>
               </div>
               <!-- Single Student Card -->
               <div class="students-card">
                 <div class="students-card-img">
                   <img src="{{asset('/')}}frontend/assets/images/students-img/img-4.png" alt="#" />
                 </div>
                 <div class="students-card-info">
                   <h4>রহমান হোসেন </h4>
                   <span>(ক্লাস নাইন) </span>
                   <ul>
                     <li>রোল নং: <span>2 </span></li>
                     <li>সময়: <span>২০২৩ </span></li>
                   </ul>
                 </div>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="section-bottom-btn">
               <a href="#" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Students Area -->

     <!-- Blog Area -->
     <section class="blog-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                সংবাদ/ব্লগ  <span class="title-line"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <!-- Single Blog -->
           <div class="col-lg-6 col-xl-4 col-md-6 col-12">
             <div class="single-blog">
               <div class="blog-img">
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-1.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    যেভাবে ভালো রেজাল্ট করার __্_ প্রস্তুতি নিবেন!
                   </h4></a>
                 <div class="blog-content-btn">
                   <a href="{{ route('blogDetails') }}" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
                 </div>
               </div>
             </div>
           </div>
           <!-- Single Blog -->
           <div class="col-lg-6 col-xl-4 col-md-6 col-12">
             <div class="single-blog">
               <div class="blog-img">
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-2.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    বিজ্ঞানের সকল রহস্য এবং _ৈ_ি_্_্_
                   </h4></a>
                 <div class="blog-content-btn">
                   <a href="{{ route('blogDetails') }}" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
                 </div>
               </div>
             </div>
           </div>
           <!-- Single Blog -->
           <div class="col-lg-6 col-xl-4 col-md-6 col-12">
             <div class="single-blog">
               <div class="blog-img">
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-3.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    কলেজে ভর্তি হওয়ার পূর্বে _ে___ বৈশিষ্ট তোমার মাঝে থাকা __ি_!
                   </h4></a>
                 <div class="blog-content-btn">
                   <a href="{{ route('blogDetails') }}" class="theme-btn secondary">আরো দেখুন <i class="fi-rr-arrow-right"></i></a>
                 </div>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="section-bottom-btn">
               <a href="{{ route('blog') }}" class="theme-btn secondary">সকল ব্লগ <i class="fi-rr-arrow-right"></i></a>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Blog Area -->

@endsection