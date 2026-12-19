<?php
$donationFunds = [
    "Masjid Complex & Islamic Center Fund",
    "Education Fund",
    "Emergency Relief Fund",
    "Zakat Fund",
    "Sadaqah Jariyah Fund",
    "General Fund",
    "Iftar Fund",
    "Self-Reliance Fund",
    "Medical & Healthcare Fund",
    "Qurbani for All"
];

$requestedFund = trim($_GET["donation_for"] ?? "");

$selectedFund = in_array($requestedFund, $donationFunds, true)
    ? $requestedFund
    : "Emergency Relief Fund";

include('resources/header.php');
$donationError = $_SESSION["donation_error"] ?? "";
unset($_SESSION["donation_error"]);

if (empty($_SESSION["donation_csrf_token"])) {
    $_SESSION["donation_csrf_token"] = bin2hex(random_bytes(32));
}
?>
<!-- PAGE BANNER -->
<section class="relief-banner">
  <div class="container text-center">
    <span class="relief-banner-label">
      <i class="bi bi-heart-fill me-2"></i>
      Our Humanitarian Initiatives
    </span>

	  <h1><?= htmlspecialchars($selectedFund, ENT_QUOTES, 'UTF-8') ?></h1>

    <p>
      Standing beside vulnerable families during floods, cyclones, fires and
      other natural disasters. Your support can bring hope and relief to
      those who need it most.
    </p>
  </div>
</section>

<!-- BREADCRUMB -->
<div class="relief-breadcrumb">
  <div class="container">
    <a href="index">Home</a>
    <i class="bi bi-chevron-right mx-2"></i>
    <a href="donation">Donation</a>
    <i class="bi bi-chevron-right mx-2"></i>
    <span><?= htmlspecialchars($selectedFund, ENT_QUOTES, 'UTF-8') ?></span>
  </div>
</div>
<!-- DONATION FORM -->
<section class="donation-section py-5" id="donation-form">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-kicker">Make a Difference</span>

      <h2 class="section-title display-6 mt-2">Support <?= htmlspecialchars($selectedFund, ENT_QUOTES, 'UTF-8') ?></h2>

      <p class="text-secondary">
        Your contribution can help provide essential assistance to families
        affected by disasters.
      </p>
    </div>

    <div class="row g-4">

      <!-- FORM -->

      <!-- FORM -->
      <div class="col-lg-7">
        <div class="donation-form-card">

          <div class="form-heading">
            <div class="form-heading-icon">
              <i class="bi bi-heart-fill"></i>
            </div>

            <div>
              <h4>Make a Donation</h4>
              <small class="text-secondary">Your support matters</small>
            </div>
          </div>
          <?php if ($donationError !== ""): ?>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($donationError, ENT_QUOTES, 'UTF-8') ?>
            </div>
          <?php endif; ?>

          <form id="reliefDonationForm" action="donation_payment" method="POST">
            <input
              type="hidden"
              name="csrf_token"
              value="<?= htmlspecialchars($_SESSION["donation_csrf_token"], ENT_QUOTES, 'UTF-8') ?>" />

            <!-- VOLUNTEER ID / PHONE -->
            <div class="mb-3">
              <label class="form-label">
                Volunteer ID / Phone *
              </label>
              <div class="input-group">
                <input
                  type="text"
                  class="form-control"
                  name="user_id"
                  id="userId"
                  placeholder="Enter Volunteer ID or mobile number"
                  required />

                <button
                  type="button"
                  class="btn btn-outline-success"
                  id="fetchUserBtn">
                  Fetch Details
                </button>
              </div>
              <small id="userFetchStatus" class="text-secondary"></small>
            </div>

            <!-- NAME -->
            <div class="mb-3">
              <label class="form-label">Name *</label>

              <input
                type="text"
                class="form-control"
                name="name"
                id="donorName"
                placeholder="Fetch account details first"
                readonly
                required />
            </div>

            <!-- PHONE -->
            <div class="mb-3">
              <label class="form-label">Phone *</label>

              <input
                type="tel"
                class="form-control"
                name="phone"
                id="donorPhone"
                readonly
                required />
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
              <label class="form-label">Email *</label>

              <input
                type="email"
                class="form-control"
                name="email"
                id="donorEmail"
                readonly
                required />
            </div>

            <!-- ADDRESS -->
            <div class="mb-3">
              <label class="form-label">
                Address <span class="text-secondary">(Optional)</span>
              </label>

              <textarea
                class="form-control"
                name="address"
                id="donorAddress"
                rows="3"></textarea>
            </div>

            <!-- DONOR TYPE -->
            <div class="mb-3">
              <label class="form-label">Donate As *</label>

              <select
                class="form-select"
                name="donor_type"
                id="donorType"
                required>
                <option value="">Choose Individual or Organization</option>
                <option value="Individual">Individual</option>
                <option value="Organization">Organization</option>
              </select>
            </div>

            <!-- ORGANIZATION DETAILS -->
            <div id="organizationFields" style="display: none;">

              <div class="mb-3">
                <label class="form-label">Organization Name *</label>

                <input
                  type="text"
                  class="form-control"
                  name="organization_name"
                  id="organizationName" />
              </div>

              <div class="mb-3">
                <label class="form-label">Organization Address *</label>

                <textarea
                  class="form-control"
                  name="organization_address"
                  id="organizationAddress"
                  rows="3"></textarea>
              </div>

            </div>

            <!-- AMOUNT -->
            <div class="mb-3">
              <label class="form-label">Donation Amount *</label>

              <div class="amount-input">
                <span>Rs. </span>

                <input
                  type="number"
                  class="form-control"
                  name="amount"
                  id="donationAmount"
                  min="1"
                  step="0.01"
                  placeholder="Enter donation amount"
                  required />
              </div>
            </div>


            <!-- DONATION FOR -->
            <div class="mb-3">
              <label class="form-label">Donation For *</label>

              <select
                class="form-select"
                name="donation_for"
                id="donationFor"
                required>
                <option value="">Select Donation Fund</option>

                <?php foreach ($donationFunds as $fund): ?>

                  <option
                    value="<?= htmlspecialchars($fund, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $selectedFund === $fund ? "selected" : "" ?>>
                    <?= htmlspecialchars($fund, ENT_QUOTES, 'UTF-8') ?>

                    <?php if ($fund === "Regular Donation Fund"): ?>
                      - নিয়মিত অনুদান তহবিল
                    <?php endif; ?>

                  </option>

                <?php endforeach; ?>

              </select>
            </div>

            <!-- SUBMIT -->
            <button type="submit" class="donate-submit" id="donateSubmitBtn" disabled>
              <i class="bi bi-heart-fill me-2"></i>
              Donate Now
            </button>

            <p class="text-secondary text-center mt-3 mb-0" style="font-size: 12px">
              By pressing Donate, you agree to our
              <a href="#">Terms and Conditions</a>
              and
              <a href="#">Privacy Policy</a>.
            </p>

          </form>
        </div>
      </div>


      <!-- ORGANIZATION TOGGLE SCRIPT -->

      <script>
        document.addEventListener("DOMContentLoaded", function() {

          const donorType = document.getElementById("donorType");
          const organizationFields = document.getElementById("organizationFields");
          const organizationName = document.getElementById("organizationName");
          const organizationAddress = document.getElementById("organizationAddress");

          const userId = document.getElementById("userId");
          const fetchUserBtn = document.getElementById("fetchUserBtn");
          const userFetchStatus = document.getElementById("userFetchStatus");

          const donorName = document.getElementById("donorName");
          const donorPhone = document.getElementById("donorPhone");
          const donorEmail = document.getElementById("donorEmail");
          const donorAddress = document.getElementById("donorAddress");

          const donationForm = document.getElementById("reliefDonationForm");
          const donateSubmitBtn = document.getElementById("donateSubmitBtn");

          let accountVerified = false;

          // ORGANIZATION FIELDS
          function toggleOrganizationFields() {

            const isOrganization = donorType.value === "Organization";

            organizationFields.style.display = isOrganization ? "block" : "none";

            organizationName.required = isOrganization;
            organizationAddress.required = isOrganization;

            if (!isOrganization) {
              organizationName.value = "";
              organizationAddress.value = "";
            }
          }

          donorType.addEventListener("change", toggleOrganizationFields);
          toggleOrganizationFields();


          // RESET FETCHED DETAILS
          function resetAccountDetails() {

            accountVerified = false;
            donateSubmitBtn.disabled = true;

            donorName.value = "";
            donorPhone.value = "";
            donorEmail.value = "";
            donorAddress.value = "";
          }

          userId.addEventListener("input", function() {

            resetAccountDetails();

            userFetchStatus.textContent = "";
            userFetchStatus.className = "text-secondary";
          });


          // FETCH VOLUNTEER DETAILS
          fetchUserBtn.addEventListener("click", fetchUserDetails);

          userId.addEventListener("keydown", function(event) {

            if (event.key === "Enter") {
              event.preventDefault();
              fetchUserDetails();
            }
          });


          async function fetchUserDetails() {

            const searchValue = userId.value.trim();

            if (!searchValue) {

              userFetchStatus.textContent =
                "Please enter your Volunteer ID or mobile number.";

              userFetchStatus.className = "text-danger";

              return;
            }

            resetAccountDetails();

            fetchUserBtn.disabled = true;
            fetchUserBtn.textContent = "Loading...";

            userFetchStatus.textContent = "";
            userFetchStatus.className = "text-secondary";

            try {

              const response = await fetch(
                "fetch_user_details?user_id=" +
                encodeURIComponent(searchValue)
              );

              const data = await response.json();

              if (!response.ok || !data.success) {

                userFetchStatus.textContent = "Account not found.";
                userFetchStatus.className = "text-danger";

                const joinNow = confirm(
                  "Account not found!\n\n" +
                  "Would you like to join Sundarban Ummah Welfare Foundation?\n\n" +
                  "Click OK to Join Now or Cancel to stay here."
                );

                if (joinNow) {
                  window.location.href = "get-involved";
                }

                return;
              }

              donorName.value = data.name || "";
              donorPhone.value = data.phone || "";
              donorEmail.value = data.email || "";
              donorAddress.value = data.address || "";

              accountVerified = true;
              donateSubmitBtn.disabled = false;

              userFetchStatus.textContent =
                "Account verified! You can now proceed with your donation.";

              userFetchStatus.className = "text-success";

            } catch (error) {

              userFetchStatus.textContent =
                "Unable to fetch account details. Please try again.";

              userFetchStatus.className = "text-danger";

            } finally {

              fetchUserBtn.disabled = false;
              fetchUserBtn.textContent = "Fetch Details";
            }
          }


          // FORM SUBMISSION CHECK
          donationForm.addEventListener("submit", function(event) {

            if (!accountVerified) {

              event.preventDefault();

              alert("Please fetch and verify your Volunteer account first.");

              return;
            }

            if (donorType.value === "Organization") {

              if (
                !organizationName.value.trim() ||
                !organizationAddress.value.trim()
              ) {

                event.preventDefault();

                alert("Please enter your organization details.");
              }
            }
          });

        });
      </script>



      <!-- SECURE PAYMENT -->
      <div class="col-lg-5">
        <div class="bank-card">
          <div class="form-heading">
            <div class="form-heading-icon">
              <i class="bi bi-shield-lock"></i>
            </div>

            <div>
              <h4>Secure Online Payment</h4>
              <small class="text-secondary">Powered by Cashfree</small>
            </div>
          </div>

          <p class="text-secondary mt-4">
            After you select <strong>Donate Now</strong>, you will continue to
            Cashfree's secure checkout to complete your payment. Your donation
            will be confirmed automatically after Cashfree verifies it.
          </p>

          <div class="payment-note">
            <i class="bi bi-info-circle-fill me-2" style="color: #55a6a0"></i>
            Do not share your card, UPI PIN, or banking password with anyone.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php

$fundDescriptions = [

    "Masjid Complex & Islamic Center Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🕌 মসজিদ কমপ্লেক্স ও ইসলামিক সেন্টার</span>
        <h2 class="section-title mt-2">আসুন, গড়ে তুলি আল্লাহর ঘর</h2>
        <p class="lead">সওয়াব অর্জনের উত্তম মাধ্যম।</p>

        <p>মসজিদ শুধু নামাজ আদায়ের স্থান নয়; এটি ঈমান, ইবাদত, শিক্ষা, ঐক্য ও মানবতার এক পবিত্র কেন্দ্র। একটি মসজিদ নির্মাণ মানে এমন একটি পবিত্র স্থান গড়ে তোলা, যেখানে প্রতিদিন আল্লাহর নাম উচ্চারিত হবে, কুরআন তিলাওয়াত হবে, শিশুরা দ্বীনি শিক্ষা অর্জন করবে এবং মুসলিম উম্মাহ একত্রিত হয়ে ইবাদত করবে।</p>

        <blockquote>যে ব্যক্তি আল্লাহর সন্তুষ্টির উদ্দেশ্যে একটি মসজিদ নির্মাণ করে, আল্লাহ তার জন্য জান্নাতে একটি ঘর নির্মাণ করেন। <small>— সহিহ বুখারি ও সহিহ মুসলিম</small></blockquote>

        <p>আপনার সামান্য দান, হতে পারে অসংখ্য নেকির মাধ্যম।</p>
        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের উদ্যোগে আমরা একটি সুন্দর মসজিদ কমপ্লেক্স ও ইসলামিক সেন্টার গড়ে তোলার স্বপ্ন দেখছি।</p>

        <h5>আমাদের লক্ষ্য:</h5>
        <ul>
            <li>পবিত্র মসজিদ নির্মাণ ও উন্নয়ন।</li>
            <li>অজুখানা ও প্রয়োজনীয় সুযোগ-সুবিধা তৈরি।</li>
            <li>মক্তব, মাদ্রাসা ও কুরআন শিক্ষার ব্যবস্থা।</li>
            <li>ইসলামিক লাইব্রেরি ও দ্বীনি শিক্ষার পরিবেশ গড়ে তোলা।</li>
            <li>ইসলামের সঠিক জ্ঞান ও নৈতিক শিক্ষা ছড়িয়ে দেওয়া।</li>
        </ul>

        <p>হয়তো আপনার সামান্য অনুদানেই মসজিদের একটি ইট বসবে, কোনো শিশু কুরআন শিখবে, কোনো মুসল্লি সিজদায় লুটিয়ে পড়বে।</p>
        <p>আপনার দান থেমে গেলেও, আপনার দানের মাধ্যমে যদি ভালো কাজ চলতে থাকে, ইনশাআল্লাহ তার সওয়াব আপনি পেতে থাকবেন।</p>
        <p><strong>আসুন, আমরা সবাই মিলে আল্লাহর ঘর নির্মাণ ও দ্বীনি শিক্ষার প্রসারে সহযোগিতা করি।</strong></p>
    </div>
HTML,

    "Education Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">📚 শিক্ষা বিষয়ক কার্যক্রম</span>
        <h2 class="section-title mt-2">আসুন, শিক্ষার আলো ছড়িয়ে দিই</h2>
        <p class="lead">গড়ে তুলি সুন্দর ভবিষ্যৎ।</p>

        <p>শিক্ষা প্রতিটি শিশুর মৌলিক অধিকার। কিন্তু আজও অনেক অসহায় ও দরিদ্র শিশু অর্থের অভাবে পড়াশোনা করতে পারে না। আমরা চাই, কোনো শিশু যেন শুধু অভাবের কারণে শিক্ষার আলো থেকে বঞ্চিত না হয়।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের উদ্যোগে অসহায় ও মেধাবী শিক্ষার্থীদের বই, খাতা, কলম, স্কুলের পোশাক, শিক্ষা উপকরণ, বৃত্তি এবং দ্বীনি ও সাধারণ শিক্ষার প্রসারে সহযোগিতা করা আমাদের লক্ষ্য।</p>

        <h5>❤️ আপনার দান, একটি শিশুর স্বপ্নের নতুন ঠিকানা।</h5>
        <p>একটি শিশুকে শিক্ষিত করা মানে শুধু একটি জীবন বদলে দেওয়া নয়, বরং একটি সুন্দর সমাজ ও ভবিষ্যৎ গড়ে তোলা।</p>

        <blockquote>
            যে হাতে আজ কলম তুলে দেবেন, সেই হাত একদিন ভবিষ্যৎ গড়বে।<br>
            যে শিশুর চোখে আজ স্বপ্ন জাগাবেন, সেই শিশু একদিন সমাজকে আলোকিত করবে।
        </blockquote>

        <p>আসুন, একটি শিশুর শিক্ষার দায়িত্ব নিতে এগিয়ে আসি। আপনার সামান্য অনুদানও হতে পারে একটি শিশুর স্বপ্ন পূরণের প্রথম ধাপ।</p>
        <p><strong>আল্লাহ আমাদের সকলের দান কবুল করুন। আমিন।</strong></p>
    </div>
HTML,

    "Emergency Relief Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🆘 জরুরি দুর্যোগ সহায়তা তহবিল</span>
        <h2 class="section-title mt-2">বিপদের দিনে মানুষের পাশে দাঁড়াই</h2>
        <p class="lead">মানবতার হাত বাড়াই।</p>

        <p>বন্যা, ঘূর্ণিঝড়, অগ্নিকাণ্ড, প্রাকৃতিক দুর্যোগ কিংবা যেকোনো জরুরি বিপদে অসহায় মানুষের পাশে দাঁড়ানোই আমাদের লক্ষ্য।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের উদ্যোগে ক্ষতিগ্রস্ত ও বিপদগ্রস্ত মানুষের জন্য খাদ্য, বিশুদ্ধ পানি, পোশাক, ওষুধ এবং জরুরি প্রয়োজনীয় সামগ্রী পৌঁছে দিতে আমরা কাজ করতে চাই।</p>

        <h5>❤️ আপনার সামান্য দান, কারও বিপদের দিনে হতে পারে বেঁচে থাকার আশার আলো।</h5>

        <p>আজ আপনি কারও পাশে দাঁড়ান, আগামীকাল আপনার বিপদে হয়তো কেউ পাশে দাঁড়াবে।</p>

        <p><strong>আসুন, মানবতার কল্যাণে একসঙ্গে এগিয়ে আসি।</strong> অসহায় মানুষের মুখে হাসি ফোটাতে আপনার সহযোগিতা আমাদের একান্ত কাম্য।</p>

        <p>আল্লাহ আমাদের সকলের দান কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Sadaqah Jariyah Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🤲 সদকায়ে জারিয়া</span>
        <h2 class="section-title mt-2">এমন দান করুন, যার সওয়াব মৃত্যুর পরেও অব্যাহত থাকে</h2>

        <p>মানুষের জীবন ক্ষণস্থায়ী, কিন্তু কিছু নেক আমলের সওয়াব মৃত্যুর পরেও চলতে থাকে। সদকায়ে জারিয়া হলো এমন এক মহৎ দান, যার উপকার মানুষের কাছে পৌঁছাতে থাকলে আল্লাহর ইচ্ছায় দাতার জন্যও সওয়াব অব্যাহত থাকে।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের মাধ্যমে বিশুদ্ধ পানির ব্যবস্থা, দ্বীনি ও সাধারণ শিক্ষা, কুরআন শিক্ষা, জনকল্যাণমূলক কাজ এবং মানুষের দীর্ঘস্থায়ী উপকার হয় এমন কাজে আপনার দান ব্যয় করা হবে।</p>

        <h5>❤️ আজকের আপনার দান, আগামী দিনের স্থায়ী নেকির মাধ্যম।</h5>

        <p>এক ফোঁটা পানি কারও তৃষ্ণা মেটাতে পারে, একটি বই কারও জীবন আলোকিত করতে পারে, একটি ভালো উদ্যোগ অসংখ্য মানুষের উপকার করতে পারে।</p>

        <p>আসুন, এমন কিছু করে যাই—যার উপকার চলতে থাকবে, আর আল্লাহর কাছে সওয়াবের আশা বেঁচে থাকবে।</p>

        <p><strong>আল্লাহ আমাদের দানকে কবুল করুন এবং সদকায়ে জারিয়ার অংশীদার হওয়ার তৌফিক দান করুন। আমিন।</strong></p>
    </div>
HTML,

    "General Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">❤️ জেনারেল তহবিল</span>
        <h2 class="section-title mt-2">মানুষের কল্যাণে আপনার দান</h2>
        <p class="lead">অসহায়ের মুখে হাসি।</p>

        <p>সমাজে এমন অনেক অসহায় মানুষ রয়েছেন, যাঁরা প্রতিদিন দুমুঠো খাবার, বিশুদ্ধ পানি, চিকিৎসা ও সামান্য সহযোগিতার আশায় দিন কাটান।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের জেনারেল তহবিলের মাধ্যমে দরিদ্র পরিবার, অসহায় বিধবা, এতিম শিশু, বৃদ্ধ-বৃদ্ধা এবং অভাবী মানুষের পাশে দাঁড়ানো আমাদের লক্ষ্য।</p>

        <p>আপনার অনুদান দিয়ে খাদ্যসামগ্রী, বিশুদ্ধ পানীয় জল, চিকিৎসা সহায়তা, শীতবস্ত্র এবং অসহায় পরিবারের প্রয়োজনীয় সহযোগিতা করা হবে।</p>

        <h5>🤲 আপনার সামান্য দান, কারও জীবনে হতে পারে অনেক বড় আশীর্বাদ।</h5>

        <p>কেউ হয়তো একবেলা খাবারের অপেক্ষায়, কেউ চিকিৎসার অভাবে কষ্টে, আবার কেউ একটু সহযোগিতার আশায় তাকিয়ে আছেন।</p>

        <p>আপনার দান হোক কারও মুখের হাসি, কারও বেঁচে থাকার সাহস এবং মানবতার কল্যাণের মাধ্যম।</p>

        <p><strong>আসুন, অসহায় মানুষের পাশে দাঁড়াই। মানুষের সেবায় এগিয়ে আসি।</strong></p>
        <p>আল্লাহ আমাদের সকলের দান কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Iftar Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🌙 রমজান ইফতার তহবিল</span>
        <h2 class="section-title mt-2">আপনার দেওয়া ইফতার, কারও রোজা ভাঙার আনন্দ</h2>

        <p>পবিত্র মাহে রমজান রহমত, বরকত ও ক্ষমার মাস। এই মাসে অসহায়, দরিদ্র ও অভাবী রোজাদার মানুষের মুখে ইফতারের হাসি ফোটানো এক মহৎ ইবাদত।</p>

        <blockquote>
            যে ব্যক্তি কোনো রোজাদারকে ইফতার করায়, সে রোজাদারের সমপরিমাণ সওয়াব পাবে; তবে রোজাদারের সওয়াব থেকে কিছুই কমানো হবে না।
            <small>— জামে তিরমিজি, হাদিস: ৮০৭</small>
        </blockquote>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের মাধ্যমে অসহায় রোজাদারদের ইফতার ও প্রয়োজনীয় খাদ্যসামগ্রী পৌঁছে দিতে আমরা আপনাদের সহযোগিতা কামনা করি।</p>

        <p>আপনার সামান্য অনুদানেও একজন রোজাদারের ইফতারের ব্যবস্থা হতে পারে।</p>

        <p><strong>আসুন, এই পবিত্র রমজানে দানের হাত বাড়িয়ে দিই।</strong> ক্ষুধার্ত মানুষের মুখে হাসি ফোটাই এবং আল্লাহর সন্তুষ্টি অর্জনের চেষ্টা করি।</p>

        <p>আল্লাহ আমাদের রোজা, ইবাদত ও দান-সদকা কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Self-Reliance Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🌱 স্বনির্ভরতা তহবিল</span>
        <h2 class="section-title mt-2">সাহায্য নয় শুধু, মানুষকে স্বাবলম্বী করে তোলাই আমাদের লক্ষ্য</h2>

        <p>সমাজের অনেক অসহায় মানুষ কাজ করার ইচ্ছা ও সামর্থ্য থাকা সত্ত্বেও অর্থের অভাবে নিজের পায়ে দাঁড়াতে পারেন না।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের লক্ষ্য হলো দরিদ্র ও অসহায় পরিবারকে সেলাই মেশিন, হাঁস-মুরগি পালন, ক্ষুদ্র ব্যবসার উপকরণ এবং কর্মসংস্থানের সুযোগ দিয়ে স্বনির্ভর করে তোলা।</p>

        <p>একদিনের সাহায্য কাউকে বাঁচাতে পারে, আর স্বনির্ভরতা তাকে সারা জীবন এগিয়ে চলার শক্তি দিতে পারে।</p>

        <h5>❤️ আপনার সামান্য অনুদান হতে পারে একটি পরিবারের নতুন আয়ের পথ।</h5>

        <p>এটি হতে পারে একজন মানুষের আত্মসম্মান এবং একটি সুন্দর ভবিষ্যতের সূচনা।</p>

        <p><strong>আসুন, অসহায় মানুষকে নিজের পায়ে দাঁড়ানোর সুযোগ করে দিই।</strong></p>
        <p>আল্লাহ আমাদের সকলের দান কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Medical & Healthcare Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🏥 চিকিৎসা ও স্বাস্থ্যসেবা তহবিল</span>
        <h2 class="section-title mt-2">অসুস্থ মানুষের পাশে দাঁড়ান</h2>
        <p class="lead">মানবতার সেবায় এগিয়ে আসুন।</p>

        <p>পৃথিবীতে অনেক অসহায় মানুষ অর্থের অভাবে প্রয়োজনীয় চিকিৎসা করাতে পারেন না। কেউ ওষুধ কিনতে পারেন না, কেউ অপারেশনের খরচ জোগাড় করতে পারেন না, আবার কেউ চিকিৎসার অভাবে নীরবে কষ্ট সহ্য করেন।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের লক্ষ্য হলো দরিদ্র ও অসহায় মানুষের চিকিৎসা সহায়তা, বিনামূল্যে ওষুধ বিতরণ, স্বাস্থ্য পরীক্ষা শিবির এবং জরুরি চিকিৎসাসেবায় সহযোগিতা করা।</p>

        <blockquote>
            যে ব্যক্তি কোনো মুমিনের দুনিয়ার একটি কষ্ট দূর করে, আল্লাহ কিয়ামতের দিনের তার একটি কষ্ট দূর করবেন।
            <small>— সহিহ মুসলিম, হাদিস: ২৬৯৯</small>
        </blockquote>

        <h5>❤️ আপনার দান, কারও সুস্থ জীবনে ফিরে আসার আশার আলো।</h5>

        <p>হয়তো আপনার সামান্য অনুদানে কোনো অসহায় রোগীর ওষুধ কেনা হবে, কোনো শিশুর চিকিৎসা হবে, কিংবা কোনো দরিদ্র মানুষ নতুন করে বাঁচার আশা খুঁজে পাবেন।</p>

        <p><strong>আসুন, অসুস্থ মানুষের পাশে দাঁড়াই। মানুষের কষ্ট কমাই এবং আল্লাহর সন্তুষ্টি অর্জনের চেষ্টা করি।</strong></p>
        <p>আল্লাহ সকল অসুস্থ মানুষকে শিফা দান করুন এবং আমাদের দান-সদকা কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Qurbani for All" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🐐 কুরবানি ফর অল</span>
        <h2 class="section-title mt-2">আপনার কুরবানি, অসহায় পরিবারের মুখে ঈদের হাসি</h2>

        <p>পবিত্র ঈদুল আজহা ত্যাগ, ভালোবাসা ও আল্লাহর সন্তুষ্টি অর্জনের এক মহান শিক্ষা। কিন্তু সমাজের অনেক দরিদ্র পরিবার অর্থের অভাবে ঈদের দিনেও কুরবানির গোশত থেকে বঞ্চিত থাকেন।</p>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের লক্ষ্য হলো আপনাদের সহযোগিতায় কুরবানি সম্পন্ন করে অসহায়, দরিদ্র, এতিম ও অভাবী পরিবারের মাঝে কুরবানির গোশত পৌঁছে দেওয়া।</p>

        <blockquote>
            তোমরা নিজেরা তা থেকে খাও এবং অভাবী ও দরিদ্রদের খাওয়াও।
            <small>— সূরা আল-হাজ্জ, আয়াত ২৮</small>
        </blockquote>

        <blockquote>
            তোমরা নিজেরা খাও, অন্যকে খাওয়াও এবং সংরক্ষণ করো।
            <small>— সহিহ বুখারি, হাদিস: ৫৫৬৯</small>
        </blockquote>

        <h5>❤️ আপনার সহযোগিতা, একটি পরিবারের ঈদের আনন্দ।</h5>

        <p>হয়তো আপনার সহযোগিতায় কোনো দরিদ্র পরিবারের শিশুর মুখে হাসি ফুটবে, কোনো অসহায় মা-বাবার ঘরে ঈদের আনন্দ পৌঁছে যাবে।</p>

        <p><strong>আসুন, কুরবানির আনন্দ সবার মাঝে ছড়িয়ে দিই।</strong> ধনী-গরিব নির্বিশেষে সবাইকে ঈদের আনন্দের অংশীদার করি।</p>
        <p>আল্লাহ আমাদের কুরবানি, ত্যাগ ও দান-সদকা কবুল করুন। আমিন।</p>
    </div>
HTML,

    "Zakat Fund" => <<<'HTML'
    <div class="fund-content-card">
        <span class="section-kicker">🤲 যাকাত তহবিল</span>
        <h2 class="section-title mt-2">আপনার যাকাত, অসহায় মানুষের জীবনে স্বস্তির আলো</h2>

        <p>যাকাত ইসলামের অন্যতম গুরুত্বপূর্ণ স্তম্ভ এবং সামর্থ্যবান মুসলমানের ওপর ফরজ ইবাদত। সমাজের অসহায়, দরিদ্র ও অভাবী মানুষের অধিকার তাদের কাছে পৌঁছে দেওয়াই যাকাতের অন্যতম উদ্দেশ্য।</p>

        <blockquote>
            তোমরা নামাজ প্রতিষ্ঠা করো এবং যাকাত প্রদান করো।
            <small>— সূরা আল-বাকারা, আয়াত ৪৩</small>
        </blockquote>

        <h5>❤️ আপনার যাকাত, কারও জীবনে নতুন আশার সূচনা।</h5>

        <p>সুন্দরবন উম্মাহ ওয়েলফেয়ার ফাউন্ডেশনের মাধ্যমে আপনাদের প্রদত্ত যাকাত অত্যন্ত বিশ্বস্ততা, দায়িত্বশীলতা ও স্বচ্ছতার সঙ্গে পরিচালনা করা হবে।</p>

        <p>আমরা অঙ্গীকারবদ্ধ যে, যাকাতের অর্থ শরিয়তের বিধান ও নির্ধারিত নীতিমালা অনুযায়ী প্রকৃত যোগ্য হকদারদের কাছে পৌঁছে দেওয়ার ব্যবস্থা করব। যাকাতের অর্থের হিসাব সম্পূর্ণ আলাদা রাখা হবে এবং তা সাধারণ অনুদান বা অন্য কোনো খাতে ব্যবহার করা হবে না।</p>

        <p>আপনার যাকাত হতে পারে কোনো অসহায় পরিবারের খাদ্যের ব্যবস্থা, কোনো দরিদ্র মানুষের চিকিৎসার সহায়তা কিংবা অভাবী মানুষের জীবনে স্বস্তির কারণ।</p>

        <p><strong>মনে রাখবেন, যাকাত শুধু দান নয়; এটি গরিবের হক এবং আল্লাহর নির্দেশিত ফরজ ইবাদত।</strong></p>

        <p>আসুন, সঠিকভাবে যাকাত আদায় করি এবং প্রকৃত হকদারের কাছে পৌঁছে দিই।</p>
        <p>আল্লাহ আমাদের যাকাত ও সকল নেক আমল কবুল করুন। আমিন।</p>
    </div>
HTML

];

?>

<?php if (isset($fundDescriptions[$selectedFund])): ?>
<section class="fund-description-section py-5">
    <div class="container">
        <?= $fundDescriptions[$selectedFund] ?>
    </div>
</section>
<?php endif; ?>


<!-- MAIN CONTENT -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
  

    <!-- ABOUT RELIEF -->
    <div class="row mt-5">
      <div class="col-lg-12">
        <span class="section-kicker">About This Initiative</span>

        <h2 class="section-title mt-2 mb-4">
          Helping People in Times of Crisis
        </h2>

        <p class="relief-description">
          The Sundarbans region is one of the most disaster-prone areas of
          Bangladesh. Every year, communities living in and around the
          world's largest mangrove forest face the threat of cyclones, tidal
          surges, river erosion, floods and heavy rainfall. Many families
          depend on fishing, farming and forest resources for their
          livelihoods, making them especially vulnerable when natural
          disasters strike.
        </p>

        <p class="relief-description">
          During cyclones and severe weather conditions, homes can be
          damaged, livelihoods disrupted and families displaced. Salinity
          intrusion and rising water levels also create long-term challenges
          for access to safe drinking water, agriculture and daily life.
          Through timely emergency assistance, food distribution, shelter
          support and rehabilitation initiatives, we aim to stand beside
          vulnerable communities of the Sundarbans and help them recover
          with dignity.
        </p>

        <p class="relief-description">
          Ummah Foundation aims to stand beside people affected by disasters
          through emergency assistance, humanitarian relief and
          rehabilitation initiatives. Our goal is to help affected families
          recover, rebuild their lives and regain hope for a better future.
        </p>
      </div>
    </div>

    <!-- EXPENSE CATEGORIES -->
    <div class="mt-5">
      <div class="text-center mb-4">
        <span class="section-kicker">Fund Utilization</span>
        <h2 class="section-title mt-2">Expense Categories</h2>
        <p class="text-secondary">
          Your contributions can support the following relief activities.
        </p>
      </div>

      <div class="row g-3">
        <div class="col-lg-3 col-md-6">
          <div class="expense-card">
            <div class="expense-icon">
              <i class="bi bi-box-seam"></i>
            </div>
            <h6>Relief Distribution during Disasters</h6>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="expense-card">
            <div class="expense-icon">
              <i class="bi bi-life-preserver"></i>
            </div>
            <h6>Rescue Operations</h6>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="expense-card">
            <div class="expense-icon">
              <i class="bi bi-house-heart"></i>
            </div>
            <h6>Rehabilitation Programs</h6>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="expense-card">
            <div class="expense-icon">
              <i class="bi bi-building-check"></i>
            </div>
            <h6>Administrative Expenses</h6>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="relief-cta text-center">
      <i class="bi bi-heart-pulse fs-1 mb-3"></i>

      <h3>Lend a Helping Hand to Those in Hardship</h3>

      <p class="mx-auto mt-3" style="max-width: 750px">
        Whether it is floods, cyclones or fires, we aim to stand beside
        helpless people during difficult times. Join us in this humanitarian
        journey and help bring hope to families in need.
      </p>

      <a href="#donation-form" class="btn btn-light fw-bold px-4 py-3 mt-2">
        Donate for Emergency Relief
        <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>



<?php include('resources/footer.php'); ?>