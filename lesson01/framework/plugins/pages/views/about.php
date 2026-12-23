<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | About Us</title>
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
      <h1>About Us</h1>
      <p>We're a team of food lovers sharing our passion for cooking and eating.</p>
    </section>

    <section class="section about-content">
      <div class="about-grid">
        <div class="about-text">
          <h2>Our Story</h2>
          <p>Foodie started as a small kitchen experiment between friends who believed that great food brings people together. Today we share recipes, restaurant reviews, and cooking tips with a growing community of home cooks and food enthusiasts.</p>
          <p>Every dish has a story, and we're here to tell it — one bite at a time.</p>
        </div>
        <div class="about-image">
          <img src="<?=plugin_http_path('views/images/431-500x350.jpg')?>" alt="Team cooking together">
        </div>
      </div>

      <div class="section">
        <h2 class="section-title">Our Values</h2>
        <div class="grid-3">
          <div class="value-card">
            <h3>🌱 Fresh Ingredients</h3>
            <p>We believe great meals start with simple, seasonal, and honest ingredients.</p>
          </div>
          <div class="value-card">
            <h3>👩‍🍳 Community First</h3>
            <p>Our recipes are tested and loved by real home cooks from around the world.</p>
          </div>
          <div class="value-card">
            <h3>📖 Storytelling</h3>
            <p>Behind every recipe is a memory, a tradition, or a new adventure worth sharing.</p>
          </div>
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