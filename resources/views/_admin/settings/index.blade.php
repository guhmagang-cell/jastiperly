@extends('layout.layout')

@section('content')
<style>
    /* Warna tema utama */
    :root {
        --primary-blue: #1A56DB;
        --dark-blue: #0F3460;
        --light-bg: #F4F7FC;
    }

    body {
        background-color: var(--light-bg);
    }

    .settings-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        border-radius: 15px;
        padding: 30px 40px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .settings-header .profile-image-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        border: 3px solid white;
        cursor: pointer;
        transition: transform 0.3s;
        flex-shrink: 0;
        background-color: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .settings-header .profile-image-container:hover {
        transform: scale(1.05);
    }

    .settings-header .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .settings-header h3 {
        font-weight: 700;
        margin-bottom: 0;
        text-transform: uppercase;
    }

    .settings-tabs {
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        margin-top: 20px;
        display: flex;
        gap: 20px;
    }

    .settings-tabs .nav-link {
        background: none;
        border: none;
        font-weight: 600;
        color: #fff;
        opacity: 0.7;
        transition: 0.3s;
        border-bottom: 2px solid transparent;
    }

    .settings-tabs .nav-link.active {
        opacity: 1;
        border-bottom: 2px solid #fff;
    }

    .settings-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 30px;
        margin-top: 25px;
    }

    .form-label {
        font-weight: 500;
    }

    .btn-orange {
        background-color: #FF6B35;
        border: none;
    }

    .btn-orange:hover {
        background-color: #ff4c00;
    }

    .tab-content {
        margin-top: 20px;
    }

    /* Style untuk upload foto */
    .upload-container {
        position: relative;
        display: inline-block;
    }

    .upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        cursor: pointer;
        z-index: 2;
    }

    .upload-container:hover .upload-overlay {
        opacity: 1;
    }

    .upload-text {
        color: white;
        font-weight: bold;
        font-size: 14px;
    }

    /* Loading spinner */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        display: none;
    }
    
    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-dark">Pengaturan</h3>

    <!-- Header Profil -->
    <div class="settings-header">
        
        <!-- FORM PROFIL -->
        <form action="{{ route('admin.settings.updateProfile') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf

            <div class="upload-container">
                <div class="profile-image-container" onclick="document.getElementById('profileImageInput').click()">
                    <img id="profileImage"
                        src="{{ $user->detail->profile_image_url ?? asset('assets/images/user-grid/user-grid-img14.png') }}"
                        alt="Profile"
                        class="border br-white border-width-2-px w-200-px h-200-px rounded-circle object-fit-cover"
                        onerror="this.onerror=null;this.src='{{ asset('assets/images/user-grid/user-grid-img14.png') }}'">

                    <div class="upload-overlay">
                        <span class="upload-text">Ganti Foto</span>
                    </div>
                </div>

                <input type="file" id="profileImageInput" name="profile_image" accept="image/*" style="display: none;">
            </div>

            <div>
                <h3>{{ strtoupper($user->name) }}</h3>
                <ul class="nav settings-tabs" id="settingsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile" type="button" role="tab"
                                aria-controls="profile" aria-selected="true">
                            Profil
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="password-tab" data-bs-toggle="tab"
                                data-bs-target="#password" type="button" role="tab"
                                aria-controls="password" aria-selected="false">
                            Password
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="settingsTabContent">
                <!-- PROFIL -->
                <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="settings-card">
                        <h5 class="fw-bold text-dark mb-3">Profil</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="{{ $user->username ?? $user->name }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-select">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="male" {{ old('gender', $user->detail->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="female" {{ old('gender', $user->detail->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telepon</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->detail->phone ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bahasa</label>
                                <select name="language" class="form-select">
                                    <option value="id" {{ old('language', $user->detail->language ?? '') == 'id' ? 'selected' : '' }}>Indonesia</option>
                                    <option value="en" {{ old('language', $user->detail->language ?? '') == 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="date_birth" class="form-control"
                                       value="{{ old('date_birth', isset($user->detail->date_birth) ? \Carbon\Carbon::parse($user->detail->date_birth)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->detail->address ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-orange px-4 py-2 fw-semibold text-white">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- FORM PASSWORD DIPISAH -->
        <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
            <div class="settings-card">
                <h5 class="fw-bold text-dark mb-3">Password</h5>
                <form action="{{ route('admin.settings.updatePassword') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-orange px-4 py-2 fw-semibold text-white">
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="spinner"></div>
</div>

@endsection

@section('scripts')
<script>
    // Tambahkan event listener untuk form submission
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk preview gambar sebelum diupload
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // Update gambar di lingkaran profil
                    const profileImagePreview = document.getElementById('profileImagePreview');
                    profileImagePreview.src = e.target.result;
                    
                    // Log debug info
                    console.log('Image preview updated:', e.target.result);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Tangani input file dengan event listener
        const profileImageInput = document.getElementById('profileImageInput');
        if (profileImageInput) {
            profileImageInput.addEventListener('change', function() {
                previewImage(this);
            });
        }
        
        const profileForm = document.getElementById('profileForm');
        
        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                // Tampilkan loading overlay
                document.getElementById('loadingOverlay').style.display = 'flex';
                
                // Tampilkan loading atau notifikasi
                const submitButton = profileForm.querySelector('button[type="submit"]');
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Menyimpan...';
                submitButton.disabled = true;
                
                // Simpan state untuk dikembalikan nanti
                profileForm.setAttribute('data-original-text', originalText);
                
                // Log debug info
                console.log('Form submitted');
            });
        }
        
        // Check for success message
        @if(session('success'))
            // Hide loading overlay
            document.getElementById('loadingOverlay').style.display = 'none';
            
            // Show success notification
            const notification = document.createElement('div');
            notification.className = 'alert alert-success position-fixed top-0 end-0 m-3';
            notification.style.zIndex = '9999';
            notification.innerHTML = '{{ session('success') }}';
            document.body.appendChild(notification);
            
            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        @endif
        
        // Check if image loads correctly
        const profileImagePreview = document.getElementById('profileImagePreview');
        
        if (profileImagePreview) {
            profileImagePreview.addEventListener('error', function() {
                console.error('Failed to load profile image');
                // Replace with placeholder
                this.src = 'https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1A56DB&color=fff&size=90';
            });
            
            profileImagePreview.addEventListener('load', function() {
                console.log('Profile image loaded successfully');
            });
        }
    });
</script>
@endsection