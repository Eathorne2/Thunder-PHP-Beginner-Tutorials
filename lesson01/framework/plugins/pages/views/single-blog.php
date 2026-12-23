<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foodie | Single Blog</title>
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
    <article class="single-post">
      <header class="post-header">
        <span class="category">Recipes</span>
        <h1>The Perfect Homemade Pasta</h1>
        <div class="post-meta">
          <span>By Maria Rossi</span> · <span>March 12, 2025</span> · <span>5 min read</span>
        </div>
      </header>

      <img src="<?=plugin_http_path('views/images/1080-1000x500.jpg')?>" alt="Fresh homemade pasta" class="post-image">

      <div class="post-content">
        <p>Making pasta from scratch is one of those simple pleasures that feels incredibly rewarding. With just flour, eggs, and a little bit of patience, you can create silky, tender noodles that rival any restaurant.</p>

        <h2>Ingredients</h2>
        <ul>
          <li>2 cups all-purpose flour (plus more for dusting)</li>
          <li>3 large eggs</li>
          <li>1 tablespoon olive oil (optional)</li>
          <li>Pinch of salt</li>
        </ul>

        <h2>Instructions</h2>
        <ol>
          <li>Mound the flour on a clean surface and make a well in the center.</li>
          <li>Crack the eggs into the well and add the olive oil and salt.</li>
          <li>Gradually incorporate the flour into the eggs until a dough forms.</li>
          <li>Knead for 8–10 minutes until smooth and elastic.</li>
          <li>Wrap in plastic and rest for 30 minutes.</li>
          <li>Roll out and cut into desired shapes. Cook in salted boiling water for 2–3 minutes.</li>
        </ol>

        <blockquote>“The secret to great pasta is in the kneading — don't rush it.”</blockquote>

        <p>Serve with your favorite sauce and enjoy the taste of homemade goodness!</p>
      </div>

      <div class="post-actions">
        <a href="blog.html" class="btn btn-outline">← Back to Blog</a>
      </div>
    </article>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2025 Foodie. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>