<header class="flex items-center justify-between p-4 bg-white dark:bg-slate-900 border-b">
  <div class="flex items-center gap-2">
    <button @click="iconOnly=!iconOnly" class="p-2 rounded-lg border"><i data-lucide="panel-left-close"></i></button>
    <button @click="sidebarOpen=!sidebarOpen" class="p-2 rounded-lg border"><i data-lucide="menu"></i></button>
  </div>
  <div class="text-sm"><?= date('Y-m-d H:i') ?></div>
  <div class="flex items-center gap-3">
    <div class="relative" x-data="{open:false}">
      <button @click="open=!open" class="p-2 border rounded-lg"><i data-lucide="bell"></i></button>
      <div x-show="open" x-transition class="absolute left-0 mt-2 w-56 bg-white dark:bg-slate-800 rounded-xl shadow p-3">لا توجد إشعارات جديدة</div>
    </div>
    <div class="relative" x-data="{open:false}">
      <button @click="open=!open" class="px-3 py-2 border rounded-lg">طالب_01</button>
      <div x-show="open" x-transition class="absolute left-0 mt-2 w-40 bg-white dark:bg-slate-800 rounded-xl shadow p-2"><a href="#" class="block p-2">الملف الشخصي</a><a href="#" class="block p-2">تسجيل خروج</a></div>
    </div>
    <button @click="toggleTheme()" class="p-2 border rounded-lg"><i data-lucide="moon-star"></i></button>
  </div>
</header>
