<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Welcome</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        nav {
            background-color: #2c3e50;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        nav ul li {
            margin: 0 20px;
        }
        nav ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 18px;
            padding: 10px 15px;
            display: inline-block;
            transition: background-color 0.3s;
        }
        nav ul li a:hover {
            background-color: #34495e;
            border-radius: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
            margin-bottom: 50px;
        }
        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.3em;
            max-width: 700px;
            margin: 0 auto;
        }
        .content {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .content h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 2em;
        }
        .content p {
            margin-bottom: 15px;
            font-size: 1.1em;
            color: #555;
        }
        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="hero">
        <h1>Welcome to Our Website</h1>
        <p>Discover amazing things and connect with people who share your interests</p>
    </div>

    <div class="container">
        <div class="content">
            <h2>What We Do</h2>
            <p>We build sites and apps that stay simple and clear.</p>
            <p>Most of our work starts with listening, then choosing the plain answer instead of the trendy one.</p>
            <p>Here you'll see what we offer, a few wins, and how to reach us.</p>
        </div>

        <div class="content">
            <h2>Why Choose Us</h2>
            <p>We listen first, then act.</p>
            <p>Small by choice, so you work with the same people from start to finish.</p>
            <p>We skip jargon and ship work that holds up over time.</p>
        </div>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} All rights reserved.</p>
    </footer>
</body>
</html>

