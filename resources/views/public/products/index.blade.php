@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full pt-10 pb-section-gap">
    <!-- Header & Breadcrumb -->
    <div class="mb-stack-lg" data-aos="fade-in">
        <nav aria-label="Breadcrumb" class="flex text-label-sm font-label-sm text-secondary mb-stack-sm">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="inline-flex items-center hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[16px] mx-1">chevron_right</span>
                        <span class="text-primary font-bold">Produk</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-primary">Semua Produk</h1>
    </div>
    
    <!-- Sticky Search Bar -->
    <div class="sticky top-20 z-40 bg-surface/95 backdrop-blur py-stack-sm mb-stack-lg border-b border-border-low-contrast -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="relative w-full max-w-3xl mx-auto md:mx-0">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <span class="material-symbols-outlined text-primary">search</span>
                </div>
                <input name="search" value="{{ request('search') }}" class="block w-full p-4 pl-12 text-body-md font-body-md text-on-background bg-white border border-border-low-contrast rounded-full focus:ring-2 focus:ring-primary focus:outline-none transition-shadow shadow-soft" placeholder="Cari produk kerajinan, pangan, dll..." type="search"/>
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </div>
        </form>
    </div>

    <!-- Layout Container -->
    <div class="flex flex-col md:flex-row gap-gutter">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-64 flex-shrink-0" data-aos="fade-right" data-aos-delay="100">
            <form action="{{ route('products.index') }}" method="GET" id="filter-form">
                <div class="bg-white p-4 md:p-stack-md rounded-2xl md:rounded-4 border-b md:border border-border-low-contrast shadow-none md:shadow-soft sticky top-32 md:top-40 -mx-margin-mobile px-margin-mobile md:mx-0 md:px-stack-md">
                    <div class="hidden md:flex justify-between items-center mb-stack-md border-b border-border-low-contrast pb-stack-sm">
                        <h2 class="text-title-lg font-title-lg">Filter</h2>
                        <a href="{{ route('products.index') }}" class="text-label-sm font-label-sm text-error hover:underline transition-all">Reset Filter</a>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="md:mb-stack-lg">
                        <h3 class="hidden md:block text-label-md font-label-md mb-stack-sm text-secondary">Kategori</h3>
                        
                        <!-- Mobile Horizontal Scroll / Desktop Vertical List -->
                        <div class="flex overflow-x-auto snap-x md:flex-col gap-2 md:gap-2 pb-2 md:pb-0 scrollbar-hide md:scrollbar-default -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0">
                            <!-- Mobile 'Semua' Chip -->
                            <label class="md:hidden flex-shrink-0 snap-start">
                                <input type="radio" name="category" value="" onchange="this.form.submit()" class="hidden" {{ !request('category') ? 'checked' : '' }}/>
                                <span class="block px-4 py-1.5 rounded-full text-label-sm font-semibold whitespace-nowrap transition-colors border {{ !request('category') ? 'bg-primary text-white border-primary' : 'bg-white text-secondary border-border-low-contrast' }}">Semua</span>
                            </label>

                            <!-- Desktop 'Semua' Radio -->
                            <label class="hidden md:flex items-center space-x-3 cursor-pointer group">
                                <input type="radio" name="category" value="" onchange="this.form.submit()" class="form-checkbox h-5 w-5 text-primary rounded-full border-outline focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer" {{ !request('category') ? 'checked' : '' }}/>
                                <span class="text-body-md font-body-md text-on-background group-hover:text-primary transition-colors {{ !request('category') ? 'font-bold text-primary' : '' }}">Semua Kategori</span>
                            </label>

                            @foreach(\App\Models\Category::orderBy('nama')->get() as $cat)
                            <!-- Mobile Chip -->
                            <label class="md:hidden flex-shrink-0 snap-start">
                                <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" class="hidden" {{ request('category') == $cat->slug ? 'checked' : '' }}/>
                                <span class="block px-4 py-1.5 rounded-full text-label-sm font-semibold whitespace-nowrap transition-colors border {{ request('category') == $cat->slug ? 'bg-primary text-white border-primary' : 'bg-white text-secondary border-border-low-contrast' }}">{{ $cat->nama }}</span>
                            </label>

                            <!-- Desktop Radio -->
                            <label class="hidden md:flex items-center space-x-3 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" class="form-checkbox h-5 w-5 text-primary rounded-full border-outline focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer" {{ request('category') == $cat->slug ? 'checked' : '' }}/>
                                <span class="text-body-md font-body-md text-on-background group-hover:text-primary transition-colors {{ request('category') == $cat->slug ? 'font-bold text-primary' : '' }}">{{ $cat->nama }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                </div>
            </form>
        </aside>

        <!-- Product Grid Area -->
        <div class="flex-grow flex flex-col">
            <!-- Sorting Bar -->
            <div class="flex justify-between items-center mb-stack-md" data-aos="fade-in" data-aos-delay="200">
                <p class="text-body-md font-body-md text-secondary">Menampilkan <span class="font-bold text-on-background">{{ $products->total() }}</span> produk</p>
                <div class="relative hidden sm:block">
                    <select class="appearance-none bg-white border border-border-low-contrast text-body-md font-body-md rounded-lg pl-4 pr-10 py-2 shadow-soft focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer">
                        <option>Terbaru</option>
                        <option>Termurah</option>
                        <option>Termahal</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-secondary">
                        <span class="material-symbols-outlined text-[20px]">expand_more</span>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            @if($products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter mb-stack-lg">
                    @php $delay = 0; @endphp
                    @foreach($products as $product)
                    <article class="bg-white rounded-2xl overflow-hidden border border-border-low-contrast shadow-soft hover:shadow-soft-hover transform transition-all duration-300 hover:-translate-y-1 group flex flex-col" data-aos="fade-up" data-aos-delay="{{ $delay }}">
                        <a href="{{ route('products.show', $product->slug) }}" class="block">
                            <div class="relative w-full aspect-square overflow-hidden bg-soft-beige img-skeleton" x-data="{ loaded: false }">
                                <img 
                                    alt="{{ $product->nama_produk }}" 
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                                    src="{{ $product->getFotoUrl() }}"
                                    x-on:load="loaded = true"
                                    x-bind:class="loaded ? 'opacity-100' : 'opacity-0'"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                @if($product->category)
                                <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-[10px] font-bold text-primary shadow-sm border border-border-low-contrast">
                                    {{ $product->category->nama }}
                                </div>
                                @endif
                            </div>
                        </a>
                        <div class="p-4 flex-grow flex flex-col justify-between bg-white">
                            <div>
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary transition-colors">
                                    <h3 class="text-title-lg font-title-lg text-on-background line-clamp-2 mb-1 group-hover:text-primary transition-colors">{{ $product->nama_produk }}</h3>
                                </a>
                                @if($product->umkm)
                                    <p class="text-label-sm text-on-surface-variant mb-1 truncate">{{ $product->umkm->nama_umkm }}</p>
                                @endif
                            </div>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <p class="text-headline-md font-headline-md text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                {{-- Quick Add to Cart Button --}}
                                <button
                                    onclick="quickAddToCart({{ $product->id }}, this)"
                                    title="Tambah ke Keranjang"
                                    class="w-9 h-9 bg-primary text-white rounded-full flex items-center justify-center hover:bg-primary-dark transition-all shadow-sm active:scale-[0.90] shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                </button>
                            </div>
                        </div>
                    </article>
                    @php $delay += 50; @endphp
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="mt-8 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State Menarik --}}
                <div class="flex flex-col items-center justify-center py-20 px-4 text-center bg-white rounded-2xl border border-dashed border-border-low-contrast mt-4">
                    <div class="w-24 h-24 bg-soft-beige rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <span class="material-symbols-outlined text-[48px] text-on-surface-variant">search_off</span>
                    </div>
                    <h3 class="font-display text-headline-md text-on-surface mb-2">Produk Tidak Ditemukan</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-2 max-w-sm">
                        Hmm, kami tidak menemukan produk untuk
                        @if(request('search'))
                            "<strong>{{ request('search') }}</strong>"
                        @else
                            filter yang dipilih
                        @endif
                    </p>
                    <p class="text-label-sm text-on-surface-variant mb-6">Coba ganti kata kunci atau reset filter kategori.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-label-md text-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                        Lihat Semua Produk
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
/**
 * Quick Add to Cart — tambah 1 item langsung dari kartu produk
 * tanpa harus masuk ke halaman detail produk.
 */
async function quickAddToCart(productId, btn) {
    // Feedback visual seketika
    const icon = btn.querySelector('.material-symbols-outlined');
    const original = icon.textContent;
    btn.disabled = true;
    icon.textContent = 'hourglass_empty';

    try {
        const response = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        });

        const data = await response.json();

        if (data.status === 'success') {
            icon.textContent = 'check';
            btn.classList.replace('bg-primary', 'bg-success');
            showCartToast('✓ Ditambahkan ke keranjang!');
            setTimeout(() => {
                icon.textContent = original;
                btn.classList.replace('bg-success', 'bg-primary');
                btn.disabled = false;
            }, 1800);
        } else if (data.status === 'conflict') {
            icon.textContent = original;
            btn.disabled = false;
            
            if (confirm(`Keranjang Anda berisi produk dari UMKM ${data.current_umkm}. Ingin mengosongkan keranjang dan menggantinya dengan produk dari UMKM ${data.new_umkm}?`)) {
                replaceCart(productId, 1, btn, icon, original);
            }
        } else {
            icon.textContent = original;
            btn.disabled = false;
            showCartToast((data.message || 'Gagal menambahkan.'), true);
        }
    } catch (e) {
        icon.textContent = original;
        btn.disabled = false;
        showCartToast('Koneksi bermasalah.', true);
    }
}

async function replaceCart(productId, quantity, btn, icon, original) {
    icon.textContent = 'hourglass_empty';
    btn.disabled = true;
    try {
        const response = await fetch('{{ route("cart.replace") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity })
        });
        const data = await response.json();
        if (data.status === 'success') {
            icon.textContent = 'check';
            btn.classList.replace('bg-primary', 'bg-success');
            showCartToast('✓ Keranjang berhasil diganti!');
            setTimeout(() => {
                icon.textContent = original;
                btn.classList.replace('bg-success', 'bg-primary');
                btn.disabled = false;
                window.location.reload(); 
            }, 1000);
        } else {
            icon.textContent = original;
            btn.disabled = false;
            showCartToast((data.message || 'Gagal mengganti.'), true);
        }
    } catch(e) {
        icon.textContent = original;
        btn.disabled = false;
        showCartToast('Koneksi bermasalah.', true);
    }
}

function showCartToast(msg, isError = false) {
    const t = document.createElement('div');
    t.textContent = msg;
    t.className = `fixed top-6 left-1/2 -translate-x-1/2 text-white text-label-md px-5 py-3 rounded-full shadow-xl z-[100] transition-all whitespace-nowrap ${isError ? 'bg-error' : 'bg-primary'}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}
</script>
@endpush
