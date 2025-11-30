@extends('frontend.master')


@section('title', 'school committee  Page')

@section('body')

 <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">স্কুল কমিটি সদস্যবৃন্দ </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="school-committee.html">স্কুল কমিটি </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- School Committe Area -->
     <section class="school-committe-area school-committe-page section-padding">
       <div class="container">
         <div class="row">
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
           <!-- Single School Committe -->
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <div class="school-commite-card">
               <div class="school-commite-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-5.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">জাকির হোসেন </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-6.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">রোকেয়া খাতুন </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-7.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">জিয়াউল হক </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-8.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">কাজল মিয়া </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-9.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">রহমত উল্লাহ </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-10.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">শাহ আলম বকশী </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-11.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">মেহেরাজ সরকার </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
                 <img src="{{asset('/')}}frontend/assets/images/school-committe/img-12.png" alt="#" />
               </div>
               <div class="school-commite-card-info">
                 <h4 class="s-commite-member-name">আবদুস সামাদ </h4>
                 <p class="s-commite-member-designation">(স্কুল সদস্য) </p>
                 <ul class="s-commite-card-info-list">
                   <li>সদস্য যোগদান: <span>১ মার্চ, ২০২২ </span></li>
                   <li>সদস্য মেয়াদকাল: <span>১ মার্চ, ২০২৭ </span></li>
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
       </div>
     </section>
     <!-- End School Committe Area -->

@endsection