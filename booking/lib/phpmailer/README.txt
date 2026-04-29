PHPMailer v6 — Installation Required
=====================================

Download PHPMailer from:
https://github.com/PHPMailer/PHPMailer/releases/latest

Place these 3 files in this folder:
  booking/lib/phpmailer/src/PHPMailer.php
  booking/lib/phpmailer/src/SMTP.php
  booking/lib/phpmailer/src/Exception.php

No other configuration needed — all settings are in booking/config.php.

The booking system will not send confirmation emails until these files are in place.
