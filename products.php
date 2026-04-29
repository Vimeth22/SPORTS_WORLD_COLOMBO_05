<?php
require __DIR__.'/includes/data.php';
$pageTitle='SPW | Products'; $activePage='products';
$category = $_GET['category'] ?? 'All';
$q = trim($_GET['q'] ?? '');
$categories=['All','Cricket','Football','Badminton','Fitness'];
$filtered=array_filter($products,function($p) use($category,$q){
  $catOk = $category==='All' || $p['category']===$category;
  $qOk = $q==='' || stripos($p['name'],$q)!==false;
  return $catOk && $qOk;
});
require __DIR__.'/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Products</h1><p>Browse premium sports essentials.</p></div></section>
<section class="section container">
  <form class="tools" method="get">
    <div class="chips">
      <?php foreach($categories as $c): ?>
        <button class="chip <?php echo $category===$c?'active':''; ?>" type="submit" name="category" value="<?php echo htmlspecialchars($c); ?>"><?php echo htmlspecialchars($c); ?></button>
      <?php endforeach; ?>
    </div>
    <input class="input" type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search products">
  </form>
  <div class="grid-3">
    <?php foreach($filtered as $p): ?>
      <article class="product">
        <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
        <div class="pad">
          <span class="tag"><?php echo htmlspecialchars($p['category']); ?></span>
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <p><strong>Rs. <?php echo number_format($p['price']); ?></strong></p>
          <a class="btn primary small" href="cart.php">Add to Cart</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>