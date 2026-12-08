<style>
    [x-cloak] { display: none !important; }

    :root {
        --clay-bg: #EEF1F9;
        --clay-surface: #F9FAFF;
        --clay-text: #2D3142;
        --clay-muted: #7B839E;
        --clay-lavender: #7E74F1;
        --clay-lavender-soft: #E6E2FF;
        --clay-blue-soft: #D9ECFF;
        --clay-peach-soft: #FFE0DC;
        --clay-mint-soft: #D7F5E5;
        --clay-amber-soft: #FFF0D1;
    }

    body {
        background-color: var(--clay-bg) !important;
        color: var(--clay-text);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ============================================================
       CLAYMORPHISM CORE SURFACES
       ============================================================ */
    .clay-card,
    .glass-card {
        background: linear-gradient(145deg, #FFFFFF, #F4F6FD) !important;
        border-radius: 26px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.9) !important;
        box-shadow:
            10px 14px 28px rgba(140, 154, 194, 0.22),
            -6px -6px 16px rgba(255, 255, 255, 0.85),
            inset 0 4px 8px rgba(255, 255, 255, 0.95),
            inset 0 -6px 12px rgba(164, 178, 214, 0.24) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
    }

    .clay-card-sm {
        background: linear-gradient(145deg, #FFFFFF, #F5F7FE);
        border-radius: 20px;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        box-shadow:
            6px 8px 18px rgba(140, 154, 194, 0.18),
            -4px -4px 12px rgba(255, 255, 255, 0.85),
            inset 0 3px 6px rgba(255, 255, 255, 0.95),
            inset 0 -4px 8px rgba(164, 178, 214, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .clay-card-sm:hover {
        transform: translateY(-2px);
        box-shadow:
            8px 12px 24px rgba(140, 154, 194, 0.24),
            -4px -4px 12px rgba(255, 255, 255, 0.9),
            inset 0 3px 6px rgba(255, 255, 255, 0.95),
            inset 0 -4px 8px rgba(164, 178, 214, 0.24);
    }

    /* Soft Pastel Clay Cards (seperti kartu "Today" di referensi) */
    .clay-lavender {
        background: linear-gradient(145deg, #ECE8FF, #DDD6FE) !important;
        border-radius: 26px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow:
            10px 14px 28px rgba(126, 116, 241, 0.22),
            -6px -6px 16px rgba(255, 255, 255, 0.8),
            inset 0 4px 10px rgba(255, 255, 255, 0.9),
            inset 0 -6px 14px rgba(126, 116, 241, 0.26) !important;
    }

    .clay-hero-purple {
        background: linear-gradient(145deg, #8F85FA, #7468EE) !important;
        border-radius: 30px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
        box-shadow:
            12px 18px 34px rgba(116, 104, 238, 0.34),
            -6px -6px 18px rgba(255, 255, 255, 0.7),
            inset 0 5px 12px rgba(255, 255, 255, 0.42),
            inset 0 -8px 16px rgba(72, 58, 185, 0.38) !important;
        color: #FFFFFF !important;
    }

    .clay-header,
    .glass-header {
        background: linear-gradient(145deg, #FFFFFF, #F3F6FD) !important;
        border-bottom: none !important;
        box-shadow:
            0 10px 24px rgba(140, 154, 194, 0.16),
            inset 0 2px 6px rgba(255, 255, 255, 0.95),
            inset 0 -4px 8px rgba(164, 178, 214, 0.18) !important;
    }

    /* Clay Floating Pill Nav */
    .clay-nav-pill {
        background: linear-gradient(145deg, #FFFFFF, #F4F6FD);
        border-radius: 22px;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        box-shadow:
            8px 12px 24px rgba(140, 154, 194, 0.20),
            -4px -4px 12px rgba(255, 255, 255, 0.85),
            inset 0 3px 6px rgba(255, 255, 255, 0.95),
            inset 0 -4px 8px rgba(164, 178, 214, 0.20);
    }

    .clay-nav-active {
        background: linear-gradient(145deg, #ECE8FF, #DED7FE) !important;
        color: #5E52E5 !important;
        font-weight: 700 !important;
        border-radius: 14px !important;
        box-shadow:
            4px 6px 12px rgba(126, 116, 241, 0.20),
            inset 0 2px 5px rgba(255, 255, 255, 0.9),
            inset 0 -3px 6px rgba(126, 116, 241, 0.22) !important;
    }

    /* ============================================================
       CLAY ICON BOXES (Quick Actions & Project Squares)
       ============================================================ */
    .clay-icon {
        border-radius: 18px;
        border: 1.5px solid rgba(255, 255, 255, 0.85);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow:
            6px 8px 16px rgba(140, 154, 194, 0.22),
            -4px -4px 10px rgba(255, 255, 255, 0.85),
            inset 0 3px 6px rgba(255, 255, 255, 0.9),
            inset 0 -4px 8px rgba(155, 170, 208, 0.26);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .clay-icon:hover {
        transform: translateY(-3px) scale(1.03);
    }

    .clay-icon-white {
        background: linear-gradient(145deg, #FFFFFF, #F1F4FC);
        color: #6B5FF0;
    }

    .clay-icon-lavender {
        background: linear-gradient(145deg, #A398FB, #7E74F1);
        color: #FFFFFF;
        box-shadow:
            5px 8px 16px rgba(126, 116, 241, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(72, 58, 185, 0.35);
    }

    .clay-icon-blue {
        background: linear-gradient(145deg, #9EC9FA, #74B1F7);
        color: #FFFFFF;
        box-shadow:
            5px 8px 16px rgba(116, 177, 247, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(48, 115, 200, 0.3);
    }

    .clay-icon-peach {
        background: linear-gradient(145deg, #F6B2A8, #EC9084);
        color: #FFFFFF;
        box-shadow:
            5px 8px 16px rgba(236, 144, 132, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(190, 82, 70, 0.3);
    }

    .clay-icon-mint {
        background: linear-gradient(145deg, #86E3B8, #58CE97);
        color: #FFFFFF;
        box-shadow:
            5px 8px 16px rgba(88, 206, 151, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(34, 139, 92, 0.3);
    }

    .clay-avatar {
        background: linear-gradient(145deg, #9B90FA, #766AF0);
        color: #FFFFFF;
        border-radius: 9999px;
        border: 2px solid rgba(255, 255, 255, 0.7);
        box-shadow:
            5px 8px 16px rgba(118, 106, 240, 0.35),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(72, 58, 185, 0.35);
    }

    /* ============================================================
       CLAY BUTTONS + SMOOTH HOVER SCALE ANIMATIONS
       ============================================================ */
    .clay-btn,
    a[class*="rounded-xl"],
    button[class*="rounded-xl"],
    button[class*="rounded-2xl"] {
        transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.24s ease,
                    background-color 0.2s ease,
                    color 0.2s ease !important;
    }

    .clay-btn:not(:disabled):hover,
    a[class*="rounded-xl"]:hover,
    button[class*="rounded-xl"]:not(:disabled):hover,
    button[class*="rounded-2xl"]:not(:disabled):hover {
        transform: translateY(-2px) scale(1.03);
    }

    .clay-btn:not(:disabled):active,
    a[class*="rounded-xl"]:active,
    button[class*="rounded-xl"]:not(:disabled):active,
    button[class*="rounded-2xl"]:not(:disabled):active {
        transform: translateY(1px) scale(0.96);
    }

    a:focus-visible,
    button:focus-visible {
        outline: 2.5px solid #7E74F1;
        outline-offset: 2px;
    }

    .clay-btn {
        border-radius: 18px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
        font-weight: 700 !important;
    }

    .clay-btn-primary {
        background: linear-gradient(145deg, #8E84F7, #6D62E8) !important;
        color: #FFFFFF !important;
        box-shadow:
            6px 10px 20px rgba(109, 98, 232, 0.34),
            inset 0 3px 6px rgba(255, 255, 255, 0.45),
            inset 0 -4px 8px rgba(68, 54, 178, 0.38) !important;
    }

    .clay-btn-primary:hover {
        box-shadow:
            8px 14px 26px rgba(109, 98, 232, 0.44),
            inset 0 3px 6px rgba(255, 255, 255, 0.5),
            inset 0 -4px 8px rgba(68, 54, 178, 0.4) !important;
    }

    .clay-btn-secondary {
        background: linear-gradient(145deg, #FFFFFF, #F0F3FB) !important;
        color: #4A5168 !important;
        border: 1.5px solid rgba(255, 255, 255, 0.9) !important;
        box-shadow:
            5px 8px 16px rgba(140, 154, 194, 0.22),
            -3px -3px 10px rgba(255, 255, 255, 0.85),
            inset 0 3px 5px rgba(255, 255, 255, 0.95),
            inset 0 -4px 7px rgba(164, 178, 214, 0.24) !important;
    }

    .clay-btn-secondary:hover {
        transform: translateY(-2px);
        color: #6D62E8 !important;
    }

    .clay-btn-amber {
        background: linear-gradient(145deg, #FBBF4D, #F2992E) !important;
        color: #FFFFFF !important;
        box-shadow:
            6px 10px 20px rgba(242, 153, 46, 0.34),
            inset 0 3px 6px rgba(255, 255, 255, 0.45),
            inset 0 -4px 8px rgba(188, 102, 16, 0.35) !important;
    }

    .clay-btn-mint {
        background: linear-gradient(145deg, #4FD19A, #2FB37C) !important;
        color: #FFFFFF !important;
        box-shadow:
            6px 10px 20px rgba(47, 179, 124, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.45),
            inset 0 -4px 8px rgba(20, 118, 76, 0.35) !important;
    }

    .clay-btn-danger {
        background: linear-gradient(145deg, #FA5C5C, #DC2626) !important;
        color: #FFFFFF !important;
        border: 1.5px solid rgba(255, 255, 255, 0.35) !important;
        box-shadow:
            6px 10px 20px rgba(220, 38, 38, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.38),
            inset 0 -4px 8px rgba(153, 27, 27, 0.38) !important;
    }

    .clay-btn-danger:hover {
        background: linear-gradient(145deg, #EF4444, #B91C1C) !important;
        box-shadow:
            8px 12px 24px rgba(220, 38, 38, 0.42),
            inset 0 3px 6px rgba(255, 255, 255, 0.42),
            inset 0 -4px 8px rgba(153, 27, 27, 0.42) !important;
    }

    /* ============================================================
       CLAY INPUTS & FORM CONTROLS (Global Recessed Clay)
       ============================================================ */
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="number"],
    input[type="date"],
    input[type="datetime-local"],
    input[type="url"],
    select,
    textarea {
        background-color: #EEF1F9 !important;
        border: 1.5px solid rgba(255, 255, 255, 0.75) !important;
        border-radius: 16px !important;
        color: #2D3142 !important;
        box-shadow:
            inset 4px 5px 10px rgba(155, 169, 205, 0.28),
            inset -4px -4px 8px rgba(255, 255, 255, 0.9) !important;
        transition: box-shadow 0.2s ease, background-color 0.2s ease !important;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    input[type="datetime-local"]:focus,
    input[type="url"]:focus,
    select:focus,
    textarea:focus {
        background-color: #F6F8FE !important;
        outline: none !important;
        box-shadow:
            inset 3px 4px 8px rgba(126, 116, 241, 0.22),
            inset -3px -3px 6px rgba(255, 255, 255, 0.95),
            0 0 0 3px rgba(126, 116, 241, 0.22) !important;
    }

    /* ============================================================
       GLOBAL CLAY ENHANCEMENTS FOR EXISTING PURPLE/INDIGO BUTTONS & BADGES
       ============================================================ */
    a.bg-purple-600,
    button.bg-purple-600,
    a.from-purple-600,
    button.from-purple-600 {
        background: linear-gradient(145deg, #8E84F7, #6D62E8) !important;
        border-radius: 16px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.4) !important;
        box-shadow:
            6px 10px 20px rgba(109, 98, 232, 0.30),
            inset 0 3px 6px rgba(255, 255, 255, 0.42),
            inset 0 -4px 8px rgba(68, 54, 178, 0.34) !important;
    }

    a.from-purple-700,
    button.from-purple-700,
    div.from-purple-700,
    div.from-purple-800 {
        background: linear-gradient(145deg, #8F85FA, #7266EE) !important;
        border-radius: 28px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
        box-shadow:
            12px 18px 34px rgba(114, 102, 238, 0.32),
            -6px -6px 16px rgba(255, 255, 255, 0.65),
            inset 0 5px 12px rgba(255, 255, 255, 0.42),
            inset 0 -8px 16px rgba(72, 58, 185, 0.36) !important;
    }

    a.from-amber-500,
    button.from-amber-500 {
        background: linear-gradient(145deg, #FBBF4D, #F2992E) !important;
        border-radius: 16px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
        box-shadow:
            6px 10px 20px rgba(242, 153, 46, 0.32),
            inset 0 3px 6px rgba(255, 255, 255, 0.45),
            inset 0 -4px 8px rgba(188, 102, 16, 0.32) !important;
    }

    a.bg-emerald-600,
    button.from-green-600,
    button.bg-green-600 {
        background: linear-gradient(145deg, #4FD19A, #2FB37C) !important;
        border-radius: 16px !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
        box-shadow:
            6px 10px 18px rgba(47, 179, 124, 0.30),
            inset 0 3px 6px rgba(255, 255, 255, 0.45),
            inset 0 -4px 8px rgba(20, 118, 76, 0.32) !important;
    }

    /* Clay Progress Track */
    .clay-progress-track {
        background: #E5E9F5;
        border-radius: 9999px;
        box-shadow: inset 2px 3px 6px rgba(145, 160, 198, 0.35), inset -2px -2px 4px rgba(255, 255, 255, 0.9);
    }

    .clay-progress-fill {
        background: linear-gradient(145deg, #988FFA, #7266EE);
        border-radius: 9999px;
        box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.5), 0 2px 8px rgba(114, 102, 238, 0.35);
    }

    /* 3D Popout Effect for Hero */
    .perspective-1000 {
        perspective: 1000px;
    }
    .popout-3d {
        transform: perspective(1000px) rotateX(3deg) rotateY(-6deg) scale3d(1.02, 1.02, 1.02);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .popout-3d:hover {
        transform: perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1.05, 1.05, 1.05) translateY(-8px);
    }

    /* ============================================================
       SMOOTH PAGE TRANSITIONS & ANIMATED HAMBURGER
       ============================================================ */
    @keyframes clayPageEnter {
        0% {
            opacity: 0;
            transform: translateY(14px) scale(0.992);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .clay-page-enter {
        animation: clayPageEnter 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Sidebar Item Hover & Active Smoothness */
    .clay-sidebar-link {
        border-radius: 18px;
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .clay-sidebar-link:hover:not(.clay-nav-active) {
        background: rgba(236, 232, 255, 0.55);
        color: #6D62E8;
        transform: translateX(4px);
    }

    /* Animated 3-Line Hamburger -> X Morph */
    .hamburger-line {
        display: block;
        width: 20px;
        height: 2.5px;
        border-radius: 9999px;
        background-color: #6D62E8;
        transition: transform 0.35s cubic-bezier(0.68, -0.55, 0.265, 1.55),
                    opacity 0.22s ease,
                    width 0.25s ease;
    }

    /* Livewire Navigate Progress Bar Customization */
    #nprogress .bar {
        background: linear-gradient(90deg, #7E74F1, #74B1F7, #F6B2A8) !important;
        height: 3.5px !important;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
