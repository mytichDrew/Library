<?php

require_once "Controllers.php";

class HomeController extends Controllers
{
    static function index()
    {
        return self::view("views/home.php");
    }

    static function home()
    {
        session_start();

        // Pastikan user sudah login
        if (!isset($_SESSION["is_login"]) || $_SESSION["is_login"] !== true) {
            // Kalau belum login, arahkan ke halaman login
            header("Location: http://localhost:8000/auth");
            exit;
        }

        // Ambil data dari session
        $id = $_SESSION["id"] ?? null;
        $full_name = $_SESSION["full_name"] ?? '';
        $email = $_SESSION["email"] ?? '';
        $role = $_SESSION["role"] ?? '';
        $phone = $_SESSION["phone"] ?? '';

        // Kalau role kosong, redirect ke login
        if (empty($role)) {
            header("Location: http://localhost:8000/auth");
            exit;
        }

        // Cek role (pakai case-insensitive biar aman)
        if (strtolower($role) === 'admin') {
            return self::view("views/admin/dashboard.php", [
                'full_name' => $full_name,
                'role' => $role
            ]);
        } else {
            // Kalau bukan admin, arahkan ke halaman book
            header("Location: http://localhost:8000/book");
            exit;
        }
    }
}
