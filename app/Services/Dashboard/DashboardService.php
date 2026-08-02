<?php

namespace App\Services\Dashboard;

class DashboardService
{
    protected DashboardRepository $repository;

    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getDashboardStats(): array
    {
        return [
            'total_umkm'     => $this->repository->getTotalUmkm(),
            'umkm_aktif'     => $this->repository->getActiveUmkm(),
            'total_produk'   => $this->repository->getTotalProducts(),
            'produk_aktif'   => $this->repository->getActiveProducts(),
            'total_kategori' => $this->repository->getTotalCategories(),
            'pesanan_baru'   => $this->repository->getNewOrdersCount(),
            'pesanan_bulan'  => $this->repository->getMonthlyOrdersCount(),
        ];
    }

    public function getActionableInsights(): array
    {
        $insights = [];

        $unverified = $this->repository->getUnverifiedUmkm();
        if ($unverified > 0) {
            $insights[] = [
                'type'    => 'warning',
                'icon'    => 'verified',
                'count'   => $unverified,
                'label'   => 'UMKM Belum Terverifikasi',
                'desc'    => 'Tambahkan badge verifikasi agar pembeli lebih percaya.',
                'action'  => route('admin.umkms.index'),
                'action_label' => 'Verifikasi Sekarang',
            ];
        }

        $noProduct = $this->repository->getUmkmWithoutProducts();
        if ($noProduct > 0) {
            $insights[] = [
                'type'    => 'warning',
                'icon'    => 'inventory_2',
                'count'   => $noProduct,
                'label'   => 'UMKM Belum Punya Produk',
                'desc'    => 'UMKM aktif ini belum memiliki produk di katalog.',
                'action'  => route('admin.umkms.index'),
                'action_label' => 'Lihat UMKM',
            ];
        }

        $noPhoto = $this->repository->getProductsWithoutPhoto();
        if ($noPhoto > 0) {
            $insights[] = [
                'type'    => 'info',
                'icon'    => 'photo_camera',
                'count'   => $noPhoto,
                'label'   => 'Produk Belum Punya Foto',
                'desc'    => 'Produk tanpa foto berpotensi tidak dilirik pembeli.',
                'action'  => route('admin.umkms.index'),
                'action_label' => 'Kelola Produk',
            ];
        }

        $noStory = $this->repository->getUmkmWithoutStory();
        if ($noStory > 0) {
            $insights[] = [
                'type'    => 'info',
                'icon'    => 'auto_stories',
                'count'   => $noStory,
                'label'   => 'UMKM Belum Punya Kisah Usaha',
                'desc'    => 'Kisah usaha meningkatkan kepercayaan pembeli secara signifikan.',
                'action'  => route('admin.umkms.index'),
                'action_label' => 'Isi Sekarang',
            ];
        }

        return $insights;
    }

    public function getRecentOrders(int $limit = 5)
    {
        return $this->repository->getRecentOrders($limit);
    }
}
