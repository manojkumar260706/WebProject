<?php
  $message = "";

  // Module 4: PHP handles POST form submission
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $msg     = htmlspecialchars($_POST["message"]);

    if ($name == "" || $email == "" || $msg == "") {
      $message = "Please fill in all fields.";
    } else {
      $message = "Thanks $name! We received your message.";
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact - My Website</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header>
    <h1>My Website</h1>
    <nav>
      <a href="index.html">Home</a>
      <a href="about.html">About</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>

  <main>

    <section>
      <h2>Contact Us</h2>

      <?php if ($message != ""): ?>
        <p class="success"><?php echo $message; ?></p>
      <?php endif; ?>

      <form method="POST" action="contact.php">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" placeholder="Your name" required />

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" placeholder="Your email" required />

        <label for="message">Message:</label>
        <textarea name="message" id="message" rows="4" placeholder="Your message" required></textarea>

        <button type="submit">Send</button>
      </form>
    </section>

  </main>

  <footer>
    <p>&copy; 2025 My Website</p>
  </footer>

</body>
</html>
