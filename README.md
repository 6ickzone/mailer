# Mailer1337

**Mailer1337** is a professional, lightweight, and high-performance PHP Mass Mailer developed by **6ickzone**. Designed for security researchers and developers who need a reliable tool for server-side email notifications and mass mailing tests.

---

## Key Features
- **Unauthenticated Access Protection**: Secured with `password_hash` to prevent unauthorized use.
- **HTML Support**: Send professional-looking emails with full HTML formatting.
- **Attachment Support**: Easily attach files to your emails using Multipart MIME encoding.
- **Real-Time Log Console**: Monitor your sending progress (SENT/FAILED) live via the built-in terminal console.
- **Smart Throttling**: Includes a 2-second delay every 10 emails to maintain server reputation and bypass rate limits.
- **Dark Mode UI**: Clean and modern interface inspired by the 6ickzone ecosystem.

##  How to Use
1. **Upload**: Upload `mail.php` to your web server.
2. **Login**: Access the file via browser and enter your password.(default:login)
3. **Configure**: Fill in the Sender Name, Sender Email, and Subject.
4. **Draft**: Write your message (Plain text or HTML).
5. **Target**: Paste your email list (one email per line).
6. **Execute**: Click **START SENDING** and watch the live logs.

---

##  Technical Details
- **Language**: PHP
- **Auth**: `password_verify()` gate
- **Encoding**: Base64 for attachments
- **Requirements**: PHP 7.x/8.x with `mail()` function enabled.

## ⚠️ Disclaimer
This tool is developed for **Educational Research Only**. The developer (**0x6ick**) is not responsible for any misuse or damage caused by this tool. Use it ethically and only on systems you own or have permission to test.

---
**Developed with ❤️ by [6ickzone](https://6ickzone.site)**
