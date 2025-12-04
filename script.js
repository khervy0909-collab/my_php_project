document.addEventListener("DOMContentLoaded", () => {

    function bindDeleteConfirm() {
        document.querySelectorAll("a[href*='delete.php']").forEach(link => {
            link.removeEventListener('click', deleteHandler);
            link.addEventListener("click", deleteHandler);
        });
    }

    function deleteHandler(e){
        if (!confirm("Are you sure you want to delete this record?")) {
            e.preventDefault();
        }
    }

    bindDeleteConfirm();

    // Toggle add panel
    const toggleBtn = document.getElementById('toggleAdd');
    const addPanel = document.getElementById('addPanel');

    if(toggleBtn && addPanel){
        toggleBtn.addEventListener('click', () => {
            const hidden = addPanel.classList.toggle('panel--hidden');
            if(!hidden){
                const first = addPanel.querySelector('input[name="name"]');
                if(first) first.focus();
            }
        });
    }

    const rows = document.querySelectorAll('#infoTable tbody tr');
    rows.forEach((r, i) => setTimeout(()=> r.classList.add('visible'), i * 60));
});