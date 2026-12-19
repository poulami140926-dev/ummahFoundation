
<?php
include('resources/header.php');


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

$fundDetails = [
    [
        "icon" => "bi-building",
        "class" => "fund-green",
        "bangla" => "মসজিদ কমপ্লেক্স ও ইসলামিক সেন্টার তহবিল",
        "description" => "Support mosque construction, renovation, Islamic education and community welfare activities."
    ],
    [
        "icon" => "bi-mortarboard-fill",
        "class" => "fund-blue",
        "bangla" => "শিক্ষা তহবিল",
        "description" => "Help underprivileged children with education, books, scholarships and learning materials."
    ],
    [
        "icon" => "bi-life-preserver",
        "class" => "fund-red",
        "bangla" => "জরুরি দুর্যোগ সহায়তা তহবিল",
        "description" => "Provide emergency assistance to families affected by floods, cyclones and other disasters."
    ],
    [
        "icon" => "bi-heart-fill",
        "class" => "fund-green-dark",
        "bangla" => "যাকাত তহবিল",
        "description" => "Distribute Zakat to eligible and deserving families according to Islamic principles."
    ],
    [
        "icon" => "bi-heart-fill",
        "class" => "fund-purple",
        "bangla" => "সদকায়ে জারিয়া তহবিল",
        "description" => "Support long-term charitable projects such as water facilities, education and community development."
    ],
    [
        "icon" => "bi-gift-fill",
        "class" => "fund-teal",
        "bangla" => "সাধারণ অনুদান তহবিল",
        "description" => "Support food, shelter, education and other essential humanitarian activities."
    ],
    [
        "icon" => "bi-cup-hot-fill",
        "class" => "fund-orange",
        "bangla" => "ইফতার তহবিল",
        "description" => "Provide Iftar meals and food assistance to needy families during Ramadan."
    ],
    [
        "icon" => "bi-briefcase-fill",
        "class" => "fund-purple",
        "bangla" => "স্বনির্ভরতা ও কর্মসংস্থান তহবিল",
        "description" => "Support sewing machines, vocational training and self-employment opportunities."
    ],
    [
        "icon" => "bi-heart-pulse-fill",
        "class" => "fund-red",
        "bangla" => "চিকিৎসা ও স্বাস্থ্যসেবা তহবিল",
        "description" => "Provide medical treatment, medicines and healthcare assistance to needy patients."
    ],
    [
        "icon" => "bi-heart-fill",
        "class" => "fund-blue",
        "bangla" => "সবার জন্য কুরবানি",
        "description" => "Arrange Qurbani and distribute meat to deserving and underprivileged families."
    ]
];
?>

<style>
/* DONATION CATEGORY SECTION */
.donation-category-section {
    background: #f4f8f5;
    padding: 55px 0;
}

.donation-category-heading {
    text-align: center;
    margin-bottom: 40px;
}

.donation-category-heading .heading-label {
    display: inline-block;
    background: #075b3b;
    color: #fff;
    padding: 9px 35px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1px;
}

.donation-category-heading h2 {
    color: #075b3b;
    font-weight: 800;
    margin-top: 18px;
}

.donation-category-heading p {
    color: #58665e;
    margin-top: 10px;
}

/* DONATION GRID */
.donation-category-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

/* DONATION CARD */
.donation-category-card {
    position: relative;
    border-radius: 18px;
    padding: 22px 18px 20px;
    text-align: center;
    border: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.3s ease;
    overflow: hidden;
}

.donation-category-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.10);
}

/* NUMBER */
.fund-number {
    position: absolute;
    top: 14px;
    left: 14px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    color: #fff;
    font-size: 15px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ICON */
.fund-icon {
    width: 92px;
    height: 92px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    color: #fff;
    font-size: 42px;
}

/* TITLE */
.fund-title {
    width: 100%;
    padding: 13px 10px;
    border-radius: 12px;
    margin-bottom: 15px;
    color: #fff;
}

.fund-title h4 {
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 5px;
    line-height: 1.35;
}

.fund-title span {
    font-size: 13px;
    font-weight: 600;
    display: block;
}

/* DESCRIPTION */
.donation-category-card p {
    font-size: 14px;
    color: #25352c;
    line-height: 1.7;
    min-height: 95px;
    margin-bottom: 20px;
}

/* BUTTON */
.fund-donate-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 24px;
    border-radius: 50px;
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    margin-top: auto;
    transition: 0.3s;
}

.fund-donate-btn:hover {
    color: #fff;
    opacity: 0.88;
    transform: scale(1.03);
}

/* FUND COLORS */
.fund-green {
    background: #e3f3e5;
}

.fund-green .fund-number,
.fund-green .fund-icon,
.fund-green .fund-title,
.fund-green .fund-donate-btn {
    background: #08783e;
}

.fund-blue {
    background: #e1f0fc;
}

.fund-blue .fund-number,
.fund-blue .fund-icon,
.fund-blue .fund-title,
.fund-blue .fund-donate-btn {
    background: #0862a8;
}

.fund-red {
    background: #fde7e8;
}

.fund-red .fund-number,
.fund-red .fund-icon,
.fund-red .fund-title,
.fund-red .fund-donate-btn {
    background: #c91f2c;
}

.fund-green-dark {
    background: #e0f3e3;
}

.fund-green-dark .fund-number,
.fund-green-dark .fund-icon,
.fund-green-dark .fund-title,
.fund-green-dark .fund-donate-btn {
    background: #075d2d;
}

.fund-purple {
    background: #eee4fa;
}

.fund-purple .fund-number,
.fund-purple .fund-icon,
.fund-purple .fund-title,
.fund-purple .fund-donate-btn {
    background: #64218a;
}

.fund-teal {
    background: #dff4f1;
}

.fund-teal .fund-number,
.fund-teal .fund-icon,
.fund-teal .fund-title,
.fund-teal .fund-donate-btn {
    background: #168b88;
}

/* SELECTED FUND */
.donation-category-card.selected-fund {
    outline: 3px solid #075b3b;
    outline-offset: 3px;
}

.selected-fund-label {
    background: #fff;
    color: #075b3b;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 12px;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .donation-category-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 575px) {
    .donation-category-section {
        padding: 35px 0;
    }

    .donation-category-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .donation-category-card {
        padding: 18px 10px 15px;
        border-radius: 13px;
    }

    .fund-number {
        width: 30px;
        height: 30px;
        top: 9px;
        left: 9px;
        font-size: 12px;
    }

    .fund-icon {
        width: 65px;
        height: 65px;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .fund-title {
        padding: 10px 6px;
        border-radius: 9px;
        margin-bottom: 10px;
    }

    .fund-title h4 {
        font-size: 13px;
    }

    .fund-title span {
        font-size: 11px;
    }

    .donation-category-card p {
        font-size: 12px;
        line-height: 1.55;
        min-height: 110px;
        margin-bottom: 12px;
    }

    .fund-donate-btn {
        padding: 9px 12px;
        font-size: 11px;
        gap: 5px;
        width: 100%;
    }

    .donation-category-heading .heading-label {
        padding: 8px 20px;
        font-size: 12px;
    }

    .donation-category-heading h2 {
        font-size: 24px;
    }
}
</style>

<!-- DONATION BANNER -->
<section class="donation-banner">
    <div class="container">
        <div class="text-center">
            <span class="donation-banner-label">
                <i class="bi bi-heart-fill me-2"></i>
                Support Our Mission
            </span>

            <h1 class="mt-3">Donation Funds</h1>

            <p class="mb-0">
                Your contribution can make a meaningful difference.
                Choose a fund and help us serve those in need.
            </p>
        </div>
    </div>
</section>

<!-- BREADCRUMB -->
<section class="donation-breadcrumb">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="index">
                        <i class="bi bi-house-door-fill me-1"></i>
                        Home
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    Donation Funds
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- DONATION CATEGORY SECTION -->
<section class="donation-category-section">
    <div class="container">

        <div class="donation-category-heading">
            <span class="heading-label">
                <i class="bi bi-heart-fill me-2"></i>
                OUR DONATION CATEGORIES
            </span>

            <h2>Choose Your Donation Fund</h2>

            <p>
                আপনার অনুদান একটি সুন্দর ভবিষ্যৎ গড়তে পারে
            </p>
        </div>

        <div class="donation-category-grid">

            <?php foreach ($donationFunds as $index => $fund): ?>

                <?php
                    $details = $fundDetails[$index];

                    $isSelected = (
                        $requestedFund !== "" &&
                        $requestedFund === $fund
                    );

                    $donationUrl = "donation-details?donation_for="
                        . urlencode($fund);
                ?>

                <div class="donation-category-card
                    <?= htmlspecialchars($details["class"]) ?>
                    <?= $isSelected ? "selected-fund" : "" ?>">

                    <span class="fund-number">
                        <?= str_pad($index + 1, 2, "0", STR_PAD_LEFT) ?>
                    </span>

                    <?php if ($isSelected): ?>
                        <span class="selected-fund-label">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Selected Fund
                        </span>
                    <?php endif; ?>

                    <div class="fund-icon">
                        <i class="bi <?= htmlspecialchars($details["icon"]) ?>"></i>
                    </div>

                    <div class="fund-title">
                        <h4>
                            <?= htmlspecialchars($fund) ?>
                        </h4>

                        <span>
                            <?= htmlspecialchars($details["bangla"]) ?>
                        </span>
                    </div>

                    <p>
                        <?= htmlspecialchars($details["description"]) ?>
                    </p>

                    <a href="<?= htmlspecialchars($donationUrl) ?>"
                       class="fund-donate-btn">

                        Donate Now
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="pb-5 pt-4">
    <div class="container">
        <div class="donation-cta text-center">

            <h2>Your Donation Can Change Lives</h2>

            <p>
                Every contribution, big or small, can help us continue
                our mission of serving humanity.
            </p>

            <a href="contact" class="btn">
                Contact Us
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>
    </div>
</section>

<?php include('resources/footer.php'); ?>
