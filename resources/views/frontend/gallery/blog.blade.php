@extends('frontend.master')


@section('title', 'blog Page')

@section('body')


<!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">সংবাদ/ ব্লগ সমূহ </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="blog.html">সংবাদ/ ব্লগ </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Blog Page Area -->
     <section class="blog-page-area">
       <div class="container">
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
           <!-- Single Blog -->
           <div class="col-lg-6 col-xl-4 col-md-6 col-12">
             <div class="single-blog">
               <div class="blog-img">
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-4.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    গতিনের সূত্র মনে রাখার ___ কৌশল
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
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-5.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    মানব জীবনের যতসব আজব _া_ি__ি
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
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-6.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    একজন ভালো ছাত্র/ছাত্রীর বৈশিষ্ট্য __ূ_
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
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-7.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    ইংরেজীতে ভালো করার কলাকৌশল __ূ_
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
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-8.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    সহযে অংক কশার ১০ _ি টিপস! যেগুলো আমাদের দেখা __ি_।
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
                 <img src="{{asset('/')}}frontend/assets/images/blog/img-9.png" alt="#" />
               </div>
               <div class="blog-content">
                 <ul class="blog-meta">
                   <li>Post by: <span>Admin </span></li>
                   <li>Date: <span>15 Sep, 2023 </span></li>
                 </ul>
                 <a href="{{ route('blogDetails') }}">
                   <h4 class="blog-content-title">
                    আইসিটির HTML, CSS শেখার _্__ো__ী_ সাইট সমূহ!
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
             <div class="blog-page-bottom-btn">
               <a href="#" class="theme-btn secondary"><i class="fi-rr-spinner-alt"></i>আরো ব্লগসমূহ </a>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Blog Page Area -->

     @endsection