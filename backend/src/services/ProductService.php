<?php

declare(strict_types=1);

namespace App\Services;

use App\Repository\IProductRepository;
use App\Exceptions\DCACException;
use App\Logging\LoggerFactory;
use App\Utils\HttpStatusCodes;
use App\Models\Pagination;
use App\Models\Product;
use Monolog\Logger;
use Respect\Validation\Validator as v;

class ProductService implements IProductService
{
    private readonly Logger $logger;

    public function __construct(
        private readonly IProductRepository $repository
    ) {
        $this->logger = LoggerFactory::getLogger('productService');
    }

    public function getByName(string $name): array
    {
        $this->logger->debug('Buscando productos con nombre');
        return $this->repository->findByName($name);
    }

    public function getAll(): array
    {
        $this->logger->debug('Buscando todos los productos');
        return $this->repository->findAll();
    }

    public function getPage(int $page, int $size): array
    {
        $this->logger->debug('Buscando página de productos', ['page' => $page, 'size' => $size]);

        $total = $this->repository->countAll();
        return [
            'data' => $this->repository->findPage($page, $size),
            'pagination' => Pagination::create($page, $size, $total, (int) ceil($total / $size)),
        ];
    }

    public function getById(string $id): Product
    {
        try {
            if (!$this->isValidId($id)) {
                throw new DCACException('El ID del producto debe ser un número positivo', HttpStatusCodes::BAD_REQUEST);
            }
            $product = $this->repository->findById($id);
            if (!$product) {
                throw new DCACException('Producto no encontrado', HttpStatusCodes::NOT_FOUND);
            }
            return $product;
        } catch (DCACException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DCACException('No se pudo buscar el producto', HttpStatusCodes::CONFLICT, $e);
        }
    }

    public function update(string $id, Product $product): Product
    {
        try {
            $this->logger->info("Se actualizara producto con ID " . $id . " y data " . json_encode($product));
            $this->validate($product);
            $current = $this->getById($id);
            if (!$current) {
                throw new DCACException('Producto con ID ' . $id . ' no encontrado', HttpStatusCodes::NOT_FOUND);
            }
            $current->setName($product->getName());
            $current->setDescription($product->getDescription());
            $current->setPrice($product->getPrice());
            $current->setUpdatedAt(new \DateTime());
            return $this->repository->upsert($current);
        } catch (DCACException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DCACException('No se pudo guardar el producto', HttpStatusCodes::CONFLICT, $e);
        }
    }

    public function create(Product $product): Product
    {
        try {
            $this->validate($product);
            return $this->repository->upsert($product);
        } catch (DCACException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DCACException('No se pudo guardar el producto', HttpStatusCodes::CONFLICT, $e);
        }
    }

    public function delete(string $id): void
    {
        if (!$this->isValidId($id)) {
            throw new DCACException(
                'El ID del producto debe ser un número positivo',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        $this->repository->delete($id);
    }

    //FIXME: Validacion modelo
    public function deleteAll(array $ids): void
    {
        if (empty($ids)) {
            throw new DCACException(
                'No se proporcionaron IDs de productos para eliminar',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        if (
            !v::arrayType()->notEmpty()->each(v::stringType()->notEmpty()->numericVal()->positive())
            ->validate($ids)
        ) {
            throw new DCACException(
                'Los IDs de los productos deben ser números positivos',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        $this->repository->deleteAll($ids);
    }

    private function isValidId(string $id): bool
    {
        return v::stringType()->notEmpty()->numericVal()->positive()->isValid($id);
    }

    private function validate(Product $product): void
    {
        if (empty($product->getName())) {
            throw new DCACException('El campo name es obligatorio', HttpStatusCodes::BAD_REQUEST);
        }
        if (empty($product->getDescription())) {
            throw new DCACException('El campo description es obligatorio', HttpStatusCodes::BAD_REQUEST);
        }
        if (!is_numeric($product->getPrice()) || $product->getPrice() < 0) {
            throw new DCACException('El campo price debe ser un número positivo', HttpStatusCodes::BAD_REQUEST);
        }
    }
}
