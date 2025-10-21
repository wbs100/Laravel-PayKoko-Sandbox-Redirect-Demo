<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PayKokoController extends Controller
{
    public function createOrder()
    {
        // Sandbox account details
        $order_id = 123;
        $merchant = 'c8cca514bdfa0582cdc40c9703c71e9d';
        $amount = 6000;
        $currency = 'LKR';
        $pluginName = 'customapi';
        $pluginVersion = 1;
        $redirect_url = 'https://dragonsof.com/';
        $cancel_url = 'https://dragonsof.com/cancel';
        $response_url = route('payment.response');
        $apiKey = '83fA5n1xUaj8OKnX23YY5vlni5q39gBi';

        // Customer info
        $firstName = 'Bimsara';
        $lastName = 'Sandaruwan';
        $email = 'webivox@gmail.com';
        $mobile = '0777904054';
        $productName = '1 Product';

        // Generate unique reference
        $reference = $merchant . rand(111, 999) . '-' . $order_id;

        // Private key (use from .env in production)
        $private_key = <<<EOD
-----BEGIN RSA PRIVATE KEY-----
MIICXAIBAAKBgQCnAPcpmvA3Iipb7Fn+eAmO/P4Xv8y+PVm8FrDhqOSeMqaUQmzf
iZ6xw+ejCmye46MMW5SaA03Hnm0WGDXqYhMR0TiWUgXRCeQImxSq+wXwd+0ufxW+
ANnvH9l/mxcPwlGr2BKJTUJy2NQt8FZ9R6NSfIlKzdyGStvzF3j0KdBnjQIDAQAB
AoGAVMjwsnaurc7yomiD5+UZNTbL6VK+p3aOMCd09ZvBNW+RkoOGspYzsxw6ZVPN
gX0gMg3si6RRwJ5101nHRY81DmysZ90kgJsknqxUuwKGU6k2Wk18JqJBLGLXilwR
Z5/NjdgohoZDrJbbr029LNLZ06pvpdXtvVRM9A1XZVzEnAECQQDQ02Wg7nGFvS4M
yRWMHNARLto19W/Q+BlCsWRCDYO5zns9BtaqzZ3CyOAaXObDs6ZWpCEY+3e84u3X
pvBpdOGtAkEAzLr15YBG9Y3hQgErwIUd0dSlYiDzaIM9DszIh+lzCIi/bUM6nXQi
IZ0zDJmLjwa0bMduO+ZDiUbxuCFlxhEZYQJAdpTEbhlYr4gYwTvil3i5EjjXwrJH
t5NazMts0jFYbsd4pdPfTIiMIFLvJylABTtbpnF3Nfd+K+10//OVK10q1QJBAMLU
qW3exaipfNTziE+OXvJxC3J3KS0st85909iDsZVNjd7NO9rbyh9zGkHDXayfFNTw
dVdLqrnZae9w2QnE/AECQF+cRPcQMA1wbmOBCyn/C1YAMji71DtplJF9fFOxlp9P
XdzBrBj9flrwjasEs3WKrepvZ9A0GT5HaG15ULd2/rc=
-----END RSA PRIVATE KEY-----
EOD;

        // Data string for signing
        $dataString = $merchant . $amount . $currency . $pluginName . $pluginVersion .
                      $redirect_url . $cancel_url . $order_id . $reference .
                      $firstName . $lastName . $email . $productName . $apiKey . $response_url;

        // Generate signature
        $pkeyid = openssl_get_privatekey($private_key);
        if (!openssl_sign($dataString, $signature, $pkeyid, OPENSSL_ALGO_SHA256)) {
            $signatureEncoded = openssl_error_string();
        } else {
            $signatureEncoded = base64_encode($signature);
        }
        openssl_free_key($pkeyid);

        // Build form data
        $formData = [
            '_mId' => $merchant,
            'api_key' => $apiKey,
            '_returnUrl' => $redirect_url,
            '_responseUrl' => $response_url,
            '_currency' => $currency,
            '_amount' => $amount,
            '_reference' => $reference,
            '_pluginName' => $pluginName,
            '_pluginVersion' => $pluginVersion,
            '_cancelUrl' => $cancel_url,
            '_orderId' => $order_id,
            '_firstName' => $firstName,
            '_lastName' => $lastName,
            '_email' => $email,
            '_description' => $productName,
            'dataString' => $dataString,
            'signature' => $signatureEncoded,
            '_mobileNo' => $mobile
        ];

        $url = 'https://qaapi.paykoko.com/api/merchants/orderCreate';

        // Pass to Blade for auto-submit
        return view('paykoko_redirect', compact('formData', 'url'));
    }
}
