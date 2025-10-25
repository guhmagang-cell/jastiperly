@extends('layout.layout')

@section('content')
<style>
    /* Warna tema utama */
    :root {
        --primary-blue: #1A56DB;
        --dark-blue: #0F3460;
        --light-bg: #F4F7FC;
        --secondary-color: #FF6B35;
        --success-color: #10B981;
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.05);
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .settings-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .settings-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        border-radius: 16px;
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 25px;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
    }

    .settings-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }

    .settings-header .profile-image-container {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        border: 4px solid rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
        background-color: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .settings-header .profile-image-container:hover {
        transform: scale(1.05);
        border-color: rgba(255, 255, 255, 0.6);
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
        margin-bottom: 5px;
        text-transform: uppercase;
        font-size: 1.5rem;
    }

    .settings-header p {
        opacity: 0.9;
        margin-bottom: 15px;
    }

    .settings-tabs {
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        margin-top: 15px;
        display: flex;
        gap: 25px;
    }

    .settings-tabs .nav-link {
        background: none;
        border: none;
        font-weight: 600;
        color: #fff;
        opacity: 0.7;
        transition: all 0.3s;
        border-bottom: 2px solid transparent;
        padding: 8px 0;
        position: relative;
    }

    .settings-tabs .nav-link:hover {
        opacity: 1;
    }

    .settings-tabs .nav-link.active {
        opacity: 1;
        border-bottom: 2px solid #fff;
    }

    .settings-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        padding: 30px;
        margin-top: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .settings-card h5 {
        font-weight: 700;
        margin-bottom: 25px;
        color: var(--dark-blue);
        font-size: 1.25rem;
        position: relative;
        padding-bottom: 12px;
    }

    .settings-card h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--primary-blue);
        border-radius: 3px;
    }

    .form-label {
        font-weight: 600;
        color: #4B5563;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
    }

    .form-control[readonly] {
        background-color: #F9FAFB;
        color: #6B7280;
    }

    .btn-orange {
        background-color: var(--secondary-color);
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(255, 107, 53, 0.2);
    }

    .btn-orange:hover {
        background-color: #e55a2b;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 107, 53, 0.3);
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
        width: 50px;
        height: 50px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Form group styling */
    .form-group {
        margin-bottom: 20px;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }

    .form-col {
        padding: 0 10px;
        margin-bottom: 20px;
    }

    /* Notification styling */
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        transform: translateX(150%);
        transition: transform 0.3s ease;
    }

    .notification.show {
        transform: translateX(0);
    }

    .notification.success {
        background-color: var(--success-color);
    }

    .notification.error {
        background-color: #EF4444;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .settings-header {
            flex-direction: column;
            text-align: center;
            padding: 25px 20px;
        }

        .settings-tabs {
            justify-content: center;
            margin-top: 20px;
        }

        .settings-card {
            padding: 20px;
            margin-top: 20px;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="settings-container">
        <h3 class="fw-bold mb-4 text-dark">Pengaturan</h3>

        <!-- FORM PROFIL & FOTO (gabung jadi satu) -->
        <form action="{{ route('admin.settings.updateProfile') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf

            <!-- HEADER PROFIL -->
            <div class="settings-header d-flex align-items-center gap-4 flex-wrap">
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

                <div class="flex-grow-1">
                    <h3>{{ strtoupper($user->name) }}</h3>
                    <p>Kelola informasi profil dan keamanan akun Anda</p>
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
            </div>

            <!-- TAB KONTEN -->
            <div class="tab-content mt-4" id="settingsTabContent">

                <!-- TAB PROFIL -->
                <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="settings-card">
                        <h5>Informasi Profil</h5>

                        <div class="form-row">
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="{{ $user->username ?? $user->name }}" readonly>
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="male" {{ old('gender', $user->detail->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="female" {{ old('gender', $user->detail->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Telepon</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->detail->phone ?? '') }}">
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Bahasa</label>
                                    <select name="language" class="form-select">
                                        <option value="id" {{ old('language', $user->detail->language ?? '') == 'id' ? 'selected' : '' }}>Indonesia</option>
                                        <option value="en" {{ old('language', $user->detail->language ?? '') == 'en' ? 'selected' : '' }}>English</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="date_birth" class="form-control"
                                           value="{{ old('date_birth', isset($user->detail->date_birth) ? \Carbon\Carbon::parse($user->detail->date_birth)->format('Y-m-d') : '') }}">
                                </div>
                            </div>
                            <div class="form-col col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="address" class="form-control" rows="2">{{ old('address', $user->detail->address ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-orange px-4 py-2 fw-semibold text-white">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TAB PASSWORD -->
                <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                    <div class="settings-card">
                        <h5>Keamanan Password</h5>
                        <p class="text-muted mb-3">Gunakan kombinasi huruf, angka, dan simbol untuk keamanan maksimal.</p>

                        <div class="form-group">
                            <label class="form-label">Password Lama</label>
                            <input type="password" class="form-control" name="current_password" placeholder="Masukkan password lama">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password baru">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi password baru">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" formaction="{{ route('admin.settings.updatePassword') }}" class="btn btn-orange px-4 py-2 fw-semibold text-white">
                                Simpan Password
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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
                    const profileImage = document.getElementById('profileImage');
                    profileImage.src = e.target.result;
                    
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
            showNotification('{{ session('success') }}', 'success');
        @endif
        
        // Check for error message
        @if(session('error'))
            // Hide loading overlay
            document.getElementById('loadingOverlay').style.display = 'none';
            
            // Show error notification
            showNotification('{{ session('error') }}', 'error');
        @endif
        
        // Function to show notification
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="me-2">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                    </div>
                    <div>${message}</div>
                </div>
            `;
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            // Remove notification after 5 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 5000);
        }
        
        // Check if image loads correctly
        const profileImage = document.getElementById('profileImage');
        
        if (profileImage) {
            profileImage.addEventListener('error', function() {
                console.error('Failed to load profile image');
                // Replace with placeholder
                this.src = 'https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1A56DB&color=fff&size=90';
            });
            
            profileImage.addEventListener('load', function() {
                console.log('Profile image loaded successfully');
            });
        }
    });
</script>
@endsection