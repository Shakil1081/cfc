# 🚀 cPanel Deployment Guide for CF Club (চন্দ্রিমা ফিটনেস ক্লাব)

এই গাইডটি অনুসরণ করে খুব সহজেই যেকোনো **cPanel Shared Hosting**-এ আপনার Laravel অ্যাপ্লিকেশনটি লাইভ/ডিপ্লয় করতে পারবেন।

---

## 📁 প্রজেক্টের ফাইল স্ট্রাকচার প্রস্তুতকরণ

প্রজেক্টে cPanel-এর জন্য প্রয়োজনীয় কনফিগারেশন যুক্ত করা হয়েছে:
1. **রুট `.htaccess`**: পুরো প্রজেক্ট সরাসরি `public_html`-এ আপলোড করলেও এটি স্বয়ংক্রিয়ভাবে ট্রাফিককে `public/` ফোল্ডারে রিডাইরেক্ট করে এবং অভ্যন্তরীণ সেনসিটিভ ফাইল ব্লক করে।
2. **`public/.htaccess`**: GZIP কম্প্রেশন এবং ক্যাশিং এনাবল করা।
3. **cPanel ডিপ্লয়মেন্ট হেল্পার প্যানেল (`/cpanel-deploy`)**: টার্মিনাল/SSH ছাড়া ব্রাউজার থেকেই ডাটাবেজ মাইগ্রেশন, সিডার, স্টোরেজ লিংক ও ক্যাশ অপটিমাইজ করার সুবিধা।

---

## 📋 ডিপ্লয়মেন্টের ধাপসমূহ (Step-by-Step Instructions)

### ধাপ ১: প্রজেক্ট জিপ (Zip) করা
1. আপনার কম্পিউটারের প্রজেক্ট ফোল্ডারের সকল ফাইল সিলেক্ট করুন (`vendor` ফোল্ডারসহ)।
2. একটি জিপ আর্কাইভ তৈরি করুন (যেমন: `cfc_project.zip`)।

---

### ধাপ ২: cPanel File Manager-এ আপলোড
1. আপনার **cPanel**-এ লগইন করুন।
2. **File Manager** ওপেন করুন।
3. **পদ্ধতি ক (সহজতম পদ্ধতি - সরাসরি `public_html`):**
   - `public_html` ফোল্ডারে যান।
   - `cfc_project.zip` আপলোড করে **Extract** (আনজিপ) করুন।
   - নিশ্চিত করুন রুটের `.htaccess` ফাইলটি দৃশ্যমান রয়েছে (Settings > Show Hidden Files চেক করুন)।
4. **পদ্ধতি খ (স্ট্যান্ডার্ড পদ্ধতি):**
   - রুটে একটি ফোল্ডার তৈরি করুন (যেমন: `/home/username/cfc_core`) এবং সেখানে সমস্ত ফাইল রাখুন।
   - শুধুমাত্র `public` ফোল্ডারের ভেতরের সমস্ত ফাইল ও সাব-ফোল্ডার `public_html`-এ কপি করুন।
   - `public_html/index.php`-এ পাথ আপডেট করুন:
     ```php
     require __DIR__.'/../cfc_core/vendor/autoload.php';
     $app = require_once __DIR__.'/../cfc_core/bootstrap/app.php';
     ```

---

### ধাপ ৩: MySQL ডাটাবেজ তৈরি
1. cPanel > **MySQL Database Wizard**-এ যান।
2. নতুন ডাটাবেজ তৈরি করুন (যেমন: `username_cfclub`).
3. নতুন ডাটাবেজ ইউজার ও পাসওয়ার্ড তৈরি করুন (যেমন: `username_cfuser`).
4. ইউজারকে ডাটাবেজে যুক্ত করে **ALL PRIVILEGES** সিলেক্ট করে সেভ করুন।

---

### ধাপ ৪: `.env` ফাইল কনফিগারেশন
1. `public_html` বা প্রজেক্ট রুটের `.env` ফাইলটি এডিট করুন (বা `.env.cpanel.example` কপি করে `.env` নাম দিন):
2. নিচের তথ্যগুলো আপডেট করুন:
```env
APP_NAME="CF Club"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=username_cfclub
DB_USERNAME=username_cfuser
DB_PASSWORD=আপনার_ডাটাবেজ_পাসওয়ার্ড

CPANEL_SETUP_KEY=put-a-long-random-secret-here
```

---

### ধাপ ৫: ফোল্ডার পারমিশন নিশ্চিত করা
cPanel File Manager-এ নিচের ফোল্ডারগুলোর পারমিশন চেক করুন:
- `storage/` -> **775** বা **755** (Writable)
- `bootstrap/cache/` -> **775** বা **755** (Writable)

---

### ধাপ ৬: ১-ক্লিক ব্রাউজার সেটআপ চালান (No SSH Required!)
কোনো কমান্ড লাইন বা SSH ছাড়াই আপনার ব্রাউজারে নিচের ইউআরএলটি ওপেন করুন:

👉 **`https://yourdomain.com/cpanel-deploy?key=YOUR_SECRET_KEY`**

এই ড্যাশবোর্ড থেকে আপনি এক ক্লিকেই করতে পারবেন:
1. **🚀 ডাটাবেজ মাইগ্রেশন চালান** (Creates all database tables)
2. **📁 স্টোরেজ লিংক করুন** (Links uploaded member photos)
3. **🌱 ডাটাবেজ সিড চালান** (Creates default admin user & demo records)
4. **⚡ ক্যাশ অপটিমাইজ করুন** (Fast loading on production)

---

### 🔑 ডিফল্ট অ্যাডমিন লগইন তথ্য (সিডার চালানোর পর)
- **ইউআরএল:** `https://yourdomain.com/login`
- **অ্যাডমিন ইমেইল:** `admin@cfclub.org`
- **সুপার অ্যাডমিন ইমেইল:** `shakilaust1@gmail.com`
- **ডিফল্ট পাসওয়ার্ড:** `password` বা `01711000000` (প্রয়োজনে অ্যাডমিন প্যানেল থেকে পরিবর্তনযোগ্য)

---

## 🔒 ডিপ্লয়মেন্ট পরবর্তী নিরাপত্তা পরামর্শ
1. সেটআপ সম্পন্ন হওয়ার পর `.env` ফাইলে `APP_DEBUG=false` নিশ্চিত করুন।
2. প্রয়োজনে `.env` ফাইলে `CPANEL_SETUP_KEY` এর মান পরিবর্তন করে আরও গোপন কোনো কী দিন।
