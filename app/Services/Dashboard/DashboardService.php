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

    public function getRecentOrders(int $limit = 5)
    {
        return $this->repository->getRecentOrders($limit);
    }
}
