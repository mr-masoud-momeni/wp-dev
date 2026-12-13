# Octo Auth — Architecture and Request Contract

این سند رفتار فعلی افزونه و قرارداد ارتباط آن با قالب را توضیح می‌دهد.

## مسئولیت‌ها

### افزونه `octo-auth`

مسئول تمام منطق سمت سرور احراز هویت است:

- اعتبارسنجی شماره موبایل، OTP و رمز عبور
- پیدا کردن کاربر با شماره موبایل
- ایجاد و نگهداری Auth State موقت
- ارسال پیامک از طریق SMS.ir
- ورود با رمز عبور یا OTP
- ثبت‌نام و بازیابی رمز عبور
- محدودیت درخواست و مسدودسازی IP
- ساخت نشست ورود وردپرس

قالب نباید منطق بالا را دوباره پیاده‌سازی کند.

### قالب `digikala-theme`

مسئول رابط کاربری است:

- نمایش فرم‌ها و مراحل
- دریافت ورودی کاربر
- ارسال درخواست AJAX به `admin-ajax.php`
- نمایش مرحله‌ای که افزونه در پاسخ برمی‌گرداند
- نمایش پیام‌ها و هدایت کاربر پس از موفقیت

قالب نباید مستقیماً کاربر وردپرس بسازد، رمز را بررسی کند یا OTP را اعتبارسنجی کند.

## نقطه اتصال

فایل قالب:

`wp-content/themes/digikala-theme/assets/js/auth.js`

آدرس AJAX و Nonce از طریق متغیر `octoAuth.ajaxUrl` و `octoAuth.nonce` به اسکریپت داده می‌شوند. تمام درخواست‌ها باید فیلد `nonce` را ارسال کنند؛ افزونه آن را پیش از اجرای Handler بررسی می‌کند.

ثبت Actionها در افزونه:

`wp-content/plugins/octo-auth/inc/ajax/ajax.php`

| Action | تابع | مسئولیت |
|---|---|---|
| `octo_check_phone` | `octo_check_phone()` | تعیین مسیر بعدی |
| `octo_send_otp` | `octo_send_otp()` | ارسال کد |
| `octo_verify_otp` | `octo_verify_otp()` | تأیید کد |
| `octo_login` | `octo_login()` | ورود با رمز |
| `octo_login_with_otp` | `octo_login_with_otp()` | ورود با OTP |
| `octo_register` | `octo_register()` | ثبت‌نام |
| `octo_forgot_password` | `octo_forgot_password()` | آغاز بازیابی |
| `octo_reset_password` | `octo_reset_password()` | تعیین رمز جدید |
| `octo_logout` | `octo_logout()` | خروج |

## قرارداد پاسخ `octo_check_phone`

### کاربر جدید

```json
{
  "success": true,
  "data": {
    "step": "otp",
    "flow": "register",
    "token": "..."
  }
}
```

پس از تأیید OTP، رابط کاربری فرم ثبت‌نام را نشان می‌دهد.

### کاربر دارای رمز عبور

```json
{
  "success": true,
  "data": {
    "step": "password",
    "token": "..."
  }
}
```

### حساب موجود بدون رمز عبور

```json
{
  "success": true,
  "data": {
    "step": "otp",
    "flow": "login",
    "token": "..."
  }
}
```

پس از تأیید OTP، افزونه همان حساب موجود را وارد می‌کند؛ ثبت‌نام مجدد انجام نمی‌شود.

## Auth State

فایل: `inc/security/auth_state.php`

هر مسیر با یک Token موقت پیگیری می‌شود. State شامل شماره موبایل، نوع جریان، زمان ایجاد و وضعیت تأیید OTP است.

Flowهای معتبر:

- `login`
- `register`
- `reset_password`

هر Handler باید فقط در Flow مربوط به خودش اجرا شود. پایان موفق عملیات، State را پاک می‌کند.

## فایل‌های اصلی افزونه

- `inc/auth/phone.php`: تشخیص مسیر احراز هویت
- `inc/auth/otp.php`: ارسال و تأیید OTP
- `inc/auth/login.php`: ورود با رمز و OTP
- `inc/auth/register.php`: ثبت‌نام
- `inc/auth/password.php`: بازیابی و تغییر رمز
- `inc/security/auth_state.php`: نشست موقت احراز هویت
- `inc/security/user_lookup.php`: جست‌وجوی کاربر با شماره
- `inc/security/validation.php`: اعتبارسنجی ورودی‌ها
- `inc/security/rate_limit.php`: محدودیت تعداد درخواست‌ها
- `inc/security/otp_guard.php`: محدودیت تلاش‌های اشتباه برای تأیید OTP
- `inc/security/ip_guard.php`: مسدودسازی IP
- `inc/sms/sms-ir.php`: ارتباط با SMS.ir
- `inc/admin/settings-page.php`: تنظیمات پیامک

## نکات تست قبل از انتشار

1. شماره جدید: ارسال OTP، تأیید، ثبت‌نام و ورود خودکار.
2. کاربر موجود با رمز: ورود موفق و رمز اشتباه.
3. حساب موجود بدون رمز: ورود با OTP به همان حساب، بدون ساخت کاربر تکراری.
4. ورود با OTP برای حساب موجود.
5. بازیابی رمز و رد کردن کد یا نشست نامعتبر.
6. انقضای OTP و محدودیت پنج تلاش اشتباه برای هر کد.
7. ارسال مجدد OTP و محدودیت نرخ درخواست.
8. بررسی رفتار فرم‌ها در موبایل و دسکتاپ.

این مخزن به محیط اجرایی WordPress/WooCommerce متصل نیست؛ بنابراین این سناریوها باید روی محیط staging نیز اجرا شوند.
