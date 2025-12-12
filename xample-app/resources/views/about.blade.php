<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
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
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 50px;
        }
        .header h1 {
            font-size: 3em;
            margin-bottom: 15px;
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
            border-bottom: 3px solid #f5576c;
            padding-bottom: 10px;
        }
        .content p {
            margin-bottom: 20px;
            font-size: 1.1em;
            color: #555;
            text-align: justify;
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

    <div class="header">
        <h1>About Our Company</h1>
        <p style="font-size: 1.2em;">Learn more about who we are and what drives us</p>
    </div>

    <div class="container">
        <div class="content">
            <h2>Our Story</h2>
            <p>In 2014 a few friends decided to build sites that felt friendly and worked fast.</p>
            <p>We started in a tiny room, saying yes to almost everything and learning what clients truly need.</p>
            <p>Now we're a dozen people, still focused on useful work and straight answers.</p>
        </div>

        <div class="content">
            <h2>Our Values</h2>
            <p>We say the hard things early and skip the fluff.</p>
            <p>We'd rather deliver solid work than rush a half-finished idea.</p>
            <p>We learn often, but only keep tools that truly help.</p>
        </div>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} All rights reserved.</p>
    </footer>
</body>
</html>

