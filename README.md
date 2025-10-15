# 🪙 PayKoko Sandbox Redirect (Laravel Demo)

A **Laravel 12** demo project that securely redirects users to **PayKoko Sandbox** for payment processing — including order preview, customer info, and gateway test credentials.  

It uses a **beautiful Tailwind CSS UI** and **auto-submit payment form** with signature signing logic.

---

## 🖼️ Screenshots
### 🌐 Developer Website Preview
![Developer Website](public/screenshots/screenshot2.png)
[![🧠 Visit Developer (Dragonsof)](https://img.shields.io/badge/Visit%20Developer-Dragonsof-blue?style=for-the-badge&logo=appveyor)](https://dragonsof.com/)

### 🪙 Sandbox Credentials Section
![Credentials UI](public/screenshots/screenshot1.png)

### 💰 PayKoko Payment Redirect Page
![PayKoko UI](public/screenshots/screenshot3.png)

## 🚀 Features

✅ Display order and customer details before redirecting  
✅ TailwindCSS-based modern UI  
✅ Copyable sandbox credentials  
✅ Auto-submit to PayKoko test gateway  
✅ Developer credit link (`Visit Developer Dragonsof`)  

---

## 🧩 Folder Structure

```
app/
 └── Http/
     └── Controllers/
         └── PayKokoController.php

resources/
 └── views/
         └── paykoko_redirect.blade.php

routes/
 └── web.php
```

---

## ⚙️ Installation

```bash
git clone https://github.com/YOUR_GITHUB_USERNAME/paykoko-sandbox-demo.git
cd paykoko-sandbox-demo
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

---

## 🧭 Setup Route

**File:** `routes/web.php`

```php
use App\Http\Controllers\PayKokoController;

Route::get('/', [PayKokoController::class, 'createOrder'])->name('paykoko.test');
```

---

## 🧠 Controller

**File:** `app/Http/Controllers/PayKokoController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PayKokoController extends Controller
{
    public function createOrder()
    {
        $formData = [
            '_mId' => 'c8cca514bdfa0582cdc40c9703c71e9d',
            'api_key' => '83fA5n1xUaj8OKnX23YY5vlni5q39gBi',
            '_returnUrl' => 'https://www.beimmune.lk/',
            '_responseUrl' => 'https://www.beimmune.lk/',
            '_currency' => 'LKR',
            '_amount' => 5000,
            '_reference' => 'c8cca514bdfa0582cdc40c9703c71e9d-123',
            '_pluginName' => 'customapi',
            '_pluginVersion' => 1,
            '_cancelUrl' => 'https://www.beimmune.lk/',
            '_orderId' => 123,
            '_firstName' => 'Joe',
            '_lastName' => 'Kate',
            '_email' => 'webivox@gmail.com',
            '_description' => '1 Product',
            'dataString' => 'signed_data_here',
            'signature' => 'encoded_signature_here',
            '_mobileNo' => '0777904054',
        ];

        $url = 'https://qaapi.paykoko.com/api/merchants/orderCreate';

        return view('payment.paykoko_redirect', compact('formData', 'url'));
    }
}
```

---

## 🎨 View (Blade)

**File:** `resources/views/payment/paykoko_redirect.blade.php`

> This file contains the full Tailwind UI with preview, credentials, and redirect form.

---

## 🧪 Test the Page

Run your Laravel server:

```bash
php artisan serve
```

Then open in your browser:

👉 [http://127.0.0.1:8000/paykoko-test](http://127.0.0.1:8000/paykoko-test)

You’ll see your order summary and “Pay Now with PayKoko” button.

---

## 💳 Test Gateway Credentials

| Field | Value |
|--------|--------|
| **Mobile** | `765283630` |
| **Password** | `Madhu@123` |

These credentials are for **sandbox testing only**.

---

## 👨‍💻 Developer

**Developed by [Dragonsof](https://dragonsof.com/)**  
Tailwind UI & Laravel Integration by **Bimsara Sandaruwan**

---

## 📜 License

This project is open-source under the **MIT License**.  
Feel free to fork, modify, and share.
