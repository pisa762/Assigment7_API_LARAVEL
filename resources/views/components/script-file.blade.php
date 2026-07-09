<script>
    // Simple Interaction logic for Search Focus
    const searchInput = document.querySelector('input[type="text"]');
    const searchIcon = searchInput.previousElementSibling;

    searchInput.addEventListener('focus', () => {
        searchIcon.classList.add('text-primary');
    });

    searchInput.addEventListener('blur', () => {
        searchIcon.classList.remove('text-primary');
    });

    // Toggle Sidebar for mobile (very simple implementation)
    const menuBtn = document.querySelector('header button.md\\:hidden');
    const sidebar = document.querySelector('aside');

    menuBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('w-full');
        sidebar.classList.toggle('inset-0');
    });
</script>