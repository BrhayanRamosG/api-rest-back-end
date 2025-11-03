<?php

namespace App\Http\Controllers;

use App\Exceptions\Traits\ApiResponse;
use App\Exports\UsersExport;
use App\Models\User;
use App\Services\UserService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    use ApiResponse;

    public function __construct(
        private UserService $service
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->service->listAll();
        return $this->successResponse($users, 'Listado usuarios.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'profile_id' => 'required|string',
            'phone' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/users', $filename);
            $data['photo'] = $filename;
        }

        $user = User::create([
            'code' => 'U' . time(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'profile_id' => $data['profile_id'],
            'photo' => $data['photo'] ?? null
        ]);

        $user->photo_url = $user->photo ? url('storage/users/' . $user->photo) : null;

        return $this->successResponse($user, 'Usuario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return User::find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // Excel
    public function exportExcel()
    {
        $users = User::all();
        return Excel::download(new UsersExport($users), 'users.xlsx');
    }

    // PDF
    public function exportPDF()
    {
        $users = User::all();
        $pdf = Pdf::loadView('users', compact('users'))->setPaper('a4', 'portrait');
        return $pdf->download('users.pdf');
    }
}
