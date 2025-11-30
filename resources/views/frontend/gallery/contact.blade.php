@extends('frontend.master')


@section('title', 'contact Page')

@section('body')
    <section class="contact-info-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="contact-info-map">
                        <div class="gmap_canvas">
                            <iframe width="648" height="400" id="gmap_canvas"
                                src="https://maps.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.0104336321297!2d90.41270911479724!3d23.782642793461232!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b165a1921a09%3A0xb58f02520cb0cb41!2sSoftifyBD%20Ltd.!5e0!3m2!1sen!2sbd!4v1669619081345!5m2!1sen!2sbd"></iframe>
                        </div>
                        <div class="contact-info-map-btn">
                            <a href="https://maps.app.goo.gl/yvoniqhrU7vBL6pZ8" target="_blank"
                                class="theme-btn secondary">দিকনির্দেশ পান <i class="fi-rr-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="contact-info-widget">
                        <div class="contact-info-widget-head">
                            <h3 class="contact-info-widget-title">যোগাযোগের মাধ্যমসমূহ </h3>
                        </div>
                        <!-- Single Info Contact -->
                        <div class="contact-info-single">
                            <div class="contact-info-single-left">
                                <div class="contact-info-icon">
                                    <img src="./assets/images/icons/map-color.svg" alt="#" />
                                </div>
                                <span>স্কুল এবং কলেজের ঠিকানা </span>
                            </div>
                            <div class="contact-info-single-right">
                                <p>XYZ School & College, ____ Road, Khilgaon, Dhaka </p>
                            </div>
                        </div>
                        <!-- Single Info Contact -->
                        <div class="contact-info-single">
                            <div class="contact-info-single-left">
                                <div class="contact-info-icon">
                                    <img src="./assets/images/icons/phone-color.svg" alt="#" />
                                </div>
                                <span>মোবাইল/ টেলিফোন নাম্বার </span>
                            </div>
                            <div class="contact-info-single-right">
                                <a href="tel:0123-4567890">0123-4567890 </a>
                                <a href="tel:0123-4567111">0123-4567111 </a>
                            </div>
                        </div>
                        <!-- Single Info Contact -->
                        <div class="contact-info-single">
                            <div class="contact-info-single-left">
                                <div class="contact-info-icon">
                                    <img src="./assets/images/icons/envelope-color.svg" alt="#" />
                                </div>
                                <span>ইমেইল ঠিকানা </span>
                            </div>
                            <div class="contact-info-single-right">
                                <a href="mailto:info@xyzschool.com">info@xyzschool.com </a>
                                <a href="mailto:hello@xyzschool.com">hello@xyzschool.com </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-form-area section-padding">
        <div class="container">
            <div class="contact-form-inner">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-7 col-12">
                        <div class="contact-form-main">
                            <h3 class="contact-form-title">যোগাযোগ ফর্ম </h3>
                            <form action="#" method="post">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="form-group">
                                            <label>আপনার নাম </label>
                                            <input type="text" name="your-name" placeholder="আপনার পুরো নাম লিখুন"
                                                required="" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="form-group">
                                            <label>মোবাইল নাম্বার </label>
                                            <input type="tel" name="phone" placeholder="মোবাইল নাম্বার লিখুন"
                                                required="" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="form-group">
                                            <label>ইমেইল ঠিকানা </label>
                                            <input type="email" name="email" placeholder="ইমেইল ঠিকানা লিখুন"
                                                required="" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="form-group">
                                            <label>যোগাযোগের বিষয় </label>
                                            <input type="text" name="subject" placeholder="যোগাযোগের বিষয় লিখুন"
                                                required="" />
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>বিস্তারিত বার্তা </label>
                                            <textarea name="message" placeholder="বিস্তারিত লিখুন" required=""></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="contact-form-btn">
                                    <button type="submit" class="theme-btn secondary">
                                        বার্তা পাঠান <i class="fi-rr-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-5 col-12">
                        <div class="contact-image">
                            <img src="{{ asset('/') }}frontend/assets/images/contact-img.png" alt="#" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
