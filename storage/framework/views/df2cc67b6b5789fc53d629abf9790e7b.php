

<?php $__env->startSection('title', 'FAQ & Help'); ?>

<?php $__env->startSection('content'); ?>
<style>
    @media (max-width: 576px) {
    .section-title {
        font-size: 14px;
        padding: 6px 10px;
    }
    h1 {
        font-size: 28px;
    }
}

</style>
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="watermark">Hidden Treasures</div>
        <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active position-relative">
                    <img class="img-fluid w-100" src="https://i.imgur.com/nOmUvD0.jpeg" alt="Classroom" style="object-fit: cover; height: 100vh;" onerror="this.src='https://via.placeholder.com/1200x500?text=Classroom'">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                        <div class="container">
                            <div class="row justify-content-start mt-4 mt-sm-0">
                                <div class="col-sm-10 col-lg-8">
                                    <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                    <h1 class="display-3 text-white">FAQ & Help</h1>
                                    <p class="fs-5 text-white mb-4 pb-2">Find answers to common questions about admissions, academics, and portal access, or contact our support team for personalized assistance.</p>
                                    <a href="#faq" class="btn btn-primary py-md-3 px-md-5 me-3">Explore FAQs</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item position-relative">
                    <img class="img-fluid w-100" src="https://www.kenyanews.go.ke/wp-content/uploads/2023/01/school.png" alt="School Building" style="object-fit: cover; height: 100vh;" onerror="this.src='https://via.placeholder.com/1200x500?text=School+Building'">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                        <div class="container">
                            <div class="row justify-content-start mt-4 mt-sm-0">
                                <div class="col-sm-10 col-lg-8">
                                    <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                    <h1 class="display-3 text-white">Support at Your Fingertips</h1>
                                    <p class="fs-5 text-white mb-4 pb-2">Our dedicated support team is here to assist students, parents, and staff with any inquiries. Reach out via email, WhatsApp, or our contact form.</p>
                                    <a href="#help" class="btn btn-primary py-md-3 px-md-5 me-3">Get Help</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

    <!-- FAQ Start -->
    <div class="container-fluid py-5" id="faq">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="container text-center wow fadeInUp" data-wow-delay="0.1s">
    <h6 class="section-title bg-white text-primary d-inline-block px-3 py-2 rounded shadow-sm mb-3">
        Frequently Asked Questions
    </h6>
    <h1 class="fw-bold mb-4 display-5 display-md-4 display-lg-3">
        Your Questions Answered
    </h1>
</div>

            <div class="accordion" id="faqAccordion">
                <!-- Admissions Category -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="headingAdmissions">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissions" aria-expanded="true" aria-controls="collapseAdmissions">
                            Admissions
                        </button>
                    </h2>
                    <div id="collapseAdmissions" class="accordion-collapse collapse show" aria-labelledby="headingAdmissions" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="accordion" id="admissionsSubAccordion">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingAdm1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdm1" aria-expanded="false" aria-controls="collapseAdm1">
                                            How do I apply for admission?
                                        </button>
                                    </h3>
                                    <div id="collapseAdm1" class="accordion-collapse collapse" aria-labelledby="headingAdm1">
                                        <div class="accordion-body">
                                            To apply, download the entrance form from the <a href="<?php echo e(url('/admission')); ?>">Admission page</a>, complete it, pay N10,350, and submit it with proof of payment to <a href="mailto:admissions@hiddentreasures.sch.ng">admissions@hiddentreasures.sch.ng</a> or WhatsApp +234 909 925 6743. You’ll receive an exam code upon confirmation.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingAdm2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdm2" aria-expanded="false" aria-controls="collapseAdm2">
                                            What is the admission fee?
                                        </button>
                                    </h3>
                                    <div id="collapseAdm2" class="accordion-collapse collapse" aria-labelledby="headingAdm2">
                                        <div class="accordion-body">
                                            The admission form and convenience fee is N10,350, payable during the application process. Additional fees (e.g., tuition) will be communicated upon acceptance.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Academics Category -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="headingAcademics">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAcademics" aria-expanded="false" aria-controls="collapseAcademics">
                            Academics
                        </button>
                    </h2>
                    <div id="collapseAcademics" class="accordion-collapse collapse" aria-labelledby="headingAcademics" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="accordion" id="academicsSubAccordion">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingAca1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAca1" aria-expanded="false" aria-controls="collapseAca1">
                                            What curriculum does the school follow?
                                        </button>
                                    </h3>
                                    <div id="collapseAca1" class="accordion-collapse collapse" aria-labelledby="headingAca1">
                                        <div class="accordion-body">
                                            Hidden Treasures High School follows the Nigerian National Curriculum with a strong emphasis on STEM (Science, Technology, Engineering, Mathematics) education, supplemented by extracurricular activities for holistic development.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingAca2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAca2" aria-expanded="false" aria-controls="collapseAca2">
                                            Are there after-school programs?
                                        </button>
                                    </h3>
                                    <div id="collapseAca2" class="accordion-collapse collapse" aria-labelledby="headingAca2">
                                        <div class="accordion-body">
                                            Yes, we offer after-school programs, including STEM clubs, sports, and extension classes for external examinations, fostering both academic and personal growth.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Portals Category -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="headingPortals">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePortals" aria-expanded="false" aria-controls="collapsePortals">
                            Student & Staff Portals
                        </button>
                    </h2>
                    <div id="collapsePortals" class="accordion-collapse collapse" aria-labelledby="headingPortals" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="accordion" id="portalsSubAccordion">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingPor1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePor1" aria-expanded="false" aria-controls="collapsePor1">
                                            How do I access the Student Portal?
                                        </button>
                                    </h3>
                                    <div id="collapsePor1" class="accordion-collapse collapse" aria-labelledby="headingPor1">
                                        <div class="accordion-body">
                                            Visit the <a href="<?php echo e(url('/portal')); ?>">Student Portal</a>, enter your registration number and password, and log in. Contact <a href="mailto:support@hiddentreasures.sch.ng">support@hiddentreasures.sch.ng</a> if you encounter issues.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingPor2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePor2" aria-expanded="false" aria-controls="collapsePor2">
                                            I forgot my Staff Portal password. What should I do?
                                        </button>
                                    </h3>
                                    <div id="collapsePor2" class="accordion-collapse collapse" aria-labelledby="headingPor2">
                                        <div class="accordion-body">
                                            Contact the IT department at <a href="mailto:support@hiddentreasures.sch.ng">support@hiddentreasures.sch.ng</a> or WhatsApp +234 909 925 6743 to reset your password.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- General Category -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="headingGeneral">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGeneral" aria-expanded="false" aria-controls="collapseGeneral">
                            General
                        </button>
                    </h2>
                    <div id="collapseGeneral" class="accordion-collapse collapse" aria-labelledby="headingGeneral" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="accordion" id="generalSubAccordion">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingGen1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGen1" aria-expanded="false" aria-controls="collapseGen1">
                                            What are the school’s operating hours?
                                        </button>
                                    </h3>
                                    <div id="collapseGen1" class="accordion-collapse collapse" aria-labelledby="headingGen1">
                                        <div class="accordion-body">
                                            The school operates from 8:00 AM to 4:00 PM, Monday to Friday. Administrative offices are open from 7:30 AM to 5:00 PM.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingGen2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGen2" aria-expanded="false" aria-controls="collapseGen2">
                                            How can I contact the school?
                                        </button>
                                    </h3>
                                    <div id="collapseGen2" class="accordion-collapse collapse" aria-labelledby="headingGen2">
                                        <div class="accordion-body">
                                            Reach out via email at <a href="mailto:info@hiddentreasures.sch.ng">info@hiddentreasures.sch.ng</a>, call +234 909 925 6743, or use the contact form below.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQ End -->

    <!-- Help Start -->
    <div class="container-fluid py-5" id="help">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Need Assistance?</h6>
                <h1 class="mb-5">Contact Our Support Team</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="mb-4">Get in Touch</h2>
                    <p class="mb-4">Our support team is here to assist with any questions or issues. Reach out via:</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-envelope me-2 text-primary"></i><a href="mailto:support@hiddentreasures.sch.ng">support@hiddentreasures.sch.ng</a></li>
                        <li class="mb-2"><i class="fa fa-phone me-2 text-primary"></i><a href="https://wa.me/+2349099256743">WhatsApp: +234 909 925 6743</a></li>
                        <li class="mb-2"><i class="fa fa-map-marker-alt me-2 text-primary"></i>123 Hidden Treasures Road, Lagos, Nigeria</li>
                    </ul>
                    <p class="mt-4">For urgent inquiries, use the contact form, and we’ll respond within 24 hours.</p>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h2 class="mb-4">Submit a Query</h2>
                    <form id="helpForm" action="" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php if(session('success')): ?>
                            <div class="alert alert-success text-center mb-4">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>
                        <?php if(session('error')): ?>
                            <div class="alert alert-danger text-center mb-4">
                                <?php echo e(session('error')); ?>

                            </div>
                        <?php endif; ?>
                        <div class="mb-4">
                            <label for="name" class="form-label"><h5>Name</h5></label>
                            <input type="text" class="form-control py-3" id="name" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label"><h5>Email</h5></label>
                            <input type="email" class="form-control py-3" id="email" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label"><h5>Message</h5></label>
                            <textarea class="form-control py-3" id="message" name="message" rows="5" placeholder="Your Question or Issue" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary py-md-3 px-md-5 me-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Help End -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/front/faq.blade.php ENDPATH**/ ?>