<?php
// Replace the dashboard() method in your Home controller with the methods below.
// Also add 'user_picture' to set_userdata() in google_login() (shown at the bottom).

    private function require_login()
    {
        if (!$this->session->userdata('user_email')) {
            redirect('home/google_login');
        }
    }

    private function render($view, $title, $active)
    {
        $this->require_login();
        $this->load->view($view, [
            'title'  => $title,
            'active' => $active,
            'user'   => [
                'name'    => $this->session->userdata('user_name'),
                'email'   => $this->session->userdata('user_email'),
                'picture' => $this->session->userdata('user_picture'),
            ],
        ]);
    }

    public function dashboard()
    {
        $this->render('dashboard', 'Dashboard', 'dashboard');
    }

    public function profile()
    {
        $this->render('profile', 'Profile', 'profile');
    }

/* In google_login(), change set_userdata to:

        $this->session->set_userdata([
            'user_name'    => $payload['name'] ?? '',
            'user_email'   => $payload['email'],
            'user_picture' => $payload['picture'] ?? '',
        ]);
*/
