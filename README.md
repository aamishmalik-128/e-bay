note that escrow payment is used to avoid scams and farud plz add the stripe or any payement method with escrow

# 🛒 VendorPulse — Multi-Vendor E-Commerce Platform

A production-ready, feature-complete **Multi-Vendor E-Commerce Platform** built with **Laravel 11, Blade, Bootstrap 5, Alpine.js, Spatie RBAC, Laravel Reverb (WebSockets), and Stripe Connect**.

![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php)
![Laravel Version](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=flat&logo=alpine.js)
![WebSockets](https://img.shields.io/badge/WebSockets-Laravel%20Reverb-FF2D20)
![License](https://img.shields.io/badge/License-MIT-green.svg)

---

## 🌟 Key Platform Features & Role Breakdown

### 1. 🛡️ Super Admin (Platform Owner)
- **High-Level Dashboard**: Real-time sales metrics, active vendors, pending store applications, and open disputes.
- **Vendor Store Approvals**: Approve, reject, or suspend seller applications with automatic user account synchronization.
- **Commission Control System**: Configure global default commission rates, category-specific rates, or custom vendor overrides.
- **Dispute & Complaint Hub**: Arbitrate buyer-seller disputes with an embedded **Live Chat Log Inspector** (refund buyer or release escrow to seller).
- **Escrow Payout Release System**: Review and release withdrawal requests for sellers and riders.

### 2. 🏪 Seller (Vendor)
- **Storefront Setup**: Customize store name, logo, banner, bio, return policies, and operating hours.
- **Multi-Variant Product CRUD**: Manage product inventory with variants (size, color, SKU, additional price delta, and stock).
- **Order Fulfillment Pipeline**: Manage order progression (`Pending` ➔ `Accepted` ➔ `Processing` ➔ `Ready for Pickup`).
- **Real-Time Live Chat**: Direct messaging with buyers who purchased products or submitted inquiries.
- **Financial Dashboard**: Track released earnings, pending escrow balance, and request payout withdrawals to bank accounts.

### 3. 🛍️ Buyer (Customer)
- **Marketplace Browsing**: Category showcase, advanced keyword search, price range filtering, and product image galleries.
- **Cart & Wishlist System**: Multi-store cart management with instant quantity adjustment and wishlist toggling.
- **Stripe Connect Split Payment Gateway**: Secure checkout using an **Escrow Payment Model** (funds held safely until delivery).
- **Live Map Order Tracking**: Real-time GPS movement tracking of the delivery rider via Leaflet.js & WebSockets.
- **Complaints & Reviews**: File formal complaint tickets against orders and leave 1-to-5 star ratings with reviews.

### 4. 🏍️ Delivery Guy (Rider)
- **Available Order Pool**: Browse nearby unclaimed orders ready for pickup with transparent delivery fee earnings.
- **Active Task Control Center**: Update delivery progress step-by-step (`Picked Up` ➔ `On the Way` ➔ `Delivered`).
- **Photo Proof of Delivery**: Require uploading a doorstep photo proof to finalize delivery and release escrow funds.
- **Live GPS Broadcaster**: Automatic coordinate broadcasting via HTML5 Geolocation API and Laravel Reverb WebSockets.

---

## 🛠️ Technology Stack

- **Framework**: Laravel 11.x
- **Role-Based Access Control**: `spatie/laravel-permission`
- **Real-Time WebSockets**: Laravel Reverb & Laravel Echo
- **Frontend Architecture**: Blade Templates, Bootstrap 5.3, Alpine.js 3.x
- **Icons & Typography**: FontAwesome 6, Plus Jakarta Sans (Google Fonts)
- **Map & GPS Integration**: Leaflet.js & OpenStreetMap API
- **Payment Processing**: Stripe Connect (Destination Charges)
- **Database**: MySQL / PostgreSQL / SQLite

---

## 🚀 Quick Start & Installation Guide

### Prerequisites
- PHP >= 8.2 with OpenSSL, PDO, Mbstring, and cURL extensions.
- Composer >= 2.x
- Node.js & NPM (optional, for asset bundling)
- MySQL or PostgreSQL database instance.

---

### Step 1: Clone Repository & Install Dependencies

```bash
git clone https://github.com/your-username/vendor-pulse-ecommerce.git
cd vendor-pulse-ecommerce

composer install


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
