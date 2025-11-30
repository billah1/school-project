@extends('frontend.master')


@section('title', 'message Page')

@section('body')
  <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-8 col-xl-6 col-md-10 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">সংবাদ/ ব্লগ সমূহ </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li>
                   <a href="blog.html">সংবাদ/ ব্লগ </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="blog-details.html">যেভাবে ভালো রেজাল্ট করার __্_ প্রস্তুতি নিবেন! </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Blog Details Area -->
     <section class="blog-details-area">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="blog-details-inner">
               <div class="blog-details-head">
                 <a href="blog.html" class="blog-details-head-btn theme-btn secondary"><i class="fi-rr-arrow-left"></i>ব্লগে ফিরেয়ে যান </a>
                 <h5 class="blog-details-head-title">
                  যেভাবে _া_ো রেজাল্ট করার জন্য প্রস্তুতি _ি_ে_!
                 </h5>
                 <p class="blog-details-head-date">
                  Date: <span>15 Sep, 2023 </span>
                 </p>
               </div>
               <div class="blog-details-img">
                 <img src="{{asset('/')}}frontend/assets/images/blog/blog-details.png" alt="#" />
               </div>
               <div class="blog-details-info">
                 <div class="row">
                   <div class="col-lg-8 col-12">
                     <div class="blog-details-info-inner">
                       <p>
                        __ী_্_া_ প্রস্তুতি নেওয়া একটি কঠিন _া_, তবে এটি একটি
                        গুরুত্বপূর্ণ কাজও। ভালো _ে_া_্_ করার জন্য প্রয়োজনীয়
                        প্রস্তুতি নিলে আপনি ___া_ লক্ষ্য অর্জন করতে পারবেন।
                       </p>
                       <div class="blog-details-info-widget">
                         <span>ভালো রেজাল্ট করার জন্য _্__্_ু_ি নেওয়ার কিছু
                          টিপস: </span>
                         <ul>
                           <li>
                            লক্ষ্য _ি_্_া__ করুন: প্রথমে আপনার লক্ষ্য _ী তা
                            নির্ধারণ __ু_। আপনি কোন পরীক্ষায় অংশগ্রহণ ___ে চান
                            এবং __ ভালো রেজাল্ট করতে চান? __্_্_ নির্ধারণ করলে
                            ___ি প্রস্তুতির জন্য একটি সঠিক __ি__্__া তৈরি করতে
                            _া__ে_।
                           </li>
                           <li>
                            পরীক্ষার _ি_ে_া_ অধ্যয়ন করুন: পরীক্ষার সিলেবাস
                            ভালোভাবে বুঝুন এবং _ো_ বিষয়গুলিতে বেশি গুরুত্ব দিতে
                            হবে তা নির্ধারণ __ু_। সিলেবাসের আলোকে একটি রুটিন
                            তৈরি করুন এবং _ে_ অনুযায়ী পড়াশোনা করুন।
                           </li>
                           <li>
                            নিয়মিত __়া_ো_া করুন: ভালো রেজাল্ট করার __্_
                            নিয়মিত পড়াশোনা __া অত্যন্ত গুরুত্বপূর্ণ। প্রতিদিন
                            নির্দিষ্ট সময় পড়াশোনা করার __্_া_ গড়ে তুলুন।
                           </li>
                           <li>
                            প্রশ্ন-উত্তর __ু_ী__ করুন: পরীক্ষার আগে প্রচুর
                            পরিমাণে প্রশ্ন-উত্তর অনুশীলন __ু_। এতে আপনি পরীক্ষার
                            ধরন সম্পর্কে ভালো ধারণা _া_ে_ এবং উত্তর দেওয়ার
                            দক্ষতা বাড়বে।
                           </li>
                           <li>
                            পরীক্ষার __ে বিষয়বস্তু রিভিউ করুন: পরীক্ষার __ে
                            বিষয়বস্তু রিভিউ __ে নিন। এতে আপনি পরীক্ষায় _া_ো
                            করবেন।
                           </li>
                           <li>
                            পর্যাপ্ত _ু_ নিন: পরীক্ষার আগে পর্যাপ্ত _ু_ নিন। ঘুম
                            _া_ো না হলে পড়াশোনা ঠিকমতো _ু__ে পারবেন না।
                           </li>
                           <li>
                            স্বাস্থ্যকর _া_া_ খান: স্বাস্থ্যকর খাবার খেয়ে
                            শরীরকে সুস্থ রাখুন। __ে পড়াশোনা করার ক্ষমতা বাড়বে।
                           </li>
                           <li>
                            পর্যাপ্ত _ি_্_া_ নিন: পড়াশোনা করার পাশাপাশি
                            পর্যাপ্ত বিশ্রাম নিন। __ে মানসিক ও শারীরিকভাবে সুস্থ
                            থাকবেন।
                           </li>
                           <li>
                            পরীক্ষার _া_ কমিয়ে আনুন: পরীক্ষার চাপ __ি_়ে আনুন।
                            চাপ _া__ে ভালোভাবে পড়াশোনা পারবেন না।
                           </li>
                         </ul>
                       </div>
                       <div class="blog-details-info-widget">
                         <span>পরীক্ষার প্রস্তুতির কিছু অতিরিক্ত _ি__: </span>
                         <ul>
                           <li>
                            সঠিক __ এবং রিসোর্স ব্যবহার করুন: __ী_্_া_ জন্য সঠিক
                            __ এবং রিসোর্স ব্যবহার করুন। __ে আপনি দ্রুত এবং সহজে
                            পড়াশোনা করতে পারবেন।
                           </li>
                           <li>
                            বন্ধু _া সহপাঠীদের সাথে পড়াশোনা করুন: __্_ু বা
                            সহপাঠীদের _া_ে পড়াশোনা করলে আপনি একে ___ে_ কাছ থেকে
                            _ি__ে পারবেন এবং পড়াশোনা করতে ___ মজা পাবেন।
                           </li>
                           <li>
                            পরীক্ষার __্_ একটি পড়াশোনা কক্ষ তৈরি __ু_: একটি
                            পড়াশোনা __্_ তৈরি করুন যেখানে আপনি __ো_ো_ সহকারে
                            পড়াশোনা ___ে পারবেন।
                           </li>
                           <li>
                            পরীক্ষার _্__্_ু_ি_ জন্য একটি সময়সূচী তৈরি __ু_:
                            পরীক্ষার প্রস্তুতির __্_ একটি সময়সূচী তৈরি করুন __ং
                            সেই অনুযায়ী __়া_ো_া করুন।
                           </li>
                         </ul>
                       </div>
                       <div class="blog-details-info-widget">
                         <span>পরীক্ষায় ভালো করার জন্য _ি_ু পরামর্শ: </span>
                         <ul>
                           <li>
                            পরীক্ষার __ে মনোযোগ দিন: পরীক্ষার হলে __ো_ো_ দিয়ে
                            প্রশ্ন __়ু_ এবং যথাসম্ভব সঠিক উত্তর _ি_।
                           </li>
                           <li>
                            সময়ের __ি_ ব্যবহার করুন: পরীক্ষার হলে ___়ে_ সঠিক
                            ব্যবহার __ু_। প্রতিটি প্রশ্নের জন্য যথেষ্ট ___় নিন
                            এবং _া_়া_ু_়ো করে উত্তর দেবেন না।
                           </li>
                           <li>
                            নিজের __্_ি এবং দুর্বলতা সম্পর্কে সচেতন _া_ু_: নিজের
                            শক্তি __ং দুর্বলতা সম্পর্কে সচেতন থাকুন __ং সেই
                            অনুযায়ী _্__্_ে_ উত্তর দিন।
                           </li>
                           <li>
                            পরীক্ষার __ে নিজের উত্তরপত্র পুনর্বিবেচনা করুন:
                            পরীক্ষার পরে নিজের __্____্_ পুনর্বিবেচনা করুন এবং
                            ভুলগুলো সংশোধন করুন।
                           </li>
                         </ul>
                       </div>
                       <p class="m-0">
                        __ টিপসগুলি অনুসরণ করে আপনি _া_ো রেজাল্ট করার জন্য
                        প্রস্তুত হতে পারবেন।
                       </p>
                     </div>
                   </div>
                   <div class="col-lg-4 col-md-8 col-12">
                     <div class="blog-details-sidebar">
                       <h4 class="home-sidebar-widget-title">
                         <img src="{{asset('/')}}frontend/assets/images/icons/comment.svg" alt="#" />সম্পর্কিত সংবাদ/ব্লগ
                       </h4>
                       <!-- Sidebar Widget List -->
                       <div class="sidebar-widget-list">
                         <div class="sidebar-widget-list-content">
                           <img src="{{asset('/')}}frontend/assets/images/icons/book-2.svg" alt="#" />
                           <p>
                            আগামীকাল __া_ স্বাধীনতা দিবস উপলক্ষে স্কুল __ং কলেজ
                            বন্ধ _া_..
                           </p>
                         </div>
                         <div class="sidebar-widget-list-btn">
                           <a href="blog-details.html" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                         </div>
                       </div>
                       <!-- Sidebar Widget List -->
                       <div class="sidebar-widget-list">
                         <div class="sidebar-widget-list-content">
                           <img src="{{asset('/')}}frontend/assets/images/icons/book-2.svg" alt="#" />
                           <p>বিজ্ঞানের সকল রহস্য এবং _ৈ_ি_্_্_ </p>
                         </div>
                         <div class="sidebar-widget-list-btn">
                           <a href="blog-details.html" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                         </div>
                       </div>
                       <!-- Sidebar Widget List -->
                       <div class="sidebar-widget-list">
                         <div class="sidebar-widget-list-content">
                           <img src="{{asset('/')}}frontend/assets/images/icons/book-2.svg" alt="#" />
                           <p>
                            কলেজে __্_ি হওয়ার পূর্বে যেসকল বৈশিষ্ট _ো_া_ মাঝে
                            থাকা __ি_!
                           </p>
                         </div>
                         <div class="sidebar-widget-list-btn">
                           <a href="blog-details.html" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                         </div>
                       </div>
                       <!-- Sidebar Widget List -->
                       <div class="sidebar-widget-list">
                         <div class="sidebar-widget-list-content">
                           <img src="{{asset('/')}}frontend/assets/images/icons/book-2.svg" alt="#" />
                           <p>গতিনের সূত্র মনে রাখার ___ কৌশল </p>
                         </div>
                         <div class="sidebar-widget-list-btn">
                           <a href="blog-details.html" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                         </div>
                       </div>
                       <!-- Sidebar Widget List -->
                       <div class="sidebar-widget-list">
                         <div class="sidebar-widget-list-content">
                           <img src="{{asset('/')}}frontend/assets/images/icons/book-2.svg" alt="#" />
                           <p>মানব জীবনের যতসব আজব _া_ি__ি </p>
                         </div>
                         <div class="sidebar-widget-list-btn">
                           <a href="blog-details.html" target="_blank" class="theme-btn secondary">বিস্তারিত </a>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Blog Details Area -->

@endsection