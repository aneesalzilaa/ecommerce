@extends('dashboard.dashboardlayout')
@section('contact')
<div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">تعديل المستخدم</h5>
        <div class="card">
          <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}">
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}">
              </div>

              <div class="mb-3">
                <label for="role" class="form-label">نوع المستخدم</label>
                <select name="role" class="form-control" id="role">
                  <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>أدمن</option>
                  <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">تحديث</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection
