<section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
    <header class="mb-8">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="fa-solid fa-user-circle text-indigo-600"></i>
            Informasi Profil
        </h2>
        <p class="mt-2 text-sm text-gray-600">
            Perbarui informasi profil, alamat email, dan foto profil akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Foto Profil --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            {{-- Foto profil saat ini --}}
            <div class="space-y-4">
                <div>
                    <label class="block font-medium text-sm text-gray-700 mb-3">Foto Profil Saat Ini</label>
                    @php
                        $photo = $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default.jpg');
                    @endphp
                    <div class="relative inline-block">
                        <img src="{{ $photo }}" alt="Foto Profil"
                            class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-r from-blue-500/10 to-purple-500/10"></div>
                    </div>
                </div>

                {{-- Upload foto profil baru --}}
                <div class="space-y-2">
                    <label for="profile_photo" class="block font-medium text-sm text-gray-700">
                        <i class="fa-solid fa-camera mr-2 text-indigo-600"></i>
                        Ganti Foto Profil
                    </label>
                    <input id="profile_photo" type="file" name="profile_photo" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Maks. 2MB)</p>
                    <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
                </div>
            </div>

            {{-- Informasi Teks --}}
            <div class="space-y-6">
                {{-- Nama --}}
                <div class="space-y-2">
                    <label for="name" class="block font-medium text-sm text-gray-700 items-center gap-2">
                        <i class="fa-solid fa-user text-indigo-600"></i>
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full pl-10"
                            :value="old('name', $user->name)" required autofocus autocomplete="name"
                            placeholder="Masukkan nama lengkap Anda" />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user text-gray-400"></i>
                        </div>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label for="email" class="block font-medium text-sm text-gray-700 items-center gap-2">
                        <i class="fa-solid fa-envelope text-indigo-600"></i>
                        Alamat Email
                    </label>
                    <div class="relative">
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full pl-10"
                            :value="old('email', $user->email)" required autocomplete="username"
                            placeholder="nama@email.com" />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-gray-400"></i>
                        </div>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    {{-- Verifikasi Email --}}
                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                        <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-exclamation-triangle text-amber-500 mt-0.5"></i>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-amber-800">
                                        Alamat email Anda belum terverifikasi.
                                    </p>
                                    <p class="text-sm text-amber-700 mt-1">
                                        Untuk keamanan akun, silakan verifikasi alamat email Anda.
                                    </p>
                                    <button form="send-verification"
                                        class="mt-2 text-sm font-medium text-amber-800 hover:text-amber-900 underline transition-colors">
                                        Klik di sini untuk mengirim ulang email verifikasi
                                    </button>
                                </div>
                            </div>

                            @if (session('status') === 'verification-link-sent')
                                <div class="mt-3 flex items-center gap-2 text-sm text-green-600">
                                    <i class="fa-solid fa-check-circle"></i>
                                    <span class="font-medium">Tautan verifikasi baru telah dikirim ke email Anda.</span>
                                </div>
                            @endif
                        </div>
                    @elseif ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail)
                        <div class="flex items-center gap-2 text-sm text-green-600 mt-2">
                            <i class="fa-solid fa-check-circle"></i>
                            <span>Email Anda sudah terverifikasi</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Garis Pemisah --}}
        <div class="border-t border-gray-200 my-6"></div>

        {{-- Tombol Simpan --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg shadow-sm transition-all duration-200 transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>

                @if (session('status') === 'profile-updated')
                    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                        class="flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-lg border border-green-200">
                        <i class="fa-solid fa-check-circle text-green-500"></i>
                        <span class="text-sm font-medium">Perubahan berhasil disimpan!</span>
                    </div>
                @endif
            </div>

            {{-- Reset Form --}}
            <button type="reset"
                class="inline-flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-800 font-medium rounded-lg border border-gray-300 hover:border-gray-400 transition-colors">
                <i class="fa-solid fa-rotate-left"></i>
                Reset
            </button>
        </div>
    </form>
</section>

<style>
    /* Custom styling untuk input fields */
    .shadow-sm {
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    }

    .shadow-lg {
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    }

    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }
</style>

<script>
    // Preview image saat memilih file baru
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('profile_photo');
        const currentPhoto = document.querySelector('img[alt="Foto Profil"]');

        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        currentPhoto.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
