<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// 'log'  = no email account needed; the email is saved to application/logs/dummy_mail_YYYY-MM-DD.txt
// 'smtp' = really sends the email using the settings in application/config/email.php
$config['mode']      = 'log';
$config['from_email'] = 'no-reply@yourstore.com';
$config['from_name']  = 'My Store';
