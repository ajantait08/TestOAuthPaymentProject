<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// CodeIgniter loads this file automatically when the email library is loaded.
// Only used when 'mode' in config/payment_mail.php is 'smtp'.

$config['protocol']  = 'smtp';
$config['mailtype']  = 'html';
$config['charset']   = 'utf-8';
$config['newline']   = "\r\n";   // required for SMTP
$config['crlf']      = "\r\n";
$config['smtp_timeout'] = 30;

// ---- Option A: Gmail (turn on 2-Step Verification, then create an "App password") ----
$config['smtp_host'] = 'smtp.gmail.com';
$config['smtp_port'] = 465;
$config['smtp_user'] = 'ajanta.ghosh08@gmail.com';
$config['smtp_pass'] = 'slondjvrbuxmypiv';

// ---- Option B: Mailtrap (free test inbox; mails never reach real people) ----
// Copy host, port, username and password from your Mailtrap inbox's SMTP settings, e.g.:
// $config['smtp_host'] = 'sandbox.smtp.mailtrap.io';
// $config['smtp_port'] = 2525;
// $config['smtp_user'] = 'your_mailtrap_username';
// $config['smtp_pass'] = 'your_mailtrap_password';
