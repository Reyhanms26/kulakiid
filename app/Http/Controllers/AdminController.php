<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Product, ShiftAssignment, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /* ---- Karyawan ---- */
    public function users() { return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get()]); }
    public function userStore(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'username' => 'required|alpha_dash|max:50|unique:users', 'password' => 'required|min:8', 'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'kitchen' => 'nullable|in:1,2', 'shift' => 'nullable|in:pagi,sore']);
        if ($d['role'] !== 'koki') $d['kitchen'] = null;
        if (!in_array($d['role'], ['koki', 'kasir'])) $d['shift'] = null;
        if ($d['role'] === 'koki' && empty($d['kitchen'])) return back()->withErrors(['kitchen' => 'Koki wajib memiliki dapur.'])->withInput();
        $u = User::create($d + ['is_active' => true]);
        ActivityLog::record('Akun dibuat', $u->username, 'role '.$u->role);
        return back()->with('ok', 'Karyawan ditambahkan.');
    }
    public function userEdit(User $user) { return view('admin.user_edit', compact('user')); }
    public function userUpdate(Request $r, User $user)
    {
        if ($user->id === auth()->id()) $r->merge(['role' => $user->role]); // select role dinonaktifkan untuk akun sendiri, jadi tidak ikut terkirim
        $d = $r->validate(['name' => 'required|max:100', 'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users')->ignore($user->id)], 'password' => 'nullable|min:8',
            'role' => ['required', Rule::in(array_keys(User::ROLES))], 'kitchen' => 'nullable|in:1,2', 'shift' => 'nullable|in:pagi,sore']);
        if ($user->id === auth()->id()) $d['role'] = $user->role; // tidak boleh mengubah role sendiri
        if ($d['role'] !== 'koki') $d['kitchen'] = null;
        if (!in_array($d['role'], ['koki', 'kasir'])) $d['shift'] = null;
        if ($d['role'] === 'koki' && empty($d['kitchen'])) return back()->withErrors(['kitchen' => 'Koki wajib memiliki dapur.'])->withInput();
        if (empty($d['password'])) unset($d['password']);
        $user->update($d);
        ActivityLog::record('Akun diubah', $user->username, 'role '.$user->role);
        return redirect()->route('admin.users')->with('ok', 'Data karyawan diperbarui.');
    }
    public function userToggle(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menonaktifkan akun sendiri.');
        $user->update(['is_active' => !$user->is_active]);
        ActivityLog::record('Status akun diubah', $user->username, $user->is_active ? 'aktif' : 'nonaktif');
        return back()->with('ok', 'Status akun diperbarui.');
    }

    /* ---- Shift ---- */
    public function shifts(Request $r)
    {
        $date = $r->query('date', today()->toDateString());
        $rows = ShiftAssignment::with('user')->whereDate('date', $date)->get();
        $staff = User::where('is_active', true)->whereIn('role', ['kasir', 'koki'])->orderBy('name')->get();
        return view('admin.shifts', ['date' => $date, 'pagi' => $rows->where('shift', 'pagi'), 'sore' => $rows->where('shift', 'sore'), 'staff' => $staff, 'unassigned' => $staff->whereNotIn('id', $rows->pluck('user_id'))]);
    }
    public function shiftStore(Request $r)
    {
        $d = $r->validate(['user_id' => 'required|exists:users,id', 'date' => 'required|date', 'shift' => 'required|in:pagi,sore']);
        if (ShiftAssignment::where('user_id', $d['user_id'])->whereDate('date', $d['date'])->exists())
            return back()->withErrors(['user_id' => 'Bentrok: karyawan sudah memiliki jadwal pada tanggal tersebut.']);
        ShiftAssignment::create($d);
        ActivityLog::record('Jadwal shift ditambah', $d['date'], $d['shift'].' user#'.$d['user_id']);
        return back()->with('ok', 'Jadwal ditambahkan.');
    }
    public function shiftDestroy(ShiftAssignment $shift)
    {
        $shift->delete(); ActivityLog::record('Jadwal shift dihapus', $shift->date->toDateString(), $shift->shift);
        return back()->with('ok', 'Jadwal dihapus.');
    }

    /* ---- Menu ---- */
    public function menu() { return view('admin.menu', ['products' => Product::orderBy('id')->get(), 'cats' => array_keys(config('kulaki.categories'))]); }
    public function menuStore(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:120', 'category' => 'required|in:'.implode(',', array_keys(config('kulaki.categories'))), 'price' => 'required|integer|min:0', 'kitchen' => 'nullable|in:1,2']);
        $d['kitchen'] = $d['kitchen'] ?? config('kulaki.categories')[$d['category']];
        $p = Product::create($d); ActivityLog::record('Menu ditambahkan', $p->name);
        return back()->with('ok', 'Menu ditambahkan.');
    }
    public function menuEdit(Product $product) { return view('admin.menu_edit', ['p' => $product, 'cats' => array_keys(config('kulaki.categories'))]); }
    public function menuSave(Request $r, Product $product)
    {
        $d = $r->validate(['name' => 'required|max:120', 'category' => 'required|in:'.implode(',', array_keys(config('kulaki.categories'))), 'price' => 'required|integer|min:0', 'kitchen' => 'nullable|in:1,2']);
        $d['kitchen'] = $d['kitchen'] ?: null;
        $product->update($d); ActivityLog::record('Menu diubah', $product->name);
        return redirect()->route('admin.menu')->with('ok', 'Menu diperbarui.');
    }
    public function menuUpdate(Request $r, Product $product)
    {
        $d = $r->validate(['kitchen' => 'nullable|in:1,2', 'price' => 'nullable|integer|min:0']);
        $product->update(['kitchen' => $d['kitchen'] ?: null] + (isset($d['price']) ? ['price' => $d['price']] : []));
        ActivityLog::record('Menu diubah', $product->name, 'dapur '.($product->kitchen ?? 'belum ditetapkan'));
        return back()->with('ok', 'Menu diperbarui.');
    }
    public function menuDestroy(Product $product) { ActivityLog::record('Menu dihapus', $product->name); $product->delete(); return back()->with('ok', 'Menu dihapus.'); }

    /* ---- Log ---- */
    public function logs(Request $r)
    {
        $q = ActivityLog::latest();
        if ($r->filled('q')) $q->where(fn ($x) => $x->where('action', 'like', "%{$r->q}%")->orWhere('user_name', 'like', "%{$r->q}%")->orWhere('object', 'like', "%{$r->q}%"));
        if ($r->filled('from')) $q->whereDate('created_at', '>=', $r->from);
        if ($r->filled('to')) $q->whereDate('created_at', '<=', $r->to);
        return view('admin.logs', ['logs' => $q->paginate(30)->withQueryString()]);
    }
}