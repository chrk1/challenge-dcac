<?php

declare(strict_types=1);

$pageTitle = 'Challenge DCAC';
require __DIR__ . '/partials/header.php';
?>

<main class="container">
    <header class="page-header">
        <h1>DCAC | Productos</h1>
        <p class="page-description">Listado de productos.</p>
    </header>

    <section class="product-panel">
        <div class="panel-header">
            <!-- <div>
                <form id="filter-search">
                    <input id="search= name="search type="text">
                    <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
                </form>
            </div> -->
            <div class="panel-actions">
                <button type="button" class="button button-primary" id="add-product">
                    <i class="fa-solid fa-plus"></i>
                    Agregar producto
                </button>
            </div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">NOMBRE</th>
                        <th scope="col">DESCRIPCION</th>
                        <th scope="col">PRECIO</th>
                        <th scope="col">FECHA</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="products-body">
                    <tr>
                        <td class="table-message" colspan="6">Cargando productos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <nav id="pagination-controls" class="pagination-controls" hidden>
            <button type="button" class="button button-secondary" id="previous-page" disabled>
                Anterior
            </button>
            <span id="page-info" class="page-info"></span>
            <button type="button" class="button button-secondary" id="next-page" disabled>
                Siguiente
            </button>
        </nav>
    </section>
</main>

<dialog id="product-dialog" class="product-dialog">
    <form id="product-form" class="product-form">
        <div class="dialog-header">
            <div>
                <h2 id="product-title">Editar producto</h2>
            </div>
            <button type="button" class="dialog-close" id="close-product">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <input type="hidden" id="product-id">

        <label for="product-name">Nombre</label>
        <input type="text" id="product-name" name="name" required maxlength="255">

        <label for="product-description">Descripción</label>
        <textarea id="product-description" name="description" rows="4" required></textarea>

        <label for="product-price">Precio ARS</label>
        <input type="number" id="product-price" name="price" min="0" step="1.00" required>
        <p id="product-usd-price" class="form-error" hidden></p>

        <p id="product-error" class="form-error" hidden></p>

        <div class="dialog-actions">
            <button type="button" class="button button-secondary" id="cancel-product">Cancelar</button>
            <button type="submit" class="button button-primary" id="save-product">Guardar cambios</button>
        </div>
    </form>
</dialog>

<?php require __DIR__ . '/partials/footer.php'; ?>
