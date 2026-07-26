@extends('layouts.app')

@section('title', 'Galeri - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<!-- Premium Header with Gradient -->
<div class="relative bg-dark py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 rounded-full bg-primary-500 blur-3xl opacity-20 mix-blend-screen animate-blob"></div>
    <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-96 h-96 rounded-full bg-secondary-500 blur-3xl opacity-20 mix-blend-screen animate-blob animation-delay-2000"></div>
    
    <div class="relative max-w-7xl mx-auto text-center z-10 animate-fade-in-up">
        <span class="inline-block py-1 px-3 rounded-full bg-white/10 text-white text-sm font-semibold tracking-wider uppercase mb-4 border border-white/20 backdrop-blur-sm shadow-glass">
            Dokumentasi Desa
        </span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-6 drop-shadow-md">
            Galeri Kegiatan & Produk
        </h1>
        <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Menampilkan potret kehidupan, kegiatan produktif masyarakat, serta keunggulan lokal desa kami melalui lensa.
        </p>
    </div>
</div>

<div class="bg-gray-50/50 py-16 relative">
    <!-- Subtle background gradient -->
    <div class="absolute inset-0 bg-gradient-to-b from-white via-transparent to-transparent pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @if($galleries->count() > 0)
            <!-- Modern Masonry/Grid Layout for Gallery -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($galleries as $gallery)
                    <div class="glass-card bg-white group overflow-hidden cursor-pointer">
                        <div class="aspect-w-4 aspect-h-3 bg-gray-100 overflow-hidden relative">
                            <!-- Overlay that appears on hover -->
                            <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                            
                            <!-- Image with zoom effect -->
                            <img src="{{ $gallery->getFotoUrl() }}" alt="{{ $gallery->judul }}" class="object-cover w-full h-full transform group-hover:scale-110 transition-transform duration-700 ease-out">
                            
                            <!-- Content overlay on hover -->
                            <div class="absolute inset-x-0 bottom-0 p-5 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300 z-20">
                                <h3 class="text-lg font-bold text-white mb-1 drop-shadow-md">{{ $gallery->judul }}</h3>
                                @if($gallery->deskripsi)
                                    <p class="text-xs text-gray-200 line-clamp-2 drop-shadow-sm">{{ $gallery->deskripsi }}</p>
                                @endif
                                
                                <div class="mt-4 flex items-center">
                                    <span class="inline-flex items-center text-xs font-medium text-white/80 bg-white/20 backdrop-blur-md px-2 py-1 rounded-md border border-white/30">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $gallery->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-16 flex justify-center">
                {{ $galleries->links() }}
            </div>
        @else
            <!-- Elegant Empty State -->
            <div class="text-center py-24 bg-white rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden">
                <div class="absolute inset-0 pattern-grid opacity-5 pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="mx-auto w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6 shadow-inner border border-gray-100">
                        <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Album Galeri Kosong</h3>
                    <p class="text-gray-500 max-w-sm mx-auto">
                        Saat ini belum ada dokumentasi foto yang diunggah. Silakan cek kembali nanti untuk melihat aktivitas desa kami.
                    </p>
                </div>
            </div>
        @endif
        
    </div>
</div>

<style>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
</style>
@endsection
