<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Soal Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 p-4 rounded-md text-sm">
                        <strong class="font-bold">Gagal Menyimpan!</strong> Silakan periksa kembali isian form Anda.
                    </div>
                @endif
                
                <form action="{{ route('guru.bank-soal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="mapel_id" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" {{ old('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama }} ({{ $mapel->kode }})
                                </option>
                            @endforeach
                        </select>
                        @error('mapel_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tipe" class="block text-sm font-medium text-gray-700">Tipe Soal</label>
                            <select id="tipe" name="tipe" onchange="toggleOpsiJawaban(this.value)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="pilihan_ganda" {{ old('tipe') == 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda</option>
                                <option value="esai" {{ old('tipe') == 'esai' ? 'selected' : '' }}>Esai</option>
                            </select>
                            @error('tipe') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label whitespace-nowrap for="tingkat_kesulitan" class="block text-sm font-medium text-gray-700">Tingkat Kesulitan</label>
                            <select id="tingkat_kesulitan" name="tingkat_kesulitan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="mudah" {{ old('tingkat_kesulitan') == 'mudah' ? 'selected' : '' }}>Mudah</option>
                                <option value="sedang" {{ old('tingkat_kesulitan', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="sulit" {{ old('tingkat_kesulitan') == 'sulit' ? 'selected' : '' }}>Sulit</option>
                            </select>
                            @error('tingkat_kesulitan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pertanyaan" class="block text-sm font-medium text-gray-700 mb-2">Pertanyaan</label>
                        <div class="bg-white rounded-md shadow-sm">
                            <textarea id="pertanyaan" name="pertanyaan" class="w-full rounded-md border-gray-300">{{ old('pertanyaan') }}</textarea>
                        </div>
                        @error('pertanyaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-4">
                        <h3 class="font-semibold text-sm text-gray-700">Berkas Media Pendukung (Opsional)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Gambar (Max 2MB)</label>
                                <input type="file" name="gambar" accept="image/*" class="mt-1 block w-full text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Audio Listening (Max 10MB)</label>
                                <input type="file" name="audio" accept="audio/*" class="mt-1 block w-full text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Video (Max 20MB)</label>
                                <input type="file" name="video" accept="video/*" class="mt-1 block w-full text-xs">
                            </div>
                        </div>
                    </div>

                    <div id="section-opsi" class="space-y-4">
                        <h3 class="font-semibold text-sm text-gray-700 border-b pb-2">Opsi Jawaban & Kunci Jawaban</h3>
                        
                        <div class="space-y-3">
                            @foreach(range(0, 4) as $index)
                                @php $letter = chr(65 + $index); @endphp
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="jawaban_benar" value="{{ $index }}" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('jawaban_benar', '0') == $index ? 'checked' : '' }}>
                                    <span class="text-sm font-semibold text-gray-700">{{ $letter }}</span>
                                    <input type="text" name="opsi[{{ $index }}]" value="{{ old("opsi.$index") }}" placeholder="Teks opsi jawaban {{ $letter }}" class="input-opsi block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                @error("opsi.$index") <p class="text-red-500 text-xs ml-8">{{ $message }}</p> @enderror
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <a href="{{ route('guru.bank-soal.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-gray-700 rounded-md text-sm font-medium shadow-sm">
                            Simpan Soal
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <style>.ck-editor__editable_inline { min-height: 200px; }</style>
    <script>
        ClassicEditor
            .create(document.querySelector('#pertanyaan'), {
                placeholder: 'Tuliskan pertanyaan ujian di sini...'
            })
            .catch(error => { console.error(error); });

        function toggleOpsiJawaban(tipe) {
            const sectionOpsi = document.getElementById('section-opsi');
            const inputsOpsi = document.querySelectorAll('.input-opsi');
            
            if (tipe === 'esai') {
                sectionOpsi.classList.add('hidden');
                inputsOpsi.forEach(input => {
                    input.removeAttribute('required');
                    input.disabled = true;
                });
            } else {
                sectionOpsi.classList.remove('hidden');
                inputsOpsi.forEach(input => {
                    input.setAttribute('required', 'required');
                    input.disabled = false;
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleOpsiJawaban(document.getElementById('tipe').value);
        });
    </script>
</x-app-layout>