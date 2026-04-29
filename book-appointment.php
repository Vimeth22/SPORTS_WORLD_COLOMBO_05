<?php
$pageTitle='SPW | Book Appointment'; $activePage='appointment';
$ok=false; $errors=[];
$form=[
  'name'=>trim($_POST['name'] ?? ''),
  'email'=>trim($_POST['email'] ?? ''),
  'phone'=>trim($_POST['phone'] ?? ''),
  'date'=>trim($_POST['date'] ?? ''),
  'time'=>trim($_POST['time'] ?? ''),
  'service'=>trim($_POST['service'] ?? ''),
  'notes'=>trim($_POST['notes'] ?? ''),
];
$times=['09:00 AM','10:00 AM','11:00 AM','12:00 PM','02:00 PM','03:00 PM','04:00 PM','05:00 PM'];
$services=['Equipment Fitting','Product Consultation','Team Jersey Customization','Racket Restringing','General Inquiry'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(strlen($form['name'])<2) $errors[]='Name is required.';
  if(!filter_var($form['email'],FILTER_VALIDATE_EMAIL)) $errors[]='Valid email is required.';
  if(strlen($form['phone'])<10) $errors[]='Valid phone is required.';
  if($form['date']==='') $errors[]='Date is required.';
  if($form['time']==='') $errors[]='Time is required.';
  if($form['service']==='') $errors[]='Service is required.';
  if(!$errors){ $ok=true; foreach($form as $k=>$_){$form[$k]='';}}
}
require __DIR__.'/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Book Appointment</h1><p>Schedule your personalized sports consultation.</p></div></section>
<section class="section container">
  <form class="card form" method="post">
    <?php if($ok): ?><p class="notice ok">Appointment booked successfully.</p><?php endif; ?>
    <?php if($errors): ?><div class="notice err"><?php foreach($errors as $e): ?><p><?php echo htmlspecialchars($e); ?></p><?php endforeach; ?></div><?php endif; ?>
    <div class="grid-2">
      <input class="input" name="name" placeholder="Full name" value="<?php echo htmlspecialchars($form['name']); ?>" required>
      <input class="input" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($form['phone']); ?>" required>
      <input class="input" name="email" type="email" placeholder="Email" value="<?php echo htmlspecialchars($form['email']); ?>" required>
      <input class="input" name="date" type="date" value="<?php echo htmlspecialchars($form['date']); ?>" required>
      <select class="input" name="time" required>
        <option value="">Select time</option>
        <?php foreach($times as $t): ?><option value="<?php echo htmlspecialchars($t); ?>" <?php echo $form['time']===$t?'selected':''; ?>><?php echo htmlspecialchars($t); ?></option><?php endforeach; ?>
      </select>
      <select class="input" name="service" required>
        <option value="">Select service</option>
        <?php foreach($services as $s): ?><option value="<?php echo htmlspecialchars($s); ?>" <?php echo $form['service']===$s?'selected':''; ?>><?php echo htmlspecialchars($s); ?></option><?php endforeach; ?>
      </select>
    </div>
    <textarea class="input" name="notes" rows="4" placeholder="Additional notes"><?php echo htmlspecialchars($form['notes']); ?></textarea>
    <button class="btn primary" type="submit">Confirm Booking</button>
  </form>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>