
@extends('frontend.master')


@section('title', 'notice board Deatils Page')

@section('body')
  <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">নোটিশ বোর্ড </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="{{ route('home') }}"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="notice-board.html">নোটিশ বোর্ড </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <section class="notice-board-details">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="n-board-details-topbar">
               <div class="n-board-details-topbar-left">
                 <div class="n-board-details-topbar-btn">
                   <a href="notice-board.html" class="theme-btn secondary"><i class="fi-rr-arrow-left"></i>নোটিশে ফিরুন </a>
                 </div>
                 <h6 class="n-board-details-topbar-title">
                  সকল _্_ে_ী_ প্রথম সাময়িক পরীক্ষা ২০২৩ __ প্রসঙ্গে বিজ্ঞপ্তি
                 </h6>
               </div>
               <div class="n-board-details-topbar-right">
                 <a href="#" download="" class="theme-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
               </div>
             </div>
             <div class="n-board-details-content-widget">
               <div class="n-board-details-content-widget-top">
                 <h5>বিশেষ বিজ্ঞপ্তি! </h5>
                 <h6>বিষয়: সকল শ্রেণীর প্রথম _া__ি_ পরীক্ষা ২০২৩ </h6>
                 <p>
                  অত্র _ি_্_া__ে_ সকল শ্রেণীর প্রথম সাময়িক __ী_্_া ২০২৩ আগামী
                  ২০২৩ সালের ২২ সেপ্টেম্বর থেকে _ু_ু হবে। পরীক্ষা চলবে ২০২৩
                  সালের ২৮ সেপ্টেম্বর __্__্_। পরীক্ষার সময়সূচি নিম্নরূপ:
                 </p>
               </div>
               <div class="n-board-content-table-main">
                 <table class="n-board-content-table">
                   <thead>
                     <tr>
                       <th scope="col">শ্রেণী </th>
                       <th scope="col">তারিখ </th>
                       <th scope="col">সময় </th>
                     </tr>
                   </thead>
                   <tbody>
                     <tr>
                       <td scope="row">১০ম </td>
                       <td>০১ মার্চ, ২০২৩ </td>
                       <td>সকাল ৯টা থেকে ১২টা </td>
                     </tr>
                     <tr>
                       <td scope="row">৯ম </td>
                       <td>০১ মার্চ, ২০২৩ </td>
                       <td>দুপুর ১২টা থেকে ৩টা </td>
                     </tr>
                     <tr>
                       <td scope="row">৮ম </td>
                       <td>০১ মার্চ, ২০২৩ </td>
                       <td>সকাল ৯টা থেকে ১২টা </td>
                     </tr>
                     <tr>
                       <td scope="row">৭ম </td>
                       <td>০১ মার্চ, ২০২৩ </td>
                       <td>সকাল ১২টা থেকে ৩টা </td>
                     </tr>
                     <tr>
                       <td scope="row">৬ষ্ঠ </td>
                       <td>০১ মার্চ, ২০২৩ </td>
                       <td>সকাল ৯টা থেকে ১২টা </td>
                     </tr>
                   </tbody>
                 </table>
               </div>
               <div class="n-board-details-content-widget-bottom">
                 <h6>পরীক্ষার্থীদের নির্দেশাবলী: </h6>
                 <ul>
                   <li>
                    পরীক্ষার হলে অবশ্যই নির্ধারিত ___ে_ পূর্বে উপস্থিত হতে হবে।
                   </li>
                   <li>
                    পরীক্ষার হলে কোন প্রকার _ো_া__ ফোন, ক্যালকুলেটর, ইত্যাদি
                    অনুমোদিত নয়।
                   </li>
                   <li>পরীক্ষার হলে কোন প্রকার ___া___ করা যাবে না। </li>
                 </ul>
                 <p>
                  পরীক্ষার ____ূ_ি অনুযায়ী পরীক্ষায় অংশগ্রহণ করার __্_ সকল
                  পরীক্ষার্থীদের _ি_্_ে_ দেওয়া হল।
                 </p>
                 <span>প্রধান শিক্ষক, <br />
                  এক্সওয়াইজেধ _্_ু_ এবং কলেজ </span>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>



@endsection