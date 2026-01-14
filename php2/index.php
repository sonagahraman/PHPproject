<?php
session_start();
include './config/db.php';
include './config/filesystem.php';
include './lib/router.php';
include './lib/db.php';
include './controllers/main_controller.php';
include './controllers/auth_controller.php';
include './controllers/account_controller.php';

$router = router_init();

router_add($router, 'GET', '/', 'index');
router_add($router, 'GET', '/auth/signup', 'signup');
router_add($router, 'POST', '/auth/signup', 'sign_up');
router_add($router, 'GET', '/auth/signin', 'signin');
router_add($router, 'POST', '/auth/signin', 'sign_in');
router_add($router, 'GET', '/account', 'account_index');
router_add($router, 'GET', '/account/setting', 'account_setting');
router_add($router, 'GET', '/account/setting/update-password', 'account_update_password');
router_add($router, 'POST', '/account/setting/update-password', 'update_password');
router_add($router, 'GET', '/account/setting/update-avatar', 'account_update_avatar');
router_add($router, 'POST', '/account/setting/update-avatar', 'update_avatar');
router_add($router, 'GET', '/account/setting/update-info', 'account_update_info');
router_add($router, 'POST', '/account/setting/update-info', 'update_info');
run($router);