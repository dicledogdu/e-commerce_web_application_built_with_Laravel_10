@extends('front.layouts.app')

@section('content')
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şevval Dicle Doğdu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        header {
            background-color: #4a4e69;
            color: white;
            text-align: center;
            padding: 1.5rem;
        }
        nav {
            background: #22223b;
            display: flex;
            justify-content: center;
            padding: 0.5rem;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        section {
            max-width: 900px;
            margin: auto;
            padding: 2rem;
            background: white;
            margin-top: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #4a4e69;
        }
        .contact-info p {
            margin: 0.3rem 0;
        }
        footer {
            background: #22223b;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>

<header>
    <h1>Şevval Dicle Doğdu</h1>
    <p>Software Engineer | Web & Mobile Developer</p>
</header>

<nav>
    <a href="#about">About Me</a>
    <a href="#contact">Contact Us</a>
</nav>

<section id="about">
    <h2>About Me</h2>
    <p>
        I am a software engineer skilled in C, Java, Python, and JavaScript, with a strong background
        in web development (Next.js, Sass/SCSS, Laravel) and mobile app development (Flutter).
        Passionate about creating scalable and efficient applications, I excel in UI/UX optimization,
        problem-solving, and collaborative development. I continuously improve my skills to develop
        high-performance applications in technology-driven environments.
    </p>
</section>

<section id="contact">
    <h2>Contact Us</h2>
    <div class="contact-info">
        <p>📞 Phone: +90 536 711 11 23</p>
        <p>✉️ Email: <a href="mailto:sevval-dicle@hotmail.com">sevval-dicle@hotmail.com</a></p>
        <p>🔗 LinkedIn: <a href="http://www.linkedin.com/in/şevval-dicle-doğdu-048648264" target="_blank">Profile</a></p>
        <p>🔗 GitHub: <a href="https://github.com/dicledogdu" target="_blank">dicledogdu</a></p>
    </div>
</section>

<footer>
    &copy; 2025 Şevval Dicle Doğdu. All Rights Reserved.
</footer>

</body>
</html>

@endsection
