document.addEventListener('DOMContentLoaded', function() {
  const carForm = document.getElementById('carForm');
  const confirmation = document.getElementById('confirmation');
  const backToTopButton = document.getElementById('backToTop');

  // Check if user is logged in
  const userInfo = localStorage.getItem('userInfo');

  // Show back to top button on scroll
  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
      backToTopButton.classList.remove('hidden');
    } else {
      backToTopButton.classList.add('hidden');
    }
  });

  // Scroll to top on button click
  backToTopButton.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // Handle form submission
  carForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    // Check if user is logged in
    if (!userInfo) {
      alert('Please log in to sell your car');
      window.location.href = '/login.php';
      return;
    }

    // Get form values
    const make = document.getElementById('make').value;
    const model = document.getElementById('model').value;
    const year = document.getElementById('year').value;
    const mileage = document.getElementById('mileage').value;
    const price = document.getElementById('price').value;
    const contact = document.getElementById('contact').value;
    const description = document.getElementById('description').value;
    const carImages = document.getElementById('carImage').files;
    const engine = document.getElementById('engine').value;
    const transmission = document.getElementById('transmission').value;
    const fuelType = document.getElementById('fuel_type').value;
    const color = document.getElementById('color').value;
    const seats = document.getElementById('seats').value;
    const features = Array.from(document.querySelectorAll('input[name="features"]:checked')).map(el => el.value);

    // Create FormData object to send files
    const formData = new FormData();
    formData.append('make', make);
    formData.append('model', model);
    formData.append('year', year);
    formData.append('mileage', mileage);
    formData.append('price', price);
    formData.append('contact', contact);
    formData.append('description', description);
    formData.append('engine', engine);
    formData.append('transmission', transmission);
    formData.append('fuel_type', fuelType);
    formData.append('color', color);
    formData.append('seats', seats);


    // Add features
    features.forEach(feature => {
      formData.append('features', feature);
    });

    // Add images
    for (let i = 0; i < carImages.length; i++) {
      formData.append('images', carImages[i]);
    }

    try {
      const userData = JSON.parse(userInfo);

      const response = await fetch('/api/cars/sell', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${userData.token}`,
        },
        body: formData,
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Failed to submit car details');
      }

      // Show confirmation message
      carForm.classList.add('hidden');
      confirmation.classList.remove('hidden');

    } catch (error) {
      console.error('Error submitting car details:', error);
      alert(`Failed to submit car details: ${error.message}`);
    }
  });

  // Preview uploaded images
  document.getElementById('carImage').addEventListener('change', function(event) {
    const files = event.target.files;
    const previewContainer = document.createElement('div');
    previewContainer.style.display = 'flex';
    previewContainer.style.flexWrap = 'wrap';
    previewContainer.style.gap = '10px';
    previewContainer.style.marginBottom = '20px';

    for (const file of files) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.style.width = '100px';
        img.style.height = 'auto';
        img.style.borderRadius = '6px';
        previewContainer.appendChild(img);
      };
      reader.readAsDataURL(file);
    }

    const existingPreview = document.querySelector('.image-preview');
    if (existingPreview) {
      existingPreview.remove();
    }

    previewContainer.classList.add('image-preview');
    carForm.insertBefore(previewContainer, document.querySelector('button'));
  });
});
