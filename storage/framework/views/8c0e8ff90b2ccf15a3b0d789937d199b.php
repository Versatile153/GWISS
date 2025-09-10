

<?php $__env->startSection('title', 'Admission Page'); ?>

<?php $__env->startSection('content'); ?>
   <!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div class="watermark">Hidden Treasures</div>
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/0L40VZE.jpeg" alt="School Building"
                     style="object-fit: cover; height: 100vh;"
                     onerror="this.src='https://via.placeholder.com/1200x500?text=School+Building'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-sm-0 mt-4">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Admission for 2025 Session Commences</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    We are delighted to announce that the admission process for the 2025 academic session
                                    at Hidden Treasures High School has officially begun. Our commitment to academic
                                    excellence, personal growth, and STEM innovation ensures students are prepared for future
                                    challenges.
                                </p>
                                <a href="#download" class="btn btn-primary py-md-3 px-md-5 me-3">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg" alt="School Event"
                     style="object-fit: cover; height: 100vh;"
                     onerror="this.src='https://via.placeholder.com/1200x500?text=School+Event'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-sm-0 mt-4">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Annual STEM Exhibition 2025</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Join us for our Annual STEM Exhibition on March 15, 2025, showcasing student innovations
                                    in science, technology, engineering, and mathematics. Experience hands-on projects and
                                    celebrate our commitment to STEM education.
                                </p>
                                <a href="<?php echo e(url('/news')); ?>" class="btn btn-primary py-md-3 px-md-5 me-3">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- Carousel End -->


    <!-- Admission Process Start -->
    <div class="container-fluid py-5" id="download">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/KBCqlvJ.jpeg" alt="Classroom" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/600x400?text=Classroom'">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Admission</h6>
                    <h1 class="mb-4">You Made the Right Choice!</h1>
                    <p class="mb-4">Start the process of enrolling your child at Hidden Treasures High School. Our seamless and convenient admission process allows you to apply from anywhere, anytime. Follow these steps:</p>
                    <ol>
                        <li>Download the <a href="<?php echo e(asset('storage/forms/entrance_form.pdf')); ?>" download>entrance application form</a>.</li>
                        <li>Complete the form, including all required information and a passport photograph of the candidate.</li>
                        <li>Make payment of N10,350 for the entrance form via the provided payment portal.</li>
                        <li>Send a scanned copy of the completed form and proof of payment to <a href="mailto:admissions@hiddentreasures.sch.ng">admissions@hiddentreasures.sch.ng</a> or WhatsApp +234 909 925 6743.</li>
                        <li>Upon confirmation, we will send a unique code and instructions to access the online entrance exam.</li>
                    </ol>
                    <p class="mb-4">We look forward to welcoming your child to Hidden Treasures High School!</p>
                    <a href="<?php echo e(asset('storage/forms/entrance_form.pdf')); ?>" class="btn btn-primary py-md-3 px-md-5 me-3" download>Download Entrance Form</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Admission Process End -->

    <!-- Online Exam Start -->
    <div class="container-fluid py-5" id="exam">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-12 col-sm-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-light text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <h4 class="mb-3">Online Entrance Examination</h4>
                            <p>Take our entrance examination online from the comfort of your home.</p>
                            <form id="checkStatus" action="" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="position-relative mx-auto" style="max-width: 600px;">
                                    <input class="form-control border-0 w-100 py-3 ps-4 pe-5" name="reference" id="reference" type="text" required placeholder="Reference Number">
                                    <button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Start Examination</button>
                                </div>
                                <input type="hidden" name="school" value="hiddentreasures">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Online Exam End -->

    <!-- Application Form Start -->
    <div class="container-fluid py-5 category">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Apply Online</h6>
                <h1 class="mb-5">Admission Application Form</h1>
            </div>
            <form id="paymentForm" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div id="fm">
                    <h2>Candidate Information</h2>
                    <div class="row g-5" style="text-align:center;">
                        <div style="width:200px;padding:10px;margin:auto;border:solid 1px black;overflow:hidden">
                            <img src="<?php echo e(asset('img/profile.png')); ?>" width="200px" height="200px" id="picDisplay" alt="Candidate Photo">
                            <label>Upload Picture <span class="text-danger">*</span></label>
                            <input class="form-control" name="picture" id="picture" type="file" accept="image/*" required>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Surname <span class="text-danger">*</span></label>
                            <input class="form-control" name="surname" id="surname" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>First Name <span class="text-danger">*</span></label>
                            <input class="form-control" name="first_name" id="first_name" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Other Names <span class="text-danger">*</span></label>
                            <input class="form-control" name="other_names" id="other_names" type="text">
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Date of Birth <span class="text-danger">*</span></label>
                            <input class="form-control" name="date_of_birth" id="date_of_birth" type="date" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Sex <span class="text-danger">*</span></label>
                            <select class="form-control" name="sex" id="sex" required>
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Nationality <span class="text-danger">*</span></label>
                            <input class="form-control" name="nationality" id="nationality" type="text" required>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Home Address <span class="text-danger">*</span></label>
                            <input class="form-control" name="home_address" id="home_address" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Primary School Attended <span class="text-danger">*</span></label>
                            <input class="form-control" name="primary_school" id="primary_school" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Religion <span class="text-danger">*</span></label>
                            <input class="form-control" name="religion" id="religion" type="text" required>
                        </div>
                    </div>
                    <h2 class="mt-3">Medical History</h2>
                    <h5>Please select appropriate answers</h5>
                    <div class="row g-5 mt-1 mb-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Any Disability? <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="disability" type="radio" value="Yes" required id="disability_yes">
                                    <label class="form-check-label" for="disability_yes">Yes</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="disability" type="radio" value="No" required id="disability_no">
                                    <label class="form-check-label" for="disability_no">No</label>
                                </div>
                                <input class="form-control" name="disability_details" id="disability_details" type="text" placeholder="Please Specify">
                            </div>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Any Allergies? <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="allergies" type="radio" value="Yes" required id="allergies_yes">
                                    <label class="form-check-label" for="allergies_yes">Yes</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="allergies" type="radio" value="No" required id="allergies_no">
                                    <label class="form-check-label" for="allergies_no">No</label>
                                </div>
                                <input class="form-control" name="allergies_details" id="allergies_details" type="text" placeholder="Please Specify">
                            </div>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Any Medical Issues? <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="medical_issues" type="radio" value="Yes" required id="medical_issues_yes">
                                    <label class="form-check-label" for="medical_issues_yes">Yes</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="medical_issues" type="radio" value="No" required id="medical_issues_no">
                                    <label class="form-check-label" for="medical_issues_no">No</label>
                                </div>
                                <input class="form-control" name="medical_issues_details" id="medical_issues_details" type="text" placeholder="Please Specify">
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-3">Parent/Guardian Information</h2>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Title <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_title" id="parent_title" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Surname <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_surname" id="parent_surname" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>First Name <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_first_name" id="parent_first_name" type="text" required>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Other Names</label>
                            <input class="form-control" name="parent_other_names" id="parent_other_names" type="text">
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Home Address <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_home_address" id="parent_home_address" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Phone Number <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_phone" id="parent_phone" type="text" required>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>State of Origin <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_state_of_origin" id="parent_state_of_origin" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Local Government of Origin <span class="text-danger">*</span></label>
                            <input class="form-control" name="parent_lga" id="parent_lga" type="text" required>
                        </div>
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Father's Occupation <span class="text-danger">*</span></label>
                            <input class="form-control" name="father_occupation" id="father_occupation" type="text" required>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-4 wow fadeInUp">
                            <label>Mother's Occupation <span class="text-danger">*</span></label>
                            <input class="form-control" name="mother_occupation" id="mother_occupation" type="text" required>
                        </div>
                    </div>
                    <h2 class="mt-3">Extra Information</h2>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-12 wow fadeInUp">
                            <label>How did you hear about us? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap">
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Leaflet" required id="hear_leaflet">
                                    <label class="form-check-label" for="hear_leaflet">Leaflet</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Radio" id="hear_radio">
                                    <label class="form-check-label" for="hear_radio">Radio</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Marketing Personnel" id="hear_marketing">
                                    <label class="form-check-label" for="hear_marketing">Marketing Personnel</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Third Party" id="hear_third_party">
                                    <label class="form-check-label" for="hear_third_party">Third Party</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Social Media" id="hear_social_media">
                                    <label class="form-check-label" for="hear_social_media">Social Media</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" name="hear_about_us" type="radio" value="Others" id="hear_others">
                                    <label class="form-check-label" for="hear_others">Others</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-12 wow fadeInUp">
                            <div class="form-check">
                                <input class="form-check-input" name="declaration" id="declaration" type="checkbox" required>
                                <label class="form-check-label" for="declaration">
                                    I declare that the information provided is complete and correct to the best of my knowledge. I understand that any willful misstatement may lead to disqualification. By submitting this form, I agree to abide by the rules and regulations of Hidden Treasures High School, including participating in extension classes for external examinations if required. I acknowledge the admission form and convenience fee of N10,350.
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-5 mt-1">
                        <div class="col-lg-12 wow fadeInUp">
                            <input type="hidden" name="school" value="hiddentreasures">
                            <button type="submit" class="btn btn-primary py-md-3 px-md-5 me-3">Submit and Pay (N10,350)</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Application Form End -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/front/admission.blade.php ENDPATH**/ ?>