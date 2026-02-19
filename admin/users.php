<?php
session_start(); if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$title='المستخدمون';
$users=json_decode(file_get_contents(__DIR__.'/../data/users.json'),true) ?: [];
include __DIR__.'/../includes/layout-head.php';
?>
<div class="min-h-screen flex">
  <?php include __DIR__.'/includes/sidebar.php'; ?>
  <main class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">عرض المستخدمين</h1>
    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 overflow-x-auto">
      <?php if (empty($users)): ?>
        <div class="p-4 rounded-xl bg-amber-50 text-amber-700">لا يوجد مستخدمون بعد. قم بإنشاء حساب من صفحة التسجيل أولاً.</div>
      <?php else: ?>
      <table id="usersTable" class="display w-full text-sm">
        <thead><tr><th>اسم المستخدم</th><th>الهاتف</th><th>البريد</th><th>المرحلة</th><th>الصف</th></tr></thead>
        <tbody>
          <?php foreach($users as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['username'] ?? '-') ?></td>
              <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
              <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
              <td><?= htmlspecialchars($u['stage'] ?? '-') ?></td>
              <td><?= htmlspecialchars($u['grade'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </main>
</div>
<?php include __DIR__.'/../includes/layout-foot.php'; ?>
