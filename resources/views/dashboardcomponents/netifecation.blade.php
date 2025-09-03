@extends('dashboard.dashboardlayout')

@section('contact')
    <div class="container-fluid">
        <h2 class="my-4">إشعارات المنتجات</h2>

        <!-- إضافة مربع البحث -->
        <div class="mb-4">
            <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن إشعار..." onkeyup="searchNotifications()">
        </div>

        <!-- عرض الإشعارات -->
        <div class="row" id="notificationsContainer">
            @foreach($notifications as $notification)
                <div class="col-md-4 mb-3 notification-card">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $notification->data['title'] }}</h5>
                            <p class="card-text">{{ $notification->data['message'] }}</p>
                            <p><strong>المنتج:</strong> #{{ $notification->data['product_id'] }}</p>
                            <p><strong>الربح:</strong> ${{ $notification->data['profit'] }}</p>
                            <p><strong>الإجراء:</strong> {{ $notification->data['action'] }}</p>
                            <p><small><strong>أنشأه:</strong> المستخدم رقم {{ $notification->data['created_by'] }}</small></p>

                            <!-- إضافة تاريخ العملية ومن الذي قام بها -->
                            <p><small><strong>تاريخ العملية:</strong> {{ $notification->created_at->format('d-m-Y H:i:s') }}</small></p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- عرض الـ Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $notifications->links() }} <!-- هذه هي رابط الـ Pagination -->
        </div>
    </div>

    <script>
        // وظيفة البحث داخل الإشعارات
        function searchNotifications() {
            let input = document.getElementById('searchInput');
            let filter = input.value.toLowerCase();
            let cards = document.getElementsByClassName('notification-card');

            // تصفية الإشعارات بناءً على النص المدخل
            for (let i = 0; i < cards.length; i++) {
                let card = cards[i];
                let title = card.getElementsByClassName('card-title')[0].innerText.toLowerCase();
                let message = card.getElementsByClassName('card-text')[0].innerText.toLowerCase();

                // إخفاء الإشعار إذا لم يتطابق مع البحث
                if (title.includes(filter) || message.includes(filter)) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            }
        }
    </script>
@endsection
