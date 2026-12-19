<?php
session_start();
require_once "connection.php";

/*
|--------------------------------------------------------------------------
| Alert And Redirect Function
|--------------------------------------------------------------------------
*/

function showAlertAndRedirect(
    string $message,
    string $redirect = "get-involved"
): void {

    echo '<script>
        alert(' . json_encode(
            $message,
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        ) . ');

        window.location.href = ' . json_encode(
            $redirect,
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        ) . ';
    </script>';

    exit;
}

/*
|--------------------------------------------------------------------------
| Request Method Validation
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: get-involved");
    exit;
}

/*
|--------------------------------------------------------------------------
| Get Form Data
|--------------------------------------------------------------------------
*/

$name = trim($_POST["name"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$email = trim($_POST["email"] ?? "");
$address = trim($_POST["address"] ?? "");
$reason = trim($_POST["reason"] ?? "");

$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

/*
|--------------------------------------------------------------------------
| Required Fields Validation
|--------------------------------------------------------------------------
*/

if (
    empty($name) ||
    empty($mobile) ||
    empty($password)
) {

    showAlertAndRedirect(
        "Please fill all required fields."
    );
}

/*
|--------------------------------------------------------------------------
| Validate Name
|--------------------------------------------------------------------------
*/

if (strlen($name) < 3) {

    showAlertAndRedirect(
        "Name must contain at least 3 characters."
    );
}

/*
|--------------------------------------------------------------------------
| Validate Mobile Number
|--------------------------------------------------------------------------
*/

if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {

    showAlertAndRedirect(
        "Invalid mobile number."
    );
}

/*
|--------------------------------------------------------------------------
| Validate Email
|--------------------------------------------------------------------------
*/

if (
    !empty($email) &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    showAlertAndRedirect(
        "Invalid email address."
    );
}

/*
|--------------------------------------------------------------------------
| Validate Password
|--------------------------------------------------------------------------
*/

if (strlen($password) < 8) {

    showAlertAndRedirect(
        "Password must contain at least 8 characters."
    );
}

/*
|--------------------------------------------------------------------------
| Confirm Password
|--------------------------------------------------------------------------
*/

if ($password !== $confirmPassword) {

    showAlertAndRedirect(
        "Password and confirm password do not match."
    );
}

/*
|--------------------------------------------------------------------------
| Validate Terms And Conditions
|--------------------------------------------------------------------------
*/

if (!isset($_POST["agree_terms"])) {

    showAlertAndRedirect(
        "Please accept the terms and conditions."
    );
}

/*
|--------------------------------------------------------------------------
| Hash Password
|--------------------------------------------------------------------------
*/

$hashedPassword = $password;

/*
|--------------------------------------------------------------------------
| Database Processing
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | Check Duplicate Mobile Number
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT id
        FROM volunteer_applications
        WHERE mobile = ?
        LIMIT 1
    ");

    $stmt->execute([$mobile]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {

        showAlertAndRedirect(
            "This mobile number is already registered."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Check Duplicate Email
    |--------------------------------------------------------------------------
    */

    if (!empty($email)) {

        $stmt = $conn->prepare("
            SELECT id
            FROM volunteer_applications
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {

            showAlertAndRedirect(
                "This email address is already registered."
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Start Database Transaction
    |--------------------------------------------------------------------------
    */

    $conn->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | Generate Unique Volunteer ID
    |--------------------------------------------------------------------------
    */

    do {

        $volunteerId = "SUWF"
            . date("Y")
            . random_int(100000, 999999);

        $checkId = $conn->prepare("
            SELECT id
            FROM volunteer_applications
            WHERE volunteer_id = ?
            LIMIT 1
        ");

        $checkId->execute([$volunteerId]);

        $exists = $checkId->fetch(PDO::FETCH_ASSOC);

    } while ($exists);

    /*
    |--------------------------------------------------------------------------
    | Insert Volunteer Application
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        INSERT INTO volunteer_applications
        (
            volunteer_id,
            name,
            mobile,
            email,
            address,
            reason,
            password
        )
        VALUES
        (
            :volunteer_id,
            :name,
            :mobile,
            :email,
            :address,
            :reason,
            :password
        )
    ");

    $stmt->execute([

        ':volunteer_id' => $volunteerId,

        ':name' => $name,

        ':mobile' => $mobile,

        ':email' => !empty($email) ? $email : null,

        ':address' => !empty($address) ? $address : null,

        ':reason' => !empty($reason) ? $reason : null,

        ':password' => $hashedPassword,

    ]);

    /*
    |--------------------------------------------------------------------------
    | Commit Transaction
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    /*
    |--------------------------------------------------------------------------
    | Store Volunteer ID In Session
    |--------------------------------------------------------------------------
    */

    $_SESSION["volunteer_success_id"] = $volunteerId;

    /*
    |--------------------------------------------------------------------------
    | Successful Registration Redirect
    |--------------------------------------------------------------------------
    */

    header("Location: success");
    exit;

}

/*
|--------------------------------------------------------------------------
| PDO Database Error
|--------------------------------------------------------------------------
*/

catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log(
        "Volunteer Registration Database Error: "
        . $e->getMessage()
    );

    showAlertAndRedirect(
        "Application submission failed. Please try again."
    );
}

/*
|--------------------------------------------------------------------------
| Other Unexpected Errors
|--------------------------------------------------------------------------
*/

catch (Throwable $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log(
        "Volunteer Registration Error: "
        . $e->getMessage()
    );

    showAlertAndRedirect(
        "An unexpected error occurred. Please try again."
    );
}
