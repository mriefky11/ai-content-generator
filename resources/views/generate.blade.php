<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Generator Konten AI') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('content.generate.store') }}" id="generateForm" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="content_type" :value="__('Jenis Konten')" />
                            <x-text-input id="content_type" name="content_type" type="text" class="mt-1 block w-full"
                                placeholder="Artikel blog, iklan, email..." :value="old('content_type')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('content_type')" />
                        </div>

                        <div>
                            <x-input-label for="tone" :value="__('Gaya Bahasa')" />
                            <x-text-input id="tone" name="tone" type="text" class="mt-1 block w-full"
                                placeholder="Formal, santai, persuasif..." :value="old('tone')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tone')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="topic" :value="__('Topik / Subjek')" />
                        <x-text-input id="topic" name="topic" type="text" class="mt-1 block w-full"
                            placeholder="Isi topik yang ingin dibuat" :value="old('topic')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('topic')" />
                    </div>

                    <div>
                        <x-input-label for="keywords" :value="__('Kata Kunci (opsional)')" />
                        <textarea id="keywords" name="keywords"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            rows="2" placeholder="keyword 1, keyword 2">{{ old('keywords') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('keywords')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="target_audience" :value="__('Target Audiens')" />
                            <x-text-input id="target_audience" name="target_audience" type="text" class="mt-1 block w-full"
                                placeholder="Mahasiswa, pebisnis, pemula..." :value="old('target_audience')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('target_audience')" />
                        </div>

                        <div>
                            <x-input-label for="max_words" :value="__('Batas Kata (opsional)')" />
                            <x-text-input id="max_words" name="max_words" type="number" class="mt-1 block w-full"
                                :value="old('max_words')" min="50" max="2000" />
                            <x-input-error class="mt-2" :messages="$errors->get('max_words')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button id="submitBtn">{{ __('Buat Konten') }}</x-primary-button>
                        <a href="{{ route('content.history.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                            Lihat history
                        </a>
                    </div>
                </form>
            </div>

            @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
                {{ session('error') }}
            </div>
            @endif

            @if (session('result'))
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Hasil Konten</h3>
                    <button id="copyBtn" type="button"
                        class="px-3 py-2 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700">
                        Salin
                    </button>
                </div>
                <div id="generatedText" class="whitespace-pre-wrap text-gray-700 leading-relaxed">{{ session('result') }}</div>
            </div>
            @endif
        </div>
    </div>

    <script>
        const form = document.getElementById('generateForm');
        if (form) {
            form.addEventListener('submit', function() {
                const btn = document.getElementById('submitBtn');
                btn.textContent = 'Sedang membuat...';
                btn.disabled = true;
            });
        }

        const copyBtn = document.getElementById('copyBtn');
        if (copyBtn) {
            copyBtn.addEventListener('click', async function() {
                const text = document.getElementById('generatedText').innerText;
                await navigator.clipboard.writeText(text);
                copyBtn.textContent = 'Tersalin';
                setTimeout(() => copyBtn.textContent = 'Salin', 1200);
            });
        }
    </script>
</x-app-layout>