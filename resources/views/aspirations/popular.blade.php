@extends('layouts.app')

@section('title', 'Aspirasi Terpopuler - Harapan Kota')

@section('content')
    <div class="space-y-10">

        <section
            class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-orange-100 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 from-orange-400 to-red-500"></div>

            <h2 class="text-3xl font-extrabold text-gray-900 mb-3 flex items-center justify-center gap-2">
                
                Aspirasi Terpopuler
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm md:text-base">
                Daftar ini menonjolkan isu-isu yang paling mendesak bagi warga agar dapat menjadi prioritas perhatian pihak
                terkait. Urutan didasarkan pada jumlah dukungan terbanyak dari masyarakat.
            </p>
        </section>

        <section>
            @if($aspirations->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($aspirations as $index => $aspiration)
                        <div class="relative">
                            @if($index < 3 && $aspirations->currentPage() == 1)
                                <div
                                    class="absolute -top-3 -left-3 z-10 w-10 h-10 rounded-full flex items-center justify-center font-bold text-white shadow-lg
                                                                {{ $index == 0 ? 'bg-yellow-400' : ($index == 1 ? 'bg-gray-400' : 'bg-orange-400') }}">
                                    #{{ $index + 1 }}
                                </div>
                            @endif

                            @include('components.aspiration-card', ['aspiration' => $aspiration])
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $aspirations->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <h3 class="mt-4 text-base font-medium text-gray-900">Belum ada data populer</h3>
                    <p class="mt-1 text-sm text-gray-500">Berikan dukungan pada aspirasi di Beranda agar muncul di halaman ini!
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('aspirations.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @endif
        </section>

    </div>
@endsection