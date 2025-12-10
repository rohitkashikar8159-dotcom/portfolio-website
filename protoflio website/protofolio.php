<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$conn = mysqli_connect("localhost", "root", "", "portfolio_db");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// ----------------------
// FORM SUBMISSION
// ----------------------
$message_sent = false;

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message) 
            VALUES ('$name', '$email', '$msg')";

    if (mysqli_query($conn, $sql)) {
        $message_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rohit Kashikar - Portfolio</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        header {
            background: #222;
            color: #fff;
            text-align: center;
            padding: 40px 20px;
        }
        section {
            padding: 20px;
        }
        h2 {
            margin-bottom: 10px;
        }
        .project-card {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0px 0px 5px #ccc;
        }
        .contact-form {
            background: white;
            width: 320px;
            padding: 20px;
            margin: 20px auto;
            box-shadow: 0 0 5px gray;
            border-radius: 8px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }
        button {
            padding: 10px;
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .success {
            background: #d4ffd4;
            padding: 10px;
            text-align: center;
            border: 1px solid green;
            margin-bottom: 15px;
        }
        footer {
            text-align: center;
            padding: 15px;
            margin-top: 30px;
            background: #222;
            color: #fff;
        }
    </style>
</head>
<body>

<header>
    <h1>Rohit Kashikar</h1>
    <p>Web Developer | Frontend & PHP Developer</p>
</header>

<section class="about">
    <h2>About Me</h2>
    <p>
        I am a web developer skilled in HTML, CSS, JavaScript, PHP, and MySQL.
        I create responsive and user-friendly websites with clean UI.
    </p>
</section>

<section class="projects">
    <h2>Projects</h2>

    <div class="project-card">
        <h3>Portfolio Website</h3>
        <p>Clean and responsive personal portfolio website.</p>
    </div>

    <div class="project-card">
        <h3>Dynamic Contact Form</h3>
        <p>PHP form with validation and database storage.</p>
    </div>

    <div class="project-card">
        <h3>Business Website Template</h3>
        <p>Modern, responsive layout using HTML, CSS, and Bootstrap.</p>
    </div>
</section>

<section class="contact">
    <h2>Contact Me</h2>

    <div class="contact-form">

        <?php if ($message_sent): ?>
            <div class="success">Message Sent Successfully!</div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit" name="submit">Send Message</button>
        </form>

    </div>
</section>

<footer>
    © 2025 Rohit Kashikar | Portfolio Website
</footer>

</body>
</html>
