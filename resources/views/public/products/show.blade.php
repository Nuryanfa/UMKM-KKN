@extends('layouts.app')

@section('title', $product->nama_produk . ' - ' . setting('nama_desa', 'Desa Mandiri'))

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
            <div class="flex items-center gap-stack-md mb-stack-lg bg-soft-beige p-stack-md rounded-xl border border-border-low-contrast">
                <div class="w-12 h-12 rounded-full bg-white flex-shrink-0 flex items-center justify-center overflow-hidden border border-border-low-contrast">
                    <span class="material-symbols-outlined text-primary">storefront</span>
                </div>
                <div>
                    <p class="font-title-lg text-title-lg text-primary">{{ $product->umkm->nama_umkm }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">person</span> {{ $product->umkm->pemilik }}
                    </p>
                </div>
            </div>
            @endif

            <!-- CTAs -->
            <div x-data="cartForm()" class="mt-auto flex flex-col gap-stack-sm">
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

                <div class="flex items-center justify-between bg-soft-beige rounded-xl p-3 border border-border-low-contrast mb-2">
                    <span class="font-label-md text-secondary ml-2">Jumlah:</span>
                    <div class="flex items-center gap-4 bg-white border border-border-low-contrast rounded-lg p-1">
                        <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="w-8 h-8 flex items-center justify-center rounded text-primary hover:bg-soft-beige transition-colors">-</button>
                        <input type="number" x-model="quantity" min="1" class="w-12 text-center border-none font-bold text-body-md focus:ring-0 p-0 bg-transparent">
                        <button type="button" @click="quantity++" class="w-8 h-8 flex items-center justify-center rounded text-primary hover:bg-soft-beige transition-colors">+</button>
                    </div>
                </div>

                <button @click="addToCart()" :disabled="loading" class="w-full py-4 rounded-xl font-label-md text-label-md text-white bg-primary hover:bg-primary-container disabled:opacity-50 transition-colors shadow-soft hover:shadow-soft-hover flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" x-text="loading ? 'hourglass_empty' : 'add_shopping_cart'"></span>
                    <span x-text="loading ? 'Memproses...' : 'Tambah ke Keranjang'"></span>
                </button>
                <a href="https://wa.me/{{ setting('kontak_telepon', '081234567890') }}?text={{ urlencode('Halo, saya ingin bertanya tentang produk ' . $product->nama_produk) }}" target="_blank" class="w-full py-4 rounded-xl font-label-md text-label-md text-primary bg-transparent border border-primary hover:bg-soft-beige transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">chat</span>
                    Tanya via WhatsApp
                </a>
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
@endpush
