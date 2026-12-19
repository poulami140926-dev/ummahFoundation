<?php

require_once __DIR__ . "/connection.php";

function cashfreeConfiguration(): array
{
    global $conn;

    static $configuration = null;
    if ($configuration !== null) {
        return $configuration;
    }

    $stmt = $conn->prepare("
        SELECT app_id, secret_key, environment, site_url
        FROM cashfree_settings
        WHERE id = 1
        LIMIT 1
    ");
    $stmt->execute();
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$settings) {
        throw new RuntimeException("Cashfree settings are missing from the database.");
    }

    $appId = trim((string) $settings["app_id"]);
    $secretKey = trim((string) $settings["secret_key"]);
    $environment = strtolower(trim((string) $settings["environment"]));
    $siteUrl = rtrim(trim((string) $settings["site_url"]), "/");
    $siteUrlParts = parse_url($siteUrl);

    if ($appId === "" || $secretKey === "" || $siteUrl === "") {
        throw new RuntimeException("Cashfree settings are incomplete in the database.");
    }

    if (!in_array($environment, ["sandbox", "production"], true)) {
        throw new RuntimeException("Invalid Cashfree environment.");
    }

    if (
        $siteUrlParts === false ||
        !in_array($siteUrlParts["scheme"] ?? "", ["http", "https"], true) ||
        empty($siteUrlParts["host"]) ||
        isset($siteUrlParts["query"]) ||
        isset($siteUrlParts["fragment"])
    ) {
        throw new RuntimeException("Cashfree site URL is not configured correctly.");
    }

    $configuration = [
        "app_id" => $appId,
        "secret_key" => $secretKey,
        "environment" => $environment,
        "api_url" => $environment === "production"
            ? "https://api.cashfree.com/pg"
            : "https://sandbox.cashfree.com/pg",
        "site_url" => $siteUrl,
    ];

    return $configuration;
}

function cashfreeApiRequest(string $method, string $path, ?array $payload = null): array
{
    $config = cashfreeConfiguration();

    if (!function_exists("curl_init")) {
        throw new RuntimeException("The PHP cURL extension is required for Cashfree.");
    }

    $headers = [
        "x-client-id: " . $config["app_id"],
        "x-client-secret: " . $config["secret_key"],
        "x-api-version: 2023-08-01",
        "accept: application/json",
    ];

    $options = [
        CURLOPT_URL => $config["api_url"] . $path,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
    ];

    if ($payload !== null) {
        $encodedPayload = json_encode($payload, JSON_THROW_ON_ERROR);
        $headers[] = "content-type: application/json";
        $options[CURLOPT_HTTPHEADER] = $headers;
        $options[CURLOPT_POSTFIELDS] = $encodedPayload;
    }

    $curl = curl_init();
    if ($curl === false) {
        throw new RuntimeException("Unable to initialize the Cashfree request.");
    }

    curl_setopt_array($curl, $options);
    $responseBody = curl_exec($curl);
    $httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($responseBody === false) {
        error_log("Cashfree connection failed: " . $curlError);
        throw new RuntimeException("Unable to connect to Cashfree.");
    }

    try {
        $response = json_decode($responseBody, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        error_log("Cashfree returned an invalid response (HTTP " . $httpStatus . ").");
        throw new RuntimeException("Cashfree returned an invalid response.");
    }

    if ($httpStatus < 200 || $httpStatus >= 300 || !is_array($response)) {
        error_log("Cashfree API request failed with HTTP " . $httpStatus . ".");
        throw new RuntimeException("Cashfree could not process the payment request.");
    }

    return $response;
}

