<aside class="desktop-sidebar w-64 bg-white dark:bg-slate-900 border-l p-4 space-y-2" :class="iconOnly ? 'w-20 sidebar-collapsed' : ''">
  <?php $items=['الرئيسية'=>'home','المنهج'=>'book-open','الكورسات'=>'monitor-play','الاشتراكات'=>'credit-card','اسأل معلم'=>'message-circle-question','أسئلتي'=>'messages-square','الإعدادات'=>'settings','تسجيل الخروج'=>'log-out'];
  foreach($items as $label=>$icon): ?>
    <a href="#" class="sidebar-link flex items-center gap-2 rounded-xl p-3 hover:bg-teal-50 dark:hover:bg-slate-800"><i data-lucide="<?= $icon ?>"></i><span class="sidebar-label"><?= $label ?></span></a>
  <?php endforeach; ?>
</aside>
