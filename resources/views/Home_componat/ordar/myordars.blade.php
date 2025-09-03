@extends('Homelayout.Homelayout')

@section('contact')
<style>
    .orders-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .order-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 6px solid transparent;
        position: relative;
    }

    .order-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .order-id {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
    }

    .order-date {
        font-size: 0.9rem;
        color: #888;
    }

    .order-status {
        font-size: 0.8rem;
        font-weight: bold;
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-block;
        text-transform: uppercase;
    }


    .status-processing  { color: #0d6efd; background-color: #e7f1ff; border-left-color: #0d6efd; }
    .status-pending     {  color: #ffc107; background-color: #fff8e1; border-left-color: #ffc107; }
    .status-shipped     { color: #198754; background-color: #d4edda; border-left-color: #198754; }
    .status-delivered   { color: #6c757d; background-color: #f0f0f0; border-left-color: #6c757d; }
    .status-canceled    { color: #dc3545; background-color: #f8d7da; border-left-color: #dc3545; }

    .order-total {
        font-size: 1rem;
        font-weight: 500;
        margin-top: 10px;
        color: #444;
    }

    .order-actions {
        margin-top: 15px;
        text-align: right;
    }

    .order-actions a {
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .order-actions a:hover {
        opacity: 0.9;
    }
</style>

<div class="orders-container">
    <h2 class="mb-4 text-center">🛒 My Orders</h2>

    @forelse ($orders as $order)
        <div class="order-card status-{{ $order->status }}">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #{{ $order->id }}</div>
                    <div class="order-date">📅 {{ $order->created_at->format('F d, Y') }}</div>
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

            <div class="order-total">
                💰 <strong>Total:</strong> {{ number_format($order->total_price, 2) }} L.SR
            </div>


            <div class="order-actions">
                <a href="{{ route('orders.view', $order->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-eye"></i> View Details
                </a>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            You don't have any orders yet.
        </div>
    @endforelse
</div>
@endsection
