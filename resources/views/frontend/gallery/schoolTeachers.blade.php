@extends('frontend.master')


@section('title', 'school teacher  Page')

@section('body')


     <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">স্কুল শিক্ষক/শিক্ষিকা </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="{{ route('home') }}"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="{{ route('schoolTeachers') }}">শিক্ষক/শিক্ষিকা </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Teachers Area -->
     <section class="teachers-area teachers-page section-padding">
       <div class="container">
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
                   <p class="teachers-designation">(সিনিয়র বাংলা শিক্ষক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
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
                   <p class="teachers-designation">(সিনিয়র ইংরেজি শিক্ষক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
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
                   <p class="teachers-designation">(সিনিয়র বিজ্ঞান শিক্ষিকা) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-5.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">শ্রাবণী সরকার </h4>
                   <p class="teachers-designation">(সিনিয়র বাংলা শিক্ষিকা) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-6.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">হেমায়েত খান </h4>
                   <p class="teachers-designation">(সিনিয়র বাংলা শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-7.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">জাকির হোসেন </h4>
                   <p class="teachers-designation">(সহযোগী ইংরেজি শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-8.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">আরাফাত উল্লাহ </h4>
                   <p class="teachers-designation">(সিনিয়র বিজ্ঞান শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-9.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">নান্টু মিয়া </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-10.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">আবুল কালাম </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-11.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">জাহিদুল ইসলাম </h4>
                   <p class="teachers-designation">(আইসিটি শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-12.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">রায়হান হোসেন </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-13.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">মাহমুদুল ইসলাম </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-14.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">রুবিনা সরকার </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
               <!-- Single Teachers Card -->
               <div class="single-teachers">
                 <div class="teachers-img">
                   <img src="{{asset('/')}}frontend/assets/images/teachers/img-15.png" alt="#" />
                 </div>
                 <div class="teachers-content">
                   <h4 class="teachers-name">তাহমিনা আক্তার </h4>
                   <p class="teachers-designation">(সাধারণ শিক্ষিক) </p>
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
                     <a href="teacher-details.html" class="theme-btn secondary">বিস্তারিত <i class="fi-rr-arrow-right"></i></a>
                   </div>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Teachers Area -->


@endsection