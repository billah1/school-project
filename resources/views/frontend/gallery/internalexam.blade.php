@extends('frontend.master')


@section('title','school internal exam Page')

@section('body')

   <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-8 col-xl-6 col-md-10 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">
                বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা
               </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="public-exam.html">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Public Exam Data Area -->
     <section class="school-internal-exam running-student-data">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-10 col-xl-6 col-md-10 col-12">
             <div class="running-student-data-head">
               <div class="form-group">
                 <label>শিক্ষাবর্ষ </label>
                 <select style="display: none">
                   <option data-display="২০২৩" />২০২৩ 
                   <option value="1" />২০২২ 
                   <option value="2" />২০২১ 
                   <option value="3" />২০২০ 
                   <option value="4" />২০১৯ 
                 </select>
               </div>
               <div class="form-group">
                 <label>পরীক্ষার নাম নির্বাচন করুন </label>
                 <select style="display: none">
                   <option data-display="সকল পরীক্ষা" />সকল পরীক্ষা 
                   <option value="1" />এইচএসসি 
                   <option value="2" />এসএসসি 
                   <option value="3" />জেএসসি 
                   <option value="5" />পিএসসি 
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
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="school-internal-exam-main running-student-data-main">
               <table class="school-internal-exam-table running-student-data-table">
                 <thead>
                   <tr>
                     <th scope="col" style="text-align: left">পরীক্ষার নাম </th>
                     <th scope="col">শ্রেণীর নাম </th>
                     <th scope="col">সাল </th>
                     <th scope="col">সর্বোমোট পরীক্ষার্থী </th>
                     <th scope="col">সর্বোমোট উত্তীর্ণ </th>
                     <th scope="col">সর্বোমোট অকৃতকার্য </th>
                     <th scope="col">পাসের হার </th>
                     <th scope="col" style="text-align: left">কার্যকলাপ </th>
                   </tr>
                 </thead>
                 <tbody>
                   <tr>
                     <td scope="row" style="text-align: left">
                      ১ম সাময়িক __ী_্_া
                     </td>
                     <td>নবম শ্রেণী </td>
                     <td>২০২৩ </td>
                     <td>২০০ </td>
                     <td>১৮০ </td>
                     <td>২০ </td>
                     <td>৮৫% </td>
                     <td style="text-align: left">
                       <a href="#" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                     </td>
                   </tr>
                   <tr>
                     <td scope="row" style="text-align: left">
                      ২য় সাময়িক __ী_্_া
                     </td>
                     <td>নবম শ্রেণী </td>
                     <td>২০২৩ </td>
                     <td>২০০ </td>
                     <td>১৯০ </td>
                     <td>২০ </td>
                     <td>৯৫% </td>
                     <td style="text-align: left">
                       <a href="#" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                     </td>
                   </tr>
                   <tr>
                     <td scope="row" style="text-align: left">
                      বার্ষিক পরীক্ষা
                     </td>
                     <td>নবম শ্রেণী </td>
                     <td>২০২৩ </td>
                     <td>২০০ </td>
                     <td>১৮০ </td>
                     <td>২০ </td>
                     <td>৯৫% </td>
                     <td style="text-align: left">
                       <a href="#" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                     </td>
                   </tr>
                 </tbody>
               </table>
             </div>
           </div>
         </div>
       </div>
     </section>
    


@endsection