<?php $this->load->view('layout/header'); ?>

<h1>Profile</h1>
<p class="lead">Your details come from your Google account.</p>

<section class="panel">
  <dl>
    <dt>Name</dt>  <dd><?= html_escape($user['name']) ?></dd>
    <dt>Email</dt> <dd><?= html_escape($user['email']) ?></dd>
  </dl>
</section>

<?php $this->load->view('layout/footer'); ?>
