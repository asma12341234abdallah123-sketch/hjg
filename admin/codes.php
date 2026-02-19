<?php
session_start(); if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$title='إنشاء أكواد السنتر';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $code='CTR-'.strtoupper(substr(md5(uniqid('', true)),0,8));
  $message="تم إنشاء الكود: $code";
}
include __DIR__.'/../includes/layout-head.php';
?>
<div class="min-h-screen flex">
  <?php include __DIR__.'/includes/sidebar.php'; ?>
  <main class="flex-1 p-6 space-y-4">
    <h1 class="text-2xl font-bold">صفحة كود السنتر</h1>
    <?php if($message): ?><script>document.addEventListener('DOMContentLoaded',()=>Swal.fire('نجاح','<?= $message ?>','success'));</script><?php endif; ?>
    <form method="post" class="bg-white dark:bg-slate-900 p-4 rounded-xl space-y-3 max-w-2xl">
      <input name="class_name" required class="w-full p-3 rounded-xl border" placeholder="اسم الصف">
      <input name="capacity" type="number" required class="w-full p-3 rounded-xl border" placeholder="السعة">
      <textarea id="codeDescription" name="description" class="w-full p-3 rounded-xl border" placeholder="وصف الكود"></textarea>
      <button class="px-4 py-2 rounded-xl bg-teal-700 text-white">إنشاء كود</button>
    </form>
  </main>
</div>
<?php include __DIR__.'/../includes/layout-foot.php'; ?>
