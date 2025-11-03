<?php

namespace App\Http\Controllers;

use App\Exceptions\Traits\ApiResponse;
use App\Exports\ProductsExport;
use App\Http\Requests\PatchProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    use ApiResponse;

    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productService->listAll();
        return $this->successResponse($products, 'Lista de productos obtenida correctamente.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->create($request->validated());
        return $this->successResponse($product, 'Producto creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = $this->productService->findById($id);
        return $this->successResponse($product, 'Producto encontrado');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $updated = $this->productService->update($id, $request->validated());
        return $this->successResponse($updated, 'Producto actualizado.');
    }

    public function patch(PatchProductRequest $request, $id)
    {
        $updated = $this->productService->patch($id, $request->validated());
        return $this->successResponse($updated, 'Valor de producto actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->productService->delete($id);
        return $this->successResponse(null, 'Producto eliminado correctamente.');
    }

    // Excel
    public function exportExcel()
    {
        $products = Product::all();
        return Excel::download(new ProductsExport($products), 'products.xlsx');
    }

    // PDF
    public function exportPDF()
    {
        $products = Product::all();
        $pdf = Pdf::loadView('products', compact('products'))->setPaper('a4', 'portrait');
        return $pdf->download('products.pdf');
    }
}
