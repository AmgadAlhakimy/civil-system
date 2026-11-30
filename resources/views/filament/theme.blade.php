<style id="civil-system-theme">
    .fi-body,
    .fi-main,
    .fi-main-ctn {
        background-color: var(--app-background) !important;
    }

    .fi-sidebar {
        background-color: var(--app-sidebar) !important;
    }

    .fi-sidebar-group-label {
        color: #ffffff !important;
    }

    .fi-sidebar-item-btn {
        background-color: transparent !important;
        color: #ffffff !important;
    }

    .fi-sidebar-item-label,
    .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    .fi-sidebar-item-btn:hover {
        background-color: var(--app-sidebar-hover) !important;
        color: #ffffff !important;
    }

    .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: var(--app-primary) !important;
        color: #ffffff !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    .fi-header {
        border-bottom-color: var(--app-border) !important;
    }

    .fi-section {
        border-color: var(--app-border) !important;
    }

    .fi-ta-outer {
        border-color: var(--app-border) !important;
    }

    .fi-btn-color-primary,
    .fi-btn-color-primary:hover,
    .fi-btn-color-primary:focus,
    .fi-btn-color-primary:focus-visible,
    .fi-btn-color-primary:active,
    .fi-btn-color-primary:disabled {
        color: #ffffff !important;
    }

    .fi-btn-color-primary span,
    .fi-btn-color-primary svg,
    .fi-btn-color-primary:hover span,
    .fi-btn-color-primary:hover svg,
    .fi-btn-color-primary:focus span,
    .fi-btn-color-primary:focus svg,
    .fi-btn-color-primary:focus-visible span,
    .fi-btn-color-primary:focus-visible svg,
    .fi-btn-color-primary:active span,
    .fi-btn-color-primary:active svg,
    .fi-btn-color-primary:disabled span,
    .fi-btn-color-primary:disabled svg {
        color: #ffffff !important;
    }

    .civil-save-button,
    .civil-save-button:hover,
    .civil-save-button:focus,
    .civil-save-button:focus-visible,
    .civil-save-button:active,
    .civil-save-button:disabled {
        color: #ffffff !important;
    }

    .civil-save-button span,
    .civil-save-button svg,
    .civil-save-button:hover span,
    .civil-save-button:hover svg,
    .civil-save-button:focus span,
    .civil-save-button:focus svg,
    .civil-save-button:focus-visible span,
    .civil-save-button:active span,
    .civil-save-button:active svg,
    .civil-save-button:disabled span,
    .civil-save-button:disabled svg {
        color: #ffffff !important;
    }

    .fi-input:focus,
    .fi-select:focus,
    .fi-textarea:focus {
        border-color: var(--app-primary) !important;
        --tw-ring-color: var(--app-primary) !important;
    }

    .fi-tabs-tab.fi-active {
        color: var(--app-primary) !important;
    }

    .fi-pagination-item.fi-active {
        background-color: var(--app-primary) !important;
    }

    /* الوضع الليلي */
    html.dark {
        color-scheme: dark;
        --app-background: #111827;
        --app-surface: #1f2937;
        --app-border: #374151;
    }

    html.dark body,
    html.dark .fi-body,
    html.dark .fi-main,
    html.dark .fi-main-ctn {
        background-color: var(--app-background) !important;
    }

    html.dark .fi-section,
    html.dark .fi-ta-outer,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-modal-window {
        background-color: var(--app-surface) !important;
        border-color: var(--app-border) !important;
    }

    html.dark .fi-header {
        background-color: var(--app-surface) !important;
        border-bottom-color: var(--app-border) !important;
    }

    html.dark .fi-input-wrp,
    html.dark .fi-select-input,
    html.dark .fi-ta-header-cell,
    html.dark .fi-ta-cell {
        background-color: var(--app-surface);
        border-color: var(--app-border);
    }

    /* كثافة العرض المضغوطة */
    html.civil-density-compact .fi-section {
        padding: 0.75rem !important;
    }

    html.civil-density-compact .fi-ta-cell,
    html.civil-density-compact .fi-ta-header-cell {
        padding-top: 0.45rem !important;
        padding-bottom: 0.45rem !important;
    }

    html.civil-density-compact .fi-fo-field-wrp {
        gap: 0.35rem !important;
    }

    html.civil-density-compact .fi-input-wrp {
        min-height: 2.25rem !important;
    }

    /* طي القائمة الجانبية على الشاشات الكبيرة */
    @media (min-width: 1024px) {
        html.civil-sidebar-collapsed {
            --sidebar-width: 4.5rem !important;
        }

        html.civil-sidebar-collapsed .fi-sidebar {
            width: 4.5rem !important;
            min-width: 4.5rem !important;
        }

        html.civil-sidebar-collapsed .fi-sidebar-group-label,
        html.civil-sidebar-collapsed .fi-sidebar-item-label,
        html.civil-sidebar-collapsed .fi-sidebar-group-collapse-button {
            display: none !important;
        }

        html.civil-sidebar-collapsed .fi-sidebar-item-btn {
            justify-content: center !important;
        }

        html.civil-sidebar-collapsed .fi-sidebar-item-icon {
            margin-inline: auto !important;
        }
    }
</style>

<script>
    (() => {
        const themes = @json(\App\Support\Themes::all());

        const root = document.documentElement;

        function applyTheme(themeName) {
            const theme = themes[themeName];

            if (!theme || !theme.css) {
                return;
            }

            const css = theme.css;

            root.style.setProperty('--app-primary', css.primary);
            root.style.setProperty('--app-primary-dark', css['primary-dark']);
            root.style.setProperty('--app-primary-light', css['primary-light']);
            root.style.setProperty('--app-sidebar', css.sidebar);
            root.style.setProperty('--app-sidebar-hover', css['sidebar-hover']);
            root.style.setProperty('--app-surface', css.surface);
            root.style.setProperty('--app-background', css.background);
            root.style.setProperty('--app-border', css.border);

            root.style.setProperty('--primary-50', css['primary-light']);
            root.style.setProperty('--primary-100', css['primary-light']);
            root.style.setProperty('--primary-200', css['primary-light']);
            root.style.setProperty('--primary-300', css['primary-light']);
            root.style.setProperty('--primary-400', css.primary);
            root.style.setProperty('--primary-500', css.primary);
            root.style.setProperty('--primary-600', css['primary-dark']);
            root.style.setProperty('--primary-700', css['primary-dark']);
            root.style.setProperty('--primary-800', css['primary-dark']);
            root.style.setProperty('--primary-900', css['primary-dark']);
        }


        function applyPreferences(preferences = {}) {
            const appearance =
                preferences.appearance ||
                localStorage.getItem('civil-system-appearance') ||
                'light';

            const sidebar =
                preferences.sidebar ||
                localStorage.getItem('civil-system-sidebar') ||
                'expanded';

            const density =
                preferences.density ||
                localStorage.getItem('civil-system-density') ||
                'comfortable';

            root.classList.toggle('dark', appearance === 'dark');

            root.classList.toggle(
                'civil-sidebar-collapsed',
                sidebar === 'collapsed'
            );

            root.classList.toggle(
                'civil-density-compact',
                density === 'compact'
            );

            if (appearance === 'dark') {
                root.style.setProperty('--app-background', '#111827');
                root.style.setProperty('--app-surface', '#1f2937');
                root.style.setProperty('--app-border', '#374151');
            } else {
                const themeName =
                    localStorage.getItem('civil-system-theme') || 'cyan';

                const theme = themes[themeName];

                if (theme?.css) {
                    root.style.setProperty(
                        '--app-background',
                        theme.css.background
                    );

                    root.style.setProperty(
                        '--app-surface',
                        theme.css.surface
                    );

                    root.style.setProperty(
                        '--app-border',
                        theme.css.border
                    );
                }
            }
        }


        window.applyCivilTheme = applyTheme;
        window.applyCivilPreferences = applyPreferences;

        function applySavedSettings() {
            const savedTheme =
                localStorage.getItem('civil-system-theme') || 'cyan';

            applyTheme(savedTheme);
            applyPreferences();
        }

        applySavedSettings();

        document.addEventListener('livewire:navigated', () => {
            applySavedSettings();
        });

        document.addEventListener('livewire:init', () => {
            Livewire.on('theme-updated', (event) => {
                const themeName =
                    typeof event === 'string'
                        ? event
                        : event.theme;

                localStorage.setItem(
                    'civil-system-theme',
                    themeName
                );

                applyTheme(themeName);
            });
        });
    })();
</script>
