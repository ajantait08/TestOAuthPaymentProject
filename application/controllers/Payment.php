<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->config->load('razorpay');
        $this->load->library('payment_mailer');
        $this->load->library('email');
        $this->load->model('homeModel', 'home');
    }

    // Step 1: create an order on Razorpay and show the checkout page
    public function index()
    {

        #session_start();
        // In a real app, read the amount from your cart/order table. Never trust the browser.
        $amountInRupees = 499;
        $amountInPaise  = $amountInRupees * 100;

        // echo $email      = $_SESSION['email'];
        // echo $name       = $_SESSION['name'];
        // //echo $access_token = $_SESSION['access_token'];
        // exit;

        $order = $this->razorpay_request('orders', array(
            'amount'   => $amountInPaise,
            'currency' => $this->config->item('razorpay_currency'),
            'receipt'  => 'rcpt_' . time(),
        ));

        if (empty($order['id'])) {
            show_error('Could not create Razorpay order: ' . json_encode($order), 500);
        }

        // Remember which order this user is paying for
        $this->session->set_userdata('rzp_order_id', $order['id']);
        $this->session->set_userdata('rzp_amount', $amountInRupees);

        // TODO: save $order['id'], $amountInPaise and status 'created' in your orders table

        
        $payment_data = [
            'user_id' => $this->session->userdata('user_id'),
            'order_id' => $order['id'],
            'amount' => $amountInRupees,
            'currency' => $this->config->item('razorpay_currency'),
            'email' => $this->session->userdata('email'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $temp_pay_id = $this->home->capture_payment($payment_data);
        if($temp_pay_id) {
            $data = array(
            'key_id'   => $this->config->item('razorpay_key_id'),
            'order_id' => $order['id'],
            'amount'   => $amountInPaise,
            'currency' => $this->config->item('razorpay_currency'),
            'name'     => 'My Store',
            'desc'     => 'Order payment',
        );
        
        $this->load->view('checkout', $data);
        }
        else {
            $this->session->set_flashdata('error','Sorry Something Went Wrong !!');
            redirect('home/dashboard');
        }
        
    }

    // Step 2: verify signature after the customer pays
    public function verify()
    {
        $order_id   = $this->input->post('razorpay_order_id', TRUE);
        $payment_id = $this->input->post('razorpay_payment_id', TRUE);
        $signature  = $this->input->post('razorpay_signature', TRUE);



        $amount     = $this->session->userdata('rzp_amount');
        $email      = $this->session->userdata('email');
        $name       = $this->session->userdata('name');
        
        $this->session->set_userdata('payment_id' , $payment_id);
        

        // The order must be the one we created for this session
        if (!$order_id || $order_id !== $this->session->userdata('rzp_order_id')) {
            return $this->load->view('result', array(
                'success' => FALSE, 'message' => 'Invalid order.'));
        }

        $expected = hash_hmac('sha256', $order_id . '|' . $payment_id,
                              $this->config->item('razorpay_key_secret'));

        if (!$signature || !hash_equals($expected, $signature)) {
            // TODO: mark order as failed
            return $this->load->view('result', array(
                'success' => FALSE, 'message' => 'Payment verification failed.'));
        } 
        
        // echo '<pre>';
        // print_r($this->session->userdata());
        // echo '</pre>';
        // exit;


           // Send the confirmation email right after a verified, successful payment
           // configure the smtp setting
                  $config = array(
                    'protocol' => 'smtp',
                    'smtp_host' => 'ssl://smtp.gmail.com',
                    'smtp_port' => 465,
                    'smtp_timeout' => 7,
                    'smtp_user' => 'ajanta.ghosh08@gmail.com',
                    'smtp_pass' => 'slondjvrbuxmypiv',
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'newline' => "\r\n",
                    'validation' => TRUE
                    );

            $this->email->initialize($config);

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

            $this->email->from('ajanta.ghosh08@gmail.com', 'My Store');
            $this->email->to($email);
            $this->email->subject($subject);
            $this->email->message($body);

            if ($this->email->send()) {
                $email_message = 'Email sent successfully.';
                $email_sent_status = 1;
            }
            else {
                echo $this->email->print_debugger(array('headers'));
            }

            // TODO: mark order as PAID in your database (order_id = $order_id, payment_id = $payment_id)
           // capture the payment details in the model
           $data = [
            'payment_id' => $payment_id,
            'pay_success_email_sent' => $email_sent_status,
            'transaction_date' => date('d-m-Y H:i:s'),
            'order_status' => 'PAID'
            ];

        if($this->home->update_payment_status($data, $order_id)) {
            $this->session->unset_userdata(array('rzp_order_id', 'rzp_amount'));
            redirect('payment/success');  
            $this->session->set_flashdata('status','Payment Successful !!');
        }
        else {
            $this->session->set_flashdata('error','Sorry Something Went Wrong !!');
            redirect('home/dashboard');
        }          
    }

    public function success()
    {
        $payment_id = $this->session->userdata('payment_id');
        $this->load->view('result', array(
            'success' => TRUE,
            'message' => 'Payment successful! Payment ID: ' . html_escape($payment_id),
            'email_message' => ''
        ));
    }

    // Step 3 (recommended): webhook, so payments are confirmed even if the user closes the tab
    public function webhook()
    {
        $body      = file_get_contents('php://input');
        $signature = isset($_SERVER['HTTP_X_RAZORPAY_SIGNATURE']) ? $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] : '';

        $expected = hash_hmac('sha256', $body, $this->config->item('razorpay_webhook_secret'));
        if (!$signature || !hash_equals($expected, $signature)) {
            return $this->output->set_status_header(400)->set_output('Invalid signature');
        }

        $event = json_decode($body, TRUE);
        if (isset($event['event']) && $event['event'] === 'payment.captured') {
            $order_id = $event['payload']['payment']['entity']['order_id'];
            // TODO: mark $order_id as paid (make this idempotent: webhooks can repeat)
        }

        $this->output->set_status_header(200)->set_output('OK');
    }

    // Small cURL helper for the Razorpay REST API
    private function razorpay_request($endpoint, $payload)
    {
        $ch = curl_init('https://api.razorpay.com/v1/' . $endpoint);
        curl_setopt_array($ch, array(
            CURLOPT_POST           => TRUE,
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_USERPWD        => $this->config->item('razorpay_key_id') . ':' . $this->config->item('razorpay_key_secret'),
            CURLOPT_HTTPHEADER     => array('Content-Type: application/json'),
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
        ));
        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);

        if ($response === FALSE) {
            return array('error' => $err);
        }
        return json_decode($response, TRUE);
    }
}