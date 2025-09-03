@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <div class="card w-100 w-sm-50 w-lg-33 p-4">
                <h2 class="h5 font-weight-bold mb-4 text-right">تسجيل دفعة جديدة لمورد</h2>

                @if(session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="supplier_id" class="text-right">اختر المورد</label>

                        <select name="supplier_id" id="supplier_id" class="form-control text-right" required>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="amount" class="text-right">المبلغ</label>
                        <input type="number" step="0.01" name="amount" id="amount" class="form-control text-right" required>
                    </div>

                    <div class="form-group text-right ">
                        <button type="submit" class="btn btn-primary">
                            حفظ الدفعة
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- جدول المدفوعات -->
        <div class="card mt-5">
            <div class="card-header text-right">
                <h5>المدفوعات الحالية</h5>
                <div class="mt-3 text-right mb-3">
                    <strong>مجموع المدفوعات: </strong> {{ number_format($totalPayments, 2) }} ر.س
                </div>
                <input type="text" id="supplier_search" class="form-control mb-3" placeholder="ابحث عن المورد..." onkeyup="searchSuppliers()" />
                <!-- تنبيه في حال عدم وجود نتائج -->
            </div>

            <div class="card-body">
                <table class="table table-striped text-right">
                    <thead>
                        <tr>
                            <th>المورد</th>
                            <th>المبلغ المطلوب</th>
                        </tr>
                    </thead>
                    <tbody id="payments_table_body">
                         @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->supplier->name }}</td>
                                <td>{{ number_format($payment->amount, 2) }} ر.س</td>
                                <div id="no-results-alert" class="alert alert-warning" style="display:none;">
                                    لا توجد نتائج مطابقة.
                                </div>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <!-- عرض مجموع المدفوعات -->

            </div>
        </div>

    </div>
</div>

<script>
    function searchSuppliers() {
        let input = document.getElementById('supplier_search');
        let filter = input.value.toLowerCase();
        let rows = document.getElementById('payments_table_body').getElementsByTagName('tr');
        let noResultsAlert = document.getElementById('no-results-alert');
        let resultFound = false;

        for (let i = 0; i < rows.length; i++) {
            let supplierName = rows[i].getElementsByTagName('td')[0].textContent.toLowerCase();
            if (supplierName.indexOf(filter) > -1) {
                rows[i].style.display = '';
                resultFound = true;
            } else {
                rows[i].style.display = 'none';
            }
        }

        // إظهار التنبيه في حال عدم وجود نتائج
        if (!resultFound) {
            noResultsAlert.style.display = 'block';
        } else {
            noResultsAlert.style.display = 'none';
        }
    }
</script>
@endsection
