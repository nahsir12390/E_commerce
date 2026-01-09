<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Mail\OrderStatusUpdatedMail;
use App\Mail\AdminOrderNotificationMail;
use App\Helpers\SettingsHelper;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Cache for original status values to avoid database column issues
     */
    private static $originalStatuses = [];

    /**
     * Handle the Order "updating" event.
     */
    public function updating(Order $order): void
    {
        // Store the original status in memory cache, not in the model
        self::$originalStatuses[$order->id] = $order->getOriginal('status');
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Check if status was changed
        // Get the previousStatus from the cache
        $previousStatus = self::$originalStatuses[$order->id] ?? $order->getOriginal('status');
        $statusChanged = $previousStatus !== $order->status;
        
        // Clean up the cache
        unset(self::$originalStatuses[$order->id]);
        
        if ($statusChanged) {
            // Record status change in history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $previousStatus,
                'new_status' => $order->status,
                'notes' => null
            ]);
            
            Log::info('Order status changed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'from' => $previousStatus,
                'to' => $order->status
            ]);
            
            // Send email notification to customer
            if ($order->shipping_email) {
                try {
                    Log::info('Sending order status update email for order: ' . $order->order_number);
                    
                    Mail::to($order->shipping_email)
                        ->send(new OrderStatusUpdatedMail(
                            $order,
                            $previousStatus,
                            $order->status
                        ));
                    
                    Log::info('Order status update email sent successfully for order: ' . $order->order_number);
                } catch (\Exception $e) {
                    Log::error('Failed to send order status update email: ' . $e->getMessage());
                }
            }
        }
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        // Send admin notification when order is created
        if ($order->shipping_email) {
            try {
                $adminEmail = SettingsHelper::get('site_email', config('mail.from.address'));
                
                if ($adminEmail) {
                    Log::info('Sending admin order notification for order: ' . $order->order_number);
                    
                    Mail::to($adminEmail)->send(new AdminOrderNotificationMail($order));
                    
                    Log::info('Admin order notification sent successfully for order: ' . $order->order_number);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send admin order notification: ' . $e->getMessage());
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
