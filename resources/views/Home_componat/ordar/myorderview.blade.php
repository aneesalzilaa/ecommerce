@extends('Homelayout.Homelayout')

@section('contact')
<style>
    .order-details-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 50px 20px;
        background-color: #f9f9f9;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .order-detail-card {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        display: flex;
        flex-direction: column;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .order-id {
        font-size: 1.4rem;
        font-weight: 700;
        color: #333;
    }

    .order-date {
        font-size: 1rem;
        color: #888;
    }

    .order-status {
        font-size: 1.1rem;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 25px;
        text-transform: uppercase;
        display: inline-block;
    }

    .status-processing { background-color: #5c8bff; color: white; }
    .status-pending { background-color: #ffba33; color: white; }
    .status-shipped { background-color: #28a745; color: white; }
    .status-delivered { background-color: #6c757d; color: white; }
    .status-canceled { background-color: #dc3545; color: white; }

    .order-info {
        margin-top: 20px;
    }

    .order-items {
        margin-top: 20px;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .order-item img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 20px;
    }

    .order-item-info {
        flex-grow: 1;
    }

    .order-item-name {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
    }

    .order-item-price {
        font-size: 1rem;
        color: #666;
    }

    .order-total {
        font-size: 1.3rem;
        font-weight: bold;
        margin-top: 30px;
        color: #444;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .order-actions {
        text-align: right;
        margin-top: 30px;
    }

    .order-actions a {
        font-size: 1rem;
        padding: 12px 20px;
        background-color: #007bff;
        color: #fff;
        border-radius: 30px;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .order-actions a:hover {
        background-color: #0056b3;
    }

</style>

<div class="order-details-container">
    <h2 class="text-center">Order Details</h2>

    <!-- تفاصيل الطلب -->
    <div class="order-detail-card">
        <div class="order-header">
            <div>
                <div class="order-id">Order #{{ $order->id }}</div>
                <div class="order-date">📅 Ordered on: {{ $order->created_at->format('F d, Y') }}</div>
            </div>
            <div>
                <span class="order-status status-{{ $order->status }}">
                    @switch($order->status)
                        @case('pending') Pending @break
                        @case('processing') Processing @break
                        @case('shipped') Shipped @break
                        @case('delivered') Delivered @break
                        @case('canceled') Canceled @break
                        @default Unknown
                    @endswitch
                </span>
            </div>
        </div>

        <!-- معلومات الفرع -->
        <div class="order-info">
            <h5>Branch: <strong> {{ $order->branch->name }}</strong> - {{ $order->branch->location }}</h5>

        </div>

        <!-- تفاصيل العناصر في الطلب -->
        <div class="order-items">
            @foreach($order->items as $item)
                <div class="order-item">
                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="Product Image">
                    <div class="order-item-info">
                        <div class="order-item-name">{{ $item->product->name }}</div>
                        <div class="order-item-price">Price: {{ number_format($item->price, 2) }} L.SR</div>
                        <div class="order-item-price">size: {{ $item->size }}</div>
                    </div>
                    <div class="order-item-quantity">Quantity: {{ $item->quantity }}</div>
                </div>
            @endforeach
        </div>

        <!-- السعر الإجمالي -->
        <div class="order-total">
            <span>Total:</span>
            <span>{{ number_format($order->total_price, 2) }} L.SR</span>
        </div>

        <!-- أزرار الإجراءات -->
        <div class="order-actions">
            <a href="{{ route('customer.orders.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>
</div>

@endsection
