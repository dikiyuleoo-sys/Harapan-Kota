@extends('layouts.app')

@section('title', 'Beranda - Harapan Kota')

@section('content')
    <div class="space-y-10">

        <section
            class="relative bg-[#CAECEE] rounded-3xl p-8 md:p-12 lg:p-16 overflow-hidden flex flex-col md:flex-row items-center justify-between border border-[#CAECEE]/50 shadow-sm">
            <div
                class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-40 rounded-full blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute bottom-0 left-0 -mb-10 -ml-10 w-48 h-48 bg-[#343D8A] opacity-5 rounded-full blur-2xl pointer-events-none">
            </div>

            <div class="relative z-10 max-w-2xl">
                <span
                    class="inline-block py-1.5 px-4 rounded-full bg-white/60 text-[#343D8A] text-xs font-bold tracking-wider mb-5 uppercase shadow-sm">
                    Platform Aspirasi Publik
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-[#343D8A] leading-tight mb-5">
                    Suara Anda,<br>Masa Depan Kota Kita
                </h1>
                <p class="text-base md:text-lg text-[#343D8A]/80 mb-8 max-w-xl font-medium">
                    Sampaikan aspirasi, ide, atau masalah lingkungan di sekitar Anda. Bersama kita wujudkan kota yang lebih
                    baik, nyaman, dan aman tanpa birokrasi yang rumit.
                </p>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-2 bg-[#343D8A] hover:bg-[#1d2354] text-white font-semibold py-3.5 px-8 rounded-full shadow-xl shadow-[#343D8A]/20 transition-all duration-300 hover:-translate-y-1 focus:outline-none focus:ring-4 focus:ring-[#343D8A]/30">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Tulis Aspirasi Sekarang
                </button>
            </div>

            <div class="hidden md:block relative z-10 opacity-90">
                <svg class="w-64 h-64 text-[#343D8A]" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 2C6.48 2 2 5.92 2 10.75c0 2.65 1.5 5 3.9 6.55-.26 1.45-1.12 3.12-1.22 3.32-.08.17-.03.38.12.5.15.11.35.1.48-.02 2.1-1.85 3.8-3.05 4.75-3.5 1.15.35 2.5.55 3.97.55 5.52 0 10-3.92 10-8.75S17.52 2 12 2zm0 14.5c-1.32 0-2.58-.2-3.68-.55l-.38-.12-3.15 2.18c.28-.98.6-2.1.75-3.02l.1-.68-.55-.4C3.25 12.65 2.5 10.8 2.5 8.75 2.5 5.02 6.75 2.5 12 2.5s9.5 2.52 9.5 6.25-4.25 6.25-9.5 6.25z" />
                </svg>
            </div>
        </section>

        <div id="createAspirationModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6"
            aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeCreateModal()">
            </div>

            <div
                class="relative bg-white w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl border-t-8 border-[#343D8A] transform transition-all p-6 md:p-8">

                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-extrabold text-[#343D8A]">Formulir Aspirasi</h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Lengkapi data di bawah ini untuk mengirimkan suara
                            Anda.</p>
                    </div>
                    <button type="button" onclick="closeCreateModal()"
                        class="text-gray-400 hover:text-red-500 transition-colors p-2 bg-gray-50 hover:bg-red-50 rounded-full"
                        title="Tutup Modal">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('aspirations.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Judul Ringkas <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" required
                                placeholder="Contoh: Perbaikan Jalan Sudirman"
                                class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium focus:bg-white focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 transition-all outline-none">
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span
                                    class="text-red-500">*</span></label>
                            <select name="category" id="category" required
                                class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium focus:bg-white focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 transition-all outline-none cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori...</option>
                                <option value="Fasilitas Umum">Fasilitas Umum</option>
                                <option value="Lingkungan">Lingkungan</option>
                                <option value="Transportasi">Transportasi</option>
                                <option value="Keamanan">Keamanan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-semibold text-gray-700 mb-1">Detail Aspirasi <span
                                class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="4" required
                            placeholder="Jelaskan secara detail harapan atau masalah yang terjadi..."
                            class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium focus:bg-white focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 transition-all outline-none resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                        <div>
                            <label for="pin" class="block text-sm font-semibold text-gray-700 mb-1">PIN Keamanan (4 Digit)
                                <span class="text-red-500">*</span></label>
                            <input type="password" name="pin" id="pin" required maxlength="4" pattern="\d{4}"
                                placeholder="••••"
                                class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-2xl tracking-widest text-center focus:bg-white focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 transition-all outline-none">
                            <p class="text-xs text-gray-500 mt-2 font-medium">Harap ingat PIN ini. Digunakan untuk
                                mengedit/menghapus laporan.</p>
                        </div>
                        <div>
                            <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Unggah Foto
                                (Opsional)</label>
                            <input type="file" name="image" id="image" accept="image/png, image/jpeg, image/jpg"
                                class="w-full text-sm text-gray-500 font-medium file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#CAECEE]/40 file:text-[#343D8A] hover:file:bg-[#CAECEE] transition-all cursor-pointer">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100 mt-4">
                        <button type="submit"
                            class="bg-[#343D8A] hover:bg-[#1d2354] text-white font-semibold py-3 px-8 rounded-xl transition-all duration-300 shadow-md hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-[#343D8A]/30 w-full sm:w-auto">
                            Kirim Aspirasi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <section>
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <h3 class="text-2xl font-bold text-[#343D8A]">Daftar Aspirasi Warga</h3>

                <form action="{{ route('aspirations.index') }}" method="GET"
                    class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aspirasi..."
                            class="pl-10 w-full sm:w-64 rounded-xl border-gray-200 bg-white shadow-sm focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 text-sm font-medium transition-all outline-none py-2.5">
                    </div>

                    <select name="category" onchange="this.form.submit()"
                        class="rounded-xl border-gray-200 bg-white shadow-sm focus:border-[#343D8A] focus:ring-4 focus:ring-[#CAECEE]/50 text-sm font-medium transition-all outline-none py-2.5 cursor-pointer">
                        <option value="Semua">Semua Kategori</option>
                        <option value="Fasilitas Umum" {{ request('category') == 'Fasilitas Umum' ? 'selected' : '' }}>
                            Fasilitas Umum</option>
                        <option value="Lingkungan" {{ request('category') == 'Lingkungan' ? 'selected' : '' }}>Lingkungan
                        </option>
                        <option value="Transportasi" {{ request('category') == 'Transportasi' ? 'selected' : '' }}>
                            Transportasi</option>
                        <option value="Keamanan" {{ request('category') == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                    </select>
                    <button type="submit" class="hidden">Filter</button>
                </form>
            </div>

            @if($aspirations->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($aspirations as $aspiration)
                        @include('components.aspiration-card', ['aspiration' => $aspiration])
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $aspirations->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-[#CAECEE]">
                    <svg class="mx-auto h-16 w-16 text-[#CAECEE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3 class="mt-4 text-base font-bold text-[#343D8A]">Belum ada aspirasi</h3>
                    <p class="mt-1 text-sm text-gray-500 font-medium">Jadilah yang pertama untuk menyampaikan harapanmu!</p>
                </div>
            @endif
        </section>
    </div>

    @push('scripts')
        <script>
            function openCreateModal() {
                const modal = document.getElementById('createAspirationModal');

                // Memunculkan Modal Pop-Up
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                // Kunci Scroll Layar Utama seperti pada modal PIN
                document.body.classList.add('overflow-hidden');

                // Fokus Otomatis pada Judul
                setTimeout(() => document.getElementById('title').focus(), 100);
            }

            function closeCreateModal() {
                const modal = document.getElementById('createAspirationModal');

                // Sembunyikan Modal Pop-Up
                modal.classList.add('hidden');
                modal.classList.remove('flex');

                // Buka Kembali Scroll Layar Utama
                document.body.classList.remove('overflow-hidden');
            }
        </script>
    @endpush

@endsection