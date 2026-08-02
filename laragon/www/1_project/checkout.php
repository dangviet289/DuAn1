<?php
session_start();

require_once './commons/env.php';
require_once './commons/function.php';
require_once './controllers/CheckoutController.php';

(new CheckoutController())->show();
