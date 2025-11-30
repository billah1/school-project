@extends('frontend.master')


@section('title', 'about Page')

@section('body')
<!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-6 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">প্রতিষ্ঠান পরিচিতি </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="about.html">প্রতিষ্ঠান পরিচিতি </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- About Us Page Area -->
     <section class="about-us-page-section section-padding">
       <div class="container">
         <div class="row g-0">
           <div class="col-lg-6 col-12">
             <div class="about-us-page-img">
               <img src="{{asset('/')}}frontend/assets/images/about-img-2.png" alt="#" />
             </div>
           </div>
           <div class="col-lg-6 col-12">
             <div class="about-us-page-content">
               <h4 class="about-us-page-cont-title">প্রতিষ্ঠান সম্পর্কে </h4>
               <p class="about-us-page-cont-text">
                এক্সওয়াইজেধ স্কুল এবং __ে_ এর অতীত গৌরবোজ্জ্বল বর্তমান
                _্__ং__ী_। ২০২৩ ইংরেজীর ২০ শে _া_ু_া_ী এক্সওয়াইজেধ স্কুল এবং
                কলেজ __ স্থানীয় ম্যাজিষ্ট্রেট অফিসের তৎকালীন _্__া_ কারণিক মি:
                এক্সওয়াইজেধ কর্তৃক _্__ি_্_ি_। তখন এটা এক্সওয়াইজেধ গভর্ণমেন্ট
                _্_ু_ নামে পরিচিত ছিল। ৯ __ বাংলাদেশী, ১ জন হিন্দু _ ৮ জন
                মুসলমান বিদ্যোৎসাহী _্__্_ি_ একটি কমিটির উপর এর __ি_া__া_
                দায়িত্ব ন্যাস্ত ছিল। এদেশের __ি_া_ী_ে_ বাংলায় শিক্ষায় শিক্ষিত
                করার __্_ এ বিদ্যালয় চালু করা __। ২০২৩ ইংরেজির ১ ই _ে মি:
                এক্সওয়াইজেধ বিদ্যালয়ের প্রধান _ি_্__ নিযুক্ত হন। <br /><br />
                এক্সওয়াইজেধ স্কুল এবং __ে_ তার উচ্চমানের শিক্ষা, দক্ষ _ি_্__
                এবং আধুনিক সুযোগ-সুবিধার জন্য __ি_ি_। স্কুলটিতে একটি শক্তিশালী
                পাঠ্যক্রম __়ে_ে যা শিক্ষার্থীদেরকে তাদের সম্পূর্ণ __্_া__া_়
                পৌঁছাতে সাহায্য করে। কলেজটিতে ___ি বিস্তৃত কোর্স অফার রয়েছে _া
                শিক্ষার্থীদেরকে তাদের ভবিষ্যতের ক্যারিয়ারের __্_ প্রস্তুত করে।
                এক্সওয়াইজেধ স্কুল __ং কলেজ বাংলাদেশের একটি অন্যতম _ে_া শিক্ষা
                প্রতিষ্ঠান। এটি শিক্ষার্থীদেরকে ___ি উচ্চমানের শিক্ষা প্রদান করে
                _া তাদেরকে তাদের সম্পূর্ণ সম্ভাবনায় _ৌঁ_া_ে সাহায্য করে।
               </p>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End About Us Page Area -->

     <!-- Institute Statistics Area -->
     <section class="institute-statistics-area section-padding">
       <div class="container">
         <div class="row">
           <div class="col-12">
             <div class="section-head">
               <h3 class="section-head-title">
                প্রতিষ্ঠানের পরিসংখান <span class="title-line"></span>
               </h3>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="institute-statistics-group">
               <!-- Single Institute -->
               <div class="single-institute-card">
                 <h3>৫২০ </h3>
                 <p>সর্বোমোট শিক্ষার্থী </p>
               </div>
               <!-- Single Institute -->
               <div class="single-institute-card">
                 <h3>২০ </h3>
                 <p>শিক্ষক/শিক্ষিকা </p>
               </div>
               <!-- Single Institute -->
               <div class="single-institute-card">
                 <h3>৪ </h3>
                 <p>অফিশ কর্মচারী </p>
               </div>
               <!-- Single Institute -->
               <div class="single-institute-card">
                 <h3>১৫ </h3>
                 <p>সর্বোমোট কক্ষ </p>
               </div>
               <!-- Single Institute -->
               <div class="single-institute-card">
                 <h3>২ </h3>
                 <p>বিদ্যালয় ভবন </p>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Institute Statistics Area -->

     <!-- About Mission Vission Area -->
     <section class="about-mission-vission bg-color section-padding">
       <div class="container">
         <div class="row g-0">
           <div class="col-lg-6 col-12">
             <div class="about-mission-vission-content">
               <h4 class="about-mission-vission-cont-title">
                প্রতিষ্ঠানের মিশন
               </h4>
               <p class="about-mission-vission-cont-text">
                এক্সওয়াইজেধ স্কুল এবং __ে_ে_ মিশন হল শিক্ষার্থীদেরকে একটি
                __্__া_ে_ শিক্ষা প্রদান করা যা _া_ে__ে তাদের সম্পূর্ণ সম্ভাবনায়
                পৌঁছাতে _া_া_্_ করে। স্কুলটি বিশ্বাস করে _ে প্রতিটি শিক্ষার্থীরই
                সম্ভাবনা রয়েছে __ং তাদেরকে সেই সম্ভাবনাকে অর্জনের __্_ প্রস্তুত
                করতে চায়।
               </p>
               <div class="about-mission-vission-cont-list">
                 <span class="about-mission-vission-cont-list-title">
                  স্কুলের _ি___ে বাস্তবায়নের জন্য, স্কুলটি নিম্নলিখিত
                  মূল্যবোধগুলিকে অনুসরণ করে: </span>
                 <ul>
                   <li>
                    উচ্চমানের শিক্ষা: স্কুলটি একটি __্_ি_া_ী পাঠ্যক্রম প্রদান
                    করে যা শিক্ষার্থীদেরকে _া_ে_ সম্পূর্ণ সম্ভাবনায় পৌঁছাতে
                    সাহায্য করে। _্_ু__ি_ে একটি দক্ষ শিক্ষক মন্ডলী __়ে_ে যারা
                    শিক্ষার্থীদেরকে তাদের শেখার ক্ষেত্রে __্_ো_্__ সাপোর্ট
                    প্রদান করে।
                   </li>
                   <li>
                    ব্যক্তিত্ব বিকাশ: স্কুলটি শিক্ষার্থীদেরকে _া_ে_ ব্যক্তিত্ব
                    বিকাশে সহায়তা করে। স্কুলটি _ি_ি_্_ সহ-পাঠ্যক্রমিক
                    কার্যক্রমের ব্যবস্থা করে যা _ি_্_া_্_ী_ে__ে তাদের দক্ষতা এবং
                    আগ্রহ বিকাশে _া_া_্_ করে।
                   </li>
                   <li>
                    সামাজিক দায়বদ্ধতা: স্কুলটি শিক্ষার্থীদেরকে _া_া_ি_
                    _া_়__্__া সম্পর্কে সচেতন করে। স্কুলটি _ি_ি_্_ সামাজিক
                    কার্যক্রমের আয়োজন করে যা _ি_্_া_্_ী_ে__ে সমাজের জন্য কিছু
                    করার জন্য __ু_্_া_ি_ করে। এক্সওয়াইজেধ স্কুল এবং __ে_
                    _ি_্_া_ করে যে এই মূল্যবোধগুলি _ি_্_া_্_ী_ে__ে তাদের
                    সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য ___ে।
                   </li>
                 </ul>
               </div>
               <p class="about-mission-vission-cont-text m-0">
                এক্সওয়াইজেধ স্কুল এবং __ে_ বিশ্বাস করে যে এই _ূ_্__ো__ু_ি
                শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় _ৌঁ_া_ে সাহায্য করবে।
               </p>
             </div>
           </div>
           <div class="col-lg-6 col-12 order-class">
             <div class="about-mission-vission-img">
               <img src="{{asset('/')}}frontend/assets/images/about-mission-img.png" alt="#" />
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End About Mission Vission Area -->

     <!-- About Mission Vission Area -->
     <section class="about-mission-vission section-padding">
       <div class="container">
         <div class="row g-0">
           <div class="col-lg-6 col-12">
             <div class="about-mission-vission-img style-2">
               <img src="{{asset('/')}}frontend/assets/images/about-mission-img.png" alt="#" />
             </div>
           </div>
           <div class="col-lg-6 col-12">
             <div class="about-mission-vission-content style-2">
               <h4 class="about-mission-vission-cont-title">
                প্রতিষ্ঠানের ভিশন
               </h4>
               <p class="about-mission-vission-cont-text">
                এক্সওয়াইজেধ স্কুল এবং __ে_ে_ ভিশন হল একটি বিশ্বমানের _ি_্_া
                প্রতিষ্ঠান হিসাবে গড়ে তোলা _া শিক্ষার্থীদেরকে তাদের সম্পূর্ণ
                সম্ভাবনায় _ৌঁ_া_ে সাহায্য করে। স্কুলটি বিশ্বাস __ে যে শিক্ষার
                মাধ্যমে শিক্ষার্থীরা ___ি উন্নত ভবিষ্যৎ গড়ে তুলতে _া_ে এবং একটি
                উন্নত সমাজ __়_ে অবদান রাখতে পারে।
               </p>
               <div class="about-mission-vission-cont-list">
                 <span class="about-mission-vission-cont-list-title">
                  স্কুলের _ি___ে বাস্তবায়নের জন্য, স্কুলটি নিম্নলিখিত
                  লক্ষ্যগুলি অর্জনে প্রতিশ্রুতিবদ্ধ: </span>
                 <ul>
                   <li>
                    উচ্চমানের শিক্ষা প্রদান: স্কুলটি ___ি শক্তিশালী পাঠ্যক্রম
                    এবং দক্ষ শিক্ষক __্__ী_ মাধ্যমে শিক্ষার্থীদেরকে উচ্চমানের
                    শিক্ষা প্রদান ___ে চায়।
                   </li>
                   <li>
                    ব্যক্তিত্ব বিকাশ: স্কুলটি শিক্ষার্থীদেরকে _া_ে_ ব্যক্তিত্ব
                    বিকাশে সহায়তা করতে চায়। _্_ু__ি বিভিন্ন সহ-পাঠ্যক্রমিক
                    কার্যক্রমের ব্যবস্থা করে _া শিক্ষার্থীদেরকে তাদের দক্ষতা এবং
                    আগ্রহ _ি_া_ে সাহায্য করে।
                   </li>
                   <li>
                    সামাজিক দায়বদ্ধতা: স্কুলটি শিক্ষার্থীদেরকে _া_া_ি_
                    _া_়__্__া সম্পর্কে সচেতন করতে চায়। _্_ু__ি বিভিন্ন সামাজিক
                    কার্যক্রমের আয়োজন করে _া শিক্ষার্থীদেরকে সমাজের জন্য কিছু
                    করার __্_ অনুপ্রাণিত করে।
                   </li>
                 </ul>
               </div>
               <p class="about-mission-vission-cont-text m-0">
                এক্সওয়াইজেধ স্কুল এবং __ে_ে_ ভিশন হল একটি উচ্চাভিলাষী __্_্_,
                তবে এটি একটি লক্ষ্য _া স্কুলটি অর্জনে প্রতিশ্রুতিবদ্ধ। স্কুলটি
                _ি_্_া_ করে যে শিক্ষার মাধ্যমে _ি_্_া_্_ী_া একটি উন্নত ভবিষ্যৎ
                গড়ে _ু__ে পারে এবং একটি উন্নত __া_ গড়তে অবদান রাখতে পারে।
               </p>
             </div>
           </div>
         </div>
       </div>
     </section>


@endsection