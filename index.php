<?php

require 'controllers/AuthController.php';
require 'controllers/HomeController.php';
require 'controllers/BookController.php';

$server = $_SERVER["REQUEST_URI"];


if ($server == "/") {
    return HomeController::index();
}

if ($server == "/dashboard") {
    return HomeController::home();
}

if ($server == "/book") {
    return BookController::index();
}

if ($server == "/create-book") {
    $method = $_SERVER["REQUEST_METHOD"];
    if ($method == 'GET') {
        return BookController::create();
    }

    // POST -> store
    return BookController::store();
}

// Edit book (expects query param ?id=)
if ($server == "/book/edit") {
    $id = $_GET['id'] ?? null;
    if ($id === null) return require "views/notFoundPage.php";
    return BookController::edit($id);
}

// Update book (POST)
if ($server == "/book/update") {
    $id = $_GET['id'] ?? null;
    if ($id === null) return require "views/notFoundPage.php";
    return BookController::update($id);
}

// Delete book
if ($server == "/book/delete") {
    $id = $_GET['id'] ?? null;
    if ($id === null) return require "views/notFoundPage.php";
    return BookController::destroy($id);
}

if ($server == "/create-member") {

    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {

        return AuthController::register();
    }

    return AuthController::store();
}

if ($server == "/logout") {
    return AuthController::destroy();
}

if ($server == "/auth") {

    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        return AuthController::index();
    }

    return AuthController::auth();
}

return require "views/notFoundPage.php";
