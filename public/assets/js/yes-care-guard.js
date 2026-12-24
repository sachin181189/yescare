/**
 * YES Care Foundation — Client-Side Role Guard & Store Isolation
 * Mitigates cross-role data leakage on the static/Laravel-mock build.
 * This is a defense-in-depth patch; true enforcement MUST move to Laravel
 * Sanctum + Policies (MemberPolicy viewOwn, HW viewAssigned, FW viewOnboarded, FinancePolicy adminOnly).
 * Inclusion: <script src="assets/js/yes-care-guard.js"></script> immediately after yes-care-store.js
 */
(function (global) {
    'use strict';

    function getUser() {
        try {
            if (global.YesCareAuth && typeof global.YesCareAuth.getUser === 'function') {
                var u = global.YesCareAuth.getUser();
                if (u) return u;
            }
            var raw = localStorage.getItem(global.YES_CARE_CONFIG ? global.YES_CARE_CONFIG.userKey : 'YES_CARE_AUTH_USER');
            if (!raw) raw = localStorage.getItem('YES_CARE_AUTH_USER');
            return raw ? JSON.parse(raw) : null;
        } catch (e) { return null; }
    }

    function isAdmin(u) {
        return !!(u && String(u.role || '').toLowerCase() === 'admin');
    }

    function isAdminPage() {
        try { return location.pathname.toLowerCase().indexOf('admin-') !== -1; } catch (e) { return false; }
    }

    function resolveMemberIdForCurrentUser(allMembers) {
        var u = getUser();
        if (!u) return null;
        // Try YES-MEM-xxx
        var raw = String(u.id || u.mobile || '').trim();
        var mid = raw.replace(/^YES-MEM-/i, '');
        if (/^\d+$/.test(mid)) {
            var byId = allMembers.find(function (m) { return String(m.id) === mid; });
            if (byId) return byId.id;
        }
        // Try by mobile match (mock login uses mobile as id)
        var byMobile = allMembers.find(function (m) { return m.mobile === u.mobile || m.mobile === u.id || m.mobile === raw; });
        if (byMobile) return byMobile.id;
        // Fallback: first member if still ambiguous (demo mode)
        return null;
    }

    function resolveHwId() {
        var u = getUser(); if (!u) return null;
        var raw = String(u.id || u.mobile || '');
        var hid = raw.replace(/^YES-HW-/i, '');
        if (/^\d+$/.test(hid)) return hid;
        try {
            if (global.YesCareStore) {
                var hw = global.YesCareStore.getHealthWorkers().find(function (h) { return h.mobile === u.mobile || h.mobile === u.id || String(h.id) === raw; });
                if (hw) return hw.id;
                // also try by name contains
                var all = global.YesCareStore.state ? global.YesCareStore.state.health_workers : [];
                var byName = all.find(function (h) { return (u.name || '').toLowerCase().indexOf(h.name.toLowerCase()) !== -1; });
                if (byName) return byName.id;
            }
        } catch (e) {}
        return null;
    }

    function resolveFw() {
        var u = getUser(); if (!u) return null;
        try {
            if (global.YesCareStore) {
                var raw = String(u.id || u.mobile || '');
                var fid = raw.replace(/^YES-FW-/i, '');
                var list = global.YesCareStore.state ? global.YesCareStore.state.field_workers : global.YesCareStore.getFieldWorkers();
                var fw = list.find(function (f) { return String(f.id) === fid || f.mobile === u.mobile || f.mobile === u.id || String(f.id) === raw; });
                if (fw) return fw;
                var byName = list.find(function (f) { return (u.name || '').toLowerCase().indexOf(f.name.toLowerCase()) !== -1; });
                if (byName) return byName;
            }
        } catch (e) {}
        return null;
    }

    // ─── Soft role gate (warn-only in static demo so reviewers can navigate) ──
    (function roleGate() {
        var path = (location.pathname || '').toLowerCase();
        var required = null;
        var loginTarget = 'login.html';
        if (path.indexOf('admin-') !== -1) { required = 'admin'; loginTarget = 'admin-login.html'; }
        else if (path.indexOf('health-worker-dashboard') !== -1) { required = 'health_worker'; }
        else if (path.indexOf('field-worker-dashboard') !== -1) { required = 'field_worker'; }
        else if (path.indexOf('member-dashboard') !== -1 || path.endsWith('/dashboard.html') || path.endsWith('dashboard.html')) { required = 'member'; }

        if (!required) return;
        var u = getUser();
        if (!u) {
            console.info('[YesCare Guard] No session detected on ' + path + ' (expected ' + required + '). Demo mode: allowing render. Enable strict redirect by uncommenting location.replace in yes-care-guard.js.');
            // Strict enforcement (uncomment for production):
            // location.replace(loginTarget);
            return;
        }
        if (!isAdmin(u) && String(u.role || '').toLowerCase() !== String(required || '').toLowerCase()) {
            console.warn('[YesCare Guard] Role mismatch: current=' + u.role + ' required=' + required + ' on ' + path);
            // Strict enforcement: redirect to correct home for role
            // var dest = u.role === 'health_worker' ? 'health-worker-dashboard.html' : u.role === 'field_worker' ? 'field-worker-dashboard.html' : u.role === 'member' ? 'member-dashboard.html' : 'admin-dashboard.html';
            // if (location.pathname.indexOf(dest) === -1) location.replace(dest);
        }
    })();

    // ─── Wrap YesCareStore getters once store is ready ───────────────────────
    function wrapStore() {
        if (isAdminPage()) {
            console.info('[YesCare Guard] Admin page detected — store isolation disabled to preserve dashboard data.');
            return;
        }
        var store = global.YesCareStore;
        if (!store || !store.getMembers) { return setTimeout(wrapStore, 150); }
        if (store.__guardWrapped) return;
        store.__guardWrapped = true;

        var origGetMembers = store.getMembers.bind(store);
        var origGetMemberById = store.getMemberById.bind(store);
        var origGetBookings = store.getBookings.bind(store);
        var origGetBookingById = store.getBookingById ? store.getBookingById.bind(store) : null;
        var origGetFinance = store.getFinanceTransactions.bind(store);
        var origGetHealthWorkers = store.getHealthWorkers.bind(store);
        var origGetFieldWorkers = store.getFieldWorkers.bind(store);
        var origGetDashboardKPIs = store.getDashboardKPIs ? store.getDashboardKPIs.bind(store) : null;
        var origSaveMemberVitals = store.saveMemberVitals ? store.saveMemberVitals.bind(store) : null;
        var origAddMemberVitals = store.addMemberVitals ? store.addMemberVitals.bind(store) : null;

        // getMembers → filtered by role
        // NOTE: admin pages must always show full dataset — otherwise "data disappeared" for admins
        store.getMembers = function () {
            var all = origGetMembers();
            var u = getUser();
            if (!u) return all; // demo passthrough
            if (isAdmin(u)) return all;
            if (isAdminPage()) return all;
            if (u.role === 'member') {
                var mid = resolveMemberIdForCurrentUser(all);
                if (!mid) return [];
                var me = all.find(function (m) { return String(m.id) === String(mid); });
                return me ? [me] : [];
            }
            if (u.role === 'health_worker') {
                var hid = resolveHwId();
                if (!hid) return [];
                return all.filter(function (m) { return String(m.assigned_hw_id) === String(hid); });
            }
            if (u.role === 'field_worker') {
                var fw = resolveFw();
                if (!fw) return [];
                return all.filter(function (m) {
                    var d = m.address && m.address.district ? m.address.district : m.district;
                    var onboarded = (m.onboarded_by || '').toLowerCase();
                    return d === fw.district || onboarded.indexOf(fw.name.toLowerCase()) !== -1;
                });
            }
            return all;
        };

        // getMemberById → enforce ownership (prevents ?id= IDOR for member/HW/FW)
        store.getMemberById = function (id) {
            var m = origGetMemberById(id);
            if (!m) return null;
            var u = getUser();
            if (!u || isAdmin(u) || isAdminPage()) return m;
            if (u.role === 'member') {
                var mid = resolveMemberIdForCurrentUser(origGetMembers());
                if (String(m.id) !== String(mid)) {
                    console.warn('[YesCare Guard] Blocked getMemberById cross-access: member tried to read ' + id);
                    return null;
                }
                return m;
            }
            if (u.role === 'health_worker') {
                var hid = resolveHwId();
                if (String(m.assigned_hw_id) !== String(hid)) {
                    console.warn('[YesCare Guard] Blocked HW cross-access to member ' + id);
                    return null;
                }
                return m;
            }
            if (u.role === 'field_worker') {
                var fw2 = resolveFw();
                if (!fw2) return null;
                var d2 = m.address && m.address.district ? m.address.district : m.district;
                var ob2 = (m.onboarded_by || '').toLowerCase();
                var allowed = d2 === fw2.district || ob2.indexOf(fw2.name.toLowerCase()) !== -1;
                if (!allowed) {
                    console.warn('[YesCare Guard] Blocked FW cross-access to member ' + id);
                    return null;
                }
                return m;
            }
            return m;
        };

        // getBookings → filtered
        store.getBookings = function () {
            var all = origGetBookings();
            var u = getUser();
            if (!u || isAdmin(u) || isAdminPage()) return all;
            if (u.role === 'member') {
                var mid2 = resolveMemberIdForCurrentUser(origGetMembers());
                if (!mid2) return [];
                return all.filter(function (b) { return String(b.member_id) === String(mid2); });
            }
            if (u.role === 'health_worker') {
                var hid2 = resolveHwId();
                if (!hid2) return [];
                return all.filter(function (b) { return String(b.assigned_hw_id) === String(hid2); });
            }
            if (u.role === 'field_worker') {
                // Field worker should not see clinical bookings in this build; return only non-clinical / limited
                // For guard purposes, return empty to prevent report mutation UI.
                return [];
            }
            return all;
        };

        if (origGetBookingById) {
            store.getBookingById = function (id) {
                var b = origGetBookingById(id);
                if (!b) return null;
                var list = store.getBookings();
                var ok = list.find(function (x) { return x.id === id; });
                if (!ok) { console.warn('[YesCare Guard] Blocked getBookingById cross-access ' + id); return null; }
                return b;
            };
        }

        // Finance → admin only (but never hide on admin pages — otherwise KPIs read as disappeared)
        store.getFinanceTransactions = function () {
            var u = getUser();
            if (!u || isAdmin(u) || isAdminPage()) return origGetFinance();
            console.warn('[YesCare Guard] Blocked finance ledger access for role ' + (u ? u.role : 'guest'));
            return [];
        };
        store.getDashboardKPIs = function () {
            var u = getUser();
            if (!u || isAdmin(u) || isAdminPage()) return origGetDashboardKPIs ? origGetDashboardKPIs() : { totalMembers: 0 };
            console.warn('[YesCare Guard] Blocked KPI netReserve for role ' + (u ? u.role : 'guest'));
            // Return redacted KPIs (no financial amounts)
            var k = origGetDashboardKPIs ? origGetDashboardKPIs() : {};
            return {
                totalMembers: k.totalMembers,
                totalHealthWorkers: k.totalHealthWorkers,
                totalFieldWorkers: k.totalFieldWorkers,
                totalBookings: k.totalBookings,
                // redact financials
                planCollectionsAmount: 0,
                donationsAmount: 0,
                totalExpenses: 0,
                netReserve: 0,
                coveredDistricts: []
            };
        };

        // Worker lists → member should not enumerate (admin pages exempt)
        store.getHealthWorkers = function () {
            var u = getUser();
            if (isAdminPage()) return origGetHealthWorkers();
            if (!u || isAdmin(u) || String((u && u.role) || '').toLowerCase() === 'health_worker' || String((u && u.role) || '').toLowerCase() === 'field_worker') return origGetHealthWorkers();
            console.warn('[YesCare Guard] Blocked health-worker roster for member');
            return [];
        };
        store.getFieldWorkers = function () {
            var u = getUser();
            if (isAdminPage()) return origGetFieldWorkers();
            if (!u || isAdmin(u) || String((u && u.role) || '').toLowerCase() === 'field_worker') return origGetFieldWorkers();
            console.warn('[YesCare Guard] Blocked field-worker roster for role ' + (u ? u.role : 'guest'));
            return [];
        };

        // Vitals write → HW/admin only, and only for assigned patient
        function guardVitalsWrite(memberId) {
            var u = getUser();
            if (!u) return true; // demo passthrough
            if (isAdmin(u) || isAdminPage()) return true;
            if (u.role === 'health_worker') {
                var hid = resolveHwId();
                var m = origGetMemberById(memberId);
                if (!m) return false;
                if (String(m.assigned_hw_id) !== String(hid)) {
                    console.warn('[YesCare Guard] Blocked vitals write: HW not assigned to ' + memberId);
                    return false;
                }
                return true;
            }
            console.warn('[YesCare Guard] Blocked vitals write for role ' + u.role);
            return false;
        }
        if (origSaveMemberVitals) {
            store.saveMemberVitals = function (memberId, vitals) {
                if (!guardVitalsWrite(memberId)) return Promise.reject(new Error('Not authorized to log vitals for this patient (guard).'));
                return origSaveMemberVitals(memberId, vitals);
            };
        }
        if (origAddMemberVitals) {
            store.addMemberVitals = function (memberId, vitals) {
                if (!guardVitalsWrite(memberId)) throw new Error('Not authorized to log vitals for this patient (guard).');
                return origAddMemberVitals(memberId, vitals);
            };
        }

        // UI hardening: hide clinical report card for field workers, lock member IDOR input
        try {
            var pathFW = (location.pathname || '').toLowerCase();
            var u2 = getUser();
            if (pathFW.indexOf('field-worker-dashboard') !== -1 && u2 && u2.role === 'field_worker') {
                document.addEventListener('DOMContentLoaded', function () {
                    var card = document.querySelector('#tab-bookings form[action*="upload-report"], #tab-bookings form[action*="bookings"], #tab-bookings .bg-white.rounded-3xl');
                    // FW should not upload reports: replace card with info banner
                    var bookingsPanel = document.getElementById('tab-bookings');
                    if (bookingsPanel) {
                        var firstCard = bookingsPanel.querySelector(':scope > div:first-child');
                        if (firstCard && firstCard.innerHTML.indexOf('Update Report') !== -1) {
                            firstCard.innerHTML = '<div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3"><i class="fas fa-shield-alt text-amber-600 mt-1"></i><div><p class="text-sm font-bold text-amber-900">Report upload is restricted to Health Workers</p><p class="text-xs text-amber-800 mt-1">Field Workers are limited to outreach & enrollment. Please contact your Health Worker or Admin for clinical report handling.</p></div></div>';
                        }
                    }
                });
            }
        } catch (e) {}

        console.info('[YesCare Guard] Store isolation active for role: ' + (getUser() ? getUser().role : 'guest/demo'));
    }

    // Wrap immediately if store already loaded (admin pages need sync wrap before render); otherwise poll
    try { if (global.YesCareStore && global.YesCareStore.getMembers) wrapStore(); } catch(e) {}
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', wrapStore);
    } else {
        wrapStore();
    }
    // Self-heal: if store was somehow emptied (e.g. localStorage cleared to []), restore seed so dashboard doesn't stay blank
    try {
        if (global.YesCareStore && global.YesCareStore.getMembers && global.YesCareStore.getMembers().length === 0) {
            var raw = localStorage.getItem('YES_CARE_DATA_STORE_V2');
            if (raw) {
                var p = JSON.parse(raw);
                var isEmpty = !p.members || p.members.length === 0;
                if (isEmpty && global.YesCareStore.resetToDefault) {
                    console.warn('[YesCare Guard] Empty store detected — restoring seed data.');
                    global.YesCareStore.resetToDefault();
                }
            }
        }
    } catch(e) {}

    global.YesCareGuard = { getUser: getUser, resolveMemberIdForCurrentUser: resolveMemberIdForCurrentUser };

})(typeof window !== 'undefined' ? window : this);
