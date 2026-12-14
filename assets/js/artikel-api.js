// assets/js/artikel-api.js - Fetch API artikel (Praktikum 12)
const API_URL = '/Lab10Web/api/artikel.php';

function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';            // loading state

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {                   // empty state
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item  = document.createElement('article');
            const judul = document.createElement('h3');
            const isi   = document.createElement('p');
            const hapus = document.createElement('button');

            judul.textContent = artikel.judul;            // textContent => aman dari XSS
            isi.textContent   = artikel.isi;
            hapus.type = 'button';
            hapus.textContent = 'Hapus';
            hapus.addEventListener('click', () => hapusArtikel(artikel.id));

            item.append(judul, isi, hapus);
            container.appendChild(item);
        });
    } catch (error) {                                     // error state
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function hapusArtikel(id) {
    if (!window.confirm('Hapus artikel ini?')) return;
    const pesan = document.getElementById('pesan-api');
    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-Token': csrfToken() }
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

function initForm() {
    const form = document.getElementById('form-artikel');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        const pesan = document.getElementById('pesan-api');
        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken()
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }
            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();
    initForm();
});
