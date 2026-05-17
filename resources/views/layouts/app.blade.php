<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>@yield('title', 'Harapan Kota - Suara Warga')</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-gray-50 font-['Poppins'] text-gray-800 antialiased flex flex-col min-h-screen">

        <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50 py-4 px-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">

                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class=" gap-2 flex-col text-left flex">
                            <span class="text-2xl font-extrabold text-[#343D8A] tracking-tight ">Harapan</span>
                            <span class="text-2xl font-extrabold text-[#343D8A] tracking-tight">Kota</span>
                        </a>
                    </div>

                    <div class="flex items-center space-x-6">
                        <a href="{{ url('/') }}"
                            class="text-sm font-semibold text-gray-500 hover:text-[#343D8A] transition-colors duration-200">
                            Beranda
                        </a>
                        <a href="{{ url('/popular') }}"
                            class="text-sm font-semibold text-gray-500 hover:text-[#343D8A] transition-colors duration-200 flex items-center gap-1.5">
                            Terpopuler
                        </a>
                    </div>

                </div>
            </div>
        </nav>

        <main class="flex-row max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
            @if (session('success'))
                <div class="mb-6 bg-[#CAECEE]/30 border-l-4 border-[#343D8A] p-4 rounded-r-xl shadow-sm">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-[#343D8A]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="ml-3 text-sm text-[#343D8A] font-bold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <ul class="list-disc list-inside text-sm text-red-700 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm font-medium text-gray-400">
                    &copy; {{ date('Y') }} Harapan Kota. Mading Digital Interaktif Warga.
                </p>
            </div>
        </footer>

        @include('components.pin-modal')
        @stack('scripts')

        <script>
            function handleUpvote(id) {
                let upvoted = JSON.parse(localStorage.getItem('upvoted_aspirations')) || [];
                if (upvoted.includes(id)) { alert('Anda sudah memberikan dukungan untuk aspirasi ini.'); return; }

                fetch(`/aspirations/${id}/upvote`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById(`count-${id}`).innerText = data.count;
                            upvoted.push(id);
                            localStorage.setItem('upvoted_aspirations', JSON.stringify(upvoted));
                            let btn = document.getElementById(`btn-upvote-${id}`);
                            btn.classList.add('text-[#343D8A]', 'cursor-not-allowed', 'opacity-70');
                            btn.classList.remove('text-gray-600', 'hover:text-[#343D8A]');
                            btn.onclick = null;
                        }
                    }).catch(error => console.error('Error:', error));
            }

            const modal = document.getElementById('pinModal');
            const overlay = document.getElementById('pinModalOverlay');
            const form = document.getElementById('pinForm');
            const methodContainer = document.getElementById('methodContainer');
            const modalTitle = document.getElementById('modalTitle');
            const pinInput = document.getElementById('modalPinInput');
            const modalDescription = document.getElementById('modalDescription');
            const editFields = document.getElementById('editFields');

            function openPinModal(action, buttonElement) {
                const id = buttonElement.getAttribute('data-id');
                modal.classList.remove('hidden'); modal.classList.add('flex'); overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                form.action = `/aspirations/${id}`; methodContainer.innerHTML = '';

                if (action === 'edit') {
                    modalTitle.innerText = 'Edit Aspirasi'; methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                    modalDescription.innerText = 'Perbarui data dan masukkan PIN untuk menyimpan.';
                    editFields.classList.remove('hidden');
                    document.getElementById('editTitle').value = buttonElement.getAttribute('data-title');
                    document.getElementById('editCategory').value = buttonElement.getAttribute('data-category');
                    document.getElementById('editContent').value = buttonElement.getAttribute('data-content');
                } else if (action === 'delete') {
                    modalTitle.innerText = 'Hapus Aspirasi'; methodContainer.innerHTML = '<input type="hidden" name="_method" value="DELETE">';
                    modalDescription.innerText = 'Masukkan 4-digit PIN Anda untuk menghapus secara permanen.';
                    editFields.classList.add('hidden');
                }
                setTimeout(() => pinInput.focus(), 100);
            }

            function closePinModal() {
                modal.classList.add('hidden'); modal.classList.remove('flex'); overlay.classList.add('hidden');
                form.reset(); document.body.classList.remove('overflow-hidden');
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === "Escape" && !modal.classList.contains('hidden')) { closePinModal(); }
            });

            @if ($errors->any()) alert("Gagal: {{ $errors->first() }}"); @endif
            @if (session('success')) alert("Berhasil: {{ session('success') }}"); @endif
        </script>
    </body>

</html>