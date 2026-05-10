<?php
include "db/config.php";
include('includes/header.php');
?>

<!-- Header Start -->
<div class="container-fluid page-header">
    <div class="container">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-4 text-white text-uppercase">Blog</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="#">Home</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Blog</p>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Booking Start -->
<div class="container-fluid booking mt-5 pb-5">
    <div class="container pb-5">
        <div class="bg-light shadow" style="padding: 30px;">
            <form action="<?= BASE_URL ?>contact.php" method="get">
                <div class="row align-items-center" style="min-height: 60px;">
                    <div class="col-md-10">
                        <div class="row">
                            <div class="col-md-3">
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

                            <div class="col-md-3">
                                <input type="text" class="form-control p-4 datetimepicker-input"
                                       placeholder="Depart Date" name="depart_date"/>
                            </div>

                            <div class="col-md-3">
                                <input type="text" class="form-control p-4 datetimepicker-input"
                                       placeholder="Return Date" name="return_date"/>
                            </div>

                            <div class="col-md-3">
                                <select class="custom-select px-4" name="duration" style="height: 47px;">
                                    <option selected>Duration</option>
                                    <option value="3">3 Days</option>
                                    <option value="5">5 Days</option>
                                    <option value="7">7 Days</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" type="submit"
                                style="height: 47px;">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Booking End -->

<!-- Blog Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <!-- FULL WIDTH BLOG -->
            <div class="col-lg-12">
                <div class="row pb-3">

                    <!-- Blog Item 1 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-1.jpg" alt="Kashmir Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">15</h6>
                                    <small class="text-white text-uppercase">Mar</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Kashmir Tours</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Top Places to Visit in Kashmir for a Dream Holiday
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 2 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-2.jpg" alt="Goa Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">10</h6>
                                    <small class="text-white text-uppercase">Feb</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Goa Packages</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Best Time to Visit Goa for Beaches & Nightlife
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 3 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-3.jpg" alt="Temple Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">05</h6>
                                    <small class="text-white text-uppercase">Jan</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Temple Tours</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Famous Temple Tours in India for Spiritual Travelers
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 4 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-1.jpg" alt="Uttarakhand Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">20</h6>
                                    <small class="text-white text-uppercase">Apr</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Uttarakhand Tours</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Explore the Natural Beauty of Uttarakhand Hills
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 5 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-2.jpg" alt="Nainital Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">12</h6>
                                    <small class="text-white text-uppercase">May</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Hill Stations</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Why Nainital is Perfect for Family Vacations
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 6 -->
                    <div class="col-md-4 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <img class="img-fluid w-100" src="img/blog-3.jpg" alt="Himachal Tour">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1">01</h6>
                                    <small class="text-white text-uppercase">Jun</small>
                                </div>
                            </div>
                            <div class="bg-white p-4">
                                <div class="d-flex mb-2">
                                    <span class="text-primary text-uppercase">Hariom Holiday</span>
                                    <span class="text-primary px-2">|</span>
                                    <span class="text-primary text-uppercase">Himachal Tours</span>
                                </div>
                                <a class="h5 m-0 text-decoration-none" href="#">
                                    Himachal Pradesh: A Paradise for Nature Lovers
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog End -->


<?php include 'includes/footer.php'; ?>
