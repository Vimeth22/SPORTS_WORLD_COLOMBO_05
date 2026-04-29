<?php require __DIR__.'/includes/data.php'; $pageTitle='SPW | Cart'; $activePage='cart'; $total=0; foreach($cartItems as $i){$total+=$i['qty']*$i['price'];} require __DIR__.'/includes/header.php'; ?>
<section class="page-head"><div class="container"><h1>Cart</h1><p>Review your selected items.</p></div></section>
<section class="section container cart">
  <div class="list">
    <?php foreach($cartItems as $item): ?>
      <article class="item"><div><h3><?php echo htmlspecialchars($item['name']); ?></h3><p>Qty: <?php echo (int)$item['qty']; ?></p></div><strong>Rs. <?php echo number_format($item['qty']*$item['price']); ?></strong></article>
    <?php endforeach; ?>
  </div>
  <aside class="card">
    <h3>Summary</h3>
    <p>Subtotal: <strong>Rs. <?php echo number_format($total); ?></strong></p>
    <p>Shipping: Calculated at checkout</p>
    <p>Total: <strong>Rs. <?php echo number_format($total); ?></strong></p>
    <button class="btn primary">Checkout</button>
  </aside>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>