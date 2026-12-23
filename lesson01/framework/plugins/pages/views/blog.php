<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | Blog</title>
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
      <h1>Our Blog</h1>
      <p>Recipes, tips, and stories from the kitchen.</p>
    </section>

    <!-- search bar shortcut -->
    <div class="blog-search">
      <form action="search.html" method="get">
        <input type="text" name="q" placeholder="Search recipes or posts...">
        <button type="submit" class="btn btn-small">Search</button>
      </form>
    </div>

    <section class="section">
      <div class="grid-2">
        <article class="card">
          <img src="<?=plugin_http_path('views/images/1080-600x350.jpg')?>" alt="Pasta">
          <div class="card-content">
            <span class="category">Recipes</span>
            <h2><a href="single-blog.html">The Perfect Homemade Pasta</a></h2>
            <p>Learn how to make fresh pasta from scratch with just flour and eggs. It's easier than you think and the result is incredibly rewarding.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>

        <article class="card">
          <img src="<?=plugin_http_path('views/images/292-600x350.jpg')?>" alt="Salad">
          <div class="card-content">
            <span class="category">Healthy</span>
            <h2><a href="single-blog.html">5 Fresh Salad Ideas</a></h2>
            <p>Brighten up your plate with these crisp and healthy salad recipes that are perfect for summer lunches.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>

        <article class="card">
          <img src="<?=plugin_http_path('views/images/1060-600x350.jpg')?>" alt="Coffee">
          <div class="card-content">
            <span class="category">Drinks</span>
            <h2><a href="single-blog.html">Morning Coffee Rituals</a></h2>
            <p>Elevate your mornings with simple coffee pairings and brewing tips from our favorite baristas.</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>

        <article class="card">
          <img src="<?=plugin_http_path('views/images/312-600x350.jpg')?>" alt="Baking">
          <div class="card-content">
            <span class="category">Baking</span>
            <h2><a href="single-blog.html">Easy Sourdough Starter Guide</a></h2>
            <p>Everything you need to know to create and maintain a healthy sourdough starter at home.</p>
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