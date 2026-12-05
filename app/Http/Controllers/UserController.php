<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Rules\MediaUrl;
use App\Services\FileStorageService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    protected FileStorageService $fileStorageService;

    public function __construct(FileStorageService $fileStorageService)
    {
        $this->fileStorageService = $fileStorageService;
    }

    public function index()
    {
        $users = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as role_name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::get();

        return view('users.create', compact('roles'));
    }

    public function toggleStatus($id)
    {
        $super_admin = User::findOrFail($id);

        if (auth()->user()->id == $super_admin->id && $super_admin->status == 'active') {
            Toastr::error('You cannot deactivate your own account.');
            return redirect()->route('users.list')->with('error', 'You cannot deactivate your own account.');
        }


        if ($super_admin->status == 'active') {
            $super_admin->status = 'frozen';
        } else {
            $super_admin->status = 'active';
        }

        $super_admin->save();

        return redirect()->route('users.list')->with('success', 'User status updated successfully.');
    }


    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'       => 'required|string|max:255',
                'role_id'    => 'required|integer|exists:roles,id',
                'email'      => 'required|string|email|max:255|unique:users,email',
                'password'   => 'required|string|min:6|confirmed',
                'image'      => ['nullable', new MediaUrl('image')],
            ]);

            if ($validator->fails()) {
                Toastr::error($validator->errors()->first());
                return redirect()->back()->withInput();
            }

            $superAdmin = new User();
            $superAdmin->name = $request->name;
            $superAdmin->role_id = $request->role_id;
            $superAdmin->email = $request->email;
            $superAdmin->password = bcrypt($request->password);
            $superAdmin->status = 'active';
            $superAdmin->image = $request->input('image') ?: null;

            $superAdmin->save();

            Toastr::success('User created successfully.');
            return redirect()->route('users.list');

        } catch (\Throwable $e) {
            Log::error('User store failed: ' . $e->getMessage());
            Toastr::error('Something went wrong: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }


    public function show($id)
    {
        $superAdmin = User::findOrFail($id);
        $roles = DB::table('roles')->get();

        return view('users.edit', compact('superAdmin', 'roles'));
    }


    public function update(Request $request, $id)
    {
        try {
            $superAdmin = User::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name'       => 'required|string|max:255',
                'role_id'    => 'required|integer|exists:roles,id',
                'email'      => 'required|string|email|max:255|unique:users,email,' . $id,
                'password'   => 'nullable|string|min:6|confirmed',
                'image'      => ['nullable', new MediaUrl('image', $superAdmin->image)],
            ]);

            if ($validator->fails()) {
                Toastr::error($validator->errors()->first());
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $superAdmin->name = $request->name;
            if (auth()->user()->id == $superAdmin->id && $superAdmin->role_id != $request->role_id) {
                return redirect()->route('users.edit', $superAdmin->id)
                    ->with('error', 'You cannot change your own role.');
            }
            $superAdmin->role_id = $request->role_id;
            $superAdmin->email = $request->email;

            if ($request->filled('password')) {
                $superAdmin->password = Hash::make($request->password);
            }

            $oldImage = $superAdmin->image;
            $superAdmin->image = $request->input('image') ?: null;

            $superAdmin->save();

            if ($oldImage && $oldImage !== $superAdmin->image) {
                $this->fileStorageService->deleteUnlessMedia($oldImage);
            }

            Toastr::success("User updated successfully");
            return redirect()->route('users.list');
        } catch (\Throwable $e) {
            Log::error('User update failed: '.$e->getMessage());
            Toastr::error('User could not be updated. Please try again.');

            return redirect()->back()->withInput();
        }
    }


    public function destroy($id)
    {
        $superAdmin = User::findOrFail($id);

        if (auth()->id() === $superAdmin->id) {
            return redirect()->route('users.list')->with('error', 'You cannot delete your own account.');
        }

        $superAdmin->status = 'frozen';
        $superAdmin->save();

        $this->fileStorageService->deleteUnlessMedia($superAdmin->image);
        $superAdmin->delete();
        return redirect()->route('users.list')->with('success', 'User deleted successfully.');
    }
}
