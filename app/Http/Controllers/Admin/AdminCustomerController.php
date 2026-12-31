<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $customers = User::where('role', 'customer')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('bookings')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->role === 'customer', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ]);

        $user->update($data);

        return back()->with('success', 'Data pelanggan ' . $user->name . ' berhasil diperbarui.');
    }

    public function resetPassword(User $user)
    {
        abort_unless($user->role === 'customer', 403);

        $temp = 'Scs-' . random_int(10000, 99999) . Str::upper(Str::random(3)) . '!';
        $user->update(['password' => $temp]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Password pelanggan ' . $user->email . ' berhasil direset. Berikan password sementara di bawah, lalu minta pelanggan menggantinya setelah login.')
            ->with('temp_password', $temp)
            ->with('temp_email', $user->email);
    }
}
