<?php

namespace App\Repositories;

use App\Models\ServiceRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class ServiceRequestRepository
{
    public function getAllForAdmin(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = ServiceRequest::with(['trader:id,name,company_name', 'product:id,title', 'languages'])->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['service_type'])) {
            $query->where('service_type', $filters['service_type']);
        }

        if (!empty($filters['trader_id'])) {
            $query->where('trader_id', $filters['trader_id']);
        }

        return $query->paginate($perPage);
    }

    public function getTraderRequests(int $traderId, int $perPage = 20): LengthAwarePaginator
    {
        return ServiceRequest::where('trader_id', $traderId)
            ->with(['product:id,title', 'languages'])
            ->latest()
            ->paginate($perPage);
    }
}
