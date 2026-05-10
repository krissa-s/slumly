<?php

/** @var \App\Core\App $app */

$app->router->get('/', [App\Controllers\account_module\HomeController::class, 'index']);
$app->router->get('/signup', [App\Controllers\account_module\AuthController::class, 'signup']);
$app->router->post('/register', [App\Controllers\account_module\AuthController::class, 'register']);
$app->router->get('/signin', [App\Controllers\account_module\AuthController::class, 'signin']);
$app->router->post('/login', [App\Controllers\account_module\AuthController::class, 'login']);
$app->router->get('/logout', [App\Controllers\account_module\AuthController::class, 'logout']);
$app->router->get('/feed', [App\Controllers\FeedController::class, 'index']);
$app->router->get('/about', function() {
    return "About page";
});
$app->router->post('/create-note', [App\Controllers\FeedController::class, 'createNote']);
$app->router->get('/profile', [App\Controllers\UserController::class, 'profile']);
$app->router->get('/notifications', [App\Controllers\UserController::class, 'notifications']);
$app->router->get('/messages', [App\Controllers\UserController::class, 'messages']);
$app->router->get('/admin', [App\Controllers\AdminController::class, 'dashboard']);
