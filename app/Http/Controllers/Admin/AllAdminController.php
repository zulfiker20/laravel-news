<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AllAdminController extends Controller
{
    public function AllAdmin()
    {
        // Fetch all admins from the database
        $alladminuser = \App\Models\User::where('role', 'admin')->get();

        return view('admin.all_admin.index', compact('alladminuser'));
    }

    public function CreateAdmin()
    {
        return view('admin.all_admin.create');
    }

    public function StoreAdmin(Request $request)
    {

        $admin = new \App\Models\User();
        $admin->username = $request->username;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->password = Hash::make($request->password);
        $admin->role = 'admin';
        $admin->status = 'inactive';
        $admin->save();

        return redirect()->route('admin.all')->with('success', 'Admin created successfully.');
    }

    public function EditAdmin($id)
    {
        $admin = \App\Models\User::findOrFail($id);
        return view('admin.all_admin.edit', compact('admin'));
    }

    public function UpdateAdmin(Request $request, $id)
    {
        $admin = \App\Models\User::findOrFail($id);
        $admin->username = $request->username;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
        $admin->save();

        return redirect()->route('admin.all')->with('success', 'Admin updated successfully.');
    }

    public function DeleteAdmin($id)
    {
        $admin = \App\Models\User::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.all')->with('success', 'Admin deleted successfully.');
    }

   public function InactiveAdmin($id)
{
    $admin = User::findOrFail($id);

    $admin->status = 'inactive';
    $admin->save();

    return redirect()->back()->with('success', 'Admin Inactive Successfully');
}

public function ActiveAdmin($id)
{
    $admin = User::findOrFail($id);

    $admin->status = 'active';
    $admin->save();

    return redirect()->back()->with('success', 'Admin Active Successfully');
}
}
