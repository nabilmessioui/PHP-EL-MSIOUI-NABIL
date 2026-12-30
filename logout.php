<?php
require 'includes/init.php';
session_destroy();
redirect('login.php');
