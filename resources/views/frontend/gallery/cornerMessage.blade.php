@extends('frontend.master')


@section('title', 'message Page')

@section('body')
  <!-- Breadcrumbs Area -->
     <section class="breadcrumbs-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-md-8 col-12">
             <div class="breadcrumbs-content">
               <h3 class="breadcrumbs-content-title">স্কুল পরিচালকদের বাণী </h3>
               <ul class="breadcrumbs-menu">
                 <li>
                   <a href="index.html"><i class="fi-ss-home"></i>মূলপাতা </a><i class="fi-rr-angle-small-right"></i>
                 </li>
                 <li class="active">
                   <a href="corner-message.html">পরিচালকদের বাণী </a>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Breadcrumbs Area -->

     <!-- Corner Message Area -->
     <section class="corner-message-page-widget section-padding">
       <div class="container">
         <div class="corner-message-page-widget-inner">
           <div class="row">
             <div class="col-12">
               <div class="corner-message-page-widget-top">
                 <div class="c-message-page-widget-top-info">
                   <div class="corner-message-img">
                     <img src="{{asset('/')}}frontend/assets/images/corner-message/img-1.png" alt="#" />
                   </div>
                   <div class="corner-message-info">
                     <img src="{{asset('/')}}frontend/assets/images/icons/quote.svg" alt="#" />
                     <h4 class="corner-message-info-title">অধ্যক্ষের বাণী </h4>
                     <span class="c-message-title-seperetor"></span>
                     <p class="corner-message-info-name">
                      মোঃ মোস্তফা _া_া_ ভূঁইয়া
                     </p>
                   </div>
                 </div>
                 <p class="c-message-page-widget-text">
                  প্রিয় _ি_্_া_্_ী_ৃ_্_, আজ আমি আপনাদের সামনে _াঁ_়ি_়ে_ি একজন
                  শিক্ষক _ি_ে_ে, একজন অভিভাবক হিসেবে, এবং ____ বন্ধু হিসেবে। আমি
                  আপনাদেরকে বলতে চাই যে, ___া_া সকলেই সক্ষম। আপনারা সকলেই ___া_
                  সম্পূর্ণ সম্ভাবনায় _ৌঁ_া_ে পারেন। আপনাদেরকে শুধুমাত্র কঠোর
                  পরিশ্রম করতে হবে, __ হতে হবে, এবং অন্যদের _্__ি শ্রদ্ধাশীল হতে
                  __ে। আপনাদেরকে নিজের উপর বিশ্বাস _া__ে হবে এবং কখনই থেমে _া__ে
                  হবে না।  <br /><br />আমি আপনাদের জন্য শুভকামনা _া_া_। আমি আশা
                  __ি আপনারা সকলেই একজন ভালো _া_ু_ হিসেবে গড়ে উঠবেন এবং ___া_া
                  আপনার লক্ষ্য __্__ে সফল হবেন। ধন্যবাদ।
                 </p>
               </div>
               <div class="corner-message-page-widget-bottom">
                 <div class="row g-0">
                   <div class="col-lg-6 col-md-6 col-12">
                     <div class="c-message-page-widget-bottom-left">
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের লক্ষ্য ও উদ্দেশ্য __্__্_ে </h6>
                         <ul>
                           <li>
                            আমাদের _্_ু_ে_ লক্ষ্য হল শিক্ষার্থীদের একটি _ু_্__ ও
                            সুস্থ __ি_ে_ে মানসম্মত শিক্ষা প্রদান করা। ___া
                            শিক্ষার্থীদেরকে একজন _া_ো মানুষ হিসেবে গড়ে তোলার
                            লক্ষ্যে কাজ করছি।
                           </li>
                           <li>
                            আমাদের _্_ু_ে_ উদ্দেশ্য হল শিক্ষার্থীদেরকে তাদের
                            সম্পূর্ণ সম্ভাবনায় পৌঁছাতে _া_া_্_ করা। আমরা
                            _ি_্_া_্_ী_ে__ে তাদের মেধা ও প্রতিভা _ি_া_ে_ সুযোগ
                            করে _ি_্_ি।
                           </li>
                         </ul>
                       </div>
                       <div class="c-message-page-widget-list">
                         <h6>শিক্ষার্থীদের জন্য প্রত্যাশা সম্পর্কে </h6>
                         <ul>
                           <li>
                            আমরা _ি_্_া_্_ী_ে_ কাছ থেকে আশা করি _া_া কঠোর
                            পরিশ্রম ___ে, সৎ হবে, এবং অন্যদের _্__ি শ্রদ্ধাশীল
                            হবে। ___া চাই শিক্ষার্থীরা স্কুল থেকে _ে_ি_়ে এসে
                            একজন _া_ো মানুষ হিসেবে পরিণত হবে।
                           </li>
                           <li>
                            আমরা _ি_্_া_্_ী_ে__ে তাদের পড়াশোনার প্রতি মনোযোগী
                            হতে উৎসাহিত করছি। ___া চাই শিক্ষার্থীরা তাদের
                            সম্ভাবনায় পৌঁছাতে কঠোর পরিশ্রম ___ে।
                           </li>
                         </ul>
                       </div>
                     </div>
                   </div>
                   <div class="col-lg-6 col-md-6 col-12">
                     <div class="c-message-page-widget-bottom-right">
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের সাফল্য ও অর্জন __্__্_ে </h6>
                         <ul>
                           <li>
                            আমাদের _্_ু_ে_ শিক্ষার্থীরা বিভিন্ন প্রতিযোগিতায়
                            অংশগ্রহণ করে সাফল্য অর্জন __ে_ে। আমরা গর্বিত যে
                            আমাদের শিক্ষার্থীরা তাদের মেধা _ প্রতিভা প্রদর্শন
                            ___ে সক্ষম হয়েছে।
                           </li>
                           <li>
                            আমাদের _্_ু_ে_ শিক্ষার্থীরা বিভিন্ন সামাজিক ও
                            সাংস্কৃতিক কার্যক্রমে অংশগ্রহণ __ে। আমরা আনন্দিত যে
                            আমাদের শিক্ষার্থীরা সৃজনশীল ও __্_ হিসেবে নিজেদেরকে
                            _্__া_ করতে সক্ষম হয়েছে।
                           </li>
                         </ul>
                       </div>
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের ভবিষ্যৎ পরিকল্পনা সম্পর্কে </h6>
                         <ul>
                           <li>
                            আমরা __া_ে_ স্কুলের অবকাঠামোগত উন্নয়ন ও _ি_্_া_
                            মানোন্নয়নের লক্ষ্যে _া_ করছি। আমরা চাই আমাদের _্_ু_
                            একটি আদর্শ _ি_্_া_্__ি_্_া_ হিসেবে পরিচিতি লাভ করুক।
                           </li>
                           <li>
                            আমরা __া_ে_ স্কুলকে একটি আধুনিক ও _ি_ি_া_
                            শিক্ষাপ্রতিষ্ঠানে রূপান্তরিত __া_ লক্ষ্যে কাজ করছি।
                            আমরা চাই আমাদের শিক্ষার্থীরা _ি_্_ে_ সাথে তাল
                            _ি_ি_়ে চলতে সক্ষম হোক।
                           </li>
                         </ul>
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
     <!-- End Corner Message Area -->

     <!-- Corner Message Area -->
     <section class="corner-message-page-widget section-padding pt-0">
       <div class="container">
         <div class="corner-message-page-widget-inner">
           <div class="row">
             <div class="col-12">
               <div class="corner-message-page-widget-top">
                 <div class="c-message-page-widget-top-info">
                   <div class="corner-message-img">
                     <img src="{{asset('/')}}frontend/assets/images/corner-message/img-2.png" alt="#" />
                   </div>
                   <div class="corner-message-info">
                     <img src="{{asset('/')}}frontend/assets/images/icons/quote.svg" alt="#" />
                     <h4 class="corner-message-info-title">উপাধ্যক্ষের বাণী </h4>
                     <span class="c-message-title-seperetor"></span>
                     <p class="corner-message-info-name">মিসেস শিউলী আক্তার </p>
                   </div>
                 </div>
                 <p class="c-message-page-widget-text">
                  প্রিয় _ি_্_া_্_ী_ৃ_্_, আজ আমি আপনাদের সামনে _াঁ_়ি_়ে_ি একজন
                  শিক্ষক _ি_ে_ে, একজন অভিভাবক হিসেবে, এবং ____ বন্ধু হিসেবে। আমি
                  আপনাদেরকে বলতে চাই যে, ___া_া সকলেই সক্ষম। আপনারা সকলেই ___া_
                  সম্পূর্ণ সম্ভাবনায় _ৌঁ_া_ে পারেন। আপনাদেরকে শুধুমাত্র কঠোর
                  পরিশ্রম করতে হবে, __ হতে হবে, এবং অন্যদের _্__ি শ্রদ্ধাশীল হতে
                  __ে। আপনাদেরকে নিজের উপর বিশ্বাস _া__ে হবে এবং কখনই থেমে _া__ে
                  হবে না।  <br /><br />আমি আপনাদের জন্য শুভকামনা _া_া_। আমি আশা
                  __ি আপনারা সকলেই একজন ভালো _া_ু_ হিসেবে গড়ে উঠবেন এবং ___া_া
                  আপনার লক্ষ্য __্__ে সফল হবেন। ধন্যবাদ।
                 </p>
               </div>
               <div class="corner-message-page-widget-bottom">
                 <div class="row g-0">
                   <div class="col-lg-6 col-md-6 col-12">
                     <div class="c-message-page-widget-bottom-left">
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের লক্ষ্য ও উদ্দেশ্য __্__্_ে </h6>
                         <ul>
                           <li>
                            আমাদের _্_ু_ে_ লক্ষ্য হল শিক্ষার্থীদের একটি _ু_্__ ও
                            সুস্থ __ি_ে_ে মানসম্মত শিক্ষা প্রদান করা। ___া
                            শিক্ষার্থীদেরকে একজন _া_ো মানুষ হিসেবে গড়ে তোলার
                            লক্ষ্যে কাজ করছি।
                           </li>
                           <li>
                            আমাদের _্_ু_ে_ উদ্দেশ্য হল শিক্ষার্থীদেরকে তাদের
                            সম্পূর্ণ সম্ভাবনায় পৌঁছাতে _া_া_্_ করা। আমরা
                            _ি_্_া_্_ী_ে__ে তাদের মেধা ও প্রতিভা _ি_া_ে_ সুযোগ
                            করে _ি_্_ি।
                           </li>
                         </ul>
                       </div>
                       <div class="c-message-page-widget-list">
                         <h6>শিক্ষার্থীদের জন্য প্রত্যাশা সম্পর্কে </h6>
                         <ul>
                           <li>
                            আমরা _ি_্_া_্_ী_ে_ কাছ থেকে আশা করি _া_া কঠোর
                            পরিশ্রম ___ে, সৎ হবে, এবং অন্যদের _্__ি শ্রদ্ধাশীল
                            হবে। ___া চাই শিক্ষার্থীরা স্কুল থেকে _ে_ি_়ে এসে
                            একজন _া_ো মানুষ হিসেবে পরিণত হবে।
                           </li>
                           <li>
                            আমরা _ি_্_া_্_ী_ে__ে তাদের পড়াশোনার প্রতি মনোযোগী
                            হতে উৎসাহিত করছি। ___া চাই শিক্ষার্থীরা তাদের
                            সম্ভাবনায় পৌঁছাতে কঠোর পরিশ্রম ___ে।
                           </li>
                         </ul>
                       </div>
                     </div>
                   </div>
                   <div class="col-lg-6 col-md-6 col-12">
                     <div class="c-message-page-widget-bottom-right">
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের সাফল্য ও অর্জন __্__্_ে </h6>
                         <ul>
                           <li>
                            আমাদের _্_ু_ে_ শিক্ষার্থীরা বিভিন্ন প্রতিযোগিতায়
                            অংশগ্রহণ করে সাফল্য অর্জন __ে_ে। আমরা গর্বিত যে
                            আমাদের শিক্ষার্থীরা তাদের মেধা _ প্রতিভা প্রদর্শন
                            ___ে সক্ষম হয়েছে।
                           </li>
                           <li>
                            আমাদের _্_ু_ে_ শিক্ষার্থীরা বিভিন্ন সামাজিক ও
                            সাংস্কৃতিক কার্যক্রমে অংশগ্রহণ __ে। আমরা আনন্দিত যে
                            আমাদের শিক্ষার্থীরা সৃজনশীল ও __্_ হিসেবে নিজেদেরকে
                            _্__া_ করতে সক্ষম হয়েছে।
                           </li>
                         </ul>
                       </div>
                       <div class="c-message-page-widget-list">
                         <h6>স্কুলের ভবিষ্যৎ পরিকল্পনা সম্পর্কে </h6>
                         <ul>
                           <li>
                            আমরা __া_ে_ স্কুলের অবকাঠামোগত উন্নয়ন ও _ি_্_া_
                            মানোন্নয়নের লক্ষ্যে _া_ করছি। আমরা চাই আমাদের _্_ু_
                            একটি আদর্শ _ি_্_া_্__ি_্_া_ হিসেবে পরিচিতি লাভ করুক।
                           </li>
                           <li>
                            আমরা __া_ে_ স্কুলকে একটি আধুনিক ও _ি_ি_া_
                            শিক্ষাপ্রতিষ্ঠানে রূপান্তরিত __া_ লক্ষ্যে কাজ করছি।
                            আমরা চাই আমাদের শিক্ষার্থীরা _ি_্_ে_ সাথে তাল
                            _ি_ি_়ে চলতে সক্ষম হোক।
                           </li>
                         </ul>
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
     <!-- End Corner Message Area -->


@endsection