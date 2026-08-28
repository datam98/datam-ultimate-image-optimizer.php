# 🚀 Datam Ultimate Image Optimizer

> افزونه فوق حرفه‌ای مدیریت، کش، بهینه‌سازی و لودینگ پیشرفته تصاویر برای وردپرس

[![Version](https://img.shields.io/badge/Version-3.0.1%20Ultimate-blue.svg)](https://briya.ir)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v2%2B-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

---

## 📖 معرفی

**Datam Ultimate Image Optimizer** یک افزونه جامع و Enterprise-Level برای مدیریت تصاویر در وردپرس است که با هدف بهبود چشمگیر **Core Web Vitals**، کاهش مصرف پهنای باند و ارتقای تجربه کاربری (UX) طراحی شده است. این افزونه با ترکیب تکنولوژی‌های مدرن وب، تمامی جنبه‌های بهینه‌سازی تصاویر را به صورت خودکار و هوشمند مدیریت می‌کند.

---

## ✨ ویژگی‌های کلیدی

### 🎯 هسته اصلی
- **کش هوشمند تصاویر:** ذخیره نسخه‌های بهینه شده در دایرکتوری اختصاصی برای کاهش بار پردازشی سرور
- **پردازش در پس‌زمینه (Background Processing):** تولید فایل‌های بهینه بدون کندی فرآیند آپلود تصاویر
- **پاک‌سازی خودکار:** حذف فایل‌های کش هنگام ویرایش یا حذف تصویر اصلی

### 🖼️ بهینه‌سازی فرمت
- **تبدیل خودکار به WebP:** تولید نسخه WebP تصاویر برای مرورگرهای مدرن (کاهش تا ۳۵٪ حجم)
- **کیفیت قابل تنظیم:** امکان تعیین سطح فشرده‌سازی (۱ تا ۱۰۰) برای تعادل بین کیفیت و حجم

### 🌫️ پیش‌نمایش محو (BlurHash / LQIP)
- **تولید خودکار Placeholder:** ایجاد تصویر محو و هم‌رنگ با تصویر اصلی (با تکنیک LQIP)
- **حذف کامل Layout Shift:** رزرو فضای تصویر قبل از لود با استفاده از CSS `aspect-ratio`
- **انیمیشن نرم (Fade-in):** نمایش تدریجی تصویر اصلی با افکت محو شدن Placeholder

### ⚡ Lazy Loading پیشرفته
- **استفاده از IntersectionObserver:** لود تصاویر تنها هنگام ورود به Viewport
- **مدیریت هوشمند LCP:** شناسایی تصاویر بالای صفحه و بارگذاری فوری آن‌ها برای حفظ نمره سئو
- **Pre-loading هوشمند:** شروع لود تصویر ۲۰۰ پیکسل قبل از ورود به viewport

### 🎨 رابط کاربری
- **پنل مدیریت مدرن:** طراحی Grid-based با Toggle Switches حرفه‌ای
- **داشبورد آماری:** نمایش لحظه‌ای تعداد فایل‌ها و حجم کش با قابلیت پاک‌سازی AJAX
- **کنترل ماژولار:** امکان فعال/غیرفعال‌سازی مستقل هر قابلیت

---

## 📋 پیش‌نیازها

- **WordPress:** نسخه ۵.۰ یا بالاتر
- **PHP:** نسخه ۷.۴ یا بالاتر
- **GD Library / ImageMagick:** برای پردازش تصاویر
- **مرورگرهای مدرن:** برای پشتیبانی کامل از WebP و IntersectionObserver

---

## 🔧 نصب

### روش اول: نصب دستی
1. فایل افزونه را دانلود کنید
2. پوشه `datam-ultimate-image-optimizer` را در مسیر `wp-content/plugins/` آپلود کنید
3. از پیشخوان وردپرس به بخش **افزونه‌ها** بروید
4. افزونه **Datam Ultimate Image Optimizer** را فعال کنید

### روش دوم: آپلود از پیشخوان
1. به مسیر **افزونه‌ها > افزودن > بارگذاری افزونه** بروید
2. فایل ZIP افزونه را انتخاب و نصب کنید
3. افزونه را فعال نمایید

---

## ⚙️ تنظیمات

پس از فعال‌سازی، به مسیر **تنظیمات > بهینه‌ساز تصاویر داتام** مراجعه کنید.

### گزینه‌های موجود:

| تنظیم | توضیحات | مقدار پیش‌فرض |
|-------|---------|---------------|
| **کیفیت فشرده‌سازی** | عدد بین ۱ تا ۱۰۰ (پیشنهاد: ۸۲) | ۸۲ |
| **تبدیل به WebP** | تولید خودکار نسخه WebP تصاویر | ✅ فعال |
| **پیش‌نمایش محو** | تولید و نمایش LQIP قبل از لود تصویر | ✅ فعال |
| **Lazy Loading** | بارگذاری تنبل پیشرفته با IntersectionObserver | ✅ فعال |

---

## 🚀 نحوه استفاده

### آپلود تصویر
پس از فعال‌سازی، تمامی تصاویر آپلود شده به صورت خودکار پردازش می‌شوند:
1. تصویر اصلی در `wp-content/uploads/` ذخیره می‌شود
2. نسخه WebP در `wp-content/uploads/datam-cache-ultimate/` تولید می‌شود
3. رشته LQIP در دیتابیس (Post Meta) ذخیره می‌شود

### نمایش در فرانت‌اند
افزونه به صورت خودکار تگ‌های `<img>` در محتوا را شناسایی کرده و ساختار زیر را تزریق می‌کند:

```html
<div class="datam-blur-wrapper" style="aspect-ratio: 1920/1080;">
    <div class="datam-blur-placeholder" style="background-image: url(data:image/jpeg;base64,...)"></div>
    <img src="image.jpg" loading="lazy" class="datam-lazy-img" data-src="image.jpg">
</div>
مدیریت LCP
برای تصاویر بالای صفحه (که جزء LCP هستند)، کلاس datam-lcp را به تگ <img> اضافه کنید:
<img src="hero.jpg" class="datam-lcp" alt="Hero Image">
این کار باعث می‌شود افزونه loading="eager" و fetchpriority="high" را برای آن اعمال کند
📁 ساختار فایل‌ها
datam-ultimate-image-optimizer/
├── datam-ultimate-image-optimizer.php    # فایل اصلی افزونه
├── README.md                              # مستندات (این فایل)
└── wp-content/uploads/
    └── datam-cache-ultimate/              # دایرکتوری کش (تولید خودکار)
        ├── index.html                     # فایل امنیتی
        ├── image-1.webp                   # نسخه WebP
        └── image-2.webp
🛠️ تکنولوژی‌های استفاده شده
PHP 7.4+ - منطق سمت سرور
WordPress Hooks API - تداخل در فرآیندهای هسته
WP_Image_Editor - پردازش تصاویر
WP Cron - پردازش ناهمگام در پس‌زمینه
IntersectionObserver API - Lazy Loading مدرن
CSS aspect-ratio - رزرو فضای تصویر
Base64 LQIP - پیش‌نمایش محو
AJAX - داشبورد مدیریتی بدون رفرش

🌐 تنظیمات وب‌سرور (اختیاری ولی توصیه شده)
برای رسیدن به بازدهی ۱۰۰٪، پیشنهاد می‌شود قوانین زیر را به وب‌سرور اضافه کنید تا فایل‌های WebP مستقیماً سرو شوند:
Apache (.htaccess)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTP_ACCEPT} image/webp
    RewriteCond %{DOCUMENT_ROOT}/wp-content/uploads/datam-cache-ultimate/$1.webp -f
    RewriteRule wp-content/uploads/(.+)\.(jpe?g|png)$ wp-content/uploads/datam-cache-ultimate/$1.webp [T=image/webp,L]
</IfModule>

Nginx (nginx.conf)
location ~* ^/wp-content/uploads/(.+)\.(jpe?g|png)$ {
    if ($http_accept ~* "webp") {
        set $webp "A";
    }
    if (-f $document_root/wp-content/uploads/datam-cache-ultimate/$1.webp) {
        set $webp "${webp}B";
    }
    if ($webp = "AB") {
        rewrite ^/wp-content/uploads/(.+)\.(jpe?g|png)$ /wp-content/uploads/datam-cache-ultimate/$1.webp last;
    }
    expires 1y;
    add_header Cache-Control "public, immutable";
}
🤝 مشارکت در توسعه
این افزونه به صورت متن‌باز (Open Source) منتشر شده است. در صورت تمایل به مشارکت:
Fork از ریپازیتوری بگیرید
Branch جدید ایجاد کنید (git checkout -b feature/amazing-feature)
تغییرات را Commit کنید (git commit -m 'Add amazing feature')
Push به Branch (git push origin feature/amazing-feature)
Pull Request باز کنید
📝 گزارش باگ و درخواست ویژگی
در صورت مشاهده هرگونه مشکل یا نیاز به قابلیت جدید، لطفاً از طریق یکی از روش‌های زیر اقدام فرمایید:
ایجاد Issue در گیت‌هاب
تماس از طریق وب‌سایت briya.ir
📄 لایسنس
این افزونه تحت لایسنس GPL v2 یا بالاتر منتشر شده است.
برای اطلاعات بیشتر به https://www.gnu.org/licenses/gpl-2.0.html مراجعه کنید.
👨‍💻 توسعه‌دهندگان
<table>
<tr>
<td align="center">
<a href="https://briya.ir">
<img src="https://img.shields.io/badge/توسعه‌دهنده_اصلی-داتام-blue?style=for-the-badge" alt="Datam">
</a>
<br>
<sub><b>تخصص:</b> دوربین مداربسته، دزدگیر اماکن، نورپردازی هوشمند، هوشمندسازی و توسعه وب</sub>
</td>
<td align="center">
<a href="https://qwen.ai">
<img src="https://img.shields.io/badge/دستیار_هوشمند-Qwen3.7-purple?style=for-the-badge" alt="Qwen3.7">
</a>
<br>
<sub><b>نقش:</b> همکار در طراحی معماری و کدنویسی</sub>
</td>
</tr>
</table>

🙏 قدردانی
با تشکر از تمامی توسعه‌دهندگانی که با بازخوردهای ارزشمند خود به بهبود این افزونه کمک می‌کنند.
<div align="center">

ساخته شده با ❤️ توسط داتام و Qwen3.7



</div>
```
