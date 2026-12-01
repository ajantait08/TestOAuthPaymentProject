<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Google\Client;
use Google\Service\Oauth2;
class Home extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('homeModel', 'home');
        date_default_timezone_set('Asia/Kolkata');
    }

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function google_login()
	{

        $client = new Client();
        $client->setClientId('1010724504068-lcadni2ptvkpm97cfu0a8jbdftcsp2s5.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('http://localhost/google-oauth-proj/index.php/home/google_login');

        $client->addScope('https://www.googleapis.com/auth/userinfo.email');
        $client->addScope('https://www.googleapis.com/auth/userinfo.profile');

        if (!isset($_GET['code'])) {
            $authUrl = $client->createAuthUrl();
            header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
            exit;
        } else {
			//echo "Code received: " . $_GET['code'] . "<br>";
			$code = $_GET['code'];
           try {
            $token = $client->fetchAccessTokenWithAuthCode($code);
			//print_r($token);
            if (isset($token['error'])) {
                throw new Exception($token['error_description'] ?? $token['error']);
            }

            // Verifies signature, audience and expiry of the ID token
            // $payload = $this->client->verifyIdToken($token['id_token']);
            // if (!$payload) {
            //     throw new Exception('Invalid ID token');
            // }
        } catch (Exception $e) {
			echo "Error fetching access token: " . $e->getMessage() . "<br>";
            log_message('error', 'Google OAuth failed: ' . $e->getMessage());
           echo 'We could not verify your Google account. Please try again.' ;
        }

		$payload = $client->verifyIdToken($token['id_token']);
        $this->session->set_userdata([
            'name'  => $payload['name'] ?? '',
            'email' => $payload['email'],
            'picture' => $payload['picture'],
        ]);
        
        $data = [
            'name'  => $payload['name'],
            'email' => $payload['email'],
            'email_verified' => $payload['email_verified'],
            'picture' => $payload['picture']
        ];
       
        $user_id = $this->home->store_user_data($data);
        $this->session->set_userdata('user_id', $user_id);
        if($user_id){
            $user_data = [
                'user_id' => $user_id,
                'login_datetime' => date('d-m-Y H:i:s')
            ];
            if($this->home->store_login_data($user_data)){
                redirect('home/dashboard');
            }
            else {
            $this->session->set_flashdata('status','Sorry Something Went Wrong !!');
            redirect('login');
            }            
        }
        else {
            $this->session->set_flashdata('status','Sorry Something Went Wrong !!');
            redirect('login');
        }

        }
            
    }

	public function dashboard(){
        $data['name']  = $this->session->userdata('name');
        $data['email'] = $this->session->userdata('email');
        $this->load->view('dashboard', $data);
       
	}

    public function payment(){
        $this->load->view('payment_view');
    }

    public function process_payment(){
        // api-key : rzp_test_U4mugHkOYi3lKh
        // api-secret : 4i936QvB4aCeKSXSEkC88b7u
    }
		
}
