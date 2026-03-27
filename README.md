## Project Overview

This project is a backend service for managing events and participant reservations, built using the Laravel framework.

The main challenge in this system is handling concurrent reservation requests while ensuring that the total number of confirmed reservations never exceeds the defined capacity of an event.

Therefore, the design focuses on concurrency control and maintaining data consistency.

---

## Technical Decisions

### Architecture

The system follows a layered architecture to separate responsibilities:

**Controller Layer**
- Handles HTTP requests
- Performs initial validation
- Delegates requests to the service layer without containing complex business logic

**Service Layer**
- Contains the core business logic
- Manages event reservation logic
- Handles concurrency control
- Manages database transactions
- Handles caching and logging

**Repository Layer**
- Encapsulates database queries
- Provides CRUD operations
- Separates data access logic from business logic

**Resource Layer**
- Standardizes API responses

---

### Race Condition Handling

To prevent overbooking when multiple users attempt to reserve simultaneously, a **Redis Distributed Lock** is used.

A dedicated lock is created for each event, ensuring that only one reservation process for a specific event can run at a time.

---

### Database Transactions

Reservation creation and the increment of the event's `reserved_count` are executed within a **database transaction** to ensure atomic operations and maintain data integrity.

---

### Unique Constraint

A unique database index on `(event_id, user_id)` prevents users from creating multiple reservations for the same event.

---

### Optimization

To avoid expensive count queries on the reservations table, a `reserved_count` column is maintained in the events table.

Whenever a reservation is created, the reservation record is inserted and the `reserved_count` is incremented. This allows quick capacity checks.

---

### Caching

Redis is used to cache:

- Event list
- Event details

Cache entries are invalidated whenever events are created, updated, or deleted.

---

### Security

Authentication is implemented using **Laravel Sanctum**.

- Event management endpoints are restricted to administrators.
- Regular users can access reservation-related endpoints.
- Input validation is handled using **Form Request classes**.

---

### Logging

Important operations such as reservation creation, cancellation, and errors are logged to improve monitoring and debugging.

---

### Setup & Execution

- docker-compose up -d
---

## توضیح پروژه

این پروژه یک سرویس بک‌اند برای مدیریت رویدادها و رزرو شرکت‌کنندگان است که با استفاده از فریم‌ورک Laravel پیاده‌سازی شده است.

یکی از چالش‌های اصلی این سیستم، مدیریت درخواست‌های رزرو همزمان کاربران است به‌گونه‌ای که در هیچ شرایطی تعداد رزروهای نهایی از ظرفیت تعریف‌شده برای یک رویداد بیشتر نشود.

به همین دلیل در طراحی این سیستم تمرکز اصلی بر مدیریت همزمانی (Concurrency Control) و حفظ یکپارچگی داده‌ها قرار داشته است.

---

## تصمیمات فنی

### معماری سیستم

برای جداسازی مسئولیت‌ها و افزایش خوانایی و قابلیت نگهداری کد، از معماری لایه‌ای استفاده شده است.

**Controller Layer**

در این لایه وظایف زیر انجام می‌شود:

- دریافت درخواست‌های HTTP
- انجام اعتبارسنجی اولیه
- ارسال درخواست‌ها به لایه Service

در این لایه از قرار دادن منطق تجاری پیچیده خودداری شده است.

---

**Service Layer**

این لایه شامل منطق اصلی سیستم است و وظایف زیر را بر عهده دارد:

- مدیریت منطق رزرو رویداد
- بررسی ظرفیت رویداد
- مدیریت رزروهای همزمان
- مدیریت تراکنش‌های پایگاه داده
- مدیریت Cache
- ثبت لاگ‌های سیستم

---

**Repository Layer**

برای جداسازی منطق دسترسی به دیتابیس از منطق تجاری، از الگوی Repository استفاده شده است.  
این لایه مسئول موارد زیر است:

- مدیریت Queryهای مربوط به مدل‌ها
- انجام عملیات CRUD
- جداسازی دسترسی به دیتابیس از لایه Service

---

**Resource Layer**

برای یکسان‌سازی ساختار خروجی APIها از Laravel Resource استفاده شده است تا پاسخ‌ها به صورت استاندارد بازگردانده شوند.

---

### مدیریت Race Condition

یکی از مهم‌ترین چالش‌های این سیستم جلوگیری از ثبت رزرو بیش از ظرفیت رویداد است.

در شرایطی که کاربران زیادی به صورت همزمان برای یک رویداد درخواست رزرو ارسال می‌کنند، احتمال بروز Race Condition وجود دارد.

برای جلوگیری از این مشکل از **Redis Distributed Lock** استفاده شده است.  
برای هر رویداد یک Lock مجزا ایجاد می‌شود و با استفاده از این Lock در هر لحظه تنها یک درخواست می‌تواند فرآیند رزرو را برای یک رویداد مشخص اجرا کند.

---

### استفاده از Database Transaction

عملیات ایجاد رزرو و افزایش مقدار `reserved_count` در یک **Database Transaction** انجام می‌شود تا اطمینان حاصل شود که این عملیات به صورت اتمیک اجرا می‌شوند.

در صورت بروز هرگونه خطا، تمامی تغییرات Rollback خواهند شد.

---

### استفاده از Unique Constraint

برای جلوگیری از ثبت چند رزرو توسط یک کاربر برای یک رویداد، از یک **Unique Index** بر روی ستون‌های `event_id` و `user_id` استفاده شده است.  
این محدودیت تضمین می‌کند که حتی در شرایط خاص نیز امکان ثبت رزرو تکراری وجود نداشته باشد.

---

### بهینه‌سازی عملکرد

برای جلوگیری از اجرای Queryهای پرهزینه جهت محاسبه تعداد رزروها در جدول `reservations`، ستونی با نام `reserved_count` در جدول `events` نگهداری می‌شود.

در هنگام ثبت رزرو:

- ابتدا رکورد مربوط به رزرو در جدول `reservations` ایجاد می‌شود
- سپس مقدار `reserved_count` در جدول `events` افزایش می‌یابد

این روش باعث می‌شود بررسی ظرفیت رویداد با سرعت بیشتری انجام شود.

---

### استفاده از Cache

برای کاهش بار روی پایگاه داده از Redis برای Cache کردن اطلاعات زیر استفاده شده است:

- لیست رویدادها
- جزئیات هر رویداد

در زمان ایجاد، ویرایش یا حذف رویداد، Cache مربوطه پاک می‌شود.

---

### امنیت سیستم

برای احراز هویت کاربران از **Laravel Sanctum** استفاده شده است.

- Endpointهای مربوط به ایجاد و مدیریت رویدادها فقط برای کاربران Administrator در دسترس هستند.
- کاربران عادی به Endpointهای مربوط به رزرو دسترسی دارند.
- اعتبارسنجی داده‌های ورودی با استفاده از **Form Request** انجام می‌شود.

---

### ثبت لاگ

برای افزایش قابلیت مانیتورینگ و عیب‌یابی سیستم، عملیات مهم از جمله موارد زیر در لاگ ثبت می‌شوند:

- ایجاد رزرو
- لغو رزرو
- خطاهای مربوط به فرآیند رزرو
