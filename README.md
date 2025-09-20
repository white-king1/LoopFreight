<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com/)**
-   **[Tighten Co.](https://tighten.co)**
-   **[WebReinvent](https://webreinvent.com/)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
-   **[Cyber-Duck](https://cyber-duck.co.uk)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Jump24](https://jump24.co.uk)**
-   **[Redberry](https://redberry.international/laravel/)**
-   **[Active Logic](https://activelogic.com)**
-   **[byte5](https://byte5.de)**
-   **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# MIRATONMATADOR-GROUP LOOP FREIGHT API

LARAVEL 12 AUTHENTICATION REST API BUILT WITH LARAVEL PASSPORT FOR USERS ONBOARDING

## API Documentation

### Base URL http://127.0.0.1:8000/api for local

### Base URL https://api.useloopfreight.com/api for Production

### Base URL https://api.loopfreight.xyz/api for Staging or Demo

---

## Authentication

Most endpoints require authentication using a Bearer Token.

Include this header:

---

## Table of Contents For Users

-   [Register a User](#1-register-a-user);
-   [Verify Otp](#2-verify-otp);
-   [Login](#3-login);
-   [Resend Verification](#4-Resend-Verification-Otp);
-   [Forgot Password](#5-Forgot-Password)
-   [Reset Password](#6-Reset-Password)
-   [User Profile](#7-User-Profile)
-   [Update User Profile](#8-Update-User-Profile)
-   [Verify Update User Profile Otp](#9-Verify-Update-User-Profile-Otp)
-   [Book Delivery](#10-Book-Delivery)
-   [Update Booking](#11-Update-Booking)
-   [Mock Payment](#12-Mock-Payment)
-   [Mock Success Payment](#13-Mock-Success-Payment)
-   [Mock Failed Payment](#14-Mock-Failed-Payment)
-   [User Pay With Wallet](#15-Pay-With-wallet)
-   [Track Delivery](#16-Track-Delivery)
-   [User Confirm Delivery As Completed](#17-User-Confirm-Delivery-As-Completed)
-   [User Notifications](#18-User-Notifications)
-   [User Dispute Report](#19-User-Dispute-Report)
-   [User Deliveries](#20-User-Deliveries)
-   [User Delivery Stats Counts](#21-User-Delivery-Stats-Counts)
-   [User Cancel Delivery](#22-User-Cancel-Delivery)
-   [User Get Delivery Details](#23-User-Get-Delivery-Details)
-   [User Transactions](#24-User-Transactions)
-   [User Rate Drivers](#25-User-Rate-Drivers)
-   [User Withdraw Funds From Wallet](#26-Withdraw-Funds-From-Wallet)




---

## Endpoints

### 1. Register a User

-   **URL:** `/register`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description                         |
| --------------- | ------ | -------- | ----------------------------------- |
| name            | string | Yes      | Full Name e.g John Doe              |
| email           | string | Somtimes | Email e.g johndoe@loopfrieght.com   |
| phone           | string | Somtimes | Telephone Number e.g +2347063426636 |
| whatsapp_number | string | Somtimes | Whatsapp Number e.g +2347063426636  |
| password        | string | Yes      | Password                            |

NOTE: YOU MUST PROVIDE EITHER TELEPHONE OR EMAIL, ONE MUST BE PROVIDED

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/register \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Verification code sent. Please verify to complete registration.",
    "data": {
        "reference": "pending_registration_4c062245-9a82-499e-8415-9f3234dae7d1"
    }
}
```

### 2. Verify Otp

-   **URL:** `/verify-otp`
-   **Method:** `POST`
-   **Request Body:**

| Parameter | Type   | Required | Description                                                   |
| --------- | ------ | -------- | ------------------------------------------------------------- |
| reference | string | Yes      | Eg. pending_registration_4c062245-9a82-499e-8415-9f3234dae7d1 |
| otp       | digit  | Yes      | otp must be 6 digits e.g 000000                               |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/verify-otp \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "OTP verified successfully",
    "data": {
        "user": {
            "name": "Xray Xavier",
            "email": "cosate4414@mogash.com",
            "phone": null,
            "whatsapp_number": null,
            "id": "78be4ae8-de4a-491a-9f98-c5df4b0af3ae",
            "updated_at": "2025-09-02T16:47:56.000000Z",
            "created_at": "2025-09-02T16:47:56.000000Z"
        },
        "wallet": {
            "user_id": "78be4ae8-de4a-491a-9f98-c5df4b0af3ae",
            "account_number": "2354865251",
            "bank_name": "LoopFreight Wallet",
            "available_balance": 0,
            "total_balance": 0,
            "currency": "NGN",
            "is_virtual_account": true,
            "provider": "default",
            "id": "47046a48-ffb7-47b7-8476-8c9f3fa043ec",
            "updated_at": "2025-09-02T16:47:56.000000Z",
            "created_at": "2025-09-02T16:47:56.000000Z"
        }
    }
}
```

### 3. Login

NOTE: You must verify at least one contact method (email or phone or whatsapp_number) BEFORE YOU CAN LOGIN

-   **URL:** `/login`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |
| password   | string | Yes      | Password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN EMAIL OR PASSWORD IS NOT VERIFIED
{
    "success": false,
    "type": "unverified",
    "message": "Please verify your account before logging in."
}

## SAMPLE RESPONSE FOR SUCCESSFULL LOGIN

{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "eab9a6b4-7ce2-4451-a30a-136ad5a830fd",
            "name": "John Doe",
            "email": "johndoe@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-22T21:19:58.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-22T21:16:21.000000Z",
            "updated_at": "2025-06-22T21:19:58.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        },
           "roles": []
        },
       "role": null,
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiI4MTUxMjc3YTBjODdkZDVkODNlZTkzOTgzMjc3MTNkNWNiMTg5MmMwN2NjN2U3ZThmMTI1NWRlMDBhNTAzNzA2OTY1MDczZDRlNGQ4MWQ4ZCIsImlhdCI6MTc1MDYyNzc0NC4yNzc2ODcsIm5iZiI6MTc1MDYyNzc0NC4yNzc2OTEsImV4cCI6MTc4MjE2Mzc0NC4yNTUwNjIsInN1YiI6ImVhYjlhNmI0LTdjZTItNDQ1MS1hMzBhLTEzNmFkNWE4MzBmZCIsInNjb3BlcyI6W119.clgPnN61pa5nhmNvWxVAh8UtNAEBU34u1JhTLZycV7I0yh3IOqdyA-G0Zk9HdvHiJmSrYKSwH2gdGNZ8zp2qgNdf2JExlRbN8B198-w6OC1QDYMVmkO97m1Aums_BlGnzWfSbLs8jrufyw0n8kn78mfmJc6hccx9byGqkWdMesjFe9ITsXkrGwBJC-UN2LwVe6rVSAgcI9GoF_2oBFF446YHK1D4M69Rclm2lXhBqbgQ8f_hci8oT_2yYvoR8VRi9aP9If-qFVa6vbCkvJhyRuqgKWGk2sGLqWsJO7ikwVn_zuj9OV1qW7-lpGXa98481UqXznIAc65gt-KJDpNXxr8_Z6q6PrqVlMFvUCCPULCF8Pj56UGWBIDqt96ybcGwXaH0El2ZSSbx--M6A5UzVkozPljvUXfQ20Gx9sGf81RYQ_Mf1gCtEJJJ9ymzbMgX_tdSaaZINtLykXpTC1wFgjczytXA21zgoHw4MYec4l58eGnxQgV-yXmWgaR5CJK83tzp4nfVderaAPEIt3QHRb8IDN2TGF3Gk-2BGOHzL_3ro0RW-wpmOANqNlqmP8QXH_s1jmmMTal7mnZpT9CTKGkZQzZGq9Zm7_EYyv7uxWGNnM2MYbGXtn41eyp5tV3kaFGUhpfUmavrrLpEhe0-T-5zqxJJpjA-zKfc8ja0XVo"
    }
}
```

### 4. Resend Verification Otp

-   **URL:** `/resend-verification-otp`
-   **Method:** `POST`
-   **Request Body:**

| Parameter | Type   | Required | Description                                                   |
| --------- | ------ | -------- | ------------------------------------------------------------- |
| reference | string | Yes      | Eg. pending_registration_4c062245-9a82-499e-8415-9f3234dae7d1 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/resend-verification-otp \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Verification OTP resent to email.",
    "data": {
        "channel": "email"
    }
}
```

### 5. Forgot Password

-   **URL:** `/forgot-password`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/forgot-password \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "OTP sent successfully.",
    "data": {
        "otp": 293801
    }
}
```

### 6. Reset Password

-   **URL:** `/reset-password`
-   **Method:** `POST`
-   **Request Body:**

| Parameter             | Type   | Required | Description                       |
| --------------------- | ------ | -------- | --------------------------------- |
| identifier            | string | Yes      | email or phone or whatsapp_number |
| otp                   | digits | Yes      | otp e.g 000000                    |
| password              | string | Yes      | password                          |
| password_confirmation | string | Yes      | password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/reset-password \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Password has been reset successfully.",
    "data": null
}
```

### 7. User Profile

-   **URL:** `/user-profile`
-   **Method:** `GET`
-   **Request Body:**

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/user-profile \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "User profile fetched successfully",
    "data": {
        "user": {
            "id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
            "name": "John Doe",
            "email": "johndoe@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-23T05:13:34.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-23T05:09:46.000000Z",
            "updated_at": "2025-06-23T05:29:42.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null,
            "wallet": {
                "id": "35cb0c84-9c65-48a6-bff1-f154169436be",
                "user_id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
                "available_balance": "0.00",
                "total_balance": "0.00",
                "account_number": "8872116535",
                "bank_name": "LoopFreight Wallet",
                "currency": "NGN",
                "is_virtual_account": 0,
                "provider": null,
                "created_at": "2025-06-23T05:09:46.000000Z",
                "updated_at": "2025-06-23T05:09:46.000000Z"
            }
        }
    }
}
```

### 8. Update User Profile

-   **URL:** `/update/user-profile`
-   **Method:** `POST`
-   **Request Body:**

NOTE: ONLY FIELDS THAT HAS NOT BEEN VERIFIED CAN BE UPDATED
YOU CAN ALSO CHANGE YOUR PASSWORD TOO

| Parameter       | Type   | Required | Description               |          |
| --------------- | ------ | -------- | ------------------------- | -------- |
| name            | string | No       | eg.John Doe               |          |
| email           | string | No       | eg. johndoe@example.com   |          |
| phone           | string | No       | eg. +234 00-0000-0000     |          |
| whatsapp_number | string | No       | eg. +234 00-0000-0000     |          |
| password        | string | No       | eg. password              |          |
| image           | string | No       | eg. image in jpg,jpeg,png | max:5120 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/update/user-profile \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN UPDATING PHONE NUMBER OR WHATSAPP_NUMBER
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "message": "Verification code sent to phone. Please verify to complete update.",
        "reference": "pending_update_e6497c88-c002-450b-b01c-3e4b2d1e37e3"
    }
}

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "user": {
            "id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
            "name": "Goodluck Johns",
            "email": "paulokoye@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-23T05:13:34.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-23T05:09:46.000000Z",
            "updated_at": "2025-06-23T06:01:23.000000Z",
            "otp_code": 627417,
            "otp_expires_at": "2025-06-23T06:11:23.054357Z",
            "whatsapp_number": "+23490977634288",
            "whatsapp_number_verified_at": null,
            "image": "storage/profile_images/6858edb315fb3.jpeg",
            "image_url": "http://localhost:8000/storage/profile_images/6858edb315fb3.jpeg"
        }
    }
}
```

### 9. Verify Update User Profile Otp

Note: this is when a user updates a filed that was never on the user database and has not been verified, most especially phone,email,whatsapp_number

-   **URL:** `/verify-otp`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                        |
| ---------- | ------ | -------- | ---------------------------------- |
| identifier | string | Yes      | email or phone or whaatsapp_number |
| otp        | digits | Yes      | otp e.g 000000                     |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/verify-otp \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "OTP verified successfully",
    "data": {
        "user": {
            "id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
            "name": "John Doe",
            "email": "johndoe@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-23T05:13:34.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-23T05:09:46.000000Z",
            "updated_at": "2025-06-23T05:13:34.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}
```

### 10. Book Delivery

-   **URL:** `/book-delivery`
-   **Method:** `POST`
-   **Request Body:**

| Parameter              | Type   | Required    | Description                                                                  |
| ---------------------- | ------ | ----------- | ---------------------------------------------------------------------------- |
| pickup_location        | string | Yes         | Address where the package will be picked up                                  |
| dropoff_location       | string | Yes         | Address where the package will be delivered                                  |
| mode_of_transportation | string | Yes         | Mode of transport (`bike`,`ship`,`air`,`truck`,`van`,`car`,`others`,`car`,)  |
| delivery_type          | string | Yes         | Type of delivery (e.g., `standard`, `quick`)                                 |
| package_description    | string | Yes         | Description of the package contents                                          |
| package_weight         | number | Yes         | Weight of the package in kilograms                                           |
| delivery_date          | date   | Yes         | Date of the delivery in format `YYYY-MM-DD`                                  |
| delivery_time          | string | Yes         | Time of the delivery in 24-hour format `HH:MM`                               |
| receiver_name          | string | Yes         | Full name of the package receiver                                            |
| receiver_phone         | string | Yes         | Phone number of the package receiver (include country code)                  |
| package_type           | string | Yes         | Type of package (`electronics`,`food_items`,`clothing`,`documents`,`others`) |
| other_package_type     | string | Conditional | Description when `package_type` is `others`                                  |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/book-delivery \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery created. Proceed to payment.",
    "data": {
        "id": "01979bb4-5b88-71c8-ab00-fdf4e9a8f61e",
        "customer_id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
        "receiver_name": "John Doe",
        "receiver_phone": "+23400-0000-0000",
        "sender_name": "Jane Doe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Building Materials",
        "pickup_location": "Ebonyi, Nigeria",
        "dropoff_location": "Ondo, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Breakable and friagile glasses,Please Handl with care",
        "package_weight": 45.5,
        "delivery_date": "2025-06-28",
        "delivery_time": "14:30",
        "tracking_number": null,
        "subtotal": "10000.00",
        "tax": "750.00",
        "total_price": "10750.00",
        "estimated_days": 3,
        "status": "pending_payment",
        "created_at": "2025-06-23T07:32:57.000000Z",
        "updated_at": "2025-06-23T07:32:57.000000Z"
    }
}
```

### 11. Update Booking

NOTE: THIS IS TO UPDATE A PARTICULAR DELIVERY AND ONLY WHEN THE DELIVERY STATUS IS STILL ON PENDING_PAYMENT
{delivery} -> INDICATES THE DELIVERY ID

-   **URL:** `/update-booking/{delivery}`
-   **Method:** `POST`
-   **Request Body:**

| Parameter              | Type   | Required    | Description                                                 |
| ---------------------- | ------ | ----------- | ----------------------------------------------------------- |
| pickup_location        | string | Yes         | Address where the package will be picked up                 |
| dropoff_location       | string | Yes         | Address where the package will be delivered                 |
| mode_of_transportation | string | Yes         | Mode of transport (e.g., `bike`, `car`, `van`)              |
| delivery_type          | string | Yes         | Type of delivery (e.g., `standard`, `express`)              |
| package_description    | string | Yes         | Description of the package contents                         |
| package_weight         | number | Yes         | Weight of the package in kilograms                          |
| delivery_date          | date   | Yes         | Date of the delivery in format `YYYY-MM-DD`                 |
| delivery_time          | string | Yes         | Time of the delivery in 24-hour format `HH:MM`              |
| receiver_name          | string | Yes         | Full name of the package receiver                           |
| receiver_phone         | string | Yes         | Phone number of the package receiver (include country code) |
| package_type           | string | Yes         | Type of package (e.g., `food`, `electronics`, `others`)     |
| other_package_type     | string | Conditional | Description when `package_type` is `others`                 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/update-booking/{delivery} \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery updated successfully.",
    "data": {
        "id": "01979bc5-21d3-70b8-80bb-a21fc8b957ff",
        "customer_id": "585e32ef-64ab-4846-8215-da01fb7b654b",
        "receiver_name": "Jane Doe",
        "receiver_phone": "+2348012349999",
        "sender_name": "John Doe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Building Materials",
        "pickup_location": "Ebonyi, Nigeria",
        "dropoff_location": "Ondo, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Breakable and friagile glasses,Please Handl with care",
        "package_weight": 45.5,
        "delivery_date": "2025-06-28",
        "delivery_time": "14:30",
        "tracking_number": null,
        "subtotal": "0.00",
        "tax": "0.00",
        "total_price": "0.00",
        "estimated_days": 3,
        "status": "pending_payment",
        "created_at": "2025-06-23T07:51:17.000000Z",
        "updated_at": "2025-06-23T07:53:59.000000Z"
    }
}
```

### 12. Mock Payment

-   **URL:** `/payments/initiate`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description |
| ----------- | ------ | -------- | ----------- |
| delivery_id | string | Yes      | delivery_id |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/payments/initiate \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
USING SHANONO PAYMENT GATEWAY
{
    "success": true,
    "message": "Payment initialized (widget mode)",
    "data": {
        "status": true,
        "reference": "SHPG68c45376eb7ef7694",
        "data": {
            "status": true,
            "message": "Payment request successful",
            "data": {
                "referecne": "SHPG68c45376eb7ef7694",
                "payment": "https://joey.kalliztuxtech.com/init-payment/SHPG68c45376eb7ef7694"
            }
        },
        "verify_url": "http://localhost:8000/api/payments/verify?reference=SHPG68c45376eb7ef7694&delivery_id=0197a16c-2787-708c-833c-1fd259429dbe",
        "payment_id": "e36f7b3a-4cb0-4a5c-9870-9acb147fe978"
    }
}
USING MOCK PAYMENTS FOR DEMO
{
    "status": true,
    "message": "Mock payment initialized.",
    "data": {
        "authorization_url": "http://localhost:8000/api/payments/verify?reference=MOCK-XOOHESE3&delivery_id=01979bc5-21d3-70b8-80bb-a21fc8b957ff"
    }
}
```

### 13. Mock Success Payment

-   **URL:** `http://127.0.0.1:8000/api/payments/verify?reference=MOCK-XOOHESE3&delivery_id=01979bc5-21d3-70b8-80bb-a21fc8b957ff `
-   **Method:** `GET`
-   **Request Body:**

##### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/payments/verify?reference=MOCK-XOOHESE3&delivery_id=01979bc5-21d3-70b8-80bb-a21fc8b957ff \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Payment successful.",
    "data": {
        "delivery_id": "01979bc5-21d3-70b8-80bb-a21fc8b957ff",
        "tracking_number": "LPF-20250623-6859122B7BD66",
        "delivery": {
            "id": "01979bc5-21d3-70b8-80bb-a21fc8b957ff",
            "customer_id": "585e32ef-64ab-4846-8215-da01fb7b654b",
            "receiver_name": "Chidi Ndudi",
            "receiver_phone": "+2348012349999",
            "sender_name": "Paul Okoye",
            "sender_phone": null,
            "package_type": "others",
            "other_package_type": "Building Materials",
            "pickup_location": "Ebonyi, Nigeria",
            "dropoff_location": "Ondo, Nigeria",
            "mode_of_transportation": "van",
            "delivery_type": "standard",
            "package_description": "Breakable and friagile glasses,Please Handl with care",
            "package_weight": 45.5,
            "delivery_date": "2025-06-28",
            "delivery_time": "14:30",
            "tracking_number": "LPF-20250623-6859122B7BD66",
            "subtotal": "0.00",
            "tax": "0.00",
            "total_price": "0.00",
            "estimated_days": 3,
            "status": "booked",
            "created_at": "2025-06-23T07:51:17.000000Z",
            "updated_at": "2025-06-23T08:36:59.000000Z"
        },
        "status": "success"
    }
}
```

### 14. Mock Failed Payment

-   **URL:** `/payments/verify?reference=MOCK-FAIL-XOOHESE3&delivery_id=01979bc5-21d3-70b8-80bb-a21fc8b957ff`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/payments/verify?reference=MOCK-FAIL-XOOHESE3delivery_id=01979bc5-21d3-70b8-80bb-a21fc8b957ff\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": false,
    "type": null,
    "message": "Payment failed.",
    "delivery_id": "01979bc5-21d3-70b8-80bb-a21fc8b957ff",
    "status": "failed"
}
```

### 15. Pay With Wallet

-   **URL:** `/pay-with-wallet`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description |
| ----------- | ------ | -------- | ----------- |
| delivery_id | string | Yes      | delivery_id |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/pay-with-wallet \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Payment successful via wallet.",
    "data": {
        "id": "0197cd6e-3a64-714e-bd4b-23ca84da1a1d",
        "customer_id": "4e6b3c5b-7e16-4a8a-8278-6ad26f1a02d7",
        "receiver_name": "Edwin Yongo",
        "receiver_phone": "+2347031011999",
        "sender_name": "Boma Isokari",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Vegtables and Fruits",
        "pickup_location": "Ondo, Nigeria",
        "dropoff_location": "Benue State, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Perishable Goods,Please Handle with care",
        "package_weight": 75.5,
        "delivery_date": "2025-07-20",
        "delivery_time": "14:30",
        "tracking_number": "LPF-NOE9SCGPAL",
        "subtotal": "77463.00",
        "tax": "5809.72",
        "total_price": "83272.72",
        "estimated_days": 3,
        "status": "booked",
        "created_at": "2025-07-02T23:17:22.000000Z",
        "updated_at": "2025-07-02T23:31:01.000000Z",
        "driver_id": "0197cd6e-3a64-714e-bd4b-23ca84da1aer1",
        "transport_mode_id": "0187cd6e-3a64-714e-bd4b-23ca84da1ajkl",
        "partner_id": null,
        "investor_id": null
    }
}
```

### 16. Track Delivery

-   **URL:** `/track-delivery`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description     |
| --------------- | ------ | -------- | --------------- |
| tracking_number | string | Yes      | Tracking Number |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/track-delivery \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery details retrieved successfully.",
    "data": {
        "id": "0197aea7-5adb-7123-9c40-0874ffa008cf",
        "api_client_id": null,
        "customer_name": null,
        "customer_id": "54afc2c5-bd02-4884-902f-9adc96b5fec6",
        "receiver_name": "King Kay",
        "receiver_phone": "+2347031011573",
        "sender_name": "Richard Mofe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Vegtables and Fruits",
        "pickup_location": "Accra, Ghana",
        "pickup_latitude": null,
        "pickup_longitude": null,
        "dropoff_location": "Lagos, Nigeria",
        "dropoff_latitude": null,
        "dropoff_longitude": null,
        "distance_km": null,
        "duration_minutes": null,
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Perishable Goods,Please Handle with care",
        "package_weight": 45.5,
        "delivery_date": "2025-07-20",
        "delivery_time": "14:30",
        "tracking_number": "LPF-20250626-685DDD96265CC",
        "subtotal": "68928.00",
        "tax": "24124.80",
        "total_price": "93052.80",
        "estimated_days": 10,
        "status": "in_transit",
        "created_at": "2025-06-26T23:51:32.000000Z",
        "updated_at": "2025-06-27T01:08:19.000000Z",
        "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
        "driver_assigned_at": null,
        "transport_mode_id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
        "partner_id": null,
        "investor_id": null,
        "customer_email": null,
        "customer_phone": null,
        "customer_whatsapp_number": null,
        "external_reference": null,
        "source_channel": null,
        "external_customer_ref": null,
        "driver_location": {
            "id": "01992a3f-0888-7035-8824-450aa3e53557",
            "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "delivery_id": null,
            "latitude": "6.5841200",
            "longitude": "3.9833600",
            "created_at": "2025-09-08T16:53:18.000000Z",
            "updated_at": "2025-09-08T16:53:18.000000Z"
        },
        "driver_location_history": [
            {
                "id": "01992a3f-0888-7035-8824-450aa3e53557",
                "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                "delivery_id": null,
                "latitude": "6.5841200",
                "longitude": "3.9833600",
                "created_at": "2025-09-08T16:53:18.000000Z",
                "updated_at": "2025-09-08T16:53:18.000000Z"
            }
        ],
        "driver": {
            "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "user_id": "31a3f60b-5519-4958-9964-605673246cad",
            "name": "Robert Francis",
            "email": "robertfrancis@loopfrieght.com",
            "phone": null,
            "whatsapp_number": null,
            "date_of_birth": null,
            "years_of_experience": "4",
            "address": "123 Main Street",
            "status": "unavailable",
            "application_status": "approved",
            "transport_mode": "van",
            "driver_license_number": "ABCD123456",
            "license_expiry_date": "2025-12-31T00:00:00.000000Z",
            "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
            "national_id_number": "1234567890",
            "national_id_image_path": null,
            "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Guaranty trust Bank",
            "account_name": "Paul Okoye",
            "account_number": "0048457869",
            "created_at": "2025-06-26T21:13:49.000000Z",
            "updated_at": "2025-06-26T23:53:58.000000Z",
            "gender": "male",
            "next_of_kin_name": "",
            "next_of_kin_phone": null,
            "license_image_url": "https://api.loopfreight.xyz/storage/driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
            "national_id_image_url": null,
            "profile_photo_url": "https://api.loopfreight.xyz/storage/driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg"
        },
        "transport_mode": {
            "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
            "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "partner_id": null,
            "type": "van",
            "manufacturer": "Toyota",
            "model": "Haice",
            "registration_number": "ABC123XYZ",
            "year_of_manufacture": "2022",
            "color": "white",
            "passenger_capacity": 7,
            "max_weight_capacity": "500.00",
            "photo_path": null,
            "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
            "created_at": "2025-06-26T21:36:40.000000Z",
            "updated_at": "2025-06-26T23:24:32.000000Z"
        }
    }
}
```

### 17. User Confirm Delivery As Completed

-   **URL:** `/sender/deliveries/{id}/confirm-completed`
-   **Method:** `POST`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/sender/deliveries/{id}/confirm-completed\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery is completed.",
    "data": null
}
```

### 18. User Notifications

-   **URL:** `/user/notifications`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/user/notifications \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "User notifications fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "4c063ba5-e106-4d5d-ba2f-27cbebd1a94c",
                "type": "App\\Notifications\\User\\UserWalletDebitedNotification",
                "notifiable_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "Wallet Debited",
                    "message": "Your wallet has been debited with ₦1,500.00.",
                    "amount": 1500,
                    "description": "Monthly Maitainance chagrge",
                    "time": "2025-08-09 18:02:47"
                },
                "read_at": null,
                "created_at": "2025-08-09T18:02:47.000000Z",
                "updated_at": "2025-08-09T18:02:47.000000Z"
            },
            {
                "id": "c626bc14-c70f-4bc7-a3ae-6e1e6b3d447d",
                "type": "App\\Notifications\\User\\UserWalletCreditedNotification",
                "notifiable_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "Wallet Credited",
                    "message": "Your wallet has been credited with ₦2,500.00.",
                    "amount": 2500,
                    "description": "Airdrop bonus",
                    "time": "2025-08-09 17:54:33"
                },
                "read_at": null,
                "created_at": "2025-08-09T17:54:33.000000Z",
                "updated_at": "2025-08-09T17:54:33.000000Z"
            },
            {
                "id": "64102adf-77ab-4df5-b30f-56f07abd2057",
                "type": "App\\Notifications\\User\\UserWalletCreditedNotification",
                "notifiable_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "Wallet Credited",
                    "message": "Your wallet has been credited with ₦20,000.00.",
                    "amount": 20000,
                    "description": "Airdrop bonus",
                    "time": "2025-07-11 03:24:17"
                },
                "read_at": null,
                "created_at": "2025-07-11T03:24:17.000000Z",
                "updated_at": "2025-07-11T03:24:17.000000Z"
            }
        ],
        "first_page_url": "http://localhost:8000/api/user/notifications?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/user/notifications?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/user/notifications?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/user/notifications",
        "per_page": 10,
        "prev_page_url": null,
        "to": 3,
        "total": 3
    }
}
```

### 19. User Dispute Report

-   **URL:** `/report-dispute`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description                          |
| --------------- | ------ | -------- | ------------------------------------ |
| title           | string | Yes      | Example dispute title                |
| description     | string | Yes      | This is a sample description         |
| tracking_number | string | Yes      | 123456                               |
| driver_contact  | string | Yes      | Email,Phone or Whatsapp_number       |
| attachment      | string | Yes      | _Select a file (image/pdf/doc)_ File |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/report-dispute \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Dispute reported successfully.",
    "data": {
        "user_id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
        "title": "Delivery Not delivered",
        "description": "Delay in delivery",
        "tracking_number": "LPF-20250716-6877CFCBB29F1",
        "driver_contact": null,
        "status": "pending",
        "attachment_path": "disputes/35JUO4ba5L66EuC9tUVlWUvSpz7NCM8DlgzMxR5Y.jpg",
        "id": "019837d4-5391-709b-89f1-6230f4229e63",
        "updated_at": "2025-07-23T15:08:38.000000Z",
        "created_at": "2025-07-23T15:08:38.000000Z",
        "user": {
            "id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
            "name": "Purple Dev",
            "email": "purpledev@gmail.com",
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-07-18T10:24:53.000000Z",
            "updated_at": "2025-07-18T10:24:53.000000Z",
            "otp_code": "150071",
            "otp_expires_at": "2025-07-18 10:34:53",
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}
```

### 20. User Deliveries

-   **URL:** `/my-deliveries`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/my-deliveries \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Your deliveries retrieved successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0198834d-cc46-737e-924b-e798a0c1b9f1",
                "customer_id": "0eb6adf5-4c2b-4b38-a21c-76125bccbb11",
                "receiver_name": "Ziora Amadi",
                "receiver_phone": "+2349012014599",
                "sender_name": "Chibueze Honest",
                "sender_phone": null,
                "package_type": "others",
                "other_package_type": "Vegtables and Fruits",
                "pickup_location": "Daura Kastina, Nigeria",
                "dropoff_location": "Benue, Nigeria",
                "mode_of_transportation": "van",
                "delivery_type": "standard",
                "package_description": "Perishable Goods,Please Handle with care",
                "package_weight": 75.5,
                "delivery_date": "2025-07-24",
                "delivery_time": "14:30",
                "tracking_number": "LPF-20250807-68944DF80F898",
                "subtotal": "10000.00",
                "tax": "750.00",
                "total_price": "10750.00",
                "estimated_days": 3,
                "status": "completed",
                "created_at": "2025-08-07T06:52:50.000000Z",
                "updated_at": "2025-08-07T07:13:08.000000Z",
                "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
                "transport_mode_id": "01980cf2-99e6-7019-be69-8fc9005a83e5",
                "partner_id": null,
                "investor_id": null
            }
        ],
        "first_page_url": "http://localhost:8000/api/my-deliveries?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/my-deliveries?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/my-deliveries?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/my-deliveries",
        "per_page": 10,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    }
}
```

### 21. User Delivery Stats Counts

-   **URL:** `/deliveries/stats`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/deliveries/stats \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery statistics retrieved successfully.",
    "data": {
        "booked": 0,
        "in_transit": 0,
        "delivered": 0,
        "completed": 1
    }
}
```

### 22. User Cancel Delivery

-   **URL:** `/deliveries/{id}/cancel`
-   **Method:** `DELETE`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X DELETE http://127.0.0.1:8000/api/deliveries/{id}/cancel \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "status": "success",
    "message": "Delivery cancelled successfully."
}
```

### 23. User Get Delivery Details

-   **URL:** `/delivery/details/{delivery_id}`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/delivery/details/{delivery_id} \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery details retrieved.",
    "data": {
        "id": "01989837-af5e-7306-9186-670512b2ec42",
        "customer_id": "8fa3d428-0df9-41f7-a5ca-c7d3aa0c5e63",
        "receiver_name": "Teller Kolawole",
        "receiver_phone": "+2349012014534",
        "sender_name": "Minsk Hakanu",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Glass Doors",
        "pickup_location": "Ikeja Lagos, Nigeria",
        "dropoff_location": "Lekki Phase 1 Lagos, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Breakable,Please Handle with care",
        "package_weight": 75.5,
        "delivery_date": "2025-08-14",
        "delivery_time": "14:30",
        "tracking_number": "LPF-20250811-6899A84DA2B31",
        "subtotal": "28730.00",
        "tax": "2154.75",
        "total_price": "30884.75",
        "estimated_days": 3,
        "status": "booked",
        "created_at": "2025-08-11T08:20:42.000000Z",
        "updated_at": "2025-08-11T08:22:37.000000Z",
        "driver_id": "0197dd78-a176-72be-a86e-816075041b7d",
        "transport_mode_id": "0197dff1-77c5-7367-9821-a35d4c369ec9",
        "partner_id": null,
        "investor_id": null,
        "customer": {
            "id": "8fa3d428-0df9-41f7-a5ca-c7d3aa0c5e63",
            "name": "Minsk Hakanu",
            "email": "minsk@example.com",
            "phone": null,
            "email_verified_at": "2025-08-11T08:02:31.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-08-11T08:00:01.000000Z",
            "updated_at": "2025-08-11T08:02:31.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        },
        "payment": {
            "id": "8ae4bacc-ebda-4824-b0bb-629391fe9958",
            "delivery_id": "01989837-af5e-7306-9186-670512b2ec42",
            "user_id": "8fa3d428-0df9-41f7-a5ca-c7d3aa0c5e63",
            "status": "paid",
            "reference": "MOCK-8EZKJFSL",
            "amount": "30884.75",
            "gateway": "App\\Services\\Payments\\MockPaymentService",
            "created_at": "2025-08-11T08:20:42.000000Z",
            "updated_at": "2025-08-11T08:22:40.000000Z"
        }
    }
}
```


### 24. User Transactions

-   **URL:** `/user/transactions`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/user/transactions \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "User wallet transactions retrieved successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "76a3e06d-6e5b-4fc8-a7f4-f7c80bf5d776",
                "wallet_id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "type": "debit",
                "amount": "1500.00",
                "description": "Monthly Maitainance chagrge",
                "reference": "bee58238-dcc6-4400-8042-d18bc3d66e1c",
                "status": "success",
                "method": "system",
                "created_at": "2025-08-09T18:02:47.000000Z",
                "updated_at": "2025-08-09T18:02:47.000000Z",
                "wallet": {
                    "id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "available_balance": "30000.00",
                    "total_balance": "30000.00",
                    "account_number": "1867624655",
                    "bank_name": "LoopFreight Wallet",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-08-09T18:02:47.000000Z"
                }
            },
            {
                "id": "8e2b7a8f-a4c0-4ff4-b022-fa27a09aea8f",
                "wallet_id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "type": "credit",
                "amount": "2500.00",
                "description": "Airdrop bonus",
                "reference": "8f298a39-c847-45af-8a8a-ed7e4f104db6",
                "status": "success",
                "method": "system",
                "created_at": "2025-08-09T17:54:33.000000Z",
                "updated_at": "2025-08-09T17:54:33.000000Z",
                "wallet": {
                    "id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "available_balance": "30000.00",
                    "total_balance": "30000.00",
                    "account_number": "1867624655",
                    "bank_name": "LoopFreight Wallet",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-08-09T18:02:47.000000Z"
                }
            },
            {
                "id": "38ff2b41-98fe-40f4-b916-2363c10372c0",
                "wallet_id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "type": "credit",
                "amount": "20000.00",
                "description": "Airdrop bonus",
                "reference": "34d7f997-cdff-43f9-b85d-d4d7bf044c65",
                "status": "success",
                "method": "system",
                "created_at": "2025-07-11T03:24:16.000000Z",
                "updated_at": "2025-07-11T03:24:16.000000Z",
                "wallet": {
                    "id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "available_balance": "30000.00",
                    "total_balance": "30000.00",
                    "account_number": "1867624655",
                    "bank_name": "LoopFreight Wallet",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-08-09T18:02:47.000000Z"
                }
            },
            {
                "id": "cf7c7cde-1852-464c-bebf-b5dec380a4b5",
                "wallet_id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "type": "debit",
                "amount": "1000.00",
                "description": "Monthly Maitainance chagrge",
                "reference": "f1122ce6-5aba-4e25-9418-7e3249a6665d",
                "status": "success",
                "method": "system",
                "created_at": "2025-07-08T01:35:21.000000Z",
                "updated_at": "2025-07-08T01:35:21.000000Z",
                "wallet": {
                    "id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "available_balance": "30000.00",
                    "total_balance": "30000.00",
                    "account_number": "1867624655",
                    "bank_name": "LoopFreight Wallet",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-08-09T18:02:47.000000Z"
                }
            },
            {
                "id": "70957091-211c-4a93-b35f-fc609fa6d9b0",
                "wallet_id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "type": "credit",
                "amount": "10000.00",
                "description": "Airdrop bonus",
                "reference": "d08ac96b-cb91-40cb-be3e-d3278a8b4954",
                "status": "success",
                "method": "system",
                "created_at": "2025-07-08T01:31:21.000000Z",
                "updated_at": "2025-07-08T01:31:21.000000Z",
                "wallet": {
                    "id": "12fb56a2-2a7d-4a7a-919a-1b7bf72ee71f",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "available_balance": "30000.00",
                    "total_balance": "30000.00",
                    "account_number": "1867624655",
                    "bank_name": "LoopFreight Wallet",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-08-09T18:02:47.000000Z"
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/user/transactions?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/user/transactions?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/user/transactions?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/user/transactions",
        "per_page": 10,
        "prev_page_url": null,
        "to": 5,
        "total": 5
    }
}
```

### 25. User Rate Drivers

-   **URL:** `/rate/drivers`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description                                   |
| --------------- | ------ | -------- | ----------------------------------------------|
| delivery_id     | string | Yes      | E.g 0197d644-322d-7240-812f-11d9da68401c      |
| rating          | number | Yes      | E.g 1,2,3,4,5 can not be more than 5          |
| comment         | string | Yes      | E.g Driver was punctual and polite.           |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/rate/drivers \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver rated successfully.",
    "data": {
        "delivery_id": "0197d644-322d-7240-812f-11d9da68401c",
        "customer_id": "4e6b3c5b-7e16-4a8a-8278-6ad26f1a02d7",
        "driver_id": "d265d0e8-8e59-4c00-9a22-2a0374dc96e3",
        "rating": 4,
        "comment": "Driver was punctual and polite.",
        "id": "01995579-dd61-7262-a843-2e0d1127eab9",
        "updated_at": "2025-09-17T02:21:13.000000Z",
        "created_at": "2025-09-17T02:21:13.000000Z",
        "driver": null
    }
}

OR

## SAMPLE RESPONSE
{
    "success": false,
    "type": null,
    "message": "You have already rated this driver for this delivery."
}
```

### 26. Withdraw Funds From Wallet

-   **URL:** `/withdrawal/payout`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description |
| ----------- | ------ | -------- | ----------- |
| amount      | string | Yes      | E.g 5,000.00 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/withdrawal/payout \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Payout request submitted successfully.",
    "data": {
        "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
        "amount": "2000.00",
        "bank_name": "United Bank Of Africa",
        "account_number": "2061147106",
        "currency": "NGN",
        "status": "pending",
        "id": "01995dd6-0c6c-7026-bc94-7c54160de328",
        "updated_at": "2025-09-18T17:18:53.000000Z",
        "created_at": "2025-09-18T17:18:53.000000Z",
        "user": {
            "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
            "name": "AMADI SYLVIA NKECHINYERE",
            "email": "gracia@example.com",
            "phone": null,
            "email_verified_at": "2025-08-26T08:51:56.000000Z",
            "phone_verified_at": null,
            "bank_name": "United Bank Of Africa",
            "account_name": "AMADI SYLVIA NKECHINYERE",
            "account_number": "2061147106",
            "created_at": "2025-08-26T08:48:24.000000Z",
            "updated_at": "2025-08-26T09:11:54.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": "storage/profile_images/68ad7a5820e06.webp",
            "has_updated_name_once": 0,
            "image_url": "http://localhost:8000/storage/storage/profile_images/68ad7a5820e06.webp"
        }
    }
}
```

## Table of Contents For Admin

-   [ Admin Login](#1-Admin-Login)
-   [ Admin Create Roles And Permissioms](#2-Admin-Create-Roles-And-Permissions)
-   [ Admin View All Roles And Permissions](#3-Admin-View-All-Roles-And-Permissions)
-   [ Admin Add Permissions to Role](#4-Admin-Add-Permissions-To-Role)
-   [ Admin Assign Role To User](#5-Admin-Assign-Role-To-User)
-   [ Admin Add Transport Mode](#6-Admin-Add-Transport-Mode)
-   [ Admin Approve Or Reject Driver Application](#7-Admin-Approve-Reject-Driver-Application)
-   [ Admin Assign Transport Mode To Driver ](#8-Admin-Assign-Transport-Mode-To-Driver)
-   [ Admin Unassign Transport Mode From Driver ](#9-Admin-Unassign-Transport-Mode-From-Driver)
-   [ Admin Create A User](#10-Admin-Create-A-User)
-   [ Admin View All Trnasport Modes](#11-Admin-View-All-Trnasport-Modes)
-   [ Admin Add Driver](#12-Admin-Add-Driver)
-   [ Admin View All Drivers](#13-Admin-View-All-Drivers)
-   [ Admin Book Delivery](#14-Admin-Book-Delivery)
-   [ Admin Update Booking](#15-Admin-Update-Booking)
-   [ Admin Track Delivery](#16-Admin-Track-Delivery)
-   [ Admin Assign Delivery To Driver](#17-Admin-Assign-Delivery-To-Driver)
-   [ Admin Create And Update Transport Pricing](#18-Admin-Create-And-Update-Transport-Pricing)
-   [ Admin View List Of Transport Pricing](#19-Admin-View-List-Of-Transport-Pricing)
-   [ Admin Delete A Particular Transport Pricing](#20-Admin-Delete-A-Particular-Transport-Pricing)
-   [ Admin Create Commissions For Driver Partner Investor Platform](#21-Admin-Create-Commissions)
-   [ Admin View All Deliveries](#22-Admin-View-All-Deliveries)
-   [ Admin_Edit_Role_With_Permissions](#23-Admin_Edit_Role_With_Permissions)
-   [ Admin Notifications](#24-Admin-Notifications)
-   [ Admin Approve Reject Partner Application](#25-Admin-Approve-Reject-Partner-Application)
-   [ Admin View List Of Partners](#26-Admin-View-List-Of-Partners)
-   [ Admin View Total Number Of Partners](#27-Admin-View-Total-Number-Of-Partners)
-   [ Admin View Total Number Of Drivers](#28-Admin-View-Total-Number-Of-Drivers)
-   [ Admin View Total Number Of Transport Mode](#29-Admin-View-Total-Number-Of-Transport-Mode)
-   [ Admin Approve Reject Investor Application](#30-Admin-Approve-Reject-Investor-Application)
-   [ Admin View List Of Investors](#31-Admin-View-List-Of-Investors)
-   [ Admin View Total Number Of Investors](#32-Admin-View-Total-Number-Of-Investors)
-   [ Admin Approve Reject Fleet Application](#33-Admin-Approve-Reject-Fleet-Application)
-   [ Admin View Approved Drivers](#34-Admin-View-Approved-Drivers)
-   [ Admin View Approved Partners](#35-Admin-View-Approved-Partners)
-   [ Admin View Approved Investors](#36-Admin-View-Approved-Investors)
-   [ Admin View Payment Summary](#37-Admin-View-Payment-Summary)
-   [ Admin Resolve User Dispute Report](#38-Admin-Resolve-User-Dispute-Report)
-   [ Admin Delete Transport Mode](#39-Admin-Delete-Transport-Mode)
-   [ Admin View A User Role And Permision](#40-Admin-View-User-Role-Permission)
-   [ Admin View All Users](#41-Admin-View-All-Users)
-   [ Admin Credit A User](#42-Admin-Credit-A-User-Account)
-   [ Admin Credit All User](#43-Admin-Credit-All-User-Account)
-   [ Admin Debit A User](#44-Admin-Debit-A-User-Account)
-   [ Admin Debit All User](#45-Admin-Debit-All-User-Account)
-   [ Admin Create and Update Permissions](#46-Admin-Create-Update-Permissions)
-   [ Admin View Applied Drivers](#47-Admin-View-Applied-Drivers)
-   [ Admin View Applied Partners](#48-Admin-View-Applied-Partners)
-   [ Admin View Applied Investors](#49-Admin-View-Applied-Investors)
-   [ Admin View List Of Commissions](#50-Admin-View-List-Of-Commissions)
-   [ Admin View Platform Drivers and Partner Drivers](#51-Admin-View-Platform-Drivers-and-Partner-Drivers)
-   [ Admin Account For Debt Owed By Shanono](#52-Admin-Account-Shanono-Debt-Owed)
-   [ Admin View Funds Reconciliation Table](#53-Admin-View-Funds-Reconciliation-Table)
-   [ Admin Received Funds From Shananono ](#54-Admin-Received-Funds-From-Shananono)
-   [ Admin View All Api Clients ](#55-Admin-View-All-Api-Clients)
-   [ Admin Block Api Clients](#56-Admin-Block-Api-Clients)
-   [ Admin Mark Shanono Delivery As Completetd](#57-Admin-Mark-Shaonon-Delivery-As-Completed)
-   [ Admin Remove Permmissions From Role](#58-Admin-Remove-Permmissions-From-Role)
-   [ Admin View All Disputes](#59-Admin-View-All-Disputes)
-   [ Admin Create Investment Plans ](#60-Admin-Create-Investment-Plans)
-   [ Admin Update Investment Plans ](#61-Admin-Update-Investment-Plans)
-   [ Admin View Investment Plans  ](#62-Admin-View-Investment-Plans)
-   [ Admin Delete Investment Plans  ](#63-Admin-Delete-Investment-Plans)
-   [ Admin View Payouts  ](#64-Admin-View-Payouts)





---

### 1. Admin Login

NOTE: You must verify at least one contact method (email or phone or whatsapp_number) BEFORE YOU CAN LOGIN

-   **URL:** `/login`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |
| password   | string | Yes      | Password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN EMAIL OR PASSWORD IS NOT VERIFIED
{
    "success": false,
    "type": "unverified",
    "message": "Please verify your account before logging in."
}

## SAMPLE RESPONSE FOR SUCCESSFULL LOGIN
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "fb9001cc-0641-4521-bc53-73048726ce97",
            "name": "Treasure Monica",
            "email": null,
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-06-12T23:46:01.000000Z",
            "updated_at": "2025-06-13T00:03:02.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": "+2347031010000",
            "whatsapp_number_verified_at": "2025-06-13 00:01:35",
            "image": null
        },
           "roles": [
                {
                    "id": 1,
                    "name": "admin",
                    "guard_name": "api",
                    "created_at": "2025-06-13T12:07:09.000000Z",
                    "updated_at": "2025-06-13T12:07:09.000000Z",
                    "pivot": {
                        "model_type": "App\Models\User",
                        "model_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                        "role_id": 1
                    }
                }
            ]
        },
        "role": "admin",
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiIzNWRlNzFkYWJlMDI2NzRiNGI0Y2EwODdlNWIxYmNjNThkOWQyZmY0YjcyYjZjNDExYWM4NjBlOGFiNWU3NzAyMzc5ODU0MTk3MmZjYTBhNiIsImlhdCI6MTc1MDY2ODY1NS4yMjM4MjUsIm5iZiI6MTc1MDY2ODY1NS4yMjM4MzIsImV4cCI6MTc4MjIwNDY1NS4xOTcyMzIsInN1YiI6ImZiOTAwMWNjLTA2NDEtNDUyMS1iYzUzLTczMDQ4NzI2Y2U5NyIsInNjb3BlcyI6W119.muKPeSpFKPftCqpbTZaZNDJwe-VXYAsZDFAgy-L6kp8FdxZJDP7xSv88SHqg_8xz0UTdKNrAzRPUhqOR-uam0mcoAMHdEM1Iw9k1G9yfogHrRPfc4f01TMcZu6wybvI9MWRPUAr-Q02kEk2GPmyo2o5p1za35BjJzVaUZ71Sey-tzh0ujNLUXDfSGoXd3X5dbbUUj2CcvgjM2Z8qvRLJ532jujLnIHM73MOQyp6RZ9zMyrJX0nd4T02nNItWtDLWC088iCmdqOM98v2NcdqsuLS0AHHGf9E-7HuQ1XFekyMV5Z7vyKPFnqb5QsxpIpTy_hh92rOW7zl7Dhe6rOrwwu9XpYkDbXAby5eDZOwiGV7gmDq-sJfaKyoLgecQgUCiTukqlaZjOw5hTKVVuja8SrQqWIzv4aSr0NUfDIwoW2XAqqTzNeJfacZiLAHsCMcVGx2a9Elhdjg8T_bNtRn9ouMbL6Ejpszl_UG2uGcEUrG1IeRnFmtbp3qNmNfWuzmy3Z_TcoPVL6HD1J4khUqJk3GlDFrSHcWx1VyidHbjk6FuBqK74u6bVAYKl7tViYUOOFDvgjjiJ1KQun4Yf9_x3opAb-lW7h3nuS3BAKCtIoqFqkPa2yTBcWWg1u5o0Leo7djsA--KlvAby-5PvBstDHbqqvhCQfEL8HBAkaBMxIA"
    }
}
```

### 2. Admin Create Roles And Permissions

NOTE: ONLY AN DMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/create-roles`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                        |
| ----------- | ------ | -------- | ---------------------------------- |
| role        | string | Yes      | Name of the role to be assigned    |
| permissions | array  | Yes      | List of permission names to assign |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/create-roles\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "message": "Role and permissions created successfully",
    "role": "Manager",
    "permissions": [
        "view-all-fleets",
        "assign-driver",
        "assign-mode-of-Transport",
        "pay-staff"
    ]
}

```

### 3. Admin View All Roles And Permissions

NOTE: ONLY AN DMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/view/all-roles-and-permissions`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER NEEDED

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/all-roles-and-permissions\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "roles": [
        {
            "role": "admin",
            "permissions": [
                "approve-applications",
                "view-activities",
                "create-driver",
                "book-delivery",
                "update-booking"
            ]
        },
        {
            "role": "partner",
            "permissions": [
                "track-vehicle",
                "view-earning",
                "view-driver"
            ]
        },
        {
            "role": "driver",
            "permissions": [
                "view-earnings"
            ]
        },
        {
            "role": "Fleet",
            "permissions": [
                "view-all-fleets",
                "assign-driver"
            ]
        },
        {
            "role": "Manager",
            "permissions": [
                "view-all-fleets",
                "assign-driver",
                "assign-mode-of-Transport",
                "pay-staff"
            ]
        }
    ],
    "all_permissions": [
        "approve-applications",
        "assign-driver",
        "assign-mode-of-Transport",
        "book-delivery",
        "create-driver",
        "pay-staff",
        "track-vehicle",
        "update-booking",
        "view-activities",
        "view-all-fleets",
        "view-driver",
        "view-earning",
        "view-earnings"
    ]
}
```

### 4. Admin Add Permissions To Role

NOTE: ONLY AN ADMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/add-permissions-to-role`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                                            |
| ----------- | ------ | -------- | ---------------------------------------------------------------------- |
| role        | string | Yes      | Name of the role to assign permissions to eg. Admin                    |
| permissions | array  | Yes      | List of permission names to create (if missing) and assign to the role |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/add-permissions-to-role\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Permissions added and assigned to role successfully.",
    "data": {
        "role": "customer_care",
        "permissions": [
            "remove-permissions"
        ]
    }
}
```

### 5. Admin Assign Role To User

NOTE: ONLY AN DMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/assign-role`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                                 |
| ---------- | ------ | -------- | ------------------------------------------- |
| identifier | string | Yes      | email,phone,whatsapp_number                 |
| role       | string | Yes      | Name of the role to assign a user eg. Admin |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/assign-role\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "message": "Role assigned successfully"
}
```

### 6. Admin Add Transport Mode

-   **URL:** `/admin/store-transport-mode`
-   **Method:** `POST`
-   **Request Body:**

| Parameter             | Type   | Required | Description                                          |
| --------------------- | ------ | -------- | ---------------------------------------------------- |
| type                  | string | Yes      | van,bike,bus,car,boat ship,plane                     |
| manufacturer          | string | Yes      | manufacturer eg.Toyota                               |
| model                 | string | Yes      | model eg. HAICE                                      |
| registration_number   | string | Yes      | registration_number ABC123XYZ                        |
| year_of_manufacture   | string | Yes      | year_of_manufacture eg. 2022                         |
| color                 | string | Yes      | color eg. white                                      |
| passenger_capacity    | string | Yes      | passenger_capacity e.g 7                             |
| max_weight_capacity   | string | Yes      | max_weight_capacity eg.500                           |
| photo                 | file   | Yes      | photo of the mode of transportation (jpeg, png, jpg) |
| registration_document | file   | Yes      | registration document (jpeg, png, jpg)               |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/store-transport-mode \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Transport mode created successfully",
    "data": {
        "type": "van",
        "manufacturer": "Toyota",
        "model": "Haice",
        "registration_number": "ABC123XYZ",
        "year_of_manufacture": "2022",
        "color": null,
        "passenger_capacity": "7",
        "max_weight_capacity": "500",
        "photo_path": null,
        "registration_document": "https://loopfreight.xyz//storage/transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
        "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
        "updated_at": "2025-06-26T21:36:40.000000Z",
        "created_at": "2025-06-26T21:36:40.000000Z"
    }
}

```

### 7. Admin Approve Reject Driver Application

-   **URL:** `/admin/driver/decision`
-   **Method:** `POST`
-   **Request Body:**

| Parameter | Type   | Required | Description                  |
| --------- | ------ | -------- | ---------------------------- |
| driver_id | string | Yes      | driver_id                    |
| action    | string | Yes      | action e.g approve or reject |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/driver/decision \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE FOR APPROVED DRIVER APPLICATION

{
    "success": true,
    "message": "Driver application has been approveed.",
    "data": {
        "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
        "user_id": "31a3f60b-5519-4958-9964-605673246cad",
        "name": "Robert Francis",
        "email": "robertfrancis@loopfrieght.com",
        "phone": null,
        "whatsapp_number": null,
        "date_of_birth": null,
        "years_of_experience": "4",
        "address": "123 Main Street",
        "status": "active",
        "application_status": "approved",
        "transport_mode": "van",
        "driver_license_number": "ABCD123456",
        "license_expiry_date": "2025-12-31T00:00:00.000000Z",
        "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
        "national_id_number": "1234567890",
        "national_id_image_path": null,
        "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
        "latitude": null,
        "longitude": null,
        "bank_name": "Guaranty trust Bank",
        "account_name": "Paul Okoye",
        "account_number": "0048457869",
        "created_at": "2025-06-26T21:13:49.000000Z",
        "updated_at": "2025-06-26T21:14:52.000000Z",
        "user": {
            "id": "31a3f60b-5519-4958-9964-605673246cad",
            "name": "Robert Francis",
            "email": "robertfrancis@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-24T21:20:29.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-24T21:19:29.000000Z",
            "updated_at": "2025-06-24T21:20:29.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}

## SAMPLE RESPONSE FOR REJECTED DRIVER APPLICATION
{
    "success": true,
    "message": "Driver application has been rejected.",
    "data": {
        "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
        "user_id": "31a3f60b-5519-4958-9964-605673246cad",
        "name": "Robert Francis",
        "email": "robertfrancis@loopfrieght.com",
        "phone": null,
        "whatsapp_number": null,
        "date_of_birth": null,
        "years_of_experience": "4",
        "address": "123 Main Street",
        "status": "inactive",
        "application_status": "rejected",
        "transport_mode": "van",
        "driver_license_number": "ABCD123456",
        "license_expiry_date": "2025-12-31T00:00:00.000000Z",
        "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
        "national_id_number": "1234567890",
        "national_id_image_path": null,
        "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
        "latitude": null,
        "longitude": null,
        "bank_name": "Guaranty trust Bank",
        "account_name": "Paul Okoye",
        "account_number": "0048457869",
        "created_at": "2025-06-26T21:13:49.000000Z",
        "updated_at": "2025-06-26T21:14:52.000000Z",
        "user": {
            "id": "31a3f60b-5519-4958-9964-605673246cad",
            "name": "Robert Francis",
            "email": "robertfrancis@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-24T21:20:29.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-24T21:19:29.000000Z",
            "updated_at": "2025-06-24T21:20:29.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}

```

### 8. Admin Assign Transport Mode To Driver

-   **URL:** `/admin/assign-driver-to-transport-mode`
-   **Method:** `POST`
-   **Request Body:**

| Parameter         | Type   | Required | Description                                |
| ----------------- | ------ | -------- | ------------------------------------------ |
| identifier        | string | Yes      | identifier eg. email,phone,whatsapp_number |
| transport_mode_id | string | Yes      | transport_mode_id                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/assign-driver-to-transport-mode \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver assigned and notified successfully.",
    "data": {
        "transport_mode": {
            "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
            "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "type": "van",
            "manufacturer": "Toyota",
            "model": "Haice",
            "registration_number": "ABC123XYZ",
            "year_of_manufacture": "2022",
            "color": null,
            "passenger_capacity": 7,
            "max_weight_capacity": "500.00",
            "photo_path": null,
            "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
            "created_at": "2025-06-26T21:36:40.000000Z",
            "updated_at": "2025-06-26T23:24:32.000000Z",
            "driver": {
                "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "name": "Robert Francis",
                "email": "robertfrancis@loopfrieght.com",
                "phone": null,
                "whatsapp_number": null,
                "date_of_birth": null,
                "years_of_experience": "4",
                "address": "123 Main Street",
                "status": "active",
                "application_status": "approved",
                "transport_mode": "van",
                "driver_license_number": "ABCD123456",
                "license_expiry_date": "2025-12-31T00:00:00.000000Z",
                "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
                "national_id_number": "1234567890",
                "national_id_image_path": null,
                "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Guaranty trust Bank",
                "account_name": "Paul Okoye",
                "account_number": "0048457869",
                "created_at": "2025-06-26T21:13:49.000000Z",
                "updated_at": "2025-06-26T21:48:01.000000Z"
            }
        }
    }
}
```

### 9. Admin Unassign Transport Mode From Driver

-   **URL:** `/admin/unassign-driver-from-transport-mode`
-   **Method:** `POST`
-   **Request Body:**

| Parameter         | Type   | Required | Description                                |
| ----------------- | ------ | -------- | ------------------------------------------ |
| identifier        | string | Yes      | identifier eg. email,phone,whatsapp_number |
| transport_mode_id | string | Yes      | transport_mode_id                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/unassign-driver-from-transport-mode \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

{
    "success": true,
    "message": "Driver has been unassigned from the transport mode successfully.",
    "data": {
        "transport_mode": {
            "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
            "driver_id": null,
            "type": "van",
            "manufacturer": "Toyota",
            "model": "Haice",
            "registration_number": "ABC123XYZ",
            "year_of_manufacture": "2022",
            "color": null,
            "passenger_capacity": 7,
            "max_weight_capacity": "500.00",
            "photo_path": null,
            "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
            "created_at": "2025-06-26T21:36:40.000000Z",
            "updated_at": "2025-06-26T23:24:11.000000Z"
        },
        "driver": {
            "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "user_id": "31a3f60b-5519-4958-9964-605673246cad",
            "name": "Robert Francis",
            "email": "robertfrancis@loopfrieght.com",
            "phone": null,
            "whatsapp_number": null,
            "date_of_birth": null,
            "years_of_experience": "4",
            "address": "123 Main Street",
            "status": "active",
            "application_status": "approved",
            "transport_mode": "van",
            "driver_license_number": "ABCD123456",
            "license_expiry_date": "2025-12-31T00:00:00.000000Z",
            "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
            "national_id_number": "1234567890",
            "national_id_image_path": null,
            "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Guaranty trust Bank",
            "account_name": "Paul Okoye",
            "account_number": "0048457869",
            "created_at": "2025-06-26T21:13:49.000000Z",
            "updated_at": "2025-06-26T21:48:01.000000Z"
        }
    }
}
```

### 10. Admin Create A User

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/create-user`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description                         |
| --------------- | ------ | -------- | ----------------------------------- |
| name            | string | Yes      | Full Name e.g John Doe              |
| email           | string | Somtimes | Email e.g johndoe@loopfrieght.com   |
| phone           | string | Somtimes | Telephone Number e.g +2347063426636 |
| whatsapp_number | string | Somtimes | Whatsapp Number e.g +2347063426636  |
| password        | string | Yes      | Password                            |

NOTE: YOU MUST PROVIDE EITHER TELEPHONE OR EMAIL, ONE MUST BE PROVIDED

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/register \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "User created successfully. Verification code sent.",
    "data": {
        "user": {
            "name": "John Doe",
            "email": "johndoe@loopfrieght.com",
            "phone": null,
            "whatsapp_number": null,
            "otp_code": "177966",
            "otp_expires_at": "2025-06-22T21:26:20.970239Z",
            "id": "eab9a6b4-7ce2-4451-a30a-136ad5a830fd",
            "updated_at": "2025-06-22T21:16:21.000000Z",
            "created_at": "2025-06-22T21:16:21.000000Z"
        },
        "wallet": {
            "user_id": "eab9a6b4-7ce2-4451-a30a-136ad5a830fd",
            "account_number": "1938280903",
            "bank_name": "LoopFreight Wallet",
            "available_balance": 0,
            "total_balance": 0,
            "currency": "NGN",
            "is_virtual_account": false,
            "provider": null,
            "id": "e4d11ad4-bd1e-4c31-8f42-f3086e2ec951",
            "updated_at": "2025-06-22T21:16:21.000000Z",
            "created_at": "2025-06-22T21:16:21.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiI2ZjhiMmU4ZWYxZWRhZGY3NWU2ZjQ0ODM0N2Y3ZTlhZjkxMzZlZDYzM2EyMWE5MTNlMjI4ZWI4MDdlNmY1NDVmNWQyZTJlMTQ1MmQwNDg2OSIsImlhdCI6MTc1MDYyNjk4NC42MTYyMTMsIm5iZiI6MTc1MDYyNjk4NC42MTYyMiwiZXhwIjoxNzgyMTYyOTg0LjU4NjIyMywic3ViIjoiZWFiOWE2YjQtN2NlMi00NDUxLWEzMGEtMTM2YWQ1YTgzMGZkIiwic2NvcGVzIjpbXX0.pHodwu3cKOM9M7kfNRGv_CH-exORGXJET1iBSDFpJrnFVp3KKKOYbWOp3Oc2jIM4fyRCKY4U7bO4TRf7ClHVLVLJK5TJaI1ug8fam7dGGivM7r-snVQJnC7SGi9A_IiCeNsbYkzv1lxQUo95-UlwYXNgqtvxtbqYsawqnNdveN45MOxH9a6JlelyxycsUBvTECojKKHq8zp2cdazwH7k2u4jJgXdvs3XUuxXIBf88xRNPDX27k6ddHfxTA1eGQgA2mP5LXQaeKbqjg2jm0bsdRdTDfoe5Aj8ua-MCknfIi057KJEpwxLZeIprZzVsJRP6VepWoJSwOZrJhJYE9Dy4mqxqcbk7qBv02EUwl8NgRuLUy3Glk2ZvNMZD-696ou4TURzeItVNBC6z62bYBEidvREzZ08nGM61_QApDd3JiNBu2yfJUCzi_hSoS-Bj-s8T_zyfsAogw1C5U71f4byWMhJr7DMVUj6zAej8ZzV42sFSPyLPcSNdX1kmdgaAOAc8U7l4vUmmgp7-DM4uObgBoadrQ1Ucfh4RCDUXgbmB_voL8MOkwsuQRucFvEFCV-fOGjBjlTquq7sZ-5HTV8RN90E-jmD3WtXu5tFu319zPgKq7JqpLELchUac0O2jyfg93hvpzZ8XOeGxGbHrdrMOcVL_ToAdpjVcwFoKKOPF_E"
        "otp": "268900"
    }
}
```

### 11. Admin View All Trnasport Modes

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/view-list-of-transport-mode`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-list-of-transport-mode \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Transport modes retrieved successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01982c60-1076-72e1-8546-856a62fcd042",
                "driver_id": "01982c60-1067-7020-ac7e-95365591cf42",
                "partner_id": "019827d5-4e81-73b7-b2a8-9308a5cd1be2",
                "type": "van",
                "manufacturer": "Nissan",
                "model": "Nissan-Altima",
                "registration_number": "ABC123FNSAN",
                "year_of_manufacture": "2022",
                "color": "Black",
                "passenger_capacity": 5,
                "max_weight_capacity": "600.00",
                "photo_path": "transport_photos/5ILL9eG6OIzb4K8IAieyYjCMc1CpxED8CuBDxWaQ.jpg",
                "registration_document": "transport_documents/npNkv9hL0VbOAkhzDoyalA6VccityWC4M7UQYxJe.jpg",
                "created_at": "2025-07-21T09:45:49.000000Z",
                "updated_at": "2025-07-21T09:45:49.000000Z",
                "driver": {
                    "id": "01982c60-1067-7020-ac7e-95365591cf42",
                    "user_id": "3689865c-b501-4a2b-857e-6ed6dbc286cd",
                    "name": "Heavy Driver",
                    "email": "heavy@driver.com",
                    "phone": "+2349022337755",
                    "whatsapp_number": "+2349022337755",
                    "date_of_birth": "1982-01-23",
                    "years_of_experience": "8",
                    "address": "Ikeja, Lagos",
                    "status": "active",
                    "application_status": "approved",
                    "transport_mode": "van",
                    "driver_license_number": "DL1234567AHVY",
                    "license_expiry_date": "2026-12-29T00:00:00.000000Z",
                    "license_image_path": "licenses/prHcepMWpuXtfMyILRy7JdjOFkEUHTL1t7zw3IdZ.jpg",
                    "national_id_number": "123456789HVY",
                    "national_id_image_path": "national_ids/dYZg7YE28VYcaBcCDODiNrerGXFUwSh1EzRkhohX.jpg",
                    "profile_photo": "profile_photos/TMXDGzXGizWSIcnuzdO50yjEJ89IfseuKuXiKIuZ.jpg",
                    "latitude": null,
                    "longitude": null,
                    "bank_name": "Shanono Bank",
                    "account_name": "Heavy Driver",
                    "account_number": "0123456711",
                    "created_at": "2025-07-21T09:45:49.000000Z",
                    "updated_at": "2025-07-21T09:48:53.000000Z",
                    "gender": "male",
                    "next_of_kin_name": "Jenifer Heavy",
                    "next_of_kin_phone": "+2348033445522"
                }
            },
            {
                "id": "019827d5-515d-7127-b8e8-88f020cc41d1",
                "driver_id": "019827d5-514b-70e7-b1c0-a5f5475f08ea",
                "partner_id": "019827d5-4e81-73b7-b2a8-9308a5cd1be2",
                "type": "van",
                "manufacturer": "Mazda",
                "model": "Mazda-CX-5",
                "registration_number": "MAZC123VXMK",
                "year_of_manufacture": "2024",
                "color": "BlUE",
                "passenger_capacity": 7,
                "max_weight_capacity": "700.00",
                "photo_path": "transport_photos/Tq1fTxQQkm7M0z4Dc9Lzmleqg1yOrwIxHHG2yAle.jpg",
                "registration_document": "transport_documents/h523NUuAYsmHHp2NA8NPl6hwjuWPbN7etz7NjZWI.jpg",
                "created_at": "2025-07-20T12:35:48.000000Z",
                "updated_at": "2025-07-20T12:35:48.000000Z",
                "driver": {
                    "id": "019827d5-514b-70e7-b1c0-a5f5475f08ea",
                    "user_id": "5d1ecd27-b613-48ac-8b2f-3a2cf7efb5c2",
                    "name": "Kenny Driver",
                    "email": "kenny@driver.com",
                    "phone": "+2347011334445",
                    "whatsapp_number": "+2347011334445",
                    "date_of_birth": "1987-01-23",
                    "years_of_experience": "7",
                    "address": "ikeja,Lagos",
                    "status": "active",
                    "application_status": "approved",
                    "transport_mode": "van",
                    "driver_license_number": "DL123456ATMDZ",
                    "license_expiry_date": "2026-12-23T00:00:00.000000Z",
                    "license_image_path": "licenses/1ajMNwPHCiA0TXHFhIcJSV0ejcnuJ4GjPVkFRRsI.jpg",
                    "national_id_number": "123456789ATMZD",
                    "national_id_image_path": "national_ids/I4l2w2H2nn81dUts137Trfopvub7t3C7POmLnUvm.jpg",
                    "profile_photo": "profile_photos/esumfqVCwrg9ibh0KlWdzexdv9uUrJsEtbPF1Paj.jpg",
                    "latitude": null,
                    "longitude": null,
                    "bank_name": "Shanono Bank",
                    "account_name": "Kenny Driver",
                    "account_number": "0192456777",
                    "created_at": "2025-07-20T12:35:48.000000Z",
                    "updated_at": "2025-07-20T12:37:20.000000Z",
                    "gender": "male",
                    "next_of_kin_name": "Agata Kenny",
                    "next_of_kin_phone": "+2349073445567"
                }
            },
            {
                "id": "01981d06-68a0-72a8-b12f-ddcaa6be70c8",
                "driver_id": "01981d06-688e-7299-9e45-ef712c852b01",
                "partner_id": "01981d06-6581-7039-b8cd-a268a8ac86f7",
                "type": "van",
                "manufacturer": "Tata Motors",
                "model": "TATAMV3459",
                "registration_number": "TATAC123VXMK",
                "year_of_manufacture": "2023",
                "color": "Black",
                "passenger_capacity": 6,
                "max_weight_capacity": "650.00",
                "photo_path": "transport_photos/Z932dornV9lOM6YmuFiwisGtnIu2cneMVfmxxz90.jpg",
                "registration_document": "transport_documents/isjTDNBGWyusHHoh5nyCGLI7dbf6f7iqdIAbA8s0.jpg",
                "created_at": "2025-07-18T10:13:36.000000Z",
                "updated_at": "2025-07-18T10:13:36.000000Z",
                "driver": {
                    "id": "01981d06-688e-7299-9e45-ef712c852b01",
                    "user_id": "44f26bbc-9af1-4cd6-aca7-71c3931c0ac1",
                    "name": "Abu Abu",
                    "email": "abuabu@driver.com",
                    "phone": "+2347011334434",
                    "whatsapp_number": "+2347011334434",
                    "date_of_birth": "1987-01-19",
                    "years_of_experience": "9",
                    "address": "Lekki,Lagos",
                    "status": "inactive",
                    "application_status": "review",
                    "transport_mode": "van",
                    "driver_license_number": "DL123456ATATJ",
                    "license_expiry_date": "2026-12-18T00:00:00.000000Z",
                    "license_image_path": "licenses/gOhpkYhaNyTaZrR9ztbzVZ8kjoZgca5RYcx57mSP.jpg",
                    "national_id_number": "123456789ATATK",
                    "national_id_image_path": "national_ids/mUPnILiTbYMVidi2666UsFq69M95mbfWMX7Xse5A.jpg",
                    "profile_photo": "profile_photos/bw9w4rhCucOp4U4lroTSHrekXCZ5W49wCdRxPUJw.jpg",
                    "latitude": null,
                    "longitude": null,
                    "bank_name": "Shanono Bank",
                    "account_name": "Abraham Abu",
                    "account_number": "0192456789",
                    "created_at": "2025-07-18T10:13:36.000000Z",
                    "updated_at": "2025-07-18T10:13:36.000000Z",
                    "gender": "male",
                    "next_of_kin_name": "Zainab Abu",
                    "next_of_kin_phone": "+2349073445599"
                }
            },
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=1",
        "from": 1,
        "last_page": 3,
        "last_page_url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=3",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=3",
                "label": "3",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/admin/view-list-of-transport-mode?page=2",
        "path": "http://localhost:8000/api/admin/view-list-of-transport-mode",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 25
    }
}

```

### 12. Admin Add Driver

NOTE:: YOU MUST LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/driver-application`
-   **Method:** `POST`
-   **Request Body:**

| Parameter             | Type    | Required | Description                                               |
| --------------------- | ------- | -------- | --------------------------------------------------------- |
| identifier            | string  | Yes      | email,phone or whatsapp_number                            |
| address               | string  | Yes      | residential address of the driver                         |
| gender                | string  | Yes      | male,female or others                                     |
| transport_mode        | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| driver_license_number | string  | Yes      | Driver License Number                                     |
| license_expiry_date   | date    | Yes      | License expiry date (must be 4+ months ahead if provided) |
| license_image         | file    | Yes      | Image of driver's license (jpeg, png, jpg)                |
| profile_photo         | file    | Yes      | Passport photo of the driver (jpeg, png, jpg)             |
| national_id_image     | file    | Yes      | National ID image (jpeg, png, jpg)                        |
| national_id_number    | string  | Yes      | National ID Number                                        |
| account_number        | string  | Yes      | Account Number For Payment                                |
| account_name          | string  | Yes      | Account Name For Payment                                  |
| bank_name             | string  | Yes      | Driver's Bank Name                                        |
| date_of_birth         | date    | Yes      | Date Of Birth eg. 1990-06-15                              |
| years_of_experience   | integer | Yes      | Number of years of driving experience                     |
| latitude              | float   | No       | Current Latitude                                          |
| longitude             | float   | No       | Current Longitude                                         |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/driver-application \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE IF ALREADY APPLIED FOR A PARTICULAR USER
{
    "status": false,
    "message": "This user has already submitted a driver application."
}


## SAMPLE RESPONSE FOR ADMIN APPLYING ON BEHALF OF A DRIVER
{
    "success": true,
    "message": "Driver application submitted successfully",
    "data": {
        "user_id": "60b372ed-60e5-431c-80da-9bbae178df13",
        "name": "Walter King",
        "gender": "Male",
        "email": "walterking@loopfreight.com",
        "phone": null,
        "whatsapp_number": null,
        "address": "Maitama Abuja Nigeria",
        "transport_mode": "bike",
        "status": "inactive",
        "driver_license_number": "XYZ123456",
        "license_expiry_date": "2025-11-04T00:00:00.000000Z",
        "license_image_path": "https://loopfreight.xyz//storage/driver_ids/hoWlWiKn62VIZUaW24ux5Pe9ctq89OcDggsRUTDP.jpg",
        "national_id_number": "NG9945RTYH",
        "national_id_image_path": "https://loopfreight.xyz//storage/driver_ids/DC6X4lbDFOXO2yVrPOK6GIq3AIAMlOlE1Z0AOGOy.jpg",
        "profile_photo": "https://loopfreight.xyz//storage/driver_profiles/KgU9Ktudbt7PJ1ZMZA54nEZKR1gr51w0bwOdvPcB.jpg",
        "latitude": null,
        "longitude": null,
        "bank_name": "Shanono Bank",
        "account_name": "Walter King",
        "account_number": "0091273845",
        "date_of_birth": "1990-02-26",
        "years_of_experience": "8",
        "id": "0197b74d-22a6-7255-832f-ba1b61bb8d65",
        "updated_at": "2025-06-28T16:09:35.000000Z",
        "created_at": "2025-06-28T16:09:35.000000Z"
    }
}

```

### 13. Admin View All Drivers

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/view-list-of-drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-list-of-drivers \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver list fetched successfully",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01982c60-1067-7020-ac7e-95365591cf42",
                "user_id": "3689865c-b501-4a2b-857e-6ed6dbc286cd",
                "name": "Heavy Driver",
                "email": "heavy@driver.com",
                "phone": "+2349022337755",
                "whatsapp_number": "+2349022337755",
                "date_of_birth": "1982-01-23",
                "years_of_experience": "8",
                "address": "Ikeja, Lagos",
                "status": "active",
                "application_status": "approved",
                "transport_mode": "van",
                "driver_license_number": "DL1234567AHVY",
                "license_expiry_date": "2026-12-29T00:00:00.000000Z",
                "license_image_path": "https://loopfreight.xyz//storage/licenses/prHcepMWpuXtfMyILRy7JdjOFkEUHTL1t7zw3IdZ.jpg",
                "national_id_number": "123456789HVY",
                "national_id_image_path": "https://loopfreight.xyz//storage/national_ids/dYZg7YE28VYcaBcCDODiNrerGXFUwSh1EzRkhohX.jpg",
                "profile_photo": "https://loopfreight.xyz//storage/profile_photos/TMXDGzXGizWSIcnuzdO50yjEJ89IfseuKuXiKIuZ.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Shanono Bank",
                "account_name": "Heavy Driver",
                "account_number": "0123456711",
                "created_at": "2025-07-21T09:45:49.000000Z",
                "updated_at": "2025-07-21T09:48:53.000000Z",
                "gender": "male",
                "next_of_kin_name": "Jenifer Heavy",
                "next_of_kin_phone": "+2348033445522"
            },
            {
                "id": "019827d5-514b-70e7-b1c0-a5f5475f08ea",
                "user_id": "5d1ecd27-b613-48ac-8b2f-3a2cf7efb5c2",
                "name": "Kenny Driver",
                "email": "kenny@driver.com",
                "phone": "+2347011334445",
                "whatsapp_number": "+2347011334445",
                "date_of_birth": "1987-01-23",
                "years_of_experience": "7",
                "address": "ikeja,Lagos",
                "status": "active",
                "application_status": "approved",
                "transport_mode": "van",
                "driver_license_number": "DL123456ATMDZ",
                "license_expiry_date": "2026-12-23T00:00:00.000000Z",
                "license_image_path": "https://loopfreight.xyz//storage/licenses/1ajMNwPHCiA0TXHFhIcJSV0ejcnuJ4GjPVkFRRsI.jpg",
                "national_id_number": "123456789ATMZD",
                "national_id_image_path": "https://loopfreight.xyz//storage/national_ids/I4l2w2H2nn81dUts137Trfopvub7t3C7POmLnUvm.jpg",
                "profile_photo": "https://loopfreight.xyz//storage/profile_photos/esumfqVCwrg9ibh0KlWdzexdv9uUrJsEtbPF1Paj.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Shanono Bank",
                "account_name": "Kenny Driver",
                "account_number": "0192456777",
                "created_at": "2025-07-20T12:35:48.000000Z",
                "updated_at": "2025-07-20T12:37:20.000000Z",
                "gender": "male",
                "next_of_kin_name": "Agata Kenny",
                "next_of_kin_phone": "+2349073445567"
            },
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-list-of-drivers?page=1",
        "from": 1,
        "last_page": 2,
        "last_page_url": "http://localhost:8000/api/admin/view-list-of-drivers?page=2",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-drivers?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-drivers?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-drivers?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/admin/view-list-of-drivers?page=2",
        "path": "http://localhost:8000/api/admin/view-list-of-drivers",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 19
    }
}
```

### 14. Admin Book Delivery

-   **URL:** `/admin/book-delivery`
-   **Method:** `POST`
-   **Request Body:**

| Parameter              | Type   | Required    | Description                                                 |
| ---------------------- | ------ | ----------- | ----------------------------------------------------------- |
| pickup_location        | string | Yes         | Address where the package will be picked up                 |
| dropoff_location       | string | Yes         | Address where the package will be delivered                 |
| mode_of_transportation | string | Yes         | Mode of transport (e.g., `bike`, `car`, `van`)              |
| delivery_type          | string | Yes         | Type of delivery (e.g., `standard`, `express`)              |
| package_description    | string | Yes         | Description of the package contents                         |
| package_weight         | number | Yes         | Weight of the package in kilograms                          |
| delivery_date          | date   | Yes         | Date of the delivery in format `YYYY-MM-DD`                 |
| delivery_time          | string | Yes         | Time of the delivery in 24-hour format `HH:MM`              |
| receiver_name          | string | Yes         | Full name of the package receiver                           |
| receiver_phone         | string | Yes         | Phone number of the package receiver (include country code) |
| sender_name            | string | Yes         | Full name of the package sender                             |
| sender_phone           | string | Yes         | Phone number of the package sender (include country code)   |
| package_type           | string | Yes         | Type of package (e.g., `food`, `electronics`, `others`)     |
| other_package_type     | string | Conditional | Description when `package_type` is `others`                 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/book-delivery \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery created. Proceed to payment.",
    "data": {
        "id": "01979bb4-5b88-71c8-ab00-fdf4e9a8f61e",
        "customer_id": "4982d42d-1598-41e1-8ad6-f5a9cc0194ec",
        "receiver_name": "John Doe",
        "receiver_phone": "+23400-0000-0000",
        "sender_name": "Jane Doe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Building Materials",
        "pickup_location": "Ebonyi, Nigeria",
        "dropoff_location": "Ondo, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Breakable and friagile glasses,Please Handl with care",
        "package_weight": 45.5,
        "delivery_date": "2025-06-28",
        "delivery_time": "14:30",
        "tracking_number": null,
        "subtotal": "10000.00",
        "tax": "750.00",
        "total_price": "10750.00",
        "estimated_days": 3,
        "status": "pending_payment",
        "created_at": "2025-06-23T07:32:57.000000Z",
        "updated_at": "2025-06-23T07:32:57.000000Z"
    }
}
```

### 15. Admin Update Booking

NOTE: THIS IS TO UPDATE A PARTICULAR DELIVERY AND ONLY WHEN THE DELIVERY STATUS IS STILL ON PENDING_PAYMENT
{delivery} -> INDICATES THE DELIVERY ID

-   **URL:** `/admin/update-booking/{delivery}`
-   **Method:** `POST`
-   **Request Body:**

| Parameter              | Type   | Required    | Description                                                 |
| ---------------------- | ------ | ----------- | ----------------------------------------------------------- |
| pickup_location        | string | Yes         | Address where the package will be picked up                 |
| dropoff_location       | string | Yes         | Address where the package will be delivered                 |
| mode_of_transportation | string | Yes         | Mode of transport (e.g., `bike`, `car`, `van`)              |
| delivery_type          | string | Yes         | Type of delivery (e.g., `standard`, `express`)              |
| package_description    | string | Yes         | Description of the package contents                         |
| package_weight         | number | Yes         | Weight of the package in kilograms                          |
| delivery_date          | date   | Yes         | Date of the delivery in format `YYYY-MM-DD`                 |
| delivery_time          | string | Yes         | Time of the delivery in 24-hour format `HH:MM`              |
| receiver_name          | string | Yes         | Full name of the package receiver                           |
| receiver_phone         | string | Yes         | Phone number of the package receiver (include country code) |
| sender_name            | string | Yes         | Full name of the package sender                             |
| sender_phone           | string | Yes         | Phone number of the package sender (include country code)   |
| package_type           | string | Yes         | Type of package (e.g., `food`, `electronics`, `others`)     |
| other_package_type     | string | Conditional | Description when `package_type` is `others`                 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/update-booking/{delivery} \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery updated successfully.",
    "data": {
        "id": "01979bc5-21d3-70b8-80bb-a21fc8b957ff",
        "customer_id": "585e32ef-64ab-4846-8215-da01fb7b654b",
        "receiver_name": "Jane Doe",
        "receiver_phone": "+2348012349999",
        "sender_name": "John Doe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Building Materials",
        "pickup_location": "Ebonyi, Nigeria",
        "dropoff_location": "Ondo, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Breakable and friagile glasses,Please Handl with care",
        "package_weight": 45.5,
        "delivery_date": "2025-06-28",
        "delivery_time": "14:30",
        "tracking_number": null,
        "subtotal": "0.00",
        "tax": "0.00",
        "total_price": "0.00",
        "estimated_days": 3,
        "status": "pending_payment",
        "created_at": "2025-06-23T07:51:17.000000Z",
        "updated_at": "2025-06-23T07:53:59.000000Z"
    }
}
```

### 16. Admin Track Delivery

-   **URL:** `/admin/track-delivery`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description     |
| --------------- | ------ | -------- | --------------- |
| tracking_number | string | Yes      | Tracking Number |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/track-delivery \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery details retrieved successfully.",
    "data": {
        "id": "0197aea7-5adb-7123-9c40-0874ffa008cf",
        "api_client_id": null,
        "customer_name": null,
        "customer_id": "54afc2c5-bd02-4884-902f-9adc96b5fec6",
        "receiver_name": "King Kay",
        "receiver_phone": "+2347031011573",
        "sender_name": "Richard Mofe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Vegtables and Fruits",
        "pickup_location": "Accra, Ghana",
        "pickup_latitude": null,
        "pickup_longitude": null,
        "dropoff_location": "Lagos, Nigeria",
        "dropoff_latitude": null,
        "dropoff_longitude": null,
        "distance_km": null,
        "duration_minutes": null,
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Perishable Goods,Please Handle with care",
        "package_weight": 45.5,
        "delivery_date": "2025-07-20",
        "delivery_time": "14:30",
        "tracking_number": "LPF-20250626-685DDD96265CC",
        "subtotal": "68928.00",
        "tax": "24124.80",
        "total_price": "93052.80",
        "estimated_days": 10,
        "status": "in_transit",
        "created_at": "2025-06-26T23:51:32.000000Z",
        "updated_at": "2025-06-27T01:08:19.000000Z",
        "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
        "driver_assigned_at": null,
        "transport_mode_id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
        "partner_id": null,
        "investor_id": null,
        "customer_email": null,
        "customer_phone": null,
        "customer_whatsapp_number": null,
        "external_reference": null,
        "source_channel": null,
        "external_customer_ref": null,
        "driver_location": {
            "id": "01992a3f-0888-7035-8824-450aa3e53557",
            "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "delivery_id": null,
            "latitude": "6.5841200",
            "longitude": "3.9833600",
            "created_at": "2025-09-08T16:53:18.000000Z",
            "updated_at": "2025-09-08T16:53:18.000000Z"
        },
        "driver_location_history": [
            {
                "id": "01992a3f-0888-7035-8824-450aa3e53557",
                "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                "delivery_id": null,
                "latitude": "6.5841200",
                "longitude": "3.9833600",
                "created_at": "2025-09-08T16:53:18.000000Z",
                "updated_at": "2025-09-08T16:53:18.000000Z"
            }
        ],
        "customer": {
            "id": "54afc2c5-bd02-4884-902f-9adc96b5fec6",
            "name": "Richard Mofe",
            "email": "richardmofe@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-26T23:48:31.000000Z",
            "phone_verified_at": null,
            "bank_name": null,
            "account_name": null,
            "account_number": null,
            "created_at": "2025-06-26T23:47:52.000000Z",
            "updated_at": "2025-06-26T23:48:31.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null,
            "has_updated_name_once": 0
        },
        "payment": {
            "id": "b5772b32-7e64-4f83-9c41-14f555b8fb3d",
            "delivery_id": "0197aea7-5adb-7123-9c40-0874ffa008cf",
            "user_id": "54afc2c5-bd02-4884-902f-9adc96b5fec6",
            "api_client_id": null,
            "status": "paid",
            "reference": "MOCK-5B6VWRZM",
            "amount": "93052.80",
            "currency": "NGN",
            "gateway": "App\\Services\\Payments\\MockPaymentService",
            "callback_url": null,
            "meta": null,
            "created_at": "2025-06-26T23:51:32.000000Z",
            "updated_at": "2025-06-26T23:53:58.000000Z"
        },
        "driver": {
            "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "user_id": "31a3f60b-5519-4958-9964-605673246cad",
            "name": "Robert Francis",
            "email": "robertfrancis@loopfrieght.com",
            "phone": null,
            "whatsapp_number": null,
            "date_of_birth": null,
            "years_of_experience": "4",
            "address": "123 Main Street",
            "status": "unavailable",
            "application_status": "approved",
            "transport_mode": "van",
            "driver_license_number": "ABCD123456",
            "license_expiry_date": "2025-12-31T00:00:00.000000Z",
            "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
            "national_id_number": "1234567890",
            "national_id_image_path": null,
            "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Guaranty trust Bank",
            "account_name": "Paul Okoye",
            "account_number": "0048457869",
            "created_at": "2025-06-26T21:13:49.000000Z",
            "updated_at": "2025-06-26T23:53:58.000000Z",
            "gender": "male",
            "next_of_kin_name": "",
            "next_of_kin_phone": null,
            "license_image_url": "https://api.loopfreight.xyz/storage/driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
            "national_id_image_url": null,
            "profile_photo_url": "https://api.loopfreight.xyz/storage/driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg"
        },
        "transport_mode": {
            "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
            "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
            "partner_id": null,
            "type": "van",
            "manufacturer": "Toyota",
            "model": "Haice",
            "registration_number": "ABC123XYZ",
            "year_of_manufacture": "2022",
            "color": "white",
            "passenger_capacity": 7,
            "max_weight_capacity": "500.00",
            "photo_path": null,
            "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
            "created_at": "2025-06-26T21:36:40.000000Z",
            "updated_at": "2025-06-26T23:24:32.000000Z"
        }
    }
}
```

### 17. Admin Assign Delivery To Driver

-   **URL:** `/admin/assign-delivery-to-driver`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type   | Required | Description                                                    |
| --------------- | ------ | -------- | -------------------------------------------------------------- |
| tracking_number | string | Yes      | Tracking Number                                                |
| identifier      | string | Yes      | Identifier of the driver either email,phone or whatsapp_number |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/assign-delivery-to-driver \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN DELIVERY IS ALREADY IN TRANSIT
{
    "success": false,
    "type": null,
    "message": "Cannot assign driver. Delivery status is currently 'in_transit'."
}

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver assigned to delivery successfully.",
    "data": {
        "id": "0197ba0a-72fb-72bd-a78e-7499f1244661",
        "customer_id": "b7a241c8-b777-4755-a664-e051d6c32fd8",
        "receiver_name": "Grant Iwu",
        "receiver_phone": "+2349031011000",
        "sender_name": "Miller Baker",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Vegtables and Fruits",
        "pickup_location": "Kanu, Nigeria",
        "dropoff_location": "Ogun State, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Perishable Goods,Please Handle with care",
        "package_weight": 45.5,
        "delivery_date": "2025-07-20",
        "delivery_time": "14:30",
        "tracking_number": "LPF-20250629-6860C7A5BFA80",
        "subtotal": "135046.50",
        "tax": "10128.49",
        "total_price": "145174.99",
        "estimated_days": 3,
        "status": "booked",
        "created_at": "2025-06-29T04:55:36.000000Z",
        "updated_at": "2025-06-29T05:50:19.000000Z",
        "driver_id": "0197b70d-48b9-718b-8424-68742af67eba",
        "transport_mode_id": null,
        "customer": {
            "id": "b7a241c8-b777-4755-a664-e051d6c32fd8",
            "name": "Miller Baker",
            "email": "millerbaker@loopfrieght.com",
            "phone": null,
            "email_verified_at": "2025-06-29T04:52:08.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-06-29T04:51:20.000000Z",
            "updated_at": "2025-06-29T04:52:08.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        },
        "driver": {
            "id": "0197b188-c7e0-7256-9f55-b6aeeb488d5f",
            "user_id": "8aef475d-4c92-4730-8b2b-2737efd6fe51",
            "name": "James Abraham",
            "email": "jameabraham@loopfrieght.com",
            "phone": null,
            "whatsapp_number": null,
            "date_of_birth": null,
            "years_of_experience": "6",
            "address": "123 Festac",
            "status": "unavailable",
            "application_status": "approved",
            "transport_mode": "van",
            "driver_license_number": "ABCD12236HDJKD",
            "license_expiry_date": "2025-12-12T00:00:00.000000Z",
            "license_image_path": "driver_ids/o5lIq2MIkW6EkOjvNAnjzebd7K22M6pexpN8QuzW.jpg",
            "national_id_number": "1234567345",
            "national_id_image_path": null,
            "profile_photo": "driver_profiles/24qwIsxaM1FRhJaKMQtEKeVUZjMPzhEttIQtKuZe.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Shanono Bank",
            "account_name": "Jame Abraham",
            "account_number": "0048457834",
            "created_at": "2025-06-27T13:17:00.000000Z",
            "updated_at": "2025-06-29T05:49:03.000000Z",
            "gender": null
        }
    }
}

```

### 18. Admin Create And Update Transport Pricing

-   **URL:** `/admin/transport-pricing`
-   **Method:** `POST`
-   **Request Body:**

| Parameter    | Type   | Required | Description                           |
| ------------ | ------ | -------- | ------------------------------------- |
| mode         | string | Yes      | Transport Mode,bike,van,bus,air e.t.c |
| price_per_km | string | Decimal  | Price Per Km e.g #1000.00             |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/transport-pricing \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Pricing created and updated.",
    "data": null
}

```

### 19. Admin View List Of Transport Pricing

-   **URL:** `/admin/transport-pricing`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/transport-pricing \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Pricing fetched successfully.",
    "data": [
        {
            "id": 1,
            "mode": "bike",
            "price_per_km": "1500.00",
            "created_at": null,
            "updated_at": "2025-07-01T14:01:50.000000Z"
        },
        {
            "id": 2,
            "mode": "van",
            "price_per_km": "150.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 3,
            "mode": "truck",
            "price_per_km": "200.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 4,
            "mode": "air",
            "price_per_km": "500.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 5,
            "mode": "boat",
            "price_per_km": "180.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 6,
            "mode": "ship",
            "price_per_km": "300.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 7,
            "mode": "bus",
            "price_per_km": "120.00",
            "created_at": null,
            "updated_at": null
        },
        {
            "id": 8,
            "mode": "others",
            "price_per_km": "250.00",
            "created_at": null,
            "updated_at": null
        }
    ]
}

```

### 20. Admin Delete A Particular Transport Pricing

-   **URL:** `/admin/transport-pricing/transport-pricing-id`
-   **Method:** `DELETE`
-   **Request Body:**

#### NO PARAMETER

-   **Sample Request:**

```bash
curl -X DELETE http://127.0.0.1:8000/api/admin/transport-pricing/transport-pricing-id \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Pricing deleted successfully.",
    "data": null
}

```

### 21. Admin Create Commissions

-   **URL:** `/admin/create-commission`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type    | Required | Description                                                        |
| ----------- | ------- | -------- | ------------------------------------------------------------------ |
| commissions | array   | Yes      | Array of commission role-percentage mappings                       |
| role        | string  | Yes      | Role name (`driver`, `partner`, `investor`, `platform`)            |
| percentage  | decimal | Yes      | Commission percentage assigned to the corresponding role (e.g. 25) |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/create-commission \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Commission settings updated successfully.",
    "data": [
        {
            "id": 1,
            "role": "driver",
            "percentage": "10.00",
            "created_at": "2025-07-01T14:39:48.000000Z",
            "updated_at": "2025-07-01T14:43:29.000000Z"
        },
        {
            "id": 2,
            "role": "partner",
            "percentage": "15.00",
            "created_at": "2025-07-01T14:39:48.000000Z",
            "updated_at": "2025-07-01T14:43:29.000000Z"
        },
        {
            "id": 3,
            "role": "investor",
            "percentage": "25.00",
            "created_at": "2025-07-01T14:39:48.000000Z",
            "updated_at": "2025-07-01T14:43:29.000000Z"
        },
        {
            "id": 4,
            "role": "platform",
            "percentage": "50.00",
            "created_at": "2025-07-01T14:43:29.000000Z",
            "updated_at": "2025-07-01T14:43:29.000000Z"
        }
    ]
}

```

### 22. Admin View All Deliveries

-   **URL:** `/admin/view-all-deliveries`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-all-deliveries \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "All deliveries fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0198834d-cc46-737e-924b-e798a0c1b9f1",
                "customer_id": "0eb6adf5-4c2b-4b38-a21c-76125bccbb11",
                "receiver_name": "Ziora Amadi",
                "receiver_phone": "+2349012014599",
                "sender_name": "Chibueze Honest",
                "sender_phone": null,
                "package_type": "others",
                "other_package_type": "Vegtables and Fruits",
                "pickup_location": "Daura Kastina, Nigeria",
                "dropoff_location": "Benue, Nigeria",
                "mode_of_transportation": "van",
                "delivery_type": "standard",
                "package_description": "Perishable Goods,Please Handle with care",
                "package_weight": 75.5,
                "delivery_date": "2025-07-24",
                "delivery_time": "14:30",
                "tracking_number": "LPF-20250807-68944DF80F898",
                "subtotal": "10000.00",
                "tax": "750.00",
                "total_price": "10750.00",
                "estimated_days": 3,
                "status": "completed",
                "created_at": "2025-08-07T06:52:50.000000Z",
                "updated_at": "2025-08-07T07:13:08.000000Z",
                "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
                "transport_mode_id": "01980cf2-99e6-7019-be69-8fc9005a83e5",
                "partner_id": null,
                "investor_id": null,
                "customer": {
                    "id": "0eb6adf5-4c2b-4b38-a21c-76125bccbb11",
                    "name": "Chibueze Honest",
                    "email": "chibuhonest@example.com",
                    "phone": null,
                    "email_verified_at": "2025-08-07T06:50:54.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-08-07T06:49:58.000000Z",
                    "updated_at": "2025-08-07T06:50:54.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "payment": {
                    "id": "baff10d6-d645-4911-adc3-22648484e3f0",
                    "delivery_id": "0198834d-cc46-737e-924b-e798a0c1b9f1",
                    "user_id": "0eb6adf5-4c2b-4b38-a21c-76125bccbb11",
                    "status": "paid",
                    "reference": "MOCK-8T6APINX",
                    "amount": "10750.00",
                    "gateway": "App\\Services\\Payments\\MockPaymentService",
                    "created_at": "2025-08-07T06:52:50.000000Z",
                    "updated_at": "2025-08-07T06:56:14.000000Z"
                }
            },
            {
                "id": "019859ac-5516-71b2-af9b-47427e87d80a",
                "customer_id": "38aea052-344f-4538-b488-f862a9bf7c94",
                "receiver_name": "Aliyu Musa",
                "receiver_phone": "+2347082014599",
                "sender_name": "Isreal One",
                "sender_phone": null,
                "package_type": "others",
                "other_package_type": "Vegtables and Fruits",
                "pickup_location": "Daura Kastina, Nigeria",
                "dropoff_location": "Benue, Nigeria",
                "mode_of_transportation": "van",
                "delivery_type": "standard",
                "package_description": "Perishable Goods,Please Handle with care",
                "package_weight": 75.5,
                "delivery_date": "2025-07-24",
                "delivery_time": "14:30",
                "tracking_number": "LPF-20250730-6889A5915FA44",
                "subtotal": "844830.00",
                "tax": "63362.25",
                "total_price": "908192.25",
                "estimated_days": 3,
                "status": "booked",
                "created_at": "2025-07-30T04:52:02.000000Z",
                "updated_at": "2025-07-30T04:54:41.000000Z",
                "driver_id": "0198046a-a7c0-70bc-81ea-b5c58251f49b",
                "transport_mode_id": "0198046a-a7d1-731e-9dea-cfcbf4d7ec4d",
                "partner_id": null,
                "investor_id": null,
                "customer": {
                    "id": "38aea052-344f-4538-b488-f862a9bf7c94",
                    "name": "Isreal One",
                    "email": "isrealone@example.com",
                    "phone": null,
                    "email_verified_at": "2025-07-30T04:50:42.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-30T04:49:32.000000Z",
                    "updated_at": "2025-07-30T04:50:42.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "payment": {
                    "id": "3f168918-07ba-41e1-9ed3-c02955c2478f",
                    "delivery_id": "019859ac-5516-71b2-af9b-47427e87d80a",
                    "user_id": "38aea052-344f-4538-b488-f862a9bf7c94",
                    "status": "paid",
                    "reference": "MOCK-ERNZOAD9",
                    "amount": "908192.25",
                    "gateway": "App\\Services\\Payments\\MockPaymentService",
                    "created_at": "2025-07-30T04:52:03.000000Z",
                    "updated_at": "2025-07-30T04:54:51.000000Z"
                }
            },
           ],
        "first_page_url": "http://localhost:8000/api/admin/view-all-deliveries?page=1",
        "from": 1,
        "last_page": 5,
        "last_page_url": "http://localhost:8000/api/admin/view-all-deliveries?page=5",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=3",
                "label": "3",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=4",
                "label": "4",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=5",
                "label": "5",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-deliveries?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/admin/view-all-deliveries?page=2",
        "path": "http://localhost:8000/api/admin/view-all-deliveries",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 47
    }
}

```

### 23. Admin_Edit_Role_With_Permissions

NOTE: ONLY AN DMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/admin/edit-role`
-   **Method:** `PUT`
-   **Request Body:**

| Parameter   | Type   | Required | Description                        |
| ----------- | ------ | -------- | ---------------------------------- |
| role        | string | Yes      | Name of the role to be assigned    |
| permissions | array  | Yes      | List of permission names to assign |

-   **Sample Request:**

```bash
curl -X PUT http://127.0.0.1:8000/api/admin/edit-role\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Role updated successfully",
    "data": {
        "role": "manager",
        "permissions": [
            "view-all-fleets",
            "assign-driver",
            "assign-mode-of-Transport",
            "pay-staff"
        ]
    }
}

```

### 24. Admin Notifications

-   **URL:** `/admin/notifications`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/notifications \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Admin notifications fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "6e9a1841-11f3-4975-a786-118afe78caf6",
                "type": "App\\Notifications\\Admin\\NewDriverApplicationNotification",
                "notifiable_id": "fb9001cc-0641-4521-bc53-73048726ce97",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "New Driver Application",
                    "message": "Kenny Driver has submitted a new driver application.",
                    "driver_id": "019827d5-514b-70e7-b1c0-a5f5475f08ea"
                },
                "read_at": null,
                "created_at": "2025-07-20T12:35:48.000000Z",
                "updated_at": "2025-07-20T12:35:48.000000Z"
            },
            {
                "id": "3e14fe37-8999-4061-ad9c-1a839985fad3",
                "type": "App\\Notifications\\Admin\\NewPartnerApplicationNotification",
                "notifiable_id": "fb9001cc-0641-4521-bc53-73048726ce97",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "New Partner Application",
                    "message": " has submitted a new partner application.",
                    "partner_id": "019827d5-4e81-73b7-b2a8-9308a5cd1be2"
                },
                "read_at": null,
                "created_at": "2025-07-20T12:35:48.000000Z",
                "updated_at": "2025-07-20T12:35:48.000000Z"
            },
            {
                "id": "255df32a-21a4-47c2-bace-e7e5fd927528",
                "type": "App\\Notifications\\Admin\\NewPartnerApplicationNotification",
                "notifiable_id": "fb9001cc-0641-4521-bc53-73048726ce97",
                "notifiable_type": "App\\Models\\User",
                "data": {
                    "title": "New Partner Application",
                    "message": " has submitted a new partner application.",
                    "partner_id": "01982799-bd24-7319-a356-14b67b5c07e8"
                },
                "read_at": null,
                "created_at": "2025-07-20T11:30:44.000000Z",
                "updated_at": "2025-07-20T11:30:44.000000Z"
            },
            ],
        "first_page_url": "http://localhost:8000/api/admin/notifications?page=1",
        "from": 1,
        "last_page": 5,
        "last_page_url": "http://localhost:8000/api/admin/notifications?page=5",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=3",
                "label": "3",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=4",
                "label": "4",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=5",
                "label": "5",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/notifications?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/admin/notifications?page=2",
        "path": "http://localhost:8000/api/admin/notifications",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 47
    }
}
```

### 25. Admin Approve Reject Partner Application

-   **URL:** `/admin/review-partner-application`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                  |
| ---------- | ------ | -------- | ---------------------------- |
| partner_id | string | Yes      | partner_id                   |
| action     | string | Yes      | action e.g approve or reject |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/review-partner-application \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE IF THAT PARTICULAR PARTNER APPLICATION HAS BEEN APPROVED OR REJECTED
{
    "success": false,
    "type": "review_denied",
    "message": "This partner's application has already been approved and cannot be modified."
}
OR
{
    "success": false,
    "type": "review_denied",
    "message": "This partner's application has already been rejected and cannot be modified."
}

## SAMPLE RESPONSE FOR APPROVED PARTNER APPLICATION
{
    "success": true,
    "message": "Partner application has been approved.",
    "data": null
}

## SAMPLE RESPONSE FOR REJECTED PARTNER APPLICATION

{
    "success": true,
    "message": "Partner application has been rejected.",
    "data": null
}
```

### 26. Admin View List Of Partners

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/view-list-of-partners`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-list-of-partners \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

{
    "success": true,
    "message": "Partner list fetched successfully",
    "data": {
        "partners": {
            "current_page": 1,
            "data": [
                {
                    "id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
                    "user_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                    "full_name": "Jenifer Jones",
                    "email": "jeniferjones@loopfrieght.com",
                    "phone": "+23490977634253",
                    "business_name": "NV FLEETS NIGERIA LIMITED",
                    "address": "Festac Town,Lagos",
                    "status": "active",
                    "application_status": "approved",
                    "created_at": "2025-07-11T01:26:00.000000Z",
                    "updated_at": "2025-07-13T08:52:34.000000Z"
                }
            ],
            "first_page_url": "http://localhost:8000/api/admin/view-list-of-partners?page=1",
            "from": 1,
            "last_page": 1,
            "last_page_url": "http://localhost:8000/api/admin/view-list-of-partners?page=1",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/admin/view-list-of-partners?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "next_page_url": null,
            "path": "http://localhost:8000/api/admin/view-list-of-partners",
            "per_page": 10,
            "prev_page_url": null,
            "to": 1,
            "total": 1
        },
        "total": 1
    }
}
```

### 27. Admin View Total Number Of Partners

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/total-number-partners`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/total-number-partners \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Total number of partners fetched successfully",
    "data": {
        "total_partners": 1
    }
}

```

### 28. Admin View Total Number Of Drivers

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/total-number-drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/total-number-drivers \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Total number of drivers fetched successfully",
    "data": {
        "total_drivers": 11
    }
}

```

### 29. Admin View Total Number Of Transport Mode

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/total-number-transport-mode`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/total-number-transport-mode \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

{
    "success": true,
    "message": "Total number of transport modes fetched successfully",
    "data": {
        "total_transport_modes": 18
    }
}
```

### 30. Admin Approve Reject Investor Application

-   **URL:** `/admin/review-investor-application`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                  |
| ----------- | ------ | -------- | ---------------------------- |
| investor_id | string | Yes      | investor_id                  |
| action      | string | Yes      | action e.g approve or reject |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/review-investor-application \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE IF THAT PARTICULAR PARTNER APPLICATION HAS BEEN APPROVED OR REJECTED
{
    "success": false,
    "type": null,
    "message": "This application has already been decided and cannot be changed."
}

## SAMPLE RESPONSE FOR APPROVED PARTNER APPLICATION
{
    "success": true,
    "message": "Investor application has been approved.",
    "data": {
        "id": "01981b5d-fc65-728e-89ea-24fe7e840162",
        "user_id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
        "full_name": "Regina Investor",
        "email": "reginainvestor@gmail.com",
        "phone": null,
        "whatsapp_number": null,
        "business_name": "Shally Logistics",
        "address": "13b IKOTA, Lekki Phase 2",
        "gender": "female",
        "bank_name": "Shanono Bank",
        "account_name": "Regina Investor",
        "account_number": "0034567890",
        "next_of_kin_name": "Andre Regina",
        "next_of_kin_phone": "08012345677",
        "investment_amount": "20000000",
        "payment_method": "bank",
        "status": "active",
        "application_status": "approved",
        "created_at": "2025-07-18T02:30:01.000000Z",
        "updated_at": "2025-07-19T23:12:08.000000Z",
        "user": {
            "id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
            "name": "Regina Investor",
            "email": "reginainvestor@gmail.com",
            "phone": null,
            "email_verified_at": "2025-07-18T01:48:41.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-07-18T01:47:49.000000Z",
            "updated_at": "2025-07-18T01:48:41.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}

## SAMPLE RESPONSE FOR REJECTED DRIVER APPLICATION
{
    "success": true,
    "message": "Investor application has been rejectd.",
    "data": {
        "id": "01981b96-3a3d-71d2-85fc-8a1580e2f6b0",
        "user_id": "af18c2d2-8ec1-45d2-ae9a-7d8e26b45dbb",
        "full_name": "Henry Investor",
        "email": "henryinvestor@gmail.com",
        "phone": null,
        "whatsapp_number": null,
        "business_name": "GreatMind Logistics",
        "address": "13b Okpebi Street, Ikeja Lagos",
        "gender": "male",
        "bank_name": "Shanono Bank",
        "account_name": "Henry Investor",
        "account_number": "0034567853",
        "next_of_kin_name": "Ezinne Henry",
        "next_of_kin_phone": "09012345677",
        "investment_amount": "10000000",
        "payment_method": "bank",
        "status": "active",
        "application_status": "rejected",
        "created_at": "2025-07-18T03:31:26.000000Z",
        "updated_at": "2025-07-19T23:13:17.000000Z"
    }
}


```

### 31. Admin View List Of Investors

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/view-list-of-investors`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-list-of-investors \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Investors retrieved successfully",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01982800-e030-7256-bb47-659b98ea6c49",
                "user_id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
                "full_name": "Beta Investor",
                "email": "betainvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Malta Logistics",
                "address": "32 Okpebi Street, Ikeja Lagos",
                "gender": "male",
                "bank_name": "Shanono Bank",
                "account_name": "Beta Investor",
                "account_number": "0034567819",
                "next_of_kin_name": "Mary Beta",
                "next_of_kin_phone": "070123456419",
                "investment_amount": "5000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "review",
                "created_at": "2025-07-20T13:23:22.000000Z",
                "updated_at": "2025-07-20T13:34:50.000000Z",
                "user": {
                    "id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
                    "name": "Beta Investor",
                    "email": "betainvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-20T13:21:10.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-20T13:20:32.000000Z",
                    "updated_at": "2025-07-20T13:21:10.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            },
            {
                "id": "01981b96-3a3d-71d2-85fc-8a1580e2f6b0",
                "user_id": "af18c2d2-8ec1-45d2-ae9a-7d8e26b45dbb",
                "full_name": "Henry Investor",
                "email": "henryinvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "GreatMind Logistics",
                "address": "13b Okpebi Street, Ikeja Lagos",
                "gender": "male",
                "bank_name": "Shanono Bank",
                "account_name": "Henry Investor",
                "account_number": "0034567853",
                "next_of_kin_name": "Ezinne Henry",
                "next_of_kin_phone": "09012345677",
                "investment_amount": "10000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "rejected",
                "created_at": "2025-07-18T03:31:26.000000Z",
                "updated_at": "2025-07-19T23:13:17.000000Z",
                "user": {
                    "id": "af18c2d2-8ec1-45d2-ae9a-7d8e26b45dbb",
                    "name": "Henry Investor",
                    "email": "henryinvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-18T03:27:58.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T03:26:57.000000Z",
                    "updated_at": "2025-07-18T03:27:58.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            },
            {
                "id": "01981b5d-fc65-728e-89ea-24fe7e840162",
                "user_id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
                "full_name": "Regina Investor",
                "email": "reginainvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Shally Logistics",
                "address": "13b IKOTA, Lekki Phase 2",
                "gender": "female",
                "bank_name": "Shanono Bank",
                "account_name": "Regina Investor",
                "account_number": "0034567890",
                "next_of_kin_name": "Andre Regina",
                "next_of_kin_phone": "08012345677",
                "investment_amount": "20000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "approved",
                "created_at": "2025-07-18T02:30:01.000000Z",
                "updated_at": "2025-07-19T23:12:08.000000Z",
                "user": {
                    "id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
                    "name": "Regina Investor",
                    "email": "reginainvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-18T01:48:41.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T01:47:49.000000Z",
                    "updated_at": "2025-07-18T01:48:41.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            },
            {
                "id": "0198165f-3cd0-7143-a338-bf07df925ff7",
                "user_id": "50fbf34c-dbd1-4b4d-bd83-64bbe6e755cb",
                "full_name": "Sabinus Investor",
                "email": "sabinusinvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Miraton Logistics",
                "address": "13b Ajose Adeogun, Victoria Island",
                "gender": "male",
                "bank_name": "Access Bank",
                "account_name": "Sabinus Investor",
                "account_number": "1234567890",
                "next_of_kin_name": "Jane Sabinus",
                "next_of_kin_phone": "08012345678",
                "investment_amount": "10000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "approved",
                "created_at": "2025-07-17T03:13:17.000000Z",
                "updated_at": "2025-07-19T23:09:03.000000Z",
                "user": {
                    "id": "50fbf34c-dbd1-4b4d-bd83-64bbe6e755cb",
                    "name": "Sabinus Investor",
                    "email": "sabinusinvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-17T02:18:12.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-17T02:17:31.000000Z",
                    "updated_at": "2025-07-17T02:18:12.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-list-of-investors?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-list-of-investors?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-list-of-investors?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-list-of-investors",
        "per_page": 10,
        "prev_page_url": null,
        "to": 4,
        "total": 4
    }
}
```

### 32. Admin View Total Number Of Investors

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/admin/total-number-investors`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/total-number-investors \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Total number of investors fetched successfully",
    "data": {
        "total_investors": 3
    }
}

```

### 33. Admin Approve Reject Fleet Application

-   **URL:** `/admin/fleet-applications-decision`
-   **Method:** `POST`
-   **Request Body:**

| Parameter | Type   | Required | Description                  |
| --------- | ------ | -------- | ---------------------------- |
| driver_id | string | Yes      | partner_id                   |
| action    | string | Yes      | action e.g approve or reject |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/fleet-applications-decision \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE IF THAT PARTICULAR FLEET APPLICATION HAS BEEN APPROVED OR REJECTED
{
    "success": false,
    "message": "You cannot reject a fleet that has already been approved.",
    "errors": {
        "action": [
            "You cannot reject a fleet that has already been approved."
        ]
    }
}
OR
{
    "success": false,
    "message": "You cannot approve a fleet that has already been rejected.",
    "errors": {
        "action": [
            "You cannot approve a fleet that has already been rejected."
        ]
    }
}

## SAMPLE RESPONSE FOR APPROVED FLEET APPLICATION
{
    "success": true,
    "message": "Fleet application approved successfully",
    "data": {
        "driver": {
            "id": "01980cf2-99d6-7200-8791-fe3779630d71",
            "user_id": "3399daac-88c2-411c-962d-4acf3e026204",
            "name": "Destiny Driver",
            "email": "destiny@driver.com",
            "phone": "+2348022337755",
            "whatsapp_number": "+2348022337755",
            "date_of_birth": "1990-01-23",
            "years_of_experience": "9",
            "address": "Ikeja, Lagos",
            "status": "active",
            "application_status": "review",
            "transport_mode": "van",
            "driver_license_number": "DL1234567AJH",
            "license_expiry_date": "2026-12-23T00:00:00.000000Z",
            "license_image_path": "licenses/3R4hqPSJIfcYlttLDhZhlZfTgE6nWXLLQtARECtg.jpg",
            "national_id_number": "12345678966",
            "national_id_image_path": "national_ids/9W8LrZYcntddiTwTPFDyFa4HhzJxYNClruTGflau.jpg",
            "profile_photo": "profile_photos/YOCttEx1GGl5zvWfvHxvmProok1rGuAhLTsuaXN9.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Shanono BanK",
            "account_name": "Destiny Driver",
            "account_number": "0123456734",
            "created_at": "2025-07-15T07:18:02.000000Z",
            "updated_at": "2025-07-15T11:43:26.000000Z",
            "gender": "male",
            "next_of_kin_name": "Elizabeth Frod",
            "next_of_kin_phone": "+2348033445511"
        },
        "transport": {
            "id": "01980cf2-99e6-7019-be69-8fc9005a83e5",
            "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
            "type": "van",
            "manufacturer": "Ashok Leyland",
            "model": "CAG125",
            "registration_number": "ABC123FGSL",
            "year_of_manufacture": "2024",
            "color": "Blue",
            "passenger_capacity": 7,
            "max_weight_capacity": "670.00",
            "photo_path": "transport_photos/MySn5P2vxDj8O0wzAWTBtUHLc4B5AJq2kEBiqCdW.jpg",
            "registration_document": "transport_documents/ox6hAKPRCfBE7kx114B6eLQHc0FBeAu9FdRTXtac.jpg",
            "created_at": "2025-07-15T07:18:02.000000Z",
            "updated_at": "2025-07-15T07:18:02.000000Z",
            "partner_id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
            "partner": null
        }
    }
}

## SAMPLE RESPONSE FOR REJECTED FLEET APPLICATION
{
    "success": true,
    "message": "Fleet application has been rejected.",
    "data": null
}
```

### 34. Admin View Approved Drivers

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER
PAGINATED INTO 10 PER PAGE

-   **URL:** `/admin/view-approved-drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-approved-drivers \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

{
    "success": true,
    "message": "Approved drivers fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                "name": "Robert Francis",
                "email": "robertfrancis@loopfrieght.com",
                "phone": null,
                "whatsapp_number": null,
                "date_of_birth": null,
                "years_of_experience": "4",
                "address": "123 Main Street",
                "status": "unavailable",
                "application_status": "approved",
                "transport_mode": "van",
                "driver_license_number": "ABCD123456",
                "license_expiry_date": "2025-12-31T00:00:00.000000Z",
                "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
                "national_id_number": "1234567890",
                "national_id_image_path": null,
                "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Guaranty trust Bank",
                "account_name": "Paul Okoye",
                "account_number": "0048457869",
                "created_at": "2025-06-26T21:13:49.000000Z",
                "updated_at": "2025-06-26T23:53:58.000000Z",
                "gender": "male",
                "next_of_kin_name": "",
                "next_of_kin_phone": null,
                "user": {
                    "id": "31a3f60b-5519-4958-9964-605673246cad",
                    "name": "Robert Francis",
                    "email": "robertfrancis@loopfrieght.com",
                    "phone": null,
                    "email_verified_at": "2025-06-24T21:20:29.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-06-24T21:19:29.000000Z",
                    "updated_at": "2025-06-24T21:20:29.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_mode_details": {
                    "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
                    "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                    "type": "van",
                    "manufacturer": "Toyota",
                    "model": "Haice",
                    "registration_number": "ABC123XYZ",
                    "year_of_manufacture": "2022",
                    "color": "white",
                    "passenger_capacity": 7,
                    "max_weight_capacity": "500.00",
                    "photo_path": null,
                    "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
                    "created_at": "2025-06-26T21:36:40.000000Z",
                    "updated_at": "2025-06-26T23:24:32.000000Z",
                    "partner_id": null
                }
            },
             ],
        "first_page_url": "http://localhost:8000/api/admin/view-approved-drivers?page=1",
        "from": 1,
        "last_page": 2,
        "last_page_url": "http://localhost:8000/api/admin/view-approved-drivers?page=2",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-approved-drivers?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/admin/view-approved-drivers?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-approved-drivers?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/admin/view-approved-drivers?page=2",
        "path": "http://localhost:8000/api/admin/view-approved-drivers",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 15
    }
}
```

### 35. Admin View Approved Partners

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER
PAGINATED INTO 10 PER PAGE

-   **URL:** `/admin/view-approved-partners`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-approved-partners \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

{
    "success": true,
    "message": "Approved partners fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
                "user_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                "full_name": "Jenifer Jones",
                "email": "jeniferjones@loopfrieght.com",
                "phone": "+23490977634253",
                "business_name": "NV FLEETS NIGERIA LIMITED",
                "address": "Festac Town,Lagos",
                "status": "active",
                "application_status": "approved",
                "created_at": "2025-07-11T01:26:00.000000Z",
                "updated_at": "2025-07-13T08:52:34.000000Z",
                "user": {
                    "id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                    "name": "Jenifer Jones",
                    "email": "jeniferjones@loopfrieght.com",
                    "phone": "+23490977634253",
                    "email_verified_at": "2025-07-05T09:59:39.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-05T09:28:16.000000Z",
                    "updated_at": "2025-07-05T14:19:18.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": "+23470777634288",
                    "whatsapp_number_verified_at": "2025-07-05 13:57:29",
                    "image": "storage/profile_images/686930ae40f47.jpeg"
                },
                "transport_modes": [
                    {
                        "id": "0197f716-de7f-7131-b074-04bbf53e5d1e",
                        "driver_id": "0197f716-de74-72bb-aa08-4f367f33458b",
                        "type": "van",
                        "manufacturer": "Chrysla-Pacifica",
                        "model": "CG125",
                        "registration_number": "ABC123FG",
                        "year_of_manufacture": "2023",
                        "color": "Black",
                        "passenger_capacity": 5,
                        "max_weight_capacity": "150.00",
                        "photo_path": "transport_photos/pURpE9HTXLCxlx4YPd5NgaKftGFQDhoHqIv6JSuR.jpg",
                        "registration_document": "transport_documents/ruWlVQJus7HnEDvSBcvkj0cvbaydRka2TQkcf06V.jpg",
                        "created_at": "2025-07-11T01:26:00.000000Z",
                        "updated_at": "2025-07-11T01:26:00.000000Z",
                        "partner_id": "0197f716-dc66-7332-b6f9-b454ecc62d23"
                    },
                    {
                        "id": "01980cf2-99e6-7019-be69-8fc9005a83e5",
                        "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
                        "type": "van",
                        "manufacturer": "Ashok Leyland",
                        "model": "CAG125",
                        "registration_number": "ABC123FGSL",
                        "year_of_manufacture": "2024",
                        "color": "Blue",
                        "passenger_capacity": 7,
                        "max_weight_capacity": "670.00",
                        "photo_path": "transport_photos/MySn5P2vxDj8O0wzAWTBtUHLc4B5AJq2kEBiqCdW.jpg",
                        "registration_document": "transport_documents/ox6hAKPRCfBE7kx114B6eLQHc0FBeAu9FdRTXtac.jpg",
                        "created_at": "2025-07-15T07:18:02.000000Z",
                        "updated_at": "2025-07-15T07:18:02.000000Z",
                        "partner_id": "0197f716-dc66-7332-b6f9-b454ecc62d23"
                    }
                ]
            },
            ],
        "first_page_url": "http://localhost:8000/api/admin/view-approved-partners?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-approved-partners?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-approved-partners?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-approved-partners",
        "per_page": 10,
        "prev_page_url": null,
        "to": 3,
        "total": 3
    }
}
```

### 36. Admin View Approved Investors

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER
PAGINATED INTO 10 PER PAGE

-   **URL:** `/admin/view-approved-investors`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-approved-investors \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Approved investors fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0198165f-3cd0-7143-a338-bf07df925ff7",
                "user_id": "50fbf34c-dbd1-4b4d-bd83-64bbe6e755cb",
                "full_name": "Sabinus Investor",
                "email": "sabinusinvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Miraton Logistics",
                "address": "13b Ajose Adeogun, Victoria Island",
                "gender": "male",
                "bank_name": "Access Bank",
                "account_name": "Sabinus Investor",
                "account_number": "1234567890",
                "next_of_kin_name": "Jane Sabinus",
                "next_of_kin_phone": "08012345678",
                "investment_amount": "10000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "approved",
                "created_at": "2025-07-17T03:13:17.000000Z",
                "updated_at": "2025-07-19T23:09:03.000000Z",
                "user": {
                    "id": "50fbf34c-dbd1-4b4d-bd83-64bbe6e755cb",
                    "name": "Sabinus Investor",
                    "email": "sabinusinvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-17T02:18:12.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-17T02:17:31.000000Z",
                    "updated_at": "2025-07-17T02:18:12.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            },
            {
                "id": "01981b5d-fc65-728e-89ea-24fe7e840162",
                "user_id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
                "full_name": "Regina Investor",
                "email": "reginainvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Shally Logistics",
                "address": "13b IKOTA, Lekki Phase 2",
                "gender": "female",
                "bank_name": "Shanono Bank",
                "account_name": "Regina Investor",
                "account_number": "0034567890",
                "next_of_kin_name": "Andre Regina",
                "next_of_kin_phone": "08012345677",
                "investment_amount": "20000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "approved",
                "created_at": "2025-07-18T02:30:01.000000Z",
                "updated_at": "2025-07-19T23:12:08.000000Z",
                "user": {
                    "id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
                    "name": "Regina Investor",
                    "email": "reginainvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-18T01:48:41.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T01:47:49.000000Z",
                    "updated_at": "2025-07-18T01:48:41.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-approved-investors?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-approved-investors?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-approved-investors?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-approved-investors",
        "per_page": 10,
        "prev_page_url": null,
        "to": 2,
        "total": 2
    }
}

```

### 37. Admin View Payment Summary

NOTE:: YOU MUST BE LOGIN AS AN ADMIN

-   **URL:** `/admin/view-payment-summary`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-payment-summary \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Platform summary fetched successfully.",
    "data": {
        "total_amount": 25056565.7,
        "total_delivery": 10056565.7,
        "total_investment": 15000000,
        "delivery_breakdown": {
            "driver": 1005656.57,
            "partner": 1005656.57,
            "investor": 2011313.14,
            "platform": 6033939.42
        },
        "investment_breakdown": []
    }
}

```

### 38. Admin Resolve User Dispute Report

-   **URL:** `/admin/resolve-disputes/dispute_id`
-   **Method:** `PUT`
-   **Request Body:**

| Parameter | Type   | Required | Description                                                |
| --------- | ------ | -------- | ---------------------------------------------------------- |
| action    | string | Yes      | Eg. pending,reviewed,resolved,rejected,received,escalated |

-   **Sample Request:**

```bash
curl -X PUT http://127.0.0.1:8000/api/admin/resolve-disputes/dispute_id \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE IF STATUS IS RESOLVED
{
    "success": false,
    "type": null,
    "message": "You cannot change the status of a resolved dispute."
}
## SAMPLE RESPONSE
{
    "success": true,
    "message": "Dispute status updated to resolved.",
    "data": {
        "id": "019837d4-5391-709b-89f1-6230f4229e63",
        "user_id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
        "title": "Delivery Not delivered",
        "description": "Delay in delivery",
        "tracking_number": "LPF-20250716-6877CFCBB29F1",
        "driver_contact": null,
        "status": "resolved",
        "attachment_path": "disputes/35JUO4ba5L66EuC9tUVlWUvSpz7NCM8DlgzMxR5Y.jpg",
        "created_at": "2025-07-23T15:08:38.000000Z",
        "updated_at": "2025-07-24T06:57:21.000000Z",
        "user": {
            "id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
            "name": "Purple Dev",
            "email": "purpledev@gmail.com",
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-07-18T10:24:53.000000Z",
            "updated_at": "2025-07-18T10:24:53.000000Z",
            "otp_code": "150071",
            "otp_expires_at": "2025-07-18 10:34:53",
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}
```

### 39. Admin Delete Trnasport Mode

-   **URL:** `/admin/delete-transport-mode/{id}`
-   **Method:** `DELETE`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X DELETE http://127.0.0.1:8000/api/admin/delete-transport-mode/{id} \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "Transport mode deleted successfully.",
    "data": null
}

```

### 40. Admin View User Role Permission

-   **URL:** `/view/user-role-permissions`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/view/user-role-permissions \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "User role and permissions retrieved successfully",
    "data": {
        "user": {
            "id": "3689865c-b501-4a2b-857e-6ed6dbc286cd",
            "name": "Heavy Driver",
            "email": "heavy@driver.com"
        },
        "roles": [
            "driver"
        ],
        "permissions": [
            "view-earnings",
            "accet-delivery",
            "rejetc-delivery"
        ]
    }
}

```

### 41. Admin View All Users

-   **URL:** `/view/all-users`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/view/all-users \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "All users with their roles, permissions, and wallet details fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0eb6adf5-4c2b-4b38-a21c-76125bccbb11",
                "name": "Chibueze Honest",
                "email": "chibuhonest@example.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "3527957449",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "38aea052-344f-4538-b488-f862a9bf7c94",
                "name": "Isreal One",
                "email": "isrealone@example.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "4602663737",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "9272295a-2c30-4620-8e7d-7e76d6d5609d",
                "name": "Smile User",
                "email": null,
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "7681321726",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "77ec8e49-c2d6-4423-9000-e83d1d4d12fa",
                "name": "Wisdom Nnah",
                "email": "caxoro4137@kissgy.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "2833746086",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "6f076929-04b5-4c67-a8ff-3f1c42a1eb02",
                "name": "Upkin Osas",
                "email": "upkinsosas@gmail.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "2308638966",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "3689865c-b501-4a2b-857e-6ed6dbc286cd",
                "name": "Heavy Driver",
                "email": "heavy@driver.com",
                "roles": [
                    "driver"
                ],
                "permissions": [
                    "view-earnings",
                    "accet-delivery",
                    "rejetc-delivery"
                ],
                "wallet": {
                    "account_number": "4434674406",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 1,
                    "provider": "default"
                }
            },
            {
                "id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
                "name": "Beta Investor",
                "email": "betainvestor@gmail.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "3620250748",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "5d1ecd27-b613-48ac-8b2f-3a2cf7efb5c2",
                "name": "Kenny Driver",
                "email": "kenny@driver.com",
                "roles": [
                    "driver"
                ],
                "permissions": [
                    "view-earnings",
                    "accet-delivery",
                    "rejetc-delivery"
                ],
                "wallet": {
                    "account_number": "5241121032",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 1,
                    "provider": "default"
                }
            },
            {
                "id": "21ac479c-aa98-4d33-9c73-b71a405381d2",
                "name": "Serious Partner",
                "email": "seriouspartner@gmail.com",
                "roles": [
                    "partner"
                ],
                "permissions": [
                    "track-vehicle",
                    "view-earning",
                    "view-driver"
                ],
                "wallet": {
                    "account_number": "9208975661",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            },
            {
                "id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
                "name": "Purple Dev",
                "email": "purpledev@gmail.com",
                "roles": [],
                "permissions": [],
                "wallet": {
                    "account_number": "3737678828",
                    "available_balance": "0.00",
                    "total_balance": "0.00",
                    "currency": "NGN",
                    "is_virtual_account": 0,
                    "provider": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/view/all-users?page=1",
        "from": 1,
        "last_page": 7,
        "last_page_url": "http://localhost:8000/api/view/all-users?page=7",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=3",
                "label": "3",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=4",
                "label": "4",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=5",
                "label": "5",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=6",
                "label": "6",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=7",
                "label": "7",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/all-users?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/view/all-users?page=2",
        "path": "http://localhost:8000/api/view/all-users",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 69
    }
}

```

### 42. Admin Credit A User Account

-   **URL:** `/wallet/credit`
-   **Method:** `POST`
-   **Request Body:**

| Parameter      | Type   | Required | Description                                |
| -------------- | ------ | -------- | ------------------------------------------ |
| account_number | string | Yes      | Account Number E.g 6734411066              |
| amount         | string | Yes      | Amount E.g 50,000                          |
| description    | string | Yes      | Description E.g Direct Payment             |
| method         | string | Yes      | Method: bank,transfer,system,manual,wallet |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/wallet/credit \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Wallet credited successfully.",
    "data": {
        "wallet": {
            "id": "e9861494-0ef5-4bdc-b3ef-c43477dcacaa",
            "user_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
            "available_balance": 90000,
            "total_balance": 90000,
            "account_number": "6734411066",
            "bank_name": "LoopFreight Wallet",
            "currency": "NGN",
            "is_virtual_account": 1,
            "provider": "default",
            "created_at": "2025-07-11T01:26:00.000000Z",
            "updated_at": "2025-08-09T17:51:02.000000Z",
            "user": {
                "id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
                "name": "Mike Driver",
                "email": "mike@driver.com",
                "phone": "+2348022334455",
                "email_verified_at": null,
                "phone_verified_at": null,
                "created_at": "2025-07-11T01:26:00.000000Z",
                "updated_at": "2025-07-11T01:26:00.000000Z",
                "otp_code": "236587",
                "otp_expires_at": "2025-07-11 01:36:00",
                "whatsapp_number": "+2348022334455",
                "whatsapp_number_verified_at": null,
                "image": null
            }
        },
        "transaction": {
            "wallet_id": "e9861494-0ef5-4bdc-b3ef-c43477dcacaa",
            "user_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
            "type": "credit",
            "amount": 20000,
            "description": "Direct Payment",
            "reference": "53c501cc-e171-49ee-8e6c-17d8d2e5761b",
            "status": "success",
            "method": "transfer",
            "id": "95779aca-a837-4951-ba4d-5b9c1dc16984",
            "updated_at": "2025-08-09T17:51:02.000000Z",
            "created_at": "2025-08-09T17:51:02.000000Z"
        }
    }
}
```

### 43. Admin Credit All User Account

-   **URL:** `/wallet/bulk-credit`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                |
| ----------- | ------ | -------- | ------------------------------------------ |
| amount      | string | Yes      | Amount E.g 50,000                          |
| description | string | Yes      | Description E.g Direct Payment             |
| method      | string | Yes      | Method: bank,transfer,system,manual,wallet |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/wallet/bulk-credit \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Bulk credit applied to all wallets.",
    "data": null
}
```

### 44. Admin Debit A User Account

-   **URL:** `/wallet/debit`
-   **Method:** `POST`
-   **Request Body:**

| Parameter      | Type   | Required | Description                                |
| -------------- | ------ | -------- | ------------------------------------------ |
| account_number | string | Yes      | Account Number E.g 6734411066              |
| amount         | string | Yes      | Amount E.g 50,000                          |
| description    | string | Yes      | Description E.g Direct Payment             |
| method         | string | Yes      | Method: bank,transfer,system,manual,wallet |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/wallet/debit \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Wallet debited successfully.",
    "data": {
        "wallet": {
            "id": "f152eab5-a573-498b-b0f5-c70abfc77c62",
            "user_id": "02a89302-8761-4190-ab4c-fcbfb786a6e1",
            "available_balance": 179500,
            "total_balance": 179500,
            "account_number": "2656420369",
            "bank_name": "LoopFreight Wallet",
            "currency": "NGN",
            "is_virtual_account": 0,
            "provider": null,
            "created_at": "2025-06-28T03:38:37.000000Z",
            "updated_at": "2025-08-09T17:59:23.000000Z",
            "user": {
                "id": "02a89302-8761-4190-ab4c-fcbfb786a6e1",
                "name": "Elon Jonz",
                "email": "elonjonz@example.com",
                "phone": null,
                "email_verified_at": "2025-06-28T03:39:17.000000Z",
                "phone_verified_at": null,
                "created_at": "2025-06-28T03:38:37.000000Z",
                "updated_at": "2025-06-28T03:39:17.000000Z",
                "otp_code": null,
                "otp_expires_at": null,
                "whatsapp_number": null,
                "whatsapp_number_verified_at": null,
                "image": null
            }
        },
        "transaction": {
            "wallet_id": "f152eab5-a573-498b-b0f5-c70abfc77c62",
            "user_id": "02a89302-8761-4190-ab4c-fcbfb786a6e1",
            "type": "debit",
            "amount": 2000,
            "description": "Service payment",
            "reference": "5d855234-4a55-493d-a59e-787a7124cbee",
            "status": "success",
            "method": "system",
            "id": "8bd2cd8f-c590-4555-80d3-85134cf0926e",
            "updated_at": "2025-08-09T17:59:23.000000Z",
            "created_at": "2025-08-09T17:59:23.000000Z"
        }
    }
}
```

### 45. Admin Debit All User Account

-   **URL:** `/wallet/bulk-debit`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                |
| ----------- | ------ | -------- | ------------------------------------------ |
| amount      | string | Yes      | Amount E.g 50,000                          |
| description | string | Yes      | Description E.g Direct Payment             |
| method      | string | Yes      | Method: bank,transfer,system,manual,wallet |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/wallet/bulk-debit \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Bulk debit completed.",
    "data": {
        "failed_user_ids": []
    }
}
```

### 46. Admin Create Update Permissions

-   **URL:** `/admin/create-permissions`
-   **Method:** `POST`
-   **Request Body:**

| Parameter           | Type   | Required | Description                                                       |
| ------------------- | ------ | -------- | ----------------------------------------------------------------- |
| permissions         | array  | Yes      | Array of permission objects to assign or update                   |
| permissions\[].name | string | Yes      | Permission name (e.g., `check-date`, `start-now`, `delete-users`) |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/create-permissions \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Permissions created/updated successfully",
    "data": [
        {
            "guard_name": "api",
            "name": "check-date",
            "updated_at": "2025-08-09T21:26:19.000000Z",
            "created_at": "2025-08-09T21:26:19.000000Z",
            "id": 25
        },
        {
            "guard_name": "api",
            "name": "start-now",
            "updated_at": "2025-08-09T21:26:19.000000Z",
            "created_at": "2025-08-09T21:26:19.000000Z",
            "id": 26
        },
        {
            "guard_name": "api",
            "name": "delete-users",
            "updated_at": "2025-08-09T21:26:19.000000Z",
            "created_at": "2025-08-09T21:26:19.000000Z",
            "id": 27
        }
    ]
}

```

### 47. Admin View Applied Drivers

-   **URL:** `/admin/view-applied-drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-applied-drivers \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "drivers applications fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01981d06-688e-7299-9e45-ef712c852b01",
                "user_id": "44f26bbc-9af1-4cd6-aca7-71c3931c0ac1",
                "name": "Abu Abu",
                "email": "abuabu@driver.com",
                "phone": "+2347011334434",
                "whatsapp_number": "+2347011334434",
                "date_of_birth": "1987-01-19",
                "years_of_experience": "9",
                "address": "Lekki,Lagos",
                "status": "inactive",
                "application_status": "review",
                "transport_mode": "van",
                "driver_license_number": "DL123456ATATJ",
                "license_expiry_date": "2026-12-18T00:00:00.000000Z",
                "license_image_path": "licenses/gOhpkYhaNyTaZrR9ztbzVZ8kjoZgca5RYcx57mSP.jpg",
                "national_id_number": "123456789ATATK",
                "national_id_image_path": "national_ids/mUPnILiTbYMVidi2666UsFq69M95mbfWMX7Xse5A.jpg",
                "profile_photo": "profile_photos/bw9w4rhCucOp4U4lroTSHrekXCZ5W49wCdRxPUJw.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Shanono Bank",
                "account_name": "Abraham Abu",
                "account_number": "0192456789",
                "created_at": "2025-07-18T10:13:36.000000Z",
                "updated_at": "2025-07-18T10:13:36.000000Z",
                "gender": "male",
                "next_of_kin_name": "Zainab Abu",
                "next_of_kin_phone": "+2349073445599",
                "user": {
                    "id": "44f26bbc-9af1-4cd6-aca7-71c3931c0ac1",
                    "name": "Abu Abu",
                    "email": "abuabu@driver.com",
                    "phone": "+2347011334434",
                    "email_verified_at": null,
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T10:13:35.000000Z",
                    "updated_at": "2025-07-18T10:13:35.000000Z",
                    "otp_code": "534642",
                    "otp_expires_at": "2025-07-18 10:23:35",
                    "whatsapp_number": "+2347011334434",
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_mode_details": {
                    "id": "01981d06-68a0-72a8-b12f-ddcaa6be70c8",
                    "driver_id": "01981d06-688e-7299-9e45-ef712c852b01",
                    "partner_id": "01981d06-6581-7039-b8cd-a268a8ac86f7",
                    "type": "van",
                    "manufacturer": "Tata Motors",
                    "model": "TATAMV3459",
                    "registration_number": "TATAC123VXMK",
                    "year_of_manufacture": "2023",
                    "color": "Black",
                    "passenger_capacity": 6,
                    "max_weight_capacity": "650.00",
                    "photo_path": "transport_photos/Z932dornV9lOM6YmuFiwisGtnIu2cneMVfmxxz90.jpg",
                    "registration_document": "transport_documents/isjTDNBGWyusHHoh5nyCGLI7dbf6f7iqdIAbA8s0.jpg",
                    "created_at": "2025-07-18T10:13:36.000000Z",
                    "updated_at": "2025-07-18T10:13:36.000000Z"
                }
            },
            {
                "id": "01981be2-157a-73b3-af50-1edf675746dc",
                "user_id": "2c91aec3-5d6f-4c22-9320-b58c19c5b095",
                "name": "Abraham Abu",
                "email": "abrahamabu@driver.com",
                "phone": "+2347011334411",
                "whatsapp_number": "+2347011334411",
                "date_of_birth": "1987-01-19",
                "years_of_experience": "9",
                "address": "Lekki,Lagos",
                "status": "inactive",
                "application_status": "review",
                "transport_mode": "van",
                "driver_license_number": "DL123456ATATK",
                "license_expiry_date": "2026-12-18T00:00:00.000000Z",
                "license_image_path": "licenses/NGj5IUROsLjQU3ZGiMJTby0ElySVVCcjlLER0W8P.jpg",
                "national_id_number": "123456789ATATK",
                "national_id_image_path": "national_ids/uyvlQKc414gFOvcYNrUsUaUMQGhVverz2U9TiqFy.jpg",
                "profile_photo": "profile_photos/Ego6liiCVjWWULXKVDsXMS01SdiNzFZFnabh52rA.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Shanono Bank",
                "account_name": "Abraham Abu",
                "account_number": "0192456788",
                "created_at": "2025-07-18T04:54:18.000000Z",
                "updated_at": "2025-07-18T04:54:18.000000Z",
                "gender": "male",
                "next_of_kin_name": "Zainab Abu",
                "next_of_kin_phone": "+2349073445599",
                "user": {
                    "id": "2c91aec3-5d6f-4c22-9320-b58c19c5b095",
                    "name": "Abraham Abu",
                    "email": "abrahamabu@driver.com",
                    "phone": "+2347011334411",
                    "email_verified_at": null,
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T04:54:16.000000Z",
                    "updated_at": "2025-07-18T04:54:16.000000Z",
                    "otp_code": "625301",
                    "otp_expires_at": "2025-07-18 05:04:16",
                    "whatsapp_number": "+2347011334411",
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_mode_details": {
                    "id": "01981be2-1589-73c5-927b-2a27f60bbf25",
                    "driver_id": "01981be2-157a-73b3-af50-1edf675746dc",
                    "partner_id": "01981be2-0c12-707e-b50c-56b531fefebc",
                    "type": "van",
                    "manufacturer": "Tata Motors",
                    "model": "TATAMV3459",
                    "registration_number": "TATAC123VXML",
                    "year_of_manufacture": "2022",
                    "color": "Black",
                    "passenger_capacity": 7,
                    "max_weight_capacity": "600.00",
                    "photo_path": "transport_photos/UaZd074Ir1HavYErMSxkYFew0zbVHtG3Z5U1WWdT.jpg",
                    "registration_document": "transport_documents/DoaXrduq778MTRtmbUVEFaTtIys6Wuj1YMSpTf0g.jpg",
                    "created_at": "2025-07-18T04:54:18.000000Z",
                    "updated_at": "2025-07-18T04:54:18.000000Z"
                }
            },
            {
                "id": "0197c099-833d-705e-8d08-75a97b2e6680",
                "user_id": "13b56524-a55f-4275-a842-48ff42fba936",
                "name": "Gerald Hilda",
                "email": "geraldhilda@loopfrieght.com",
                "phone": null,
                "whatsapp_number": null,
                "date_of_birth": "1985-06-28",
                "years_of_experience": "4",
                "address": "Ikota Lekki",
                "status": "inactive",
                "application_status": "review",
                "transport_mode": "van",
                "driver_license_number": "ABCD12236HHH",
                "license_expiry_date": "2027-12-12T00:00:00.000000Z",
                "license_image_path": "driver_ids/IXc0kwCmR8QYJp8GQALzSIEqIzEXU4wkUfSLhIOx.jpg",
                "national_id_number": "0054567444",
                "national_id_image_path": "driver_ids/Pz4clw6Z8oVCYmbkag1zigIdKQr5yRmSvlJYzJ3B.jpg",
                "profile_photo": "driver_profiles/HLRu6RJlEfEH2CEQKQRvgvGa21QBdW9v0xN0ZTjM.jpg",
                "latitude": null,
                "longitude": null,
                "bank_name": "Shanono Bank",
                "account_name": "Gerald Hilda",
                "account_number": "0048457822",
                "created_at": "2025-06-30T11:29:35.000000Z",
                "updated_at": "2025-06-30T11:29:35.000000Z",
                "gender": "Male",
                "next_of_kin_name": "Hilda Rose",
                "next_of_kin_phone": "+2349077635283",
                "user": {
                    "id": "13b56524-a55f-4275-a842-48ff42fba936",
                    "name": "Gerald Hilda",
                    "email": "geraldhilda@loopfrieght.com",
                    "phone": null,
                    "email_verified_at": "2025-06-30T11:24:55.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-06-30T11:24:02.000000Z",
                    "updated_at": "2025-06-30T11:24:55.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_mode_details": null
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-applied-drivers?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-applied-drivers?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-applied-drivers?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-applied-drivers",
        "per_page": 10,
        "prev_page_url": null,
        "to": 3,
        "total": 3
    }
}
```

### 48. Admin View Applied Partners

-   **URL:** `/admin/view-applied-partners`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-applied-partners \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "Applied partners fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01981d06-6581-7039-b8cd-a268a8ac86f7",
                "user_id": "c427780f-3852-4bf2-97e3-808dd0dcdd5b",
                "full_name": "James Partner",
                "email": "jamespartner@gmail.com",
                "phone": null,
                "business_name": "INOVATIVE FLEETS NIGERIA LIMITED",
                "address": "Ikeja,Lagos,Nigeria",
                "status": "inactive",
                "application_status": "review",
                "created_at": "2025-07-18T10:13:35.000000Z",
                "updated_at": "2025-07-18T10:13:35.000000Z",
                "user": {
                    "id": "c427780f-3852-4bf2-97e3-808dd0dcdd5b",
                    "name": "James Partner",
                    "email": "jamespartner@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-18T09:36:31.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T09:34:59.000000Z",
                    "updated_at": "2025-07-18T09:36:31.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_modes": [
                    {
                        "id": "01981d06-68a0-72a8-b12f-ddcaa6be70c8",
                        "driver_id": "01981d06-688e-7299-9e45-ef712c852b01",
                        "partner_id": "01981d06-6581-7039-b8cd-a268a8ac86f7",
                        "type": "van",
                        "manufacturer": "Tata Motors",
                        "model": "TATAMV3459",
                        "registration_number": "TATAC123VXMK",
                        "year_of_manufacture": "2023",
                        "color": "Black",
                        "passenger_capacity": 6,
                        "max_weight_capacity": "650.00",
                        "photo_path": "transport_photos/Z932dornV9lOM6YmuFiwisGtnIu2cneMVfmxxz90.jpg",
                        "registration_document": "transport_documents/isjTDNBGWyusHHoh5nyCGLI7dbf6f7iqdIAbA8s0.jpg",
                        "created_at": "2025-07-18T10:13:36.000000Z",
                        "updated_at": "2025-07-18T10:13:36.000000Z"
                    }
                ]
            },
            {
                "id": "01981be2-0c12-707e-b50c-56b531fefebc",
                "user_id": "fffc3cfc-9e59-4fd8-98d1-1fd173dfb93f",
                "full_name": "Grace Partner",
                "email": "gracepartner@gmail.com",
                "phone": null,
                "business_name": "INOVATIVE FLEETS NIGERIA LIMITED",
                "address": "Ikeja,Lagos,Nigeria",
                "status": "inactive",
                "application_status": "review",
                "created_at": "2025-07-18T04:54:15.000000Z",
                "updated_at": "2025-07-18T04:54:15.000000Z",
                "user": {
                    "id": "fffc3cfc-9e59-4fd8-98d1-1fd173dfb93f",
                    "name": "Grace Partner",
                    "email": "gracepartner@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-18T04:47:16.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-18T04:46:23.000000Z",
                    "updated_at": "2025-07-18T04:47:16.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                },
                "transport_modes": [
                    {
                        "id": "01981be2-1589-73c5-927b-2a27f60bbf25",
                        "driver_id": "01981be2-157a-73b3-af50-1edf675746dc",
                        "partner_id": "01981be2-0c12-707e-b50c-56b531fefebc",
                        "type": "van",
                        "manufacturer": "Tata Motors",
                        "model": "TATAMV3459",
                        "registration_number": "TATAC123VXML",
                        "year_of_manufacture": "2022",
                        "color": "Black",
                        "passenger_capacity": 7,
                        "max_weight_capacity": "600.00",
                        "photo_path": "transport_photos/UaZd074Ir1HavYErMSxkYFew0zbVHtG3Z5U1WWdT.jpg",
                        "registration_document": "transport_documents/DoaXrduq778MTRtmbUVEFaTtIys6Wuj1YMSpTf0g.jpg",
                        "created_at": "2025-07-18T04:54:18.000000Z",
                        "updated_at": "2025-07-18T04:54:18.000000Z"
                    }
                ]
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-applied-partners?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-applied-partners?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-applied-partners?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-applied-partners",
        "per_page": 10,
        "prev_page_url": null,
        "to": 2,
        "total": 2
    }
}

```

### 49. Admin View Applied Investors

-   **URL:** `/admin/view-applied-investors`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-applied-investors \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "Applied investors fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01982800-e030-7256-bb47-659b98ea6c49",
                "user_id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
                "full_name": "Beta Investor",
                "email": "betainvestor@gmail.com",
                "phone": null,
                "whatsapp_number": null,
                "business_name": "Malta Logistics",
                "address": "32 Okpebi Street, Ikeja Lagos",
                "gender": "male",
                "bank_name": "Shanono Bank",
                "account_name": "Beta Investor",
                "account_number": "0034567819",
                "next_of_kin_name": "Mary Beta",
                "next_of_kin_phone": "070123456419",
                "investment_amount": "5000000",
                "payment_method": "bank",
                "status": "active",
                "application_status": "review",
                "created_at": "2025-07-20T13:23:22.000000Z",
                "updated_at": "2025-07-20T13:34:50.000000Z",
                "user": {
                    "id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
                    "name": "Beta Investor",
                    "email": "betainvestor@gmail.com",
                    "phone": null,
                    "email_verified_at": "2025-07-20T13:21:10.000000Z",
                    "phone_verified_at": null,
                    "created_at": "2025-07-20T13:20:32.000000Z",
                    "updated_at": "2025-07-20T13:21:10.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-applied-investors?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-applied-investors?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-applied-investors?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-applied-investors",
        "per_page": 10,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    }
}

```

### 50. Admin View List Of Commissions

-   **URL:** `/admin/list-of-commissions`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETER

```bash
curl -X GET http://127.0.0.1:8000/api/admin/list-of-commissions \
-H "Content-Type: application/json" \


##SAMPLE RESPONSE
{
    "success": true,
    "message": "List of commission settings retrieved successfully.",
    "data": [
        {
            "id": 1,
            "role": "driver",
            "percentage": "10.00",
            "created_at": "2025-07-08T10:19:37.000000Z",
            "updated_at": "2025-08-09T19:10:00.000000Z"
        },
        {
            "id": 2,
            "role": "partner",
            "percentage": "15.00",
            "created_at": "2025-07-08T10:19:37.000000Z",
            "updated_at": "2025-08-09T19:10:00.000000Z"
        },
        {
            "id": 3,
            "role": "investor",
            "percentage": "25.00",
            "created_at": "2025-07-08T10:19:37.000000Z",
            "updated_at": "2025-08-09T19:10:00.000000Z"
        },
        {
            "id": 4,
            "role": "platform",
            "percentage": "50.00",
            "created_at": "2025-07-08T10:19:37.000000Z",
            "updated_at": "2025-08-09T19:10:00.000000Z"
        }
    ]
}

```

### 51. Admin View Platform Drivers and Partner Drivers

-   **URL:** `/platform/partner/drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/platform/partner/drivers\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "platform_drivers": {
        "total": 14,
        "list": {
            "current_page": 1,
            "data": [
                {
                    "id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                    "user_id": "31a3f60b-5519-4958-9964-605673246cad",
                    "name": "Robert Francis",
                    "email": "robertfrancis@loopfrieght.com",
                    "phone": null,
                    "whatsapp_number": null,
                    "date_of_birth": null,
                    "years_of_experience": "4",
                    "address": "123 Main Street",
                    "status": "unavailable",
                    "application_status": "approved",
                    "transport_mode": "van",
                    "driver_license_number": "ABCD123456",
                    "license_expiry_date": "2025-12-31T00:00:00.000000Z",
                    "license_image_path": "driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
                    "national_id_number": "1234567890",
                    "national_id_image_path": null,
                    "profile_photo": "driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
                    "latitude": null,
                    "longitude": null,
                    "bank_name": "Guaranty trust Bank",
                    "account_name": "Paul Okoye",
                    "account_number": "0048457869",
                    "created_at": "2025-06-26T21:13:49.000000Z",
                    "updated_at": "2025-06-26T23:53:58.000000Z",
                    "gender": "male",
                    "next_of_kin_name": "",
                    "next_of_kin_phone": null,
                    "license_image_url": "https://loopfreight.xyz/storage/driver_ids/qk9pxhUMCtrxBqIjzVKQ2nePVLFEe9xA3g6lA5Sy.jpg",
                    "national_id_image_url": null,
                    "profile_photo_url": "https://loopfreight.xyz/storage/driver_profiles/l32XVnsdDHVFwyaeoy7mHJEjmDEQSGKglG31DlSx.jpg",
                    "transport_mode_details": {
                        "id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e",
                        "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
                        "partner_id": null,
                        "type": "van",
                        "manufacturer": "Toyota",
                        "model": "Haice",
                        "registration_number": "ABC123XYZ",
                        "year_of_manufacture": "2022",
                        "color": "white",
                        "passenger_capacity": 7,
                        "max_weight_capacity": "500.00",
                        "photo_path": null,
                        "registration_document": "transport_documents/mr71BPq4sr78ERD1sUFsgMqsiQjbgkjZ3bkbXkgt.jpg",
                        "created_at": "2025-06-26T21:36:40.000000Z",
                        "updated_at": "2025-06-26T23:24:32.000000Z"
                    }
                },
                 ],
            "first_page_url": "http://localhost:8000/api/platform/partner/drivers?page=1",
            "from": 1,
            "last_page": 2,
            "last_page_url": "http://localhost:8000/api/platform/partner/drivers?page=2",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/platform/partner/drivers?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": "http://localhost:8000/api/platform/partner/drivers?page=2",
                    "label": "2",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/platform/partner/drivers?page=2",
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "next_page_url": "http://localhost:8000/api/platform/partner/drivers?page=2",
            "path": "http://localhost:8000/api/platform/partner/drivers",
            "per_page": 10,
            "prev_page_url": null,
            "to": 10,
            "total": 14
        }
    },
     "partner_drivers": {
        "total": 6,
        "list": {
            "current_page": 1,
            "data": [
                {
                    "id": "01981be2-157a-73b3-af50-1edf675746dc",
                    "user_id": "2c91aec3-5d6f-4c22-9320-b58c19c5b095",
                    "name": "Abraham Abu",
                    "email": "abrahamabu@driver.com",
                    "phone": "+2347011334411",
                    "whatsapp_number": "+2347011334411",
                    "date_of_birth": "1987-01-19",
                    "years_of_experience": "9",
                    "address": "Lekki,Lagos",
                    "status": "inactive",
                    "application_status": "review",
                    "transport_mode": "van",
                    "driver_license_number": "DL123456ATATK",
                    "license_expiry_date": "2026-12-18T00:00:00.000000Z",
                    "license_image_path": "licenses/NGj5IUROsLjQU3ZGiMJTby0ElySVVCcjlLER0W8P.jpg",
                    "national_id_number": "123456789ATATK",
                    "national_id_image_path": "national_ids/uyvlQKc414gFOvcYNrUsUaUMQGhVverz2U9TiqFy.jpg",
                    "profile_photo": "profile_photos/Ego6liiCVjWWULXKVDsXMS01SdiNzFZFnabh52rA.jpg",
                    "latitude": null,
                    "longitude": null,
                    "bank_name": "Shanono Bank",
                    "account_name": "Abraham Abu",
                    "account_number": "0192456788",
                    "created_at": "2025-07-18T04:54:18.000000Z",
                    "updated_at": "2025-07-18T04:54:18.000000Z",
                    "gender": "male",
                    "next_of_kin_name": "Zainab Abu",
                    "next_of_kin_phone": "+2349073445599",
                    "license_image_url": "https://loopfreight.xyz/storage/licenses/NGj5IUROsLjQU3ZGiMJTby0ElySVVCcjlLER0W8P.jpg",
                    "national_id_image_url": "https://loopfreight.xyz/storage/national_ids/uyvlQKc414gFOvcYNrUsUaUMQGhVverz2U9TiqFy.jpg",
                    "profile_photo_url": "https://loopfreight.xyz/storage/profile_photos/Ego6liiCVjWWULXKVDsXMS01SdiNzFZFnabh52rA.jpg",
                    "transport_mode_details": {
                        "id": "01981be2-1589-73c5-927b-2a27f60bbf25",
                        "driver_id": "01981be2-157a-73b3-af50-1edf675746dc",
                        "partner_id": "01981be2-0c12-707e-b50c-56b531fefebc",
                        "type": "van",
                        "manufacturer": "Tata Motors",
                        "model": "TATAMV3459",
                        "registration_number": "TATAC123VXML",
                        "year_of_manufacture": "2022",
                        "color": "Black",
                        "passenger_capacity": 7,
                        "max_weight_capacity": "600.00",
                        "photo_path": "transport_photos/UaZd074Ir1HavYErMSxkYFew0zbVHtG3Z5U1WWdT.jpg",
                        "registration_document": "transport_documents/DoaXrduq778MTRtmbUVEFaTtIys6Wuj1YMSpTf0g.jpg",
                        "created_at": "2025-07-18T04:54:18.000000Z",
                        "updated_at": "2025-07-18T04:54:18.000000Z"
                    }
                },
                ],
            "first_page_url": "http://localhost:8000/api/platform/partner/drivers?page=1",
            "from": 1,
            "last_page": 1,
            "last_page_url": "http://localhost:8000/api/platform/partner/drivers?page=1",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/platform/partner/drivers?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "next_page_url": null,
            "path": "http://localhost:8000/api/platform/partner/drivers",
            "per_page": 10,
            "prev_page_url": null,
            "to": 6,
            "total": 6
        }
    }
}

```

### 52. Admin Account Shanono Debt Owed

-   **URL:** `/debt/by-shanono`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/debt/by-shanono\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Banking reconciliation fetched.",
    "data": {
        "total_amount": "15000.00",
        "currency": "NGN",
        "total_deliveries": 8,
        "payments": {
            "current_page": 1,
            "data": [
                {
                    "id": "3500109a-c89b-47d6-8c9e-4f89c59f8421",
                    "delivery_id": "0198f294-b361-72aa-8e15-72a8417314d3",
                    "user_id": "f93cb646-2586-4636-8db8-99f5c094a123",
                    "api_client_id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
                    "status": "paid",
                    "reference": "BANK-68B0C9E84D7FF",
                    "amount": "2500.00",
                    "currency": "NGN",
                    "gateway": null,
                    "callback_url": null,
                    "meta": {
                        "banking_flow": true
                    },
                    "created_at": "2025-08-28T21:28:08.000000Z",
                    "updated_at": "2025-08-28T21:28:08.000000Z",
                    "delivery": {
                        "id": "0198f294-b361-72aa-8e15-72a8417314d3",
                        "api_client_id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
                        "customer_name": "Shanono Bank",
                        "customer_id": "f93cb646-2586-4636-8db8-99f5c094a123",
                        "receiver_name": "Mr Mathew",
                        "receiver_phone": "08123456734",
                        "sender_name": "Shanono Bank",
                        "sender_phone": "+2348000322367",
                        "package_type": "document",
                        "other_package_type": null,
                        "pickup_location": "No.3 John Great Court, Chevron, Alternative Rte, Lekki, Lagos.",
                        "pickup_latitude": "6.4502151",
                        "pickup_longitude": "3.5405451",
                        "dropoff_location": "Ikorodu,NIGERIA",
                        "dropoff_latitude": "6.6194131",
                        "dropoff_longitude": "3.5104537",
                        "distance_km": "55.98",
                        "duration_minutes": 68,
                        "mode_of_transportation": "bike",
                        "delivery_type": "standard",
                        "package_description": "ATM CARD",
                        "package_weight": 1.5,
                        "delivery_date": "2025-08-29",
                        "delivery_time": "09:00",
                        "tracking_number": "LPF-20250828-68B0C9E840628",
                        "subtotal": "2500.00",
                        "tax": "0.00",
                        "total_price": "2500.00",
                        "estimated_days": 1,
                        "status": "booked",
                        "created_at": "2025-08-28T21:28:08.000000Z",
                        "updated_at": "2025-08-28T21:28:08.000000Z",
                        "driver_id": "0198d781-b18b-7085-ae89-6c478c029672",
                        "transport_mode_id": "0198d786-aafe-7108-bf3a-f8c43d6b1e5d",
                        "partner_id": null,
                        "investor_id": null,
                        "customer_email": null,
                        "customer_phone": "+2348000322367",
                        "customer_whatsapp_number": "+2348000322367",
                        "external_reference": null,
                        "source_channel": null,
                        "external_customer_ref": null
                    }
                },
            ],
            "first_page_url": "http://localhost:8000/api/debt/by-shanono?page=1",
            "from": 1,
            "last_page": 1,
            "last_page_url": "http://localhost:8000/api/debt/by-shanono?page=1",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/debt/by-shanono?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "next_page_url": null,
            "path": "http://localhost:8000/api/debt/by-shanono",
            "per_page": 10,
            "prev_page_url": null,
            "to": 8,
            "total": 8
        },
        "fund_reconciliation": {
            "id": "0198ecae-b8fc-70c8-994b-5f3f45e8afd2",
            "api_client_id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
            "total_amount_owed": "15000.00",
            "paid_amount": "13000.00",
            "balance_owed": "2000.00",
            "received_amount": "13000.00",
            "status": "Partly_Paid_off",
            "created_at": "2025-08-27T17:58:50.000000Z",
            "updated_at": "2025-09-01T21:00:40.000000Z"
        }
    }
}
```

### 53. Admin View Funds Reconciliation Table

-   **URL:** `/view/fund-reconciliations`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/fund-reconciliations\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Fund reconciliations fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "0198ecae-b8fc-70c8-994b-5f3f45e8afd2",
                "api_client_id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
                "total_amount_owed": "15000.00",
                "paid_amount": "13000.00",
                "balance_owed": "2000.00",
                "received_amount": "13000.00",
                "status": "Partly_Paid_off",
                "created_at": "2025-08-27T17:58:50.000000Z",
                "updated_at": "2025-09-01T21:00:40.000000Z",
                "api_client": {
                    "id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
                    "name": "Shanono Bank Partner - Sandbox",
                    "api_key": "DKt8al1vWsNHNnEtgkQQsvVlzF6OOKuu17mltyVC",
                    "environment": "sandbox",
                    "active": true,
                    "ip_whitelist": "[\"127.0.0.1\"]",
                    "created_at": "2025-08-22T12:50:38.000000Z",
                    "updated_at": "2025-09-04T07:15:42.000000Z",
                    "is_blocked": 1
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/view/fund-reconciliations?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/view/fund-reconciliations?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/fund-reconciliations?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/view/fund-reconciliations",
        "per_page": 10,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    }
}
```

### 54. Admin Received Funds From Shananono

-   **URL:** `/fund-reconciliations/{Funds_Rec_Id}/receive`
-   **Method:** `POST`
-   **Request Body:**

| Parameter       | Type    | Required | Description  |
| --------------- | ------- | -------- | ------------ |
| received_amount | decimal | Yes      | E.g 12000.00 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/fund-reconciliations/{Funds_Rec_Id}/receive \
-H "Content-Type: application/json" \

## SAMPLE FAILED RESPONSE
{
    "success": false,
    "type": null,
    "message": "Received amount must equal paid amount"
}
or this
{
    "success": false,
    "type": null,
    "message": "This fund reconciliation has already been received."
}

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Fund reconciliation updated",
    "data": {
        "fund_id": "0198ecae-b8fc-70c8-994b-5f3f45e8afd2",
        "api_client": "Shanono Bank Partner - Sandbox",
        "received_amount_delta": 14000,
        "received_amount": 14000,
        "paid_amount": 14000,
        "total_amount_owed": 15000,
        "balance_owed": 1000,
        "status": "Partly_Paid_off"
    }
}
```

### 55. Admin View All Api Clients

-   **URL:** `/view/api-clients`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/api-clients\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "API clients retrieved successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "30357a47-ee88-4eff-bf19-286dc4f347ee",
                "name": "External Partner - Production",
                "api_key": "uhoITiN67FGhXKOKCjaGcnnLxZCD9OdgSge6HlHn",
                "environment": "production",
                "active": true,
                "ip_whitelist": [
                    "127.0.0.1"
                ],
                "created_at": "2025-08-22T12:50:38.000000Z",
                "updated_at": "2025-09-17T13:35:49.000000Z",
                "is_blocked": 0,
                "CUSTOMER_ID": "373add09-10fa-42b5-b8aa-374a767358c9"
            },
            {
                "id": "58da42e7-798f-4890-9cc4-8a257cac44d3",
                "name": "Shanono Bank Partner - Production",
                "api_key": "YXe4cSMKvZpqZ0zeLkBDpFaFXIhZhR4sQQOYpalW",
                "environment": "production",
                "active": true,
                "ip_whitelist": [
                    "127.0.0.1"
                ],
                "created_at": "2025-08-22T12:50:38.000000Z",
                "updated_at": "2025-09-17T13:35:49.000000Z",
                "is_blocked": 0,
                "CUSTOMER_ID": "f93cb646-2586-4636-8db8-99f5c094a123"
            },
            {
                "id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
                "name": "Shanono Bank Partner - Sandbox",
                "api_key": "El1snsXFwnURY3teOqngA8YQBMixEJn7Qt4gl2OQ",
                "environment": "sandbox",
                "active": true,
                "ip_whitelist": [
                    "127.0.0.1"
                ],
                "created_at": "2025-08-22T12:50:38.000000Z",
                "updated_at": "2025-09-17T13:35:49.000000Z",
                "is_blocked": 0,
                "CUSTOMER_ID": "f93cb646-2586-4636-8db8-99f5c094a123"
            },
            {
                "id": "efc9a79c-6f0d-49eb-a0ac-7d8f5feef699",
                "name": "External Partner - Sandbox",
                "api_key": "QmUXa9zYttSlYsR6INCxfwWJCVyyIxGNbawb9Q0c",
                "environment": "sandbox",
                "active": true,
                "ip_whitelist": [
                    "127.0.0.1"
                ],
                "created_at": "2025-08-22T12:50:38.000000Z",
                "updated_at": "2025-09-17T13:35:49.000000Z",
                "is_blocked": 0,
                "CUSTOMER_ID": "373add09-10fa-42b5-b8aa-374a767358c9"
            }
        ],
        "first_page_url": "http://localhost:8000/api/view/api-clients?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/view/api-clients?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/api-clients?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/view/api-clients",
        "per_page": 10,
        "prev_page_url": null,
        "to": 4,
        "total": 4
    }
}
```

### 56. Admin Block Api Clients

-   **URL:** `/admin/block/api-client`
-   **Method:** `POST`
-   **Request Body:**

| Parameter     | Type   | Required | Description                              |
| ------------- | ------ | -------- | ---------------------------------------- |
| api_client_id | string | Yes      | E.g d53588f4-4628-410a-ad78-d2ed3fa48c57 |
| block         | string | Yes      | E.g true , false                         |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/block/api-client \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "API client blocked successfully.",
    "data": {
        "id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
        "name": "Shanono Bank Partner - Sandbox",
        "api_key": "DKt8al1vWsNHNnEtgkQQsvVlzF6OOKuu17mltyVC",
        "environment": "sandbox",
        "active": true,
        "ip_whitelist": "[\"127.0.0.1\"]",
        "created_at": "2025-08-22T12:50:38.000000Z",
        "updated_at": "2025-09-04T09:07:17.000000Z",
        "is_blocked": 1
    }
}
Or
{
    "success": true,
    "message": "API client unblocked successfully.",
    "data": {
        "id": "d53588f4-4628-410a-ad78-d2ed3fa48c57",
        "name": "Shanono Bank Partner - Sandbox",
        "api_key": "DKt8al1vWsNHNnEtgkQQsvVlzF6OOKuu17mltyVC",
        "environment": "sandbox",
        "active": true,
        "ip_whitelist": "[\"127.0.0.1\"]",
        "created_at": "2025-08-22T12:50:38.000000Z",
        "updated_at": "2025-09-04T08:49:34.000000Z",
        "is_blocked": 0
    }
}

```

### 57. Admin Mark Shaonon Delivery As Completed

-   **URL:** `/admin/mark-shanono-delivery-completed`
-   **Method:** `POST`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/admin/mark-shanono-delivery-completed \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "1 deliveries marked as completed and commissions released.",
    "data": null
}
Or IF NO DELIVERY
{
    "success": true,
    "message": "No new deliveries found to complete. All eligible deliveries are already completed.",
    "data": 0
}

```

### 58. Admin Remove Permmissions From Role

NOTE: ONLY AN ADMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/remove-permissions-from-role`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                                            |
| ----------- | ------ | -------- | ---------------------------------------------------------------------- |
| role        | string | Yes      | Name of the role to assign permissions to eg. Admin                    |
| permissions | array  | Yes      | List of permission names to create (if missing) and assign to the role |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/remove-permissions-from-role\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Permissions removed from role successfully.",
    "data": {
        "role": "customer_care",
        "permissions_removed": [
            "remove-permissions"
        ]
    }
}
```

### 59. Admin View All Disputes

-   **URL:** `/admin/view-all-disputes`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/admin/view-all-disputes\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Disputes fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01987a2c-7bd7-70d3-886b-897b36ec7520",
                "user_id": "38aea052-344f-4538-b488-f862a9bf7c94",
                "title": "Delivery Not delivered",
                "description": "Delay in delivery",
                "tracking_number": "LPF-20250730-6889A5915FA44",
                "driver_contact": null,
                "status": "pending",
                "attachment_path": "disputes/X99g2roPvgETEu06XwKGi1fmsQTgu5qriZHGSHpC.jpg",
                "created_at": "2025-08-05T12:19:52.000000Z",
                "updated_at": "2025-08-05T12:19:52.000000Z",
                "image_url": "http://localhost:8000/storage/disputes/X99g2roPvgETEu06XwKGi1fmsQTgu5qriZHGSHpC.jpg",
                "user": {
                    "id": "38aea052-344f-4538-b488-f862a9bf7c94",
                    "name": "Isreal One",
                    "email": "isrealone@example.com",
                    "phone": null,
                    "email_verified_at": "2025-07-30T04:50:42.000000Z",
                    "phone_verified_at": null,
                    "bank_name": null,
                    "account_name": null,
                    "account_number": null,
                    "created_at": "2025-07-30T04:49:32.000000Z",
                    "updated_at": "2025-07-30T04:50:42.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null,
                    "has_updated_name_once": 0,
                    "image_url": null
                }
            },
            {
                "id": "01987a2a-09bf-711e-bc2d-b72ae3b97dc0",
                "user_id": "38aea052-344f-4538-b488-f862a9bf7c94",
                "title": "Delivery Not delivered",
                "description": "Delay in delivery",
                "tracking_number": "LPF-20250716-6877CFCBB29F1",
                "driver_contact": null,
                "status": "pending",
                "attachment_path": "disputes/kw18x1l6dkrgxOrwUayMP6WmfMD2GpUM5OMTzWxo.jpg",
                "created_at": "2025-08-05T12:17:12.000000Z",
                "updated_at": "2025-08-05T12:17:12.000000Z",
                "image_url": "http://localhost:8000/storage/disputes/kw18x1l6dkrgxOrwUayMP6WmfMD2GpUM5OMTzWxo.jpg",
                "user": {
                    "id": "38aea052-344f-4538-b488-f862a9bf7c94",
                    "name": "Isreal One",
                    "email": "isrealone@example.com",
                    "phone": null,
                    "email_verified_at": "2025-07-30T04:50:42.000000Z",
                    "phone_verified_at": null,
                    "bank_name": null,
                    "account_name": null,
                    "account_number": null,
                    "created_at": "2025-07-30T04:49:32.000000Z",
                    "updated_at": "2025-07-30T04:50:42.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null,
                    "has_updated_name_once": 0,
                    "image_url": null
                }
            },
            {
                "id": "019855d5-6a15-71e3-bff1-4f0dd685679b",
                "user_id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
                "title": "Delivery Not delivered",
                "description": "Delay in delivery",
                "tracking_number": "LPF-20250716-6877CFCBB29F1",
                "driver_contact": null,
                "status": "pending",
                "attachment_path": "disputes/dDH65SVZZdU1hy5tolL9cpQUvFSeob0ipxry0qMA.jpg",
                "created_at": "2025-07-29T10:58:26.000000Z",
                "updated_at": "2025-07-29T10:58:26.000000Z",
                "image_url": "http://localhost:8000/storage/disputes/dDH65SVZZdU1hy5tolL9cpQUvFSeob0ipxry0qMA.jpg",
                "user": {
                    "id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
                    "name": "Purple Dev",
                    "email": "purpledev@gmail.com",
                    "phone": null,
                    "email_verified_at": null,
                    "phone_verified_at": null,
                    "bank_name": null,
                    "account_name": null,
                    "account_number": null,
                    "created_at": "2025-07-18T10:24:53.000000Z",
                    "updated_at": "2025-07-18T10:24:53.000000Z",
                    "otp_code": "150071",
                    "otp_expires_at": "2025-07-18 10:34:53",
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null,
                    "has_updated_name_once": 0,
                    "image_url": null
                }
            },
            {
                "id": "019837d4-5391-709b-89f1-6230f4229e63",
                "user_id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
                "title": "Delivery Not delivered",
                "description": "Delay in delivery",
                "tracking_number": "LPF-20250716-6877CFCBB29F1",
                "driver_contact": null,
                "status": "resolved",
                "attachment_path": "disputes/35JUO4ba5L66EuC9tUVlWUvSpz7NCM8DlgzMxR5Y.jpg",
                "created_at": "2025-07-23T15:08:38.000000Z",
                "updated_at": "2025-07-24T08:01:33.000000Z",
                "image_url": "http://localhost:8000/storage/disputes/35JUO4ba5L66EuC9tUVlWUvSpz7NCM8DlgzMxR5Y.jpg",
                "user": {
                    "id": "3cd86276-2953-45f7-b1f5-02de6ff5e8c5",
                    "name": "Purple Dev",
                    "email": "purpledev@gmail.com",
                    "phone": null,
                    "email_verified_at": null,
                    "phone_verified_at": null,
                    "bank_name": null,
                    "account_name": null,
                    "account_number": null,
                    "created_at": "2025-07-18T10:24:53.000000Z",
                    "updated_at": "2025-07-18T10:24:53.000000Z",
                    "otp_code": "150071",
                    "otp_expires_at": "2025-07-18 10:34:53",
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null,
                    "has_updated_name_once": 0,
                    "image_url": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/admin/view-all-disputes?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/admin/view-all-disputes?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/admin/view-all-disputes?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/admin/view-all-disputes",
        "per_page": 10,
        "prev_page_url": null,
        "to": 4,
        "total": 4
    }
}
```

### 60. Admin Create Investment Plans

NOTE: ONLY AN ADMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/create/investment-plans`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                                            |
| ----------- | ------ | -------- | ---------------------------------------------------------------------- |
| name        | string | Yes      | Name eg. Standard, Premium, Executive                                  |
| amount      | string | Yes      | Amount eg. 50000.00,1000,000.00,200,000.00                             |
| label       | string | Yes      | Label eg. standard, premium, executive                                 |


-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/create/investment-plans\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Plan created",
    "data": {
        "name": "Executive",
        "amount": 200000,
        "label": "executive",
        "id": "0199516d-d728-73e5-ad22-afd75da03781",
        "updated_at": "2025-09-16T07:29:37.000000Z",
        "created_at": "2025-09-16T07:29:37.000000Z"
    }
}
```

### 61. Admin Update Investment Plans

NOTE: ONLY AN ADMIN IS ALLOWED TO CREATE ROLES AND PERMISSIONS

-   **URL:** `/update/investment-plans/{id}`
-   **Method:** `PUT`
-   **Request Body:**

| Parameter   | Type   | Required | Description                                                            |
| ----------- | ------ | -------- | ---------------------------------------------------------------------- |
| name        | string | Yes      | Name eg. Standard, Premium, Executive                                  |
| amount      | string | Yes      | Amount eg. 50000.00,1000,000.00,200,000.00                             |
| label       | string | Yes      | Label eg. standard, premium, executive                                 |


-   **Sample Request:**

```bash
curl -X PUT http://127.0.0.1:8000/api/update/investment-plans/{id}\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Plan updated",
    "data": {
        "id": "0199516c-3711-7154-a27b-5c3d6c7cb926",
        "name": "Standard",
        "amount": 50000,
        "label": "standard",
        "created_at": "2025-09-16T07:27:50.000000Z",
        "updated_at": "2025-09-16T07:33:50.000000Z"
    }
}
```


### 62. Admin View Investment Plans

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/view/investment-plans`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/investment-plans \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Plans fetched",
    "data": [
        {
            "id": "0199516d-520c-70b3-87a0-042bd72c6d3a",
            "label": "Premium – ₦100,000.00",
            "value": "0199516d-520c-70b3-87a0-042bd72c6d3a",
            "amount": "100000.00"
        },
        {
            "id": "0199516d-d728-73e5-ad22-afd75da03781",
            "label": "Executive – ₦200,000.00",
            "value": "0199516d-d728-73e5-ad22-afd75da03781",
            "amount": "200000.00"
        },
        {
            "id": "019951b7-569f-720b-90ad-c2f76d10c74d",
            "label": "Standard – ₦50,000.00",
            "value": "019951b7-569f-720b-90ad-c2f76d10c74d",
            "amount": "50000.00"
        }
    ]
}

```

### 63. Admin Delete Investment Plans

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/delete/investment-plans/{id}`
-   **Method:** `DELETE`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X DELETE http://127.0.0.1:8000/api/delete/investment-plans/{id} \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Plan deleted",
    "data": null
}

```

### 64. Admin View Payouts

NOTE:: YOU MUST BE LOGIN AS AN ADMIN TO CREATE A USER

-   **URL:** `/view/payouts`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/payouts \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Payouts retrieved successfully",
    "data": {
        "data": [
            {
                "id": "01995dd6-0c6c-7026-bc94-7c54160de328",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "2000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T17:18:53.000000Z",
                "updated_at": "2025-09-18T17:18:53.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dc6-6de7-718e-829c-b71988227a46",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "1000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T17:01:49.000000Z",
                "updated_at": "2025-09-18T17:01:49.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dc2-4f92-70c9-ba5b-8c2b26d7b768",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "3500.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:57:19.000000Z",
                "updated_at": "2025-09-18T16:57:19.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dc1-2fb1-7057-9e1c-c8ef11b06f0e",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "2500.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:56:05.000000Z",
                "updated_at": "2025-09-18T16:56:05.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dbf-6eca-71a3-922b-b843f5e9d4c5",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "10000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:54:10.000000Z",
                "updated_at": "2025-09-18T16:54:10.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dad-62b7-7041-a688-dbd948e2db91",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "5000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:34:28.000000Z",
                "updated_at": "2025-09-18T16:34:28.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995dab-2f64-7150-b67b-9eb9e6dfcdfa",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "10000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:32:03.000000Z",
                "updated_at": "2025-09-18T16:32:03.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            },
            {
                "id": "01995da4-f12a-736f-a88f-aa8c9007b092",
                "user_id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                "driver_id": null,
                "partner_id": null,
                "investor_id": null,
                "amount": "10000.00",
                "bank_name": "United Bank Of Africa",
                "account_number": "2061147106",
                "currency": "NGN",
                "status": "pending",
                "provider_reference": null,
                "created_at": "2025-09-18T16:25:14.000000Z",
                "updated_at": "2025-09-18T16:25:14.000000Z",
                "user": {
                    "id": "8a4f6548-fe9a-4d33-822f-91efa378ab3a",
                    "name": "AMADI SYLVIA NKECHINYERE",
                    "email": "gracia@example.com",
                    "phone": null,
                    "whatsapp_number": null
                }
            }
        ],
        "links": {
            "first": "http://localhost:8000/api/view/payouts?page=1",
            "last": "http://localhost:8000/api/view/payouts?page=1",
            "prev": null,
            "next": null
        },
        "meta": {
            "current_page": 1,
            "from": 1,
            "last_page": 1,
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/view/payouts?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "path": "http://localhost:8000/api/view/payouts",
            "per_page": 10,
            "to": 8,
            "total": 8
        }
    }
}

```

## Table of Contents For Driver

-   [Driver Login](#1-Driver-Login)
-   [Driver Application Form](#2-Driver-Application-Form)
-   [Driver List Of Deliveries](#3-Driver-List-Of-Deliveries)
-   [Driver Accept Delivery](#4-Driver-Accept-Delivery)
-   [Driver Mark Delivery As Delivered](#5-Driver-Mark-Delivery-As-Delivered)
-   [Driver Update Location](#6-Driver-Update-Location)
-   [List Of Banks](#7-List-Of-Banks)
-   [Bank Verify Account Name](#8-Bank-Verify-Account-Name)
-   [Driver Earnings](#9-Driver-Earnings)
-   [Driver Live Track Delivery Pickup Location For Direction](#10-Driver-Live-Track-Delivery-Pickup-Location-For-Direction)
-   [Driver Delivery Counts](#11-Driver-Delivery-Counts)
-   [Driver View Ratings](#12-Driver-View-Ratings)




---

### 1. Driver Login

NOTE: You must verify at least one contact method (email or phone or whatsapp_number) BEFORE YOU CAN LOGIN

-   **URL:** `/login`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |
| password   | string | Yes      | Password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN EMAIL OR PASSWORD IS NOT VERIFIED
{
    "success": false,
    "type": "unverified",
    "message": "Please verify your account before logging in."
}

## SAMPLE RESPONSE FOR SUCCESSFULL LOGIN
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "fb9001cc-0641-4521-bc53-73048726ce97",
            "name": "Treasure Monica",
            "email": null,
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-06-12T23:46:01.000000Z",
            "updated_at": "2025-06-13T00:03:02.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": "+2347031010000",
            "whatsapp_number_verified_at": "2025-06-13 00:01:35",
            "image": null
        },
           "roles": [
                {
                    "id": 3,
                    "name": "driver",
                    "guard_name": "api",
                    "created_at": "2025-06-13T12:07:09.000000Z",
                    "updated_at": "2025-06-13T12:07:09.000000Z",
                    "pivot": {
                        "model_type": "App\Models\User",
                        "model_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                        "role_id": 3
                    }
                }
            ]
        },
        "role": "driver",
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiIzNWRlNzFkYWJlMDI2NzRiNGI0Y2EwODdlNWIxYmNjNThkOWQyZmY0YjcyYjZjNDExYWM4NjBlOGFiNWU3NzAyMzc5ODU0MTk3MmZjYTBhNiIsImlhdCI6MTc1MDY2ODY1NS4yMjM4MjUsIm5iZiI6MTc1MDY2ODY1NS4yMjM4MzIsImV4cCI6MTc4MjIwNDY1NS4xOTcyMzIsInN1YiI6ImZiOTAwMWNjLTA2NDEtNDUyMS1iYzUzLTczMDQ4NzI2Y2U5NyIsInNjb3BlcyI6W119.muKPeSpFKPftCqpbTZaZNDJwe-VXYAsZDFAgy-L6kp8FdxZJDP7xSv88SHqg_8xz0UTdKNrAzRPUhqOR-uam0mcoAMHdEM1Iw9k1G9yfogHrRPfc4f01TMcZu6wybvI9MWRPUAr-Q02kEk2GPmyo2o5p1za35BjJzVaUZ71Sey-tzh0ujNLUXDfSGoXd3X5dbbUUj2CcvgjM2Z8qvRLJ532jujLnIHM73MOQyp6RZ9zMyrJX0nd4T02nNItWtDLWC088iCmdqOM98v2NcdqsuLS0AHHGf9E-7HuQ1XFekyMV5Z7vyKPFnqb5QsxpIpTy_hh92rOW7zl7Dhe6rOrwwu9XpYkDbXAby5eDZOwiGV7gmDq-sJfaKyoLgecQgUCiTukqlaZjOw5hTKVVuja8SrQqWIzv4aSr0NUfDIwoW2XAqqTzNeJfacZiLAHsCMcVGx2a9Elhdjg8T_bNtRn9ouMbL6Ejpszl_UG2uGcEUrG1IeRnFmtbp3qNmNfWuzmy3Z_TcoPVL6HD1J4khUqJk3GlDFrSHcWx1VyidHbjk6FuBqK74u6bVAYKl7tViYUOOFDvgjjiJ1KQun4Yf9_x3opAb-lW7h3nuS3BAKCtIoqFqkPa2yTBcWWg1u5o0Leo7djsA--KlvAby-5PvBstDHbqqvhCQfEL8HBAkaBMxIA"
    }
}
```

### 2. Driver Application Form

-   **URL:** `/driver/apply`
-   **Method:** `POST`
-   **Request Body:**

| Parameter             | Type    | Required | Description                                               |
| --------------------- | ------- | -------- | --------------------------------------------------------- |
| address               | string  | Yes      | residential address of the driver                         |
| transport_mode        | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| gender                | string  | Yes      | male,female or others                                     |
| driver_license_number | string  | Yes      | Driver License Number                                     |
| license_expiry_date   | date    | Yes      | License expiry date (must be 4+ months ahead if provided) |
| license_image         | file    | Yes      | Image of driver's license (jpeg, png, jpg)                |
| national_id_number    | string  | Yes      | National ID Number                                        |
| national_id_image     | file    | Yes      | National ID image (jpeg, png, jpg)                        |
| profile_photo         | file    | Yes      | Passport photo of the driver (jpeg, png, jpg)             |
| latitude              | float   | No       | Current Latitude                                          |
| longitude             | float   | No       | Current Longitude                                         |
| bank_name             | string  | Yes      | Driver's Bank Name                                        |
| account_name          | string  | Yes      | Account Name For Payment                                  |
| account_number        | string  | Yes      | Account Number For Payment                                |
| date_of_birth         | date    | Yes      | Date Of Birth eg. 1990-06-15                              |
| years_of_experience   | integer | Yes      | Number of years of driving experience                     |
| next_of_kin_name      | string  | Yes      | Full Name of next of kin                                  |
| next_of_kin_phone     | string  | Yes      | Next of kin phone number                                  |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/driver/apply \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE FOR DRIVER APPLICATION
{
    "success": true,
    "message": "Driver application submitted successfully",
    "data": {
        "user_id": "f9e36445-415f-4229-a078-74d2b34de64b",
        "name": "Peace Ngeri",
        "gender": null,
        "email": "peacengeri@loopfrieght.com",
        "phone": null,
        "whatsapp_number": null,
        "address": "123 Main Street",
        "transport_mode": "van",
        "status": "inactive",
        "driver_license_number": "ABCD123456",
        "license_expiry_date": "2025-12-31T00:00:00.000000Z",
        "license_image_path": "https://loopfreight.xyz//storage/driver_ids/Y0WzXJBiGB09jR2OynIJ2iBnnMZUmeql43kRxxgh.jpg",
        "national_id_number": "1234567890",
        "national_id_image_path": null,
        "profile_photo": "https://loopfreight.xyz//storage/driver_profiles/Fz6aSsyTGNwTVMVRwM42k0t9QZRDL2NHvmMSUHQl.jpg",
        "latitude": null,
        "longitude": null,
        "bank_name": "Guaranty trust Bank",
        "account_name": "Paul Okoye",
        "account_number": "0048457869",
        "years_of_experience": "4",
        "next_of_kin_name": "Jane Doe",
        "next_of_kin_phone": "+2347089342567",
        "id": "0197af3c-2583-7122-bf73-f02bc8ced805",
        "updated_at": "2025-06-27T02:34:04.000000Z",
        "created_at": "2025-06-27T02:34:04.000000Z"
    }
}

```

### 3. Driver List Of Deliveries

-   **URL:** `/driver/assigned-deliveries`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/driver/assigned-deliveries\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "All deliveries assigned to the driver retrieved.",
    "data": {
        "deliveries": {
            "current_page": 1,
            "data": [
                {
                    "id": "0197dd4e-9102-704b-aa1c-ab5e280f7085",
                    "api_client_id": null,
                    "customer_name": null,
                    "customer_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                    "receiver_name": "Isah Mhamud",
                    "receiver_phone": "+2347082014599",
                    "sender_name": "Jenifer Jones",
                    "sender_phone": "+23490977634253",
                    "package_type": "others",
                    "other_package_type": "Vegtables and Fruits",
                    "pickup_location": "Borno,Madugiri, Nigeria",
                    "pickup_latitude": null,
                    "pickup_longitude": null,
                    "dropoff_location": "Bayelsa, Nigeria",
                    "dropoff_latitude": null,
                    "dropoff_longitude": null,
                    "distance_km": null,
                    "duration_minutes": null,
                    "mode_of_transportation": "van",
                    "delivery_type": "standard",
                    "package_description": "Perishable Goods,Please Handle with care",
                    "package_weight": 75.5,
                    "delivery_date": "2025-07-24",
                    "delivery_time": "14:30",
                    "tracking_number": "LPF-20250706-6869CF0396227",
                    "subtotal": "1380730.00",
                    "tax": "103554.75",
                    "total_price": "1484284.75",
                    "estimated_days": 3,
                    "status": "completed",
                    "created_at": "2025-07-06T01:16:43.000000Z",
                    "updated_at": "2025-07-06T02:29:02.000000Z",
                    "driver_id": "0197dd33-d51f-72b6-9e9d-6e82f92409c0",
                    "transport_mode_id": null,
                    "partner_id": null,
                    "investor_id": null,
                    "customer_email": null,
                    "customer_phone": null,
                    "customer_whatsapp_number": null,
                    "external_reference": null,
                    "source_channel": null,
                    "external_customer_ref": null,
                    "transport_mode": null
                }
            ],
            "first_page_url": "http://localhost:8000/api/driver/assigned-deliveries?page=1",
            "from": 1,
            "last_page": 1,
            "last_page_url": "http://localhost:8000/api/driver/assigned-deliveries?page=1",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "active": false
                },
                {
                    "url": "http://localhost:8000/api/driver/assigned-deliveries?page=1",
                    "label": "1",
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "active": false
                }
            ],
            "next_page_url": null,
            "path": "http://localhost:8000/api/driver/assigned-deliveries",
            "per_page": 10,
            "prev_page_url": null,
            "to": 1,
            "total": 1
        }
    }
}
```

### 4. Driver Accept Delivery

-   **URL:** `/driver/deliveries/accept/{id}`
-   **Method:** `POST`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/driver/deliveries/accept/{id}\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery accepted. Status updated to in transit.",
    "data": {
        "id": "0197aea7-5adb-7123-9c40-0874ffa008cf",
        "customer_id": "54afc2c5-bd02-4884-902f-9adc96b5fec6",
        "receiver_name": "King Kay",
        "receiver_phone": "+2347031011573",
        "sender_name": "Richard Mofe",
        "sender_phone": null,
        "package_type": "others",
        "other_package_type": "Vegtables and Fruits",
        "pickup_location": "Accra, Ghana",
        "dropoff_location": "Lagos, Nigeria",
        "mode_of_transportation": "van",
        "delivery_type": "standard",
        "package_description": "Perishable Goods,Please Handle with care",
        "package_weight": 45.5,
        "delivery_date": "2025-07-20",
        "delivery_time": "14:30",
        "tracking_number": "LPF-20250626-685DDD96265CC",
        "subtotal": "68928.00",
        "tax": "24124.80",
        "total_price": "93052.80",
        "estimated_days": 10,
        "status": "in_transit",
        "created_at": "2025-06-26T23:51:32.000000Z",
        "updated_at": "2025-06-27T01:08:19.000000Z",
        "driver_id": "0197ae16-f328-73a3-aa20-c986f665d19c",
        "transport_mode_id": "0197ae2b-e11f-7074-bd1b-c8c7dcf6b24e"
    }
}

```

### 5. Driver Mark Delivery As Delivered

-   **URL:** `/driver/deliveries/{id}/mark-delivered`
-   **Method:** `POST`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/driver/deliveries/{id}/mark-delivered\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Delivery has been delivered. Awaiting sender confirmation.",
    "data": null
}

```

### 6. Driver Update Location

NOTE: You must be logged in as a driver to Update

-   **URL:** `/driver/location/update`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type    | Required | Description                              |
| ----------- | ------- | -------- | ---------------------------------------- |
| latitude    | decimal | Yes      | Eg. 6.6059                               |
| longitude   | decimal | Yes      | Eg. 6.6059                               |
| delivery_id | string  | Yes      | Eg. 01978800-5ba6-7121-8606-e8e8657db8c9 |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/driver/location/update \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Location unchanged (below 30m threshold)",
    "data": {
        "latest": {
            "id": "0198cd55-18a5-73e1-ab3b-e72918835e12",
            "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
            "delivery_id": "0198cd4a-3397-738e-a534-23d39283d07d",
            "latitude": "6.6059000",
            "longitude": "3.3491000",
            "created_at": "2025-08-21T15:52:42.000000Z",
            "updated_at": "2025-08-21T15:52:42.000000Z"
        },
        "history": [
            {
                "id": "0198cd55-18a5-73e1-ab3b-e72918835e12",
                "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
                "delivery_id": "0198cd4a-3397-738e-a534-23d39283d07d",
                "latitude": "6.6059000",
                "longitude": "3.3491000",
                "created_at": "2025-08-21T15:52:42.000000Z",
                "updated_at": "2025-08-21T15:52:42.000000Z"
            }
        ]
    }
}
```

### 7. List Of Banks

-   **URL:** `/banks`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/banks\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Banks fetched successfully",
    "data": [
        {
            "id": 302,
            "name": "9mobile 9Payment Service Bank",
            "slug": "9mobile-9payment-service-bank-ng",
            "code": "120001",
            "longcode": "120001",
            "gateway": "",
            "pay_with_bank": false,
            "supports_transfer": true,
            "available_for_direct_debit": false,
            "active": true,
            "country": "Nigeria",
            "currency": "NGN",
            "type": "nuban",
            "is_deleted": false,
            "createdAt": "2022-05-31T06:50:27.000Z",
            "updatedAt": "2022-06-23T09:33:55.000Z"
        },
        {
            "id": 174,
            "name": "Abbey Mortgage Bank",
            "slug": "abbey-mortgage-bank-ng",
            "code": "404",
            "longcode": "",
            "gateway": null,
            "pay_with_bank": false,
            "supports_transfer": true,
            "available_for_direct_debit": false,
            "active": true,
            "country": "Nigeria",
            "currency": "NGN",
            "type": "nuban",
            "is_deleted": false,
            "createdAt": "2020-12-07T16:19:09.000Z",
            "updatedAt": "2023-09-14T13:02:38.000Z"
        },
        {
            "id": 188,
            "name": "Above Only MFB",
            "slug": "above-only-mfb",
            "code": "51204",
            "longcode": "",
            "gateway": null,
            "pay_with_bank": false,
            "supports_transfer": true,
            "available_for_direct_debit": false,
            "active": true,
            "country": "Nigeria",
            "currency": "NGN",
            "type": "nuban",
            "is_deleted": false,
            "createdAt": "2021-10-13T20:35:17.000Z",
            "updatedAt": "2021-10-13T20:35:17.000Z"
        },
        {
            "id": 627,
            "name": "Abulesoro MFB",
            "slug": "abulesoro-mfb-ng",
            "code": "51312",
            "longcode": "",
            "gateway": null,
            "pay_with_bank": false,
            "supports_transfer": true,
            "available_for_direct_debit": false,
            "active": true,
            "country": "Nigeria",
            "currency": "NGN",
            "type": "nuban",
            "is_deleted": false,
            "createdAt": "2022-08-31T08:26:20.000Z",
            "updatedAt": "2022-08-31T08:26:20.000Z"
        },
```

### 8. Bank Verify Account Name

NOTE: You must be logged in as a driver to Update

-   **URL:** `/bank/verify`
-   **Method:** `POST`
-   **Request Body:**

| Parameter      | Type   | Required | Description |
| -------------- | ------ | -------- | ----------- |
| bank_code      | string | Yes      | Eg. 052     |
| account_number | string | Yes      | Eg. 6.6059  |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/bank/verify \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE

```

### 9. Driver Earnings

-   **URL:** `/driver/earnings`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/driver/earnings\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver earnings fetched successfully",
    "data": {
        "today_earnings": 0,
        "week_earnings": 0,
        "month_earnings": 0,
        "total_earnings": 9193.99,
        "total_trips": 2
    }
}
```

### 10. Driver Live Track Delivery Pickup Location For Direction

-   **URL:** `/show/driver-direction`
-   **Method:** `POST`
-   **Request Body:**

| Parameter             | Type    | Required | Description                                               |
| --------------------- | ------- | -------- | --------------------------------------------------------- |
| pickup_location       | string  | Yes      | Eg. 123 Main Street, Lagos, Nigeria                       |



-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/show/driver-direction \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE FOR DRIVER APPLICATION
{
    "success": true,
    "message": "Directions fetched successfully.",
    "data": {
        "driver_location": {
            "lat": "6.5841200",
            "lng": "3.9833600"
        },
        "pickup_address": "123 Main Street, Lagos, Nigeria",
        "pickup_latitude": null,
        "pickup_longitude": null,
        "distance_km": 88.119,
        "duration_minutes": 105,
        "eta": "2025-09-17T00:44:39.197124Z"
    }
}

```


### 11. Driver Delivery Counts

-   **URL:** `/driver/delivery-counts`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/driver/delivery-counts\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver delivery counts retrieved successfully.",
    "data": {
        "total_active_deliveries": 0,
        "total_completed_deliveries": 1
    }
}

```

### 12. Driver View Ratings

-   **URL:** `/view/driver-ratings`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/view/driver-ratings\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver ratings retrieved successfully.",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": "01995579-dd61-7262-a843-2e0d1127eab9",
                "delivery_id": "0197d644-322d-7240-812f-11d9da68401c",
                "driver_id": "d265d0e8-8e59-4c00-9a22-2a0374dc96e3",
                "customer_id": "4e6b3c5b-7e16-4a8a-8278-6ad26f1a02d7",
                "rating": 4,
                "comment": "Driver was punctual and polite.",
                "created_at": "2025-09-17T02:21:13.000000Z",
                "updated_at": "2025-09-17T02:21:13.000000Z",
                "customer": {
                    "id": "4e6b3c5b-7e16-4a8a-8278-6ad26f1a02d7",
                    "name": "Boma Isokari",
                    "email": "bomaisokari@loopfrieght.com",
                    "phone": null,
                    "email_verified_at": "2025-07-02T23:14:33.000000Z",
                    "phone_verified_at": null,
                    "bank_name": null,
                    "account_name": null,
                    "account_number": null,
                    "created_at": "2025-07-02T23:14:00.000000Z",
                    "updated_at": "2025-07-02T23:14:33.000000Z",
                    "otp_code": null,
                    "otp_expires_at": null,
                    "whatsapp_number": null,
                    "whatsapp_number_verified_at": null,
                    "image": null,
                    "has_updated_name_once": 0,
                    "image_url": null
                },
                "delivery": {
                    "id": "0197d644-322d-7240-812f-11d9da68401c",
                    "api_client_id": null,
                    "customer_name": null,
                    "customer_id": "4e6b3c5b-7e16-4a8a-8278-6ad26f1a02d7",
                    "receiver_name": "Akpabio Efiong",
                    "receiver_phone": "+2347031014599",
                    "sender_name": "Boma Isokari",
                    "sender_phone": null,
                    "package_type": "others",
                    "other_package_type": "Vegtables and Fruits",
                    "pickup_location": "Taraba, Nigeria",
                    "pickup_latitude": null,
                    "pickup_longitude": null,
                    "dropoff_location": "Calabar State, Nigeria",
                    "dropoff_latitude": null,
                    "dropoff_longitude": null,
                    "distance_km": null,
                    "duration_minutes": null,
                    "mode_of_transportation": "van",
                    "delivery_type": "standard",
                    "package_description": "Perishable Goods,Please Handle with care",
                    "package_weight": 75.5,
                    "delivery_date": "2025-07-24",
                    "delivery_time": "14:30",
                    "tracking_number": "LPF-20250704-68680180D3748",
                    "subtotal": 35812.5,
                    "tax": 2685.94,
                    "total_price": 38498.44,
                    "estimated_days": 3,
                    "status": "completed",
                    "created_at": "2025-07-04T16:28:02.000000Z",
                    "updated_at": "2025-07-04T22:09:45.000000Z",
                    "driver_id": "0197be24-2ce5-71b0-b5ad-0e8000df76ae",
                    "driver_assigned_at": null,
                    "transport_mode_id": "0197c61d-31b8-71f1-abc1-fa3a4b463623",
                    "partner_id": null,
                    "investor_id": null,
                    "customer_email": null,
                    "customer_phone": null,
                    "customer_whatsapp_number": null,
                    "external_reference": null,
                    "source_channel": null,
                    "external_customer_ref": null
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/view/driver-ratings?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/view/driver-ratings?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/view/driver-ratings?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/view/driver-ratings",
        "per_page": 10,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    }
}

```

## Table of Contents For Partner

-   [Partner Login](#1-Partner-Login)
-   [Partner Application Form](#2-Partner-Application-Form)
-   [Partner List Of Deliveries](#3-Partner-List-Of-Deliveries)
-   [Partner List Of Drivers](#4-Partner-List-Of-Drivers)
-   [Partner List Of Transport Mode](#5-Partner-List-Of-Transport-Mode)
-   [Partner Add Fleet](#6-Partner-Add-Fleet)
-   [Partner Earnings](#7-Partner-View-Earnings)

---

### 1. Partner Login

NOTE: You must verify at least one contact method (email or phone or whatsapp_number) BEFORE YOU CAN LOGIN

-   **URL:** `/login`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |
| password   | string | Yes      | Password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN EMAIL OR PASSWORD IS NOT VERIFIED
{
    "success": false,
    "type": "unverified",
    "message": "Please verify your account before logging in."
}

## SAMPLE RESPONSE FOR SUCCESSFULL LOGIN
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "fb9001cc-0641-4521-bc53-73048726ce97",
            "name": "Treasure Monica",
            "email": null,
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-06-12T23:46:01.000000Z",
            "updated_at": "2025-06-13T00:03:02.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": "+2347031010000",
            "whatsapp_number_verified_at": "2025-06-13 00:01:35",
            "image": null
        },
           "roles": [
                {
                    "id": 2,
                    "name": "partner",
                    "guard_name": "api",
                    "created_at": "2025-06-13T12:07:09.000000Z",
                    "updated_at": "2025-06-13T12:07:09.000000Z",
                    "pivot": {
                        "model_type": "App\Models\User",
                        "model_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                        "role_id": 2
                    }
                }
            ]
        },
        "role": "partner",
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiIzNWRlNzFkYWJlMDI2NzRiNGI0Y2EwODdlNWIxYmNjNThkOWQyZmY0YjcyYjZjNDExYWM4NjBlOGFiNWU3NzAyMzc5ODU0MTk3MmZjYTBhNiIsImlhdCI6MTc1MDY2ODY1NS4yMjM4MjUsIm5iZiI6MTc1MDY2ODY1NS4yMjM4MzIsImV4cCI6MTc4MjIwNDY1NS4xOTcyMzIsInN1YiI6ImZiOTAwMWNjLTA2NDEtNDUyMS1iYzUzLTczMDQ4NzI2Y2U5NyIsInNjb3BlcyI6W119.muKPeSpFKPftCqpbTZaZNDJwe-VXYAsZDFAgy-L6kp8FdxZJDP7xSv88SHqg_8xz0UTdKNrAzRPUhqOR-uam0mcoAMHdEM1Iw9k1G9yfogHrRPfc4f01TMcZu6wybvI9MWRPUAr-Q02kEk2GPmyo2o5p1za35BjJzVaUZ71Sey-tzh0ujNLUXDfSGoXd3X5dbbUUj2CcvgjM2Z8qvRLJ532jujLnIHM73MOQyp6RZ9zMyrJX0nd4T02nNItWtDLWC088iCmdqOM98v2NcdqsuLS0AHHGf9E-7HuQ1XFekyMV5Z7vyKPFnqb5QsxpIpTy_hh92rOW7zl7Dhe6rOrwwu9XpYkDbXAby5eDZOwiGV7gmDq-sJfaKyoLgecQgUCiTukqlaZjOw5hTKVVuja8SrQqWIzv4aSr0NUfDIwoW2XAqqTzNeJfacZiLAHsCMcVGx2a9Elhdjg8T_bNtRn9ouMbL6Ejpszl_UG2uGcEUrG1IeRnFmtbp3qNmNfWuzmy3Z_TcoPVL6HD1J4khUqJk3GlDFrSHcWx1VyidHbjk6FuBqK74u6bVAYKl7tViYUOOFDvgjjiJ1KQun4Yf9_x3opAb-lW7h3nuS3BAKCtIoqFqkPa2yTBcWWg1u5o0Leo7djsA--KlvAby-5PvBstDHbqqvhCQfEL8HBAkaBMxIA"
    }
}
```

### 2. Partner Application Form

-   **URL:** `/partner/apply`
-   **Method:** `POST`
-   **Request Body:**

| Parameter                             | Type    | Required | Description                                               |
| ------------------------------------- | ------- | -------- | --------------------------------------------------------- |
| partner_info[address]                 | string  | Yes      | residential address of the parteer                        |
| partner_info[business_name]           | string  | Yes      | business name of partner                                  |
| transport_info[type]                  | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| transport_info[manufacturer]          | string  | Yes      | manufacturer eg.Toyota                                    |
| transport_info[model]                 | string  | Yes      | model eg. HAICE                                           |
| transport_info[registration_number]   | string  | Yes      | registration_number ABC123XYZ                             |
| transport_info[year_of_manufacture]   | string  | Yes      | year_of_manufacture eg. 2022                              |
| transport_info[color]                 | string  | Yes      | color eg. white                                           |
| transport_info[passenger_capacity]    | string  | Yes      | passenger_capacity e.g 7                                  |
| transport_info[max_weight_capacity]   | string  | Yes      | max_weight_capacity eg.500                                |
| transport_info[image]                 | file    | Yes      | photo of the mode of transportation (jpeg, png, jpg)      |
| transport_info[registration_document] | file    | Yes      | registration document (jpeg, png, jpg)                    |
| driver_info[name]                     | string  | Yes      | driver full name                                          |
| driver_info[email]                    | string  | Yes      | driver email address                                      |
| driver_info[phone]                    | string  | Yes      | driver phone number                                       |
| driver_info[whatsapp_number]          | string  | Yes      | driver whatsapp_number                                    |
| driver_info[password]                 | string  | Yes      | driver password                                           |
| driver_info[gender]                   | string  | Yes      | driver full gender male or female                         |
| driver_info[address]                  | string  | Yes      | residential address of the driver                         |
| driver_info[transport_mode]           | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| driver_info[driver_license_number]    | string  | Yes      | Driver License Number                                     |
| driver_info[license_expiry_date]      | date    | Yes      | License expiry date (must be 4+ months ahead if provided) |
| driver_info[national_id_number]       | string  | Yes      | National ID Number                                        |
| driver_info[bank_name]                | string  | Yes      | Driver's Bank Name                                        |
| driver_info[account_name]             | string  | Yes      | Account Name For Payment                                  |
| driver_info[account_number]           | string  | Yes      | Account Number For Payment                                |
| driver_info[date_of_birth]            | date    | Yes      | Date Of Birth eg. 1990-06-15                              |
| driver_info[years_of_experience]      | integer | Yes      | Number of years of driving experience                     |
| driver_info[next_of_kin_name]         | string  | Yes      | Full Name of next of kin                                  |
| driver_info[next_of_kin_phone]        | string  | Yes      | Next of kin phone number                                  |
| driver_info[license_image]            | file    | Yes      | Image of driver's license (jpeg, png, jpg)                |
| driver_info[national_id_image]        | file    | Yes      | National ID image (jpeg, png, jpg)                        |
| driver_info[profile_photo]            | file    | Yes      | Passport photo of the driver (jpeg, png, jpg)             |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/partner/apply \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Partner application submitted successfully",
    "data": {
        "partner": {
            "full_name": "Jenifer Jones",
            "email": "jeniferjones@loopfrieght.com",
            "phone": "+23490977634253",
            "business_name": "NV FLEETS NIGERIA LIMITED",
            "address": "Festac Town,Lagos",
            "status": "inactive",
            "application_status": "review",
            "user_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
            "id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
            "updated_at": "2025-07-11T01:26:00.000000Z",
            "created_at": "2025-07-11T01:26:00.000000Z"
        },
        "driver": {
            "user_id": "6c3f1afd-c140-4f5e-805f-58553e08ecb0",
            "name": "Mike Driver",
            "gender": "male",
            "email": "mike@driver.com",
            "phone": "+2348022334455",
            "whatsapp_number": "+2348022334455",
            "address": "Ajah, Lagos",
            "transport_mode": "van",
            "status": "inactive",
            "driver_license_number": "DL1234567",
            "license_expiry_date": "2026-12-31T00:00:00.000000Z",
            "license_image_path": "https://loopfreight.xyz//storage/licenses/l6xQCev24kORDJTs1nFvZ2t2Rvv1HjdNTGWYkGem.jpg",
            "national_id_number": "12345678901",
            "national_id_image_path": "https://loopfreight.xyz//storage/national_ids/ZNddBWVPX1GPM6E6P0Wy5sxu2PauiXsn6ONMFhup.jpg",
            "profile_photo": "https://loopfreight.xyz//storage/profile_photos/PuRSW5aLVVPVcZOIdiGsQL122BsYC3O26pcrgt5W.jpg",
            "latitude": null,
            "longitude": null,
            "bank_name": "Shanono Bank",
            "account_name": "Mike Driver",
            "account_number": "0123456789",
            "date_of_birth": "1990-01-01",
            "years_of_experience": "5",
            "next_of_kin_name": "Janet Driver",
            "next_of_kin_phone": "+2348033445566",
            "id": "0197f716-de74-72bb-aa08-4f367f33458b",
            "updated_at": "2025-07-11T01:26:00.000000Z",
            "created_at": "2025-07-11T01:26:00.000000Z"
        },
        "transport_mode": {
            "driver_id": "0197f716-de74-72bb-aa08-4f367f33458b",
            "partner_id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
            "type": "van",
            "manufacturer": "Chrysla-Pacifica",
            "model": "CG125",
            "registration_number": "ABC123FG",
            "year_of_manufacture": "2023",
            "color": "Black",
            "passenger_capacity": "5",
            "max_weight_capacity": "150",
            "photo_path": "transport_photos/pURpE9HTXLCxlx4YPd5NgaKftGFQDhoHqIv6JSuR.jpg",
            "registration_document": "transport_documents/ruWlVQJus7HnEDvSBcvkj0cvbaydRka2TQkcf06V.jpg",
            "id": "0197f716-de7f-7131-b074-04bbf53e5d1e",
            "updated_at": "2025-07-11T01:26:00.000000Z",
            "created_at": "2025-07-11T01:26:00.000000Z"
        }
    }
}
```

### 3. Partner List Of Deliveries

-   **URL:** `/partner/view-deliveries`
-   **Method:** `GET`
-   **Request Body:**

#### NOPARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://127.0.0.1:8000/api/partner/view-deliveries\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Deliveries fetched successfully.",
    "data": {
        "current_page": 1,
        "data": [],
        "first_page_url": "http://localhost:8000/api/partner/view-deliveries?page=1",
        "from": null,
        "last_page": 1,
        "last_page_url": "http://localhost:8000/api/partner/view-deliveries?page=1",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/partner/view-deliveries?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": null,
        "path": "http://localhost:8000/api/partner/view-deliveries",
        "per_page": 10,
        "prev_page_url": null,
        "to": null,
        "total": 0
    }
}

```

### 4. Partner List Of Drivers

-   **URL:** `/partner/view-drivers`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/partner/view-drivers\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Partner drivers retrieved successfully",
    "data": {
        "total_drivers": 2,
        "drivers": [
            {
                "id": "01982c60-1067-7020-ac7e-95365591cf42",
                "name": "Heavy Driver",
                "email": "heavy@driver.com",
                "phone": "+2349022337755",
                "status": "active",
                "application_status": "approved",
                "profile_photo": "/storage/profile_photos/TMXDGzXGizWSIcnuzdO50yjEJ89IfseuKuXiKIuZ.jpg",
                "transport_mode": {
                    "type": "van",
                    "model": "Nissan-Altima",
                    "registration_number": "ABC123FNSAN",
                    "photo_path": "/storage/transport_photos/5ILL9eG6OIzb4K8IAieyYjCMc1CpxED8CuBDxWaQ.jpg"
                }
            },
            {
                "id": "019827d5-514b-70e7-b1c0-a5f5475f08ea",
                "name": "Kenny Driver",
                "email": "kenny@driver.com",
                "phone": "+2347011334445",
                "status": "active",
                "application_status": "approved",
                "profile_photo": "/storage/profile_photos/esumfqVCwrg9ibh0KlWdzexdv9uUrJsEtbPF1Paj.jpg",
                "transport_mode": {
                    "type": "van",
                    "model": "Mazda-CX-5",
                    "registration_number": "MAZC123VXMK",
                    "photo_path": "/storage/transport_photos/Tq1fTxQQkm7M0z4Dc9Lzmleqg1yOrwIxHHG2yAle.jpg"
                }
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 10,
            "total": 2
        }
    }
}
```

### 5. Partner List Of Transport Mode

-   **URL:** `/partner/view-transport-modes`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/partner/view-transport-modes/\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Partner transport modes retrieved successfully",
    "data": {
        "total_transport_modes": 2,
        "transport_modes": [
            {
                "id": "01982c60-1076-72e1-8546-856a62fcd042",
                "type": "van",
                "manufacturer": "Nissan",
                "model": "Nissan-Altima",
                "registration_number": "ABC123FNSAN",
                "color": "Black",
                "photo_path": "/storage/transport_photos/5ILL9eG6OIzb4K8IAieyYjCMc1CpxED8CuBDxWaQ.jpg",
                "driver": {
                    "id": "01982c60-1067-7020-ac7e-95365591cf42",
                    "name": "Heavy Driver",
                    "phone": "+2349022337755",
                    "status": "active"
                }
            },
            {
                "id": "019827d5-515d-7127-b8e8-88f020cc41d1",
                "type": "van",
                "manufacturer": "Mazda",
                "model": "Mazda-CX-5",
                "registration_number": "MAZC123VXMK",
                "color": "BlUE",
                "photo_path": "/storage/transport_photos/Tq1fTxQQkm7M0z4Dc9Lzmleqg1yOrwIxHHG2yAle.jpg",
                "driver": {
                    "id": "019827d5-514b-70e7-b1c0-a5f5475f08ea",
                    "name": "Kenny Driver",
                    "phone": "+2347011334445",
                    "status": "active"
                }
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 10,
            "total": 2
        }
    }
}

```

### 6. Partner Add Fleet

-   **URL:** `/partner/add-fleet`
-   **Method:** `POST`
-   **Request Body:**

| Parameter                             | Type    | Required | Description                                               |
| ------------------------------------- | ------- | -------- | --------------------------------------------------------- |
| transport_info[type]                  | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| transport_info[manufacturer]          | string  | Yes      | manufacturer eg.Toyota                                    |
| transport_info[model]                 | string  | Yes      | model eg. HAICE                                           |
| transport_info[registration_number]   | string  | Yes      | registration_number ABC123XYZ                             |
| transport_info[year_of_manufacture]   | string  | Yes      | year_of_manufacture eg. 2022                              |
| transport_info[color]                 | string  | Yes      | color eg. white                                           |
| transport_info[passenger_capacity]    | string  | Yes      | passenger_capacity e.g 7                                  |
| transport_info[max_weight_capacity]   | string  | Yes      | max_weight_capacity eg.500                                |
| transport_info[image]                 | file    | Yes      | photo of the mode of transportation (jpeg, png, jpg)      |
| transport_info[registration_document] | file    | Yes      | registration document (jpeg, png, jpg)                    |
| driver_info[name]                     | string  | Yes      | driver full name                                          |
| driver_info[email]                    | string  | Yes      | driver email address                                      |
| driver_info[phone]                    | string  | Yes      | driver phone number                                       |
| driver_info[whatsapp_number]          | string  | Yes      | driver whatsapp_number                                    |
| driver_info[password]                 | string  | Yes      | driver password                                           |
| driver_info[gender]                   | string  | Yes      | driver full gender male or female                         |
| driver_info[address]                  | string  | Yes      | residential address of the driver                         |
| driver_info[transport_mode]           | string  | Yes      | van,bike,bus,car,boat ship,plane                          |
| driver_info[driver_license_number]    | string  | Yes      | Driver License Number                                     |
| driver_info[license_expiry_date]      | date    | Yes      | License expiry date (must be 4+ months ahead if provided) |
| driver_info[national_id_number]       | string  | Yes      | National ID Number                                        |
| driver_info[bank_name]                | string  | Yes      | Driver's Bank Name                                        |
| driver_info[account_name]             | string  | Yes      | Account Name For Payment                                  |
| driver_info[account_number]           | string  | Yes      | Account Number For Payment                                |
| driver_info[date_of_birth]            | date    | Yes      | Date Of Birth eg. 1990-06-15                              |
| driver_info[years_of_experience]      | integer | Yes      | Number of years of driving experience                     |
| driver_info[next_of_kin_name]         | string  | Yes      | Full Name of next of kin                                  |
| driver_info[next_of_kin_phone]        | string  | Yes      | Next of kin phone number                                  |
| driver_info[license_image]            | file    | Yes      | Image of driver's license (jpeg, png, jpg)                |
| driver_info[national_id_image]        | file    | Yes      | National ID image (jpeg, png, jpg)                        |
| driver_info[profile_photo]            | file    | Yes      | Passport photo of the driver (jpeg, png, jpg)             |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/partner/add-fleet \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Driver and transport added for approval",
    "data": {
        "driver": {
            "user_id": "3399daac-88c2-411c-962d-4acf3e026204",
            "name": "Destiny Driver",
            "gender": "male",
            "email": "destiny@driver.com",
            "phone": "+2348022337755",
            "whatsapp_number": "+2348022337755",
            "address": "Ikeja, Lagos",
            "transport_mode": "van",
            "status": "inactive",
            "driver_license_number": "DL1234567AJH",
            "license_expiry_date": "2026-12-23T00:00:00.000000Z",
            "license_image_path": "/storage/licenses/3R4hqPSJIfcYlttLDhZhlZfTgE6nWXLLQtARECtg.jpg",
            "national_id_number": "12345678966",
            "national_id_image_path": "/storage/national_ids/9W8LrZYcntddiTwTPFDyFa4HhzJxYNClruTGflau.jpg",
            "profile_photo": "/storage/profile_photos/YOCttEx1GGl5zvWfvHxvmProok1rGuAhLTsuaXN9.jpg",
            "bank_name": "Shanono BanK",
            "account_name": "Destiny Driver",
            "account_number": "0123456734",
            "date_of_birth": "1990-01-23",
            "years_of_experience": "9",
            "next_of_kin_name": "Elizabeth Frod",
            "next_of_kin_phone": "+2348033445511",
            "id": "01980cf2-99d6-7200-8791-fe3779630d71",
            "updated_at": "2025-07-15T07:18:02.000000Z",
            "created_at": "2025-07-15T07:18:02.000000Z"
        },
        "transport": {
            "driver_id": "01980cf2-99d6-7200-8791-fe3779630d71",
            "partner_id": "0197f716-dc66-7332-b6f9-b454ecc62d23",
            "type": "van",
            "manufacturer": "Ashok Leyland",
            "model": "CAG125",
            "registration_number": "ABC123FGSL",
            "year_of_manufacture": "2024",
            "color": "Blue",
            "passenger_capacity": "7",
            "max_weight_capacity": "670",
            "photo_path": "transport_photos/MySn5P2vxDj8O0wzAWTBtUHLc4B5AJq2kEBiqCdW.jpg",
            "registration_document": "transport_documents/ox6hAKPRCfBE7kx114B6eLQHc0FBeAu9FdRTXtac.jpg",
            "id": "01980cf2-99e6-7019-be69-8fc9005a83e5",
            "updated_at": "2025-07-15T07:18:02.000000Z",
            "created_at": "2025-07-15T07:18:02.000000Z"
        }
    }
}
```

### 7. Partner View Earnings

-   **URL:** `/partner/earnings`
-   **Method:** `GET`
-   **Request Body:**

#### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/partner/earnings\
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Partner earnings fetched successfully",
    "data": {
        "today_earnings": 0,
        "week_earnings": 0,
        "month_earnings": 0,
        "total_earnings": 32500,
        "total_trips": 0
    }
}

```

## Table of Contents For Investor

-   [Investor Login](#1-Investor-Login)
-   [Investor Application Form](#2-Investor-Application-Form)
-   [Mock Investment Payment](#3-Mock-Investment-Payment)
-   [Mock Investment Payment Success](#4-Mock-Investment-Payment-Success)
-   [Investor View Earnings ](#5-Investor-View-Earnings)
-   [Investor ](#6-Investor-)

---

### 1. Investor Login

NOTE: You must verify at least one contact method (email or phone or whatsapp_number) BEFORE YOU CAN LOGIN

-   **URL:** `/login`
-   **Method:** `POST`
-   **Request Body:**

| Parameter  | Type   | Required | Description                       |
| ---------- | ------ | -------- | --------------------------------- |
| identifier | string | Yes      | email or phone or whatsapp_number |
| password   | string | Yes      | Password                          |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE WHEN EMAIL OR PASSWORD IS NOT VERIFIED
{
    "success": false,
    "type": "unverified",
    "message": "Please verify your account before logging in."
}

## SAMPLE RESPONSE FOR SUCCESSFULL LOGIN
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "fb9001cc-0641-4521-bc53-73048726ce97",
            "name": "Treasure Monica",
            "email": null,
            "phone": null,
            "email_verified_at": null,
            "phone_verified_at": null,
            "created_at": "2025-06-12T23:46:01.000000Z",
            "updated_at": "2025-06-13T00:03:02.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": "+2347031010000",
            "whatsapp_number_verified_at": "2025-06-13 00:01:35",
            "image": null
        },
           "roles": [
                {
                    "id": 10,
                    "name": "investor",
                    "guard_name": "api",
                    "created_at": "2025-06-13T12:07:09.000000Z",
                    "updated_at": "2025-06-13T12:07:09.000000Z",
                    "pivot": {
                        "model_type": "App\Models\User",
                        "model_id": "fbb44024-d805-4346-9bb9-6b41f7799bef",
                        "role_id": 10
                    }
                }
            ]
        },
        "role": "investor",
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIwMTk3NTQ5ZS0xNmU3LTcwNmQtYTQzYi0xMWQzN2VjYmZjOTgiLCJqdGkiOiIzNWRlNzFkYWJlMDI2NzRiNGI0Y2EwODdlNWIxYmNjNThkOWQyZmY0YjcyYjZjNDExYWM4NjBlOGFiNWU3NzAyMzc5ODU0MTk3MmZjYTBhNiIsImlhdCI6MTc1MDY2ODY1NS4yMjM4MjUsIm5iZiI6MTc1MDY2ODY1NS4yMjM4MzIsImV4cCI6MTc4MjIwNDY1NS4xOTcyMzIsInN1YiI6ImZiOTAwMWNjLTA2NDEtNDUyMS1iYzUzLTczMDQ4NzI2Y2U5NyIsInNjb3BlcyI6W119.muKPeSpFKPftCqpbTZaZNDJwe-VXYAsZDFAgy-L6kp8FdxZJDP7xSv88SHqg_8xz0UTdKNrAzRPUhqOR-uam0mcoAMHdEM1Iw9k1G9yfogHrRPfc4f01TMcZu6wybvI9MWRPUAr-Q02kEk2GPmyo2o5p1za35BjJzVaUZ71Sey-tzh0ujNLUXDfSGoXd3X5dbbUUj2CcvgjM2Z8qvRLJ532jujLnIHM73MOQyp6RZ9zMyrJX0nd4T02nNItWtDLWC088iCmdqOM98v2NcdqsuLS0AHHGf9E-7HuQ1XFekyMV5Z7vyKPFnqb5QsxpIpTy_hh92rOW7zl7Dhe6rOrwwu9XpYkDbXAby5eDZOwiGV7gmDq-sJfaKyoLgecQgUCiTukqlaZjOw5hTKVVuja8SrQqWIzv4aSr0NUfDIwoW2XAqqTzNeJfacZiLAHsCMcVGx2a9Elhdjg8T_bNtRn9ouMbL6Ejpszl_UG2uGcEUrG1IeRnFmtbp3qNmNfWuzmy3Z_TcoPVL6HD1J4khUqJk3GlDFrSHcWx1VyidHbjk6FuBqK74u6bVAYKl7tViYUOOFDvgjjiJ1KQun4Yf9_x3opAb-lW7h3nuS3BAKCtIoqFqkPa2yTBcWWg1u5o0Leo7djsA--KlvAby-5PvBstDHbqqvhCQfEL8HBAkaBMxIA"
    }
}
```

### 2. Investor Application Form

-   **URL:** `/investor/apply`
-   **Method:** `POST`
-   **Request Body:**

| Parameter           | Type   | Required | Description                                                                       |
| ------------------- | ------ | -------- | --------------------------------------------------------------------------------- |
| `business_name`     | string | Yes      | Registered business name of the investor                                          |
| `address`           | string | Yes      | Residential or office address of the investor                                     |
| `gender`            | string | Yes      | Gender of the investor. Options: `male`, `female`                                 |
| `bank_name`         | string | Yes      | Name of the investor's bank                                                       |
| `account_name`      | string | Yes      | Account name used by the investor                                                 |
| `account_number`    | string | Yes      | Bank account number of the investor                                               |
| `next_of_kin_name`  | string | Yes      | Full name of the investor's next of kin                                           |
| `next_of_kin_phone` | string | Yes      | Phone number of the next of kin                                                   |
| `investment_plan_id`| string | Yes      | Investment_plan_id. e.g 0199516d-d728-73e5-ad22-afd75da03781                      |
| `payment_method`    | string | Yes      | Payment method. Options: `bank`, `wallet`, `card`, etc. (must match enum)         |

NOTE I HAVE THESE
FOR INVESTMENT PLAN ID IS SET BY AN ADMIN WHERE YOU CAN GET FROM 'api/view/investment-plans'
"label": "Premium – ₦50,000.00",
"label": "Premium – ₦100,000.00",
"label": "Premium – ₦200,000.00",

FOR PAYMENT METHOD
BANK,
CARD,
OFFLINE,
WALLET,

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/investor/apply \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Investor application successful.",
    "data": {
        "user_id": "bf8933bf-3a64-4c58-929e-9371eae8252e",
        "full_name": "Regina Investor",
        "email": "reginainvestor@gmail.com",
        "phone": null,
        "whatsapp_number": null,
        "business_name": "Shally Logistics",
        "address": "13b IKOTA, Lekki Phase 2",
        "gender": "female",
        "bank_name": "Shanono Bank",
        "account_name": "Regina Investor",
        "account_number": "0034567890",
        "next_of_kin_name": "Andre Regina",
        "next_of_kin_phone": "08012345677",
        "investment_amount": "20000000",
        "payment_method": "bank",
        "status": "inactive",
        "application_status": "review",
        "id": "01981b5d-fc65-728e-89ea-24fe7e840162",
        "updated_at": "2025-07-18T02:30:01.000000Z",
        "created_at": "2025-07-18T02:30:01.000000Z"
    }
}
```

### 3. Mock Investment Payment

-   **URL:** `/investment/initiate`
-   **Method:** `POST`
-   **Request Body:**

| Parameter   | Type   | Required | Description |
| ----------- | ------ | -------- | ----------- |
| investor_id | string | Yes      | investor_id |

-   **Sample Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/investment/initiate \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "status": true,
    "message": "Mock payment initialized.",
    "data": {
        "authorization_url": "http://localhost:8000/api/investment/verify?reference=MOCK-HHFNGEYC"
    }
}
```

### 4. Mock Investment Payment Success

-   **URL:** `http://localhost:8000/api/investment/verify?reference=MOCK-HHFNGEYC`
-   **Method:** `GET`
-   **Request Body:**

##### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://localhost:8000/api/investment/verify?reference=MOCK-HHFNGEYC \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Investment payment successful.",
    "data": {
        "id": "01982800-e030-7256-bb47-659b98ea6c49",
        "user_id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
        "full_name": "Beta Investor",
        "email": "betainvestor@gmail.com",
        "phone": null,
        "whatsapp_number": null,
        "business_name": "Malta Logistics",
        "address": "32 Okpebi Street, Ikeja Lagos",
        "gender": "male",
        "bank_name": "Shanono Bank",
        "account_name": "Beta Investor",
        "account_number": "0034567819",
        "next_of_kin_name": "Mary Beta",
        "next_of_kin_phone": "070123456419",
        "investment_amount": "5000000",
        "payment_method": "bank",
        "status": "active",
        "application_status": "review",
        "created_at": "2025-07-20T13:23:22.000000Z",
        "updated_at": "2025-07-20T13:34:50.000000Z",
        "user": {
            "id": "3d0e1859-ebb4-4d5c-856d-9b53cf20e5e1",
            "name": "Beta Investor",
            "email": "betainvestor@gmail.com",
            "phone": null,
            "email_verified_at": "2025-07-20T13:21:10.000000Z",
            "phone_verified_at": null,
            "created_at": "2025-07-20T13:20:32.000000Z",
            "updated_at": "2025-07-20T13:21:10.000000Z",
            "otp_code": null,
            "otp_expires_at": null,
            "whatsapp_number": null,
            "whatsapp_number_verified_at": null,
            "image": null
        }
    }
}
```

### 5. Investor View Earnings

-   **URL:** `http://localhost:8000/api/investor/earnings`
-   **Method:** `GET`
-   **Request Body:**

##### NO PARAMETERS

-   **Sample Request:**

```bash
curl -X GET http://localhost:8000/api/investor/earnings \
-H "Content-Type: application/json" \

## SAMPLE RESPONSE
{
    "success": true,
    "message": "Investor earnings fetched successfully",
    "data": {
        "today_earnings": 0,
        "week_earnings": 0,
        "month_earnings": 0,
        "total_earnings": 2500,
        "total_trips": 0
    }
}
```
