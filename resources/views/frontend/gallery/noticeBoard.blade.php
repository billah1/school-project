@extends('frontend.master')


@section('title', 'notice board Page')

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
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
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

     <!-- Notice Board Area -->
     <section class="notice-board-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-12">
             <!-- Tab Menu -->
             <div class="notice-board-tab-menu">
               <div class="list-group" id="list-tab" role="tablist">
                 <a class="list-group-item active" data-bs-toggle="list" href="#tab1" role="tab">
                  সকল _ো_ি_
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab2" role="tab">
                  ভর্তি _ং_্_া_্_
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab3" role="tab">
                  পরীক্ষা _ং_্_া_্_
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab4" role="tab">
                  ছুটি _ং_্_া_্_
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab5" role="tab">
                  জাতীয়
                 </a>
               </div>
             </div>
           </div>
           <div class="col-12">
             <!-- Tab Details -->
             <div class="notice-board-tab-details">
               <div class="tab-content" id="nav-tabContent">
                 <!-- Tab One -->
                 <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                   <table class="all-notice-table">
                     <thead>
                       <tr>
                         <th scope="col">ক্রমিক </th>
                         <th scope="col">বিষয় </th>
                         <th scope="col">তারিখ এবং সময় </th>
                         <th scope="col">কার্যকলাপ </th>
                       </tr>
                     </thead>
                     <tbody>
                       <tr>
                         <td scope="row">০১ </td>
                         <td>
                           <span class="notice-table-subject">
                            সকল _্_ে_ী_ প্রথম সাময়িক পরীক্ষা ২০২৩ __ প্রসঙ্গে
                            বিজ্ঞপ্তি </span>
                         </td>
                         <td>16 Sep, 2023 10:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০২ </td>
                         <td>
                           <span class="notice-table-subject">
                            মহান _্_া_ী__া দিবস উপলক্ষে স্কুল বন্ধ
                            প্রসঙ্গে </span>
                         </td>
                         <td>25 Mar, 2023 09:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৩ </td>
                         <td>
                           <span class="notice-table-subject">
                            গ্রীষ্মকালীন _্_ু_ এবং কলেজ বন্ধ প্রসঙ্গে
                            বিজ্ঞপ্তি </span>
                         </td>
                         <td>20 Sep, 2023 12:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৪ </td>
                         <td>
                           <span class="notice-table-subject">
                            বেতন _ং_্_া_্_ নোটিশ জুন-সেপ্টেম্বর ২০২৩ </span>
                         </td>
                         <td>02 Feb, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৫ </td>
                         <td>
                           <span class="notice-table-subject">
                            তাপপ্রবাহের ___্__া_্_া_ কারণে শ্রেণি কার্যক্রম ও
                            চলমান পরীক্ষা বন্ধ _ং_্_া_্_ নোটিশ </span>
                         </td>
                         <td>03 Mar, 2023 1:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৬ </td>
                         <td>
                           <span class="notice-table-subject">
                            ২০২৩ _া_ে_ এসএসসি পরীক্ষার্থীদের জন্য ব্যবহারিক
                            নোটিশ </span>
                         </td>
                         <td>06 Apr, 2023 2:32 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৭ </td>
                         <td>
                           <span class="notice-table-subject">
                            জাতীয় _ি_্_া সপ্তাহের নোটিশ-২০২৩ </span>
                         </td>
                         <td>10 May, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৮ </td>
                         <td>
                           <span class="notice-table-subject">
                            ৫% _ ২% কোটার ভর্তির বিজ্ঞপ্তি </span>
                         </td>
                         <td>15 Jun, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">০৯ </td>
                         <td>
                           <span class="notice-table-subject">
                            ৬ষ্ঠ _্_ে_ি_ে সহোদর কোটায় নির্বাচিত ছাত্রদের
                            তালিকা </span>
                         </td>
                         <td>20 Jul, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১০ </td>
                         <td>
                           <span class="notice-table-subject">
                            সহোদর _া যমজ ভাই ভর্তি সংক্রান্ত __ে__ে_ বর্ধিত
                            সময়ের _ো_ি_ </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১১ </td>
                         <td>
                           <span class="notice-table-subject">
                            ১ম __ে_্__া_ তালিকা থেকে ৩য় বার _ি_্_া_ি__ে_ জন্য
                            নোটিশ </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১২ </td>
                         <td>
                           <span class="notice-table-subject">
                            বার্ষিক __ী_্_া_ ফলাফল সংক্রান্ত নোটিশ </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১৩ </td>
                         <td>
                           <span class="notice-table-subject">
                            অপেক্ষমান _া_ি_া থেকে নির্বাচিতদের ভর্তি সংক্রান্ত
                            নোটিশ </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১৪ </td>
                         <td>
                           <span class="notice-table-subject">
                            ২০২২ _া_ে_ এসএসসি পরীক্ষায় উত্তীর্ণ শিক্ষার্থীদের
                            জন্য নোটিশ </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                       <tr>
                         <td scope="row">১৫ </td>
                         <td>
                           <span class="notice-table-subject">
                            এসএসসি-২০২২ __ ফলাফল </span>
                         </td>
                         <td>29 Sep, 2023 11:30 __ </td>
                         <td>
                           <div class="activity-btn-group">
                             <a href="notice-board-details.html" target="_blank" class="view-btn"><i class="fi-rr-eye"></i>পুরোটা দেখুন </a>
                             <a href="https://www.africau.edu/images/default/sample.pdf" download="" class="download-btn"><i class="fi-rs-download"></i>ডাউনলোড করুন </a>
                           </div>
                         </td>
                       </tr>
                     </tbody>
                   </table>
                   <div class="all-notice-table-btn">
                     <a href="#" class="theme-btn secondary"><i class="fi-rr-spinner-alt"></i>আরো বিজ্ঞপ্তি </a>
                   </div>
                 </div>
                 <!-- Tab Two -->
                 <div class="tab-pane fade" id="tab2" role="tabpanel">
                  Coming ____
                 </div>
                 <!-- Tab Three -->
                 <div class="tab-pane fade" id="tab3" role="tabpanel">
                  Coming ____
                 </div>
                 <!-- Tab Four -->
                 <div class="tab-pane fade" id="tab4" role="tabpanel">
                  Coming ____
                 </div>
                 <!-- Tab Five -->
                 <div class="tab-pane fade" id="tab5" role="tabpanel">
                  Coming ____
                 </div>
               </div>
             </div>
             <!-- End Tab Details -->
           </div>
         </div>
       </div>
     </section>
     <!-- End Notice Board Area -->


@endsection