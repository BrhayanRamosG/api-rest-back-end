<?php

namespace App\Http\Controllers;

use App\Exceptions\Traits\ApiResponse;
use App\Exports\ProfilesExport;
use App\Http\Requests\StoreProfileRequest;
use App\Models\Profile;
use App\Services\ProfileService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        private ProfileService $service
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profiles = $this->service->listAll();
        return $this->successResponse($profiles, 'Lista de perfiles obtenida correctamente.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:profiles|max:50',
            'sections' => 'required|array'
        ]);

        $validated['code'] = 'PROF' . time();

        $profile = $this->service->create($validated);
        return $this->successResponse($profile, 'Perfil creado correctamente.', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $profile = $this->service->findById($id);
        return $this->successResponse($profile, 'Perfil encontrado.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProfileRequest $request, string $id)
    {
        $data = $request->validated();
        $profile = $this->service->update($id, $data);
        return $this->successResponse($profile, 'Perfil actualizado correctamente.');
    }


    public function patch(Request $request, $id)
    {
        $data = $request->validated();
        $profile = $this->service->patch($id, $data);
        return $this->successResponse($profile, 'Perfil actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Profile::where('_id', $id)->first();

        if (!$post) {
            return response()->json(['message' => 'Perfil no encontrado'], 404);
        }

        $post->delete();

        return response()->json(['message' => 'Perfil eliminado correctamente']);
    }

    // Excel
    public function exportExcel()
    {
        $profiles = Profile::all();
        return Excel::download(new ProfilesExport($profiles), 'profiles.xlsx');
    }

    // PDF
    public function exportPDF()
    {
        $profiles = Profile::all();
        $pdf = Pdf::loadView('profiles', compact('profiles'))->setPaper('a4', 'portrait');
        return $pdf->download('profiles.pdf');
    }
}
