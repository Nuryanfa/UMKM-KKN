@extends('layouts.admin')

@section('title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM - Panel Admin')
@section('page_title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM')
@section('header_title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.umkms.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar UMKM
    </a>
</div>

<form action="{{ isset($umkm) ? route('admin.umkms.update', $umkm) : route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6 max-w-3xl">
    @csrf
    @if(isset($umkm))
        @method('PUT')
    @endif

    {{-- Section 1: Identitas UMKM --}}
    <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
        <h3 class="font-display text-title-lg text-on-surface mb-6 flex items-center gap-2 pb-4 border-b border-border-low-contrast">
            <span class="material-symbols-outlined text-primary text-[20px]">storefront</span>
            Identitas UMKM
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="nama_umkm">Nama UMKM <span class="text-error">*</span></label>
                <input id="nama_umkm" name="nama_umkm" type="text" required
                    value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}"
                    placeholder="Masukkan nama UMKM"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                @error('nama_umkm') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="pemilik">Nama Pemilik <span class="text-error">*</span></label>
                <input id="pemilik" name="pemilik" type="text" required
                    value="{{ old('pemilik', $umkm->pemilik ?? '') }}"
                    placeholder="Nama pemilik"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                @error('pemilik') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                @php $categories = \App\Models\Category::where('is_active', true)->pluck('nama', 'id')->toArray(); @endphp
                <label class="font-label-md text-label-md text-on-surface" for="category_id">Kategori Utama <span class="text-error">*</span></label>
                <select id="category_id" name="category_id" required
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none">
                    <option value="" disabled {{ !isset($umkm) ? 'selected' : '' }}>Pilih Kategori</option>
                    @foreach($categories as $id => $nama)
                        <option value="{{ $id }}" {{ old('category_id', $umkm->category_id ?? '') == $id ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="tahun_berdiri">Tahun Berdiri</label>
                <input id="tahun_berdiri" name="tahun_berdiri" type="number" min="1900" max="{{ date('Y') }}"
                    value="{{ old('tahun_berdiri', $umkm->tahun_berdiri ?? '') }}"
                    placeholder="Contoh: 2018"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                @error('tahun_berdiri') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="whatsapp">Nomor WhatsApp <span class="text-error">*</span></label>
                <input id="whatsapp" name="whatsapp" type="text" required
                    value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}"
                    placeholder="Contoh: 628123456789"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                @error('whatsapp') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="telepon">Nomor Telepon</label>
                <input id="telepon" name="telepon" type="text"
                    value="{{ old('telepon', $umkm->telepon ?? '') }}"
                    placeholder="Contoh: 021-1234567"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                @error('telepon') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-2 mt-6">
            <label class="font-label-md text-label-md text-on-surface" for="jam_operasional">Jam Operasional</label>
            <input id="jam_operasional" name="jam_operasional" type="text"
                value="{{ old('jam_operasional', $umkm->jam_operasional ?? '') }}"
                placeholder="Contoh: Senin–Sabtu, 08.00–17.00 WIB"
                class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
            @error('jam_operasional') <span class="text-error text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Section 2: Deskripsi & Kisah --}}
    <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
        <h3 class="font-display text-title-lg text-on-surface mb-6 flex items-center gap-2 pb-4 border-b border-border-low-contrast">
            <span class="material-symbols-outlined text-primary text-[20px]">auto_stories</span>
            Deskripsi & Kisah Usaha
        </h3>

        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="deskripsi">Deskripsi Singkat <span class="text-error">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow"
                    placeholder="Tuliskan deskripsi singkat tentang UMKM (maks. 2–3 kalimat)...">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>
                @error('deskripsi') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="kisah_usaha">
                    Kisah Usaha
                    <span class="text-on-surface-variant text-xs font-normal ml-1">(Ditampilkan di halaman profil publik)</span>
                </label>
                <textarea id="kisah_usaha" name="kisah_usaha" rows="5"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow"
                    placeholder="Ceritakan kisah di balik usaha ini. Misal: sejak kapan berdiri, bahan baku dari mana, keunikan produk, dsb. Kisah yang baik membangun kepercayaan pembeli...">{{ old('kisah_usaha', $umkm->kisah_usaha ?? '') }}</textarea>
                <p class="text-label-sm text-on-surface-variant"><span class="material-symbols-outlined text-[14px] align-middle mr-1">lightbulb</span>Tip: Kisah yang personal dan jujur terbukti meningkatkan kepercayaan pembeli.</p>
                @error('kisah_usaha') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- Section 3: Lokasi --}}
    <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
        <h3 class="font-display text-title-lg text-on-surface mb-6 flex items-center gap-2 pb-4 border-b border-border-low-contrast">
            <span class="material-symbols-outlined text-primary text-[20px]">location_on</span>
            Lokasi
        </h3>

        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="alamat">Alamat Lengkap <span class="text-error">*</span></label>
                <textarea id="alamat" name="alamat" rows="2"
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow"
                    placeholder="Tulis alamat lengkap UMKM...">{{ old('alamat', $umkm->alamat ?? '') }}</textarea>
                @error('alamat') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface" for="maps_embed">Google Maps Embed URL</label>
                <input id="maps_embed" name="maps_embed" type="url"
                    value="{{ old('maps_embed', $umkm->maps_embed ?? '') }}"
                    placeholder="https://www.google.com/maps/embed?..."
                    class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
                <p class="text-label-sm text-on-surface-variant">Buka Google Maps → Share → Embed a map → salin URL dari atribut src="..."</p>
                @error('maps_embed') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- Section 4: Media & Status --}}
    <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
        <h3 class="font-display text-title-lg text-on-surface mb-6 flex items-center gap-2 pb-4 border-b border-border-low-contrast">
            <span class="material-symbols-outlined text-primary text-[20px]">photo_camera</span>
            Media & Status
        </h3>

        <div class="flex flex-col gap-6">
            {{-- Foto UMKM --}}
            <div class="flex flex-col gap-2">
                <label class="font-label-md text-label-md text-on-surface">Foto UMKM / Logo</label>
                @if(isset($umkm) && $umkm->foto_umkm)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $umkm->foto_umkm) }}" alt="Foto UMKM"
                             class="w-20 h-20 rounded-xl object-cover border border-border-low-contrast">
                        <span class="text-label-sm text-on-surface-variant">Foto saat ini. Upload foto baru untuk menggantinya.</span>
                    </div>
                @endif
                <input type="file" name="foto_umkm" accept="image/*"
                    class="w-full px-4 py-3 bg-soft-beige border border-dashed border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                <span class="text-label-sm text-on-surface-variant">Disarankan rasio 1:1 atau 16:9. Maks. 2MB. Format JPG/PNG/WEBP.</span>
                @error('foto_umkm') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            {{-- Status & Verifikasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label class="font-label-md text-label-md text-on-surface" for="status">Status UMKM <span class="text-error">*</span></label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg text-body-md focus:ring-2 focus:ring-primary focus:outline-none">
                        <option value="aktif" {{ old('status', $umkm->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $umkm->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <span class="text-error text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Verifikasi Toggle --}}
                <div class="flex flex-col gap-2">
                    <label class="font-label-md text-label-md text-on-surface">Status Verifikasi</label>
                    <label class="flex items-center gap-3 bg-soft-beige rounded-lg px-4 py-3 cursor-pointer border border-border-low-contrast hover:border-primary transition-colors">
                        <input type="hidden" name="is_verified" value="0">
                        <input type="checkbox" name="is_verified" value="1" id="is_verified"
                            {{ old('is_verified', $umkm->is_verified ?? false) ? 'checked' : '' }}
                            class="w-5 h-5 rounded text-primary focus:ring-primary focus:ring-offset-0 border-border-low-contrast cursor-pointer">
                        <div>
                            <p class="font-semibold text-body-md text-on-surface">Terverifikasi Karang Taruna</p>
                            <p class="text-label-sm text-on-surface-variant">Tampilkan badge verifikasi di profil publik</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.umkms.index') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-border-low-contrast text-on-surface font-semibold text-label-md hover:bg-soft-beige transition-colors">
            Batal
        </a>
        <button type="submit"
            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold text-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
            <span class="material-symbols-outlined text-[18px]">save</span>
            {{ isset($umkm) ? 'Simpan Perubahan' : 'Tambah UMKM' }}
        </button>
    </div>
</form>
@endsection
