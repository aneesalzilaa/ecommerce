@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">
<div class="container">
    <h2 class="mb-4">قائمة التعليقات</h2>

    <input type="text" id="searchInput" placeholder="ابحث عن تعليق أو زبون..." class="form-control mb-3">

    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>الزبون</th>
                <th>التعليق</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody id="commentsTable">
            @foreach($comments as $comment)
                <tr class="comment-row">
                    <td>{{ $comment->customer->name ?? 'غير معروف' }}</td>
                    <td>{{ $comment->content }}</td>
                    <td>
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا التعليق؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
<script>
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.comment-row');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase();

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection

