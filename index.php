<?php
include "db/config.php";
include('includes/header.php');
?>
<!-- Carousel Start -->
<div class="container-fluid p-0">
<div id="header-carousel" class="carousel slide carousel-fade" data-ride="carousel">
        <div class="carousel-inner">

            <!-- Slide 1 -->
       <div class="carousel-item active">
    <img class="w-100" src="img/carousel-1.jpg" alt="Taj Mahal – Agra">
    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
        <div class="p-3" style="max-width: 900px;">
            <h4 class="text-white text-uppercase mb-md-3">Taj Mahal, Agra</h4>
            <h1 class="display-3 text-white mb-md-4">A Timeless Symbol of Love & Beauty</h1>
            <a href="#" class="btn btn-primary py-md-3 px-md-5 mt-2">Book Now</a>
        </div>
    </div>
</div>


            <!-- Slide 2 -->
            <div class="carousel-item">
    <img class="w-100" src="img/carousel-2.jpg" alt="Hawa Mahal, Jaipur">
    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
        <div class="p-3" style="max-width: 900px;">
            <h4 class="text-white text-uppercase mb-md-3">Explore Jaipur</h4>
            <h1 class="display-3 text-white mb-md-4">The Majestic Hawa Mahal</h1>
            <a href="#" class="btn btn-primary py-md-3 px-md-5 mt-2">Book Now</a>

                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
    <img class="w-100" src="img/carousel-3.jpg" alt="Kerala Backwaters">
    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
        <div class="p-3" style="max-width: 900px;">
            <h4 class="text-white text-uppercase mb-md-3">Experience Kerala</h4>
            <h1 class="display-3 text-white mb-md-4">Tranquil Backwaters & Scenic Beauty</h1>
            <a href="#" class="btn btn-primary py-md-3 px-md-5 mt-2">Book Now</a>
        </div>
    </div>
</div>


            <!-- Slide 4 -->
         <div class="carousel-item">
    <img class="w-100" src="img/carousel-4.jpg" alt="Golden Temple, Amritsar">
    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
        <div class="p-3" style="max-width: 900px;">
            <h4 class="text-white text-uppercase mb-md-3">Spiritual Journeys</h4>
            <h1 class="display-3 text-white mb-md-4">Visit the Majestic Golden Temple</h1>
            <a href="#" class="btn btn-primary py-md-3 px-md-5 mt-2">Book Now</a>
        </div>
    </div>
</div>


        </div>

        <!-- Controls -->
        <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
                <span class="carousel-control-prev-icon mb-n2"></span>
            </div>
        </a>

        <a class="carousel-control-next" href="#header-carousel" data-slide="next">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
                <span class="carousel-control-next-icon mb-n2"></span>
            </div>
        </a>
    </div>
</div>
<!-- Carousel End -->



<!-- Booking Start -->
<div class="container-fluid booking mt-5 pb-5">
    <div class="container pb-5">
        <div class="bg-light shadow" style="padding: 30px;">
            <form action="<?=BASE_URL?>contact.php" method="get"> <!-- Change URL if needed -->
                <div class="row align-items-center" style="min-height: 60px;">
                    <div class="col-md-10">
                        <div class="row">
                            <!-- Destination -->
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
<select class="custom-select px-4 select2" name="destination" style="height: 47px;">
                                        <option selected>Destination</option>
                                        <option value="kashmir">Kashmir</option>
                                        <option value="odisha">Odisha</option>
                                        <option value="goa">Goa Tours - Hurry up</option>
                                        <option value="mumbai">Mumbai</option>
                                        <option value="uttarakhand">Uttarakhand</option>
                                        <option value="himachal-pradesh">Himachal Pradesh</option>
                                        <option value="odisha-tours">Odisha Tours - Hurry up</option>
                                        <option value="sikkim">Sikkim</option>
                                        <option value="temple">Temple</option>
                                        <option value="nainital">Nainital</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Depart Date -->
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <div class="date" id="date1" data-target-input="nearest">
                                        <input type="text" class="form-control p-4 datetimepicker-input" placeholder="Depart Date" data-target="#date1" data-toggle="datetimepicker" name="depart_date"/>
                                    </div>
                                </div>
                            </div>

                            <!-- Return Date -->
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <div class="date" id="date2" data-target-input="nearest">
                                        <input type="text" class="form-control p-4 datetimepicker-input" placeholder="Return Date" data-target="#date2" data-toggle="datetimepicker" name="return_date"/>
                                    </div>
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <select class="custom-select px-4" name="duration" style="height: 47px;">
                                        <option selected>Duration</option>
                                        <option value="3">3 Days</option>
                                        <option value="5">5 Days</option>
                                        <option value="7">7 Days</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" type="submit" style="height: 47px; margin-top: -2px;">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Booking End -->

<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container pt-5">
        <div class="row">
            <!-- Image Section -->
            <div class="col-lg-6" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100" src="img/about.jpg" style="object-fit: cover;" alt="Hariom Holiday">
                </div>
            </div>

            <!-- Text Section -->
            <div class="col-lg-6 pt-5 pb-lg-5">
                <div class="about-text bg-white p-4 p-lg-5 my-lg-5">
                    <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">About Us</h6>
                    <h1 class="mb-3">Explore Incredible India With Hariom Holiday</h1>
                    <p>
                        At <strong>Hariom Holiday</strong>, we are dedicated to creating unforgettable travel experiences across India. 
                        From the snow-capped peaks of the Himalayas to the serene backwaters of Kerala, from vibrant Rajasthan forts to the golden beaches of Goa, 
                        our customized tours are designed to suit every interest and budget.
                    </p>
                    <p>
                        With years of experience, expert local guides, and seamless planning, we ensure your journey is safe, comfortable, and truly memorable. 
                        Immerse yourself in India’s rich culture, heritage, and natural beauty with our thoughtfully curated travel packages.
                    </p>

                    <div class="row mb-4">
                        <div class="col-6">
                            <img class="img-fluid about-small-img" src="img/about-1.jpg" alt="Himalayas Tour">
                        </div>
                        <div class="col-6">
                            <img class="img-fluid about-small-img" src="img/about-2.jpg" alt="Cultural Tours India">
                        </div>
                    </div>

                    <a href="/contact-us" class="btn btn-primary mt-1">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->


<!-- Feature Start -->
<div class="container-fluid pb-5">
    <div class="container pb-5">
        <div class="row">
            <!-- Competitive Pricing -->
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-money-check-alt text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Competitive Pricing</h5>
                        <p class="m-0">We offer affordable and transparent travel packages without compromising on quality, so you get the best value for your money.</p>
                    </div>
                </div>
            </div>

            <!-- Best Services -->
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-award text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Best Services</h5>
                        <p class="m-0">Our experienced travel experts provide personalized support, ensuring your journey is smooth, enjoyable, and stress-free.</p>
                    </div>
                </div>
            </div>

            <!-- Worldwide Coverage -->
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-globe text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Nationwide & Beyond</h5>
                        <p class="m-0">From the heart of India to global destinations, our travel packages cover diverse locations to fulfill every traveler’s dream.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feature End -->

<!-- Destination Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Destination</h6>
            <h1>Explore Top Destinations in India</h1>
        </div>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            <!-- Destination Card Template -->
            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-kashmir.jpg" alt="Kashmir">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Kashmir</h5>
                        <span>Heaven on Earth</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-odisha.jpg" alt="Odisha">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Odisha</h5>
                        <span>Temples & Beaches</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-goa.jpg" alt="Goa Tours">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Goa Tours</h5>
                        <span>Beaches & Nightlife</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-mumbai.jpg" alt="Mumbai">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Mumbai</h5>
                        <span>The City That Never Sleeps</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-uttarakhand.jpg" alt="Uttarakhand">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Uttarakhand</h5>
                        <span>Himalayan Adventures</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-himachal.jpg" alt="Himachal Pradesh">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Himachal Pradesh</h5>
                        <span>Mountains & Valleys</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-sikkim.jpg" alt="Sikkim">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Sikkim</h5>
                        <span>Peaceful & Scenic</span>
                    </a>
                </div>
            </div>

            <div class="col mb-4">
                <div class="destination-item position-relative overflow-hidden shadow-sm rounded">
                    <img class="img-fluid destination-img" src="img/destination-nainital.jpg" alt="Nainital">
                    <a class="destination-overlay text-white text-decoration-none d-flex flex-column justify-content-center align-items-center" href="#">
                        <h5 class="text-white">Nainital</h5>
                        <span>Lakes & Hills</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Destination End -->



<!-- Service Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Services</h6>
            <h1>Tours & Travel Services</h1>
        </div>
        <div class="row g-4">

            <!-- Travel Guide -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-map-signs mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">Expert Travel Guide</h5>
                    <p class="m-0">Our experienced guides help you explore India’s top destinations safely, providing insights into local culture, history, and attractions.</p>
                </div>
            </div>

            <!-- Ticket Booking -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-plane-departure mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">Flight & Train Booking</h5>
                    <p class="m-0">We take care of your transport arrangements, from flights to trains and buses, ensuring a hassle-free journey across India.</p>
                </div>
            </div>

            <!-- Hotel Booking -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-hotel mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">Hotel & Resort Booking</h5>
                    <p class="m-0">We provide comfortable hotel and resort options tailored to your budget and preferences, from luxury stays to cozy homestays.</p>
                </div>
            </div>

            <!-- Custom Itineraries -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-calendar-alt mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">Custom Tour Itineraries</h5>
                    <p class="m-0">Plan your perfect trip with our tailor-made itineraries, designed to match your interests, duration, and travel style.</p>
                </div>
            </div>

            <!-- Local Experiences -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-camera mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">Local Experiences</h5>
                    <p class="m-0">Immerse yourself in authentic local culture, food, and traditions with our curated experiences at each destination.</p>
                </div>
            </div>

            <!-- 24/7 Support -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item bg-white text-center mb-2 py-5 px-4 shadow-sm rounded">
                    <i class="fa fa-2x fa-headset mx-auto mb-4 text-primary"></i>
                    <h5 class="mb-2">24/7 Customer Support</h5>
                    <p class="m-0">Our dedicated team is available round the clock to assist you with bookings, emergencies, or travel queries.</p>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Service End -->



 <!-- Packages Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Packages</h6>
            <h1>Perfect Tour Packages</h1>
        </div>
        <div class="row g-4">

            <!-- Kashmir Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-kashmir.jpg" alt="Kashmir Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Kashmir</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>5 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Experience the stunning valleys and houseboats of Kashmir</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.8 <small>(180)</small></h6>
                                <h5 class="m-0">₹45,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Odisha Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-odisha.jpg" alt="Odisha Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Odisha</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>4 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Explore Odisha's temples, beaches, and cultural heritage</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.6 <small>(150)</small></h6>
                                <h5 class="m-0">₹30,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Goa Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-goa.jpg" alt="Goa Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Goa</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>3 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Relax on Goa’s pristine beaches and enjoy nightlife adventures</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.7 <small>(220)</small></h6>
                                <h5 class="m-0">₹25,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mumbai Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-mumbai.jpg" alt="Mumbai Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Mumbai</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>2 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Discover the bustling city of Mumbai, from Marine Drive to Bollywood</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.5 <small>(200)</small></h6>
                                <h5 class="m-0">₹20,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uttarakhand Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-uttarakhand.jpg" alt="Uttarakhand Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Uttarakhand</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>6 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Trek the Himalayas and visit holy places in Uttarakhand</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.8 <small>(180)</small></h6>
                                <h5 class="m-0">₹40,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Himachal Pradesh Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-himachal.jpg" alt="Himachal Pradesh Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Himachal Pradesh</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>5 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Explore hill stations, valleys, and adventure activities in Himachal</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.7 <small>(160)</small></h6>
                                <h5 class="m-0">₹42,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sikkim Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-sikkim.jpg" alt="Sikkim Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Sikkim</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>4 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Enjoy serene landscapes, monasteries, and nature trails in Sikkim</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.8 <small>(140)</small></h6>
                                <h5 class="m-0">₹38,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nainital Package -->
            <div class="col-lg-4 col-md-6">
                <div class="package-item bg-white mb-2 shadow-sm rounded">
                    <img class="img-fluid" src="img/package-nainital.jpg" alt="Nainital Tour" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i>Nainital</small>
                            <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i>3 Days</small>
                            <small class="m-0"><i class="fa fa-user text-primary mr-2"></i>2 Person</small>
                        </div>
                        <a class="h5 text-decoration-none" href="#">Visit beautiful lakes and enjoy hill station charm in Nainital</a>
                        <div class="border-top mt-4 pt-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.6 <small>(130)</small></h6>
                                <h5 class="m-0">₹28,000</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Packages End -->

<!-- Registration Start -->
<div class="container-fluid bg-registration py-5" style="margin: 90px 0;">
    <div class="container py-5">
        <div class="row align-items-center">
            
            <!-- Offer Text -->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="mb-4">
                    <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Mega Offer</h6>
                    <h1 class="text-white"><span class="text-primary">30% OFF</span> For Honeymoon Packages</h1>
                </div>
                <p class="text-white">
                    Celebrate your honeymoon with <strong>Hariom Holiday</strong> and explore the most romantic destinations across India. 
                    From serene backwaters in Kerala to the majestic valleys of Kashmir, our specially curated honeymoon packages ensure memories that last a lifetime.
                </p>
                <ul class="list-inline text-white m-0">
                    <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Customized honeymoon itineraries</li>
                    <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Luxury stays and scenic tours</li>
                    <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Exclusive experiences for couples</li>
                </ul>
            </div>

            <!-- Registration Form -->
            <div class="col-lg-5">
                <div class="card border-0">
                    <div class="card-header bg-primary text-center p-4">
                        <h1 class="text-white m-0">Book Your Package</h1>
                    </div>
                    <div class="card-body rounded-bottom bg-white p-5">
                        <form>
                            <div class="form-group">
                                <input type="text" class="form-control p-4" placeholder="Your Name" required />
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control p-4" placeholder="Your Email" required />
                            </div>
                            <div class="form-group">
                                <select class="custom-select px-4" style="height: 47px;" required>
                                    <option selected disabled>Select Your Destination</option>
                                    <option value="kashmir">Kashmir</option>
                                    <option value="odisha">Odisha</option>
                                    <option value="goa">Goa</option>
                                    <option value="mumbai">Mumbai</option>
                                    <option value="uttarakhand">Uttarakhand</option>
                                    <option value="himachal-pradesh">Himachal Pradesh</option>
                                    <option value="sikkim">Sikkim</option>
                                    <option value="nainital">Nainital</option>
                                </select>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-block py-3" type="submit">Book Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Registration End -->
<!-- Testimonial Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Testimonial</h6>
            <h1>What Our Clients Say</h1>
        </div>
        <div class="owl-carousel testimonial-carousel">

            <!-- Testimonial 1 -->
            <div class="text-center pb-4">
                <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-1.jpg" style="width: 100px; height: 100px;">
                <div class="testimonial-text bg-white p-4 mt-n5">
                    <p class="mt-5">“Hariom Holiday made our honeymoon truly unforgettable! From planning to the guided tours, everything was perfect. The scenery in Kashmir was breathtaking.”</p>
                    <h5 class="text-truncate">Rohit & Priya Sharma</h5>
                    <span>Honeymooners</span>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="text-center pb-4">
                <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-2.jpg" style="width: 100px; height: 100px;">
                <div class="testimonial-text bg-white p-4 mt-n5">
                    <p class="mt-5">“Our family trip to Odisha was seamless and enjoyable. The team at Hariom Holiday ensured that all our travel and accommodation needs were met with care.”</p>
                    <h5 class="text-truncate">Sunita & Rajesh Mehta</h5>
                    <span>Family Vacation</span>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="text-center pb-4">
                <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-3.jpg" style="width: 100px; height: 100px;">
                <div class="testimonial-text bg-white p-4 mt-n5">
                    <p class="mt-5">“Goa Tours with Hariom Holiday was an amazing experience! Beautiful beaches, great nightlife, and excellent guidance throughout our stay.”</p>
                    <h5 class="text-truncate">Ankit & Neha Verma</h5>
                    <span>Couple</span>
                </div>
            </div>

            <!-- Testimonial 4 -->
            <div class="text-center pb-4">
                <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-4.jpg" style="width: 100px; height: 100px;">
                <div class="testimonial-text bg-white p-4 mt-n5">
                    <p class="mt-5">“I booked a solo adventure trip to Himachal Pradesh and it was flawless. The trekking routes, hotels, and guides were top-notch. Highly recommended!”</p>
                    <h5 class="text-truncate">Vikram Singh</h5>
                    <span>Solo Traveler</span>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Testimonial End -->


 <!-- Blog Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Our Blog</h6>
            <h1>Latest From Our Blog</h1>
        </div>
        <div class="row pb-3">

            <!-- Blog 1 -->
            <div class="col-lg-4 col-md-6 mb-4 pb-2">
                <div class="blog-item">
                    <div class="position-relative">
                        <img class="img-fluid w-100" src="img/blog-1.jpg" alt="Top Trending Indian Travel Destination for 2026">
                        <div class="blog-date">
                            <h6 class="font-weight-bold mb-n1">12</h6>
                            <small class="text-white text-uppercase">Jan</small>
                        </div>
                    </div>
                    <div class="bg-white p-4">
                        <div class="d-flex mb-2">
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Travel Trends</a>
                            <span class="text-primary px-2">|</span>
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Destination Guide</a>
                        </div>
                        <a class="h5 m-0 text-decoration-none" href="#">
                            Jorhat Emerges as India’s Hottest Travel Destination in 2026
                        </a>
                        <p class="small text-muted mt-2">
                            Explore why this Assam gem is gaining popularity and what to see when you visit. :contentReference[oaicite:0]{index=0}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Blog 2 -->
            <div class="col-lg-4 col-md-6 mb-4 pb-2">
                <div class="blog-item">
                    <div class="position-relative">
                        <img class="img-fluid w-100" src="img/blog-2.jpg" alt="Travel Trends 2026">
                        <div class="blog-date">
                            <h6 class="font-weight-bold mb-n1">18</h6>
                            <small class="text-white text-uppercase">Jan</small>
                        </div>
                    </div>
                    <div class="bg-white p-4">
                        <div class="d-flex mb-2">
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Travel Trends</a>
                            <span class="text-primary px-2">|</span>
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Tips & Trends</a>
                        </div>
                        <a class="h5 m-0 text-decoration-none" href="#">
                            Top Travel Trends in 2026: Quietcations, Road Trips & Unique Experiences
                        </a>
                        <p class="small text-muted mt-2">
                            Discover what’s shaping travel this year — from serene retreats to immersive road journeys. :contentReference[oaicite:1]{index=1}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Blog 3 -->
            <div class="col-lg-4 col-md-6 mb-4 pb-2">
                <div class="blog-item">
                    <div class="position-relative">
                        <img class="img-fluid w-100" src="img/blog-3.jpg" alt="Chilika Bird Festival 2026">
                        <div class="blog-date">
                            <h6 class="font-weight-bold mb-n1">22</h6>
                            <small class="text-white text-uppercase">Jan</small>
                        </div>
                    </div>
                    <div class="bg-white p-4">
                        <div class="d-flex mb-2">
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Event & Culture</a>
                            <span class="text-primary px-2">|</span>
                            <a class="text-primary text-uppercase text-decoration-none" href="#">Eco‑Tourism</a>
                        </div>
                        <a class="h5 m-0 text-decoration-none" href="#">
                            National Chilika Bird Festival 2026: Odisha’s Eco‑Tourism Celebration
                        </a>
                        <p class="small text-muted mt-2">
                            Learn why this annual birding festival is a must‑visit for nature lovers in 2026. :contentReference[oaicite:2]{index=2}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Blog End -->


<?php include 'includes/footer.php'; ?>