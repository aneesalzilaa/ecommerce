@extends('dashboard.dashboardlayout')

@section('contact')
<style>
    .order-row {
        transition: all 0.3s ease-in-out;
    }

    .order-row:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .border-pending {
        border-bottom: 5px solid #ffc107;
    }

    .border-processing {
        border-bottom: 5px solid #007bff;
    }

    .border-shipped {
        border-bottom: 5px solid #28a745;
    }

    .border-delivered {
        border-bottom: 5px solid #6c757d;
    }

    .border-canceled {
        border-bottom: 5px solid #dc3545;
    }

    .status-badge {
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-block;
    }

    .status-pending {
        color: #856404;
        background-color: #fff3cd;
    }

    .status-processing {
        color: #007bff;
        background-color: #e7f1ff;
    }

    .status-shipped {
        color: #155724;
        background-color: #d4edda;
    }

    .status-delivered {
        color: #383d41;
        background-color: #e2e3e5;
    }

    .status-canceled {
        color: #721c24;
        background-color: #f8d7da;
    }

    .search-bar {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-input {
        width: 300px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    /* Style for no results message */
    .no-results-message {
        padding: 15px;
        text-align: center;
        background-color: #f8d7da;
        color: #721c24;
        border-radius: 5px;
        display: none;
        margin-bottom: 20px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">عرض الطلبات</h5>

                    <!-- شريط البحث -->
                    <div class="search-bar col-12">
                        <input type="text" class="search-input" id="orderSearch" placeholder="ابحث بالاسم أو الرقم أو الحالة...">
                    </div>

                    <!-- رسالة عند عدم وجود نتائج -->
                    <div id="noResultsMessage" class="no-results-message">
                        لا توجد طلبات تطابق مع البحث.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-nowrap" id="orderTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الزبون</th>
                                    <th>رقم الزبون</th>
                                    <th>حالة الطلب</th>
                                    <th>تفاصيل الطلب</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr class="order-row
                                        @switch($order->status)
                                            @case('pending') border-pending @break
                                            @case('processing') border-processing @break
                                            @case('shipped') border-shipped @break
                                            @case('delivered') border-delivered @break
                                            @case('canceled') border-canceled @break
                                        @endswitch
                                    ">
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->customer->name }}</td>
                                        <td>{{ $order->customer->phone }}</td>
                                        <td>
                                            <span class="status-badge
                                                @switch($order->status)
                                                    @case('pending') status-pending @break
                                                    @case('processing') status-processing @break
                                                    @case('shipped') status-shipped @break
                                                    @case('delivered') status-delivered @break
                                                    @case('canceled') status-canceled @break
                                                @endswitch
                                            ">
                                                @switch($order->status)
                                                    @case('pending') قيد الانتظار @break
                                                    @case('processing') قيد المعالجة @break
                                                    @case('shipped') تم الشحن @break
                                                    @case('delivered') تم التوصيل @break
                                                    @case('canceled') تم الإلغاء @break
                                                    @default غير معروف
                                                @endswitch
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('order.show',$order->id) }}" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i> عرض التفاصيل
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- إضافة سكربت البحث -->
<script>
    document.getElementById('orderSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#orderTable tbody tr');
        let noResultsMessage = document.getElementById('noResultsMessage');
        let found = false;

        rows.forEach(row => {
            let cells = row.getElementsByTagName('td');
            let customerName = cells[1].textContent.toLowerCase();
            let customerPhone = cells[2].textContent.toLowerCase();
            let orderStatus = cells[3].textContent.toLowerCase();

            if (customerName.includes(filter) || customerPhone.includes(filter) || orderStatus.includes(filter)) {
                row.style.display = '';
                found = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Show or hide the no results message
        if (!found) {
            noResultsMessage.style.display = 'block';
        } else {
            noResultsMessage.style.display = 'none';
        }
    });
</script>
@endsection
