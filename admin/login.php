<?php
session_start();
$title='دخول الأدمن';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $admins=json_decode(file_get_contents(__DIR__.'/../data/admins.json'),true) ?: [];
  $u=$_POST['username']??''; $p=$_POST['password']??'';
  foreach($admins as $a){ if($a['username']===$u && $a['password']===$p){ $_SESSION['admin']=true; header('Location: dashboard.php'); exit; } }
  $error='بيانات دخول غير صحيحة';
}
include __DIR__.'/../includes/layout-head.php';
?>
<div class="min-h-screen flex items-center justify-center bg-ramadan-pattern p-6">
  <form method="post" class="glass rounded-xl p-8 w-full max-w-md space-y-3">
    <h1 class="text-2xl font-bold">تسجيل دخول الأدمن</h1>
    <?php if($error): ?><div class="p-2 rounded bg-red-100 text-red-700"><?= $error ?></div><?php endif; ?>
    <input name="username" class="w-full p-3 rounded-xl border" placeholder="اسم الأدمن" required>
    <input type="password" name="password" class="w-full p-3 rounded-xl border" placeholder="كلمة المرور" required>
    <button class="w-full py-3 rounded-xl bg-teal-700 text-white">دخول</button>
  </form>
</div>
<?php include __DIR__.'/../includes/layout-foot.php'; ?>
