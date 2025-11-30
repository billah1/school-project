@extends('frontend.master')


@section('gallery','Gallery Page')

@section('body')


 <section class="gallery-page-area">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-8 col-xl-5 col-md-10 col-12">
             <!-- Tab Menu -->
             <div class="gallery-page-tab-menu">
               <div class="list-group" id="list-tab" role="tablist">
                 <a class="list-group-item active" data-bs-toggle="list" href="#tab1" role="tab">
                  সকল __ি এবং ভিডিও
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab2" role="tab">
                  সকল __ি
                 </a>
                 <a class="list-group-item" data-bs-toggle="list" href="#tab3" role="tab">
                  সকল _ি_ি_
                 </a>
               </div>
             </div>
           </div>
           <div class="col-12">
             <!-- Tab Details -->
             <div class="gallery-page-tab-details">
               <div class="tab-content" id="nav-tabContent">
                 <!-- Tab One -->
                 <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                   <div class="row">
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-1.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-1.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বিদ্যালয়ের _ি__ে_ ছবির একাংশ। এক্সওয়াইজেধ স্কুল __ং
                            কলেজ
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-2.png" alt="#" />
                           <a href="https://www.youtube.com/watch?v=gyGsPlt06bo" class="video-popup-img popup-video image-view-btn"><i class="fi fi-br-play"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বার্ষিক _্_ী_়া অনুষ্ঠানের ছবির একাংশ
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-3.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-3.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বিদ্যালয়ের _া__ে_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-4.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-4.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-5.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-5.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-6.png" alt="#" />
                           <a href="https://www.youtube.com/watch?v=gyGsPlt06bo" class="video-popup-img popup-video image-view-btn"><i class="fi fi-br-play"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ভিডিও
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-7.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-7.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            প্রাক্টিকাল _ি_্_া_ কাসের ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-8.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-8.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            কম্পিউটার _্_া_ ছলাকালীন ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-9.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-9.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ছিত্রাংকণ _্__ি_ো_ি_া_ সময়কালীন ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
                 <!-- Tab Two -->
                 <div class="tab-pane fade" id="tab2" role="tabpanel">
                   <div class="row">
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-1.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-1.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বিদ্যালয়ের _ি__ে_ ছবির একাংশ। এক্সওয়াইজেধ স্কুল __ং
                            কলেজ
                           </h4>
                         </div>
                       </div>
                     </div>

                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-3.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-3.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বিদ্যালয়ের _া__ে_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-4.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-4.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-5.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-5.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ছবি
                           </h4>
                         </div>
                       </div>
                     </div>

                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-7.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-7.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            প্রাক্টিকাল _ি_্_া_ কাসের ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-8.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-8.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            কম্পিউটার _্_া_ ছলাকালীন ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-9.png" alt="#" />
                           <a href="{{asset('/')}}frontend/assets/images/gallery/img-9.png" data-fancybox="photo" class="image-view-btn"><i class="fi fi-ss-eye"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ছিত্রাংকণ _্__ি_ো_ি_া_ সময়কালীন ছবি
                           </h4>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
                 <!-- Tab Three -->
                 <div class="tab-pane fade" id="tab3" role="tabpanel">
                   <div class="row">
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-2.png" alt="#" />
                           <a href="https://www.youtube.com/watch?v=gyGsPlt06bo" class="video-popup-img popup-video image-view-btn"><i class="fi fi-br-play"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            বার্ষিক _্_ী_়া অনুষ্ঠানের ছবির একাংশ
                           </h4>
                         </div>
                       </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-12">
                       <!-- Single Gallery -->
                       <div class="single-gallery">
                         <div class="gallery-img">
                           <img src="{{asset('/')}}frontend/assets/images/gallery/img-6.png" alt="#" />
                           <a href="https://www.youtube.com/watch?v=gyGsPlt06bo" class="video-popup-img popup-video image-view-btn"><i class="fi fi-br-play"></i></a>
                         </div>
                         <div class="gallery-content">
                           <h4 class="gallery-content-title">
                            ক্লাস __া_া_ী_ ভিডিও
                           </h4>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
             <!-- End Tab Details -->
           </div>
         </div>
       </div>
     </section>
     @endsection