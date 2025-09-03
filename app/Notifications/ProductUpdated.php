<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProductUpdated extends Notification
{
    use Queueable;

    protected $product;
    protected $action;

    public function __construct($product, $action)
    {
        $this->product = $product;
        $this->action = $action;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = match ($this->action) {
            'add' => 'تم إضافة المنتج ' . $this->product->name . ' بنجاح.',
            'update' => 'تم تحديث المنتج ' . $this->product->name . ' بنجاح.',
            'delete' => 'تم حذف المنتج ' . $this->product->name . ' بنجاح.',
            default => '',
        };

        return [
            'title' => 'إشعار حول المنتج',
            'message' => $message,
            'product_id' => $this->product->id,
            'profit' => $this->product->profit ?? null,
            'action' => $this->action,
            'created_by' => auth()->id() ?? null,
        ];
    }
}


