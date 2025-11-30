@extends('frontend.master')


@section('title', 'school information Page')

@section('body')


     <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-6 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">বিদ্যালয়ের তথ্যাদি </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="{{ route('home') }}"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="school-information.html">বিদ্যালয়ের তথ্যাদি </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- School Information Area -->
     <section class="school-information-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-8 col-12">
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের EIIN </p>
               <span>121314 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের Code </p>
               <span>123456 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের Reg. no </p>
               <span>121314151617 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের নাম </p>
               <span>এক্সওয়াইজেধ স্কুল এবং কলেজ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের নাম ইংরেজীতে </p>
               <span>XYZ School & College </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>গ্রাম/বাড়ী ও সড়কের বিবরণ </p>
               <span>XYZ School & College, ____ Road, Khilgaon, Dhaka </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>ওয়ার্ড নং </p>
               <span>০৭ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>ইউনিয়ন/পৌরসভা/সিটি কর্পোরেশন </p>
               <span>ঢাকা দক্ষিন সিটি কর্পোরেশন </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>পোস্টঅফিস </p>
               <span>খিলগাঁও </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>পুলিশ স্টেশন </p>
               <span>খিলগাঁও </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>উপজেলা </p>
               <span>খিলগাঁও </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>জেলা </p>
               <span>ঢাকা </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিভাগ </p>
               <span>ঢাকা </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>মোবাইল/ টেলিফোন নাম্বার </p>
               <span>০১২৩৪৫৬৭৮৯০ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>ই-মেইল </p>
               <span>info@xyzschools.com </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>ওয়েবসাইট </p>
               <span>www.xyzschools.com </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বর্তমান শিক্ষার্থীর সংখ্যা </p>
               <span>৫৬০ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের শিফট </p>
               <span>দুই শিফট </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিদ্যালয়ের ধরণ </p>
               <span>বালক এবং বালিকা </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>শ্রেণি কার্যক্রম </p>
               <span>প্রভাতি শিফট : পঞ্চম-দশম, _ি_া শিফট : পঞ্চম-দশম </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>মোট জমির পরিমান (একর) </p>
               <span>৫ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>ভবন সংখ্যা </p>
               <span>২ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>মোট শ্রেণিকক্ষ সংখ্যা </p>
               <span>15 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>মাল্টিমিডিয়া শ্রেণিকক্ষ সংখ্যা </p>
               <span>5 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>আইসিটি ল্যাব সংখ্যা </p>
               <span>২ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>বিজ্ঞানাগার এর জন্য কক্ষ _ং_্_া </p>
               <span>4 </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>পাঠাগার এর জন্য কক্ষ _ং_্_া </p>
               <span>২ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>অডিটোরিয়াম </p>
               <span>১ </span>
             </div>
             <!-- Single Info List -->
             <div class="school-information-list">
               <p>সীমানা প্রাচীর আছে কি _া </p>
               <span>আছে </span>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End School Information Area -->

@endsection