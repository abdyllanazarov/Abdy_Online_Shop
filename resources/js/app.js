// Abdy Shop Interactive Glassmorphism UI & Theme Controller

document.addEventListener('DOMContentLoaded', () => {
    // 1. Toast Notification Helper (Strictly #018C52 & #EB730E)
    window.showToast = function (message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto transform transition-all duration-300 translate-y-4 opacity-0 flex items-center gap-3 px-5 py-3.5 rounded-2xl border backdrop-blur-xl shadow-2xl text-sm font-bold text-white ${
            type === 'success'
                ? 'bg-[#018C52] border-[#018C52]/50 shadow-[#018C52]/40'
                : 'bg-[#EB730E] border-[#EB730E]/50 shadow-[#EB730E]/40'
        }`;

        const icon = type === 'success'
            ? `<svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>`
            : `<svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>`;

        toast.innerHTML = `${icon}<span>${message}</span>`;
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-4', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    };

    // 2. Theme Toggle (Light / Dark Mode)
    window.toggleTheme = function () {
        const isDark = document.documentElement.classList.contains('dark');
        if (isDark) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
            updateThemeIcons('light');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
            updateThemeIcons('dark');
        }
    };

    function updateThemeIcons(theme) {
        const sunIcons = document.querySelectorAll('.theme-sun-icon');
        const moonIcons = document.querySelectorAll('.theme-moon-icon');
        if (theme === 'dark') {
            sunIcons.forEach(el => el.classList.remove('hidden'));
            moonIcons.forEach(el => el.classList.add('hidden'));
        } else {
            sunIcons.forEach(el => el.classList.add('hidden'));
            moonIcons.forEach(el => el.classList.remove('hidden'));
        }
    }

    const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    updateThemeIcons(currentTheme);

    // 3. Language Dropdown Click Toggle
    const langBtn = document.getElementById('langDropdownBtn');
    const langMenu = document.getElementById('langDropdownMenu');

    if (langBtn && langMenu) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            langMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!langBtn.contains(e.target) && !langMenu.contains(e.target)) {
                langMenu.classList.add('hidden');
            }
        });
    }

    // 4. AJAX Add to Cart
    document.querySelectorAll('.ajax-add-to-cart').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const originalContent = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin h-4 w-4 mx-auto text-current" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>`;

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (data.success) {
                    window.showToast(data.message, 'success');

                    // Update header badge
                    const badges = document.querySelectorAll('.cart-badge-count');
                    badges.forEach((b) => {
                        b.textContent = data.totalItems;
                        b.classList.remove('hidden');
                        b.classList.add('scale-125');
                        setTimeout(() => b.classList.remove('scale-125'), 300);
                    });
                } else {
                    window.showToast(data.message || 'Error', 'error');
                }
            } catch (err) {
                // Fallback to normal form submit if fetch fails
                form.submit();
                return;
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }
        });
    });

    // 5. Checkout Modal Controls
    window.openCheckoutModal = function () {
        const modal = document.getElementById('checkoutModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeCheckoutModal = function () {
        const modal = document.getElementById('checkoutModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    };

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            window.closeCheckoutModal();
        }
    });
});
