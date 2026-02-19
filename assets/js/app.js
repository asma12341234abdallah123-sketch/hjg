function appTheme() {
  return {
    dark: localStorage.getItem('theme') === 'dark',
    toggleTheme() {
      this.dark = !this.dark;
      localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    }
  };
}

function dashboardLayout() {
  return {
    sidebarOpen: true,
    iconOnly: false,
    tasks: [
      { text: 'مراجعة واجب الرياضيات', done: false },
      { text: 'مشاهدة فيديو الكيمياء', done: true }
    ],
    newTask: '',
    editIndex: null,
    addTask() {
      if (!this.newTask.trim()) return;
      this.tasks.push({ text: this.newTask.trim(), done: false });
      this.newTask = '';
    },
    deleteTask(index) { this.tasks.splice(index, 1); },
    startEdit(index) {
      this.editIndex = index;
      this.newTask = this.tasks[index].text;
    },
    saveEdit() {
      if (this.editIndex === null || !this.newTask.trim()) return;
      this.tasks[this.editIndex].text = this.newTask.trim();
      this.newTask = '';
      this.editIndex = null;
    }
  }
}

function showCodePopup() {
  Swal.fire({
    title: 'تسجيل باستخدام الكود',
    input: 'text',
    inputLabel: 'ادخل كود السنتر',
    confirmButtonText: 'تحقق',
    showCancelButton: true,
    cancelButtonText: 'إلغاء',
    preConfirm: (value) => {
      if (!value) {
        Swal.showValidationMessage('الكود مطلوب');
      }
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) lucide.createIcons();
  const player = document.querySelector('#player');
  if (player) new Plyr('#player');

  const usersTable = document.querySelector('#usersTable');
  if (usersTable && window.$) {
    $('#usersTable').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json' } });
  }

  const adminChart = document.getElementById('adminChart');
  if (adminChart) {
    new Chart(adminChart, {
      type: 'bar',
      data: {
        labels: ['السبت','الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس'],
        datasets: [{ label: 'نشاط الطلاب', data: [12,19,8,15,22,16], backgroundColor: '#0f766e' }]
      }
    });
  }

  const editor = document.getElementById('codeDescription');
  if (editor && window.CKEDITOR) CKEDITOR.replace('codeDescription');
});
