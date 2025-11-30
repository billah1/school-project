<!DOCTYPE html>
 <html class="no-js" lang="ZXX">
   <head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
     <!-- Meta Tags -->
     <meta charset="utf-8" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />
     <meta name="keywords" content="Site keywords here" />
     <meta name="description" content="XYZ School & College offers a high-quality education for students of all ages, from kindergarten to college. With a strong academic curriculum and experienced faculty, XYZ School & College prepares students for success in their future careers and personal lives." />
     <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

     <!-- Site Title -->
     <title>XYZ School & College - Bangla E-School Template </title>


        @include('frontend.includes.style')
   </head>

   <body>

     <!-- Preloader  -->
     <div id="preloader">
       <div class="preloader-main">
         <div></div>
         <div></div>
         <div></div>
         <div></div>
       </div>
     </div>
     <!-- End Preloader  -->

     <!-- Back to top start -->
     <div class="progress-wrap">
       <svg class="progress-circle svg-content" width="100%" height="100%" viewbox="-1 -1 102 102">
         <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
       </svg>
     </div>
     <!-- Back to top end -->

     <!-- Mobile Menu Modal -->
     <div class="modal mobile-menu-modal offcanvas-modal fade" id="offcanvas-modal">
       <div class="modal-dialog offcanvas-dialog">
         <div class="modal-content">
           <div class="modal-header offcanvas-header">
             <!-- offcanvas-logo-start -->
             <div class="offcanvas-logo">
               <a href="index.html"><img src="{{asset('/')}}frontend/assets/images/logo.svg" alt="#" /></a>
             </div>
             <!-- offcanvas-logo-end -->
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
               <i class="fi fi-ss-cross"></i>
             </button>
           </div>
           <div class="mobile-menu-modal-main-body">
             <!-- offcanvas-menu start -->
             <nav id="offcanvas-menu" class="navigation offcanvas-menu">
               <ul id="nav mobile-nav" class="list-none offcanvas-men-list">
                 <li>
                   <a href="index.html">মূলপাতা </a>
                 </li>
                 <li>
                   <a class="menu-arrow" href="#">পরিচিতি </a>
                   <ul class="sub-menu">
                     <li>
                       <a href="about.html">প্রতিষ্ঠান পরিচিতি </a>
                     </li>
                     <li>
                       <a href="school-information.html">বিদ্যালয়ের তথ্যাদি </a>
                     </li>
                     <li>
                       <a href="corner-message.html">স্কুল পরিচালকদের বাণী </a>
                     </li>
                   </ul>
                 </li>
                 <li>
                   <a class="menu-arrow" href="#">জনবল </a>
                   <ul class="sub-menu">
                     <li>
                       <a href="school-teachers.html">শিক্ষক/শিক্ষিকা </a>
                     </li>
                     <li>
                       <a href="school-committee.html">স্কুল কমিটি সদস্যবৃন্দ </a>
                     </li>
                   </ul>
                 </li>
                 <li>
                   <a class="menu-arrow" href="#">শিক্ষার্থী </a>
                   <ul class="sub-menu">
                     <li>
                       <a href="running-student-data.html">অধ্যয়নরত শিক্ষার্থীর সংখ্যা </a>
                     </li>
                     <li>
                       <a href="student-list.html">অধ্যয়নরত শিক্ষার্থীর তালিকা </a>
                     </li>
                   </ul>
                 </li>
                 <li>
                   <a class="menu-arrow" href="#">পরীক্ষার ফলাফল </a>
                   <ul class="sub-menu">
                     <li>
                       <a href="public-exam.html">পাবলিক পরীক্ষা </a>
                     </li>
                     <li>
                       <a href="school-internal-exam.html">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা </a>
                     </li>
                   </ul>
                 </li>
                 <li><a href="gallery.html">ছবির গ্যালারী </a></li>
                 <li><a href="contact.html">যোগাযোগ </a></li>
               </ul>
             </nav>
           </div>
           <div class="mobile-menu-modal-main-bottom">
             <div class="topbar-school-info">
               <ul class="topbar-school-info-list">
                 <li>EIIN No: <span>121314 </span></li>
                 <li>School code: <span>123456 </span></li>
                 <li>Reg. No: <span>121314151617 </span></li>
               </ul>
             </div>
             <!-- offcanvas-menu end -->
             <div class="mobile-menu-modal-bottom header-menu-btn">
               <a href="#" class="theme-btn"><span><i class="fi fi-rs-sign-in-alt"></i>Login </span></a>
             </div>
           </div>
         </div>
       </div>
     </div>
     <!-- End Mobile Menu Modal -->

     <!-- Topbar Area -->
     
      @include('frontend.includes.topbar')
     <!-- End Topbar Area -->

     <!-- Header Area -->
    @include('frontend.includes.header')
     <!-- End Header Area -->

    @yield('body')

     <!-- Footer Area -->
     
     @include('frontend.includes.footer')
     <!-- End Footer Area -->
     @include('frontend.includes.script')

     
   </body>
 </html>
 