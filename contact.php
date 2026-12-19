<?php
include('resources/header.php');
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['contact_message'] ?? '';
$messageType = $_SESSION['contact_message_type'] ?? 'success';

unset(
    $_SESSION['contact_message'],
    $_SESSION['contact_message_type']
);



?>

<!-- PAGE BANNER -->
<section class="contact-banner">
    <div class="container text-center">
        <div class="kicker text-warning">Get In Touch</div>
        <h1>Contact Us</h1>
        <p class="mb-0">
            We would love to hear from you. Connect with us and be a part of our mission.
        </p>
    </div>
</section>


<!-- BREADCRUMB -->
 <section class="activities-breadcrumb">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="index">
                <i class="bi bi-house-door-fill me-1"></i>
                Home
              </a>
            </li>

            <li class="breadcrumb-item active">Contact Us</li>
          </ol>
        </nav>
      </div>
    </section>


<!-- CONTACT INFORMATION -->
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <div class="kicker">Contact Information</div>
            <h2 class="section-title display-6">Let's Connect With Us</h2>
            <p class="text-secondary">
                Reach out to us for volunteering, donations, collaboration or any enquiry.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5>Our Address</h5>
                    <p>Sundarban, West Bengal, India</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h5>Email Address</h5>
                    <p>sundarbanummahfoundations@gmail.com</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h5>Phone Number</h5>
                    <p>+91 6297261776 </p>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- CONTACT FORM -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-5">

                <div class="kicker">Send Us A Message</div>

                <h2 class="section-title display-6 mb-3">
                    Let's Connect and Work Together.
                </h2>

                <p class="text-secondary mb-4">
                    Have a question or want to support our activities?
                    Fill out the form and our team will get back to you.
                </p>

                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>
                    <span>Volunteer with our foundation</span>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>
                    <span>Support our welfare programmes</span>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>
                    <span>Partner with us for social change</span>
                </div>

            </div>

            <div class="col-lg-7">

                <?php if ($message !== ''): ?>

                    <div class="alert alert-<?php echo htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show">

                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>


                <form
                    class="contact-form-card"
                    method="POST"
                    action="contact-action"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Full Name *
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                placeholder="Enter your name"
                                maxlength="150"
                                required
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                placeholder="Enter phone number"
                                maxlength="20"
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label fw-semibold">
                                Email Address *
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter email address"
                                maxlength="150"
                                required
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label fw-semibold">
                                Subject
                            </label>

                            <input
                                type="text"
                                name="subject"
                                class="form-control"
                                placeholder="Enter subject"
                                maxlength="255"
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label fw-semibold">
                                Your Message *
                            </label>

                            <textarea
                                name="message"
                                class="form-control"
                                rows="5"
                                placeholder="Write your message here..."
                                required
                            ></textarea>

                        </div>


                        <div class="col-12">

                            <button
                                type="submit"
                                name="submit_contact"
                                value="1"
                                class="contact-submit-btn"
                            >

                                Send Message

                                <i class="bi bi-send-fill ms-2"></i>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>
</section>


<!-- GOOGLE MAP -->
<section class="py-5">
    <div class="container">

        <div class="text-center mb-4">
            <div class="kicker">Find Us</div>
            <h2 class="section-title display-6">Our Location</h2>
            <p class="text-secondary">
                Visit us and become a part of our journey.
            </p>
        </div>

        <div class="contact-map">
            <iframe
                src="https://www.google.com/maps?q=Sundarban,West%20Bengal,India&output=embed"
                loading="lazy"
                allowfullscreen>
            </iframe>
        </div>

    </div>
</section>


<!-- CTA SECTION -->
<section class="py-5">
    <div class="container">
        <div class="contact-cta text-center">

            <h2>Be a Part of Our Mission</h2>

            <p class="mt-3 mb-4">
                Your support can bring hope and positive change to many lives.
                Join hands with us to make a difference.
            </p>

            <a href="donate" class="btn">
                Donate Now
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>
    </div>
</section>

<?php include('resources/footer.php'); ?>
