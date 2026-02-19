<?php $title='لوحة الطالب'; include __DIR__.'/includes/layout-head.php'; ?>
<div x-data="dashboardLayout()" class="min-h-screen flex flex-col">
  <?php include __DIR__.'/includes/user-header.php'; ?>
  <div class="flex flex-1">
    <template x-if="sidebarOpen"><?php include __DIR__.'/includes/user-sidebar.php'; ?></template>
    <main class="flex-1 p-4 space-y-4">
      <div class="rounded-xl p-5 bg-gradient-to-r from-teal-700 to-amber-500 text-white">🌙 أهلاً بك في رحلتك التعليمية الرمضانية</div>
      <div class="grid md:grid-cols-2 gap-4">
        <section class="bg-white dark:bg-slate-900 p-4 rounded-xl">
          <h2 class="font-bold mb-3">المهام</h2>
          <div class="flex gap-2 mb-3">
            <input x-model="newTask" class="flex-1 border rounded-xl p-2" placeholder="أضف مهمة">
            <button @click="editIndex===null ? addTask() : saveEdit()" class="bg-teal-700 text-white px-3 rounded-xl">حفظ</button>
          </div>
          <template x-for="(task,idx) in tasks" :key="idx">
            <div class="flex items-center gap-2 border-b py-2">
              <input type="checkbox" x-model="task.done">
              <span :class="task.done ? 'line-through text-slate-400' : ''" x-text="task.text"></span>
              <button class="mr-auto" @click="startEdit(idx)"><i data-lucide="pencil"></i></button>
              <button @click="deleteTask(idx)"><i data-lucide="trash-2"></i></button>
            </div>
          </template>
        </section>
        <section class="bg-white dark:bg-slate-900 p-4 rounded-xl">
          <h2 class="font-bold mb-3">مشغل الفيديو</h2>
          <video id="player" playsinline controls>
            <source src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-1080p.mp4" type="video/mp4" />
          </video>
        </section>
      </div>
    </main>
  </div>
  <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-slate-900 border-t grid grid-cols-4 text-center py-2">
    <a href="#">الرئيسية</a><a href="#">المنهج</a><a href="#">الحساب</a><a href="#">المزيد</a>
  </nav>
</div>
<?php include __DIR__.'/includes/layout-foot.php'; ?>
