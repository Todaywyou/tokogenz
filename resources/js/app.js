document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    const searchOpenBtns = document.querySelectorAll('[data-search-open]');
    const searchModal = document.querySelector('[data-search-modal]');
    const searchCloseBtns = document.querySelectorAll('[data-search-close]');
    const searchInput = document.querySelector('[data-search-input]');

    if (searchModal) {
        const openSearch = () => {
            searchModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 50);
            }
        };

        const closeSearch = () => {
            searchModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        searchOpenBtns.forEach((btn) => btn.addEventListener('click', openSearch));
        searchCloseBtns.forEach((btn) => btn.addEventListener('click', closeSearch));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !searchModal.classList.contains('hidden')) {
                closeSearch();
            }
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                openSearch();
            }
        });
    }

    const mainProductImage = document.querySelector('[data-product-main-image]');
    const productThumbs = document.querySelectorAll('[data-product-thumb]');

    if (mainProductImage && productThumbs.length > 0) {
        productThumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const newSrc = thumb.getAttribute('data-image-src');
                if (!newSrc) {
                    return;
                }
                mainProductImage.setAttribute('src', newSrc);

                productThumbs.forEach((item) => {
                    item.classList.remove('ring-2', 'ring-violet-600', 'border-violet-600');
                    item.classList.add('border-slate-200', 'opacity-75');
                });
                thumb.classList.add('ring-2', 'ring-violet-600', 'border-violet-600');
                thumb.classList.remove('border-slate-200', 'opacity-75');
            });
        });
    }

    const adminSidebarToggle = document.querySelector('[data-admin-sidebar-toggle]');
    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    const adminSidebarOverlay = document.querySelector('[data-admin-sidebar-overlay]');

    if (adminSidebarToggle && adminSidebar) {
        const toggleSidebar = () => {
            adminSidebar.classList.toggle('-translate-x-full');
            if (adminSidebarOverlay) {
                adminSidebarOverlay.classList.toggle('hidden');
            }
        };

        adminSidebarToggle.addEventListener('click', toggleSidebar);
        if (adminSidebarOverlay) {
            adminSidebarOverlay.addEventListener('click', toggleSidebar);
        }
    }

    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-wait');
                const original = btn.innerHTML;
                btn.setAttribute('data-original-html', original);
                btn.innerHTML = 'Memproses...';
            }
        });
    });
});
