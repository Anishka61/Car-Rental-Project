// script.js
const typeFilter = document.getElementById('type-filter');
const priceFilter = document.getElementById('price-filter');
const carGrid = document.getElementById('car-grid');
const carModels = document.querySelectorAll('.car-model');

function filterCars() {
    const selectedType = typeFilter.value;
    const selectedPrice = priceFilter.value;

    carModels.forEach(model => {
        const modelType = model.getAttribute('data-type');
        const modelPrice = model.getAttribute('data-price');

        const typeMatch = selectedType === 'all' || modelType === selectedType;
        const priceMatch = selectedPrice === 'all' || modelPrice === selectedPrice;

        if (typeMatch && priceMatch) {
            model.style.display = 'block';
        } else {
            model.style.display = 'none';
        }
    });
}

typeFilter.addEventListener('change', filterCars);
priceFilter.addEventListener('change', filterCars);

// Initial render (no filtering applied)
filterCars();