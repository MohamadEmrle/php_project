<script>
    // عناصر DOM
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const dynamicContent = document.getElementById('dynamicContent');
    const appointmentsHtml = document.getElementById('appointmentsContent').innerHTML;
    const doctorsHtml = dynamicContent.innerHTML;
    const pageTitle = document.getElementById('pageTitle');

    // وظيفة فتح/غلق القائمة الجانبية على الموبايل
    function toggleSidebar(open) {
        if (window.innerWidth <= 768) {
            if (open) {
                sidebar.classList.add('open');
                sidebar.classList.remove('closed');
            } else {
                sidebar.classList.remove('open');
                sidebar.classList.add('closed');
            }
        } else {
            // على سطح المكتب لا نستخدم التبديل
            sidebar.classList.remove('open', 'closed');
        }
    }

    // إغلاق القائمة عند الضغط على ✕
    closeSidebarBtn.addEventListener('click', function() {
        toggleSidebar(false);
    });

    // فتح القائمة عند الضغط على ☰
    menuToggleBtn.addEventListener('click', function() {
        toggleSidebar(true);
    });

    // تبديل تبويب الأطباء / المواعيد (وظيفة أساسية)
    const doctorsTab = document.querySelector('.nav-btn[data-tab="doctors"]');
    const appointmentsTab = document.querySelector('.nav-btn[data-tab="appointments"]');

    function setActiveTab(tab) {
        if (tab === 'doctors') {
            dynamicContent.innerHTML = doctorsHtml;
            pageTitle.innerHTML = '👨‍⚕️ الأطباء';
            doctorsTab.classList.add('active');
            appointmentsTab.classList.remove('active');
        } else {
            dynamicContent.innerHTML = appointmentsHtml;
            pageTitle.innerHTML = '📋 مواعيدي';
            appointmentsTab.classList.add('active');
            doctorsTab.classList.remove('active');
        }
    }

    doctorsTab.addEventListener('click', () => setActiveTab('doctors'));
    appointmentsTab.addEventListener('click', () => setActiveTab('appointments'));

    // عند تغيير حجم النافذة إعادة ضبط حالة القائمة الجانبية
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('open', 'closed');
            sidebar.style.width = ''; // إعادة العرض الأصلي
        } else {
            // على الموبايل نجعل القائمة مغلقة افتراضياً إذا لم تكن مفتوحة
            if (!sidebar.classList.contains('open')) {
                sidebar.classList.add('closed');
            }
        }
    });

    // تهيئة أولية: على الموبايل القائمة مغلقة، على سطح المكتب مفتوحة
    if (window.innerWidth <= 768) {
        sidebar.classList.add('closed');
    } else {
        sidebar.classList.remove('closed', 'open');
    }
</script>