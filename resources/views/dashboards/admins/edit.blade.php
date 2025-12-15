<x-layouts.dashboard-layout>
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-5 py-4 sm:px-6 sm:py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                Edit Data Kuliner
            </h3>
        </div>
        <div class="space-y-6 border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">
            <form action="{{ route('admin.update', $kuliner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- Elements -->
                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Kuliner
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kuliner->nama) }}" placeholder="Masukan Nama Kuliner" required minlength="3" maxlength="100" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('nama')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="kategori" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kategori Kuliner
                    </label>
                    <input type="text" name="kategori" id="kategori" placeholder="Contoh Timlo" value="{{ old('kategori', $kuliner->kategori) }}" required minlength="3" maxlength="100" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('kategori')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="rating" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rating
                    </label>
                    <input type="text" name="rating" id="rating" placeholder="Contoh 4.5" value="{{ old('rating', $kuliner->rating) }}" required minlength="1" maxlength="3" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('rating')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="harga_min" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Harga Minimal
                    </label>
                    <input type="text" name="harga_min" id="harga_min" placeholder="Contoh 10000" value="{{ old('harga_min', $kuliner->harga_min) }}" required minlength="3" maxlength="100" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('harga_min')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="harga_max" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Harga Maximal
                    </label>
                    <input type="text" name="harga_max" id="harga_max" placeholder="Contoh 50000" value="{{ old('harga_max', $kuliner->harga_max) }}" required minlength="3" maxlength="100" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('harga_max')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="lokasi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Lokasi
                    </label>
                    <input type="text" name="lokasi" id="lokasi" placeholder="Contoh Jl. Abdul Muis No.32A" value="{{ old('lokasi', $kuliner->lokasi) }}" required minlength="3" maxlength="100" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('lokasi')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="waktu_buka" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Waktu Buka
                    </label>
                    <div class="relative">
                        <input type="time" name="waktu_buka" id="waktu_buka" placeholder="21:00" value="{{ old('waktu_buka', $kuliner->waktu_buka) }}" onclick=" this.showPicker()" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z" fill=""></path>
                            </svg>
                        </span>
                        @error('waktu_buka')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Elements -->
                <div>
                    <label for="waktu_tutup" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Waktu Tutup
                    </label>
                    <div class="relative">
                        <input type="time" name="waktu_tutup" id="waktu_tutup" placeholder="21:00" value="{{ old('waktu_tutup', $kuliner->waktu_tutup) }}" onclick=" this.showPicker()" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z" fill=""></path>
                            </svg>
                        </span>
                        @error('waktu_tutup')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Elements -->
                <div>
                    <label for="maps_link" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Link Google Maps
                    </label>
                    <input type="text" name="maps_link" id="maps_link" placeholder="Contoh https://www.google.com/maps/......" value="{{ old('maps_link', $kuliner->maps_link) }}" required minlength="3" maxlength="500" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('maps_link')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Elements -->
                <div>
                    <label for="link_pesan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Link Pesan GoFood
                    </label>
                    <input type="text" name="link_pesan" id="link_pesan" placeholder="Contoh https://www.gofood.com/......" value="{{ old('link_pesan', $kuliner->link_pesan) }}" required minlength="3" maxlength="500" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('link_pesan')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="link_foto" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Upload Gambar
                    </label>

                    <input type="file" name="link_foto" id="link_foto" class="focus:border-ring-brand-300 shadow-theme-xs focus:file:ring-brand-300 h-11 w-full overflow-hidden rounded-lg border border-gray-300 bg-transparent text-sm text-gray-500 transition-colors file:mr-5 file:border-collapse file:cursor-pointer file:rounded-l-lg file:border-0 file:border-r file:border-solid file:border-gray-200 file:bg-gray-50 file:py-3 file:pr-3 file:pl-3.5 file:text-sm file:text-gray-700 placeholder:text-gray-400 hover:file:bg-gray-100 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400  dark:file:border-gray-800 dark:file:bg-white/[0.03] dark:file:text-gray-400 dark:placeholder:text-gray-400" accept="image/*">

                    @error('link_foto')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror

                    <!-- Photo Container -->
                    <div class="space-y-4 mt-2">
                        <!-- Current Photo -->
                        @if($kuliner->link_foto)
                        <div id="old-image" class="relative group">
                            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                                <img src="{{ $kuliner->foto_url }}" alt="Current Photo" class="w-full h-64 object-contain object-center p-1 transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="absolute bottom-3 left-3 bg-white/90 dark:bg-gray-800/90 px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm">
                                Foto Saat Ini
                            </div>
                        </div>
                        @endif

                        <!-- Image Preview -->
                        <div id="image-preview" class="hidden">
                            <div class="relative group">
                                <div class="overflow-hidden rounded-xl border-2 border-dashed border-blue-200 dark:border-blue-800/50 bg-gray-50 dark:bg-gray-700/30">
                                    <img id="preview-image" src="#" alt="Preview Foto Baru" class="w-full h-64 object-contain object-center p-1">
                                </div>
                                <div class="absolute bottom-3 left-3 bg-white/90 dark:bg-gray-800/90 px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm">
                                    Preview Foto Baru
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Tombol Submit -->
                <div class="text-center mt-6">
                    <button type="submit" class="text-theme-sm shadow-theme-xs inline-flex h-10 items-center gap-2 rounded-lg border border-gray-300 bg-sky-600 px-4 py-2.5 font-medium text-white hover:bg-sky-800 hover:text-sky-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                        Simpan
                    </button>
                    <a href="{{ route('admin.index') }}" class="text-theme-sm shadow-theme-xs inline-flex h-10 items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 font-medium text-gray-700 hover:bg-sky-600 hover:text-sky-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                        Batal
                    </a>
                </div>
            </form>
            <script>
                // Preview image
                document.getElementById('link_foto').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('image-preview').style.display = 'block';
                            document.getElementById('preview-image').src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                });

                document.getElementById('link_foto').addEventListener('change', function(event) {
                    const [file] = event.target.files;
                    if (file) {
                        // Tampilkan preview image baru
                        const preview = document.getElementById('image-preview');
                        const img = document.getElementById('preview-image');
                        img.src = URL.createObjectURL(file);
                        preview.style.display = 'block';

                        // Sembunyikan foto lama jika ada
                        const oldImage = document.getElementById('old-image');
                        if (oldImage) {
                            oldImage.style.display = 'none';
                        }
                    }
                });

            </script>
        </div>
    </div>
</x-layouts.dashboard-layout>
