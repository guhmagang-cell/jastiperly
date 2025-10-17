<!DOCTYPE html>
<html lang="en" data-theme="light">

<x-head/>

<body>
<section class="auth bg-base d-flex flex-wrap">
    <!-- Left image (slideshow otomatis) -->
    <div class="auth-left d-lg-block d-none position-relative">
        <img id="slideImage"
             src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=917&h=917&fit=crop"
             alt="Login Illustration"
             class="img-fluid h-100 w-100 object-fit-cover slide-img">
        <div class="overlay"></div>
    </div>

    <!-- Right form -->
    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center fade-in">
        <div class="max-w-464-px mx-auto w-100">
            <div class="text-center mb-5">
                <a href="{{ route('index') }}" class="d-inline-block text-decoration-none mb-4">
                    <div class="brand-container">
                        <h2 class="brand-title fw-bold text-primary">
                            <span class="brand-letter" style="animation-delay: 0.1s;">J</span>
                            <span class="brand-letter" style="animation-delay: 0.2s;">a</span>
                            <span class="brand-letter" style="animation-delay: 0.3s;">s</span>
                            <span class="brand-letter" style="animation-delay: 0.4s;">t</span>
                            <span class="brand-letter" style="animation-delay: 0.5s;">i</span>
                            <span class="brand-letter" style="animation-delay: 0.6s;">p</span>
                            <span class="brand-letter" style="animation-delay: 0.7s;">e</span>
                            <span class="brand-letter" style="animation-delay: 0.8s;">r</span>
                            <span class="brand-letter" style="animation-delay: 0.9s;">l</span>
                            <span class="brand-letter" style="animation-delay: 1.0s;">y</span>
                        </h2>
                        <div class="brand-underline"></div>
                        <div class="brand-glow"></div>
                    </div>
                </a>

                <h4 class="mb-12 fade-in-up" style="animation-delay: 0.1s;">Masuk ke Akun Anda</h4>
                <p class="mb-32 text-secondary-light text-lg fade-in-up" style="animation-delay: 0.2s;">Selamat datang kembali! Silakan masukkan email dan password anda.</p>
            </div>

            <!-- 🚀 Form -->
            <form method="POST" action="{{ route('login') }}" class="fade-in-up" style="animation-delay: 0.3s;">
                @csrf

                <!-- Email -->
                <div class="icon-field mb-16 fade-in-up" style="animation-delay: 0.4s;">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mage:email"></iconify-icon>
                    </span>
                    <input id="email" type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           class="form-control h-56-px bg-neutral-50 radius-12"
                           placeholder="Email">
                    @error('email')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="position-relative mb-20 fade-in-up" style="animation-delay: 0.5s;">
                    <div class="icon-field">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                        </span>
                        <input id="password" type="password"
                               name="password"
                               required autocomplete="current-password"
                               class="form-control h-56-px bg-neutral-50 radius-12"
                               placeholder="Password">
                    </div>
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                    <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"
                          data-toggle="#password"></span>
                </div>

                <!-- Remember + Forgot -->
                <div class="d-flex justify-content-between gap-2 fade-in-up" style="animation-delay: 0.6s;">
                    <div class="form-check style-check d-flex align-items-center">
                        <input class="form-check-input border border-neutral-300" type="checkbox" id="remember_me" name="remember">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-primary-600 fw-medium">Forgot Password?</a>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32 fade-in-up btn-submit" style="animation-delay: 0.7s;">
                    Sign In
                </button>
            </form>
        </div>
    </div>
</section>

@php
 $script = '<script>
    // Toggle password
    $(".toggle-password").on("click", function() {
        $(this).toggleClass("ri-eye-off-line");
        var input = $($(this).attr("data-toggle"));
        input.attr("type", input.attr("type") === "password" ? "text" : "password");
    });

    // Form submission
    $("form").on("submit", function() {
        const submitBtn = $(this).find(".btn-submit");
        submitBtn.prop("disabled", true);
        submitBtn.html(\'<span class="spinner-border spinner-border-sm me-2"></span> Signing in...\');
    });

    // Slideshow gambar kiri
    const images = [
        "https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=917&h=917&fit=crop",
        "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=917&h=917&fit=crop",
        "https://images.unsplash.com/photo-1507209696998-3c532be9b2b9?w=917&h=917&fit=crop",
        "https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=917&h=917&fit=crop"
    ];
    let index = 0;
    setInterval(() => {
        index = (index + 1) % images.length;
        const slide = document.getElementById("slideImage");
        slide.classList.remove("fade-show");
        void slide.offsetWidth; // trigger reflow
        slide.src = images[index];
        slide.classList.add("fade-show");
    }, 5000);
</script>

<style>
/* Animasi Fade-in umum */
.fade-in { opacity: 0; animation: fadeIn 1s ease forwards; }
@keyframes fadeIn { to { opacity: 1; } }

/* Animasi Fade-in Up */
.fade-in-up {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease forwards;
}
@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Brand Container */
.brand-container {
    position: relative;
    display: inline-block;
    margin-bottom: 24px;
}

/* Brand Title */
.brand-title {
    font-family: "Poppins", sans-serif;
    font-size: 2.5rem;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 10px rgba(79, 70, 229, 0.2);
}

/* Brand Letter Animation */
.brand-letter {
    display: inline-block;
    opacity: 0;
    transform: translateY(-20px);
    animation: letterBounce 0.6s ease forwards;
    color: #4f46e5;
    position: relative;
}

@keyframes letterBounce {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    50% {
        transform: translateY(5px);
    }
    80% {
        transform: translateY(-3px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Brand Underline */
.brand-underline {
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 4px;
    background: linear-gradient(90deg, #4f46e5, #7c3aed);
    border-radius: 2px;
    animation: expandLine 1s ease forwards 1.2s;
}

@keyframes expandLine {
    to {
        width: 80%;
    }
}

/* Brand Glow Effect */
.brand-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at center, rgba(79, 70, 229, 0.15) 0%, transparent 70%);
    border-radius: 50%;
    filter: blur(10px);
    transform: scale(0);
    animation: glowPulse 2s ease infinite 1.5s;
    z-index: 1;
}

@keyframes glowPulse {
    0%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
    }
    50% {
        transform: scale(1.2);
        opacity: 0.8;
    }
}

/* Slideshow fade transition */
.slide-img { opacity: 0; transition: opacity 1s ease-in-out; }
.slide-img.fade-show { opacity: 1; }

/* Overlay untuk gambar */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.7) 0%, rgba(99, 102, 241, 0.5) 100%);
    z-index: 1;
}

/* Icon field styling */
.icon-field {
    position: relative;
}
.icon-field .icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    z-index: 1;
}
.icon-field .form-control {
    padding-left: 48px;
}

/* Input focus effect */
.form-control:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
}

/* Tombol utama */
.btn-primary {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    border: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
}
.btn-primary:active {
    transform: translateY(0);
}

/* Form check styling */
.form-check-input:checked {
    background-color: #4f46e5;
    border-color: #4f46e5;
}

/* Toggle password styling */
.toggle-password {
    transition: all 0.2s ease;
}
.toggle-password:hover {
    color: #4f46e5 !important;
}

/* Responsive adjustments */
@media (max-width: 991px) {
    .auth-right {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }
    
    .brand-title {
        font-size: 2rem;
    }
}
</style>';
@endphp

<x-script />

</body>
</html>