<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1. Hiển thị danh sách người dùng (Hàm index bị thiếu)
    public function index(Request $request)
    {
        $query = User::query();

        // Tìm kiếm theo tên, email hoặc số điện thoại
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo vai trò (1: Admin, 2: Khách hàng)
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    // 2. Form chỉnh sửa vai trò / thông tin người dùng
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // 3. Cập nhật thông tin tài khoản
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'role_id' => 'required|integer|in:1,2',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name'    => $request->name,
            'role_id' => $request->role_id,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Đã cập nhật thông tin tài khoản thành công!');
    }

    // 4. Xóa tài khoản (Bảo vệ không cho tự xóa chính mình)
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            return redirect()->back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Đã xóa tài khoản người dùng thành công!');
    }
}