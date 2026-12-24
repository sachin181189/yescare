/**
 * YES Care Foundation — Reactive Data Store & Synchronization Engine
 * 
 * Central client-side data store for managing patients, staff, checkup appointments,
 * and financial ledger records across all dashboards and admin pages.
 * 
 * Note for backend integration:
 * Currently persists to browser localStorage with cross-tab custom events. To wire
 * to a real backend, replace `_loadState()` and `_saveState()` with your REST/GraphQL API calls.
 */

(function (global) {
    'use strict';

    // ─── LARAVEL INTEGRATION CONFIGURATION ──────────────────────────────────────
    // Allows backend developers to point the frontend to their Laravel REST API.
    // Can be overridden before or after script loading via window.YES_CARE_CONFIG.
    global.YES_CARE_CONFIG = Object.assign({
        apiBaseUrl: '', // e.g. '/api/v1' or 'https://api.yescarefoundation.org/api'
        mode: 'auto',   // 'auto' (tries API, falls back to local), 'api' (strict REST), 'mock' (local only)
        authMode: 'sanctum', // 'sanctum' (Bearer Token in Authorization header) or 'session' (Laravel Session Cookie)
        tokenKey: 'YES_CARE_AUTH_TOKEN',
        userKey: 'YES_CARE_AUTH_USER',
        csrfMetaName: 'csrf-token',
        csrfHeaderName: 'X-CSRF-TOKEN',
        endpoints: {
            login: '/auth/login',
            logout: '/auth/logout',
            user: '/auth/user',
            members: '/members',
            memberVitals: '/members/{id}/vitals',
            healthWorkers: '/health-workers',
            fieldWorkers: '/field-workers',
            bookings: '/bookings',
            finance: '/finance',
            kpis: '/dashboard/kpis',
            uploadReport: '/reports/upload',
            updateProfile: '/user/profile',
            updateAddress: '/user/address',
            changePassword: '/user/change-password'
        }
    }, global.YES_CARE_CONFIG || {});

    // ─── Shared normalization helpers (used across dashboards) ────────────────
    const BOOKING_STATUS_NORM = { 'confirmed': 'Scheduled', 'pending': 'Scheduled', 'scheduled': 'Scheduled', 'sample collected': 'Sample Collected', 'sample_collected': 'Sample Collected', 'completed': 'Completed', 'cancelled': 'Cancelled' };
    function normalizeBookingStatus(s) {
        if (!s) return 'Scheduled';
        const key = String(s).toLowerCase().trim();
        return BOOKING_STATUS_NORM[key] || s.charAt(0).toUpperCase() + s.slice(1);
    }
    function normalizePlanName(raw) {
        const v = String(raw || '').toLowerCase();
        if (v.includes('gold') || v === 'gold') return 'Gold Plan';
        if (v.includes('silver') || v === 'silver') return 'Silver Plan';
        if (v.includes('basic') || v.includes('regist') || v === 'registration' || v === 'reg' || v === '20') return 'Basic Registration';
        return raw || 'Gold Plan';
    }
    function normalizeBookingTime(raw) {
        if (!raw) return '10:00 AM';
        const s = String(raw).trim();
        // already in AM/PM format
        if (/am|pm/i.test(s)) return s;
        // HH:MM 24h
        const m = s.match(/^(\d{1,2}):(\d{2})$/);
        if (m) {
            let h = parseInt(m[1], 10);
            const mm = m[2];
            const ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            return `${String(h).padStart(2, '0')}:${mm} ${ampm}`;
        }
        return s;
    }
    function normalizeTestType(raw) {
        const v = String(raw || '').toLowerCase();
        if (v === 'package' || v.includes('gold') || v.includes('silver') || v.includes('basic')) return 'Quarterly Comprehensive Diabetic HbA1c + Fasting Sugar';
        if (v.includes('kft') || v.includes('kidney') || v.includes('lipid')) return 'Kidney Function (Serum Creatinine) & Lipid Profile';
        if (v.includes('fasting') && v.includes('post')) return 'Fasting & Postprandial Blood Sugar Screening';
        if (v === 'other' || v.includes('custom') || v.includes('other')) return 'Routine Blood Glucose & BP Health Assessment';
        return raw || 'Quarterly Comprehensive Diabetic HbA1c + Fasting Sugar';
    }
    global.YesCareNormalize = { normalizeBookingStatus, normalizePlanName, normalizeBookingTime, normalizeTestType, BOOKING_STATUS_NORM };

    // ─── CSRF & AUTH TOKEN UTILITIES ────────────────────────────────────────────
    function getCsrfToken() {
        const meta = document.querySelector(`meta[name="${global.YES_CARE_CONFIG.csrfMetaName}"]`);
        if (meta && meta.getAttribute('content')) {
            return meta.getAttribute('content');
        }
        // Check XSRF-TOKEN cookie (set by Laravel by default)
        const match = document.cookie.match(new RegExp('(^|;\\s*)(XSRF-TOKEN)=([^;]*)'));
        return match ? decodeURIComponent(match[3]) : '';
    }

    function getAuthToken() {
        try {
            return localStorage.getItem(global.YES_CARE_CONFIG.tokenKey) || '';
        } catch (e) {
            return '';
        }
    }

    function setAuthToken(token) {
        try {
            if (token) {
                localStorage.setItem(global.YES_CARE_CONFIG.tokenKey, token);
            } else {
                localStorage.removeItem(global.YES_CARE_CONFIG.tokenKey);
            }
        } catch (e) {}
    }

    function getStoredUser() {
        try {
            const u = localStorage.getItem(global.YES_CARE_CONFIG.userKey);
            return u ? JSON.parse(u) : null;
        } catch (e) {
            return null;
        }
    }

    function setStoredUser(user) {
        try {
            if (user) {
                localStorage.setItem(global.YES_CARE_CONFIG.userKey, JSON.stringify(user));
            } else {
                localStorage.removeItem(global.YES_CARE_CONFIG.userKey);
            }
        } catch (e) {}
    }

    // ─── STANDARDIZED REST API CLIENT (FOR LARAVEL) ─────────────────────────────
    class YesCareApiClient {
        constructor() {
            this.config = global.YES_CARE_CONFIG;
        }

        async request(endpoint, options = {}) {
            let url = endpoint;
            if (!url.startsWith('http://') && !url.startsWith('https://')) {
                const base = (this.config.apiBaseUrl || '').replace(/\/$/, '');
                const path = endpoint.startsWith('/') ? endpoint : `/${endpoint}`;
                url = base ? `${base}${path}` : path;
            }

            const headers = Object.assign({
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }, options.headers || {});

            // Add CSRF Token for state-changing requests
            const csrf = getCsrfToken();
            if (csrf && !headers[this.config.csrfHeaderName]) {
                headers[this.config.csrfHeaderName] = csrf;
            }

            // Add Sanctum Bearer Token if available
            const token = getAuthToken();
            if (token && this.config.authMode === 'sanctum' && !headers['Authorization']) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            const fetchOptions = Object.assign({}, options, {
                headers: headers,
                credentials: options.credentials || (this.config.authMode === 'session' ? 'include' : 'same-origin')
            });

            // If body is plain JS object (and not FormData or String), serialize to JSON
            if (fetchOptions.body && typeof fetchOptions.body === 'object' && !(fetchOptions.body instanceof FormData)) {
                headers['Content-Type'] = 'application/json';
                fetchOptions.body = JSON.stringify(fetchOptions.body);
            }

            try {
                const response = await fetch(url, fetchOptions);
                const isJson = (response.headers.get('content-type') || '').includes('application/json');
                const data = isJson ? await response.json() : await response.text();

                if (!response.ok) {
                    // Laravel 422 Validation Error format: { message: "...", errors: { field: ["error"] } }
                    // Laravel 401 Unauthenticated
                    // Laravel 419 CSRF Token Mismatch
                    const err = new Error(data && data.message ? data.message : `API request failed with status ${response.status}`);
                    err.status = response.status;
                    err.data = data;
                    err.errors = data && data.errors ? data.errors : null;

                    if (response.status === 401) {
                        setAuthToken('');
                        setStoredUser(null);
                        window.dispatchEvent(new CustomEvent('yes-auth-unauthenticated'));
                    }

                    throw err;
                }

                return data;
            } catch (err) {
                // If in 'auto' mode and API is offline or not found, let caller handle fallback
                if (this.config.mode === 'auto' && (err.name === 'TypeError' || err.status === 404)) {
                    console.info(`[YesCareApi] API unreachable (${url}), operating in client fallback mode.`);
                }
                throw err;
            }
        }

        get(endpoint, params = {}) {
            let url = endpoint;
            const query = new URLSearchParams();
            Object.keys(params).forEach(key => {
                if (params[key] !== undefined && params[key] !== null) {
                    query.append(key, params[key]);
                }
            });
            const qStr = query.toString();
            if (qStr) {
                url += (url.includes('?') ? '&' : '?') + qStr;
            }
            return this.request(url, { method: 'GET' });
        }

        post(endpoint, body = {}) {
            return this.request(endpoint, { method: 'POST', body: body });
        }

        put(endpoint, body = {}) {
            return this.request(endpoint, { method: 'PUT', body: body });
        }

        patch(endpoint, body = {}) {
            return this.request(endpoint, { method: 'PATCH', body: body });
        }

        delete(endpoint) {
            return this.request(endpoint, { method: 'DELETE' });
        }
    }

    // ─── AUTHENTICATION MANAGER (SANCTUM / SESSION) ─────────────────────────────
    class YesCareAuthManager {
        constructor(apiClient) {
            this.api = apiClient;
            this.currentUser = getStoredUser();
        }

        getToken() {
            return getAuthToken();
        }

        setToken(token) {
            setAuthToken(token);
        }

        getUser() {
            return this.currentUser || getStoredUser();
        }

        isAuthenticated() {
            return !!(this.getToken() || this.getUser());
        }

        async login(credentials) {
            // credentials: { auth_id, password, role }
            try {
                if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                    try {
                        const res = await this.api.post(global.YES_CARE_CONFIG.endpoints.login, credentials);
                        // Laravel Sanctum response: { token: '...', user: { ... } } or { data: { token, user } }
                        const token = res.token || (res.data && res.data.token) || 'sanctum_token_' + Date.now();
                        const user = res.user || (res.data && res.data.user) || {
                            id: credentials.auth_id,
                            name: credentials.auth_id,
                            role: credentials.role || 'member'
                        };
                        this.setToken(token);
                        setStoredUser(user);
                        this.currentUser = user;
                        window.dispatchEvent(new CustomEvent('yes-auth-login', { detail: user }));
                        return { success: true, user: user, token: token };
                    } catch (apiErr) {
                        if (global.YES_CARE_CONFIG.mode === 'api') throw apiErr;
                    }
                }
            } catch (err) {
                if (global.YES_CARE_CONFIG.mode === 'api') throw err;
            }

            // Fallback for standalone/mock demonstration mode
            let role = credentials.role || 'member';
            const authId = String(credentials.auth_id || '').toLowerCase();
            if (authId.includes('admin') || authId.includes('yescarefoundation@gmail.com')) role = 'admin';
            else if (authId.includes('hw') || authId === '9876543210' || authId === '9415454947') role = 'health_worker';
            else if (authId.includes('fw') || authId === '9123456780' || authId === '9415454948') role = 'field_worker';

            const mockUser = {
                id: credentials.auth_id || '8012',
                name: role === 'admin' ? 'Super Admin' : (role === 'health_worker' ? 'Priya Sharma (HW)' : (role === 'field_worker' ? 'Amit Verma (FW)' : 'Sachin')),
                mobile: credentials.auth_id,
                role: role
            };

            const mockToken = 'mock_sanctum_token_' + Date.now();
            this.setToken(mockToken);
            setStoredUser(mockUser);
            this.currentUser = mockUser;
            window.dispatchEvent(new CustomEvent('yes-auth-login', { detail: mockUser }));
            return { success: true, user: mockUser, token: mockToken, isMock: true };
        }

        async logout() {
            try {
                if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                    await this.api.post(global.YES_CARE_CONFIG.endpoints.logout).catch(() => {});
                }
            } catch (e) {}

            this.setToken('');
            setStoredUser(null);
            this.currentUser = null;
            window.dispatchEvent(new CustomEvent('yes-auth-logout'));

            const isAdmin = window.location.pathname.includes('admin');
            window.location.href = isAdmin ? 'admin-login.html' : 'login.html';
        }
    }

    const apiClient = new YesCareApiClient();
    const authManager = new YesCareAuthManager(apiClient);

    global.YesCareApi = apiClient;
    global.YesCareAuth = authManager;

    const STORAGE_KEY = 'YES_CARE_DATA_STORE_V2';

    // Seed data used on first load or when the admin resets the database
    const INITIAL_STORE = {
        members: [
            {
                id: "8012",
                code: "YES-MEM-8012",
                full_name: "Sachin",
                mobile: "9650266972",
                email: "er.sachin@gmail.com",
                gender: "Male",
                dob: "1990-08-12",
                age: 34,
                blood_group: "O+",
                diabetes_type: "Type 2 Diabetes",
                diagnosis_duration: "2021 (4 Years)",
                allergies: "Penicillin",
                address: {
                    type: "Home",
                    flat: "Flat 80",
                    area: "Raipur Raja",
                    landmark: "Near S P Bangla",
                    district: "Bahraich",
                    state: "Uttar Pradesh",
                    pincode: "226003",
                    full: "Flat 80, Raipur Raja, Near S P Bangla, Bahraich, Uttar Pradesh (226003)"
                },
                plan: "Gold Plan",
                plan_key: "gold",
                amount: 1999,
                payment_mode: "Online (UPI)",
                payment_status: "Paid",
                validity_start: "2026-01-12",
                validity_end: "2027-01-11",
                onboarded_by: "Direct Member Portal",
                onboarded_by_role: "direct",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                assigned_fw_id: "208",
                assigned_fw_name: "Amit Verma (YES-FW-208)",
                status: "active",
                emergency_contact: {
                    name: "Sunita",
                    relation: "Wife",
                    phone: "9650266970"
                },

                vitals_history: [
                    { date: "2026-09-01", fasting_sugar: "118", pp_sugar: "142", hba1c: "6.8%", bp: "120/80", weight: "68 kg", recorded_by: "Priya Sharma (HW)" },
                    { date: "2026-08-01", fasting_sugar: "124", pp_sugar: "155", hba1c: "7.1%", bp: "122/82", weight: "68.5 kg", recorded_by: "Priya Sharma (HW)" },
                    { date: "2026-07-02", fasting_sugar: "135", pp_sugar: "168", hba1c: "7.4%", bp: "125/85", weight: "69 kg", recorded_by: "Priya Sharma (HW)" }
                ],
                created_at: "2026-01-12T10:30:00Z"
            },
            {
                id: "8015",
                code: "YES-MEM-8015",
                full_name: "Ramesh Chandra Verma",
                mobile: "9415012345",
                email: "ramesh.verma@example.com",
                gender: "Male",
                dob: "1968-04-15",
                age: 58,
                blood_group: "B+",
                diabetes_type: "Type 2 Diabetes",
                diagnosis_duration: "8 Years",
                allergies: "None",
                address: {
                    type: "Home",
                    flat: "House 142",
                    area: "Civil Lines",
                    landmark: "Near Head Post Office",
                    district: "Bahraich",
                    state: "Uttar Pradesh",
                    pincode: "271801",
                    full: "House 142, Civil Lines, Near Head Post Office, Bahraich (271801)"
                },
                plan: "Silver Plan",
                plan_key: "silver",
                amount: 999,
                payment_mode: "Cash (COD)",
                payment_status: "Paid",
                validity_start: "2026-02-01",
                validity_end: "2027-01-31",
                onboarded_by: "Field Worker (Amit Verma)",
                onboarded_by_role: "fw",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                assigned_fw_id: "208",
                assigned_fw_name: "Amit Verma (YES-FW-208)",
                status: "active",
                emergency_contact: { name: "Rajesh Verma", relation: "Son", phone: "9415099887" },

                vitals_history: [
                    { date: "2026-08-20", fasting_sugar: "132", pp_sugar: "170", hba1c: "7.5%", bp: "130/85", weight: "74 kg", recorded_by: "Priya Sharma (HW)" }
                ],
                created_at: "2026-02-01T11:15:00Z"
            },
            {
                id: "8022",
                code: "YES-MEM-8022",
                full_name: "Sunita Devi",
                mobile: "9839088712",
                email: "sunita.devi@example.com",
                gender: "Female",
                dob: "1974-11-20",
                age: 51,
                blood_group: "A+",
                diabetes_type: "Type 2 Diabetes",
                diagnosis_duration: "3 Years",
                allergies: "Sulfa Drugs",
                address: {
                    type: "Home",
                    flat: "Village Chittaura",
                    area: "Block Chittaura",
                    landmark: "Near Primary Health Center",
                    district: "Bahraich",
                    state: "Uttar Pradesh",
                    pincode: "271802",
                    full: "Village Chittaura, Block Chittaura, Bahraich (271802)"
                },
                plan: "Gold Plan",
                plan_key: "gold",
                amount: 1999,
                payment_mode: "Online (UPI)",
                payment_status: "Paid",
                validity_start: "2026-03-10",
                validity_end: "2027-03-09",
                onboarded_by: "Health Worker (Priya Sharma)",
                onboarded_by_role: "hw",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                assigned_fw_id: "208",
                assigned_fw_name: "Amit Verma (YES-FW-208)",
                status: "active",
                emergency_contact: { name: "Ram Kishore", relation: "Husband", phone: "9839011223" },

                vitals_history: [
                    { date: "2026-08-25", fasting_sugar: "110", pp_sugar: "138", hba1c: "6.5%", bp: "118/78", weight: "62 kg", recorded_by: "Priya Sharma (HW)" }
                ],
                created_at: "2026-03-10T14:20:00Z"
            },
            {
                id: "8031",
                code: "YES-MEM-8031",
                full_name: "Rajesh Gupta",
                mobile: "9125678901",
                email: "rajesh.gupta@example.com",
                gender: "Male",
                dob: "1982-05-18",
                age: 44,
                blood_group: "AB+",
                diabetes_type: "Pre-Diabetic",
                diagnosis_duration: "1 Year",
                allergies: "None",
                address: {
                    type: "Office",
                    flat: "Shop 12",
                    area: "Ghanta Ghar Market",
                    landmark: "Opposite SBI Main Branch",
                    district: "Bahraich",
                    state: "Uttar Pradesh",
                    pincode: "271801",
                    full: "Shop 12, Ghanta Ghar Market, Bahraich (271801)"
                },
                plan: "Basic Registration",
                plan_key: "reg",
                amount: 20,
                payment_mode: "Cash (COD)",
                payment_status: "Paid",
                validity_start: "2026-04-05",
                validity_end: "2027-04-04",
                onboarded_by: "Field Worker (Amit Verma)",
                onboarded_by_role: "fw",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                assigned_fw_id: "208",
                assigned_fw_name: "Amit Verma (YES-FW-208)",
                status: "active",
                emergency_contact: { name: "Anjali Gupta", relation: "Wife", phone: "9125678902" },

                vitals_history: [
                    { date: "2026-08-15", fasting_sugar: "105", pp_sugar: "130", hba1c: "5.9%", bp: "122/80", weight: "71 kg", recorded_by: "Priya Sharma (HW)" }
                ],
                created_at: "2026-04-05T09:45:00Z"
            },
            {
                id: "8045",
                code: "YES-MEM-8045",
                full_name: "Meena Yadav",
                mobile: "9450981234",
                email: "meena.yadav@example.com",
                gender: "Female",
                dob: "1988-02-14",
                age: 38,
                blood_group: "O+",
                diabetes_type: "Gestational / Type 2",
                diagnosis_duration: "2 Years",
                allergies: "None",
                address: {
                    type: "Home",
                    flat: "House 55",
                    area: "Kaiserganj",
                    landmark: "Near Block Office",
                    district: "Bahraich",
                    state: "Uttar Pradesh",
                    pincode: "271903",
                    full: "House 55, Kaiserganj, Near Block Office, Bahraich (271903)"
                },
                plan: "Gold Plan",
                plan_key: "gold",
                amount: 1999,
                payment_mode: "Online (UPI)",
                payment_status: "Paid",
                validity_start: "2026-05-18",
                validity_end: "2027-05-17",
                onboarded_by: "Direct Member Portal",
                onboarded_by_role: "direct",
                assigned_hw_id: "101",
                assigned_hw_name: "Dr. Anjali Singh (YES-HW-101)",
                assigned_fw_id: "201",
                assigned_fw_name: "Rahul Maurya (YES-FW-201)",
                status: "active",
                emergency_contact: { name: "Sanjay Yadav", relation: "Husband", phone: "9450981230" },

                vitals_history: [],
                created_at: "2026-05-18T16:10:00Z"
            }
        ],

        health_workers: [
            {
                id: "104",
                code: "YES-HW-104",
                name: "Priya Sharma",
                mobile: "9876543210",
                email: "priya.sharma@yescare.org",
                gender: "Female",
                district: "Bahraich",
                pincode: "271801",
                zone: "Bahraich Central & Raipur Raja",
                address: "Flat 4, Staff Quarters, District Hospital Road, Bahraich (271801)",
                qualification: "B.Sc Nursing / Registered GNM",
                reg_no: "UP-HW-88912",
                experience: "4 Years in Community Nursing",
                duty_status: "on_duty",
                duty_status_label: "On Duty",
                assigned_members_count: 42,
                completed_checkups: 168,
                reports_uploaded: 154,
                active_since: "2024-02-15"
            },
            {
                id: "101",
                code: "YES-HW-101",
                name: "Dr. Anjali Singh",
                mobile: "9838012345",
                email: "anjali.singh@yescare.org",
                gender: "Female",
                district: "Lucknow",
                pincode: "226024",
                zone: "Aliganj & Gomti Nagar",
                address: "Sector B, Aliganj, Lucknow (226024)",
                qualification: "BAMS / Clinical Diabetes Educator",
                reg_no: "UP-HW-77610",
                experience: "6 Years",
                duty_status: "on_duty",
                duty_status_label: "On Duty",
                assigned_members_count: 58,
                completed_checkups: 240,
                reports_uploaded: 232,
                active_since: "2023-11-10"
            },
            {
                id: "102",
                code: "YES-HW-102",
                name: "Sunita Verma",
                mobile: "9451234567",
                email: "sunita.verma@yescare.org",
                gender: "Female",
                district: "Gonda",
                pincode: "271001",
                zone: "Nawabganj & City Zone",
                address: "Station Road, Gonda (271001)",
                qualification: "GNM / Diabetes Care Specialist",
                reg_no: "UP-HW-65432",
                experience: "3 Years",
                duty_status: "on_duty",
                duty_status_label: "On Duty",
                assigned_members_count: 36,
                completed_checkups: 120,
                reports_uploaded: 115,
                active_since: "2024-06-01"
            },
            {
                id: "103",
                code: "YES-HW-103",
                name: "Meera Patel",
                mobile: "9123459876",
                email: "meera.patel@yescare.org",
                gender: "Female",
                district: "Shravasti",
                pincode: "271831",
                zone: "Bhinga & Ikauna",
                address: "Main Market, Bhinga, Shravasti (271831)",
                qualification: "ANM / Health Assistant",
                reg_no: "UP-HW-99124",
                experience: "5 Years",
                duty_status: "standby",
                duty_status_label: "On Standby",
                assigned_members_count: 28,
                completed_checkups: 94,
                reports_uploaded: 88,
                active_since: "2024-01-20"
            }
        ],

        field_workers: [
            {
                id: "208",
                code: "YES-FW-208",
                name: "Amit Verma",
                mobile: "9123456780",
                email: "amit.verma@yescare.org",
                gender: "Male",
                district: "Bahraich",
                pincode: "271801",
                zone: "Mahasi, Tajwapur & Huzoorpur Blocks",
                address: "Mohalla Brahmani Pura, Bahraich (271801)",
                qualification: "Graduate (B.A.) • Community Outreach Certified",
                experience: "3 Years in Rural Healthcare Outreach",
                visit_target: 30,
                completed_visits: 26,
                cod_auth: "allowed",
                cod_auth_label: "Authorized for COD",
                duty_status: "active",
                total_enrolments: 84,
                cash_collected: 42500,
                active_since: "2024-03-01"
            },
            {
                id: "201",
                code: "YES-FW-201",
                name: "Rahul Maurya",
                mobile: "9456781234",
                email: "rahul.maurya@yescare.org",
                gender: "Male",
                district: "Lucknow",
                pincode: "226028",
                zone: "Chinhat, Bakshi Ka Talab & Malihabad",
                address: "Faizabad Road, Chinhat, Lucknow (226028)",
                qualification: "B.Sc (Rural Development)",
                experience: "4 Years",
                visit_target: 35,
                completed_visits: 31,
                cod_auth: "allowed",
                cod_auth_label: "Authorized for COD",
                duty_status: "active",
                total_enrolments: 112,
                cash_collected: 68000,
                active_since: "2023-09-15"
            },
            {
                id: "202",
                code: "YES-FW-202",
                name: "Suresh Kumar",
                mobile: "9838765432",
                email: "suresh.kumar@yescare.org",
                gender: "Male",
                district: "Gonda",
                pincode: "271001",
                zone: "Colonelganj & Tarabganj",
                address: "Civil Lines, Gonda (271001)",
                qualification: "Intermediate (10+2) • Field Trainer",
                experience: "2 Years",
                visit_target: 25,
                completed_visits: 22,
                cod_auth: "allowed",
                cod_auth_label: "Authorized for COD",
                duty_status: "active",
                total_enrolments: 65,
                cash_collected: 31000,
                active_since: "2024-05-10"
            },
            {
                id: "203",
                code: "YES-FW-203",
                name: "Pooja Tiwari",
                mobile: "9125674321",
                email: "pooja.tiwari@yescare.org",
                gender: "Female",
                district: "Shravasti",
                pincode: "271831",
                zone: "Sirsiya & Gilaula",
                address: "Near Tehsil Road, Bhinga (271831)",
                qualification: "B.A. Sociology",
                experience: "3 Years",
                visit_target: 25,
                completed_visits: 24,
                cod_auth: "allowed",
                cod_auth_label: "Authorized for COD",
                duty_status: "active",
                total_enrolments: 58,
                cash_collected: 27500,
                active_since: "2024-04-01"
            }
        ],

        bookings: [
            {
                id: "BOK6870100",
                member_id: "8012",
                member_name: "Sachin",
                member_phone: "9650266972",
                member_address: "Flat 80, Raipur Raja, Near S P Bangla, Bahraich (226003)",
                test_type: "Package",
                test_package: "Gold Plan Included",
                booking_date: "2026-10-15",
                booking_time: "10:00 AM",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                status: "Scheduled",
                status_color: "emerald",
                sample_collected_at: null,
                report_file: "hba1c_oct2026_8012.pdf",
                report_status: "Pending Checkup",
                notes: "Patient prefers morning checkup before breakfast.",
                created_at: "2026-09-01T08:00:00Z"
            },
            {
                id: "BOK6870101",
                member_id: "8015",
                member_name: "Ramesh Chandra Verma",
                member_phone: "9415012345",
                member_address: "House 142, Civil Lines, Bahraich (271801)",
                test_type: "Package",
                test_package: "Silver Plan Included",
                booking_date: "2026-09-02",
                booking_time: "08:30 AM",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                status: "Sample Collected",
                status_color: "amber",
                sample_collected_at: "2026-09-02T08:45:00Z",
                report_file: null,
                report_status: "Processing in Lab",
                notes: "Sample handed to Bahraich Pathology Center.",
                created_at: "2026-08-30T10:00:00Z"
            },
            {
                id: "BOK6870102",
                member_id: "8022",
                member_name: "Sunita Devi",
                member_phone: "9839088712",
                member_address: "Village Chittaura, Bahraich (271802)",
                test_type: "Other",
                test_package: "Gold Plan Included",
                booking_date: "2026-08-28",
                booking_time: "09:15 AM",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                status: "Completed",
                status_color: "blue",
                sample_collected_at: "2026-08-28T09:30:00Z",
                report_file: "kft_lipid_sunita_devi_aug2026.pdf",
                report_status: "Report Delivered",
                notes: "Doctor consultation completed over tele-health.",
                created_at: "2026-08-25T14:00:00Z"
            },
            {
                id: "BOK6870103",
                member_id: "8031",
                member_name: "Rajesh Gupta",
                member_phone: "9125678901",
                member_address: "Shop 12, Ghanta Ghar Market, Bahraich (271801)",
                test_type: "Other",
                test_package: "Basic Registration",
                booking_date: "2026-09-03",
                booking_time: "11:30 AM",
                assigned_hw_id: "104",
                assigned_hw_name: "Priya Sharma (YES-HW-104)",
                status: "Scheduled",
                status_color: "emerald",
                sample_collected_at: null,
                report_file: null,
                report_status: "Awaiting Visit",
                notes: "Call 15 minutes before arrival.",
                created_at: "2026-09-01T09:15:00Z"
            }
        ],

        finance: [
            {
                id: "TXN-9901",
                date: "2026-09-01",
                type: "Membership Plan",
                type_badge: "Plan Fee",
                category: "Gold Plan Enrolment",
                description: "Online Gold Plan annual renewal (Sachin • YES-MEM-8012)",
                amount: 1999,
                flow: "credit",
                payment_mode: "UPI (Razorpay/HDFC)",
                reference_no: "UPI/624419821034",
                payer_name: "Sachin",
                member_id: "8012",
                receipt_no: "REC-2026-0891",
                status: "Settled"
            },
            {
                id: "TXN-9902",
                date: "2026-09-01",
                type: "Charitable Donation",
                type_badge: "Donation (80G)",
                category: "Diabetic Patient Care Fund",
                description: "Corporate CSR Donation for Free Rural Insulin Support",
                amount: 25000,
                flow: "credit",
                payment_mode: "NEFT / Net Banking",
                reference_no: "NEFT/N34421890123",
                payer_name: "Aarav Medicare Charitable Trust",
                member_id: null,
                receipt_no: "DON-80G-2026-0142",
                status: "Settled"
            },
            {
                id: "TXN-9903",
                date: "2026-08-31",
                type: "Field Cash Collection",
                type_badge: "COD Inward",
                category: "Silver Plan Enrolment",
                description: "Cash collected in field by Amit Verma (FW-208) for Ramesh Verma (MEM-8015)",
                amount: 999,
                flow: "credit",
                payment_mode: "Cash / COD",
                reference_no: "COD/FW208/8015",
                payer_name: "Ramesh Chandra Verma",
                member_id: "8015",
                receipt_no: "REC-2026-0890",
                status: "Deposited in Branch"
            },
            {
                id: "TXN-9904",
                date: "2026-08-30",
                type: "Medical Expenditure",
                type_badge: "Expenditure",
                category: "Diagnostics & Glucometer Strips",
                description: "Procurement of 500 Accu-Chek Test Strips & Lancet Kits for Bahraich Camp",
                amount: 14500,
                flow: "debit",
                payment_mode: "Bank Transfer",
                reference_no: "RTGS/SBIN002931",
                payer_name: "Roche Diabetes Care India",
                member_id: null,
                receipt_no: "EXP-2026-0312",
                status: "Settled"
            },
            {
                id: "TXN-9905",
                date: "2026-08-28",
                type: "Charitable Donation",
                type_badge: "Donation (80G)",
                category: "Patient Sponsorship",
                description: "Individual Donation under 80G Tax Exemption",
                amount: 5100,
                flow: "credit",
                payment_mode: "UPI (Google Pay)",
                reference_no: "UPI/624109843211",
                payer_name: "Dr. K. K. Srivastava",
                member_id: null,
                receipt_no: "DON-80G-2026-0141",
                status: "Settled"
            }
        ]
    };

    // Central state manager providing CRUD operations and custom event dispatching
    class YesCareStoreManager {
        constructor() {
            this.state = this._loadState();
        }

        // Hydrate from localStorage or initialize with seed data if empty
        _loadState() {
            const DISTRICT_PINCODES = {
                'Bahraich': '271801',
                'Lucknow': '226024',
                'Gonda': '271001',
                'Shravasti': '271831'
            };
            try {
                const stored = localStorage.getItem(STORAGE_KEY);
                if (stored) {
                    const parsed = JSON.parse(stored);
                    const hwList = Array.isArray(parsed.health_workers) && parsed.health_workers.length > 0 ? parsed.health_workers : INITIAL_STORE.health_workers;
                    const fwList = Array.isArray(parsed.field_workers) && parsed.field_workers.length > 0 ? parsed.field_workers : INITIAL_STORE.field_workers;

                    hwList.forEach(h => {
                        if (!h.pincode) {
                            h.pincode = (h.address && h.address.match(/\b\d{6}\b/)) ? h.address.match(/\b\d{6}\b/)[0] : (DISTRICT_PINCODES[h.district] || '271801');
                        }
                    });
                    fwList.forEach(f => {
                        if (!f.pincode) {
                            f.pincode = (f.address && f.address.match(/\b\d{6}\b/)) ? f.address.match(/\b\d{6}\b/)[0] : (DISTRICT_PINCODES[f.district] || '271801');
                        }
                    });

                    const sanitizeGaun = (str) => typeof str === 'string' ? str.replace(/\bGaun\b/gi, '').replace(/\s{2,}/g, ' ').replace(/er\.sachingaun/gi, 'er.sachin').trim() : str;
                    parsed.members.forEach(m => {
                        if (m.full_name) m.full_name = sanitizeGaun(m.full_name);
                        if (m.email) m.email = m.email.replace(/er\.sachingaun/gi, 'er.sachin');
                        if (m.emergency_contact && m.emergency_contact.name) m.emergency_contact.name = sanitizeGaun(m.emergency_contact.name);
                        const initM = INITIAL_STORE.members.find(im => String(im.id) === String(m.id) || (im.code && im.code === m.code));
                        if ((!m.vitals_history || m.vitals_history.length === 0) && initM && initM.vitals_history && initM.vitals_history.length > 0) {
                            m.vitals_history = JSON.parse(JSON.stringify(initM.vitals_history));
                        }
                    });
                    parsed.bookings.forEach(b => {
                        if (b.member_name) b.member_name = sanitizeGaun(b.member_name);
                    });
                    parsed.finance.forEach(f => {
                        if (f.payer_name) f.payer_name = sanitizeGaun(f.payer_name);
                        if (f.description) f.description = sanitizeGaun(f.description);
                    });

                    return {
                        members: Array.isArray(parsed.members) && parsed.members.length > 0 ? parsed.members : INITIAL_STORE.members,
                        health_workers: hwList,
                        field_workers: fwList,
                        bookings: Array.isArray(parsed.bookings) && parsed.bookings.length > 0 ? parsed.bookings : INITIAL_STORE.bookings,
                        finance: Array.isArray(parsed.finance) && parsed.finance.length > 0 ? parsed.finance : INITIAL_STORE.finance
                    };
                }
            } catch (err) {
                console.warn('Could not read store from localStorage, using initial dataset:', err);
            }
            this._saveState(INITIAL_STORE);
            return JSON.parse(JSON.stringify(INITIAL_STORE));
        }

        // Save current snapshot and broadcast changes to active tabs
        _saveState(state) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
                this._notifySubscribers();
            } catch (err) {
                console.error('Failed to save store state to localStorage:', err);
            }
        }

        _notifySubscribers() {
            window.dispatchEvent(new CustomEvent('yes-store-updated', { detail: this.state }));
        }

        // Revert all data back to the clean initial seed set
        resetToDefault() {
            this.state = JSON.parse(JSON.stringify(INITIAL_STORE));
            this._saveState(this.state);
            return this.state;
        }

        // --- Members & Patients -------------------------------------------------
        getMembers() {
            return [...this.state.members];
        }

        getMemberById(id) {
            const cleanId = String(id).replace('YES-MEM-', '').trim();
            return this.state.members.find(m => String(m.id) === cleanId || m.code === id) || null;
        }

        addMember(memberData) {
            const nextNum = 8010 + this.state.members.length + 1;
            const newId = String(memberData.id || nextNum);
            const code = memberData.code || `YES-MEM-${newId}`;
            // Normalize plan aliases: package silver/gold/registration → canonical names
            const rawPlan = memberData.plan || memberData.package || "Gold Plan";
            const canonicalPlan = normalizePlanName(rawPlan);
            const planKey = canonicalPlan.toLowerCase().includes("gold") ? "gold" : canonicalPlan.toLowerCase().includes("silver") ? "silver" : "reg";
            const planAmount = memberData.amount || (planKey === 'gold' ? 1999 : planKey === 'silver' ? 999 : 20);
            // Normalize payment_mode aliases: online/cod/payment_method
            let payMode = memberData.payment_mode || memberData.payment_method || "Online (UPI)";
            const pmLower = String(payMode).toLowerCase();
            if (pmLower === 'online' || pmLower.includes('online') || pmLower.includes('upi')) payMode = 'Online (UPI)';
            else if (pmLower === 'cod' || pmLower === 'cash' || pmLower.includes('cash')) payMode = 'Cash (COD)';
            // Normalize district aliases: city → district
            const district = memberData.district || memberData.city || "Bahraich";
            const rawEmergency = memberData.emergency_contact || {};
            // Support flat field names from dashboards: emergency_name/emergency_phone etc.
            const ecName = rawEmergency.name || memberData.emergency_name || memberData.emergency_contact_name || "";
            const ecRelation = rawEmergency.relation || memberData.emergency_relation || memberData.emergency_contact_relation || "Family";
            const ecPhone = rawEmergency.phone || memberData.emergency_phone || memberData.emergency_contact_phone || "";
            // Support diabetes_since / other_illness aliases
            const diabetesType = memberData.diabetes_type || "Type 2 Diabetes";
            const diagDuration = memberData.diagnosis_duration || memberData.diabetes_since || "Newly Diagnosed";
            const allergies = memberData.allergies || memberData.other_illness || "None";

            const newMember = {
                id: newId,
                code: code,
                full_name: memberData.full_name || memberData.name || "New Patient",
                mobile: memberData.mobile || "",
                email: memberData.email || "",
                gender: memberData.gender || "Male",
                dob: memberData.dob || "1990-01-01",
                age: memberData.age || 35,
                blood_group: memberData.blood_group || memberData.bloodGroup || "O+",
                diabetes_type: diabetesType,
                diagnosis_duration: diagDuration,
                allergies: allergies,
                address: memberData.address || {
                    type: "Home",
                    flat: memberData.flat || "",
                    area: memberData.area || "",
                    landmark: memberData.landmark || "",
                    district: district,
                    state: memberData.state || "Uttar Pradesh",
                    pincode: memberData.pincode || "271801",
                    full: memberData.full_address || `${memberData.flat || ''}, ${memberData.area || ''}, ${memberData.landmark ? memberData.landmark + ', ' : ''}${district} (${memberData.pincode || '271801'})`
                },
                aadhar: memberData.aadhar || "",
                medical_condition: memberData.medical_condition || memberData.other_illness || "",
                plan: canonicalPlan,
                plan_key: planKey,
                amount: planAmount,
                payment_mode: payMode,
                payment_status: "Paid",
                validity_start: new Date().toISOString().split('T')[0],
                validity_end: new Date(Date.now() + 365*24*3600*1000).toISOString().split('T')[0],
                onboarded_by: memberData.onboarded_by || "Admin Portal Enrolment",
                onboarded_by_role: memberData.onboarded_by_role || "admin",
                assigned_hw_id: memberData.assigned_hw_id || "104",
                assigned_hw_name: memberData.assigned_hw_name || "Priya Sharma (YES-HW-104)",
                assigned_fw_id: memberData.assigned_fw_id || memberData.assigned_fw_id === "" ? memberData.assigned_fw_id : (memberData.assigned_fw_id || "208"),
                assigned_fw_name: memberData.assigned_fw_name || "Amit Verma (YES-FW-208)",
                status: "active",
                emergency_contact: { name: ecName, relation: ecRelation, phone: ecPhone },

                vitals_history: memberData.vitals_history || [],
                created_at: new Date().toISOString()
            };
            // Resolve assigned FW name/hw name if ids provided
            if (newMember.assigned_fw_id) {
                const fw = this.getFieldWorkerById(newMember.assigned_fw_id);
                if (fw) newMember.assigned_fw_name = `${fw.name} (${fw.code})`;
            }
            if (newMember.assigned_hw_id) {
                const hw = this.getHealthWorkerById(newMember.assigned_hw_id);
                if (hw) newMember.assigned_hw_name = `${hw.name} (${hw.code})`;
            }

            this.state.members.unshift(newMember);

            // Also record finance transaction
            this.addFinanceTransaction({
                type: "Membership Plan",
                type_badge: "Plan Fee",
                category: `${newMember.plan} Enrolment`,
                description: `${newMember.plan} enrolment for ${newMember.full_name} (${newMember.code})`,
                amount: newMember.amount,
                flow: "credit",
                payment_mode: newMember.payment_mode,
                reference_no: `ENR/${newMember.id}/${Date.now().toString().slice(-6)}`,
                payer_name: newMember.full_name,
                member_id: newMember.id,
                status: "Settled"
            });

            // Update Field Worker counters (enrolments + cash)
            try {
                const fwId = newMember.assigned_fw_id || (newMember.onboarded_by_role === 'fw' ? "208" : null);
                // Try match by onboarded_by string containing FW name
                let targetFw = null;
                if (fwId) targetFw = this.getFieldWorkerById(fwId);
                if (!targetFw && newMember.onboarded_by) {
                    const ob = newMember.onboarded_by.toLowerCase();
                    targetFw = this.state.field_workers.find(f => ob.includes(f.name.toLowerCase()));
                }
                if (targetFw) {
                    targetFw.total_enrolments = (targetFw.total_enrolments || 0) + 1;
                    if (payMode.toLowerCase().includes('cash') || payMode.toLowerCase().includes('cod')) {
                        targetFw.cash_collected = (targetFw.cash_collected || 0) + planAmount;
                    }
                }
            } catch(e) {}

            this._saveState(this.state);
            return newMember;
        }

        updateMember(id, updates) {
            const cleanId = String(id).replace('YES-MEM-', '').trim();
            const idx = this.state.members.findIndex(m => String(m.id) === cleanId || m.code === id);
            if (idx === -1) return null;
            // Normalize aliases in updates
            if (updates.city && !updates.district) { updates.district = updates.city; delete updates.city; }
            if (updates.package && !updates.plan) { updates.plan = normalizePlanName(updates.package); delete updates.package; }
            if (updates.payment_method && !updates.payment_mode) { updates.payment_mode = updates.payment_method; delete updates.payment_method; }
            // Normalize emergency flat keys
            if (updates.emergency_contact_name || updates.emergency_name) {
                updates.emergency_contact = updates.emergency_contact || {};
                updates.emergency_contact.name = updates.emergency_contact_name || updates.emergency_name || updates.emergency_contact.name;
                delete updates.emergency_contact_name; delete updates.emergency_name;
            }
            if (updates.emergency_contact_relation || updates.emergency_relation) {
                updates.emergency_contact = updates.emergency_contact || {};
                updates.emergency_contact.relation = updates.emergency_contact_relation || updates.emergency_relation || updates.emergency_contact.relation;
                delete updates.emergency_contact_relation; delete updates.emergency_relation;
            }
            if (updates.emergency_contact_phone || updates.emergency_phone) {
                updates.emergency_contact = updates.emergency_contact || {};
                updates.emergency_contact.phone = updates.emergency_contact_phone || updates.emergency_phone || updates.emergency_contact.phone;
                delete updates.emergency_contact_phone; delete updates.emergency_phone;
            }
            if (updates.diabetes_since && !updates.diagnosis_duration) { updates.diagnosis_duration = updates.diabetes_since; delete updates.diabetes_since; }
            if (updates.other_illness && !updates.allergies) { updates.allergies = updates.other_illness; /* keep medical_condition separate */ }
            if (updates.full_address && updates.address && typeof updates.address === 'object') {
                updates.address.full = updates.full_address;
                delete updates.full_address;
            } else if (updates.full_address && !updates.address) {
                updates.address = { full: updates.full_address };
                delete updates.full_address;
            }

            this.state.members[idx] = {
                ...this.state.members[idx],
                ...updates,
                address: updates.address ? { ...this.state.members[idx].address, ...updates.address } : this.state.members[idx].address,
                emergency_contact: updates.emergency_contact ? { ...(this.state.members[idx].emergency_contact || {}), ...updates.emergency_contact } : this.state.members[idx].emergency_contact
            };

            this._saveState(this.state);
            return this.state.members[idx];
        }

        deleteMember(id) {
            const cleanId = String(id).replace('YES-MEM-', '').trim();
            this.state.members = this.state.members.filter(m => String(m.id) !== cleanId && m.code !== id);
            this._saveState(this.state);
            return true;
        }

        addMemberVitals(memberId, vitals) {
            const member = this.getMemberById(memberId);
            if (!member) return null;

            const entry = {
                date: vitals.date || new Date().toISOString().split('T')[0],
                fasting_sugar: vitals.fasting_sugar || "115",
                pp_sugar: vitals.pp_sugar || "140",
                hba1c: vitals.hba1c || "6.7%",
                bp: vitals.bp || "120/80",
                weight: vitals.weight || "68 kg",
                recorded_by: vitals.recorded_by || "Health Worker"
            };

            if (!member.vitals_history) member.vitals_history = [];
            member.vitals_history.unshift(entry);
            this.updateMember(member.id, { vitals_history: member.vitals_history });
            // Increment HW counters for whoever recorded
            try {
                const rb = String(entry.recorded_by || '').toLowerCase();
                let hw = null;
                // Try extract HW id/code from recorded_by string
                const codeMatch = String(entry.recorded_by || '').match(/YES-HW-(\d+)/i);
                if (codeMatch) hw = this.getHealthWorkerById(codeMatch[1]);
                if (!hw) hw = this.state.health_workers.find(h => rb.includes(h.name.toLowerCase()));
                if (!hw && member.assigned_hw_id) hw = this.getHealthWorkerById(member.assigned_hw_id);
                if (hw) {
                    hw.completed_checkups = (hw.completed_checkups || 0) + 1;
                    hw.reports_uploaded = (hw.reports_uploaded || 0) + 1;
                    // persist without extra notify (updateMember already notifies)
                    const idx = this.state.health_workers.findIndex(x => x.id === hw.id);
                    if (idx !== -1) this.state.health_workers[idx] = hw;
                    // save will be triggered by updateMember already, but ensure hw persists
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
                    window.dispatchEvent(new CustomEvent('yes-store-updated', { detail: this.state }));
                }
            } catch(e) {}
            return entry;
        }



        // ─── Health Workers ───────────────────────────────────────────────────
        getHealthWorkers() {
            return [...this.state.health_workers];
        }

        getHealthWorkerById(id) {
            const cleanId = String(id).replace('YES-HW-', '').trim();
            return this.state.health_workers.find(h => String(h.id) === cleanId || h.code === id) || null;
        }

        addHealthWorker(hwData) {
            const nextNum = 100 + this.state.health_workers.length + 1;
            const newId = String(hwData.id || nextNum);
            const newHW = {
                id: newId,
                code: hwData.code || `YES-HW-${newId}`,
                name: hwData.name || "Healthcare Staff",
                mobile: hwData.mobile || "",
                email: hwData.email || "",
                gender: hwData.gender || "Female",
                district: hwData.district || hwData.city || "Bahraich",
                pincode: hwData.pincode || "",
                zone: hwData.zone || "District Central",
                address: hwData.address || hwData.full_address || "Bahraich (UP)",
                qualification: hwData.qualification || "Nursing Diploma",
                reg_no: hwData.reg_no || `UP-HW-${Math.floor(10000 + Math.random()*90000)}`,
                experience: hwData.experience || hwData.field_experience || "2 Years",
                duty_status: hwData.duty_status || "on_duty",
                duty_status_label: hwData.duty_status === 'on_duty' ? "On Duty" : hwData.duty_status === 'standby' ? "On Standby" : "On Leave",
                assigned_members_count: 0,
                completed_checkups: 0,
                reports_uploaded: 0,
                active_since: new Date().toISOString().split('T')[0]
            };
            if (!newHW.pincode) newHW.pincode = (newHW.district === 'Bahraich' ? '271801' : newHW.district === 'Lucknow' ? '226024' : newHW.district === 'Gonda' ? '271001' : newHW.district === 'Shravasti' ? '271831' : '271801');

            this.state.health_workers.unshift(newHW);
            this._saveState(this.state);
            return newHW;
        }

        updateHealthWorker(id, updates) {
            const cleanId = String(id).replace('YES-HW-', '').trim();
            const idx = this.state.health_workers.findIndex(h => String(h.id) === cleanId || h.code === id);
            if (idx === -1) return null;

            this.state.health_workers[idx] = { ...this.state.health_workers[idx], ...updates };
            if (updates.duty_status) {
                this.state.health_workers[idx].duty_status_label = 
                    updates.duty_status === 'on_duty' ? "On Duty" : 
                    updates.duty_status === 'standby' ? "On Standby" : "On Leave";
            }
            this._saveState(this.state);
            return this.state.health_workers[idx];
        }

        // ─── Field Workers ───────────────────────────────────────────────────
        getFieldWorkers() {
            return [...this.state.field_workers];
        }

        getFieldWorkerById(id) {
            const cleanId = String(id).replace('YES-FW-', '').trim();
            return this.state.field_workers.find(f => String(f.id) === cleanId || f.code === id) || null;
        }

        addFieldWorker(fwData) {
            const nextNum = 200 + this.state.field_workers.length + 1;
            const newId = String(fwData.id || nextNum);
            const newFW = {
                id: newId,
                code: fwData.code || `YES-FW-${newId}`,
                name: fwData.name || fwData.full_name || "Field Officer",
                mobile: fwData.mobile || "",
                email: fwData.email || "",
                gender: fwData.gender || "Male",
                district: fwData.district || fwData.city || "Bahraich",
                pincode: fwData.pincode || "",
                zone: fwData.zone || "Rural Outreach Zone",
                address: fwData.address || fwData.full_address || "Bahraich District",
                qualification: fwData.qualification || "Graduate",
                experience: fwData.experience || fwData.field_experience || "2 Years",
                visit_target: Number(fwData.visit_target) || 25,
                completed_visits: 0,
                cod_auth: fwData.cod_auth || "allowed",
                cod_auth_label: fwData.cod_auth === 'allowed' ? "Authorized for COD" : "Restricted",
                duty_status: "active",
                total_enrolments: 0,
                cash_collected: 0,
                aadhar: fwData.aadhar || "",
                medical_condition: fwData.medical_condition || "",
                active_since: new Date().toISOString().split('T')[0]
            };
            if (!newFW.pincode) newFW.pincode = (newFW.district === 'Bahraich' ? '271801' : newFW.district === 'Lucknow' ? '226024' : newFW.district === 'Gonda' ? '271001' : newFW.district === 'Shravasti' ? '271831' : '271801');

            this.state.field_workers.unshift(newFW);
            this._saveState(this.state);
            return newFW;
        }

        updateFieldWorker(id, updates) {
            const cleanId = String(id).replace('YES-FW-', '').trim();
            const idx = this.state.field_workers.findIndex(f => String(f.id) === cleanId || f.code === id);
            if (idx === -1) return null;

            this.state.field_workers[idx] = { ...this.state.field_workers[idx], ...updates };
            if (updates.cod_auth) {
                this.state.field_workers[idx].cod_auth_label = updates.cod_auth === 'allowed' ? "Authorized for COD" : "Restricted";
            }
            this._saveState(this.state);
            return this.state.field_workers[idx];
        }

        // ─── Bookings ────────────────────────────────────────────────────────
        getBookings() {
            return [...this.state.bookings];
        }

        getBookingById(id) {
            return this.state.bookings.find(b => b.id === id) || null;
        }

        addBooking(bookingData) {
            const id = bookingData.id || `BOK${Math.floor(6870000 + Math.random()*9000)}`;
            const member = this.getMemberById(bookingData.member_id) || {};
            const hw = this.getHealthWorkerById(bookingData.assigned_hw_id) || {};

            const normalizedType = normalizeTestType(bookingData.test_type);
            const normalizedTime = normalizeBookingTime(bookingData.booking_time);
            const normalizedStatus = normalizeBookingStatus(bookingData.status);

            const newBooking = {
                id: id,
                member_id: member.id || bookingData.member_id || "8012",
                member_name: member.full_name || bookingData.member_name || "Patient",
                member_phone: member.mobile || bookingData.member_phone || "",
                member_address: member.address ? (member.address.full || member.address.flat || "") : bookingData.member_address || "",
                test_type: normalizedType,
                test_package: bookingData.test_package || (member.plan || "Health Plan Included"),
                booking_date: bookingData.booking_date || new Date().toISOString().split('T')[0],
                booking_time: normalizedTime,
                assigned_hw_id: hw.id || bookingData.assigned_hw_id || "104",
                assigned_hw_name: hw.name ? `${hw.name} (${hw.code})` : bookingData.assigned_hw_name || "Assigned Health Worker",
                status: normalizedStatus,
                status_color: "emerald",
                sample_collected_at: null,
                report_file: null,
                report_status: normalizedStatus === 'Completed' ? 'Report Delivered' : normalizedStatus === 'Sample Collected' ? 'Processing in Lab' : 'Pending Visit',
                notes: bookingData.notes || "",
                created_at: new Date().toISOString()
            };
            if (newBooking.status.toLowerCase().includes('completed')) newBooking.status_color = 'blue';
            else if (newBooking.status.toLowerCase().includes('sample')) newBooking.status_color = 'amber';

            this.state.bookings.unshift(newBooking);
            this._saveState(this.state);
            return newBooking;
        }

        updateBooking(id, updates) {
            const idx = this.state.bookings.findIndex(b => b.id === id);
            if (idx === -1) return null;
            if (updates.status) updates.status = normalizeBookingStatus(updates.status);
            if (updates.test_type) updates.test_type = normalizeTestType(updates.test_type);
            if (updates.booking_time) updates.booking_time = normalizeBookingTime(updates.booking_time);

            this.state.bookings[idx] = { ...this.state.bookings[idx], ...updates };
            if (updates.status) {
                const s = updates.status.toLowerCase();
                if (s.includes('completed')) { this.state.bookings[idx].status_color = 'blue'; this.state.bookings[idx].report_status = updates.report_status || 'Report Delivered'; }
                else if (s.includes('sample') || s.includes('progress')) { this.state.bookings[idx].status_color = 'amber'; this.state.bookings[idx].report_status = updates.report_status || 'Processing in Lab'; }
                else if (s.includes('cancel')) { this.state.bookings[idx].status_color = 'rose'; this.state.bookings[idx].report_status = 'Cancelled'; }
                else { this.state.bookings[idx].status_color = 'emerald'; this.state.bookings[idx].report_status = 'Pending Visit'; }
            }
            if (updates.report_file) this.state.bookings[idx].report_file = updates.report_file;

            this._saveState(this.state);
            return this.state.bookings[idx];
        }

        // ─── Finance Ledger ──────────────────────────────────────────────────
        getFinanceTransactions() {
            return [...this.state.finance];
        }

        addFinanceTransaction(txData) {
            const id = txData.id || `TXN-${Math.floor(9900 + Math.random()*900)}`;
            const receiptNo = txData.receipt_no || (txData.type && txData.type.toLowerCase().includes('donation') ? `DON-80G-${Date.now().toString().slice(-6)}` : `REC-${Date.now().toString().slice(-6)}`);

            const newTx = {
                id: id,
                date: txData.date || new Date().toISOString().split('T')[0],
                type: txData.type || "Membership Plan",
                type_badge: txData.type_badge || "Transaction",
                category: txData.category || "General",
                description: txData.description || "Healthcare Operation Ledger Entry",
                amount: Number(txData.amount) || 0,
                flow: txData.flow || "credit",
                payment_mode: txData.payment_mode || "Online (UPI)",
                reference_no: txData.reference_no || `REF/${Date.now().toString().slice(-8)}`,
                payer_name: txData.payer_name || "Supporter / Member",
                member_id: txData.member_id || null,
                receipt_no: receiptNo,
                status: txData.status || "Settled"
            };

            this.state.finance.unshift(newTx);
            this._saveState(this.state);
            return newTx;
        }

        // ─── Live Dynamic KPI Computations ────────────────────────────────────
        getDashboardKPIs() {
            const members = this.state.members;
            const healthWorkers = this.state.health_workers;
            const fieldWorkers = this.state.field_workers;
            const bookings = this.state.bookings;
            const finance = this.state.finance;

            const goldMembers = members.filter(m => m.plan_key === 'gold' || (m.plan && m.plan.toLowerCase().includes('gold'))).length;
            const silverMembers = members.filter(m => m.plan_key === 'silver' || (m.plan && m.plan.toLowerCase().includes('silver'))).length;
            const basicMembers = members.filter(m => m.plan_key === 'reg' || (m.plan && m.plan.toLowerCase().includes('basic'))).length;

            const totalPlanCollections = finance
                .filter(t => t.type.toLowerCase().includes('plan') || t.type.toLowerCase().includes('membership') || t.type_badge.toLowerCase().includes('plan'))
                .reduce((sum, t) => sum + (t.flow === 'credit' ? t.amount : 0), 0);

            const totalDonations = finance
                .filter(t => t.type.toLowerCase().includes('donation') || t.type_badge.toLowerCase().includes('donation'))
                .reduce((sum, t) => sum + (t.flow === 'credit' ? t.amount : 0), 0);

            const totalExpenses = finance
                .filter(t => t.type.toLowerCase().includes('expenditure') || t.type.toLowerCase().includes('expense') || t.flow === 'debit')
                .reduce((sum, t) => sum + t.amount, 0);

            const completedBookings = bookings.filter(b => b.status.toLowerCase().includes('completed')).length;
            const activeBookings = bookings.filter(b => !b.status.toLowerCase().includes('completed') && !b.status.toLowerCase().includes('cancel')).length;
            const netReserve = totalPlanCollections + totalDonations - totalExpenses;
            // Dynamic districts
            const allDistricts = [...new Set([...members.map(m => (m.address && m.address.district) || m.district).filter(Boolean), ...healthWorkers.map(h => h.district), ...fieldWorkers.map(f => f.district)])];

            return {
                totalMembers: members.length,
                goldMembers: goldMembers,
                silverMembers: silverMembers,
                basicMembers: basicMembers,
                totalHealthWorkers: healthWorkers.length,
                activeHealthWorkers: healthWorkers.filter(h => h.duty_status === 'on_duty').length,
                totalFieldWorkers: fieldWorkers.length,
                activeFieldWorkers: fieldWorkers.filter(f => f.duty_status === 'active').length,
                totalBookings: bookings.length,
                completedBookings: completedBookings,
                activeBookings: activeBookings,
                planCollectionsAmount: totalPlanCollections,
                donationsAmount: totalDonations,
                totalExpenses: totalExpenses,
                expensesAmount: totalExpenses,
                netReserve: netReserve,
                coveredDistricts: allDistricts
            };
        }

        // ─── ASYNC REST API METHODS (LARAVEL INTEGRATION HOOKS) ─────────────
        async fetchMembers(params = {}) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.members, params);
                    const membersList = Array.isArray(res) ? res : (res.data || []);
                    if (membersList.length > 0) {
                        this.state.members = membersList;
                        this._saveState(this.state);
                    }
                    return membersList;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getMembers();
        }

        async createMember(memberData) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.post(global.YES_CARE_CONFIG.endpoints.members, memberData);
                    const newMember = res.data || res;
                    this.state.members.unshift(newMember);
                    this._saveState(this.state);
                    return newMember;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addMember(memberData);
        }

        async saveMemberUpdate(id, updates) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = `${global.YES_CARE_CONFIG.endpoints.members}/${id}`;
                    const res = await apiClient.put(endpoint, updates);
                    const updated = res.data || res;
                    const idx = this.state.members.findIndex(m => String(m.id) === String(id) || m.code === id);
                    if (idx !== -1) {
                        this.state.members[idx] = Object.assign({}, this.state.members[idx], updated);
                        this._saveState(this.state);
                    }
                    return updated;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.updateMember(id, updates);
        }

        async removeMember(id) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = `${global.YES_CARE_CONFIG.endpoints.members}/${id}`;
                    await apiClient.delete(endpoint);
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.deleteMember(id);
        }

        async saveMemberVitals(memberId, vitals) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = global.YES_CARE_CONFIG.endpoints.memberVitals.replace('{id}', memberId);
                    const res = await apiClient.post(endpoint, vitals);
                    const entry = res.data || res;
                    this.addMemberVitals(memberId, entry);
                    return entry;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addMemberVitals(memberId, vitals);
        }

        async fetchHealthWorkers(params = {}) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.healthWorkers, params);
                    const list = Array.isArray(res) ? res : (res.data || []);
                    if (list.length > 0) {
                        this.state.health_workers = list;
                        this._saveState(this.state);
                    }
                    return list;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getHealthWorkers();
        }

        async createHealthWorker(hwData) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.post(global.YES_CARE_CONFIG.endpoints.healthWorkers, hwData);
                    const newHW = res.data || res;
                    this.state.health_workers.unshift(newHW);
                    this._saveState(this.state);
                    return newHW;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addHealthWorker(hwData);
        }

        async saveHealthWorkerUpdate(id, updates) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = `${global.YES_CARE_CONFIG.endpoints.healthWorkers}/${id}`;
                    const res = await apiClient.put(endpoint, updates);
                    const updated = res.data || res;
                    const idx = this.state.health_workers.findIndex(h => String(h.id) === String(id) || h.code === id);
                    if (idx !== -1) {
                        this.state.health_workers[idx] = Object.assign({}, this.state.health_workers[idx], updated);
                        this._saveState(this.state);
                    }
                    return updated;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.updateHealthWorker(id, updates);
        }

        async fetchFieldWorkers(params = {}) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.fieldWorkers, params);
                    const list = Array.isArray(res) ? res : (res.data || []);
                    if (list.length > 0) {
                        this.state.field_workers = list;
                        this._saveState(this.state);
                    }
                    return list;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getFieldWorkers();
        }

        async createFieldWorker(fwData) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.post(global.YES_CARE_CONFIG.endpoints.fieldWorkers, fwData);
                    const newFW = res.data || res;
                    this.state.field_workers.unshift(newFW);
                    this._saveState(this.state);
                    return newFW;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addFieldWorker(fwData);
        }

        async saveFieldWorkerUpdate(id, updates) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = `${global.YES_CARE_CONFIG.endpoints.fieldWorkers}/${id}`;
                    const res = await apiClient.put(endpoint, updates);
                    const updated = res.data || res;
                    const idx = this.state.field_workers.findIndex(f => String(f.id) === String(id) || f.code === id);
                    if (idx !== -1) {
                        this.state.field_workers[idx] = Object.assign({}, this.state.field_workers[idx], updated);
                        this._saveState(this.state);
                    }
                    return updated;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.updateFieldWorker(id, updates);
        }

        async fetchBookings(params = {}) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.bookings, params);
                    const list = Array.isArray(res) ? res : (res.data || []);
                    if (list.length > 0) {
                        this.state.bookings = list;
                        this._saveState(this.state);
                    }
                    return list;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getBookings();
        }

        async createBooking(bookingData) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.post(global.YES_CARE_CONFIG.endpoints.bookings, bookingData);
                    const newBok = res.data || res;
                    this.state.bookings.unshift(newBok);
                    this._saveState(this.state);
                    return newBok;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addBooking(bookingData);
        }

        async saveBookingUpdate(id, updates) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const endpoint = `${global.YES_CARE_CONFIG.endpoints.bookings}/${id}`;
                    const res = await apiClient.put(endpoint, updates);
                    const updated = res.data || res;
                    const idx = this.state.bookings.findIndex(b => b.id === id);
                    if (idx !== -1) {
                        this.state.bookings[idx] = Object.assign({}, this.state.bookings[idx], updated);
                        this._saveState(this.state);
                    }
                    return updated;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.updateBooking(id, updates);
        }

        async fetchFinance(params = {}) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.finance, params);
                    const list = Array.isArray(res) ? res : (res.data || []);
                    if (list.length > 0) {
                        this.state.finance = list;
                        this._saveState(this.state);
                    }
                    return list;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getFinanceTransactions();
        }

        async createFinanceTransaction(txData) {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.post(global.YES_CARE_CONFIG.endpoints.finance, txData);
                    const newTx = res.data || res;
                    this.state.finance.unshift(newTx);
                    this._saveState(this.state);
                    return newTx;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.addFinanceTransaction(txData);
        }

        async fetchDashboardKPIs() {
            if (global.YES_CARE_CONFIG.mode === 'api' || global.YES_CARE_CONFIG.mode === 'auto') {
                try {
                    const res = await apiClient.get(global.YES_CARE_CONFIG.endpoints.kpis);
                    return res.data || res;
                } catch (err) {
                    if (global.YES_CARE_CONFIG.mode === 'api') throw err;
                }
            }
            return this.getDashboardKPIs();
        }
    }

    // Initialize global singleton
    global.YesCareStore = new YesCareStoreManager();

    // Listen for storage events across other browser tabs
    window.addEventListener('storage', (e) => {
        if (e.key === STORAGE_KEY) {
            global.YesCareStore.state = global.YesCareStore._loadState();
            window.dispatchEvent(new CustomEvent('yes-store-updated', { detail: global.YesCareStore.state }));
        }
    });

})(typeof window !== 'undefined' ? window : this);
