<?php

require_once __DIR__ . '/../interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    protected function renderLayout(string $title, string $content): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $this->escape($title) . '</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }
        nav {
            background: #26354a;
            padding: 18px 40px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            max-width: 1000px;
            margin: 35px auto;
            padding: 25px;
        }
        .product-card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }
        .button {
            display: inline-block;
            background: #2878d0;
            color: white;
            padding: 9px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>
<body>
    <nav><a href="index.php">MVC Store</a></nav>
    <main>' . $content . '</main>
    <footer>MVC Mini Project - Week 11</footer>
</body>
</html>';
    }
}
