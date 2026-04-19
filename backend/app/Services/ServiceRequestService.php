<?php

namespace App\Services;

use App\Enums\ServiceRequestStatus;
use App\Enums\ServiceRequestType;
use App\Models\AdCampaign;
use App\Models\ProductPromotion;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\ServiceRequestStatusChanged;
use App\Repositories\ServiceRequestRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceRequestService
{
    public function __construct(private readonly ServiceRequestRepository $repository) {}

    public function createRequest(User $trader, array $data): ServiceRequest
    {
        return DB::transaction(function () use ($trader, $data) {
            $request = ServiceRequest::create([
                'trader_id'       => $trader->id,
                'product_id'      => $data['product_id'] ?? null,
                'service_type'    => $data['service_type'],
                'status'          => ServiceRequestStatus::Pending,
                'request_details' => $data['request_details'] ?? null,
            ]);

            if ($data['service_type'] === ServiceRequestType::ContentCreation->value && !empty($data['languages'])) {
                foreach ($data['languages'] as $lang) {
                    $request->languages()->create(['language_code' => $lang]);
                }
            }

            Log::info('service_request.created', [
                'service_request_id' => $request->id,
                'trader_id' => $trader->id,
                'service_type' => $request->service_type->value,
            ]);

            return $request->load('languages', 'product');
        });
    }

    public function approveRequest(ServiceRequest $request, ?string $adminNotes = null): ServiceRequest
    {
        if ($request->status === ServiceRequestStatus::Pending) {
            $this->transition($request, ServiceRequestStatus::Reviewing, $adminNotes);
            $request = $request->fresh();
        }

        $this->transition($request, ServiceRequestStatus::Approved, $adminNotes);

        return $request->fresh();
    }

    public function rejectRequest(ServiceRequest $request, ?string $adminNotes = null): ServiceRequest
    {
        $this->transition($request, ServiceRequestStatus::Rejected, $adminNotes);

        return $request->fresh();
    }

    public function startExecution(ServiceRequest $request, array $executionData = []): ServiceRequest
    {
        if ($request->status === ServiceRequestStatus::Pending) {
            $this->transition($request, ServiceRequestStatus::Reviewing, $executionData['admin_notes'] ?? null);
            $request = $request->fresh();
        }

        if ($request->status === ServiceRequestStatus::Reviewing) {
            $this->transition($request, ServiceRequestStatus::Approved, $executionData['admin_notes'] ?? null);
            $request = $request->fresh();
        }

        $this->transition($request, ServiceRequestStatus::InProgress, $executionData['admin_notes'] ?? null);

        match ($request->service_type) {
            ServiceRequestType::Advertising => $this->createAdCampaign($request, $executionData),
            ServiceRequestType::Promotion   => $this->createProductPromotion($request, $executionData),
            default                         => null,
        };

        return $request->fresh(['adCampaign', 'productPromotion', 'commercialContent']);
    }

    public function completeRequest(ServiceRequest $request): ServiceRequest
    {
        $this->transition($request, ServiceRequestStatus::Completed);

        return $request->fresh();
    }

    public function getTraderRequests(User $trader, int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->getTraderRequests($trader->id, $perPage);
    }

    public function getAllRequests(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->getAllForAdmin($filters, $perPage);
    }

    private function createAdCampaign(ServiceRequest $request, array $data): AdCampaign
    {
        $campaign = $request->adCampaign()->create([
            'placement'  => $data['placement'] ?? 'sponsored_listing',
            'start_date' => $data['start_date'] ?? now(),
            'end_date'   => $data['end_date'] ?? now()->addDays(30),
            'budget'     => $data['budget'] ?? 0,
            'status'     => 'active',
        ]);

        Log::info('service_request.ad_campaign_activated', [
            'service_request_id' => $request->id,
            'campaign_id' => $campaign->id,
        ]);

        return $campaign;
    }

    private function createProductPromotion(ServiceRequest $request, array $data): ProductPromotion
    {
        $promotion = $request->productPromotion()->create([
            'product_id'     => $request->product_id,
            'promotion_type' => $data['promotion_type'] ?? 'featured',
            'start_date'     => $data['start_date'] ?? now(),
            'end_date'       => $data['end_date'] ?? now()->addDays(30),
            'status'         => 'active',
        ]);

        Log::info('service_request.promotion_activated', [
            'service_request_id' => $request->id,
            'promotion_id' => $promotion->id,
        ]);

        return $promotion;
    }

    private function transition(ServiceRequest $request, ServiceRequestStatus $newStatus, ?string $adminNotes = null): void
    {
        if (!$request->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition from {$request->status->value} to {$newStatus->value}"
            );
        }

        $previousStatus = $request->status->value;

        $request->update(array_filter([
            'status'      => $newStatus,
            'admin_notes' => $adminNotes,
        ], fn ($value) => $value !== null));

        $request = $request->fresh();
        $request->trader?->notify(new ServiceRequestStatusChanged($request, $previousStatus));

        Log::info('service_request.status_changed', [
            'service_request_id' => $request->id,
            'old_status' => $previousStatus,
            'new_status' => $request->status->value,
        ]);
    }
}
