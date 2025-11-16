<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Hiển thị form đăng nhập (user + admin đều dùng view này)
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Xác thực theo chuẩn Breeze
        $request->authenticate();

        // Regenerate session để tránh session fixation
        $request->session()->regenerate();

        $user = Auth::user();

        // Nếu là admin -> admin dashboard
        if ($user && ($user->role === 'admin' || $user->is_admin == 1)) {
            // Nếu trước đó admin truy cập một URL /admin/... bị redirect về login,
            // thì intended sẽ đưa quay lại đúng URL admin đó.
            return redirect()->intended(route('admin.dashboard'));
        }

        // 👉 Còn lại là user thường -> về TRANG CHỦ
        // Nếu trước đó đang ở /checkout rồi bị yêu cầu login,
        // intended sẽ đưa quay lại /checkout; nếu không có thì về home.
        return redirect()->intended(route('home'));
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Sau khi logout quay về trang chủ
        return redirect('/');
    }
}
