<?php include('resources/header.php'); ?>

<!-- BANNER -->
<section class="involved-banner">
    <div class="container text-center">
        <span class="involved-label">
            <i class="bi bi-people-fill me-2"></i>
            Be a Part of Our Mission
        </span>

        <h1 class="mt-3">Get Involved With Us</h1>

        <p class="mb-0">
            Join hands with us to serve humanity and create positive change in
            society.
        </p>
    </div>
</section>

<!-- BREADCRUMB -->
<section class="involved-breadcrumb">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="index">
                        <i class="bi bi-house-door-fill me-1"></i>
                        Home
                    </a>
                </li>

                <li class="breadcrumb-item active">Get Involved</li>
            </ol>
        </nav>
    </div>
</section>
<!-- VOLUNTEER APPLICATION FORM -->

<section class="application-section py-5" id="volunteer-application">
    <div class="container">
        <div class="text-center mb-5">
            <div class="kicker">Join Our Team</div>

            <h2 class="section-title display-6">Volunteer Application</h2>

            <p class="text-secondary">
                If you wish to work as a volunteer under our foundation, please fill
                out the application form below.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
<form
    class="application-card"
    id="volunteerForm"
    action="submit_application"
    method="POST"
>
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-vcard text-success me-2"></i>
                        Personal Information
                    </h5>

                    <div class="row g-3">

                        <!-- NAME -->
                        <div class="col-md-4">
                            <label class="form-label">Name *</label>

                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                placeholder="Enter your full name"
                                required />
                        </div>



                        <!-- MOBILE -->
                        <div class="col-md-4">
                            <label class="form-label">Mobile No *</label>

                            <input
                                type="tel"
                                class="form-control"
                                id="mobileNumber"
                                name="mobile"
                                placeholder="Enter mobile number"
                                maxlength="10"
                                pattern="[6-9][0-9]{9}"
                                required />
                        </div>
                        <!-- EMAIL -->
                        <div class="col-md-4">
                            <label class="form-label">Email</label>

                            <input
                                type="email"
                                class="form-control"
                                id="emailAddress"
                                name="email"
                                placeholder="Enter your email address" />
                        </div>


                       


<!-- PASSWORD -->
<div class="col-md-6">
    <label class="form-label">Password *</label>

    <input
        type="password"
        class="form-control"
        name="password"
        id="password"
        placeholder="Create your password"
        minlength="8"
        required
    />
</div>

<!-- CONFIRM PASSWORD -->
<div class="col-md-6">
    <label class="form-label">Confirm Password *</label>

    <input
        type="password"
        class="form-control"
        name="confirm_password"
        id="confirmPassword"
        placeholder="Confirm your password"
        minlength="8"
        required
    />
</div>


                        <!-- ADDRESS -->
                        <div class="col-12">
                            <label class="form-label">Address</label>

                            <textarea
                                class="form-control"
                                name="address"
                                rows="3"
                                placeholder="Enter your address"></textarea>
                        </div>

                        <!-- WHY VOLUNTEER -->
                        <div class="col-12">
                            <label class="form-label">
                                Why do you want to become a volunteer?
                            </label>

                            <textarea
                                class="form-control"
                                name="reason"
                                rows="3"
                                placeholder="Write a short description"></textarea>
                        </div>

                        <!-- TERMS -->
                        <div class="col-12">
                            <div class="form-check mt-2">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="agreeTerms"
                                    name="agree_terms"
                                    required />

                                <label class="form-check-label small" for="agreeTerms">
                                    I agree with the principles and conditions of the
                                    foundation and confirm that the information provided is
                                    correct.
                                </label>
                            </div>
                        </div>

                        <!-- SUBMIT -->
                        <div class="col-12 mt-4">
                            <button
                                type="submit"
                                class="submit-application-btn"
                                id="submitApplication">
                                Submit Volunteer Application
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>

                            <p class="text-secondary text-center small mt-3 mb-0">
                                Please ensure that all the information provided is correct
                                before submitting your application.
                            </p>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


<!-- JOIN OPTIONS -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="kicker">Be Our Associate</div>

            <h2 class="section-title display-6">Get Involved With Us</h2>

            <p class="text-secondary">
                You can join us in various ways. If you wish to be a part of our
                welfare activities, choose the option that suits your interest.
            </p>
        </div>

        <div class="row g-4">
            <!-- REGULAR DONOR -->
            <div class="col-lg-3 col-md-6">
                <div class="join-option-card">
                    <div class="join-option-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>

                    <h5>Regular Donor</h5>

                    <p>
                        Support our humanitarian activities through regular
                        contributions.
                    </p>

                    <a href="donate" class="join-option-btn">
                        Join Now
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- LIFETIME DONOR -->
            <div class="col-lg-3 col-md-6">
                <div class="join-option-card">
                    <div class="join-option-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>

                    <h5>Lifetime & Donor Member</h5>

                    <p>
                        Become a long-term supporter and contribute towards our mission.
                    </p>

                    <a href="contact" class="join-option-btn">
                        Join Now
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- VOLUNTEER -->
            <div class="col-lg-3 col-md-6">
                <div class="join-option-card active">
                    <div class="join-option-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h5>Volunteer</h5>

                    <p>
                        Dedicate your time and skills to serve humanity and support our
                        activities.
                    </p>

                    <a href="#volunteer-application" class="join-option-btn">
                        Apply Now
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- CAREER -->
            <div class="col-lg-3 col-md-6">
                <div class="join-option-card">
                    <div class="join-option-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>

                    <h5>Career</h5>

                    <p>
                        Use your professional skills to contribute to meaningful welfare
                        activities.
                    </p>

                    <a href="contact" class="join-option-btn">
                        Explore
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BECOME OUR ASSOCIATE -->
<section class="py-5 bg-light" id="volunteer">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <img
                    src="https://cdn.assunnahfoundation.org/v2/assets/images/volunteer-01.webp"
                    alt="Volunteer with our Foundation"
                    class="volunteer-image" />
            </div>

            <div class="col-lg-7">
                <div class="kicker">Become Our Associate</div>

                <h2 class="section-title display-6 mb-3">Join Us as a Volunteer</h2>

                <p class="volunteer-description">
                    Join as a volunteer of our foundation and become a companion in
                    transforming society. Dedicate yourself to serving humanity for
                    the pleasure of Allah.
                </p>

                <h5 class="fw-bold mt-4">
                    Rules and Conditions for Becoming a Volunteer:
                </h5>

                <ul class="volunteer-rules">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>
                            Must agree with the principles and ideals of the foundation.
                        </span>
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span> Must have an interest in service-oriented work. </span>
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span> Should not expect any form of remuneration. </span>
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>
                            Must maintain trustworthiness in project implementation.
                        </span>
                    </li>
                </ul>

                <div class="hadith-box">
                    <i class="bi bi-quote fs-3"></i>
                    <p class="mb-0 mt-2">
                        The best of people are those who are most beneficial to others.
                    </p>
                    <small class="d-block mt-2">
                        Sahih al-Jami' as-Saghir, 3289
                    </small>
                </div>
            </div>
        </div>
    </div>
</section>



<?php include('resources/footer.php'); ?>