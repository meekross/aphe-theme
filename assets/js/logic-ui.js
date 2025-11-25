/**
 * Logic: UI Interactions (Modals, Drawers, Toggles)
 */
document.addEventListener('DOMContentLoaded', () => {

    // --- 1. Size Guide Modal ---
    const sgTrigger = document.getElementById('trigger-size-guide');
    const sgModal = document.getElementById('modal-size-guide');
    const sgCloseBtn = document.getElementById('close-size-guide');
    const sgBackdrop = document.getElementById('close-size-guide-backdrop');
    const sgPanel = document.getElementById('modal-panel');

    if (sgTrigger && sgModal) {
        const openSgModal = () => {
            sgModal.classList.remove('hidden');
            setTimeout(() => {
                sgModal.classList.remove('opacity-0');
                if (sgPanel) {
                    sgPanel.classList.remove('scale-95');
                    sgPanel.classList.add('scale-100');
                }
            }, 10);
        };

        const closeSgModal = () => {
            sgModal.classList.add('opacity-0');
            if (sgPanel) {
                sgPanel.classList.remove('scale-100');
                sgPanel.classList.add('scale-95');
            }
            setTimeout(() => {
                sgModal.classList.add('hidden');
            }, 500);
        };

        sgTrigger.addEventListener('click', (e) => {
            e.preventDefault();
            openSgModal();
        });

        if (sgCloseBtn) sgCloseBtn.addEventListener('click', closeSgModal);
        if (sgBackdrop) sgBackdrop.addEventListener('click', closeSgModal);

        // Tab Switching Logic
        const tabLinks = document.querySelectorAll('.sg-tab-link');
        const tabContents = document.querySelectorAll('.sg-tab-content');

        tabLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();

                // Remove active state from all links
                tabLinks.forEach(l => {
                    l.classList.remove('active', 'border-gold', 'text-white');
                    l.classList.add('border-transparent');
                });

                // Add active state to clicked link
                link.classList.add('active', 'border-gold', 'text-white');
                link.classList.remove('border-transparent');

                // Hide all contents
                tabContents.forEach(c => c.classList.add('hidden'));

                // Show target content
                const targetId = link.getAttribute('data-target');
                const targetContent = document.getElementById(targetId);
                if (targetContent) {
                    targetContent.classList.remove('hidden');
                }
            });
        });
    }


    // --- 2. Filter Drawer ---
    // Triggers might be added dynamically or exist on shop pages
    // We'll listen for clicks on elements with specific IDs or classes
    const filterTrigger = document.getElementById('trigger-filter'); // Need to add this button somewhere in archive-product.php
    const filterDrawer = document.getElementById('filter-drawer');
    const filterBackdrop = document.getElementById('filter-backdrop');
    const filterClose = document.getElementById('close-filter');
    const filterPanel = filterDrawer ? filterDrawer.querySelector('.bg-surface') : null;

    if (filterDrawer) {
        const openFilter = () => {
            filterDrawer.classList.remove('hidden');
            setTimeout(() => {
                if (filterBackdrop) filterBackdrop.classList.remove('opacity-0');
                if (filterPanel) filterPanel.classList.remove('translate-x-full');
            }, 10);
        };

        const closeFilter = () => {
            if (filterBackdrop) filterBackdrop.classList.add('opacity-0');
            if (filterPanel) filterPanel.classList.add('translate-x-full');
            setTimeout(() => {
                filterDrawer.classList.add('hidden');
            }, 500);
        };

        // Event Delegation for dynamically added triggers? Or just direct if it exists
        if (filterTrigger) {
            filterTrigger.addEventListener('click', (e) => {
                e.preventDefault();
                openFilter();
            });
        }

        if (filterClose) filterClose.addEventListener('click', closeFilter);
        if (filterBackdrop) filterBackdrop.addEventListener('click', closeFilter);
    }
});
