<?php
include "db/config.php";
include('includes/header.php');

// Example: You can fetch the package info from DB using $_GET['package_id'] if needed
//$package_id = $_GET['id'];
//$package = getPackageById($package_id);
?>

<!-- Header Start -->
<div class="container-fluid page-header">
    <div class="container">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-4 text-white text-uppercase">Package Details</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="<?=BASE_URL?>">Home</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Package Details</p>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Booking Start -->
<div class="container-fluid booking mt-5 pb-5">
    <div class="container pb-5">
        <div class="bg-light shadow" style="padding: 30px;">
            <form action="<?=BASE_URL?>contact" method="get">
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
                                        <option value="goa">Goa</option>
                                        <option value="mumbai">Mumbai</option>
                                        <option value="uttarakhand">Uttarakhand</option>
                                        <option value="himachal-pradesh">Himachal Pradesh</option>
                                        <option value="sikkim">Sikkim</option>
                                        <option value="temple">Temple Tours</option>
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

<!-- Details Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <!-- Left Column: Package Content -->
            <div class="col-lg-8">
                <div class="bg-white pb-2" style="padding: 30px;">
                    <img class="img-fluid w-100 mb-4" src="<?=BASE_URL?>img/kashmir-1.jpg" alt="Kashmir Tour">
                    <h2 class="mb-3">Kashmir Summer Package</h2>
                    <p>Explore the beauty of Kashmir with our specially curated 5-day tour. Enjoy breathtaking landscapes, serene valleys, and unforgettable experiences tailored for you.</p>

                    <h4 class="mb-3">Itinerary</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check text-primary mr-2"></i>Day 1: Arrival at Srinagar & Shikara ride at Dal Lake</li>
                        <li class="mb-2"><i class="fa fa-check text-primary mr-2"></i>Day 2: Gulmarg sightseeing & Gondola ride</li>
                        <li class="mb-2"><i class="fa fa-check text-primary mr-2"></i>Day 3: Pahalgam tour & local shopping</li>
                        <li class="mb-2"><i class="fa fa-check text-primary mr-2"></i>Day 4: Sonamarg excursion & sightseeing</li>
                        <li><i class="fa fa-check text-primary mr-2"></i>Day 5: Departure from Srinagar</li>
                    </ul>

                    <h4 class="mb-3">Package Includes</h4>
                    <ul>
                        <li>5 Days & 4 Nights accommodation in premium hotels</li>
                        <li>Airport & local transfers</li>
                        <li>Breakfast and Dinner included</li>
                        <li>Guided sightseeing tours</li>
                    </ul>

                    <h4 class="mb-3">Gallery</h4>
                    <div class="row">
                        <div class="col-sm-6 col-md-4 mb-4"><img src="<?=BASE_URL?>img/packages/kashmir-1.jpg" class="img-fluid" alt=""></div>
                        <div class="col-sm-6 col-md-4 mb-4"><img src="<?=BASE_URL?>img/packages/kashmir-2.jpg" class="img-fluid" alt=""></div>
                        <div class="col-sm-6 col-md-4 mb-4"><img src="<?=BASE_URL?>img/packages/kashmir-3.jpg" class="img-fluid" alt=""></div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <div class="bg-white mb-5" style="padding: 30px;">
                    <h4 class="mb-3">Package Details</h4>
                    <ul class="list-unstyled">
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Duration:</strong> 5 Days / 4 Nights</li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Destination:</strong> Kashmir</li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Price:</strong> ₹35,000 / person</li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Hotel:</strong> Grand Kashmir Resort</li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Contact:</strong> <a href="mailto:info@hariomholiday.com">info@hariomholiday.com</a></li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Availability:</strong> All Year</li>
                        <li class="bg-secondary py-2 px-3 mb-2"><strong>Rating:</strong>
                            <i class="fa fa-star text-primary"></i>
                            <i class="fa fa-star text-primary"></i>
                            <i class="fa fa-star text-primary"></i>
                            <i class="fa fa-star text-primary"></i>
                            <i class="fa fa-star text-primary"></i>
                        </li>
                    </ul>
                    <a href="<?=BASE_URL?>contact" class="btn btn-primary py-2 w-100">Book This Package</a>
                </div>

                <div class="bg-white mb-5" style="padding: 30px;">
                    <h4 class="mb-3">More Packages</h4>
                    <ul class="list-inline m-0">
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <a class="h6 text-decoration-none" href="<?=BASE_URL?>packages/odisha"><i class="fa fa-angle-right text-primary mr-2"></i>Odisha</a>
                            <span class="badge badge-primary font-weight-normal">₹20,000</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <a class="h6 text-decoration-none" href="<?=BASE_URL?>packages/goa"><i class="fa fa-angle-right text-primary mr-2"></i>Goa</a>
                            <span class="badge badge-primary font-weight-normal">₹25,000</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <a class="h6 text-decoration-none" href="<?=BASE_URL?>packages/himachal"><i class="fa fa-angle-right text-primary mr-2"></i>Himachal Pradesh</a>
                            <span class="badge badge-primary font-weight-normal">₹30,000</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <a class="h6 text-decoration-none" href="<?=BASE_URL?>packages/nainital"><i class="fa fa-angle-right text-primary mr-2"></i>Nainital</a>
                            <span class="badge badge-primary font-weight-normal">₹18,000</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white" style="padding: 30px;">
                    <h4 class="mb-3">Customer Reviews</h4>
                    <div class="bg-secondary p-4 mb-3">
                        <div class="d-flex mb-2">
                            <img src="<?=BASE_URL?>img/testimonial-1.jpg" class="flex-shrink-0 rounded-circle" width="45" height="45" alt="">
                            <div class="ml-3">
                                <h6 class="mb-0">Sophia Lee</h6>
                                <small>USA</small>
                            </div>
                        </div>
                        <p class="mb-0">“Amazing Kashmir trip! The hotels, food, and sightseeing were perfect.”</p>
                    </div>
                    <div class="bg-secondary p-4 mb-0">
                        <div class="d-flex mb-2">
                            <img src="<?=BASE_URL?>img/testimonial-2.jpg" class="flex-shrink-0 rounded-circle" width="45" height="45" alt="">
                            <div class="ml-3">
                                <h6 class="mb-0">James Carter</h6>
                                <small>Australia</small>
                            </div>
                        </div>
                        <p class="mb-0">“A wonderful experience. Highly recommend Hariom Holiday packages.”</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Details End -->

<?php include 'includes/footer.php'; ?>
