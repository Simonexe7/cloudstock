<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;use App\Models\{Branch,User};use Illuminate\Http\Request;use Illuminate\Support\Facades\Hash;use Illuminate\Validation\Rule;use Spatie\Permission\Models\Role;
class UserController extends Controller {
 public function index(){$users=User::with(['branch','roles'])->orderBy('name')->paginate(15);return view('cloudstock.users.index',compact('users'));}
 public function create(){return view('cloudstock.users.form',['user'=>new User,'branches'=>Branch::where('is_active',true)->get(),'roles'=>Role::whereIn('name',['Admin','Staff'])->get()]);}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','password'=>'required|string|min:8|confirmed','branch_id'=>'nullable|exists:branches,id','role'=>'required|in:Admin,Staff']);$u=User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'branch_id'=>$d['branch_id'],'is_active'=>true,'email_verified_at'=>now()]);$u->assignRole($d['role']);return redirect()->route('users.index')->with('success','Pengguna dibuat.');}
 public function edit(User $user){return view('cloudstock.users.form',['user'=>$user,'branches'=>Branch::where('is_active',true)->get(),'roles'=>Role::whereIn('name',['Admin','Staff'])->get()]);}
 public function update(Request $r,User $user){$d=$r->validate(['name'=>'required|string|max:255','email'=>['required','email',Rule::unique('users')->ignore($user->id)],'password'=>'nullable|string|min:8|confirmed','branch_id'=>'nullable|exists:branches,id','role'=>'required|in:Admin,Staff']);$user->fill(['name'=>$d['name'],'email'=>$d['email'],'branch_id'=>$d['branch_id'],'is_active'=>$r->boolean('is_active')]);if(!empty($d['password']))$user->password=Hash::make($d['password']);$user->save();if(!$user->hasRole('Owner'))$user->syncRoles([$d['role']]);return redirect()->route('users.index')->with('success','Pengguna diperbarui.');}
}
