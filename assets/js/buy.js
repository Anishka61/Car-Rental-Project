document.addEventListener('DOMContentLoaded', function() {
  const carList = document.getElementById('car-list');
  const loading = document.getElementById('loading');
  const modal = document.getElementById('car-modal');
  const closeModal = document.querySelector('.close');
  const pagination = document.getElementById('pagination');

  // Search and filters
  const searchInput = document.getElementById('search-input');
  const searchBtn = document.getElementById('search-btn');
  const brandFilter = document.getElementById('brand-filter');
  const fuelFilter = document.getElementById('fuel-filter');
  const priceFilter = document.getElementById('price-filter');

  let currentPage = 1;

  // Load cars from API
  async function loadCars(page = 1) {
    try {
      loading.style.display = 'block';
      carList.innerHTML = '';
      pagination.innerHTML = '';

      // Build query string with filters
      const searchQuery = searchInput.value.trim();
      const brand = brandFilter.value;
      const fuelType = fuelFilter.value;
      const priceRange = priceFilter.value;

      let queryString = `pageNumber=${page}`;

      if (searchQuery) {
        queryString += `&keyword=${encodeURIComponent(searchQuery)}`;
      }

      if (brand) {
        queryString += `&brand=${encodeURIComponent(brand)}`;
      }

      if (fuelType) {
        queryString += `&fuelType=${encodeURIComponent(fuelType)}`;
      }

      if (priceRange) {
        const [min, max] = priceRange.split('-');
        queryString += `&minPrice=${min}&maxPrice=${max}`;
      }

      // Fetch both dealer cars and user listings
      const carResponse = await fetch(`/api/cars?${queryString}`);
      const userListingsResponse = await fetch(`/api/cars/sell?${queryString}`);

      if (!carResponse.ok || !userListingsResponse.ok) {
        throw new Error('Failed to load cars');
      }

      const carData = await carResponse.json();
      const userListingsData = await userListingsResponse.json();

      // Combine both data sets (only active user listings)
      const activeUserListings = userListingsData.listings.filter(listing => listing.status === 'active');
      const totalCars = [...carData.cars, ...activeUserListings];

      loading.style.display = 'none';

      if (totalCars.length === 0) {
        carList.innerHTML = '<p class="no-result">No cars found matching your criteria. Try adjusting your filters.</p>';
        return;
      }

      // Display cars in the UI
      totalCars.forEach(car => {
        // Determine if it's a dealer car or user listing
        const isUserListing = car.owner !== undefined;

        // Get appropriate image URL
        const imageUrl = car.images && car.images.length > 0
          ? car.images[0]
          : '/images/car-placeholder.jpg';

        const carDiv = document.createElement('div');
        carDiv.classList.add('car-item');

        // Extract car details (different structure for dealer cars vs user listings)
        const brand = isUserListing ? car.make : car.brand;
        const model = car.model;
        const year = car.year;
        const price = car.price;
        const mileage = car.mileage;

        // Other specs that might be different
        const engine = isUserListing ? 'Contact seller for details' : car.engine;
        const transmission = isUserListing ? 'Contact seller for details' : car.transmission;
        const fuelType = isUserListing ? 'Contact seller for details' : car.fuelType;
        const seatingCapacity = isUserListing ? 'Contact seller for details' : car.seatingCapacity;
        const color = isUserListing ? 'Contact seller for details' : car.color;

        carDiv.innerHTML = `
          <img src="${imageUrl}" alt="${brand} ${model}">
          <h3>${brand} ${model} (${year})</h3>
          <p class="price">₹${price.toLocaleString()}</p>
          <div class="specifications">
            <p><strong>Type:</strong> ${isUserListing ? 'User Listing' : 'Dealer Car'}</p>
            <p><strong>Mileage:</strong> ${mileage} km</p>
            <p><strong>Engine:</strong> ${engine}</p>
            <p><strong>Transmission:</strong> ${transmission}</p>
            <p><strong>Fuel Type:</strong> ${fuelType}</p>
          </div>
          <button onclick="showCarDetails('${car._id}', ${isUserListing})">View Details</button>
        `;

        carList.appendChild(carDiv);
      });

      // Set up pagination
      const totalPages = Math.max(carData.pages, userListingsData.pages);
      if (totalPages > 1) {
        // Previous button
        const prevButton = document.createElement('button');
        prevButton.textContent = 'Previous';
        prevButton.disabled = page === 1;
        prevButton.addEventListener('click', () => loadCars(page - 1));
        pagination.appendChild(prevButton);

        // Page buttons
        for (let i = 1; i <= totalPages; i++) {
          const pageButton = document.createElement('button');
          pageButton.textContent = i;
          pageButton.classList.toggle('active', i === page);
          pageButton.addEventListener('click', () => loadCars(i));
          pagination.appendChild(pageButton);
        }

        // Next button
        const nextButton = document.createElement('button');
        nextButton.textContent = 'Next';
        nextButton.disabled = page === totalPages;
        nextButton.addEventListener('click', () => loadCars(page + 1));
        pagination.appendChild(nextButton);
      }

      currentPage = page;

    } catch (error) {
      loading.style.display = 'none';
      carList.innerHTML = '<p class="error">Failed to load cars. Please try again later.</p>';
      console.error('Error loading cars:', error);
    }
  }

  // Show car details in modal
  window.showCarDetails = async function(carId, isUserListing) {
    try {
      const endpoint = isUserListing ? `/api/cars/sell/${carId}` : `/api/cars/${carId}`;
      const response = await fetch(endpoint);

      if (!response.ok) {
        throw new Error('Failed to load car details');
      }

      const car = await response.json();

      // Determine if it's a dealer car or user listing
      const brand = isUserListing ? car.make : car.brand;
      const model = car.model;
      const imageUrl = car.images && car.images.length > 0
        ? car.images[0]
        : '/images/car-placeholder.jpg';

      document.getElementById('modal-title').innerText = `${brand} ${model} (${car.year})`;
      document.getElementById('modal-image').src = imageUrl;
      document.getElementById('modal-price').innerText = `₹${car.price.toLocaleString()}`;

      const modalSpecs = document.getElementById('modal-specifications');

      if (isUserListing) {
        // User listing details
        modalSpecs.innerHTML = `
          <p><strong>Owner:</strong> ${car.owner?.name || 'Private Seller'}</p>
          <p><strong>Contact:</strong> ${car.contact}</p>
          <p><strong>Year:</strong> ${car.year}</p>
          <p><strong>Mileage:</strong> ${car.mileage} km</p>
          <p><strong>Description:</strong> ${car.description}</p>
        `;

        if (car.features && car.features.length > 0) {
          modalSpecs.innerHTML += '<p><strong>Features:</strong></p><ul>';
          car.features.forEach(feature => {
            modalSpecs.innerHTML += `<li>${feature}</li>`;
          });
          modalSpecs.innerHTML += '</ul>';
        }

        // Update action buttons
        document.getElementById('view-details-btn').href = `/car-detail.html?id=${car._id}&type=user`;
        document.getElementById('contact-seller-btn').style.display = 'inline-block';
        document.getElementById('contact-seller-btn').onclick = () => {
          window.location.href = `mailto:?subject=Inquiry about ${brand} ${model}&body=Hello,%0D%0A%0D%0AI am interested in your ${brand} ${model} (${car.year}) listed on CaroCrate.%0D%0A%0D%0APlease contact me for further discussion.%0D%0A%0D%0AThank you.`;
        };
      } else {
        // Dealer car details
        modalSpecs.innerHTML = `
          <p><strong>Engine:</strong> ${car.engine}</p>
          <p><strong>Mileage:</strong> ${car.mileage} kmpl</p>
          <p><strong>Transmission:</strong> ${car.transmission}</p>
          <p><strong>Fuel Type:</strong> ${car.fuelType}</p>
          <p><strong>Seats:</strong> ${car.seatingCapacity}</p>
          <p><strong>Color:</strong> ${car.color}</p>
          <p><strong>Year:</strong> ${car.year}</p>
          <p><strong>Description:</strong> ${car.description.substring(0, 150)}...</p>
        `;

        if (car.features && car.features.length > 0) {
          modalSpecs.innerHTML += '<p><strong>Features:</strong></p><ul>';
          car.features.slice(0, 5).forEach(feature => {
            modalSpecs.innerHTML += `<li>${feature}</li>`;
          });
          if (car.features.length > 5) {
            modalSpecs.innerHTML += `<li>+ ${car.features.length - 5} more features</li>`;
          }
          modalSpecs.innerHTML += '</ul>';
        }

        // Update action buttons
        document.getElementById('view-details-btn').href = `/car-detail.html?id=${car._id}&type=dealer`;
        document.getElementById('contact-seller-btn').style.display = 'inline-block';
        document.getElementById('contact-seller-btn').textContent = 'Contact Dealer';
        document.getElementById('contact-seller-btn').onclick = () => {
          window.location.href = `/contact.html?car=${car._id}`;
        };
      }

      modal.style.display = 'flex';
    } catch (error) {
      console.error('Error showing car details:', error);
      alert('Failed to load car details. Please try again.');
    }
  };

  // Close modal when clicking on X
  closeModal.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  // Close modal when clicking outside
  window.addEventListener('click', (event) => {
    if (event.target === modal) {
      modal.style.display = 'none';
    }
  });

  // Search functionality
  searchBtn.addEventListener('click', () => {
    loadCars(1); // Reset to first page when searching
  });

  searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      loadCars(1); // Reset to first page when searching
    }
  });

  // Filter functionality
  brandFilter.addEventListener('change', () => loadCars(1));
  fuelFilter.addEventListener('change', () => loadCars(1));
  priceFilter.addEventListener('change', () => loadCars(1));

  // Populate brand filter options from available cars
  async function populateBrandFilter() {
    try {
      const response = await fetch('/api/cars/brands');
      const brands = await response.json();

      brands.forEach(brand => {
        const option = document.createElement('option');
        option.value = brand;
        option.textContent = brand;
        brandFilter.appendChild(option);
      });
    } catch (error) {
      console.error('Error loading brands:', error);
    }
  }

  // Load cars on page load
  loadCars();
  populateBrandFilter();
});
