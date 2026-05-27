/**
 * NEXUS Esports - Gallery & Lightbox JavaScript File
 */

document.addEventListener('DOMContentLoaded', () => {
    initGalleryFilters();
    initLightbox();
    initLazyLoading();
});

/* ==========================================================================
   Kategorie-Filter
   ========================================================================== */
function initGalleryFilters() {
    const filterButtons = document.querySelectorAll('.gallery-filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (filterButtons.length === 0 || galleryItems.length === 0) return;

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(b => b.classList.remove('active'));
            // Add active to current button
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');

                if (filterValue === 'all' || itemCategory === filterValue) {
                    // Show item
                    item.style.display = 'block';
                    // Retrigger animation
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    // Hide item with transition
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

/* ==========================================================================
   Lightbox-Overlay
   ========================================================================== */
function initLightbox() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    // Check if gallery items exist and if lightbox elements exist (or we can inject them)
    if (galleryItems.length === 0) return;

    // Create lightbox HTML if it doesn't exist
    let lightbox = document.getElementById('lightbox');
    if (!lightbox) {
        lightbox = document.createElement('div');
        lightbox.id = 'lightbox';
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <button class="lightbox-close" id="lightbox-close" aria-label="Schließen">&times;</button>
                <img src="" alt="" class="lightbox-img" id="lightbox-img">
                <div class="lightbox-caption" id="lightbox-caption"></div>
                <button class="lightbox-nav lightbox-prev" id="lightbox-prev" aria-label="Vorheriges Bild">&#10094;</button>
                <button class="lightbox-nav lightbox-next" id="lightbox-next" aria-label="Nächstes Bild">&#10095;</button>
            </div>
        `;
        document.body.appendChild(lightbox);
    }

    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const closeBtn = document.getElementById('lightbox-close');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');
    
    let currentIndex = 0;
    const visibleImages = [];

    // Helper to get only currently visible images
    const updateVisibleImages = () => {
        visibleImages.length = 0; // Clear
        document.querySelectorAll('.gallery-item').forEach(item => {
            if (item.style.display !== 'none') {
                const img = item.querySelector('.gallery-img');
                const title = item.querySelector('.gallery-item-title');
                if (img) {
                    visibleImages.push({
                        src: img.getAttribute('data-fullsrc') || img.getAttribute('src'),
                        alt: img.getAttribute('alt') || '',
                        caption: title ? title.textContent : ''
                    });
                }
            }
        });
    };

    const showImage = (index) => {
        if (index < 0 || index >= visibleImages.length) return;
        currentIndex = index;
        
        const imgData = visibleImages[currentIndex];
        lightboxImg.src = imgData.src;
        lightboxImg.alt = imgData.alt;
        lightboxCaption.textContent = imgData.caption;
        
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden'; // Lock background scroll
    };

    const closeLightbox = () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = ''; // Restore scroll
    };

    const nextImage = () => {
        let index = currentIndex + 1;
        if (index >= visibleImages.length) index = 0;
        showImage(index);
    };

    const prevImage = () => {
        let index = currentIndex - 1;
        if (index < 0) index = visibleImages.length - 1;
        showImage(index);
    };

    // Bind item click
    galleryItems.forEach(item => {
        item.addEventListener('click', () => {
            updateVisibleImages();
            const img = item.querySelector('.gallery-img');
            const targetSrc = img ? (img.getAttribute('data-fullsrc') || img.getAttribute('src')) : '';
            
            const index = visibleImages.findIndex(imgData => imgData.src === targetSrc);
            if (index !== -1) {
                showImage(index);
            }
        });
    });

    // Close on click
    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    // Nav click
    nextBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        nextImage();
    });
    prevBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        prevImage();
    });

    // Keyboard events
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('active')) return;
        
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        } else if (e.key === 'ArrowLeft') {
            prevImage();
        }
    });
}

/* ==========================================================================
   Lazy-Loading via Intersection Observer
   ========================================================================== */
function initLazyLoading() {
    const lazyImages = document.querySelectorAll('.gallery-img.lazy-load');

    if ('IntersectionObserver' in window && lazyImages.length > 0) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const image = entry.target;
                    const src = image.getAttribute('data-src');
                    
                    if (src) {
                        image.src = src;
                        image.addEventListener('load', () => {
                            image.classList.remove('lazy-load');
                        });
                    }
                    
                    observer.unobserve(image);
                }
            });
        });

        lazyImages.forEach(image => {
            imageObserver.observe(image);
        });
    } else {
        // Fallback: immediately load all images
        lazyImages.forEach(image => {
            const src = image.getAttribute('data-src');
            if (src) {
                image.src = src;
                image.classList.remove('lazy-load');
            }
        });
    }
}
