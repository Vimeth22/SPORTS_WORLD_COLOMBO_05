<?php
$pageTitle='SPW | Contact'; $activePage='contact';
$ok=false; $errors=[];
$name=trim($_POST['name'] ?? '');
$email=trim($_POST['email'] ?? '');
$subject=trim($_POST['subject'] ?? '');
$message=trim($_POST['message'] ?? '');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(strlen($name)<2) $errors[]='Name must be at least 2 characters.';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Valid email is required.';
  if(strlen($subject)<5) $errors[]='Subject must be at least 5 characters.';
  if(strlen($message)<10) $errors[]='Message must be at least 10 characters.';
  if(!$errors){ $ok=true; $name=$email=$subject=$message=''; }
}
require __DIR__.'/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Contact</h1><p>Talk to our team for product and service inquiries.</p></div></section>
<section class="section container split">
  <div class="card">
    <h2>Store Details</h2>
    <p><strong>Address:</strong> 123 Sports Avenue, Colombo 03</p>
    <p><strong>Phone:</strong> +94 11 234 5678</p>
    <p><strong>Email:</strong> info@sportsworld.lk</p>
  </div>
  <form class="card form" method="post">
    <h2>Send Message</h2>
    <?php if($ok): ?><p class="notice ok">Message sent successfully.</p><?php endif; ?>
    <?php if($errors): ?><div class="notice err"><?php foreach($errors as $e): ?><p><?php echo htmlspecialchars($e); ?></p><?php endforeach; ?></div><?php endif; ?>
    <input class="input" name="name" placeholder="Full name" value="<?php echo htmlspecialchars($name); ?>" required>
    <input class="input" name="email" type="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
    <input class="input" name="subject" placeholder="Subject" value="<?php echo htmlspecialchars($subject); ?>" required>
    <textarea class="input" name="message" rows="5" placeholder="Message" required><?php echo htmlspecialchars($message); ?></textarea>
    <button class="btn primary" type="submit">Send</button>
  </form>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>