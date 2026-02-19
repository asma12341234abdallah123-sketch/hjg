<?php
$title = 'إنشاء حساب';
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataPath = __DIR__ . '/data/users.json';
    $users = json_decode(file_get_contents($dataPath), true) ?: [];

    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^(010|011|012|015)\d{8}$/', $phone)) $errors[] = 'رقم الهاتف غير صحيح.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'البريد الإلكتروني غير صحيح.';
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*\d$/', $username)) $errors[] = 'اسم المستخدم يجب أن يبدأ بحرف وينتهي برقم.';
    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password)) $errors[] = 'كلمة المرور ضعيفة.';

    foreach ($users as $u) {
        if (($u['phone'] ?? '') === $phone) $errors[] = 'رقم الهاتف مستخدم.';
        if (($u['email'] ?? '') === $email) $errors[] = 'البريد الإلكتروني مستخدم.';
        if (($u['username'] ?? '') === $username) $errors[] = 'اسم المستخدم مستخدم.';
    }

    if (!$errors) {
        $users[] = $_POST;
        file_put_contents($dataPath, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $success = true;
    }
}
include __DIR__ . '/includes/layout-head.php';
?>
<div x-data="{step:1}" class="min-h-screen bg-ramadan-pattern grid md:grid-cols-2 p-6">
  <div class="hidden md:flex items-center justify-center mt-10 ml-10">
    <img class="rounded-xl w-full h-[85vh] object-cover" src="https://images.unsplash.com/photo-1588075592446-265fd1e6e76f?q=80&w=1200&auto=format&fit=crop" alt="students">
  </div>
  <div class="flex items-center justify-center">
    <form method="post" class="glass w-full max-w-2xl rounded-xl p-6 space-y-5 border border-teal-200">
      <h1 class="text-2xl font-bold">إنشاء حساب جديد</h1>

      <?php if ($errors): ?><div class="p-3 rounded bg-red-100 text-red-700"><?= implode('<br>', $errors) ?></div><?php endif; ?>
      <?php if ($success): ?><div class="p-3 rounded bg-green-100 text-green-700">تم إنشاء الحساب بنجاح</div><?php endif; ?>

      <div x-show="step===1" class="space-y-3">
        <input name="phone" class="w-full p-3 border rounded-xl" placeholder="رقم الهاتف" required>
        <input name="email" class="w-full p-3 border rounded-xl" placeholder="البريد الإلكتروني" required>
        <input name="username" class="w-full p-3 border rounded-xl" placeholder="اسم المستخدم" required>
      </div>

      <div x-show="step===2" class="grid md:grid-cols-2 gap-3">
        <input name="first_name" class="p-3 border rounded-xl" placeholder="الاسم الأول" required>
        <input name="second_name" class="p-3 border rounded-xl" placeholder="الاسم الثاني" required>
        <input name="third_name" class="p-3 border rounded-xl" placeholder="الاسم الثالث" required>
        <input name="fourth_name" class="p-3 border rounded-xl" placeholder="الاسم الرابع" required>
        <select name="gender" class="p-3 border rounded-xl" required><option value="">النوع</option><option>ذكر</option><option>أنثى</option></select>
        <input type="date" name="birth_date" class="p-3 border rounded-xl" required>
      </div>

      <div x-show="step===3" class="space-y-3">
        <input name="father_phone" class="w-full p-3 border rounded-xl" placeholder="رقم هاتف الأب" required>
        <input name="mother_phone" class="w-full p-3 border rounded-xl" placeholder="رقم هاتف الأم" required>
      </div>

      <div x-show="step===4" class="space-y-3">
        <select name="stage" id="stage" class="w-full p-3 border rounded-xl" required onchange="updateSpecialization()">
          <option value="">اختر المرحلة</option>
          <option value="ابتدائي">ابتدائي</option><option value="إعدادي">إعدادي</option><option value="ثانوي">ثانوي</option>
        </select>
        <select name="grade" id="grade" class="w-full p-3 border rounded-xl" required></select>
        <select name="education_type" id="education_type" class="w-full p-3 border rounded-xl" required onchange="updateSpecialization()">
          <option value="">نوع التعليم</option><option value="عام">عام</option><option value="أزهري">أزهري</option>
        </select>
        <select name="specialization" id="specialization" class="w-full p-3 border rounded-xl" required></select>
      </div>

      <div x-show="step===5" class="space-y-3">
        <input type="password" name="password" id="password" class="w-full p-3 border rounded-xl" placeholder="كلمة المرور" required>
        <input type="password" name="confirm_password" id="confirm_password" class="w-full p-3 border rounded-xl" placeholder="تأكيد كلمة المرور" required>
        <div class="space-y-2 text-sm">
          <?php $policies=['استخدام الحساب شخصي فقط','منع مشاركة كلمة المرور','منع المحتوى المسيء','الالتزام بمواعيد الحصص','احترام المعلمين والزملاء','المنصة للأغراض التعليمية فقط'];
          foreach($policies as $i=>$p): ?>
            <label class="flex items-center gap-2"><input type="checkbox" required> <span><?= $p ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex gap-3">
        <button type="button" @click="if(step>1) step--" class="px-4 py-2 rounded-xl border">السابق</button>
        <button type="button" @click="if(step<5){const inputs=[...$el.closest('form').querySelectorAll('[x-show=\"step===\''+step+'\'\'] input,[x-show=\"step===\''+step+'\'\'] select')];const ok=inputs.every(i=>i.checkValidity());if(!ok){Swal.fire('خطأ','اكمل كل الحقول بشكل صحيح','error');return;}step++;Swal.fire('ممتاز','تم التحقق من الخطوة','success');}" class="px-4 py-2 rounded-xl bg-teal-700 text-white">التالي</button>
        <button class="mr-auto px-4 py-2 rounded-xl bg-amber-500 text-white">إنشاء الحساب</button>
      </div>
    </form>
  </div>
</div>
<script>
function updateSpecialization(){
  const stage=document.getElementById('stage')?.value; const type=document.getElementById('education_type')?.value;
  const grade=document.getElementById('grade'); const spec=document.getElementById('specialization');
  if(!grade||!spec) return;
  const grades={
    'ابتدائي':['الصف الخامس الابتدائي','الصف السادس الابتدائي'],
    'إعدادي':['الصف الأول الإعدادي','الصف الثاني الإعدادي','الصف الثالث الإعدادي'],
    'ثانوي':['الصف الأول الثانوي','الصف الثاني الثانوي','الصف الثالث الثانوي']
  };
  grade.innerHTML='<option value="">اختر الصف</option>' + (grades[stage]||[]).map(g=>`<option>${g}</option>`).join('');
  let specs=[];
  if(stage==='ثانوي'&&type==='عام') specs=['علمي علوم','علمي رياضة','أدبي'];
  else if(stage==='ثانوي'&&type==='أزهري') specs=['علمي','أدبي'];
  else specs=['عام'];
  spec.innerHTML='<option value="">اختر التخصص</option>'+specs.map(s=>`<option>${s}</option>`).join('');
}
</script>
<?php include __DIR__ . '/includes/layout-foot.php'; ?>
