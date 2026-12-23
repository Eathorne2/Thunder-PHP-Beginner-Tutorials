<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | Contact Us</title>
  <link rel="stylesheet" href="<?=plugin_http_path('views/style.css')?>">
</head>
<body>
  <header class="site-header">
    <div class="container header-flex">
      <div class="logo">
        <a href="index.html">🍽️ Foodie</a>
      </div>
      <nav class="main-nav">
        <?php require plugin_path('views/header.php')?> 
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="page-header">
      <h1>Contact Us</h1>
      <p>Have a question, a recipe idea, or just want to say hello? We'd love to hear from you.</p>
    </section>

    <section class="section contact-section">
      <div class="contact-grid">
        <div class="contact-info">
          <h2>Get in Touch</h2>
          <p><strong>📍 Address:</strong> 123 Culinary Lane, Flavor Town, FT 45678</p>
          <p><strong>📧 Email:</strong> hello@foodie.com</p>
          <p><strong>📞 Phone:</strong> (555) 123-4567</p>
          <p><strong>🕒 Hours:</strong> Mon–Fri, 9am – 6pm</p>
        </div>
        <div class="contact-form">
          <h2>Send a Message</h2>
          <form action="#" method="post">
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" placeholder="Your name" required>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" placeholder="Tell us what's on your mind..." required></textarea>
            </div>
            <button type="submit" class="btn">Send Message</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2025 Foodie. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>