<?php

function sendSMS($phone, $message)
{
    // Example placeholder (API integration needed)

    $url = "https://api.sms-provider.com/send";

    $data = [
        'phone' => $phone,
        'message' => $message
    ];

    // Use CURL
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);

    curl_close($ch);

    return $response;
}