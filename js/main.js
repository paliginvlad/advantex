// Mobile menu toggle
function toggleMobileMenu() {
    const nav = document.querySelector('.navigation');
    const toggle = document.querySelector('.mobile-menu-toggle');
    
    nav.classList.toggle('active');
    toggle.classList.toggle('active');
}

// FAQ toggle functionality
function toggleFAQ(element) {
    const answer = element.nextElementSibling;
    const toggle = element.querySelector('.faq-toggle');
    
    // Close all other FAQ items
    document.querySelectorAll('.faq-answer').forEach(item => {
        if (item !== answer) {
            item.classList.remove('active');
            item.previousElementSibling.querySelector('.faq-toggle').textContent = '+';
        }
    });
    
    // Toggle current FAQ item
    answer.classList.toggle('active');
    toggle.textContent = answer.classList.contains('active') ? '−' : '+';
}

// Gallery functionality
let currentImageIndex = 0;
let currentGalleryImages = [];

function showGalleryTab(tabName) {
    // Update active tab
    document.querySelectorAll('.gallery-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Show/hide gallery items based on category
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        if (tabName === 'all' || item.dataset.category === tabName) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Update current gallery images array
    updateCurrentGalleryImages();
}

function showCeilingTab(ceilingType) {
    // Update active tab
    document.querySelectorAll('.ceiling-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Show/hide gallery items based on ceiling type
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        if (item.dataset.ceilingType === ceilingType) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Update current gallery images array
    updateCurrentGalleryImages();
}

function updateCurrentGalleryImages() {
    // Get all visible gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    const visibleItems = Array.from(galleryItems).filter(item => {
        const style = item.style.display;
        return style !== 'none';
    });
    
    currentGalleryImages = visibleItems.map(item => {
        const img = item.querySelector('img');
        if (img) {
            return {
                src: img.src,
                alt: img.alt || ''
            };
        }
        return null;
    }).filter(item => item !== null);
}

function openModal(imageSrc) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    
    if (!modal || !modalImg) return;
    
    // Update current gallery images if not already done
    if (currentGalleryImages.length === 0) {
        updateCurrentGalleryImages();
    }
    
    // Find the index of the clicked image
    currentImageIndex = currentGalleryImages.findIndex(img => img.src.includes(imageSrc) || imageSrc.includes(img.src));
    
    // If not found, try to find by filename
    if (currentImageIndex === -1) {
        const filename = imageSrc.split('/').pop();
        currentImageIndex = currentGalleryImages.findIndex(img => img.src.includes(filename));
    }
    
    // If still not found, set to 0
    if (currentImageIndex === -1) {
        currentImageIndex = 0;
    }
    
    modal.style.display = 'block';
    modalImg.src = imageSrc;
    modalImg.alt = currentGalleryImages[currentImageIndex]?.alt || '';
    
    // Prevent body scroll when modal is open
    document.body.style.overflow = 'hidden';
}

function closeModal() {
     const modal = document.getElementById('imageModal');
    if (modal) {
        modal.style.display = 'none';
        // Re-enable body scroll when modal is closed
        document.body.style.overflow = 'auto';
    }
}

function changeImage(direction) {
    if (currentGalleryImages.length === 0) return;
    currentImageIndex += direction;
    
    if (currentImageIndex >= currentGalleryImages.length) {
        currentImageIndex = 0;
    } else if (currentImageIndex < 0) {
        currentImageIndex = currentGalleryImages.length - 1;
    }
    
    const modalImg = document.getElementById('modalImage');
   if (modalImg && currentGalleryImages[currentImageIndex]) {
        modalImg.src = currentGalleryImages[currentImageIndex].src;
        modalImg.alt = currentGalleryImages[currentImageIndex].alt;
    }
}

// Initialize gallery on page load
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for images to load, then update gallery
    setTimeout(updateCurrentGalleryImages, 100);
    
    // Close modal when clicking outside the image
    const modal = document.getElementById('imageModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    }
    
    // Keyboard navigation for modal
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('imageModal');
        if (modal && modal.style.display === 'block') {
            if (e.key === 'Escape') {
                closeModal();
            } else if (e.key === 'ArrowLeft') {
                changeImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeImage(1);
            }
        }
    });
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add scroll effect to header
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (window.scrollY > 100) {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.backdropFilter = 'blur(10px)';
    } else {
        header.style.background = '#fff';
        header.style.backdropFilter = 'none';
    }
});