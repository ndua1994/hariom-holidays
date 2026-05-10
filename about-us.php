<?php
include "db/config.php";
include('includes/header.php');
?>


    <!-- Header Start -->
    <div class="container-fluid page-header">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-4 text-white text-uppercase">About</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="#">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">About</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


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

   

<?php include 'includes/footer.php'; ?>