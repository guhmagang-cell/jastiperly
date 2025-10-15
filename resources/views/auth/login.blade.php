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
    </div>

    <!-- Right form -->
    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center fade-in">
        <div class="max-w-464-px mx-auto w-100">
            <div>
                <a href="{{ route('index') }}" class="mb-40 d-inline-block text-decoration-none">
                    <h2 class="fw-bold text-primary fade-in" style="font-family: 'Poppins', sans-serif;">
                        Jastiperly
                    </h2>
                </a>


                <h4 class="mb-12">Masuk ke Akun Anda</h4>
                <p class="mb-32 text-secondary-light text-lg">Selamat datang kembali! Silakan masukkan email dan password anda.</p>
            </div>

            <!-- 🚀 Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="icon-field mb-16 fade-in">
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
                <div class="position-relative mb-20 fade-in">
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
                <div class="d-flex justify-content-between gap-2 fade-in">
                    <div class="form-check style-check d-flex align-items-center">
                        <input class="form-check-input border border-neutral-300" type="checkbox" id="remember_me" name="remember">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-primary-600 fw-medium">Forgot Password?</a>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32 fade-in">
                    Sign In
                </button>

                <!-- Divider -->
                <div class="mt-32 center-border-horizontal text-center fade-in">
                    <span class="bg-base z-1 px-4">Or sign in with</span>
                </div>

                <!-- Social -->
                <div class="mt-32 d-flex align-items-center gap-3 fade-in">
                    <button type="button" class="fw-semibold text-primary-light py-16 px-24 w-50 border radius-12 text-md d-flex align-items-center justify-content-center gap-12 bg-hover-primary-50">
                        <iconify-icon icon="ic:baseline-facebook" class="text-primary-600 text-xl"></iconify-icon>
                        Facebook
                    </button>
                    <button type="button" class="fw-semibold text-primary-light py-16 px-24 w-50 border radius-12 text-md d-flex align-items-center justify-content-center gap-12 bg-hover-primary-50">
                        <iconify-icon icon="logos:google-icon" class="text-primary-600 text-xl"></iconify-icon>
                        Google
                    </button>
                </div>

                <!-- Register link -->
                <div class="mt-32 text-center text-sm fade-in">
                    <p class="mb-0">Belum punya akun?
                        <a href="{{ route('register') }}" class="text-primary-600 fw-semibold">Daftar</a>
                    </p>
                </div>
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

/* Slideshow fade transition */
.slide-img { opacity: 0; transition: opacity 1s ease-in-out; }
.slide-img.fade-show { opacity: 1; }

/* Input focus effect */
.form-control:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 8px rgba(79,70,229,.3);
}

/* Tombol utama */
.btn-primary {
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(79,70,229,.3);
}

/* Tombol sosial */
button[type="button"] {
    transition: transform 0.2s, background-color 0.2s;
}
button[type="button"]:hover {
    transform: scale(1.05);
    background-color: #f9fafb;
}
</style>';
@endphp

<x-script />

</body>
</html>
