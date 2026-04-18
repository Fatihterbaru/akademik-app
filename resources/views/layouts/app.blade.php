<!DOCTYPE html>
<html>
<head>
    <title>Akademik App</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
        }
        nav {
            background: #333;
            padding: 10px;
        }
        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            padding: 20px;
        }
    </style>
</head>
<body>

<nav>
    <a href="/">Home</a>
    <a href="/about">About</a>
    <a href="/profile">Profile</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>