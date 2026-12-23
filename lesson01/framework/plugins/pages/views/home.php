<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | Home</title>
  <!-- shared CSS file -->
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
    <!-- hero section -->
    <section class="hero">
      <h1>Welcome to Foodie</h1>
      <p>Discover delicious recipes, food stories, and culinary inspiration.</p>
      <a href="blog.html" class="btn">Explore Blog</a>
    </section>

    <!-- featured posts -->
    <section class="section">
      <h2 class="section-title">Featured Posts</h2>
      <div class="grid-3">
        <article class="card">
          <img src="<?=plugin_http_path('views/images/1080-400x250.jpg')?>" alt="Pasta dish">
          <div class="card-content">
            <h3><a href="single-blog.html">The Perfect Homemade Pasta</a></h3>
            <p>Learn how to make fresh pasta from scratch with just flour and eggs.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>
        <article class="card">
          <img src="<?=plugin_http_path('views/images/292-400x250.jpg')?>" alt="Fresh salad">
          <div class="card-content">
            <h3><a href="single-blog.html">5 Fresh Salad Ideas</a></h3>
            <p>Brighten up your plate with these crisp and healthy salad recipes.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>
        <article class="card">
          <img src="<?=plugin_http_path('views/images/1060-400x250.jpg')?>" alt="Coffee and pastry">
          <div class="card-content">
            <h3><a href="single-blog.html">Morning Coffee Rituals</a></h3>
            <p>Elevate your mornings with simple coffee pairings and brewing tips.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>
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