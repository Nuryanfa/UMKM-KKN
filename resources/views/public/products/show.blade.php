@extends('layouts.app')

@section('title', $product->nama_produk . ' — ' . ($product->umkm->nama_umkm ?? setting('nama_desa', 'Desa Mandiri')))
@section('description', Str::limit(strip_tags($product->deskripsi), 155))
@section('og_image', $product->foto_produk ? asset('storage/' . $product->foto_produk) : asset('images/og-default.jpg'))

@section('schema_org')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "{{ addslashes($product->nama_produk) }}",
  "description": "{{ addslashes(Str::limit(strip_tags($product->deskripsi), 200)) }}",
  "image": "{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : asset('images/og-default.jpg') }}",
  "url": "{{ route('products.show', $product->slug) }}",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "IDR",
    "price": "{{ $product->harga ?? 0 }}",
    "availability": "{{ $product->stok_status === 'tersedia' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
    "url": "{{ route('products.show', $product->slug) }}"
  },
  @if($product->umkm)
  "brand": {
    "@type": "Brand",
    "name": "{{ addslashes($product->umkm->nama_umkm) }}"
  },
  "seller": {
    "@type": "LocalBusiness",
    "name": "{{ addslashes($product->umkm->nama_umkm) }}",
    "address": "{{ addslashes($product->umkm->alamat ?? '') }}",
    "telephone": "{{ $product->umkm->whatsapp ?? '' }}",
    "url": "{{ route('umkms.show', $product->umkm->slug) }}"
  }
  @endif
}
</script>
@endsection

@section('content')
<div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap w-full">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-stack-lg">
        <ol class="flex items-center space-x-2 font-label-md text-label-md text-on-surface-variant">
            <li><a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a></li>
            <li><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
            <li><a class="hover:text-primary transition-colors" href="{{ route('products.index', ['category' => $product->category->slug ?? '']) }}">{{ $product->category->nama ?? 'Umum' }}</a></li>
            <li><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
            <li aria-current="page" class="text-primary font-bold line-clamp-1">{{ $product->nama_produk }}</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="bg-primary-container text-on-primary-container p-4 rounded-xl mb-stack-md flex items-center gap-2 shadow-soft">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Product Details 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-section-gap">
        <!-- Left Column: Image Gallery -->
        <div class="lg:col-span-7 flex flex-col gap-stack-sm">
            <div class="w-full bg-white rounded-2xl shadow-soft border border-border-low-contrast overflow-hidden aspect-[4/3] relative">
                <img id="main-product-image" src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover" />
            </div>

            <!-- Thumbnails -->
            @if($product->images && $product->images->count() > 0)
            <div class="grid grid-cols-4 sm:grid-cols-6 gap-stack-sm mt-2">
                @if($product->foto_produk)
                <div class="gallery-thumbnail active bg-white rounded-xl shadow-soft border-2 border-primary overflow-hidden aspect-square cursor-pointer transition-shadow hover:shadow-soft-hover" onclick="updateMainImage('{{ asset('storage/' . $product->foto_produk) }}', this)">
                    <img src="{{ asset('storage/' . $product->foto_produk) }}" class="w-full h-full object-cover" alt="Thumbnail Utama" />
                </div>
                @endif
                
                @foreach($product->images as $img)
                <div class="gallery-thumbnail bg-white rounded-xl shadow-soft border-2 border-transparent overflow-hidden aspect-square cursor-pointer transition-shadow hover:shadow-soft-hover opacity-60 hover:opacity-100" onclick="updateMainImage('{{ asset('storage/' . $img->image_path) }}', this)">
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover" alt="Thumbnail" />
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Right Column: Content -->
        <div class="lg:col-span-5 flex flex-col pt-stack-sm lg:pt-0">
            <div class="mb-stack-md">
                <span class="inline-block px-3 py-1 bg-primary/10 text-primary font-label-sm text-label-sm rounded-full mb-stack-sm">{{ $product->category->nama ?? 'Umum' }}</span>
                <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-stack-sm">{{ $product->nama_produk }}</h1>
                <p class="font-display-lg text-display-lg text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                <p class="font-body-md text-secondary mt-1">/ {{ $product->satuan }}</p>
            </div>

            <div class="flex items-center gap-2 mb-stack-lg">
                <span class="w-3 h-3 rounded-full bg-success"></span>
                <span class="font-label-md text-label-md text-on-surface-variant">Tersedia</span>
            </div>

            <div class="mb-stack-lg pb-stack-lg border-b border-border-low-contrast">
                <p class="font-body-md text-body-md text-on-surface-variant mb-2 whitespace-pre-wrap leading-relaxed">{{ $product->deskripsi }}</p>
            </div>

            <!-- Seller Profile -->
            @if($product->umkm)
            <a href="{{ route('umkms.show', $product->umkm->slug) }}"
               class="flex items-center gap-4 mb-stack-lg bg-soft-beige p-stack-md rounded-xl border border-border-low-contrast hover:border-primary/40 hover:bg-primary/5 transition-all group">
                <div class="w-14 h-14 rounded-xl bg-white flex-shrink-0 overflow-hidden border border-border-low-contrast shadow-sm">
                    <img src="{{ $product->umkm->getFotoUrl() }}" alt="{{ $product->umkm->nama_umkm }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-grow min-w-0">
                    <div class="flex items-center gap-1.5 mb-0.5">
                        <p class="font-semibold text-title-md text-on-surface line-clamp-1">{{ $product->umkm->nama_umkm }}</p>
                        @if($product->umkm->is_verified)
                            <span class="material-symbols-outlined text-[14px] text-primary" title="Terverifikasi">verified</span>
                        @endif
                    </div>
                    <p class="text-label-sm text-on-surface-variant">{{ $product->umkm->pemilik ?? '' }}</p>
                    @if($product->umkm->tahun_berdiri)
                        <p class="text-label-sm text-on-surface-variant">Berdiri sejak {{ $product->umkm->tahun_berdiri }}</p>
                    @endif
                </div>
                <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors text-[20px] shrink-0">chevron_right</span>
            </a>
            @endif

            <!-- CTAs -->
            <div x-data="cartForm()" class="mt-auto flex flex-col gap-stack-sm md:static md:bg-transparent fixed bottom-0 left-0 right-0 z-50 bg-white p-4 border-t border-border-low-contrast md:p-0 md:border-t-0 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] md:shadow-none pb-safe">
                <!-- Modal Konfirmasi -->
                <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;" x-transition>
                    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-xl" @click.away="showModal = false">
                        <div class="flex items-center gap-4 text-error mb-4">
                            <span class="material-symbols-outlined text-4xl">warning</span>
                            <h3 class="text-title-lg font-title-lg">Beda UMKM</h3>
                        </div>
                        <p class="text-body-md text-on-surface-variant mb-6">
                            Keranjang Anda saat ini berisi produk dari <strong x-text="currentUmkm"></strong>. 
                            Anda hanya dapat memesan dari satu UMKM dalam satu transaksi.
                            <br><br>
                            Apakah Anda ingin mengosongkan keranjang dan beralih berbelanja di <strong x-text="newUmkm"></strong>?
                        </p>
                        <div class="flex gap-4 justify-end">
                            <button @click="showModal = false" class="px-4 py-2 font-label-md text-primary hover:bg-soft-beige rounded-xl transition-colors">Batal</button>
                            <button @click="forceReplaceCart()" class="px-4 py-2 bg-primary text-white font-label-md rounded-xl hover:bg-primary-container transition-colors shadow-soft">Ya, Ganti UMKM</button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between bg-soft-beige rounded-xl p-3 border border-border-low-contrast mb-2 md:mb-2 mb-0">
                    <span class="font-label-md text-secondary ml-2">Jumlah:</span>
                    <div class="flex items-center gap-4 bg-white border border-border-low-contrast rounded-lg p-1">
                        <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="w-8 h-8 flex items-center justify-center rounded text-primary hover:bg-soft-beige transition-colors">-</button>
                        <input type="number" x-model="quantity" min="1" class="w-12 text-center border-none font-bold text-body-md focus:ring-0 p-0 bg-transparent">
                        <button type="button" @click="quantity++" class="w-8 h-8 flex items-center justify-center rounded text-primary hover:bg-soft-beige transition-colors">+</button>
                    </div>
                </div>

                <div class="flex flex-row md:flex-col gap-2">
                    <button @click="addToCart()" :disabled="loading" class="flex-1 py-3 md:py-4 rounded-xl font-label-md text-label-md text-white bg-primary hover:bg-primary-dark disabled:opacity-50 transition-colors shadow-soft hover:shadow-soft-hover flex items-center justify-center gap-2 active:scale-[0.98]">
                        <span class="material-symbols-outlined" x-text="loading ? 'hourglass_empty' : 'add_shopping_cart'"></span>
                        <span x-text="loading ? 'Memproses...' : 'Tambah'" class="md:hidden"></span>
                        <span x-text="loading ? 'Memproses...' : 'Tambah ke Keranjang'" class="hidden md:inline"></span>
                    </button>

                    {{-- WhatsApp langsung ke UMKM --}}
                    @if($product->umkm && $product->umkm->whatsapp)
                    <a href="{{ $product->whatsappOrderUrl() }}" target="_blank" title="Tanya via WhatsApp"
                       class="w-12 h-12 md:w-full md:h-auto md:py-4 rounded-xl font-label-md text-label-md text-primary bg-primary/10 md:bg-transparent md:border md:border-primary hover:bg-soft-beige transition-colors flex items-center justify-center gap-2 active:scale-[0.98] flex-shrink-0">
                        <span class="material-symbols-outlined hidden md:block">chat</span>
                        {{-- WA Icon for mobile --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:hidden" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                        </svg>
                        <span class="hidden md:inline">Tanya via WhatsApp</span>
                    </a>
                    @else
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('kontak_telepon', '081234567890')) }}?text={{ urlencode('Halo, saya ingin bertanya tentang produk ' . $product->nama_produk) }}" target="_blank" title="Tanya via WhatsApp"
                       class="w-12 h-12 md:w-full md:h-auto md:py-4 rounded-xl font-label-md text-label-md text-primary bg-primary/10 md:bg-transparent md:border md:border-primary hover:bg-soft-beige transition-colors flex items-center justify-center gap-2 active:scale-[0.98] flex-shrink-0">
                        <span class="material-symbols-outlined hidden md:block">chat</span>
                        {{-- WA Icon for mobile --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:hidden" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                        </svg>
                        <span class="hidden md:inline">Tanya via WhatsApp</span>
                    </a>
                    @endif
                </div>

                {{-- Share & QR section --}}
                <div class="flex gap-2 pt-2 border-t border-border-low-contrast">
                    <button onclick="shareProduct()" title="Bagikan Produk"
                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-border-low-contrast text-on-surface-variant hover:border-primary hover:text-primary transition-all text-label-sm font-semibold active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">share</span>
                        Bagikan
                    </button>
                    <button onclick="toggleQr()" title="QR Code Produk"
                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-border-low-contrast text-on-surface-variant hover:border-primary hover:text-primary transition-all text-label-sm font-semibold active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">qr_code</span>
                        QR Code
                    </button>
                    <a href="https://wa.me/?text={{ urlencode($product->nama_produk . ' — Produk UMKM Desa. Cek di sini: ' . route('products.show', $product->slug)) }}"
                       target="_blank" title="Bagikan via WhatsApp"
                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-border-low-contrast text-on-surface-variant hover:border-[#25D366] hover:text-[#25D366] transition-all text-label-sm font-semibold active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        WA
                    </a>
                </div>

                {{-- QR Panel (hidden by default) --}}
                <div id="qr-panel" class="hidden bg-soft-beige rounded-xl p-4 border border-border-low-contrast text-center">
                    <p class="text-label-sm text-on-surface-variant mb-3">Scan QR untuk membuka halaman produk ini</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(route('products.show', $product->slug)) }}&format=png&color=1F4D2C&bgcolor=FFFFFF"
                         alt="QR Code {{ $product->nama_produk }}" class="mx-auto rounded-lg" loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Section -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <section class="mt-section-gap pt-stack-lg border-t border-border-low-contrast">
        <h2 class="font-headline-md text-headline-md text-primary mb-stack-lg">Produk Serupa dari Desa</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            @foreach($relatedProducts as $related)
            <a href="{{ route('products.show', $related->slug) }}" class="bg-white rounded-2xl shadow-soft border border-border-low-contrast overflow-hidden hover:shadow-soft-hover transition-all hover:-translate-y-1 flex flex-col group">
                <div class="aspect-square relative bg-surface-container-low overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $related->getFotoUrl() }}" alt="{{ $related->nama_produk }}">
                </div>
                <div class="p-stack-md flex flex-col flex-grow">
                    <span class="font-label-sm text-label-sm text-on-surface-variant mb-1">{{ $related->category->nama ?? 'Umum' }}</span>
                    <h3 class="font-title-lg text-title-lg text-primary mb-2 line-clamp-2">{{ $related->nama_produk }}</h3>
                    <p class="font-label-md text-label-md text-primary mt-auto">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function updateMainImage(src, btn) {
        document.getElementById('main-product-image').src = src;
        
        // Update active state
        document.querySelectorAll('.gallery-thumbnail').forEach(el => {
            el.classList.remove('border-primary');
            el.classList.add('border-transparent');
            el.classList.add('opacity-60');
        });
        
        btn.classList.remove('border-transparent');
        btn.classList.add('border-primary');
        btn.classList.remove('opacity-60');
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('cartForm', () => ({
            productId: {{ $product->id }},
            quantity: 1,
            loading: false,
            showModal: false,
            currentUmkm: '',
            newUmkm: '',
            
            async addToCart() {
                this.loading = true;
                
                try {
                    const response = await fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            product_id: this.productId,
                            quantity: this.quantity
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.status === 'conflict') {
                        this.currentUmkm = data.current_umkm;
                        this.newUmkm = data.new_umkm;
                        this.showModal = true;
                    } else if (data.status === 'success') {
                        // Redirect or show success
                        window.location.href = '{{ route("cart.index") }}';
                    } else {
                        alert(data.message || 'Terjadi kesalahan.');
                    }
                } catch (error) {
                    alert('Terjadi kesalahan koneksi.');
                } finally {
                    this.loading = false;
                }
            },
            
            async forceReplaceCart() {
                this.loading = true;
                this.showModal = false;
                
                try {
                    const response = await fetch('{{ route("cart.replace") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            product_id: this.productId,
                            quantity: this.quantity
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.status === 'success') {
                        window.location.href = '{{ route("cart.index") }}';
                    } else {
                        alert(data.message || 'Terjadi kesalahan.');
                    }
                } catch (error) {
                    alert('Terjadi kesalahan koneksi.');
                } finally {
                    this.loading = false;
                }
            }
        }));
    });
</script>

<script>
async function shareProduct() {
    const url  = '{{ route("products.show", $product->slug) }}';
    const title = '{{ addslashes($product->nama_produk) }}';
    const text  = 'Produk UMKM Desa yang keren: ' + title;

    if (navigator.share) {
        try {
            await navigator.share({ title, text, url });
        } catch(e) {}
    } else {
        await copyToClipboard(url);
    }
}

function toggleQr() {
    const panel = document.getElementById('qr-panel');
    panel.classList.toggle('hidden');
}

async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        showToast('✓ Tautan disalin!');
    } catch(e) {
        alert('Tautan: ' + text);
    }
}

function showToast(msg) {
    const t = document.createElement('div');
    t.textContent = msg;
    t.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 bg-on-surface text-white text-label-md px-5 py-3 rounded-full shadow-xl z-50 transition-all';
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}
</script>
@endpush
