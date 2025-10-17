<?php
// File: template/header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Akademik</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f9; color: #333; line-height: 1.6; }
        .container { max-width: 960px; margin: 20px auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        nav { background-color: #343a40; overflow: hidden; border-radius: 8px; margin-bottom: 20px; }
        nav a { float: left; display: block; color: white; text-align: center; padding: 14px 16px; text-decoration: none; transition: background-color 0.3s; }
        nav a:hover { background-color: #5c67f2; }
        h2 { color: #333; border-bottom: 2px solid #5c67f2; padding-bottom: 10px; margin-bottom: 20px; }
        form label { display: block; margin-bottom: 8px; font-weight: 600; }
        form input[type="text"], form input[type="number"], form select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; transition: border-color 0.3s; margin-bottom: 15px; font-family: 'Poppins', sans-serif; }
        form input:focus, form select:focus { border-color: #5c67f2; outline: none; }
        .btn, button { display: inline-block; padding: 12px 20px; border: none; border-radius: 4px; background-color: #5c67f2; color: white; font-size: 16px; font-weight: 600; text-decoration: none; cursor: pointer; transition: background-color 0.3s; margin-top: 10px; }
        .btn:hover, button:hover { background-color: #4a54c8; }
        .btn-secondary { background-color: #6c757d; } .btn-secondary:hover { background-color: #5a6268; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border: 1px solid #ddd; vertical-align: middle; }
        th { background-color: #5c67f2; color: white; text-transform: uppercase; font-size: 12px; text-align: center; }
        .action-cell { text-align: center; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; }
        .action-btn { padding: 5px 8px; border-radius: 4px; text-align: center; transition: background-color 0.3s ease; display: inline-block; color: white !important; font-size: 14px; text-decoration: none; }
        .edit-btn { background-color: #ffc107; } .edit-btn:hover { background-color: #e0a800; }
        .delete-btn { background-color: #dc3545; } .delete-btn:hover { background-color: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <nav>
        <a href="/tugas1_pemrograman/index.php">Dashboard</a>
        <a href="/tugas1_pemrograman/mahasiswa/index.php">Mahasiswa</a>
        <a href="/tugas1_pemrograman/jurusan/index.php">Jurusan</a>
    </nav>