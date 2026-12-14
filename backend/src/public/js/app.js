const productsBody = document.getElementById('products-body');
const productDialog = document.getElementById('product-dialog');
const productForm = document.getElementById('product-form');
const productId = document.getElementById('product-id');
const productName = document.getElementById('product-name');
const productDescription = document.getElementById('product-description');
const productPrice = document.getElementById('product-price');
const productUsdPrice = document.getElementById('product-usd-price');
const productTitle = document.getElementById('product-title');
const productError = document.getElementById('product-error');
const saveProductButton = document.getElementById('save-product');
const addProductButton = document.getElementById('add-product');
const previousPageButton = document.getElementById('previous-page');
const nextPageButton = document.getElementById('next-page');
const pageInfo = document.getElementById('page-info');
const paginationControls = document.getElementById('pagination-controls');
const priceFormatter = new Intl.NumberFormat('es-AR', {
    maximumFractionDigits: 2,
    minimumFractionDigits: 2
});
const defaultPageSize = 20;
const maxPageSize = 100;

function getUrlInteger(params, key, defaultValue, minimum, maximum)
{
    const value = params.get(key);
    if (value === null || !/^\d+$/.test(value)) {
        return defaultValue;
    }

    const parsed = Number(value);
    return parsed >= minimum && parsed <= maximum
        ? parsed
        : defaultValue;
}

function readPaginationFromUrl()
{
    const params = new URLSearchParams(window.location.search);
    const size = getUrlInteger(params, 'size', defaultPageSize, 1, maxPageSize);

    return {
        page: getUrlInteger(params, 'page', 0, 0, maxPageSize * 1000),
        size,
    };
}

function updatePaginationUrl(page, size, replace = false)
{
    const url = new URL(window.location.href);
    url.searchParams.set('page', String(page));
    url.searchParams.set('size', String(size));

    if (replace) {
        window.history.replaceState({ page, size }, '', url);
    } else {
        window.history.pushState({ page, size }, '', url);
    }
}

const initialPagination = readPaginationFromUrl();
let currentPage = initialPagination.page;
let pageSize = initialPagination.size;
let formMode = 'edit';
let editingProductLoaded = false;
let usdExchangeRate = null;

async function loadExchangeRate()
{
    try {
        const response = await fetch('/api/currency-rate', {
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        const data = await response.json();
        usdExchangeRate = Number(data.rate);
        updateUsdPriceReference();
    } catch (error) {
        console.error('No se pudo obtener el tipo de cambio:', error);
        productUsdPrice.textContent = 'No se pudo obtener el tipo de cambio USD.';
        productUsdPrice.hidden = false;
    }
}

function updateUsdPriceReference()
{
    if (usdExchangeRate === null || !Number.isFinite(usdExchangeRate) || usdExchangeRate <= 0) {
        return;
    }

    const arsPrice = Number(productPrice.value);
    if (!Number.isFinite(arsPrice) || arsPrice < 0) {
        productUsdPrice.hidden = true;
        return;
    }

    const usdPrice = arsPrice / usdExchangeRate;
    productUsdPrice.textContent =
        `Equivalente: USD ${priceFormatter.format(usdPrice)} (1 USD = ARS ${priceFormatter.format(usdExchangeRate)})`;
    productUsdPrice.hidden = false;
}

function showTableMessage(message)
{
    const row = document.createElement('tr');
    const cell = document.createElement('td');
    cell.className = 'table-message';
    cell.colSpan = 6;
    cell.textContent = message;
    row.append(cell);
    productsBody.replaceChildren(row);
}

function appendCell(row, value, className = '')
{
    const cell = document.createElement('td');
    if (className) {
        cell.className = className;
    }
    cell.textContent = value === null || value === undefined || value === ''
        ? '-'
        : String(value);
    row.append(cell);
}

function createActionButton(action, product, iconClass, label)
{
    const button = document.createElement('button');
    button.type = 'button';
    button.className = `action-button action-${action}`;
    button.dataset.action = action;
    button.dataset.productId = String(product.id);
    button.dataset.productName = product.name;
    button.title = `${label} producto`;

    const icon = document.createElement('i');
    icon.className = iconClass;
    button.append(icon);
    return button;
}

function renderProducts(products, pagination)
{
    currentPage = pagination.page;

    if (products.length === 0) {
        showTableMessage('No hay productos para mostrar en esta página.');
    } else {
        const rows = document.createDocumentFragment();
        products.forEach((product) => {
            const priceUSD = Number.isFinite(Number(product.priceUSD))
                    ? `USD ${priceFormatter.format(Number(product.priceUSD))}`
                    : product.priceUSD;
            const priceARS = Number.isFinite(Number(product.price))
                    ? `ARS ${priceFormatter.format(Number(product.price))}`
                    : product.price;
            const row = document.createElement('tr');
            appendCell(row, product.id, 'product-id');
            appendCell(row, product.name, 'product-name');
            appendCell(row, product.description, 'product-description');
            appendCell(
                row,
                `${priceARS} / ${priceUSD}`,
                'product-price'
            );
            appendCell(row, product.created_at, 'product-date');

            const actionsCell = document.createElement('td');
            actionsCell.className = 'actions-cell';
            const actions = document.createElement('div');
            actions.className = 'action-buttons';
            actions.append(
                createActionButton('edit', product, 'fa-solid fa-pen-to-square', 'Editar'),
                createActionButton('delete', product, 'fa-solid fa-trash', 'Eliminar')
            );
            actionsCell.append(actions);
            row.append(actionsCell);
            rows.append(row);
        });

        productsBody.replaceChildren(rows);
    }

    pageInfo.textContent = pagination.totalPages === 0
        ? 'Sin páginas'
        : `Página ${pagination.page + 1} de ${pagination.totalPages}`;
    previousPageButton.disabled = pagination.page === 0;
    nextPageButton.disabled = pagination.totalPages === 0
        || pagination.page >= pagination.totalPages - 1;
    paginationControls.hidden = pagination.totalPages <= 1;
}

function resetProductForm()
{
    productForm.reset();
    productId.value = '';
    productError.hidden = true;
    productUsdPrice.hidden = true;
}

function setProductFieldsDisabled(disabled)
{
    productName.disabled = disabled;
    productDescription.disabled = disabled;
    productPrice.disabled = disabled;
}

function openCreateDialog()
{
    formMode = 'create';
    editingProductLoaded = true;
    resetProductForm();
    setProductFieldsDisabled(false);
    productTitle.textContent = 'Agregar producto';
    saveProductButton.disabled = false;
    saveProductButton.textContent = 'Crear producto';
    productDialog.showModal();
    productName.focus();
}

async function openEditDialog(id)
{
    formMode = 'edit';
    editingProductLoaded = false;
    resetProductForm();
    setProductFieldsDisabled(true);
    productId.value = id;
    productTitle.textContent = 'Editar producto';
    saveProductButton.disabled = true;
    saveProductButton.textContent = 'Cargando...';
    productDialog.showModal();

    try {
        const response = await fetch(`/api/products/${encodeURIComponent(id)}`, {
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        const product = await response.json();

        productId.value = product.id;
        productName.value = product.name;
        productDescription.value = product.description;
        productPrice.value = product.price;
        updateUsdPriceReference();
        editingProductLoaded = true;
        setProductFieldsDisabled(false);
        productName.focus();
    } catch (error) {
        console.error('No se pudo cargar el producto:', error);
        const message = error.message || 'No se pudo cargar el producto.';
        productError.textContent = message;
        productError.hidden = false;
        alert(`No se pudo cargar el producto: ${message}`);
    } finally {
        saveProductButton.disabled = !editingProductLoaded;
        saveProductButton.textContent = 'Guardar cambios';
    }
}

async function getErrorMessage(response)
{
    try {
        const data = await response.json();
        if (typeof data.error === 'string' && data.error.trim() !== '') {
            return data.error;
        }
    } catch(error) {
        console.warn('No se pudo leer el detalle del error:', error);
    }

    return `Error HTTP ${response.status}`;
}

async function deleteProduct(productId, productName)
{
    if (!window.confirm(`¿Eliminar producto "${productName}"?`)) {
        return;
    }

    try {
        const response = await fetch(`/api/products/${encodeURIComponent(productId)}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }
        await loadProducts();
    } catch (error) {
        console.error('No se pudo eliminar el producto:', error);
        alert(`No se pudo eliminar el producto: ${error.message || 'Error desconocido.'}`);
    }
}

productsBody.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) {
        console.error('sin trigger accion!!');
        return;
    }

    if (button.dataset.action === 'edit') {
        openEditDialog(button.dataset.productId);
    } else if (button.dataset.action === 'delete') {
        deleteProduct(button.dataset.productId, button.dataset.productName);
    }
});

productForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!editingProductLoaded) {
        return;
    }

    productError.hidden = true;
    saveProductButton.disabled = true;
    const isCreating = formMode === 'create';
    saveProductButton.textContent = isCreating ? 'Creando...' : 'Guardando...';

    try {
        const response = await fetch(
            isCreating ? '/api/products' : `/api/products/${encodeURIComponent(productId.value)}`,
            {
                method: isCreating ? 'POST' : 'PUT',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    name: productName.value.trim(),
                    description: productDescription.value.trim(),
                    price: Number(productPrice.value),
                }),
            }
        );
        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        productDialog.close();
        const pagination = await loadProducts();
        // if (isCreating && pagination && pagination.totalPages > 0) {
            // const lastPage = pagination.totalPages - 1;
            // if (lastPage !== currentPage) {
            // navigateToPage(lastPage);
            // }
        // }
    } catch (error) {
        console.error('No se pudo guardar el producto:', error);
        const message = error.message || 'No se pudo guardar el producto.';
        productError.textContent = message;
        productError.hidden = false;
        alert(`No se pudo guardar el producto: ${message}`);
    } finally {
        saveProductButton.disabled = false;
        saveProductButton.textContent = formMode === 'create' ? 'Crear producto' : 'Guardar cambios';
    }
});

document.getElementById('close-product').addEventListener('click', () => productDialog.close());
document.getElementById('cancel-product').addEventListener('click', () => productDialog.close());
addProductButton.addEventListener('click', openCreateDialog);
productPrice.addEventListener('input', updateUsdPriceReference);

async function loadProducts()
{
    return loadPage(currentPage);
}

async function loadPage(page)
{
    try {
        const query = new URLSearchParams({
            page: String(page),
            size: String(pageSize),
        });
        const response = await fetch(`/api/products?${query}`, {
            headers: { Accept: 'application/json' },
        });
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.error || `Error HTTP ${response.status}`);
        }

        if (data.pagination.totalPages > 0 && page >= data.pagination.totalPages) {
            currentPage = data.pagination.totalPages - 1;
            updatePaginationUrl(currentPage, pageSize, true);
            return loadPage(currentPage);
        }

        if (data.pagination.totalPages === 0 && page !== 0) {
            currentPage = 0;
            updatePaginationUrl(currentPage, pageSize, true);
            return loadPage(currentPage);
        }

        renderProducts(data.data, data.pagination);
        return data.pagination;
    } catch (error) {
        console.error('No se pudieron cargar los productos:', error);
        showTableMessage('No fue posible obtener los productos. Intenta actualizar la página.');
        return null;
    }
}

function navigateToPage(page)
{
    currentPage = page;
    updatePaginationUrl(currentPage, pageSize);
    loadPage(currentPage);
}

previousPageButton.addEventListener('click', () => {
    if (currentPage > 0) {
        navigateToPage(currentPage - 1);
    }
});

nextPageButton.addEventListener('click', () => {
    navigateToPage(currentPage + 1);
});

// Al actualizarse el history
window.addEventListener('popstate', () => {
    const pagination = readPaginationFromUrl();
    currentPage = pagination.page;
    pageSize = pagination.size;
    updatePaginationUrl(currentPage, pageSize, true);
    loadPage(currentPage);
});

updatePaginationUrl(currentPage, pageSize, true);
loadExchangeRate();
loadProducts();
