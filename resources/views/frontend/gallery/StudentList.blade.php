@extends('frontend.master')


@section('title', 'contact Page')

@section('body')

     <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-10 col-xl-6 col-md-10 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">
                অধ্যয়নরত শিক্ষার্থীর তালিকা
               </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="student-list.html">অধ্যয়নরত শিক্ষার্থীর তালিকা </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Student List Area -->
     <section class="student-list-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-10 col-xl-7 col-12">
             <div class="running-student-data-head">
               <div class="form-group">
                 <label>শিক্ষাবর্ষ </label>
                 <select style="display: none">
                   <option data-display="2023" />2023 
                   <option value="1" />2022 
                   <option value="2" />2021 
                   <option value="3" />2020 
                   <option value="4" />2019 
                 </select>
               </div>
               <div class="form-group">
                 <label>ক্লাস নির্বাচন করুন </label>
                 <select style="display: none">
                   <option data-display="সকল বিভাগ" />ক্লাস নাইন 
                   <option value="1" />ক্লাস ১০ম 
                   <option value="2" />ক্লাস ৯ম 
                   <option value="3" />ক্লাস ৮ম 
                   <option value="5" />ক্লাস ৮ম 
                   <option value="6" />ক্লাস ৭ম 
                   <option value="7" />ক্লাস ৬ষ্ঠ 
                 </select>
               </div>
               <div class="form-group">
                 <label>শিফট নির্বাচন করুন </label>
                 <select style="display: none">
                   <option data-display="সকাল" />সকাল 
                   <option value="1" />বিকেল 
                 </select>
               </div>
               <div class="form-group">
                 <label>সেকশন নির্বাচন করুন </label>
                 <select style="display: none">
                   <option data-display="Section A" />Section A 
                   <option value="1" />Section B 
                   <option value="2" />Section C 
                 </select>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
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
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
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
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-3.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>মাজেদুল ইসলাম </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৩ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-4.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>রহমান হোসেন </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৪ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-5.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>কাজল হাসান </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৫ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-6.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>রাতুল সরকার </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৬ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-7.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>মেহেদি হাসান ইমন </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৭ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-8.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>হাসনাত শাহরিয়ার </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৮ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-9.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>রাকিবুল ইসলাম </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>৯ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-10.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>সানজিদা আক্তার </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১০ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-11.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>সনিয়া আক্তার </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১১ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-12.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>রুবিনা খাতুন </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১২ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-13.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>তাসনিম জারা </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১৩ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-14.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>সানজিদা আক্তার </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১৪ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-15.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>মাজেদুল ইসলাম </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১৫ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
           <div class="col-lg-4 col-xl-3 col-md-6 col-12">
             <!-- Single Student Card -->
             <div class="students-card">
               <div class="students-card-img">
                 <img src="{{asset('/')}}frontend/assets/images/students-img/img-16.png" alt="#" />
               </div>
               <div class="students-card-info">
                 <h4>রাকিবুল ইসলাম </h4>
                 <span>(ক্লাস নাইন) </span>
                 <ul>
                   <li>রোল নং: <span>১৬ </span></li>
                   <li>সময়: <span>২০২৩ </span></li>
                 </ul>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Student List Area -->

@endsection