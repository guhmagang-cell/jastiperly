<div class="navbar-header shadow-sm py-2 px-3 position-sticky top-0 start-0 end-0 d-flex align-items-center">
    <div class="row w-100 align-items-center justify-content-between">
        <!-- Logo & Sidebar -->
        <div class="col-auto d-flex align-items-center gap-3">
            <!-- Sidebar Toggle -->
            <button type="button" class="sidebar-toggle btn btn-light border-0 p-2 rounded-circle shadow-sm hover-lift">
                <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
                <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
            </button>
            <!-- Mobile Sidebar Toggle -->
            <button type="button" class="sidebar-mobile-toggle btn btn-light border-0 p-2 rounded-circle shadow-sm hover-lift d-md-none">
                <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
            </button>
        </div>

        <!-- Search -->
        <div class="col d-none d-md-block">
            <form class="navbar-search position-relative">
                <input type="text" name="search" placeholder="Search..." class="form-control ps-5 rounded-pill shadow-sm border-0">
                <iconify-icon icon="ion:search-outline" class="position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></iconify-icon>
            </form>
        </div>

        <!-- Right Side -->
        <div class="col-auto">
            <div class="d-flex flex-wrap align-items-center gap-4 pe-2">

                <!-- Nama user login -->
                @auth
                    <span class="fw-semibold text-dark d-none d-sm-inline">
                        {{ Auth::user()->name }}
                    </span>
                @endauth

                <!-- Dark/Light Mode Toggle -->
                <button type="button" data-theme-toggle 
                    class="btn btn-light border-0 p-2 rounded-circle shadow-sm d-flex justify-content-center align-items-center hover-lift">
                    <iconify-icon icon="mdi:theme-light-dark" class="text-xl"></iconify-icon>
                </button>

                <!-- Language Dropdown -->
                <div class="dropdown d-none d-sm-inline-block">
                    <button id="lang-btn" class="btn btn-light border-0 p-1 rounded-circle shadow-sm d-flex justify-content-center align-items-center hover-lift"
                        type="button" data-bs-toggle="dropdown">
                        <img id="lang-flag" src="https://flagcdn.com/id.svg" alt="flag" class="rounded-circle" width="36" height="36">
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-3 rounded-3 border-0" style="min-width:280px;">
                        <div class="mb-3 text-center border-bottom pb-3">
                            <h6 class="fw-semibold text-primary mb-0">🌐 Choose Your Language</h6>
                        </div>
                        <div class="max-h-300-px overflow-y-auto scroll-sm pe-1" id="language-selector">
                            
                            <!-- Indonesia (paling atas) -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="indonesia">
                                    <img src="https://flagcdn.com/id.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">Indonesia</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="indonesia" data-lang="id" data-flag="id" checked>
                            </div>

                            <!-- English -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="english">
                                    <img src="https://flagcdn.com/us.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">English</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="english" data-lang="en" data-flag="us">
                            </div>

                            <!-- Spanish -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="spanish">
                                    <img src="https://flagcdn.com/es.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">Español</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="spanish" data-lang="es" data-flag="es">
                            </div>

                            <!-- Arabic -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="arabic">
                                    <img src="https://flagcdn.com/sa.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">العربية</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="arabic" data-lang="ar" data-flag="sa">
                            </div>

                            <!-- Chinese (Mandarin) -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="chinese">
                                    <img src="https://flagcdn.com/cn.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">中文</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="chinese" data-lang="zh-CN" data-flag="cn">
                            </div>

                            <!-- Hindi -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="hindi">
                                    <img src="https://flagcdn.com/in.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">हिन्दी</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="hindi" data-lang="hi" data-flag="in">
                            </div>

                            <!-- Japanese -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="japanese">
                                    <img src="https://flagcdn.com/jp.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">日本語</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="japanese" data-lang="ja" data-flag="jp">
                            </div>

                            <!-- Korean -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="korean">
                                    <img src="https://flagcdn.com/kr.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">한국어</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="korean" data-lang="ko" data-flag="kr">
                            </div>

                            <!-- French -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="french">
                                    <img src="https://flagcdn.com/fr.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">Français</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="french" data-lang="fr" data-flag="fr">
                            </div>

                            <!-- German -->
                            <div class="form-check d-flex align-items-center justify-content-between mb-3 p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="german">
                                    <img src="https://flagcdn.com/de.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">Deutsch</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="german" data-lang="de" data-flag="de">
                            </div>

                            <!-- Russian -->
                            <div class="form-check d-flex align-items-center justify-content-between p-2 rounded hover-bg">
                                <label class="form-check-label d-flex align-items-center gap-3" for="russian">
                                    <img src="https://flagcdn.com/ru.svg" class="rounded-circle" width="28" height="28">
                                    <span class="fw-medium">Русский</span>
                                </label>
                                <input class="form-check-input" type="radio" name="lang" id="russian" data-lang="ru" data-flag="ru">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn border-0 p-0 position-relative hover-lift" type="button" data-bs-toggle="dropdown">
                        <img src="{{ asset('storage/' . (Auth::user()->detail->account_image ?? 'default.png')) }}" 
                             alt="image" 
                             class="rounded-circle object-fit-cover shadow-sm" width="42" height="42" style="aspect-ratio: 1/1; object-fit: cover;">
                        <span class="position-absolute bottom-0 end-0 bg-success border-2 border-white rounded-circle" style="width: 14px; height: 14px;"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg rounded-3 p-0 overflow-hidden border-0" style="min-width: 240px; margin-top: 0.5rem;">
                        <div class="bg-primary text-white py-3 px-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white bg-opacity-20 rounded-circle p-2">
                                    <iconify-icon icon="mdi:shield-account" class="text-white text-xl"></iconify-icon>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ Auth::user()->name }}</h6>
                                    <small class="opacity-75">Super Admin</small>
                                </div>
                            </div>
                        </div>
                        <div class="py-1">
                            <a href="{{ route('finance.pengaturan.index') }}" class="dropdown-item py-2 px-3 d-flex align-items-center gap-3 text-decoration-none border-0">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="ri-user-line text-primary text-lg"></i>
                                </div>
                                <div>
                                    <div class="fw-medium">Profile</div>
                                    <small class="text-muted">View your profile</small>
                                </div>
                            </a>
                            <div class="dropdown-divider my-1"></div>
                            <form action="{{ route('logout') }}" method="POST" id="logout-form" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 px-3 d-flex align-items-center gap-3 text-danger text-decoration-none w-100 text-start border-0">
                                    <div class="bg-danger bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <iconify-icon icon="lucide:power" class="text-danger text-lg"></iconify-icon>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Log Out</div>
                                        <small class="text-muted">End your session</small>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div><!-- End Profile -->
            </div>
        </div>
    </div>
</div>

<!-- Google Translate Hidden -->
<div id="google_translate_element" style="display:none;"></div>
<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({ pageLanguage: 'id' }, 'google_translate_element');
}
function translateToCode(code) {
    const start = Date.now();
    const timer = setInterval(() => {
        const combo = document.querySelector('select.goog-te-combo');
        if (combo) {
            combo.value = code;
            combo.dispatchEvent(new Event('change'));
            clearInterval(timer);
        }
        if (Date.now() - start > 10000) clearInterval(timer);
    }, 300);
}
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('#language-selector input[name="lang"]');
    const flagImg = document.getElementById('lang-flag');
    inputs.forEach(i => {
        i.addEventListener('change', () => {
            const code = i.getAttribute('data-lang');
            const flag = i.getAttribute('data-flag');
            translateToCode(code);
            flagImg.src = `https://flagcdn.com/${flag}.svg`;
        });
    });
    
    // Set default ke Bahasa Indonesia saat pertama kali dibuka
    const defaultLang = 'id';
    const defaultFlag = 'id';
    flagImg.src = `https://flagcdn.com/${defaultFlag}.svg`;
    
    // Cek radio button Indonesia dan set sebagai checked
    const indonesiaRadio = document.getElementById('indonesia');
    if (indonesiaRadio) {
        indonesiaRadio.checked = true;
    }
    
    // Terapkan bahasa Indonesia setelah halaman dimuat
    setTimeout(() => translateToCode(defaultLang), 800);
});
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- ====== Style tambahan ====== -->
<style>
/* PERBAIKAN: Tingkatkan spesifisitas CSS untuk menghindari override */
body .navbar-header { 
  z-index: 1050 !important; 
  background: linear-gradient(90deg, #f1f5f9 0%, #e2e8f0 100%) !important;
  min-height: 64px;
  border-bottom: 2px solid rgba(30, 41, 59, 0.15);
  position: sticky !important;
  top: 0;
  left: 0;
  right: 0;
  will-change: transform;
  transform: translateZ(0);
  backface-visibility: hidden;
  perspective: 1000px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  border-radius: 0 0 12px 12px;
  backdrop-filter: blur(10px);
}

/* Mode Gelap untuk Navbar */
body[data-theme="dark"] .navbar-header { 
  background: linear-gradient(90deg, #334155 0%, #1e293b 100%) !important;
  border-bottom: 2px solid rgba(255,255,255,0.1) !important;
}

body[data-theme="dark"] .navbar-header .fw-semibold {
  color: #e2e8f0 !important;
}

body[data-theme="dark"] .navbar-search input { 
  background-color: #1e293b !important;
  color: #e2e8f0 !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
}

body[data-theme="dark"] .navbar-search input:focus { 
  box-shadow: 0 0 0 .2rem rgba(14,165,233,.25) !important;
  border-color: #0ea5e9 !important;
}

body[data-theme="dark"] .navbar-search iconify-icon {
  color: #94a3b8 !important;
}

body[data-theme="dark"] .navbar-header .btn {
  background-color: #1e293b !important;
  color: #e2e8f0 !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
}

body[data-theme="dark"] .navbar-header .btn:hover {
  background-color: #334155 !important;
}

body .navbar-search input { 
  font-size: .95rem; 
  transition: all 0.3s ease; 
  height: 40px;
  background-color: #fff;
  border: 1px solid #e2e8f0;
}
body .navbar-search input:focus { 
  box-shadow: 0 0 0 .2rem rgba(13,110,253,.25);
  background-color: #fff;
  border-color: #0d6efd;
}
body .dropdown-menu { 
  animation: fadeIn 0.25s ease-in-out; 
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
  border-radius: 12px;
  overflow: hidden;
}
@keyframes fadeIn { 
  from {opacity:0; transform: translateY(8px);} 
  to {opacity:1; transform:translateY(0);} 
}
body .scroll-sm::-webkit-scrollbar { 
  width: 6px; 
}
body .scroll-sm::-webkit-scrollbar-thumb { 
  background-color: #ccc; 
  border-radius: 4px; 
}
body .form-check:hover { 
  background: #f8f9fa; 
  border-radius: 6px; 
}
body .form-check-input:checked { 
  accent-color: #0d6efd; 
}
body .hover-lift {
  transition: all 0.2s ease;
}
body .hover-lift:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
body .hover-bg {
  transition: background-color 0.2s ease;
}
body .hover-bg:hover {
  background-color: rgba(13, 110, 253, 0.05);
}
body .dropdown-item {
  transition: all 0.2s ease;
}
body .dropdown-item:hover {
  background-color: rgba(13, 110, 253, 0.05);
  padding-left: 1rem;
}
body .dropdown-item:focus {
  background-color: rgba(13, 110, 253, 0.1);
}
body .dropdown-divider {
  border-top: 1px solid rgba(0, 0, 0, 0.08);
}
/* Style untuk language dropdown */
body #language-selector .form-check {
    border-radius: 50px;
    padding: 8px 12px;
    transition: all 0.2s ease;
}

body #language-selector .form-check:hover {
    background-color: rgba(13, 110, 253, 0.05);
    transform: scale(1.02);
}

body #language-selector .form-check-input {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid #0d6efd;
    margin-top: 2px;
}

body #language-selector .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

body #language-selector .form-check-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    width: 100%;
}

body #language-selector .form-check-label img {
    border: 2px solid #f0f0f0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

body #language-selector .form-check-label span {
    font-weight: 500;
    color: #333;
}

/* Perbaikan untuk foto profil */
body .navbar-header img.rounded-circle {
    aspect-ratio: 1/1;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Efek hover untuk tombol navbar */
body .navbar-header .btn {
    transition: all 0.2s ease;
    background-color: #fff;
}

body .navbar-header .btn:hover {
    background-color: #f8fafc;
    transform: translateY(-2px);
}

/* Peningkatan visual untuk dropdown profile */
body .dropdown-menu {
    margin-top: 0.75rem;
    background-color: #fff;
}

/* Efek hover untuk dropdown item */
body .dropdown-item:hover {
    border-radius: 8px;
    margin: 0 4px;
}

/* Warna teks untuk navbar */
body .navbar-header .fw-semibold {
    color: #1e293b;
}

/* Style untuk search bar */
body .navbar-search input::placeholder {
    color: #64748b;
}

/* Warna ikon search */
body .navbar-search iconify-icon {
    color: #64748b;
}
</style>