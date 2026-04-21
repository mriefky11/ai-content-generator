<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Pembuatan Konten') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('content.history.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <x-text-input name="search" type="text" class="block w-full" :value="$search"
                        placeholder="Cari berdasarkan topik, jenis, gaya bahasa, kata kunci, atau isi konten..." />
                    <x-primary-button>{{ __('Cari') }}</x-primary-button>
                </form>
            </div>

            @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                @forelse($histories as $history)
                <div class="border border-gray-200 rounded-lg p-4 space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $history->topic }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $history->content_type }} • {{ $history->tone }} • {{ $history->target_audience }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ $history->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('content.history.export', $history) }}"
                                class="px-3 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-500">
                                Unduh .txt
                            </a>
                            <button type="button" data-copy="{{ $history->id }}"
                                class="px-3 py-2 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700">
                                Salin
                            </button>
                            <form method="POST" action="{{ route('content.history.destroy', $history) }}"
                                onsubmit="return confirm('Hapus history ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-2 text-sm bg-red-600 text-white rounded-md hover:bg-red-500">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="text-sm text-gray-600">
                        <span class="font-medium">Kata kunci:</span> {{ $history->keywords ?: '-' }}
                    </div>

                    <div id="content-{{ $history->id }}" class="whitespace-pre-wrap text-gray-700 leading-relaxed">
                        {{ $history->result }}
                    </div>
                </div>
                @empty
                <p class="text-gray-600">Belum ada history generate.</p>
                @endforelse

                <div>
                    {{ $histories->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async function() {
                const id = this.getAttribute('data-copy');
                const text = document.getElementById(`content-${id}`).innerText;
                await navigator.clipboard.writeText(text);
                this.textContent = 'Tersalin';
                setTimeout(() => this.textContent = 'Salin', 1200);
            });
        });
    </script>
</x-app-layout>