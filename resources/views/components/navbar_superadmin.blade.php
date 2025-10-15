<div class="navbar-header">
    <div class="row align-items-center justify-content-between">
        <!-- Logo & Sidebar -->
        <div class="col-auto d-flex align-items-center gap-3">
            <!-- Sidebar Toggle -->
            <button type="button" class="sidebar-toggle ms-3">
                <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
                <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
            </button>
            <!-- Mobile Sidebar Toggle -->
            <button type="button" class="sidebar-mobile-toggle">
                <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
            </button>
        </div>

        <!-- Search -->
        <div class="col d-none d-md-block">
            <form class="navbar-search">
                <input type="text" name="search" placeholder="Search...">
                <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
            </form>
        </div>

        <!-- Right Side -->
        <div class="col-auto">
            <div class="d-flex flex-wrap align-items-center gap-3">

                <!-- Nama user login -->
                @auth
                    <span class="fw-semibold text-dark">
                        {{ Auth::user()->name }}
                    </span>
                @endauth

                <!-- Dark/Light Mode Toggle -->
                <button type="button" data-theme-toggle 
                    class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>

                <!-- Language Dropdown -->
        <div class="dropdown d-none d-sm-inline-block">
            <button id="lang-btn" class="has-indicator w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"
                type="button" data-bs-toggle="dropdown">
                <img id="lang-flag" src="https://flagcdn.com/us.svg" alt="flag" class="w-24 h-24 object-fit-cover rounded-circle">
            </button>
            <div class="dropdown-menu to-top dropdown-menu-sm">
                <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between">
                    <h6 class="text-lg text-primary-light fw-semibold mb-0">Choose Your Language</h6>
                </div>
                <div class="max-h-400-px overflow-y-auto scroll-sm pe-8" id="language-selector">
                    
                    <!-- English -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="english">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/us.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">English</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="english" data-lang="en" data-flag="us" checked>
                    </div>

                    <!-- Indonesia -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="indonesia">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/id.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">Indonesia</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="indonesia" data-lang="id" data-flag="id">
                    </div>

                    <!-- Spanish -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="spanish">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/es.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">Español</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="spanish" data-lang="es" data-flag="es">
                    </div>

                    <!-- Arabic -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="arabic">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/sa.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">العربية</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="arabic" data-lang="ar" data-flag="sa">
                    </div>

                    <!-- Chinese (Mandarin) -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="chinese">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/cn.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">中文</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="chinese" data-lang="zh-CN" data-flag="cn">
                    </div>

                    <!-- Hindi -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="hindi">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/in.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">हिन्दी</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="hindi" data-lang="hi" data-flag="in">
                    </div>

                    <!-- Japanese -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="japanese">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/jp.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">日本語</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="japanese" data-lang="ja" data-flag="jp">
                    </div>

                    <!-- Korean -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="korean">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/kr.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">한국어</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="korean" data-lang="ko" data-flag="kr">
                    </div>

                    <!-- French -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="french">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/fr.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">Français</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="french" data-lang="fr" data-flag="fr">
                    </div>

                    <!-- German -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="german">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/de.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">Deutsch</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="german" data-lang="de" data-flag="de">
                    </div>

                    <!-- Russian -->
                    <div class="form-check d-flex align-items-center justify-content-between mb-16">
                        <label class="form-check-label" for="russian">
                            <span class="d-flex align-items-center gap-3">
                                <img src="https://flagcdn.com/ru.svg" class="w-36-px h-36-px rounded-circle">
                                <span class="fw-semibold">Русский</span>
                            </span>
                        </label>
                        <input class="form-check-input" type="radio" name="lang" id="russian" data-lang="ru" data-flag="ru">
                    </div>

                </div>
            </div>
</div>



                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="d-flex justify-content-center align-items-center rounded-circle" type="button" data-bs-toggle="dropdown">
                        <img src="{{ asset('storage/' . (Auth::user()->detail->account_image ?? 'default.png')) }}" 
                             alt="image" 
                             class="w-40-px h-40-px object-fit-cover rounded-circle">
                    </button>
                    <div class="dropdown-menu to-top dropdown-menu-sm">
                        <div class="py-12 px-16 radius-8 bg-primary-50 d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-lg text-primary-light fw-semibold mb-2">{{ Auth::user()->name }}</h6>
                                <span class="text-secondary-light fw-medium text-sm">Admin</span>
                            </div>
                            <button type="button" class="hover-text-danger">
                                <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
                            </button>
                        </div>
                        <ul class="to-top-list">
                            <li>
    <a href="{{ route('superadmin.viewProfile') }}"
   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('superadmin.viewProfile') ? 'active' : '' }}">
    <span class="icon-circle bg-purple text-white"><i class="ri-user-line"></i></span>
    <span class="link-text">Profile</span>
</a>
</li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-3 text-danger">
                                        <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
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
    new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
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
    const browserLang = (navigator.language || navigator.userLanguage || 'en').split('-')[0];
    const match = Array.from(inputs).find(i => i.getAttribute('data-lang') === browserLang);
    if (match) {
        match.checked = true;
        flagImg.src = `https://flagcdn.com/${match.getAttribute('data-flag')}.svg`;
        setTimeout(() => translateToCode(match.getAttribute('data-lang')), 800);
    }
});
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>