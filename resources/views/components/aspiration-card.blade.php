<div
    class="bg-white rounded-xl shadow-sm hover:shadow-md transition duration-200 border border-gray-100 overflow-hidden flex flex-col h-full relative">

    @if($aspiration->image)
        <div class="w-full h-48 overflow-hidden bg-gray-100">
            <img src="{{ Str::startsWith($aspiration->image, 'http') ? $aspiration->image : asset('storage/' . $aspiration->image) }}"
                alt="{{ $aspiration->title }}" class="w-full h-full object-cover">
        </div>
    @endif
    <div class="px-5 pt-5 pb-3 flex justify-between items-start gap-2">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
            {{ $aspiration->category == 'Fasilitas Umum' ? 'bg-blue-100 text-blue-800' : '' }}
            {{ $aspiration->category == 'Lingkungan' ? 'bg-green-100 text-green-800' : '' }}
            {{ $aspiration->category == 'Transportasi' ? 'bg-purple-100 text-purple-800' : '' }}
            {{ $aspiration->category == 'Keamanan' ? 'bg-red-100 text-red-800' : '' }}">
            {{ $aspiration->category }}
        </span>
    </div>

    <div class="px-5 pb-5 flex-row">
        <h4 class="text-lg font-bold text-gray-900 mb-2 leading-tight">{{ $aspiration->title }}</h4>
        <p class="text-gray-600 text-sm line-clamp-3 mb-3">{{ $aspiration->content }}</p>
        <span class="text-xs text-gray-400 flex items-center gap-1">
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ $aspiration->created_at->diffForHumans() }}
        </span>
    </div>

    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center mt-auto">

        <button type="button" onclick="handleUpvote({{ $aspiration->id }})" id="btn-upvote-{{ $aspiration->id }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors focus:outline-none">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.514" />
            </svg>
            <span id="count-{{ $aspiration->id }}">{{ $aspiration->support_count }}</span> Dukungan
        </button>

        <div class="flex items-center gap-3">
            <button type="button" onclick="openPinModal('edit', this)" data-id="{{ $aspiration->id }}"
                data-title="{{ $aspiration->title }}" data-category="{{ $aspiration->category }}"
                data-content="{{ $aspiration->content }}"
                class="text-xs font-medium text-gray-500 hover:text-blue-600 transition-colors">
                Edit
            </button>
            <span class="text-gray-300">|</span>
            <button type="button" onclick="openPinModal('delete', this)" data-id="{{ $aspiration->id }}"
                class="text-xs font-medium text-gray-500 hover:text-red-600 transition-colors">
                Hapus
            </button>
        </div>
    </div>
</div>