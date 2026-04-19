<?php

namespace App\Notifications;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceRequestStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ServiceRequest $serviceRequest,
        private readonly string $previousStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'               => 'service_request_status_changed',
            'service_request_id' => $this->serviceRequest->id,
            'old_status'         => $this->previousStatus,
            'new_status'         => $this->serviceRequest->status->value,
            'service_type'       => $this->serviceRequest->service_type->value,
            'admin_notes'        => $this->serviceRequest->admin_notes,
        ];
    }
}
