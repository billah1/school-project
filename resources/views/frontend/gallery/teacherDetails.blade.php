@extends('frontend.master')


@section('title', 'teacher details Page')

@section('body')
 <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">
                শিক্ষক/শিক্ষিকা বিস্তারিত
               </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="{{ route('home') }}"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="teacher-details.html">শিক্ষক/শিক্ষিকা বিস্তারিত </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Teacher Details Area -->
     <section class="teacher-details-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="teacher-details-widget">
               <div class="teacher-details-img">
                 <img src="{{asset('/')}}frontend/assets/images/teachers/details-img.png" />
               </div>
               <div class="teacher-details-widget-content">
                 <div class="teacher-details-widget-info">
                   <div class="t-details-widget-info-top">
                     <h5>আবদুল্লাহ আল নোমান </h5>
                     <p>(সিনিয়র বাংলা শিক্ষক) </p>
                   </div>
                   <div class="t-details-widget-info-bottom">
                     <div class="t-details-widget-info-bottom-left">
                       <p>পিডিএস আইডি: <span>2016703751 </span></p>
                       <p>যোগদান তারিখ: <span>15 Jan, 2023 </span></p>
                     </div>
                     <div class="t-details-widget-info-bottom-social">
                       <span>যোগাযোগ মাধ্যম </span>
                       <ul>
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
                 <div class="teacher-details-widget-content-main">
                   <h6>
                    বিদ্যালয় প্রসঙ্গে মন্তব্যঃ <span class="title-line"></span>
                   </h6>
                   <p>
                    আমি একজন শিক্ষক হিসেবে, __ি আমার স্কুল সম্পর্কে বেশ __ি_া__
                    __া__ পোষণ করি। আমার স্কুল ___ি সুন্দর ও সুস্থ পরিবেশে
                    মানসম্মত _ি_্_া প্রদান করে। শিক্ষকরা যোগ্য _ অভিজ্ঞ, এবং
                    তারা শিক্ষার্থীদেরকে তাদের __্_ূ_্_ সম্ভাবনায় পৌঁছাতে
                    সাহায্য করার জন্য _্__ি_্_ু_ি__্_। শিক্ষার্থীরা মেধাবী ও
                    উদ্যমী, এবং _া_া স্কুলের সকল কার্যক্রমে অংশগ্রহণ __ে।
                   </p>
                   <span>আমার স্কুলের কিছু নির্দিষ্ট _ি_ যা আমি প্রশংসা করি _া
                    __: </span>
                   <ul>
                     <li>
                      শিক্ষার্থী-শিক্ষক সম্পর্ক: __া_ স্কুলে, শিক্ষার্থী-শিক্ষক
                      সম্পর্ক _ু__ শক্তিশালী। শিক্ষকরা শিক্ষার্থীদের সাথে
                      ব্যক্তিগতভাবে পরিচিত হন এবং _া_ে_ সাফল্য ও ব্যর্থতায়
                      _া_ে_ সমর্থন করেন।
                     </li>
                     <li>
                      শিক্ষার মান: __া_ স্কুলে, শিক্ষার মান খুবই __্_। শিক্ষকরা
                      শিক্ষার্থীদেরকে তাদের _া_্__্__ে_ বিষয়গুলি গভীরভাবে বুঝতে
                      _া_া_্_ করেন।
                     </li>
                     <li>
                      শিক্ষার্থী কার্যক্রম: __া_ স্কুলে, শিক্ষার্থীদের জন্য
                      _ি_ি_্_ ধরণের কার্যক্রম উপলব্ধ রয়েছে। __ কার্যক্রমগুলি
                      শিক্ষার্থীদেরকে তাদের _ে_া ও প্রতিভা বিকাশের সুযোগ __ে
                      দেয়।
                     </li>
                   </ul>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Teacher Details Area -->

     <!-- Related Teachers Area -->
     <section class="related-teachers-area">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                অন্যান্য শিক্ষক/ শিক্ষিকা <span class="title-line style-5"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="related-teachers-slider">
               <!-- Single Slider -->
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
               <!-- Single Slider -->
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
               <!-- Single Slider -->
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
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Related Teachers Area -->

@endsection