<section class="simple-delete-section">
    <div class="simple-delete-card">
        <header class="simple-delete-header">
            <h2 class="simple-delete-title">
                <i class="fa-solid fa-trash-can"></i>
                Hapus Akun
            </h2>
            <p class="simple-delete-subtitle">
                Setelah akun dihapus, semua data dan resource akan terhapus secara permanen.
                Sebelum menghapus akun, harap unduh data atau informasi yang ingin disimpan.
            </p>
        </header>

        <button class="simple-delete-btn" onclick="openDeleteModal()">
            <i class="fa-solid fa-triangle-exclamation"></i>
            Hapus Akun
        </button>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="simple-modal">
        <div class="simple-modal-content">
            <div class="simple-modal-header">
                <h3 class="simple-modal-title">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Konfirmasi Penghapusan Akun
                </h3>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" class="simple-modal-body">
                @csrf
                @method('delete')

                <p class="simple-modal-text">
                    Setelah akun dihapus, semua data dan resource akan terhapus secara permanen.
                    Harap masukkan password Anda untuk mengonfirmasi penghapusan akun.
                </p>

                <div class="simple-form-group">
                    <label for="password" class="simple-input-label">
                        <i class="fa-solid fa-lock"></i>
                        Password
                    </label>
                    <div class="simple-input-wrapper">
                        <x-text-input id="password" name="password" type="password" class="simple-text-input"
                            placeholder="Masukkan password Anda" required />
                    </div>
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="simple-error-message" />
                </div>

                <div class="simple-modal-actions">
                    <button type="button" class="simple-btn simple-btn-secondary" onclick="closeDeleteModal()">
                        <i class="fa-solid fa-xmark"></i>
                        Batal
                    </button>
                    <button type="submit" class="simple-btn simple-btn-danger">
                        <i class="fa-solid fa-trash-can"></i>
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<style>
    .simple-delete-section {
        padding: 1.5rem;
        background: #f8fafc;
    }

    .simple-delete-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        max-width: 600px;
        margin: 0 auto;
        border-left: 4px solid #ef4444;
    }

    .simple-delete-header {
        margin-bottom: 1.5rem;
    }

    .simple-delete-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .simple-delete-title i {
        color: #ef4444;
    }

    .simple-delete-subtitle {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .simple-delete-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .simple-delete-btn:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    /* Modal Styles */
    .simple-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .simple-modal-content {
        background: white;
        border-radius: 12px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        animation: modalSlideIn 0.3s ease;
    }

    .simple-modal-header {
        padding: 1.5rem 1.5rem 0;
    }

    .simple-modal-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .simple-modal-title i {
        color: #ef4444;
    }

    .simple-modal-body {
        padding: 1.5rem;
    }

    .simple-modal-text {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1.5rem;
    }

    .simple-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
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
    }

    .simple-text-input:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .simple-error-message {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .simple-modal-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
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
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .simple-btn-secondary {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .simple-btn-secondary:hover {
        background: #e2e8f0;
    }

    .simple-btn-danger {
        background: #ef4444;
        color: white;
    }

    .simple-btn-danger:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    /* Animations */
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 640px) {
        .simple-delete-card {
            padding: 1.5rem;
        }

        .simple-modal-content {
            margin: 1rem;
        }

        .simple-modal-actions {
            flex-direction: column;
        }

        .simple-btn {
            width: 100%;
        }
    }
</style>

<script>
    function openDeleteModal() {
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeDeleteModal();
                }
            });
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    });

    // Show modal if there are errors
    @if ($errors->userDeletion->isNotEmpty())
        document.addEventListener('DOMContentLoaded', function() {
            openDeleteModal();
        });
    @endif
</script>
