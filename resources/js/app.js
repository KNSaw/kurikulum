import './bootstrap';

const root = document.querySelector('[data-kurikulum-app]');

if (root) {
    const state = {
        token: localStorage.getItem('kurikulum_demo_token') || '',
        user: readStoredJson('kurikulum_demo_user'),
        items: [],
        search: '',
        status: '',
        editingId: null,
        loading: false,
        saving: false,
        deletingId: null,
        error: '',
        success: '',
    };

    const formState = {
        nama_kurikulum: '',
        no_sk_penetapan: '',
        status_kurikulum: 'Aktif',
    };

    const loginState = {
        email: '',
        password: '',
        loading: false,
        error: '',
    };

    window.axios.defaults.baseURL = root.dataset.apiBase || '/api';

    render();

    if (state.token) {
        hydrateSession();
    }

    root.addEventListener('submit', handleSubmit);
    root.addEventListener('click', handleClick);
    root.addEventListener('input', handleInput);
    root.addEventListener('change', handleChange);

    async function hydrateSession() {
        setNotice('', '');
        try {
            const { data } = await apiRequest({
                method: 'get',
                url: '/me',
            });

            state.user = data.user;
            persistSession();

            if (state.user?.role === 'waka') {
                await loadKurikulum();
            } else {
                setNotice('error', 'Halaman ini hanya dapat diakses oleh role waka.');
            }
        } catch (error) {
            clearSession();
            setNotice('error', getErrorMessage(error, 'Sesi login tidak valid. Silakan login ulang.'));
        }

        render();
    }

    async function loadKurikulum() {
        if (!state.token || state.user?.role !== 'waka') {
            return;
        }

        state.loading = true;
        state.error = '';
        render();

        try {
            const { data } = await apiRequest({
                method: 'get',
                url: '/kurikulum',
                params: {
                    search: state.search,
                    status: state.status,
                },
            });

            state.items = Array.isArray(data.data) ? data.data : [];
        } catch (error) {
            state.error = getErrorMessage(error, 'Data kurikulum gagal dimuat.');
        } finally {
            state.loading = false;
            render();
        }
    }

    async function login() {
        loginState.loading = true;
        loginState.error = '';
        render();

        try {
            const { data } = await window.axios.post('/api/login', {
                email: loginState.email.trim(),
                password: loginState.password,
            });

            state.token = data.token;
            state.user = data.user;
            persistSession();

            if (state.user?.role !== 'waka') {
                clearSession();
                loginState.error = 'Akun berhasil login, tetapi role-nya bukan waka.';
                return;
            }

            loginState.email = '';
            loginState.password = '';
            state.success = 'Login berhasil. Selamat datang di panel Waka Kurikulum.';
            await loadKurikulum();
        } catch (error) {
            loginState.error = getErrorMessage(error, 'Login gagal.');
        } finally {
            loginState.loading = false;
            render();
        }
    }

    async function saveKurikulum() {
        state.saving = true;
        state.error = '';
        state.success = '';
        render();

        try {
            const payload = {
                nama_kurikulum: formState.nama_kurikulum.trim(),
                no_sk_penetapan: formState.no_sk_penetapan.trim(),
                status_kurikulum: formState.status_kurikulum,
            };

            const isEditing = state.editingId !== null;
            const response = await apiRequest({
                method: isEditing ? 'put' : 'post',
                url: isEditing ? `/kurikulum/${state.editingId}` : '/kurikulum',
                data: payload,
            });

            resetForm();
            state.success = response.data.message || (isEditing ? 'Kurikulum berhasil diperbarui.' : 'Kurikulum berhasil ditambahkan.');
            await loadKurikulum();
        } catch (error) {
            state.error = getErrorMessage(error, 'Data kurikulum gagal disimpan.');
        } finally {
            state.saving = false;
            render();
        }
    }

    async function deleteKurikulum(id) {
        state.deletingId = id;
        state.error = '';
        state.success = '';
        render();

        try {
            const response = await apiRequest({
                method: 'delete',
                url: `/kurikulum/${id}`,
            });

            state.success = response.data.message || 'Kurikulum berhasil dihapus.';

            if (state.editingId === id) {
                resetForm();
            }

            await loadKurikulum();
        } catch (error) {
            state.error = getErrorMessage(error, 'Kurikulum gagal dihapus.');
        } finally {
            state.deletingId = null;
            render();
        }
    }

    async function exportKurikulum() {
        state.error = '';
        state.success = '';
        render();

        try {
            const response = await window.axios.get('/api/kurikulum/export', {
                headers: {
                    Authorization: `Bearer ${state.token}`,
                    Accept: 'application/octet-stream',
                },
                responseType: 'blob',
            });

            const blob = new Blob([response.data], { type: response.headers['content-type'] || 'application/vnd.ms-excel' });
            const downloadUrl = window.URL.createObjectURL(blob);
            const anchor = document.createElement('a');
            const disposition = response.headers['content-disposition'] || '';
            const filenameMatch = disposition.match(/filename="?([^"]+)"?/i);

            anchor.href = downloadUrl;
            anchor.download = filenameMatch?.[1] || 'kurikulum-aktif.xls';
            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();
            window.URL.revokeObjectURL(downloadUrl);

            state.success = 'Export Excel berhasil diunduh.';
        } catch (error) {
            state.error = getErrorMessage(error, 'Export kurikulum gagal.');
        } finally {
            render();
        }
    }

    function startEdit(id) {
        const item = state.items.find((entry) => entry.id === id);

        if (!item) {
            return;
        }

        state.editingId = item.id;
        formState.nama_kurikulum = item.nama || '';
        formState.no_sk_penetapan = item.no_sk || '';
        formState.status_kurikulum = item.status || 'Aktif';
        state.success = '';
        state.error = '';
        render();
    }

    function resetForm() {
        state.editingId = null;
        formState.nama_kurikulum = '';
        formState.no_sk_penetapan = '';
        formState.status_kurikulum = 'Aktif';
    }

    function logout() {
        clearSession();
        resetForm();
        state.items = [];
        state.search = '';
        state.status = '';
        state.error = '';
        state.success = 'Sesi frontend dibersihkan.';
        render();
    }

    function persistSession() {
        localStorage.setItem('kurikulum_demo_token', state.token);
        localStorage.setItem('kurikulum_demo_user', JSON.stringify(state.user));
    }

    function clearSession() {
        state.token = '';
        state.user = null;
        localStorage.removeItem('kurikulum_demo_token');
        localStorage.removeItem('kurikulum_demo_user');
    }

    function setNotice(type, message) {
        state.error = type === 'error' ? message : '';
        state.success = type === 'success' ? message : '';
    }

    function readStoredJson(key) {
        try {
            const raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    }

    async function apiRequest(config) {
        return window.axios({
            ...config,
            headers: {
                ...(config.headers || {}),
                Authorization: `Bearer ${state.token}`,
            },
        });
    }

    function getErrorMessage(error, fallback) {
        const apiMessage = error?.response?.data?.message;
        const errors = error?.response?.data?.errors;

        if (errors && typeof errors === 'object') {
            const messages = Object.values(errors).flat().filter(Boolean);
            if (messages.length) {
                return messages.join(' ');
            }
        }

        return apiMessage || fallback;
    }

    function handleSubmit(event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.matches('[data-login-form]')) {
            event.preventDefault();
            login();
        }

        if (form.matches('[data-kurikulum-form]')) {
            event.preventDefault();
            saveKurikulum();
        }
    }

    function handleClick(event) {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        const actionTarget = target.closest('[data-action]');
        if (!(actionTarget instanceof HTMLElement)) {
            return;
        }

        const action = actionTarget.dataset.action;
        const id = Number(actionTarget.dataset.id);

        if (action === 'search') {
            loadKurikulum();
        }

        if (action === 'reset-filter') {
            state.search = '';
            state.status = '';
            render();
            loadKurikulum();
        }

        if (action === 'cancel-form') {
            resetForm();
            render();
        }

        if (action === 'edit') {
            startEdit(id);
        }

        if (action === 'delete') {
            const approved = window.confirm('Yakin ingin menghapus kurikulum ini? Data akan di-soft delete.');
            if (approved) {
                deleteKurikulum(id);
            }
        }

        if (action === 'export') {
            exportKurikulum();
        }

        if (action === 'logout') {
            logout();
        }
    }

    function handleInput(event) {
        const target = event.target;
        if (!(target instanceof HTMLInputElement)) {
            return;
        }

        const field = target.name;

        if (field in formState) {
            formState[field] = target.value;
        }

        if (field === 'search') {
            state.search = target.value;
        }

        if (field === 'email') {
            loginState.email = target.value;
        }

        if (field === 'password') {
            loginState.password = target.value;
        }
    }

    function handleChange(event) {
        const target = event.target;
        if (!(target instanceof HTMLSelectElement)) {
            return;
        }

        const field = target.name;

        if (field in formState) {
            formState[field] = target.value;
        }

        if (field === 'status_filter') {
            state.status = target.value;
        }
    }

    function render() {
        const isLoggedIn = Boolean(state.token && state.user);
        const isWaka = state.user?.role === 'waka';
        const canAccess = isLoggedIn && isWaka;

        root.innerHTML = `
            <div class="waka-shell">
                <aside class="waka-sidebar">
                    <div>
                        <div class="waka-brand">
                            <span class="waka-brand__eyebrow">Portal Akademik</span>
                            <h1>Waka Kurikulum</h1>
                            <p>Panel pengelolaan kurikulum yang langsung terhubung ke backend Laravel.</p>
                        </div>

                        <nav class="waka-nav" aria-label="Sidebar">
                            ${renderNavItem('Dashboard', 'Ringkasan halaman Waka.', false)}
                            ${renderNavItem('Program Keahlian', 'Master program keahlian.', false)}
                            ${renderNavItem('Konsentrasi', 'Master konsentrasi keahlian.', false)}
                            ${isWaka ? renderNavItem('Kurikulum', 'Kelola data kurikulum.', true) : ''}
                        </nav>
                    </div>

                    <div class="waka-sidebar__foot">
                        <div class="waka-user-card">
                            <span class="waka-user-card__label">Role aktif</span>
                            <strong>${escapeHtml(state.user?.role || 'guest')}</strong>
                            <span>${escapeHtml(state.user?.nama || 'Belum login')}</span>
                        </div>
                        ${isLoggedIn ? '<button type="button" class="waka-ghost-button" data-action="logout">Bersihkan sesi</button>' : ''}
                    </div>
                </aside>

                <main class="waka-main">
                    <section class="waka-hero">
                        <div>
                            <span class="waka-kicker">Frontend Kurikulum</span>
                            <h2>Mengelola data kurikulum untuk role waka</h2>
                            <p>Halaman ini menyediakan daftar, pencarian, filter status, tambah, ubah, soft delete, dan export Excel.</p>
                        </div>
                        <div class="waka-hero__badge">
                            <span>Status akses</span>
                            <strong>${canAccess ? 'Siap digunakan' : 'Perlu login waka'}</strong>
                        </div>
                    </section>

                    ${state.error ? `<div class="waka-alert waka-alert--error">${escapeHtml(state.error)}</div>` : ''}
                    ${state.success ? `<div class="waka-alert waka-alert--success">${escapeHtml(state.success)}</div>` : ''}

                    ${!isLoggedIn ? renderLoginCard() : ''}
                    ${isLoggedIn && !isWaka ? renderForbiddenCard() : ''}
                    ${canAccess ? renderDashboard() : ''}
                </main>
            </div>
        `;
    }

    function renderNavItem(label, description, isActive) {
        return `
            <div class="waka-nav__item ${isActive ? 'is-active' : ''}">
                <span>${escapeHtml(label)}</span>
                <small>${escapeHtml(description)}</small>
            </div>
        `;
    }

    function renderLoginCard() {
        return `
            <section class="waka-panel">
                <div class="waka-panel__header">
                    <div>
                        <h3>Login Role Waka</h3>
                        <p>Gunakan akun karyawan dengan role waka agar sidebar dan fitur kurikulum aktif.</p>
                    </div>
                </div>

                <form class="waka-form waka-form--login" data-login-form>
                    <label>
                        <span>Email karyawan</span>
                        <input type="email" name="email" placeholder="waka@sekolah.sch.id" value="${escapeHtml(loginState.email)}" required>
                    </label>
                    <label>
                        <span>Password</span>
                        <input type="password" name="password" placeholder="Masukkan password" value="${escapeHtml(loginState.password)}" required>
                    </label>
                    <button type="submit" class="waka-primary-button" ${loginState.loading ? 'disabled' : ''}>
                        ${loginState.loading ? 'Memproses login...' : 'Masuk ke panel'}
                    </button>
                    ${loginState.error ? `<p class="waka-inline-error">${escapeHtml(loginState.error)}</p>` : ''}
                </form>
            </section>
        `;
    }

    function renderForbiddenCard() {
        return `
            <section class="waka-panel">
                <div class="waka-empty">
                    <h3>Role saat ini tidak memiliki akses</h3>
                    <p>Halaman kurikulum hanya ditampilkan untuk role waka, jadi item sidebar dan data tidak akan dimunculkan untuk role lain.</p>
                </div>
            </section>
        `;
    }

    function renderDashboard() {
        return `
            <section class="waka-grid">
                <article class="waka-panel">
                    <div class="waka-panel__header">
                        <div>
                            <h3>Form kurikulum</h3>
                            <p>${state.editingId ? 'Mode edit kurikulum aktif.' : 'Tambahkan kurikulum baru ke sistem.'}</p>
                        </div>
                    </div>
                    <form class="waka-form" data-kurikulum-form>
                        <label>
                            <span>Nama kurikulum</span>
                            <input type="text" name="nama_kurikulum" maxlength="100" value="${escapeHtml(formState.nama_kurikulum)}" required>
                        </label>
                        <label>
                            <span>Nomor SK penetapan</span>
                            <input type="text" name="no_sk_penetapan" maxlength="100" value="${escapeHtml(formState.no_sk_penetapan)}" required>
                        </label>
                        <label>
                            <span>Status kurikulum</span>
                            <select name="status_kurikulum">
                                <option value="Aktif" ${formState.status_kurikulum === 'Aktif' ? 'selected' : ''}>Aktif</option>
                                <option value="Non-aktif" ${formState.status_kurikulum === 'Non-aktif' ? 'selected' : ''}>Non-aktif</option>
                            </select>
                        </label>
                        <div class="waka-form__actions">
                            <button type="submit" class="waka-primary-button" ${state.saving ? 'disabled' : ''}>
                                ${state.saving ? 'Menyimpan...' : state.editingId ? 'Simpan perubahan' : 'Tambah kurikulum'}
                            </button>
                            <button type="button" class="waka-secondary-button" data-action="cancel-form">
                                Reset form
                            </button>
                        </div>
                    </form>
                </article>

                <article class="waka-panel waka-panel--wide">
                    <div class="waka-panel__header">
                        <div>
                            <h3>Daftar kurikulum</h3>
                            <p>Urutan data mengikuti backend: status aktif lebih dulu lalu nama kurikulum.</p>
                        </div>
                        <button type="button" class="waka-secondary-button" data-action="export">Unduh Excel</button>
                    </div>

                    <div class="waka-toolbar">
                        <label class="waka-toolbar__search">
                            <span>Cari nama kurikulum</span>
                            <input type="text" name="search" placeholder="Contoh: Kurikulum Merdeka" value="${escapeHtml(state.search)}">
                        </label>
                        <label>
                            <span>Status</span>
                            <select name="status_filter">
                                <option value="" ${state.status === '' ? 'selected' : ''}>Semua status</option>
                                <option value="Aktif" ${state.status === 'Aktif' ? 'selected' : ''}>Aktif</option>
                                <option value="Non-aktif" ${state.status === 'Non-aktif' ? 'selected' : ''}>Non-aktif</option>
                            </select>
                        </label>
                        <div class="waka-toolbar__actions">
                            <button type="button" class="waka-primary-button" data-action="search">Terapkan</button>
                            <button type="button" class="waka-ghost-button" data-action="reset-filter">Bersihkan</button>
                        </div>
                    </div>

                    ${state.loading ? '<div class="waka-loading">Memuat data kurikulum...</div>' : renderTable()}
                </article>
            </section>
        `;
    }

    function renderTable() {
        if (!state.items.length) {
            return `
                <div class="waka-empty">
                    <h3>Belum ada data yang tampil</h3>
                    <p>Coba ubah filter pencarian atau tambahkan kurikulum baru dari form di sebelah kiri.</p>
                </div>
            `;
        }

        return `
            <div class="waka-table-wrap">
                <table class="waka-table">
                    <thead>
                        <tr>
                            <th>Nama Kurikulum</th>
                            <th>No SK</th>
                            <th>Status</th>
                            <th>Jumlah Mapel</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${state.items.map((item) => `
                            <tr>
                                <td>
                                    <strong>${escapeHtml(item.nama)}</strong>
                                </td>
                                <td>${escapeHtml(item.no_sk)}</td>
                                <td>
                                    <span class="waka-status waka-status--${item.status === 'Aktif' ? 'active' : 'inactive'}">
                                        ${escapeHtml(item.status)}
                                    </span>
                                </td>
                                <td>${escapeHtml(String(item.mapel_count ?? 0))}</td>
                                <td>
                                    <div class="waka-row-actions">
                                        <button type="button" class="waka-ghost-button" data-action="edit" data-id="${item.id}">Edit</button>
                                        <button type="button" class="waka-danger-button" data-action="delete" data-id="${item.id}" ${state.deletingId === item.id ? 'disabled' : ''}>
                                            ${state.deletingId === item.id ? 'Menghapus...' : 'Hapus'}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }
}
