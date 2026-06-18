<?php
require_once 'app/auth.php';
require_once 'app/helpers.php';
destroy_session();
set_flash('success', 'Anda berhasil logout.');
redirect(BASE_URL . 'login.php');
