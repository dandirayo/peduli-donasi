const foundations = [
  {
    id: 1,
    name: 'Yayasan Tradisi Gim Rakyat',
    city: 'Bekasi',
    description:
      'Bergerak melestarikan budaya daerah agar anak-anak sekolah dapat mengenal dan memainkan permainan tradisional Indonesia.',
    purpose: 'Membantu anak-anak yatim dan kegiatan edukasi budaya.',
    categories: ['Alat Tulis', 'Pakaian'],
    logo: 'assets/logo/1 Yayasan Tradisi Gim Rakyat.PNG',
  },
  {
    id: 2,
    name: 'Yayasan Rahmatan Lil-Alamin',
    city: 'Jakarta Timur',
    description:
      'Fokus pada pendampingan anak yatim, kaum dhuafa, dan penyaluran bantuan kebutuhan harian serta pendidikan.',
    purpose: 'Membantu anak-anak yatim di wilayah Jakarta Timur.',
    categories: ['Makanan', 'Pakaian', 'Alat Tulis'],
    logo: 'assets/logo/2 Yayasan Rahmatan.png',
  },
  {
    id: 3,
    name: 'Yayasan Karya Anak Bangsa',
    city: 'Jakarta Pusat',
    description:
      'Mengembangkan kapasitas anak-anak dan remaja melalui program pendidikan, pelatihan, dan penyediaan sarana belajar.',
    purpose: 'Mendukung kapasitas belajar anak-anak di sekolah.',
    categories: ['Alat Tulis', 'Buku & Edukasi'],
    logo: 'assets/logo/3 Yayasan Karya Anak Bangsa.png',
  },
  {
    id: 4,
    name: 'Yayasan Sayangi Tunas Cilik',
    city: 'Jakarta Selatan',
    description:
      'Meningkatkan kualitas hidup anak-anak yang membutuhkan melalui dukungan pendidikan, kesehatan, dan pemenuhan gizi.',
    purpose: 'Meningkatkan kualitas hidup anak-anak yang membutuhkan.',
    categories: ['Makanan', 'Pakaian', 'Buku & Edukasi'],
    logo: 'assets/logo/4 Yayasan Sayangi Tunas Cilik.jpg',
  },
  {
    id: 5,
    name: 'Yayasan Masyarakat Ekonomi Syariah',
    city: 'Jakarta Selatan',
    description:
      'Fokus pada pengembangan masyarakat melalui pendidikan dan pemberdayaan ekonomi sosial berbasis syariah.',
    purpose: 'Pemberdayaan masyarakat dan pendidikan berbasis syariah.',
    categories: ['Makanan', 'Buku & Edukasi'],
    logo: 'assets/logo/5 Yayasan Masyarakat Ekonomi Syariah.jpg',
  },
  {
    id: 6,
    name: 'Yayasan Bina Bakti',
    city: 'Jakarta Selatan',
    description:
      'Membantu pendidikan dan peningkatan kualitas hidup anak-anak melalui program bantuan perlengkapan sekolah dan kebutuhan dasar.',
    purpose: 'Membantu pendidikan dan kualitas hidup anak-anak.',
    categories: ['Pakaian', 'Alat Tulis', 'Buku & Edukasi'],
    logo: 'assets/logo/6 Yayasan Bina Bakti.png',
  },
];

let activeCategory = 'Semua';
let searchTerm = '';

const gridEl = document.getElementById('foundation-grid');
const filterBtns = document.querySelectorAll('.pill-btn');
const searchInput = document.getElementById('foundation-search');
const navbarEl = document.getElementById('site-navbar');
const navToggleBtn = document.getElementById('nav-toggle');

const modalBackdrop = document.getElementById('donation-modal');
const modalCloseBtn = document.getElementById('modal-close');
const modalFoundationSelect = document.getElementById('sim-foundation');
const donationForm = document.getElementById('donation-sim-form');
const simResultEl = document.getElementById('sim-result');

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

function renderFoundations() {
  const filtered = foundations.filter((item) => {
    const matchCategory =
      activeCategory === 'Semua' || item.categories.includes(activeCategory);
    const q = searchTerm.trim().toLowerCase();
    const matchSearch =
      !q ||
      item.name.toLowerCase().includes(q) ||
      item.city.toLowerCase().includes(q) ||
      item.description.toLowerCase().includes(q);
    return matchCategory && matchSearch;
  });

  if (filtered.length === 0) {
    gridEl.innerHTML =
      '<div class="empty-state">Tidak ada yayasan yang cocok dengan filter saat ini.</div>';
    return;
  }

  gridEl.innerHTML = filtered
    .map(
      (item) => `
      <article class="pd-card foundation-card">
        <div class="foundation-card__media">
          <img
            src="${encodeURI(item.logo)}"
            alt="Logo ${escapeHtml(item.name)}"
            loading="lazy"
            onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-weight:800;color:#0C5F3E;text-align:center;&quot;>${escapeHtml(item.name)}</span>';"
          />
        </div>
        <div class="foundation-card__body">
          <span class="foundation-card__city"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> ${escapeHtml(item.city)}</span>
          <h3>${escapeHtml(item.name)}</h3>
          <p>${escapeHtml(item.description)}</p>
          <div class="tag-row">
            ${item.categories
              .map((cat) => `<span class="tag">${escapeHtml(cat)}</span>`)
              .join('')}
          </div>
          <button type="button" class="btn btn-primary btn-full" data-donate-id="${item.id}">
            Simulasi Donasi
          </button>
        </div>
      </article>
    `
    )
    .join('');
}

function populateFoundationSelect() {
  modalFoundationSelect.innerHTML = foundations
    .map(
      (f) =>
        `<option value="${f.id}">${escapeHtml(f.name)} (${escapeHtml(f.city)})</option>`
    )
    .join('');
}

function openModal(foundationId) {
  if (foundationId) {
    modalFoundationSelect.value = String(foundationId);
  }
  simResultEl.hidden = true;
  modalBackdrop.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  modalBackdrop.classList.remove('open');
  document.body.style.overflow = '';
}

filterBtns.forEach((btn) => {
  btn.addEventListener('click', () => {
    filterBtns.forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    activeCategory = btn.dataset.category || 'Semua';
    renderFoundations();
  });
});

searchInput.addEventListener('input', (e) => {
  searchTerm = e.target.value;
  renderFoundations();
});

gridEl.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-donate-id]');
  if (btn) {
    openModal(btn.dataset.donateId);
  }
});

document.querySelectorAll('[data-open-sim]').forEach((btn) => {
  btn.addEventListener('click', () => openModal());
});

modalCloseBtn.addEventListener('click', closeModal);
modalBackdrop.addEventListener('click', (e) => {
  if (e.target === modalBackdrop) closeModal();
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && modalBackdrop.classList.contains('open')) {
    closeModal();
  }
});

donationForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const selectedId = Number(modalFoundationSelect.value);
  const foundation = foundations.find((f) => f.id === selectedId) || foundations[0];
  const itemName = document.getElementById('sim-item').value.trim();
  const category = document.getElementById('sim-category').value;
  const qty = document.getElementById('sim-qty').value;
  const code = `PD-${new Date().getFullYear()}-${String(Math.floor(1000 + Math.random() * 9000))}`;

  simResultEl.innerHTML = `
    <strong>Simulasi Pengajuan Berhasil (${code})</strong>
    <p style="margin:6px 0 0;font-size:0.9rem;color:#0F172A;">
      ${escapeHtml(qty)} unit <strong>${escapeHtml(itemName)}</strong> (${escapeHtml(category)}) ditujukan ke <strong>${escapeHtml(foundation.name)}</strong>.
    </p>
    <ul class="timeline">
      <li><i class="fa-solid fa-circle-check" style="color:#168C5B;"></i> 1. Pengajuan donasi tercatat</li>
      <li><i class="fa-solid fa-clock" style="color:#0C5F3E;"></i> 2. Menunggu verifikasi yayasan</li>
      <li><i class="fa-regular fa-circle" style="color:#64748B;"></i> 3. Input nomor resi pengiriman</li>
      <li><i class="fa-regular fa-circle" style="color:#64748B;"></i> 4. Barang diterima oleh yayasan</li>
    </ul>
    <p style="margin:10px 0 0;font-size:0.8rem;color:#475569;">
      *Ini adalah simulasi statis di GitHub Pages. Data tidak dikirim ke server.
    </p>
  `;
  simResultEl.hidden = false;
});

if (navToggleBtn) {
  navToggleBtn.addEventListener('click', () => {
    navbarEl.classList.toggle('open');
  });
}

populateFoundationSelect();
renderFoundations();
