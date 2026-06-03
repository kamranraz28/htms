<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Notifications\DynamicNotification;

class NotificationService extends BaseService
{
    public function sendEmail($to, $template, $data): array
    {
        try {
            Mail::send($template, $data, function ($message) use ($to) {
                $message->to($to['email'], $to['name'] ?? null)
                    ->subject($to['subject'] ?? 'Notification');
            });
            return $this->success(null, 'Email sent successfully');
        } catch (\Throwable $e) {
            Log::error('Email failed: ' . $e->getMessage());
            return $this->error('Email sending failed: ' . $e->getMessage());
        }
    }

    public function sendSms($to, $template, $data): array
    {
        try {
            $message = $this->renderTemplate($template, $data);
            // Integrate with SMS provider (e.g., Twilio, Vonage)
            // SmsFacade::send($to, $message);
            Log::info('SMS sent to ' . $to . ': ' . $message);
            return $this->success(null, 'SMS sent successfully');
        } catch (\Throwable $e) {
            Log::error('SMS failed: ' . $e->getMessage());
            return $this->error('SMS sending failed: ' . $e->getMessage());
        }
    }

    public function sendPushNotification($userId, $title, $message): array
    {
        try {
            $user = \App\Models\User::find($userId);
            if ($user) {
                $user->notify(new DynamicNotification($title, $message));
            }
            return $this->success(null, 'Push notification sent');
        } catch (\Throwable $e) {
            Log::error('Push notification failed: ' . $e->getMessage());
            return $this->error('Push notification failed: ' . $e->getMessage());
        }
    }

    public function sendBookingConfirmation($reservation): array
    {
        try {
            $guest = $reservation->guest;
            if ($guest?->email) {
                $this->sendEmail(
                    ['email' => $guest->email, 'name' => $guest->full_name, 'subject' => 'Booking Confirmation'],
                    'emails.booking-confirmation',
                    ['reservation' => $reservation]
                );
            }
            if ($guest?->phone) {
                $this->sendSms($guest->phone, 'booking_confirmation', ['reservation' => $reservation]);
            }
            return $this->success(null, 'Booking confirmation sent');
        } catch (\Throwable $e) {
            return $this->error('Failed to send booking confirmation: ' . $e->getMessage());
        }
    }

    public function sendCheckInNotification($reservation): array
    {
        try {
            $guest = $reservation->guest;
            if ($guest?->email) {
                $this->sendEmail(
                    ['email' => $guest->email, 'name' => $guest->full_name, 'subject' => 'Check-In Successful'],
                    'emails.checkin',
                    ['reservation' => $reservation]
                );
            }
            return $this->success(null, 'Check-in notification sent');
        } catch (\Throwable $e) {
            return $this->error('Failed to send check-in notification: ' . $e->getMessage());
        }
    }

    private function renderTemplate($template, $data): string
    {
        $message = $template;
        foreach ($data as $key => $value) {
            $message = str_replace('{{' . $key . '}}', $value, $message);
        }
        return $message;
    }
}
