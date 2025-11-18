<section class="simple-password-section">
    <div class="simple-password-card">
        <header class="simple-password-header">
            <h2 class="simple-password-title">
                <i class="fa-solid fa-key"></i>
                Update Password
            </h2>
            <p class="simple-password-subtitle">
                Pastikan akun Anda menggunakan password yang kuat dan aman.
            </p>
        </header>

        <form method="post" action="{{ route('password.update') }}" class="simple-password-form">
            @csrf
            @method('put')

            <div class="simple-form-group">
                <label for="update_password_current_password" class="simple-input-label">
                    <i class="fa-solid fa-lock"></i>
                    Password Saat Ini
                </label>
                <div class="simple-input-wrapper">
                    <x-text-input id="update_password_current_password" name="current_password" type="password"
                        class="simple-text-input" autocomplete="current-password"
                        placeholder="Masukkan password saat ini" />
                    <button type="button" class="simple-password-toggle"
                        data-target="update_password_current_password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="simple-error-message" />
            </div>

            <div class="simple-form-group">
                <label for="update_password_password" class="simple-input-label">
                    <i class="fa-solid fa-key"></i>
                    Password Baru
                </label>
                <div class="simple-input-wrapper">
                    <x-text-input id="update_password_password" name="password" type="password"
                        class="simple-text-input" autocomplete="new-password" placeholder="Buat password baru" />
                    <button type="button" class="simple-password-toggle" data-target="update_password_password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password')" class="simple-error-message" />
            </div>

            <div class="simple-form-group">
                <label for="update_password_password_confirmation" class="simple-input-label">
                    <i class="fa-solid fa-lock"></i>
                    Konfirmasi Password Baru
                </label>
                <div class="simple-input-wrapper">
                    <x-text-input id="update_password_password_confirmation" name="password_confirmation"
                        type="password" class="simple-text-input" autocomplete="new-password"
                        placeholder="Konfirmasi password baru" />
                    <button type="button" class="simple-password-toggle"
                        data-target="update_password_password_confirmation">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="simple-error-message" />
            </div>

            <div class="simple-action-buttons">
                <button type="submit" class="simple-btn simple-btn-primary">
                    <i class="fa-solid fa-check"></i>
                    Simpan Perubahan
                </button>

                @if (session('status') === 'password-updated')
                    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                        class="simple-success-message">
                        <i class="fa-solid fa-check-circle"></i>
                        Password berhasil diperbarui!
                    </div>
                @endif
            </div>
        </form>
    </div>
</section>

<style>
    .simple-password-section {
        padding: 1.5rem;
        background: #f8fafc;
    }

    .simple-password-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        max-width: 500px;
        margin: 0 auto;
    }

    .simple-password-header {
        margin-bottom: 2rem;
        text-align: center;
    }

    .simple-password-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .simple-password-title i {
        color: #3b82f6;
    }

    .simple-password-subtitle {
        color: #64748b;
        font-size: 0.95rem;
    }

    .simple-password-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .simple-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .simple-input-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .simple-input-label i {
        color: #6b7280;
        width: 16px;
    }

    .simple-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .simple-text-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s ease;
        padding-right: 2.5rem;
    }

    .simple-text-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .simple-password-toggle {
        position: absolute;
        right: 0.75rem;
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        transition: color 0.2s ease;
    }

    .simple-password-toggle:hover {
        color: #3b82f6;
    }

    .simple-error-message {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .simple-action-buttons {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-top: 1rem;
    }

    .simple-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .simple-btn-primary {
        background: #3b82f6;
        color: white;
    }

    .simple-btn-primary:hover {
        background: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    .simple-success-message {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: #d1fae5;
        color: #065f46;
        border-radius: 8px;
        font-weight: 500;
        border: 1px solid #a7f3d0;
    }

    .simple-success-message i {
        color: #10b981;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .simple-password-card {
            padding: 1.5rem;
        }

        .simple-password-title {
            font-size: 1.25rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const passwordToggleButtons = document.querySelectorAll('.simple-password-toggle');

        passwordToggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const targetInput = document.getElementById(targetId);

                if (targetInput.type === 'password') {
                    targetInput.type = 'text';
                    this.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
                } else {
                    targetInput.type = 'password';
                    this.innerHTML = '<i class="fa-solid fa-eye"></i>';
                }
            });
        });
    });
</script>
