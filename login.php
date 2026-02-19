<?php $title = 'تسجيل الدخول'; include __DIR__ . '/includes/layout-head.php'; ?>
<div class="min-h-screen bg-ramadan-pattern grid md:grid-cols-2 p-6">
  <div class="hidden md:flex items-center justify-center mt-10 ml-10">
    <img class="rounded-xl w-full h-[85vh] object-cover" src="https://images.unsplash.com/photo-1519817914152-22f90e9f7a2d?q=80&w=1200&auto=format&fit=crop" alt="ramadan">
  </div>

  <div class="flex items-center justify-center">
    <div class="glass rounded-xl p-8 w-full max-w-xl border border-amber-200 dark:border-amber-700">
      <h1 class="text-2xl font-bold mb-6 text-ramadan-700 dark:text-amber-300">تسجيل الدخول</h1>
      <form class="space-y-4" onsubmit="event.preventDefault(); Swal.fire('نجاح','تم تسجيل الدخول بنجاح','success')">
        <input class="w-full p-3 rounded-xl border" placeholder="رقم الهاتف / اسم المستخدم / البريد" required>
        <input type="password" class="w-full p-3 rounded-xl border" placeholder="كلمة المرور" required>
        <div class="flex gap-3">
          <button class="flex-1 bg-teal-700 text-white py-3 rounded-xl">دخول</button>
          <button type="button" onclick="showCodePopup()" class="flex-1 bg-amber-500 text-white py-3 rounded-xl">الدخول بالكود</button>
        </div>
      </form>
      <a href="register.php" class="mt-4 block text-sm text-teal-700 dark:text-amber-300">إنشاء حساب جديد</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/layout-foot.php'; ?>
