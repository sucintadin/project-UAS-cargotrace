<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\CargoNotification;
use App\Models\Shipment;
use App\Models\User;

class NotificationService
{
    public function notifyUser(
        User $user,
        ?Shipment $shipment,
        string $type,
        string $title,
        string $message,
        string $severity = 'info'
    ): CargoNotification {
        return CargoNotification::query()->create([
            'user_id' => $user->id,
            'shipment_id' => $shipment?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'severity' => $severity,
        ]);
    }

    public function notifyStaff(
        ?Shipment $shipment,
        string $type,
        string $title,
        string $message,
        string $severity = 'warning'
    ): void {
        $staffUsers = User::query()
            ->whereIn('role', [UserRole::Admin->value, UserRole::Operator->value])
            ->where('is_active', true)
            ->get();

        foreach ($staffUsers as $staff) {
            $this->notifyUser($staff, $shipment, $type, $title, $message, $severity);
        }
    }
}
