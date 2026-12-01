<?php $this->load->view('layout/header'); ?>

<?php if($this->session->flashdata('error')){ ?>
  <div class="alert alert-danger">
    <strong>Danger!</strong> <?= $this->session->flashdata('error'); ?>
  </div>
<?php } ?>

<h1>Welcome, <?= html_escape($name) ?>!</h1>

<p class="lead">You're signed in with Google.</p>

<section class="panel" style="
    background-color: #228969;
    text-align: center;
">
  <p><a href="<?= base_url('index.php/payment') ?>" style="
    color: black;
    font-size: 25px;
    font-weight: bold;
    text-decoration: none;
    font-family: serif;
">Proceed To Payment</a></p>
</section>

<?php $this->load->view('layout/footer'); ?>
