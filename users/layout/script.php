
<script>
    // تأكيد الحذف باستخدام نفس الصفحة (doctors.php?delete_id=...)
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const doctorId = this.getAttribute('data-id');
            const doctorName = this.getAttribute('data-name');
            if (confirm(`⚠️ هل أنت متأكد من حذف الطبيب "${doctorName}"؟ لا يمكن التراجع عن هذا الإجراء.`)) {
                window.location.href = `doctors.php?delete_id=${doctorId}`;
            }
        });
    });
</script>