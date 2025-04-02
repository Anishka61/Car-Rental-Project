
document.addEventListener('DOMContentLoaded', function() {
  // Get filter elements
  const typeFilter = document.getElementById('type-filter');
  const priceFilter = document.getElementById('price-filter');
  const carGrid = document.getElementById('car-grid');

  // Exit if any of the elements don't exist
  if (!typeFilter || !priceFilter || !carGrid) {
    console.log('Filter elements not found on this page');
    return;
  }

  console.log('Car filters initialized');

  // Apply filters when selecting an option
  function applyFilters() {
    const typeValue = typeFilter.value;
    const priceValue = priceFilter.value;

    console.log(`Applying filters - Type: ${typeValue}, Price: ${priceValue}`);

    // Get all car model elements
    const carModels = carGrid.querySelectorAll('.car-model');
    let visibleCount = 0;

    // Loop through each car and check against filters
    carModels.forEach(car => {
      const carType = car.getAttribute('data-type');
      const carPrice = car.getAttribute('data-price');

      // Determine if car matches the selected filters
      // "all" means include all values for that filter
      const typeMatch = typeValue === 'all' || carType === typeValue;
      const priceMatch = priceValue === 'all' || carPrice === priceValue;

      // Show or hide based on filter match
      if (typeMatch && priceMatch) {
        car.style.display = '';
        visibleCount++;
      } else {
        car.style.display = 'none';
      }
    });

    console.log(`Filter applied: ${visibleCount} cars visible out of ${carModels.length}`);

    // Show a message if no cars match filters
    const noResultsMessage = document.getElementById('no-results-message');
    if (visibleCount === 0) {
      // Create message if it doesn't exist
      if (!noResultsMessage) {
        const message = document.createElement('div');
        message.id = 'no-results-message';
        message.className = 'no-results';
        message.innerHTML = 'No cars match your selected filters. Please try different criteria.';
        carGrid.appendChild(message);
      } else {
        noResultsMessage.style.display = '';
      }
    } else if (noResultsMessage) {
      // Hide message if we have results
      noResultsMessage.style.display = 'none';
    }
  }

  // Add event listeners to filters
  typeFilter.addEventListener('change', applyFilters);
  priceFilter.addEventListener('change', applyFilters);

  // Reset filters
  function resetFilters() {
    typeFilter.value = 'all';
    priceFilter.value = 'all';
    applyFilters();
  }

  // Add reset button if it exists
  const resetButton = document.getElementById('reset-filters');
  if (resetButton) {
    resetButton.addEventListener('click', resetFilters);
  }

  // Apply filters on page load (in case there are default selections)
  applyFilters();

  // Helper function to check if all cars have necessary data attributes
  function validateCarAttributes() {
    const carModels = carGrid.querySelectorAll('.car-model');
    let missingAttributes = 0;

    carModels.forEach((car, index) => {
      const carType = car.getAttribute('data-type');
      const carPrice = car.getAttribute('data-price');

      if (!carType || !carPrice) {
        console.warn(`Car at index ${index} is missing data attributes. Type: ${carType}, Price: ${carPrice}`);
        missingAttributes++;
      }
    });

    if (missingAttributes > 0) {
      console.warn(`Found ${missingAttributes} cars with missing data attributes. Filtering may not work correctly.`);
    }
  }

  // Run validation check
  validateCarAttributes();
});
