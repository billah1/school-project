@extends('frontend.master')


@section('title', 'contact Page')

@section('body')

 <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">
                অধ্যয়নরত শিক্ষার্থীর সংখ্যা
               </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="{{ route('home') }}"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="running-student-data.html">অধ্যয়নরত শিক্ষার্থীর সংখ্যা </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Running Student Data Area -->
     <section class="running-student-data">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-8 col-xl-6 col-12">
             <div class="running-student-data-head">
               <div class="form-group">
                 <label>ক্লাস সিলেক্ট করুন </label>
                 <select style="display: none">
                   <option data-display="ক্লাস নাইন" />ক্লাস নাইন 
                   <option value="1" />ক্লাস ১০ম 
                   <option value="2" />ক্লাস ৯ম 
                   <option value="3" />ক্লাস ৮ম 
                   <option value="4" />ক্লাস ৭ম 
                   <option value="5" />ক্লাস ৬ষ্ঠ 
                 </select>
               </div>
               <div class="form-group">
                 <label>বিভাগ সিলেক্ট করুন </label>
                 <select style="display: none">
                   <option data-display="সকল বিভাগ" />সকল বিভাগ 
                   <option value="1" />বিজ্ঞান 
                   <option value="2" />বাণিজ্য 
                   <option value="3" />মানবিক 
                 </select>
               </div>
               <div class="form-group">
                 <label>শিফট সিলেক্ট করুন </label>
                 <select style="display: none">
                   <option data-display="সকল শিফট" />সকল শিফট 
                   <option value="1" />সকাল 
                   <option value="2" />বিকেল 
                 </select>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="running-student-data-main">
               <table class="running-student-data-table">
                 <thead>
                   <tr>
                     <th scope="col">ক্লাস </th>
                     <th scope="col">শিফট </th>
                     <th scope="col">সেকশন </th>
                     <th scope="col">বিভাগ </th>
                     <th scope="col">ছাত্র </th>
                     <th scope="col">ছাত্রী </th>
                     <th scope="col">মুসলিম </th>
                     <th scope="col">হিন্দু </th>
                     <th scope="col">বৌদ্ধ </th>
                     <th scope="col">খ্রিষ্টান </th>
                     <th scope="col">মুক্তিযোদ্ধার স. সন্তান </th>
                     <th scope="col">প্রতিবন্ধী </th>
                     <th scope="col">সর্বমোট ছাত্র/ ছাত্রী </th>
                   </tr>
                 </thead>
                 <tbody>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Morning </td>
                     <td>A </td>
                     <td>Science </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>15 </td>
                     <td>05 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>5 </td>
                     <td>0 </td>
                     <td>40 </td>
                   </tr>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Morning </td>
                     <td>B </td>
                     <td>Commerce </td>
                     <td>15 </td>
                     <td>15 </td>
                     <td>30 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>30 </td>
                   </tr>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Morning </td>
                     <td>C </td>
                     <td>Humanities </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>15 </td>
                     <td>05 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>5 </td>
                     <td>0 </td>
                     <td>40 </td>
                   </tr>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Day </td>
                     <td>A </td>
                     <td>Science </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>05 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>5 </td>
                     <td>0 </td>
                     <td>40 </td>
                   </tr>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Day </td>
                     <td>B </td>
                     <td>Commerce </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>15 </td>
                     <td>05 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>5 </td>
                     <td>0 </td>
                     <td>40 </td>
                   </tr>
                   <tr>
                     <td scope="row">Nine </td>
                     <td>Day </td>
                     <td>C </td>
                     <td>Humanities </td>
                     <td>20 </td>
                     <td>20 </td>
                     <td>15 </td>
                     <td>05 </td>
                     <td>0 </td>
                     <td>0 </td>
                     <td>5 </td>
                     <td>0 </td>
                     <td>40 </td>
                   </tr>
                 </tbody>
               </table>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Running Student Data Area -->

     <!-- Total Student Data Area -->
     <section class="total-student-data">
       <div class="container">
         <div class="row">
           <div class="col-lg-6 col-xl-12 col-md-8 col-12">
             <div class="total-student-data-inner">
               <div class="single-total-student-data data-btn">
                 <span class="total-student-data-btn">সর্বমোট তথ্যাদি </span>
               </div>
               <div class="single-total-student-data">
                 <ul class="single-total-student-data-list">
                   <li>মোট শিক্ষার্থীর সংখ্যা <span>১৫০০ </span></li>
                   <li>ছেলে <span>১০০০ </span></li>
                   <li>মেয়ে <span>৫০০ </span></li>
                 </ul>
               </div>
               <div class="single-total-student-data">
                 <ul class="single-total-student-data-list">
                   <li>মুসলিম <span>১৪০০ </span></li>
                   <li>হিন্দু <span>৬০ </span></li>
                   <li>বৌদ্ধ <span>৪০ </span></li>
                   <li>খ্রিষ্টান <span>০ </span></li>
                 </ul>
               </div>
               <div class="single-total-student-data">
                 <ul class="single-total-student-data-list">
                   <li>মুক্তিযোদ্ধার সন্তানের সন্তান <span>১০০ </span></li>
                   <li>শারিরিক প্রতিবন্ধি <span>৬০ </span></li>
                 </ul>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Total Student Data Area -->


@endsection