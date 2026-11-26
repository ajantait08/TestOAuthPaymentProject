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
    }

    // Step 1: create an order on Razorpay and show the checkout page
    public function index()
    {
        // In a real app, read the amount from your cart/order table. Never trust the browser.
        $amountInRupees = 499;
        $amountInPaise  = $amountInRupees * 100;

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
        $this->session->set_userdata('rzp_amount', $amountInPaise);

        // TODO: save $order['id'], $amountInPaise and status 'created' in your orders table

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

    // Step 2: verify signature after the customer pays
    public function verify()
    {
        $order_id   = $this->input->post('razorpay_order_id', TRUE);
        $payment_id = $this->input->post('razorpay_payment_id', TRUE);
        $signature  = $this->input->post('razorpay_signature', TRUE);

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

        // TODO: mark order as PAID in your database (order_id = $order_id, payment_id = $payment_id)
        $this->session->unset_userdata(array('rzp_order_id', 'rzp_amount'));

        $this->load->view('result', array(
            'success' => TRUE,
            'message' => 'Payment successful! Payment ID: ' . html_escape($payment_id)));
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