<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_mailer
{
    protected $CI;
    protected $cfg;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('payment_mail', TRUE);
        $this->cfg = $this->CI->config->item('payment_mail');
        $this->CI->load->library('email');
    }

    /**
     * Send the "payment successful" email. Returns TRUE/FALSE, never throws,
     * so an email problem can never break a completed payment.
     */
    public function send_success($to, $name, $order_id, $payment_id, $amount)
    {
        $subject = 'Payment received - Order ' . $order_id;
        $body = '<div style="font-family:Arial,sans-serif;max-width:480px">'
              . '<h2 style="color:#28a745">Payment Successful &#10003;</h2>'
              . '<p>Hi ' . html_escape($name) . ',</p>'
              . '<p>Thank you! We have received your payment.</p>'
              . '<table cellpadding="6" style="border-collapse:collapse">'
              . '<tr><td><b>Order ID</b></td><td>' . html_escape($order_id) . '</td></tr>'
              . '<tr><td><b>Payment ID</b></td><td>' . html_escape($payment_id) . '</td></tr>'
              . '<tr><td><b>Amount</b></td><td>&#8377;' . html_escape($amount) . '</td></tr>'
              . '<tr><td><b>Date</b></td><td>' . date('d M Y, h:i A') . '</td></tr>'
              . '</table>'
              . '<p style="color:#888;font-size:12px">This is a test email from a demo payment.</p>'
              . '</div>';

        // Mode 1: log to a file (no email account needed)
        if ($this->cfg['mode'] === 'log') {
            $file = APPPATH . 'logs/dummy_mail_' . date('Y-m-d') . '.txt';
            $entry = "==== " . date('Y-m-d H:i:s') . " ====\n"
                   . "To: $to\nSubject: $subject\n\n$body\n\n";
            return file_put_contents($file, $entry, FILE_APPEND | LOCK_EX) !== FALSE;
        }

        // Mode 2: real SMTP send
        $this->CI->load->library('email');
        $this->CI->email->clear();
        $this->CI->email->from($this->cfg['from_email'], $this->cfg['from_name']);
        $this->CI->email->to('ajanta.ghosh08@gmail.com');
        $this->CI->email->subject($subject);
        $this->CI->email->message($body);

        if (!$this->CI->email->send(FALSE)) {
            log_message('error', 'Payment mail failed: ' . $this->CI->email->print_debugger(array('headers')));
            return FALSE;
        }
        return TRUE;
    }
}
