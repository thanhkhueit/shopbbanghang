@extends('layouts.app')

@section('title', 'Trang cá nhân')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-6">Thông tin tài khoản</h1>
  <div class="grid md:grid-cols-2 gap-6">

    <!-- Cột trái: Thông tin cá nhân -->
    <div class="bg-white dark:bg-gray-700 p-6 rounded shadow">
      <h2 class="font-semibold mb-4">Thông tin cá nhân</h2>
      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Họ & Tên -->
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Họ & Tên</label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 border rounded dark:bg-gray-600 dark:text-white">
        </div>

        <!-- Nickname -->
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Nickname</label>
          <input type="text" name="nickname" value="{{ old('nickname', $user->nickname) }}" placeholder="Thêm nickname" class="w-full px-4 py-2 border rounded dark:bg-gray-600 dark:text-white">
        </div>

        <!-- Ngày sinh -->
        <div class="mb-4 grid grid-cols-3 gap-2">
          <label class="block mb-1 font-semibold col-span-3">Ngày sinh</label>
          <select name="birth_day" class="px-3 py-2 border rounded dark:bg-gray-600 dark:text-white">
            <option>Ngày</option>
            @for($i=1; $i<=31; $i++)
              <option value="{{ $i }}" @if(old('birth_day', $user->birth_day)==$i) selected @endif>{{ $i }}</option>
            @endfor
          </select>
          <select name="birth_month" class="px-3 py-2 border rounded dark:bg-gray-600 dark:text-white">
            <option>Tháng</option>
            @for($i=1; $i<=12; $i++)
              <option value="{{ $i }}" @if(old('birth_month', $user->birth_month)==$i) selected @endif>{{ $i }}</option>
            @endfor
          </select>
          <select name="birth_year" class="px-3 py-2 border rounded dark:bg-gray-600 dark:text-white">
            <option>Năm</option>
            @for($i=date('Y'); $i>=1900; $i--)
              <option value="{{ $i }}" @if(old('birth_year', $user->birth_year)==$i) selected @endif>{{ $i }}</option>
            @endfor
          </select>
        </div>

        <!-- Giới tính -->
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Giới tính</label>
          <div class="flex items-center gap-4">
            <label><input type="radio" name="gender" value="male" @if($user->gender=='male') checked @endif> Nam</label>
            <label><input type="radio" name="gender" value="female" @if($user->gender=='female') checked @endif> Nữ</label>
            <label><input type="radio" name="gender" value="other" @if($user->gender=='other') checked @endif> Khác</label>
          </div>
        </div>

        <!-- Quốc tịch -->
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Quốc tịch</label>
          <select name="nationality" class="w-full px-4 py-2 border rounded dark:bg-gray-600 dark:text-white">
            <option value="">Chọn quốc tịch</option>
            <option value="vn" @if($user->nationality=='vn') selected @endif>Việt Nam</option>
            <option value="us" @if($user->nationality=='us') selected @endif>Mỹ</option>
            <option value="jp" @if($user->nationality=='jp') selected @endif>Nhật Bản</option>
          </select>
        </div>

        <button type="submit" class="px-6 py-2 bg-primary text-white rounded hover:bg-secondary">Lưu thay đổi</button>
      </form>
    </div>

    <!-- Cột phải: Thông tin liên hệ & bảo mật -->
    <div class="space-y-4">
      <!-- Số điện thoại -->
      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">Số điện thoại</p>
          <p>{{ $user->phone ?? 'Chưa cập nhật' }}</p>
        </div>
        <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600">Cập nhật</a>
      </div>

      <!-- Email -->
      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">Địa chỉ email</p>
          <p>{{ $user->email }}</p>
        </div>
        <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600">Cập nhật</a>
      </div>

      <!-- Bảo mật -->
      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">Thiết lập mật khẩu</p>
        </div>
        <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600">Cập nhật</a>
      </div>

      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">Thiết lập mã PIN</p>
        </div>
        <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600">Thiết lập</a>
      </div>

      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">Yêu cầu xóa tài khoản</p>
        </div>
        <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600">Yêu cầu</a>
      </div>

      <!-- Liên kết mạng xã hội -->
      <div class="bg-white dark:bg-gray-700 p-4 rounded shadow space-y-2">
        <p class="text-sm text-gray-500">Liên kết mạng xã hội</p>
        <div class="flex flex-col gap-2">
          <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600 flex justify-between items-center">
            Facebook <span>Liên kết</span>
          </a>
          <a href="#" class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600 flex justify-between items-center">
            Google <span>Đã liên kết</span>
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- JS xem trước avatar -->
<script>
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');

  avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if(file){
      const reader = new FileReader();
      reader.onload = e => avatarPreview.src = e.target.result;
      reader.readAsDataURL(file);
    }
  });
</script>
@endsection
