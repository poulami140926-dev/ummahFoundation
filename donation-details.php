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
$donationSuccess = $_SESSION["donation_success"] ?? "";
unset($_SESSION["donation_success"]);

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
          <?php if ($donationSuccess !== ""): ?>
            <div class="alert alert-success" role="alert">
              <?= htmlspecialchars($donationSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
          <?php endif; ?>

          <form id="reliefDonationForm" action="donation_payment" method="POST">
            <input
              type="hidden"
              name="csrf_token"
              value="<?= htmlspecialchars($_SESSION["donation_csrf_token"], ENT_QUOTES, 'UTF-8') ?>" />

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
                  </option>
                <?php endforeach; ?>
              </select>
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

            <!-- PHONE -->
            <div class="mb-3">
              <label class="form-label">Phone *</label>
              <div class="input-group">
                <input
                  type="tel"
                  class="form-control"
                  name="phone"
                  id="donorPhone"
                  inputmode="numeric"
                  autocomplete="tel"
                  placeholder="Enter your 10-digit mobile number"
                  pattern="[6-9][0-9]{9}"
                  required />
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
                autocomplete="name"
                placeholder="Enter your full name"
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
                autocomplete="email"
                placeholder="Enter your email address"
                required />
            </div>

            <!-- OPTIONAL ID NUMBER -->
            <div class="mb-3">
              <label class="form-label">Aadhaar / PAN Number <span class="text-secondary">(Optional)</span></label>
              <input
                type="text"
                class="form-control"
                name="id_no"
                id="donorIdNumber"
                autocomplete="off"
                maxlength="20"
                placeholder="Enter Aadhaar or PAN number" />
            </div>

            <!-- ADDRESS -->
            <div class="mb-3" id="donorAddressField" style="display: none;">
              <label class="form-label">Address *</label>
              <textarea
                class="form-control"
                name="address"
                id="donorAddress"
                rows="3"
                autocomplete="street-address"></textarea>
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

          const userFetchStatus = document.getElementById("userFetchStatus");

          const donorName = document.getElementById("donorName");
          const donorPhone = document.getElementById("donorPhone");
          const donorEmail = document.getElementById("donorEmail");
          const donorAddress = document.getElementById("donorAddress");
          const donorAddressField = document.getElementById("donorAddressField");

          const donationForm = document.getElementById("reliefDonationForm");
          const donateSubmitBtn = document.getElementById("donateSubmitBtn");

          let phoneChecked = false;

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


          function resetPhoneCheck() {
            phoneChecked = false;
            donateSubmitBtn.disabled = true;
            donorName.readOnly = false;
            donorEmail.readOnly = false;
            donorName.value = "";
            donorEmail.value = "";
            donorAddress.value = "";
            donorAddressField.style.display = "none";
            donorAddress.required = false;
          }

          donorPhone.addEventListener("input", function() {
            resetPhoneCheck();
            userFetchStatus.textContent = "";
            userFetchStatus.className = "text-secondary";
            if (/^[6-9][0-9]{9}$/.test(donorPhone.value.trim())) {
              checkDonorPhone();
            }
          });
          async function checkDonorPhone() {
            const phone = donorPhone.value.trim();
            if (!/^[6-9][0-9]{9}$/.test(phone)) {
              userFetchStatus.textContent = "Enter a valid 10-digit Indian mobile number.";
              userFetchStatus.className = "text-danger";
              return false;
            }

            userFetchStatus.textContent = "Checking whether this phone is registered...";
            userFetchStatus.className = "text-secondary";

            try {
              const response = await fetch(
                "fetch_user_details?user_id=" + encodeURIComponent(phone)
              );
              const data = await response.json();
              if (!response.ok || typeof data.registered !== "boolean") {
                throw new Error("Unable to check this phone number.");
              }

              const registeredDonor = data.registered;
              phoneChecked = true;
              donorAddressField.style.display = registeredDonor ? "none" : "block";
              donorAddress.required = !registeredDonor;
              if (registeredDonor) {
                donorAddress.value = "";
                donorName.value = typeof data.name === "string" ? data.name : "";
                donorEmail.value = typeof data.email === "string" ? data.email : "";
                donorName.readOnly = true;
                donorEmail.readOnly = true;
                userFetchStatus.textContent =
                  "Registered phone number. Your name and email were filled from your account.";
              } else {
                userFetchStatus.textContent =
                  "New phone number. Enter your name, email, and address to create an account.";
              }
              userFetchStatus.className = "text-success";
              donateSubmitBtn.disabled = false;
              return true;
            } catch (error) {
              userFetchStatus.textContent =
                "Unable to check this phone number. Please try again.";
              userFetchStatus.className = "text-danger";
              return false;
            }
          }

          donationForm.addEventListener("submit", async function(event) {
            if (!phoneChecked) {
              event.preventDefault();
              const checked = await checkDonorPhone();
              if (checked) {
                donationForm.requestSubmit();
              }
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
    <span class="section-kicker">🕌 MOSQUE COMPLEX & ISLAMIC CENTRE</span>

    <h2 class="section-title mt-2">
        Let Us Build the House of Allah – A Noble Way to Earn Rewards.
    </h2>

    <p class="lead">
        A noble way to earn rewards.
    </p>

    <p>
        A mosque is not merely a place for offering prayers; it is a sacred
        centre of faith, worship, education, unity and humanity.
    </p>

    <p>
        Building a mosque means creating a blessed place where the name of Allah
        will be remembered every day, the Holy Quran will be recited, children
        will receive Islamic education, and the Muslim community will come
        together in worship.
    </p>

    <blockquote>
        “Whoever builds a mosque for the sake of Allah, Allah will build for him
        a house in Paradise.”
        <small>— Sahih al-Bukhari and Sahih Muslim</small>
    </blockquote>

    <p>
        Your small contribution can become a source of countless blessings.
    </p>

    <p>
        Under the initiative of Sundarban Ummah Welfare Foundation, we dream
        of establishing a beautiful Mosque Complex and Islamic Centre.
    </p>

    <h5>Our Objectives</h5>

    <ul>
        <li>Construction and development of a mosque.</li>
        <li>Establishment of an ablution area (Wudu Khana) and essential facilities.</li>
        <li>Arrangements for Maktab, Madrasa and Quranic education.</li>
        <li>Establishment of an Islamic library and a suitable environment for religious learning.</li>
        <li>Spreading authentic Islamic knowledge and moral education.</li>
    </ul>

    <p>
        Perhaps your small donation will help place a brick in the mosque,
        enable a child to learn the Holy Quran, or provide a worshipper with
        a place to bow down in Sujood.
    </p>

    <p>
        Even after your donation has been made, if the good work continues
        through your contribution, may Allah continue to reward you for it.
    </p>

    <p>
        <strong>
            Let us join hands to build the House of Allah and support the
            spread of Islamic education.
        </strong>
    </p>

    <p>
        May Allah accept our contributions. Ameen.
    </p>
</div>
HTML,

  "Education Fund" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">📚 Education Fund</span>

    <h2 class="section-title mt-2">
        Let Us Spread the Light of Education and Build a Brighter Future.
    </h2>

    <p class="lead">
        Let us build a brighter future.
    </p>

    <p>
        Education is a fundamental right of every child. Yet even today, many
        underprivileged and talented children are unable to continue their
        studies due to financial difficulties.
    </p>

    <p>
        We want to ensure that no child is deprived of the light of education
        simply because of poverty.
    </p>

    <p>
        Through Sundarban Ummah Welfare Foundation, our aim is to support
        underprivileged and meritorious students by providing:
    </p>

    <ul>
        <li>Books, notebooks and pens.</li>
        <li>School uniforms and educational materials.</li>
        <li>Scholarships and financial assistance.</li>
        <li>Support for both Islamic and general education.</li>
    </ul>

    <h5>
        ❤️ Your Donation Can Give a Child a New Direction in Life.
    </h5>

    <p>
        Educating a child does not just transform one life; it helps build
        a better society and a brighter future.
    </p>

    <blockquote>
        <strong>A Beautiful Message</strong>

        <p>
            The hand that holds a pen today<br>
            Will one day help shape the future.
        </p>

        <p>
            The child whose eyes are filled with dreams today<br>
            May one day become a source of light for society.
        </p>
    </blockquote>

    <p>
        Let us come forward to take responsibility for a child's education.
        Even your smallest contribution can become the first step towards
        fulfilling a child's dream.
    </p>

    <p>
        <strong>
            May Allah accept all our donations. Ameen.
        </strong>
    </p>
</div>
HTML,

  "Emergency Relief Fund" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">🆘 EMERGENCY DISASTER RELIEF FUND</span>

    <h2 class="section-title mt-2">
        Stand with People in Times of Crisis. Extend a Helping Hand of Humanity.
    </h2>

    <p class="lead">
        Stand together for humanity.
    </p>

    <p>
        Our mission is to stand beside helpless and affected people during
        floods, cyclones, fires, natural disasters and other emergency situations.
    </p>

    <p>
        Through Sundarban Ummah Welfare Foundation, we aim to deliver essential
        relief materials to affected and distressed people, including:
    </p>

    <ul>
        <li>Food and essential groceries.</li>
        <li>Safe and clean drinking water.</li>
        <li>Clothing and blankets.</li>
        <li>Medicines and basic medical supplies.</li>
        <li>Other essential emergency relief materials.</li>
    </ul>

    <h5>
        ❤️ Your Small Donation Can Become a Ray of Hope for Someone
        Struggling to Survive During a Difficult Time.
    </h5>

    <p>
        Stand beside someone today; tomorrow, someone may stand beside you
        in your time of need.
    </p>

    <p>
        <strong>
            Let us come together for the welfare of humanity and help bring
            smiles to the faces of those who are suffering.
        </strong>
    </p>

    <p>
        May Allah accept all our donations. Ameen.
    </p>
</div>
HTML,

  "Sadaqah Jariyah Fund" => <<<'HTML'
   <div class="fund-content-card">
    <span class="section-kicker">🤲 SADAQAH JARIYAH (ONGOING CHARITY)</span>

    <h2 class="section-title mt-2">
        Give a Charity Whose Rewards May Continue Even After Your Death.
    </h2>

    <p>
        Human life is temporary, but the rewards of certain good deeds may
        continue even after a person passes away.
    </p>

    <p>
        Sadaqah Jariyah is a noble form of charity through which the benefits
        continue to reach people. By the will of Allah, the donor may continue
        to receive rewards as long as people benefit from that contribution.
    </p>

    <p>
        Through Sundarban Ummah Welfare Foundation, your donations may support:
    </p>

    <ul>
        <li>Arrangements for safe and clean drinking water.</li>
        <li>Islamic and general education.</li>
        <li>Quranic education.</li>
        <li>Community welfare activities.</li>
        <li>Sustainable projects that provide long-term benefits to people.</li>
    </ul>

    <h5>
        ❤️ Your Donation Today Can Become a Source of Lasting Rewards Tomorrow.
    </h5>

    <p>
        A drop of water can quench someone's thirst, a book can enlighten
        someone's life, and one good initiative can benefit countless people.
    </p>

    <p>
        Let us do something meaningful whose benefits continue to reach others
        and for which we hope to receive rewards from Allah.
    </p>

    <p>
        <strong>
            May Allah accept our contributions and grant us the opportunity
            to become part of Sadaqah Jariyah.
        </strong>
    </p>

    <p>Ameen.</p>
</div>
HTML,

  "General Fund" => <<<'HTML'
  <div class="fund-content-card">
    <span class="section-kicker">❤️ GENERAL FUND</span>

    <h2 class="section-title mt-2">
        Your Donation for Humanity Can Bring Smiles to the Faces of the Needy.
    </h2>

    <p class="lead">
        Bringing smiles to the faces of the helpless.
    </p>

    <p>
        There are many helpless people in our society who struggle every day
        for basic necessities such as food, clean drinking water, medical
        treatment and financial assistance.
    </p>

    <p>
        Through the General Fund of Sundarban Ummah Welfare Foundation,
        our aim is to support:
    </p>

    <ul>
        <li>Poor and needy families.</li>
        <li>Helpless widows.</li>
        <li>Orphaned children.</li>
        <li>Elderly men and women.</li>
        <li>Financially distressed individuals.</li>
    </ul>

    <p>
        Your contributions will be utilised to provide:
    </p>

    <ul>
        <li>Food and essential groceries.</li>
        <li>Safe drinking water.</li>
        <li>Medical assistance.</li>
        <li>Winter clothing and blankets.</li>
        <li>Essential support for needy families.</li>
    </ul>

    <h5>
        🤲 Your Small Donation Can Become a Great Blessing in Someone's Life.
    </h5>

    <p>
        Someone may be waiting for a meal, someone may be suffering due to
        a lack of medical treatment, while another may be hoping for a little
        financial support.
    </p>

    <p>
        Let your donation become a smile on someone's face, a source of
        courage to survive, and a means of serving humanity.
    </p>

    <p>
        <strong>
            Let us stand beside the needy and move forward in the service
            of humanity.
        </strong>
    </p>

    <p>
        May Allah accept all our donations. Ameen.
    </p>
</div>
HTML,

  "Iftar Fund" => <<<'HTML'
  <div class="fund-content-card">
    <span class="section-kicker">🌙 RAMADAN IFTAR FUND</span>

    <h2 class="section-title mt-2">
        Your Gift of Iftar Can Bring Joy to Someone Breaking Their Fast.
    </h2>

    <p>
        The holy month of Ramadan is a month of mercy, blessings and forgiveness.
        Providing Iftar to poor, needy and underprivileged fasting people is a
        noble act of worship.
    </p>

    <blockquote>
        “Whoever provides food for a fasting person to break their fast will
        receive a reward like that of the fasting person, without reducing
        the reward of the fasting person in any way.”
        <small>— Jami' at-Tirmidhi, Hadith 807</small>
    </blockquote>

    <p>
        Through Sundarban Ummah Welfare Foundation, we seek your support to
        provide Iftar meals and essential food supplies to underprivileged
        fasting people.
    </p>

    <p>
        Even your smallest donation can help arrange Iftar for someone
        who is fasting.
    </p>

    <p>
        <strong>
            Let us extend our helping hands during this blessed month of Ramadan,
            bring smiles to hungry people and strive to earn the pleasure of Allah.
        </strong>
    </p>

    <p>
        May Allah accept our fasting, worship and charity. Ameen.
    </p>
</div>
HTML,

  "Self-Reliance Fund" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">🌱 SELF-RELIANCE FUND</span>

    <h2 class="section-title mt-2">
        Our Goal Is Not Just to Provide Assistance, but to Empower People to Become Self-Reliant.
    </h2>

    <p>
        Many underprivileged people in our society have the willingness and ability
        to work, but lack the financial resources to become self-dependent.
    </p>

    <p>
        The aim of Sundarban Ummah Welfare Foundation is to empower poor and
        disadvantaged families by providing opportunities such as:
    </p>

    <ul>
        <li>Sewing machines for income generation.</li>
        <li>Support for poultry and livestock farming.</li>
        <li>Equipment and resources for small businesses.</li>
        <li>Assistance in creating employment opportunities.</li>
    </ul>

    <p>
        One day's assistance may help someone survive, but self-reliance can give
        them the strength to move forward throughout their lives.
    </p>

    <h5>
        ❤️ Your Small Donation Can Become a New Source of Income for a Family.
    </h5>

    <p>
        It can restore someone's self-respect and create the foundation
        for a better future.
    </p>

    <p>
        <strong>
            Let us empower underprivileged people to stand on their own feet
            and build a self-reliant society.
        </strong>
    </p>

    <p>May Allah accept all our contributions. Ameen.</p>
</div>
HTML,

  "Medical & Healthcare Fund" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">🏥 MEDICAL & HEALTHCARE FUND</span>

    <h2 class="section-title mt-2">
        Stand Beside the Sick. Come Forward to Serve Humanity.
    </h2>

    <p class="lead">
        Many underprivileged people are unable to receive proper medical treatment
        due to financial difficulties.
    </p>

    <p>
        Some cannot afford medicines, some struggle to arrange money for surgery,
        while others silently suffer because they cannot afford essential healthcare.
    </p>

    <p>
        The aim of Sundarban Ummah Welfare Foundation is to support disadvantaged
        people through:
    </p>

    <ul>
        <li>Financial assistance for medical treatment.</li>
        <li>Free distribution of essential medicines.</li>
        <li>Free health check-up camps.</li>
        <li>Support for emergency medical care.</li>
    </ul>

    <h5>Islamic Inspiration</h5>

    <p>The Prophet Muhammad (ﷺ) said:</p>

    <blockquote>
        “Whoever relieves a believer of a hardship in this world, Allah will
        relieve him of a hardship on the Day of Resurrection.”
        <small>— Sahih Muslim, Hadith 2699</small>
    </blockquote>

    <h5>
        ❤️ Your Donation Can Become a Ray of Hope for Someone's Recovery.
    </h5>

    <p>
        Perhaps your small contribution will help purchase medicines for a needy
        patient, provide treatment for a child or give a poor person renewed hope
        for a healthier life.
    </p>

    <p>
        <strong>
            Let us stand beside those who are sick, reduce human suffering and
            strive to earn the pleasure of Allah.
        </strong>
    </p>

    <p>
        May Allah grant healing to all those who are ill and accept our donations
        and charitable deeds.
    </p>

    <p>Ameen.</p>
</div>
HTML,

  "Qurbani for All" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">🐐 QURBANI FOR ALL</span>

    <h2 class="section-title mt-2">
        Your Qurbani Can Bring Smiles to the Faces of Needy Families on Eid.
    </h2>

    <p>
        The holy occasion of Eid-ul-Adha teaches us the values of sacrifice,
        love and devotion to Allah. However, many poor and underprivileged
        families are unable to enjoy Qurbani meat even on the day of Eid
        due to financial difficulties.
    </p>

    <p>
        Through Sundarban Ummah Welfare Foundation, our aim is to organise
        Qurbani with your support and distribute the Qurbani meat among:
    </p>

    <ul>
        <li>Poor and needy families.</li>
        <li>Orphaned children.</li>
        <li>Underprivileged individuals.</li>
        <li>Families who cannot afford Qurbani.</li>
    </ul>

    <h5>Guidance from the Holy Quran</h5>

    <p>Allah Almighty says:</p>

    <blockquote>
        “So eat from it and feed the needy and the poor.”
        <small>— Surah Al-Hajj, Verse 28</small>
    </blockquote>

    <h5>Guidance from the Prophet Muhammad (ﷺ)</h5>

    <blockquote>
        “Eat, feed others and store some.”
        <small>— Sahih al-Bukhari, Hadith 5569</small>
    </blockquote>

    <h5>❤️ Your Contribution Can Bring the Joy of Eid to a Needy Family.</h5>

    <p>
        Perhaps your support will bring smiles to the faces of children
        from a poor family and spread the happiness of Eid in the homes
        of helpless parents.
    </p>

    <p>
        <strong>
            Let us share the joy of Qurbani and make everyone, regardless
            of their financial condition, a part of the Eid celebration.
        </strong>
    </p>

    <p>
        May Allah accept our Qurbani, sacrifices and charitable deeds. Ameen.
    </p>
</div>
HTML,

  "Zakat Fund" => <<<'HTML'
    <div class="fund-content-card">
    <span class="section-kicker">🤲 ZAKAT FUND</span>

    <h2 class="section-title mt-2">
        Your Zakat Can Bring Relief and Hope into the Lives of the Needy.
    </h2>

    <p>
        Zakat is one of the five pillars of Islam and an obligatory act of worship
        for eligible Muslims who possess the required financial means.
    </p>

    <p>
        One of the important purposes of Zakat is to ensure that the rights
        of the poor, needy and deserving people are fulfilled.
    </p>

    <h5>Guidance from the Holy Quran</h5>

    <p>Allah Almighty says:</p>

    <blockquote>
        “Establish prayer and give Zakat.”
        <small>— Surah Al-Baqarah, Verse 43</small>
    </blockquote>

    <h5>❤️ Your Zakat Can Become the Beginning of New Hope in Someone's Life.</h5>

    <p>
        Through Sundarban Ummah Welfare Foundation, we are committed to managing
        your Zakat contributions with honesty, responsibility and transparency.
    </p>

    <p>
        We undertake to ensure that Zakat funds are distributed to genuinely
        eligible recipients in accordance with Islamic Shariah principles
        and prescribed guidelines.
    </p>

    <p><strong>We further commit that:</strong></p>

    <ul>
        <li>Zakat funds will be maintained separately.</li>
        <li>Zakat money will not be used for general donations or other purposes.</li>
        <li>Distribution will be made only to eligible Zakat beneficiaries.</li>
        <li>Proper records and accounts of Zakat funds will be maintained.</li>
    </ul>

    <p>
        Your Zakat can help provide food for a needy family, medical assistance
        for a poor patient or much-needed relief to someone facing financial hardship.
    </p>

    <p>
        <strong>
            Remember: Zakat is not merely a donation; it is the right of the poor
            and an obligatory act of worship commanded by Allah.
        </strong>
    </p>

    <p>
        Let us fulfil our Zakat obligations correctly and ensure that it reaches
        those who are truly entitled to receive it.
    </p>

    <p>
        May Allah accept our Zakat and all our righteous deeds. Ameen.
    </p>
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
          Donate Now
          <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
</section>



<?php include('resources/footer.php'); ?>