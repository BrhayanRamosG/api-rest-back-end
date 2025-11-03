<?php

namespace App\Services;

use App\Exceptions\CustomException;
use App\Repositories\ProductRepository;
use App\Traits\LogsRegistry;

class ProductService
{
    use LogsRegistry;

    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function listAll()
    {
        return $this->productRepository->getAll();
    }

    public function findById(string $id)
    {
        $product = $this->productRepository->findById($id);
        if (!$product) {
            throw new CustomException("Producto no encontrado", 404);
        }
        return $product;
    }

    public function create(array $data)
    {
        $product =  $this->productRepository->create($data);
        $this->log('products', null, $product->toArray());
        return $product;
    }

    public function update(string $id, array $data)
    {
        $product = $this->findById($id);

        $old = $product->toArray();

        $updated = $this->productRepository->update($product, $data);

        $this->log('products', $old, $updated->toArray());

        return $updated;
    }

    public function patch(string $id, array $data)
    {
        $product = $this->findById($id);

        $old = $product->toArray();

        $updated = $this->productRepository->patch($product, $data);

        $this->log('products', $old, $updated->toArray());

        return $updated;
    }


    public function delete(string $id)
    {
        $product = $this->findById($id);

        $old = $product->toArray();

        $deleted = $this->productRepository->delete($product);

        $productDeleted = ['id' => $id];

        $this->log('products', $old, $productDeleted);

        return $deleted;
    }
}
