@extends('layouts.aplikasi')

@section('judul', 'Edit Postingan')

@section('isi')
{{-- Header --}}
<div class="mb-8 animate-fadeInUp">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-2 h-8 rounded-full bg-gradient-to-b from-amber-400 to-amber-600"></div>
        <h1 class="text-2xl md:text-3xl font-display font-bold text-white">Edit Postingan</h1>
    </div>
    <p class="text-white/40 text-sm ml-5">Perbarui artikel: <span class="text-forest-400">{{ Str::limit($postingan->judul, 50) }}</span></p>
</div>

{{-- Form Card --}}
<div class="max-w-3xl">
    <div class="glass rounded-2xl p-6 md:p-8 animate-fadeInUp delay-100">

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="text-red-400 text-sm flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                        {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('postingan.update', $postingan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="animate-fadeInUp delay-200" style="opacity:0">
                <label class="block text-sm font-medium text-white/60 mb-2">
                    <i data-lucide="type" class="w-4 h-4 inline mr-1"></i>
                    Judul Postingan <span class="text-red-400">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul', $postingan->judul) }}"
                       class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30"
                       placeholder="Tulis judul yang menarik..." required>
            </div>

            {{-- Isi --}}
            <div class="animate-fadeInUp delay-300" style="opacity:0">
                <label class="block text-sm font-medium text-white/60 mb-2">
                    <i data-lucide="align-left" class="w-4 h-4 inline mr-1"></i>
                    Isi Postingan <span class="text-red-400">*</span>
                </label>
                <textarea name="isi" rows="8"
                          class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30 resize-none"
                          placeholder="Tulis isi artikel Anda..." required>{{ old('isi', $postingan->isi) }}</textarea>
            </div>

            {{-- Gambar Saat Ini --}}
            <div class="animate-fadeInUp delay-400" style="opacity:0">
                <label class="block text-sm font-medium text-white/60 mb-2">
                    <i data-lucide="image" class="w-4 h-4 inline mr-1"></i>
                    Gambar Postingan
                </label>

                @if($postingan->gambar)
                    <div class="mb-4 glass-input rounded-xl p-4" id="gambarSaatIni">
                        <p class="text-xs text-white/40 mb-3">Gambar saat ini:</p>
                        <div class="relative inline-block">
                            <img src="{{ asset('storage/' . $postingan->gambar) }}"
                                 alt="Gambar postingan"
                                 class="max-h-48 rounded-lg shadow-lg"
                                 onerror="this.parentElement.parentElement.style.display='none'">
                        </div>
                        <div class="mt-3 flex items-center gap-3">
                            <label class="flex items-center gap-2 cursor-pointer text-sm text-red-400 hover:text-red-300 transition">
                                <input type="checkbox" name="hapus_gambar" value="1" id="checkHapusGambar"
                                       class="rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500"
                                       onchange="toggleHapusGambar()">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                Hapus gambar ini
                            </label>
                        </div>
                    </div>
                @endif

                {{-- Upload Gambar Baru --}}
                <div id="uploadArea">
                    <p class="text-xs text-white/40 mb-2">{{ $postingan->gambar ? 'Ganti dengan gambar baru (opsional):' : 'Upload gambar (opsional):' }}</p>
                    <div class="glass-input rounded-xl p-6 text-center cursor-pointer hover:bg-white/10 transition-all duration-300 relative"
                         id="dropZone"
                         onclick="document.getElementById('inputGambar').click()">
                        <input type="file" name="gambar" id="inputGambar"
                               accept="image/jpeg,image/jpg,image/png"
                               class="hidden"
                               onchange="previewGambar(this)">

                        <div id="uploadPlaceholder">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-forest-500/10 flex items-center justify-center mb-3">
                                <i data-lucide="upload-cloud" class="w-6 h-6 text-forest-400"></i>
                            </div>
                            <p class="text-white/50 text-sm font-medium mb-1">Klik atau seret gambar ke sini</p>
                            <p class="text-white/30 text-xs">Format: JPG, JPEG, PNG &bull; Maksimal: 2MB</p>
                        </div>

                        <div id="previewContainer" class="hidden">
                            <img id="previewImage" class="max-h-48 mx-auto rounded-xl shadow-lg mb-3" alt="Preview">
                            <p id="namaFile" class="text-forest-400 text-sm font-medium"></p>
                            <button type="button" onclick="hapusGambarBaru(event)"
                                    class="mt-2 text-red-400 text-xs hover:text-red-300 transition inline-flex items-center gap-1">
                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                Batalkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center gap-4 pt-4 animate-fadeInUp delay-500" style="opacity:0">
                <button type="submit" class="btn-glow flex-1 py-3 rounded-xl text-white font-semibold text-sm tracking-wide inline-flex items-center justify-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Simpan Perubahan
                </button>
                <a href="/beranda" class="glass-input px-6 py-3 rounded-xl text-white/60 hover:text-white font-medium text-sm text-center transition inline-flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewGambar(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar!',
                    text: 'Ukuran gambar maksimal 2MB.',
                    background: 'rgba(80, 10, 10, 0.95)',
                    color: '#fff',
                    confirmButtonColor: '#ef4444'
                });
                input.value = '';
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Tidak Valid!',
                    text: 'Hanya file JPG, JPEG, dan PNG yang diperbolehkan.',
                    background: 'rgba(80, 10, 10, 0.95)',
                    color: '#fff',
                    confirmButtonColor: '#ef4444'
                });
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('namaFile').textContent = file.name;
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('previewContainer').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    function hapusGambarBaru(event) {
        event.stopPropagation();
        document.getElementById('inputGambar').value = '';
        document.getElementById('uploadPlaceholder').classList.remove('hidden');
        document.getElementById('previewContainer').classList.add('hidden');
    }

    function toggleHapusGambar() {
        const checked = document.getElementById('checkHapusGambar').checked;
        const uploadArea = document.getElementById('uploadArea');
        if (checked) {
            uploadArea.style.opacity = '0.3';
            uploadArea.style.pointerEvents = 'none';
        } else {
            uploadArea.style.opacity = '1';
            uploadArea.style.pointerEvents = 'auto';
        }
    }

    // Drag and drop
    const dropZone = document.getElementById('dropZone');
    if (dropZone) {
        ['dragover', 'dragenter'].forEach(evt => {
            dropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropZone.classList.add('bg-white/10', 'border-forest-500/40');
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            dropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropZone.classList.remove('bg-white/10', 'border-forest-500/40');
            });
        });
        dropZone.addEventListener('drop', (e) => {
            const input = document.getElementById('inputGambar');
            input.files = e.dataTransfer.files;
            previewGambar(input);
        });
    }
</script>
@endpush