<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** F-11: kelola akun karyawan */
class StaffController extends Controller
{
    public function index() { return view('admin.staff.index', ['staff' => User::whereIn('role', ['kantor', 'lapangan'])->orderBy('role')->orderBy('name')->get()]); }
    public function create() { return view('admin.staff.form', ['user' => new User(['role' => 'kantor'])]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'nullable|max:20',
            'role' => 'required|in:kantor,lapangan', 'password' => 'required|min:6']);
        User::create($d);
        return redirect()->route('admin.staff.index')->with('ok', 'Akun karyawan dibuat.');
    }

    public function edit(User $user) { abort_unless(in_array($user->role, ['kantor', 'lapangan']), 404); return view('admin.staff.form', compact('user')); }

    public function update(Request $r, User $user)
    {
        abort_unless(in_array($user->role, ['kantor', 'lapangan']), 404);
        $d = $r->validate(['name' => 'required|max:100', 'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|max:20', 'role' => 'required|in:kantor,lapangan', 'password' => 'nullable|min:6']);
        if (empty($d['password'])) unset($d['password']);
        $user->update($d);
        return redirect()->route('admin.staff.index')->with('ok', 'Akun karyawan diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless(in_array($user->role, ['kantor', 'lapangan']), 404);
        $user->delete();
        return back()->with('ok', 'Akun karyawan dihapus.');
    }
}
