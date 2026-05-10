<?php
include "db/config.php";
include('includes/header.php');
?>



    <!-- Header Start -->
    <div class="container-fluid page-header">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-4 text-white text-uppercase">Packages</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="#">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Packages</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Booking Start -->
    <div class="container-fluid booking mt-5 pb-5">
        <div class="container pb-5">
            <div class="bg-light shadow" style="padding: 30px;">
                <div class="row align-items-center" style="min-height: 60px;">
                    <div class="col-md-10">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <select class="custom-select px-4" style="height: 47px;">
                                        <option selected>Destination</option>
                                        <option value="1">Destination 1</option>
                                        <option value="2">Destination 1</option>
                                        <option value="3">Destination 1</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <div class="date" id="date1" data-target-input="nearest">
                                        <input type="text" class="form-control p-4 datetimepicker-input" placeholder="Depart Date" data-target="#date1" data-toggle="datetimepicker"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <div class="date" id="date2" data-target-input="nearest">
                                        <input type="text" class="form-control p-4 datetimepicker-input" placeholder="Return Date" data-target="#date2" data-toggle="datetimepicker"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3 mb-md-0">
                                    <select class="custom-select px-4" style="height: 47px;">
                                        <option selected>Duration</option>
                                        <option value="1">Duration 1</option>
                                        <option value="2">Duration 1</option>
                                        <option value="3">Duration 1</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" type="submit" style="height: 47px; margin-top: -2px;">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->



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
<?php include 'includes/footer.php'; ?>