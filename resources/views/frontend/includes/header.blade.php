 <header id="active-sticky" class="header-area">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="header-inner">
               <div class="row align-items-center">
                 <div class="col-lg-8 col-xl-3 col-md-8 col-8">
                   <div class="header-logo">
                     <a href="{{ route('home') }}"><img src="{{asset('/')}}frontend/assets/images/logo.svg" alt="#" /></a>
                   </div>
                 </div>
                 <div class="col-lg-4 col-xl-9 col-md-4 col-4">
                   <div class="header-right">
                     <div class="header-menu d-none d-lg-block">
                       <nav class="navigation">
                         <ul class="header-menu-list">
                           <li class="active">
                             <a href="{{ route('home') }}">মূলপাতা </a>
                           </li>
                           <li>
                             <a href="about.html">পরিচিতি <i class="fi-rr-angle-small-down"></i></a>
                             <ul class="sub-menu">
                               <li>
                                 <a href="{{ route('about') }}">প্রতিষ্ঠান পরিচিতি </a>
                               </li>
                               <li>
                                 <a href="{{ route('schoolInformation') }}">বিদ্যালয়ের তথ্যাদি </a>
                               </li>
                               <li>
                                 <a href="{{ route('cornerMessage') }}">স্কুল পরিচালকদের বাণী </a>
                               </li>
                             </ul>
                           </li>
                           <li>
                             <a href="manpower.html">জনবল <i class="fi-rr-angle-small-down"></i></a>
                             <ul class="sub-menu">
                               <li>
                                 <a href="{{ route('schoolTeachers') }}">শিক্ষক/শিক্ষিকা </a>
                               </li>
                               <li>
                                 <a href="{{ route('schoolCommittee') }}">স্কুল কমিটি সদস্যবৃন্দ </a>
                               </li>
                             </ul>
                           </li>
                           <li>
                             <a href="students.html">শিক্ষার্থী <i class="fi-rr-angle-small-down"></i></a>
                             <ul class="sub-menu">
                               <li>
                                 <a href="{{ route('runningStudent') }}">অধ্যয়নরত শিক্ষার্থীর সংখ্যা </a>
                               </li>
                               <li>
                                 <a href="{{ route('StudentList') }}">অধ্যয়নরত শিক্ষার্থীর তালিকা </a>
                               </li>
                             </ul>
                           </li>
                           <li>
                             <a href="exam-result.html">পরীক্ষার ফলাফল <i class="fi-rr-angle-small-down"></i></a>
                             <ul class="sub-menu">
                               <li>
                                 <a href="{{ route('exam') }}">পাবলিক পরীক্ষা </a>
                               </li>
                               <li>
                                 <a href="{{ route('internalexam') }}">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা </a>
                               </li>
                             </ul>
                           </li>
                           <li>
                             <a href="{{ route('gallery') }}">ছবির গ্যালারী </a>
                           </li>
                           <li>
                             <a href="{{ route('contact') }}">যোগাযোগ </a>
                           </li>
                         </ul>
                       </nav>
                     </div>
                     <div class="header-menu-btn">
                       <a href="#" class="theme-btn"><i class="fi fi-rs-sign-in-alt"></i>Login </a>
                     </div>
                   </div>
                   <!-- Mobile Menu Button -->
                   <button type="button" class="mobile-menu-offcanvas-toggler d-lg-none" data-bs-toggle="modal" data-bs-target="#offcanvas-modal">
                     <span class="line"></span>
                     <span class="line"></span>
                     <span class="line"></span>
                   </button>
                   <!-- End Mobile Menu Button -->
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </header>