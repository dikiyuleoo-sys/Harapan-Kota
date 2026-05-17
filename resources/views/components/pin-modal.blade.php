<div id="pinModalOverlay" class="fixed inset-0 z-40 hidden bg-gray-900/40 backdrop-blur-sm transition-opacity"
    aria-hidden="true" onclick="closePinModal()"></div>

<div id="pinModal" tabindex="-1" class="fixed inset-0 z-50 hidden flex-col items-center justify-center p-4 sm:p-0">
    <div
        class="relative bg-white rounded-xl shadow-xl w-full max-w-md mx-auto overflow-hidden transform transition-all">

        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900" id="modalTitle">Verifikasi Kepemilikan</h3>
            <button type="button" onclick="closePinModal()"
                class="text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="pinForm" method="POST" action="" class="p-6 bg-white">
            @csrf
            <div id="methodContainer"></div>

            <p class="text-sm text-gray-600 mb-4" id="modalDescription">
                Masukkan 4-digit PIN yang Anda buat saat mengirimkan aspirasi ini.
            </p>

            <div id="editFields"
                class="hidden space-y-4 mb-5 text-left border border-gray-200 p-4 rounded-lg bg-gray-50">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Judul Baru</label>
                    <input type="text" name="title" id="editTitle"
                        class="w-full bg-white text-gray-900 rounded-md border-gray-300 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                    <select name="category" id="editCategory"
                        class="w-full bg-white text-gray-900 rounded-md border-gray-300 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
                        <option value="Fasilitas Umum">Fasilitas Umum</option>
                        <option value="Lingkungan">Lingkungan</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Keamanan">Keamanan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Isi Harapan</label>
                    <textarea name="content" id="editContent" rows="3"
                        class="w-full bg-white text-gray-900 rounded-md border-gray-300 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 p-2 border"></textarea>
                </div>
            </div>

            <div class="mb-5">
                <label for="modalPinInput" class="block text-sm font-medium text-gray-700 mb-1">PIN Keamanan</label>
                <input type="password" name="pin" id="modalPinInput" required maxlength="4" pattern="\d{4}"
                    class="w-full bg-white text-gray-900 text-center tracking-widest text-2xl rounded-lg border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3"
                    placeholder="••••" autocomplete="off">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closePinModal()"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </button>
                <button type="submit" id="modalSubmitBtn"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>