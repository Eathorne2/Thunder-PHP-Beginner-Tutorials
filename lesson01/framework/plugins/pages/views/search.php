<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | Search</title>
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
      <h1>Search Foodie</h1>
      <p>Find recipes, articles, and more.</p>
    </section>

    <section class="section search-section">
      <form action="search.html" method="get" class="search-form">
        <input type="text" name="q" placeholder="Search recipes, ingredients, or topics..." value="pasta">
        <button type="submit" class="btn">Search</button>
      </form>
    </section>

    <!-- demo results -->
    <section class="section">
      <h2 class="section-title">Results for “pasta”</h2>
      <div class="grid-2">
        <article class="card">
          <img src="<?=plugin_http_path('views/images/1080-600x350.jpg')?>" alt="Pasta">
          <div class="card-content">
            <h3><a href="single-blog.html">The Perfect Homemade Pasta</a></h3>
            <p>Learn how to make fresh pasta from scratch with just flour and eggs...</p>
            <a href="single-blog.html" class="read-more">Read more →</a>
          </div>
        </article>
        <article class="card">
          <img src="<?=plugin_http_path('views/images/431-600x350.jpg')?>" alt="Pasta sauce">
          <div class="card-content">
            <h3><a href="single-blog.html">5 Quick Pasta Sauces</a></h3>
            <p>From classic marinara to creamy pesto, these sauces come together in minutes...</p>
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