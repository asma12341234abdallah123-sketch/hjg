<?php
session_start(); if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$title='داش بورد الأدمن'; include __DIR__.'/../includes/layout-head.php';
?>
<div class="min-h-screen flex">
  <?php include __DIR__.'/includes/sidebar.php'; ?>
  <main class="flex-1 p-6 space-y-4">
    <div class="flex justify-between items-center"><h1 class="text-2xl font-bold">لوحة التحكم</h1><button @click="toggleTheme()" class="border rounded-xl px-3 py-2">تبديل الوضع</button></div>
    <div class="grid md:grid-cols-3 gap-3">
      <div class="bg-white dark:bg-slate-900 p-4 rounded-xl">عدد الطلاب: 1200</div>
      <div class="bg-white dark:bg-slate-900 p-4 rounded-xl">الاشتراكات النشطة: 860</div>
      <div class="bg-white dark:bg-slate-900 p-4 rounded-xl">الأكواد المتاحة: 55</div>
    </div>
    <section class="bg-white dark:bg-slate-900 p-4 rounded-xl"><canvas id="adminChart"></canvas></section>
  </main>
</div>
<?php include __DIR__.'/../includes/layout-foot.php'; ?>
