<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\ServiceRequestStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => [
                'traders' => [
                    'total'     => User::where('role', UserRole::Trader)->count(),
                    'approved'  => User::where('role', UserRole::Trader)->where('status', UserStatus::Approved)->count(),
                    'pending'   => User::where('role', UserRole::Trader)->where('status', UserStatus::Pending)->count(),
                    'suspended' => User::where('role', UserRole::Trader)->where('status', UserStatus::Suspended)->count(),
                ],
                'products' => [
                    'pending'  => Product::where('status', ProductStatus::Pending)->count(),
                    'approved' => Product::where('status', ProductStatus::Approved)->count(),
                    'rejected' => Product::where('status', ProductStatus::Rejected)->count(),
                    'total'    => Product::count(),
                ],
                'orders' => [
                    'pending'    => Order::where('status', OrderStatus::Pending)->count(),
                    'processing' => Order::where('status', OrderStatus::Processing)->count(),
                    'total'      => Order::count(),
                ],
                'service_requests' => [
                    'pending'  => ServiceRequest::where('status', ServiceRequestStatus::Pending)->count(),
                    'total'    => ServiceRequest::count(),
                ],
            ],
        ]);
    }
}
