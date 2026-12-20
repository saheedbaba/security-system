<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%");
        })
        ->latest()
        ->paginate(10);

        return view('admin.users.index', compact('users','search'));
    }

    public function create()
    {
        $roles = Role::all();

        $states = State::all();
        return view('admin.users.create', compact('roles','states'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->position = $request->position;
        $user->password = Hash::make($request->password);
        $user->is_active = $request->is_active ?? 1;
        $user->created_by = auth()->id();

        // Assign state
        if (auth()->user()->hasRole('super_admin') && $request->filled('state_id')) {
            $user->state_id = $request->state_id;
        } else {
            $user->state_id = auth()->user()->state_id;
        }

        // Upload Photo
        if ($request->hasFile('profile_photo')) {

            $file = $request->file('profile_photo');

            $filename = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/users'), $filename);

            $user->profile_photo = $filename;

        }

        $user->save();

        // Assign Role
        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')
            ->with('success','User created successfully');

    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $states = State::all();

        return view('admin.users.edit', compact('user','roles', 'states'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->position = $request->position;
        $user->is_active = $request->is_active ?? 1;
        $user->updated_by = auth()->id();

        // Handle Password (ONLY if filled)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if (auth()->user()->hasRole('super_admin') && $request->filled('state_id')){
            $user->state_id = $request->state_id;
        }else{
            $user->state_id = auth()->user()->state_id;
        }
        // Handle Profile Photo
        if ($request->hasFile('profile_photo')) {

            // Delete old photo
            if ($user->profile_photo && file_exists(public_path('uploads/users/'.$user->profile_photo))) {
                unlink(public_path('uploads/users/'.$user->profile_photo));
            }

            $file = $request->file('profile_photo');
            $filename = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/users'), $filename);

            $user->profile_photo = $filename;
        }

        $user->save();

        // Sync Role (important)
        if ($request->role) {
            $user->syncRoles([$request->role]);
        }

        return redirect()->route('admin.users.index')
            ->with('success','User updated successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success','User deleted');
    }

}