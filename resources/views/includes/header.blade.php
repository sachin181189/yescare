<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>YES CARE FOUNDATION - Dedicated Foundation for Diabetic Patients</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="YES Care Foundation - Dedicated non-profit healthcare organization for diabetic patient care, monthly checkups, doctor consultations, and health awareness in Uttar Pradesh.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="Favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="Favicon/favicon.svg" />
    <link rel="shortcut icon" href="Favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="Favicon/apple-touch-icon.png" />
    <!-- <link rel="manifest" href="Favicon/site.webmanifest" /> -->
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (Compiled) -->
    <link href="{{ URL::asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#ffffff">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .text-danger{
            color: red;
        }



/* ==========================================
   YES Care Foundation
   Add to Home Screen Button
   Large | Fixed Bottom Left | Responsive
========================================== */

#installAppBtn.install-app-btn {
    position: fixed !important;
    bottom: 85px !important;
    left: 15px !important;
    top: auto !important;
    right: auto !important;

    z-index: 99999 !important;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    width: auto;
    max-width: calc(100vw - 30px);
    box-sizing: border-box;

    padding: 13px 17px;
    margin: 0;

    background: linear-gradient(135deg, #087f5b, #15966b);
    color: #ffffff;

    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 13px;

    font-family: inherit;
    font-size: 14px;
    line-height: 1.4;
    text-align: left;
    text-decoration: none;

    box-shadow: 0 5px 18px rgba(8, 127, 91, 0.30);

    cursor: pointer;
    outline: none;

    transition:
        background 0.2s ease,
        box-shadow 0.2s ease,
        transform 0.2s ease;
}

/* Hide button when required */
#installAppBtn[hidden] {
    display: none !important;
}

/* Hover effect */
#installAppBtn.install-app-btn:hover {
    background: linear-gradient(135deg, #066b4d, #087f5b);
    color: #ffffff;

    box-shadow: 0 7px 22px rgba(8, 127, 91, 0.35);
    transform: translateY(-2px);
}

/* Keyboard accessibility */
#installAppBtn.install-app-btn:focus-visible {
    outline: 3px solid #8de5c3;
    outline-offset: 3px;
}

/* Install icon */
#installAppBtn .install-app-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 10px;

    color: #ffffff;
}

#installAppBtn .install-app-icon svg {
    display: block;
    width: 24px;
    height: 24px;
}

/* Text container */
#installAppBtn .install-app-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 3px;

    white-space: nowrap;
}

/* Main button text */
#installAppBtn .install-app-text strong {
    display: block;
    color: #ffffff;

    font-size: 14px;
    font-weight: 700;
    line-height: 1.4;
}

/* Subtitle */
#installAppBtn .install-app-text small {
    display: block;
    color: rgba(255, 255, 255, 0.90);

    font-size: 11px;
    font-weight: 400;
    line-height: 1.4;
}

/* Arrow */
#installAppBtn .install-app-arrow {
    display: flex;
    align-items: center;
    justify-content: center;

    margin-left: 2px;
    color: #ffffff;

    font-size: 26px;
    line-height: 1;

    transition: transform 0.2s ease;
}

#installAppBtn:hover .install-app-arrow {
    transform: translateX(3px);
}

/* ==========================================
   Tablet
========================================== */

@media (max-width: 768px) {
    #installAppBtn.install-app-btn {
        bottom: 80px !important;
        left: 12px !important;

        gap: 10px;
        padding: 11px 14px;
    }

    #installAppBtn .install-app-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
    }

    #installAppBtn .install-app-text strong {
        font-size: 13px;
    }

    #installAppBtn .install-app-text small {
        font-size: 10px;
    }
}

/* ==========================================
   Mobile
========================================== */

@media (max-width: 480px) {
    #installAppBtn.install-app-btn {
        bottom: 75px !important;
        left: 10px !important;
        right: auto !important;
        top: auto !important;

        gap: 9px;
        padding: 10px 13px;

        max-width: calc(100vw - 20px);
        border-radius: 11px;
    }

    #installAppBtn .install-app-icon {
        width: 35px;
        height: 35px;
        flex-basis: 35px;

        border-radius: 8px;
    }

    #installAppBtn .install-app-icon svg {
        width: 21px;
        height: 21px;
    }

    #installAppBtn .install-app-text {
        gap: 3px;
    }

    #installAppBtn .install-app-text strong {
        font-size: 13px;
    }

    #installAppBtn .install-app-text small {
        font-size: 10px;
    }

    #installAppBtn .install-app-arrow {
        font-size: 23px;
    }
}

/* ==========================================
   Small Mobile
========================================== */

@media (max-width: 360px) {
    #installAppBtn.install-app-btn {
        bottom: 70px !important;
        left: 8px !important;

        gap: 7px;
        padding: 9px 10px;
    }

    #installAppBtn .install-app-icon {
        width: 31px;
        height: 31px;
        flex-basis: 31px;
    }

    #installAppBtn .install-app-text strong {
        font-size: 12px;
    }

    #installAppBtn .install-app-text small {
        font-size: 9px;
    }

    #installAppBtn .install-app-arrow {
        font-size: 20px;
    }
}

/* ==========================================
   Accessibility
========================================== */

@media (prefers-reduced-motion: reduce) {
    #installAppBtn.install-app-btn,
    #installAppBtn .install-app-arrow {
        transition: none;
    }
}

#notificationWrapper {
    z-index: 99 !important;
}

#notificationPopup {
    position: absolute !important;
    z-index: 100001 !important;
}


    </style>


    <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=6ab8e04896e76683f6e908e0&product=sop' async='async'></script>
    
    <script>
        // ─── Synchronous Language Init (prevents flash-of-wrong-language) ───
        // Runs before first paint so correct language shows immediately
        (function() {
            const lang = localStorage.getItem('preferredLang') || 'en';
            document.documentElement.setAttribute('data-lang-init', lang);
        })();
    </script>
    <script>
        // ─── Language Toggle System ───────────────────────────────────────────
        function setLanguage(lang) {
            localStorage.setItem('preferredLang', lang);
            document.documentElement.setAttribute('data-lang-init', lang);

            // Update desktop toggle pill buttons
            const hiBtn = document.getElementById('btn-lang-hi');
            const enBtn = document.getElementById('btn-lang-en');
            if (hiBtn && enBtn) {
                if (lang === 'hi') {
                    hiBtn.className = "relative z-10 px-3.5 py-1 text-xs font-bold rounded-full transition-all duration-200 bg-brand-green text-white shadow-sm";
                    hiBtn.setAttribute('aria-pressed', 'true');
                    enBtn.className = "relative z-10 px-3.5 py-1 text-xs font-semibold rounded-full transition-all duration-200 text-slate-600 hover:text-slate-900";
                    enBtn.setAttribute('aria-pressed', 'false');
                } else {
                    enBtn.className = "relative z-10 px-3.5 py-1 text-xs font-bold rounded-full transition-all duration-200 bg-brand-green text-white shadow-sm";
                    enBtn.setAttribute('aria-pressed', 'true');
                    hiBtn.className = "relative z-10 px-3.5 py-1 text-xs font-semibold rounded-full transition-all duration-200 text-slate-600 hover:text-slate-900";
                    hiBtn.setAttribute('aria-pressed', 'false');
                }
            }

            // Update mobile toggle pill buttons
            const hiBtnMob = document.getElementById('btn-lang-hi-mob');
            const enBtnMob = document.getElementById('btn-lang-en-mob');
            if (hiBtnMob && enBtnMob) {
                if (lang === 'hi') {
                    hiBtnMob.className = "px-2.5 py-1 text-[11px] font-bold rounded-full bg-brand-green text-white";
                    enBtnMob.className = "px-2.5 py-1 text-[11px] font-medium rounded-full text-slate-600";
                } else {
                    enBtnMob.className = "px-2.5 py-1 text-[11px] font-bold rounded-full bg-brand-green text-white";
                    hiBtnMob.className = "px-2.5 py-1 text-[11px] font-medium rounded-full text-slate-600";
                }
            }

            // Cross-fade all [data-lang] elements across the page
            document.querySelectorAll('[data-lang]').forEach(el => {
                if (el.getAttribute('data-lang') === lang) {
                    el.classList.remove('hide-lang');
                    // Small RAF delay allows the browser to remove display:none before fading in
                    requestAnimationFrame(() => el.classList.remove('opacity-0'));
                } else {
                    el.classList.add('opacity-0');
                    setTimeout(() => el.classList.add('hide-lang'), 220);
                }
            });

            // Sync input/textarea placeholders via data-placeholder-hi / data-placeholder-en
            document.querySelectorAll('[data-placeholder-hi],[data-placeholder-en]').forEach(el => {
                const ph = el.getAttribute('data-placeholder-' + lang);
                if (ph) el.placeholder = ph;
            });

            // Sync image alt text via data-alt-hi / data-alt-en
            document.querySelectorAll('img[data-alt-hi],img[data-alt-en]').forEach(img => {
                const alt = img.getAttribute('data-alt-' + lang);
                if (alt) img.alt = alt;
            });
        }

        // ─── First-Visit Notice Modal ─────────────────────────────────────────
        function closeNoticeModal() {
            const modal = document.getElementById('firstVisitNoticeModal');
            if (modal) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => modal.remove(), 300);
            }
            localStorage.setItem('hasSeenNotice', 'true');
        }

        // ─── Scroll Reveal Animation  ─────────
        function initScrollReveal() {
            const revealSelector = '.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right, .scroll-reveal-scale, .lazy-section';
            
            // Respect user preferences for reduced motion
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.querySelectorAll(revealSelector).forEach(el => {
                    el.classList.add('revealed', 'opacity-100', 'translate-y-0', 'translate-x-0', 'scale-100');
                    el.classList.remove('opacity-0', 'translate-y-8', 'translate-y-10', '-translate-x-8', 'translate-x-8', 'scale-95');
                });
                return;
            }

            const elements = document.querySelectorAll(revealSelector);
            if (!elements.length) return;

            if (!('IntersectionObserver' in window)) {
                elements.forEach(el => {
                    el.classList.add('revealed', 'opacity-100', 'translate-y-0', 'translate-x-0', 'scale-100');
                    el.classList.remove('opacity-0', 'translate-y-8', 'translate-y-10', '-translate-x-8', 'translate-x-8', 'scale-95');
                });
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        target.classList.add('revealed', 'opacity-100', 'translate-y-0', 'translate-x-0', 'scale-100');
                        target.classList.remove('opacity-0', 'translate-y-8', 'translate-y-10', '-translate-x-8', 'translate-x-8', 'scale-95');
                        obs.unobserve(target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            });

            elements.forEach(el => observer.observe(el));
        }

        // document.addEventListener('DOMContentLoaded', () => {
        //     const savedLang = localStorage.getItem('preferredLang') || 'en';
        //     setLanguage(savedLang);

        //     // Initialize Scroll Reveal Animations
        //     initScrollReveal();

        //     // ── First-visit notice modal ──────────────────────────────────
        //     const modal = document.getElementById('firstVisitNoticeModal');
        //     if (modal) {
        //         if (!localStorage.getItem('hasSeenNotice')) {
        //             setTimeout(() => modal.classList.remove('opacity-0', 'pointer-events-none'), 800);
        //         } else {
        //             modal.remove();
        //         }
        //     }

        //     // Escape key closes the notice modal
        //     document.addEventListener('keydown', e => {
        //         if (e.key === 'Escape') closeNoticeModal();
        //     });

        //     // ── Mobile menu toggle ────────────────────────────────────────
        //     const mobBtn  = document.getElementById('mobileMenuBtn');
        //     const mobMenu = document.getElementById('mobileMenu');
        //     const mobIcon = document.getElementById('mobileMenuIcon');

        //     function closeMobileMenu() {
        //         if (!mobMenu || mobMenu.classList.contains('hidden')) return;
        //         mobMenu.classList.add('hidden');
        //         if (mobIcon) mobIcon.className = 'fas fa-bars text-lg';
        //         if (mobBtn)  mobBtn.setAttribute('aria-expanded', 'false');
        //     }

        //     if (mobBtn && mobMenu) {
        //         mobBtn.addEventListener('click', () => {
        //             const isHidden = mobMenu.classList.contains('hidden');
        //             mobMenu.classList.toggle('hidden');
        //             if (mobIcon) mobIcon.className = isHidden ? 'fas fa-times text-lg' : 'fas fa-bars text-lg';
        //             mobBtn.setAttribute('aria-expanded', String(isHidden));
        //         });

        //         // Auto-close when any link inside the mobile drawer is clicked
        //         mobMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMobileMenu));

        //         // Close on click-outside
        //         document.addEventListener('click', e => {
        //             if (!mobBtn.contains(e.target) && !mobMenu.contains(e.target)) closeMobileMenu();
        //         });
        //     }
        // });

        // second js
        function switchTab(targetId) {
            // Hide all panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.add('hidden');
                panel.classList.remove('opacity-100', 'translate-y-0');
                panel.classList.add('opacity-0', 'translate-y-2');
            });

            // Deactivate all desktop and mobile tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-brand-green', 'text-white', 'shadow-glow-green', 'font-bold', 'border-brand-green');
                btn.classList.add('text-slate-700', 'hover:bg-slate-50', 'hover:text-brand-green', 'font-medium', 'border-transparent');
                
                const iconBox = btn.querySelector('.tab-icon-box');
                if (iconBox) {
                    iconBox.classList.remove('bg-white/20', 'text-white');
                    iconBox.classList.add('bg-slate-100', 'text-slate-600');
                }
                const chevron = btn.querySelector('.tab-chevron');
                if (chevron) {
                    chevron.classList.remove('text-white', 'translate-x-1');
                    chevron.classList.add('text-slate-400');
                }
            });

            // Show targeted panel
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) {
                targetPanel.classList.remove('hidden');
                requestAnimationFrame(() => {
                    targetPanel.classList.remove('opacity-0', 'translate-y-2');
                    targetPanel.classList.add('opacity-100', 'translate-y-0');
                });
            }

            // Activate corresponding buttons (both desktop and mobile)
            document.querySelectorAll(`[data-target="${targetId}"]`).forEach(targetBtn => {
                targetBtn.classList.remove('text-slate-700', 'hover:bg-slate-50', 'hover:text-brand-green', 'font-medium', 'border-transparent');
                targetBtn.classList.add('bg-brand-green', 'text-white', 'shadow-glow-green', 'font-bold', 'border-brand-green');
                
                const iconBox = targetBtn.querySelector('.tab-icon-box');
                if (iconBox) {
                    iconBox.classList.remove('bg-slate-100', 'text-slate-600');
                    iconBox.classList.add('bg-white/20', 'text-white');
                }
                const chevron = targetBtn.querySelector('.tab-chevron');
                if (chevron) {
                    chevron.classList.remove('text-slate-400');
                    chevron.classList.add('text-white', 'translate-x-1');
                }
            });

            // Sync URL hash without jumping
            if (history.pushState) {
                history.pushState(null, null, '#' + targetId);
            } else {
                location.hash = '#' + targetId;
            }

            // If opening a profile panel, ensure first inner profile sub-tab is active
            if (targetId.includes('profile')) {
                const panel = document.getElementById(targetId);
                if (panel) {
                    const innerPanels = panel.querySelectorAll('.profile-sub-panel');
                    const innerBtns = panel.querySelectorAll('.profile-sub-btn');
                    if (innerPanels.length > 0) {
                        const firstId = innerPanels[0].id;
                        innerPanels.forEach(p => p.classList.add('hidden'));
                        const first = document.getElementById(firstId);
                        if (first) first.classList.remove('hidden');
                        innerBtns.forEach(b => {
                            const isFirst = b.getAttribute('data-profile-sub') === firstId;
                            if (isFirst) {
                                b.classList.add('bg-brand-green','text-white','shadow-sm');
                                b.classList.remove('bg-slate-100','text-slate-600','hover:bg-slate-200');
                            } else {
                                b.classList.remove('bg-brand-green','text-white','shadow-sm');
                                b.classList.add('bg-slate-100','text-slate-600','hover:bg-slate-200');
                            }
                        });
                    }
                    panel.scrollTop = 0;
                }
            }
        }
        function switchProfileInnerTab(panelId, subTargetId) {
            const panel = document.getElementById(panelId);
            if (!panel) return;
            panel.querySelectorAll('.profile-sub-panel').forEach(p => p.classList.add('hidden'));
            const target = document.getElementById(subTargetId);
            if (target) target.classList.remove('hidden');
            panel.querySelectorAll('.profile-sub-btn').forEach(btn => {
                const isActive = btn.getAttribute('data-profile-sub') === subTargetId;
                if (isActive) {
                    btn.classList.add('bg-brand-green','text-white','shadow-sm');
                    btn.classList.remove('bg-slate-100','text-slate-600','hover:bg-slate-200');
                } else {
                    btn.classList.remove('bg-brand-green','text-white','shadow-sm');
                    btn.classList.add('bg-slate-100','text-slate-600','hover:bg-slate-200');
                }
            });
        }

        // ─── Open Profile: always lands on first inner tab ───────────────
        function openProfile(profileTabId) {
            switchTab(profileTabId);
        }

                function selectBookingForUpload(bookingId) {
            const selectEl = document.getElementById('hwUploadBookingSelect');
            if (selectEl) {
                selectEl.value = bookingId;
                selectEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                selectEl.focus();
            }
        }

        // function setVitalsDateToday() {
        //     const today = new Date().toISOString().split('T')[0];
        //     const dateInput = document.getElementById('vitalInputDate');
        //     if (dateInput) dateInput.value = today;
        // }

        // function handlePatientSelectChange(memberId) {
        //     const infoBox = document.getElementById('hwSelectedPatientInfo');
        //     if (!infoBox) return;

        //     if (!memberId) {
        //         infoBox.classList.add('hidden');
        //         return;
        //     }

        //     const member = window.YesCareStore.getMemberById(memberId);
        //     if (!member) {
        //         infoBox.classList.add('hidden');
        //         return;
        //     }

        //     const avatarEl = document.getElementById('hwPatAvatar');
        //     const nameEl = document.getElementById('hwPatName');
        //     const detailsEl = document.getElementById('hwPatDetails');
        //     const lastReadingEl = document.getElementById('hwPatLastReading');

        //     if (avatarEl) avatarEl.textContent = (member.full_name || 'P').split(' ').map(n=>n[0]).join('').slice(0,2).toUpperCase();
        //     if (nameEl) nameEl.textContent = member.full_name;
        //     if (detailsEl) detailsEl.textContent = `${member.code} • ${member.mobile} • ${member.gender || 'Male'} • ${member.age || 35} Yrs`;
        //     if (lastReadingEl) {
        //         if (member.vitals_history && member.vitals_history.length > 0) {
        //             const last = member.vitals_history[0];
        //             lastReadingEl.innerHTML = `Last Fasting: <b>${last.fasting_sugar}</b> mg/dL | PP: <b>${last.pp_sugar}</b>`;
        //         } else {
        //             lastReadingEl.textContent = 'No prior vitals logged';
        //         }
        //     }

        //     infoBox.classList.remove('hidden');
        // }

        // function evaluateSugarInputs() {
        //     const fastingInput = document.getElementById('vitalInputFasting');
        //     const ppInput = document.getElementById('vitalInputPP');
        //     const fastingBadge = document.getElementById('fastingEvaluationBadge');
        //     const ppBadge = document.getElementById('ppEvaluationBadge');

        //     if (fastingInput && fastingBadge) {
        //         const val = parseFloat(fastingInput.value);
        //         if (isNaN(val)) {
        //             fastingBadge.className = 'h-6 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5';
        //             fastingBadge.innerHTML = `<i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Normal: 70–99 mg/dL</span>`;
        //         } else if (val < 100) {
        //             fastingBadge.className = 'h-6 text-[11px] font-bold text-emerald-600 flex items-center gap-1.5';
        //             fastingBadge.innerHTML = `<i class="fas fa-check-circle text-emerald-500 translate-x-1"></i> <span>Normal Fasting (&lt;100 mg/dL)</span>`;
        //         } else if (val <= 125) {
        //             fastingBadge.className = 'h-6 text-[11px] font-bold text-amber-600 flex items-center gap-1.5';
        //             fastingBadge.innerHTML = `<i class="fas fa-exclamation-circle text-amber-500 translate-x-1"></i> <span>Pre-diabetic (100–125 mg/dL)</span>`;
        //         } else {
        //             fastingBadge.className = 'h-6 text-[11px] font-bold text-rose-600 flex items-center gap-1.5';
        //             fastingBadge.innerHTML = `<i class="fas fa-exclamation-triangle text-rose-500 translate-x-1"></i> <span>Diabetic Range (≥126 mg/dL)</span>`;
        //         }
        //     }

        //     if (ppInput && ppBadge) {
        //         const val = parseFloat(ppInput.value);
        //         if (isNaN(val)) {
        //             ppBadge.className = 'h-6 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5';
        //             ppBadge.innerHTML = `<i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Normal: &lt;140 mg/dL</span>`;
        //         } else if (val < 140) {
        //             ppBadge.className = 'h-6 text-[11px] font-bold text-emerald-600 flex items-center gap-1.5';
        //             ppBadge.innerHTML = `<i class="fas fa-check-circle text-emerald-500 translate-x-1"></i> <span>Normal Post-Meal (&lt;140 mg/dL)</span>`;
        //         } else if (val <= 199) {
        //             ppBadge.className = 'h-6 text-[11px] font-bold text-amber-600 flex items-center gap-1.5';
        //             ppBadge.innerHTML = `<i class="fas fa-exclamation-circle text-amber-500 translate-x-1"></i> <span>Pre-diabetic Range (140–199 mg/dL)</span>`;
        //         } else {
        //             ppBadge.className = 'h-6 text-[11px] font-bold text-rose-600 flex items-center gap-1.5';
        //             ppBadge.innerHTML = `<i class="fas fa-exclamation-triangle text-rose-500 translate-x-1"></i> <span>Elevated Diabetic (≥200 mg/dL)</span>`;
        //         }
        //     }
        // }

        // function resetVitalsForm() {
        //     const form = document.getElementById('hwVitalsLogForm');
        //     if (form) {
        //         const dateVal = document.getElementById('vitalInputDate') ? document.getElementById('vitalInputDate').value : new Date().toISOString().split('T')[0];
        //         form.reset();
        //         if (document.getElementById('vitalInputDate')) document.getElementById('vitalInputDate').value = dateVal;
        //     }
        //     const infoBox = document.getElementById('hwSelectedPatientInfo');
        //     if (infoBox) infoBox.classList.add('hidden');
        //     evaluateSugarInputs();
        // }

        //         document.addEventListener('DOMContentLoaded', () => {
        //     let savedLang = 'hi';
        //     try {
        //         if (localStorage.getItem('langSelectedByUser') === 'true') {
        //             savedLang = localStorage.getItem('preferredLang') || 'en';
        //         }
        //     } catch (e) {}
        //     setLanguage(savedLang, false);

        //     // Handle URL hash on load
        //     const hash = window.location.hash.replace('#', '');
        //     if (hash && document.getElementById(hash)) {
        //         switchTab(hash);
        //     }

        // });

        document.addEventListener('DOMContentLoaded', () => {

    // Apply saved language preference
    let savedLang = 'hi';

    try {
        savedLang = localStorage.getItem('preferredLang') || 'hi';
    } catch (e) {
        savedLang = 'hi';
    }

    setLanguage(savedLang, false);

    // Initialize Scroll Reveal Animations
    initScrollReveal();

    // First-visit notice modal
    const modal = document.getElementById('firstVisitNoticeModal');

    if (modal) {
        // if (!localStorage.getItem('hasSeenNotice')) {
        if (window.location.pathname === '/') {
    setTimeout(() => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
            }, 800);
}
            
        // } 
        // else {
        //     modal.remove();
        // }
    }

    // Escape key closes modal
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeNoticeModal();
    });

    // Mobile menu
    const mobBtn = document.getElementById('mobileMenuBtn');
    const mobMenu = document.getElementById('mobileMenu');
    const mobIcon = document.getElementById('mobileMenuIcon');

    function closeMobileMenu() {
        if (!mobMenu || mobMenu.classList.contains('hidden')) return;

        mobMenu.classList.add('hidden');

        if (mobIcon) mobIcon.className = 'fas fa-bars text-lg';
        if (mobBtn) mobBtn.setAttribute('aria-expanded', 'false');
    }

    if (mobBtn && mobMenu) {

        mobBtn.addEventListener('click', () => {

            const isHidden = mobMenu.classList.contains('hidden');

            mobMenu.classList.toggle('hidden');

            if (mobIcon) {
                mobIcon.className = isHidden
                    ? 'fas fa-times text-lg'
                    : 'fas fa-bars text-lg';
            }

            mobBtn.setAttribute('aria-expanded', String(isHidden));
        });

        mobMenu.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('click', e => {
            if (!mobBtn.contains(e.target) && !mobMenu.contains(e.target)) {
                closeMobileMenu();
            }
        });
    }

    // Handle URL hash on load
    const hash = window.location.hash.replace('#', '');

    if (hash && document.getElementById(hash)) {
        switchTab(hash);
    }

});


        // notification js

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('notificationBtn');
    const popup = document.getElementById('notificationPopup');
    const wrapper = document.getElementById('notificationWrapper');
    const badge = document.getElementById('notificationBadge');
    const markRead = document.getElementById('markNotificationsRead');

    if (!btn || !popup) return;

    // Toggle popup on click
    btn.addEventListener('click', function (e) {
        e.stopPropagation();

        const isOpen = !popup.classList.contains('hidden');

        popup.classList.toggle('hidden', isOpen);
        btn.setAttribute('aria-expanded', !isOpen);
    });

    // Prevent closing when clicking inside popup
    popup.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) {
            popup.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
    });

    // Mark all as read
    if (markRead) {
        markRead.addEventListener('click', function () {
            badge.style.display = 'none';
        });
    }

});

    </script>
</head>
@php $visitorId = getVisitorId(); $notification_list = getUnreadNotifications($visitorId); @endphp
<body class="bg-[#fcfdfd] text-ink font-sans antialiased overflow-x-hidden selection:bg-brand-green selection:text-white">
    <div class="sharethis-inline-share-buttons" style="margin-top: 10px;"></div>

    <!-- Slim Neutral Top Tagline Strip (Directly Adjacent to Navbar with 0 Gap) -->

<div class="bg-slate-50/95 border-b border-slate-200/80 py-1.5 px-4 select-none">
    <div class="max-w-7xl mx-auto flex items-center justify-center gap-2 relative">

        <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-green"></span>

        <p class="text-xs font-semibold tracking-wider text-slate-700 lang-transition" data-lang="hi">
            मधुमेह रोगी के लिए समर्पित संस्थान |
        </p>

        <p class="text-xs font-semibold tracking-wider text-slate-700 lang-transition hide-lang opacity-0" data-lang="en">
           Dedicated Foundation for Diabetic Patients.
        </p>

        <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-green"></span>

        <!-- Notification -->
        <div class="relative" id="notificationWrapper" style="right: 0;
    position: absolute;">

            <button type="button" id="notificationBtn"
                class="flex items-center gap-1 px-2 py-1 rounded-full text-slate-700 hover:text-brand-green hover:bg-slate-100 transition-all duration-200 focus:outline-none"
                aria-expanded="false" aria-haspopup="true">

                <i class="fas fa-bell text-sm"></i>

                <span id="notificationBadge"
                    class="text-[9px] xl:text-[10px] font-bold text-danger bg-red-500 rounded-full min-w-[15px] h-[15px] flex items-center justify-center">
                    {{ count($notification_list) }}
                </span>
            </button>

            <!-- Notification Popup -->
            <div id="notificationPopup"
     class="absolute right-0 top-full pt-2 w-64 z-50 hidden"
     style="z-index: 100001;">

                <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 p-2 space-y-1">

                    <div class="flex justify-between items-center px-3 py-2 border-b border-slate-100">
                        <p class="font-bold text-xs text-slate-800">Notifications</p>
                        <button type="button" id="markNotificationsRead"
                            class="text-[10px] text-brand-green hover:underline">
                            Mark all read
                        </button>
                    </div>
                    @foreach($notification_list as $nl)
                    <a href="{{ $nl->url }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-brand-green-light transition-colors">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-brand-orange flex items-center justify-center text-xs shrink-0">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div>
                            <p class="font-bold text-xs text-slate-800">{{ $nl->title }}</p>
                        </div>
                    </a>
                    @endforeach

                </div>
            </div>
        </div>

    </div>
</div>


    <!-- Sticky Main Glassmorphic Navbar (No gap between tagline strip and nav) -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.05)] transition-all">
        <div class="w-full px-2 sm:px-4 lg:px-6">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo (finallogo.png + 'Care Foundation' text only) -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3 group focus:outline-none focus:ring-2 focus:ring-brand-green/30 rounded-2xl p-1 shrink-0">
                    <img src="{{ URL::asset('assets/yes/finallogo.png') }}" alt="YES Care Foundation Logo" class="h-10 sm:h-11 lg:h-12 xl:h-14 w-auto object-contain transition-transform group-hover:scale-105">
                    <div class="flex flex-col items-center text-center min-w-0 pt-2 sm:pt-2.5">
                        <span class="text-brand-green font-extrabold text-base sm:text-lg lg:text-xl xl:text-2xl tracking-tight leading-none uppercase whitespace-nowrap">Care Foundation</span>
                        <span class="text-[8px] sm:text-[9px] lg:text-[10px] xl:text-[11px] text-brand-blue font-bold tracking-tight sm:tracking-wider mt-0.5 whitespace-nowrap">(Health • Employment • Education)</span>
                    </div>
                </a>

                <!-- Desktop Nav Links (Uniform Button/Pill Shapes - Optimized for 1024px Laptop & Large Desktops) -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5 text-[11px] xl:text-xs font-semibold text-slate-700" aria-label="Main Navigation">
                    <a href="{{ url('/') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 {{ request()->is('/') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">होम</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Home</span>
                    </a>
                    <a href="{{ url('health-plan') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 text-slate-700 hover:text-brand-green hover:bg-slate-100/80 font-medium {{ request()->is('health-plan') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">हेल्थ योजनाएं</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Health Package</span>
                    </a>
                    <a href="{{ url('about-us') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 text-slate-700 hover:text-brand-green hover:bg-slate-100/80 font-medium {{ request()->is('about-us') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">हमारे बारे में</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">About Us</span>
                    </a>
                    <a href="{{ url('donation') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 text-slate-700 hover:text-brand-green hover:bg-slate-100/80 font-medium {{ request()->is('donation') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">दान करें</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Donation</span>
                    </a>
                    <a href="{{ url('diagnostic-centre') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 text-slate-700 hover:text-brand-green hover:bg-slate-100/80 font-medium {{ request()->is('diagnostic-centre') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">सहयोगी केंद्र</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Tie-Up Centres</span>
                    </a>
                    <!-- Registration Dropdown Button -->
                    @if(!Session::get('user_id'))
                    <div class="relative group">
                        <button class="flex items-center gap-1 px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full text-slate-700 hover:text-brand-green hover:bg-slate-100/80 transition-all duration-200 focus:outline-none {{ request()->is('members') || request()->is('health-worker') || request()->is('field-worker') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}" aria-expanded="false" aria-haspopup="true">
                            <span data-lang="hi" class="lang-transition">पंजीकरण</span>
                            <span data-lang="en" class="lang-transition hide-lang opacity-0">Registration</span>
                            <i class="fas fa-chevron-down text-[9px] xl:text-[10px] text-slate-400 group-hover:text-brand-green group-hover:rotate-180 transition-transform duration-200"></i>
                        </button>
                        <div class="absolute left-0 top-full pt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 pointer-events-none group-hover:pointer-events-auto shadow-2xl">
                            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1">
                            <a href="{{ url('centre-tie-up') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-brand-green-light hover:text-brand-green transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-brand-orange flex items-center justify-center text-xs shrink-0"><i class="fas fa-briefcase-medical"></i></div>
                                    <div>
                                        <p class="font-bold text-xs text-slate-800" data-lang="hi">सहयोगी केंद्र पंजीकरण</p>
                                        <p class="font-bold text-xs text-slate-800 hide-lang opacity-0" data-lang="en">Centre Tie-up Registration</p>
                                        <p class="text-[10px] text-slate-500 font-normal" data-lang="hi">साझेदारी विश्वास की, सेवा स्वास्थ्य की</p>
                                        <p class="text-[10px] text-slate-500 font-normal hide-lang opacity-0" data-lang="en">A Partnership Built on Trust, A Commitment to Health.</p>
                                    </div>
                                </a>
                                <a href="{{ url('members')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-brand-green-light hover:text-brand-green transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center text-xs shrink-0"><i class="fas fa-user-plus"></i></div>
                                    <div>
                                        <p class="font-bold text-xs text-slate-800" data-lang="hi">सदस्य पंजीकरण</p>
                                        <p class="font-bold text-xs text-slate-800 hide-lang opacity-0" data-lang="en">Member Registration</p>
                                        <p class="text-[10px] text-slate-500 font-normal" data-lang="hi">मरीजों के लिए स्वास्थ्य योजना</p>
                                        <p class="text-[10px] text-slate-500 font-normal hide-lang opacity-0" data-lang="en">Patient healthcare enrollment</p>
                                    </div>
                                </a>
                                <!-- <a href="{{ url('health-worker') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-brand-green-light hover:text-brand-green transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center text-xs shrink-0"><i class="fas fa-user-nurse"></i></div>
                                    <div>
                                        <p class="font-bold text-xs text-slate-800" data-lang="hi">हेल्थ वर्कर</p>
                                        <p class="font-bold text-xs text-slate-800 hide-lang opacity-0" data-lang="en">Health Worker</p>
                                        <p class="text-[10px] text-slate-500 font-normal" data-lang="hi">मेडिकल स्टाफ आवेदन</p>
                                        <p class="text-[10px] text-slate-500 font-normal hide-lang opacity-0" data-lang="en">Medical staff application</p>
                                    </div>
                                </a> -->
<!--                                 <a href="{{ url('field-worker') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-brand-green-light hover:text-brand-green transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-brand-orange flex items-center justify-center text-xs shrink-0"><i class="fas fa-briefcase-medical"></i></div>
                                    <div>
                                        <p class="font-bold text-xs text-slate-800" data-lang="hi">फील्ड वर्कर</p>
                                        <p class="font-bold text-xs text-slate-800 hide-lang opacity-0" data-lang="en">Field Worker</p>
                                        <p class="text-[10px] text-slate-500 font-normal" data-lang="hi">जिला स्तरीय टीम आवेदन</p>
                                        <p class="text-[10px] text-slate-500 font-normal hide-lang opacity-0" data-lang="en">District field representative</p>
                                    </div>
                                </a> -->
                            </div>
                        </div>
                    </div>
                    @endif
<!--                     <a href="https://yourearningshop.com/become-a-vendor" target="_blank" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full text-slate-700 hover:text-brand-green hover:bg-slate-100/80 transition-all duration-200 whitespace-nowrap">
                        <span data-lang="hi" class="lang-transition">वेंडर बनें</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Become a vendor</span>
                    </a> -->
                    <a href="{{ url('contact-us') }}" class="px-2.5 xl:px-3.5 py-1.5 xl:py-2 rounded-full transition-all duration-200 text-slate-700 hover:text-brand-green hover:bg-slate-100/80 font-medium {{ request()->is('contact-us') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi" class="lang-transition">संपर्क</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Contact</span>
                    </a>
                    @if(Session::get('user_id'))
                    <a href="{{ url('dashboard') }}@if(Session::get('user_type') == 2)#tab-hw-profile @elseif(Session::get('user_type') == 4)#tab-fw-profile @else#tab-profile @endif" class="w-8 h-8 xl:w-9 xl:h-9 rounded-full flex items-center justify-center text-slate-700 hover:text-brand-green hover:bg-slate-100/80 transition-all duration-200 border border-slate-200/80 shadow-xs group focus:outline-none shrink-0" title="Profile / प्रोफाइल" aria-label="Profile">
                        <i class="fas fa-user-circle text-base xl:text-lg group-hover:scale-110 transition-transform"></i>
                    </a>
                    @endif
                </nav>

                <!-- Right Cluster: Login Pill & Dual-Language Pill Toggle (Optimized for 1024px Laptop) -->
                <div class="hidden lg:flex items-center gap-2 xl:gap-3 shrink-0">
                    @if(Session::get('user_id'))
                    <a href="{{ url('logout') }}" class="px-3.5 xl:px-4 py-1.5 xl:py-2 text-[11px] xl:text-xs font-bold text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-full transition-all duration-200 border border-red-200 shadow-sm active:scale-95 whitespace-nowrap flex items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-sign-out-alt text-[11px]"></i>
                        <span data-lang="hi" class="lang-transition">लॉगआउट</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Logout</span>
                    </a>
                    @else
                    <a href="{{ url('login') }}" class="px-3.5 xl:px-5 py-1.5 xl:py-2 text-[11px] xl:text-xs font-bold text-brand-blue bg-brand-blue-light hover:bg-brand-blue hover:text-white rounded-full transition-all duration-200 border border-brand-blue/25 shadow-sm active:scale-95 whitespace-nowrap">
                        <span data-lang="hi" class="lang-transition">लॉगिन</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Login</span>
                    </a>
                    @endif
                    
                    <!-- Pill-Style Slider Switch -->
                    <div class="relative bg-slate-100 p-0.5 xl:p-1 rounded-full flex items-center border border-slate-200/90 shadow-inner shrink-0" role="switch" aria-label="Language selection">
                        <button id="btn-lang-hi" onclick="setLanguage('hi')" class="relative z-10 px-2.5 xl:px-3.5 py-0.5 xl:py-1 text-[11px] xl:text-xs font-semibold rounded-full transition-all duration-200 text-slate-600 hover:text-slate-900" aria-pressed="true">हिंदी</button>
                        <button id="btn-lang-en" onclick="setLanguage('en')" class="relative z-10 px-2.5 xl:px-3.5 py-0.5 xl:py-1 text-[11px] xl:text-xs font-bold rounded-full transition-all duration-200 bg-brand-green text-white shadow-sm" aria-pressed="false">English</button>
                    </div>
                </div>

                <!-- Mobile Navigation Controls -->
                <div class="flex items-center gap-2 lg:hidden">
                    <div class="bg-slate-100 p-0.5 rounded-full flex items-center border border-slate-200">
                        <button id="btn-lang-hi-mob" onclick="setLanguage('hi')" class="px-2.5 py-1 text-[11px] font-medium rounded-full text-slate-600">हिंदी</button>
                        <button id="btn-lang-en-mob" onclick="setLanguage('en')" class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-brand-green text-white">EN</button>
                    </div>
                    <button id="mobileMenuBtn" class="p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none" aria-label="Toggle mobile navigation menu" aria-expanded="false" aria-controls="mobileMenu">
                        <i class="fas fa-bars text-lg" id="mobileMenuIcon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-slate-200 px-6 py-6 space-y-3 shadow-2xl animate-fade-in">
            @if(Session::get('user_id'))
            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 mb-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-brand-green text-white font-extrabold flex items-center justify-center text-sm shadow-sm">
                        HW
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">{{ Session::get('user_name') }}</p>
                        <p class="text-[10px] text-brand-green font-semibold">
                            @if(Session::get('user_type') == 2) Health Worker / हेल्थ वर्कर @elseif(Session::get('user_type') == 4) Field Worker / फील्ड वर्कर @else Member / सदस्य @endif
                        
                    </p>
                    </div>
                </div>
                <a href="{{ url('logout') }}" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-full transition-all border border-red-100 cursor-pointer">
                    <span data-lang="hi" class="hide-lang opacity-0">लॉगआउट</span>
                    <span data-lang="en" class="">Logout</span>
                </a>
            </div>
            @endif
            <a href="{{ url('/') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('/') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                <span data-lang="hi">होम</span>
                <span data-lang="en" class="hide-lang opacity-0">Home</span>
            </a>
            <a href="{{ url('health-plan') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('health-plan') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                <span data-lang="hi">हेल्थ योजनाएं</span>
                <span data-lang="en" class="hide-lang opacity-0">Health Package</span>
            </a>
            <a href="{{ url('about-us') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('about-us') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                <span data-lang="hi">हमारे बारे में</span>
                <span data-lang="en" class="hide-lang opacity-0">About Us</span>
            </a>
            <a href="{{ url('donation') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('donation') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                <span data-lang="hi">दान करें</span>
                <span data-lang="en" class="hide-lang opacity-0">Donation</span>
            </a>
            <a href="{{ url('diagnostic-centre') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('diagnostic-centre') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                <span data-lang="hi">सहयोगी केंद्र</span>
                <span data-lang="en" class="hide-lang opacity-0">Tie-Up Centres</span>
            </a>
            <div class="pt-2 border-t border-slate-100">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 px-4 mb-2" data-lang="hi">पंजीकरण</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 px-4 mb-2 hide-lang opacity-0" data-lang="en">Registration</p>
                <div class="space-y-1 pl-2">
                    <a href="{{ url('centre-tie-up') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('field-worker') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi">सहयोगी केंद्र पंजीकरण</span>
                        <span data-lang="en" class="hide-lang opacity-0">Centre Tie-up Registration</span>
                    </a>
                    <a href="{{ url('members')}}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('members') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi">सदस्य पंजीकरण</span>
                        <span data-lang="en" class="hide-lang opacity-0">Member Registration</span>
                    </a>
                    <!-- <a href="{{ url('health-worker') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('health-worker') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi">हेल्थ वर्कर आवेदन</span>
                        <span data-lang="en" class="hide-lang opacity-0">Health worker Application</span>
                    </a> -->
<!--                     <a href="{{ url('field-worker') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('field-worker') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                        <span data-lang="hi">फील्ड वर्कर आवेदन</span>
                        <span data-lang="en" class="hide-lang opacity-0">Field worker Application</span>
                    </a> -->

                </div>
            </div>
            <div class="pt-2 border-t border-slate-100 space-y-1">
                <a href="{{ url('contact-us') }}" class="block px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-brand-green-light hover:text-brand-green {{ request()->is('contact-us') ? 'bg-brand-green text-white shadow-sm font-bold' : '' }}">
                    <span data-lang="hi">संपर्क करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">Contact Us</span>
                </a>
                @if(Session::get('user_id'))
                <a href="{{ url('dashboard') }}@if(Session::get('user_type') == 2)#tab-hw-profile @elseif(Session::get('user_type') == 4)#tab-fw-profile @else#tab-profile @endif" class="w-full text-left block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-800 hover:bg-brand-green-light hover:text-brand-green flex items-center gap-2">
                <i class="fas fa-user-circle text-base text-brand-green"></i>
                <span data-lang="hi">प्रोफाइल</span>
                <span data-lang="en" class="hide-lang opacity-0">Profile</span>
                </a>
                @endif
            </div>
            <div class="pt-3 border-t border-slate-100">
                @if(Session::get('user_id'))

                <a href="{{ url('logout') }}" class="block text-center w-full py-3 text-sm font-bold text-white bg-brand-green rounded-full shadow-md hover:bg-brand-green-hover">
                    <span data-lang="hi">लॉगआउट</span>
                    <span data-lang="en" class="hide-lang opacity-0">Logout</span>
                </a>

                @else
                <a href="{{ url('login') }}" class="block text-center w-full py-3 text-sm font-bold text-white bg-brand-green rounded-full shadow-md hover:bg-brand-green-hover">
                    <span data-lang="hi">लॉगिन</span>
                    <span data-lang="en" class="hide-lang opacity-0">Login</span>
                </a>
                @endif
            </div>
        </div>
    </header>
