@extends('Homelayout.Homelayout')

@section('contact')

<style>
    .checkout-btn {
        background-color: #000;
        color: #fff;
        padding: 10px 30px;
        font-size: 16px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
        border-radius: 5px;
    }

    .checkout-btn:hover {
        background-color: #fff;
        color: #000;
        border: 1px solid #000;
    }

    .warning-text {
        color: #ff0000;
        font-size: 14px;
        margin-top: 10px;
        font-weight: bold;
    }

    .select-branch {
        margin-top: 15px;
        font-size: 16px;
        padding: 10px;
        width: 100%;
        border-radius: 5px;
        border: 1px solid #ccc;
        transition: border 0.3s ease;
    }

    .select-branch:focus {
        border-color: #000;
    }

    .total-amount {
        font-size: 18px;
        font-weight: bold;
        margin-top: 20px;
    }

    .quantity-col {
        text-align: center;
    }

    .pro-qt {
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .pro-qt input {
        width: 60px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        text-align: center;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .pro-qt input:focus {
        border-color: #000;
    }

    .pro-qt button {
        background-color: #000;
        color: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 5px;
        font-size: 14px;
        transition: background-color 0.3s ease;
        margin: 0 5px;
    }

    .pro-qt button:hover {
        background-color: #444;
    }

    .alert-danger {
        display: none;
        color: red;
        font-size: 12px;
    }

    .confirmation-message {
        margin-top: 30px;
        background-color: #f7f7f7;
        padding: 20px;
        border-radius: 5px;
        font-size: 16px;
        text-align: center;
    }

    .confirmation-message h4 {
        font-size: 18px;
        font-weight: bold;
    }

    .cart-details-table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .cart-details-table th, .cart-details-table td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ccc;
    }

    .popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .popup-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        max-width: 90%;
        width: 500px;
        text-align: center;
    }

    .confirmation-actions {
        margin-top: 20px;
    }

    .popup-content h4 {
        font-size: 18px;
        font-weight: bold;
    }

    .popup-content table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
    }

    .popup-content table th, .popup-content table td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ccc;
    }

    .close-popup {
        background-color: #ccc;
        color: #fff;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        margin-right: 10px;
        border-radius: 5px;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .close-popup:hover {
        background-color: #888;
    }

    .popup-content .checkout-btn {
        background-color: #000;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        font-size: 16px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .popup-content .checkout-btn:hover {
        background-color: #444;
    }

    @media (max-width: 768px) {
        .popup-content {
            width: 100%;
            max-width: 100%;
            padding: 15px;
        }

        .cart-details-table th, .cart-details-table td {
            font-size: 14px;
        }

        .confirmation-actions {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .confirmation-actions button {
            font-size: 14px;
        }
    }
</style>

<div class="cart-page">
    <div class="container">
        <div class="cart-table">
            <table>
                <thead>
                    <tr>
                        <th class="product-h">Product</th>
                        <th>Price</th>
                        <th class="quan">Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td class="product-col">
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                <div class="p-title">
                                    <h5>{{ $item->product->name }}</h5>
                                    <p>Size: {{ $item->size ?? $item->product->size ?? 'N/A' }}</p>
                                </div>
                            </td>
                            <td class="price-col">${{ number_format($item->product->sale_price, 2) }}</td>
                            <td class="quantity-col">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" id="update-form-{{ $item->id }}">
                                    @csrf
                                    <div class="pro-qt">
                                        <button type="button" class="decrease" onclick="updateQuantity({{ $item->id }}, 'decrease')">-</button>
                                        <input type="number" name="quantity" id="quantity-{{ $item->id }}" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}" oninput="checkQuantity({{ $item->id }})">
                                        <button type="button" class="increase" onclick="updateQuantity({{ $item->id }}, 'increase')">+</button>
                                    </div>
                                    <small id="quantity-alert-{{ $item->id }}" class="alert-danger">
                                        The quantity exceeds the available stock ({{ $item->product->quantity }}).
                                    </small>
                                </form>
                            </td>
                            <td class="total">${{ number_format($item->product->sale_price * $item->quantity, 2) }}</td>
                            <td class="product-close">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row mb-3">
            <div class="col-lg-12 text-center">
                <label for="branch" style="font-size: 16px;">Select Branch for Pickup:</label>
                <select name="branch" id="branch" class="select-branch">
                    <option value="">-- Please choose a branch --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }} - {{ $branch->location }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-12 text-center">
                <p class="total-amount">Total: ${{ number_format($totalAmount, 2) }}</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-12 text-center">
                <form action="{{ route('checkout') }}" method="POST" onsubmit="return validateBranchSelection()">
                    @csrf
                    <input type="hidden" name="branch_id" id="branch_id">

                    @foreach($cartItems as $item)
                        <input type="hidden" name="cart_items[{{ $item->id }}][product_id]" value="{{ $item->product_id }}">
                        <input type="hidden" name="cart_items[{{ $item->id }}][quantity]" value="{{ $item->quantity }}">
                        <input type="hidden" name="cart_items[{{ $item->id }}][price]" value="{{ $item->product->sale_price }}">
                        <input type="hidden" name="cart_items[{{ $item->id }}][size]" value="{{ $item->size ?? $item->product->size }}">
                    @endforeach

                    <button type="button" class="primary-btn checkout-btn" onclick="showPopup()">Proceed to Checkout</button>
                </form>
            </div>
        </div>

        <div id="cartConfirmationPopup" class="popup-overlay">
            <div class="popup-content">
                <h4>Order Confirmation</h4>
                <p><strong>Warning:</strong> Once the order is placed, the operation cannot be modified.</p>

                <table class="cart-details-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>${{ number_format($item->product->sale_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->product->sale_price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="confirmation-actions">
                    <button type="button" class="close-popup" onclick="closePopup()">Cancel</button>
                    <button type="button" class="checkout-btn" onclick="submitOrder()">Confirm Order</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function showPopup() {
        const selectedBranch = document.getElementById('branch').value;
        if (selectedBranch === "") {
            alert("Please select a branch.");
            return;
        }

        document.getElementById('branch_id').value = selectedBranch;
        document.getElementById('cartConfirmationPopup').style.display = 'flex';
    }

    function closePopup() {
        document.getElementById('cartConfirmationPopup').style.display = 'none';
    }

    function submitOrder() {
        const submitButton = document.querySelector('.popup-content .checkout-btn');
        submitButton.disabled = true;
        submitButton.innerHTML = 'Processing...';
        const form = document.querySelector('form[action="{{ route('checkout') }}"]');
        form.submit();
    }

    function validateBranchSelection() {
        const branchId = document.getElementById('branch_id').value;
        if (!branchId) {
            alert('Please select a branch before proceeding.');
            return false;
        }
        return true;
    }

    function updateQuantity(itemId, action) {
        const quantityInput = document.getElementById('quantity-' + itemId);
        let quantity = parseInt(quantityInput.value);

        const maxQuantity = parseInt(quantityInput.max);
        const minQuantity = parseInt(quantityInput.min);
        const alertMessage = document.getElementById('quantity-alert-' + itemId);

        if (action === 'increase') {
            if (quantity < maxQuantity) {
                quantity++;
                alertMessage.style.display = 'none';
            } else {
                quantity = maxQuantity;
                alertMessage.textContent = "لقد وصلت للحد الأقصى المتاح من هذا المنتج.";
                alertMessage.style.display = 'block';
            }
        } else if (action === 'decrease') {
            if (quantity > minQuantity) {
                quantity--;
                alertMessage.style.display = 'none';
            }
        }

        quantityInput.value = quantity;

        const form = document.getElementById('update-form-' + itemId);
        form.submit();
    }

    function checkQuantity(itemId) {
        const quantityInput = document.getElementById('quantity-' + itemId);
        const maxQuantity = parseInt(quantityInput.max);
        const quantity = parseInt(quantityInput.value);

        const alertMessage = document.getElementById('quantity-alert-' + itemId);
        if (quantity > maxQuantity) {
            alertMessage.textContent = "لقد وصلت للحد الأقصى المتاح من هذا المنتج.";
            alertMessage.style.display = 'block';
        } else {
            alertMessage.style.display = 'none';
        }
    }
</script>


@endsection

