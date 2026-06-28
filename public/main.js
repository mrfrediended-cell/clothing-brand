// Theme Toggle Logic
const themeToggle = document.getElementById('themeToggle');
const body = document.body;
const moonIcon = document.getElementById('moon-icon');
const sunIcon = document.getElementById('sun-icon');

// Check for saved theme
const savedTheme = localStorage.getItem('aura-theme');
if (savedTheme === 'light') {
    body.classList.add('light-mode');
    moonIcon.style.display = 'none';
    sunIcon.style.display = 'block';
}

themeToggle.addEventListener('click', () => {
    body.classList.toggle('light-mode');
    
    if (body.classList.contains('light-mode')) {
        localStorage.setItem('aura-theme', 'light');
        moonIcon.style.display = 'none';
        sunIcon.style.display = 'block';
    } else {
        localStorage.setItem('aura-theme', 'dark');
        moonIcon.style.display = 'block';
        sunIcon.style.display = 'none';
    }
});

// Navbar Scroll Effect
const navbar = document.getElementById('navbar');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});

// Close mobile menu when link is clicked
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});

// Scroll Animations (Intersection Observer)
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15
};

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Apply delay if specified
            const delay = entry.target.getAttribute('data-delay');
            if (delay) {
                entry.target.style.transitionDelay = delay;
            }
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Select all elements to animate
const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right');
animatedElements.forEach(el => observer.observe(el));

// Carousel Logic
const track = document.querySelector('.carousel-track');
const slides = Array.from(track.children);
const nextButton = document.querySelector('.next-btn');
const prevButton = document.querySelector('.prev-btn');
const dotsContainer = document.querySelector('.carousel-dots');

let currentSlide = 0;

// Create dots
slides.forEach((_, index) => {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (index === 0) dot.classList.add('active');
    dot.addEventListener('click', () => moveToSlide(index));
    dotsContainer.appendChild(dot);
});

const dots = Array.from(dotsContainer.children);

const moveToSlide = (index) => {
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach(dot => dot.classList.remove('active'));
    dots[index].classList.add('active');
    currentSlide = index;
};

nextButton.addEventListener('click', () => {
    if (currentSlide < slides.length - 1) {
        moveToSlide(currentSlide + 1);
    } else {
        moveToSlide(0); // loop back to first
    }
});

prevButton.addEventListener('click', () => {
    if (currentSlide > 0) {
        moveToSlide(currentSlide - 1);
    } else {
        moveToSlide(slides.length - 1); // loop back to last
    }
});

// Auto-advance carousel
setInterval(() => {
    if (currentSlide < slides.length - 1) {
        moveToSlide(currentSlide + 1);
    } else {
        moveToSlide(0);
    }
}, 5000);


// FAQ Accordion Logic
const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    question.addEventListener('click', () => {
        // Close other open items
        faqItems.forEach(otherItem => {
            if (otherItem !== item && otherItem.classList.contains('active')) {
                otherItem.classList.remove('active');
            }
        });
        
        // Toggle current item
        item.classList.toggle('active');
    });
});


// Form Submission
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = contactForm.querySelector('button');
        const originalText = btn.textContent;
        btn.textContent = 'Sending...';
        btn.style.backgroundColor = '#fff';
        btn.style.color = '#000';
        
        // Simulate API call
        setTimeout(() => {
            btn.textContent = 'Message Sent!';
            btn.style.backgroundColor = 'green';
            btn.style.color = '#fff';
            contactForm.reset();
            
            setTimeout(() => {
                btn.textContent = originalText;
                btn.style.backgroundColor = '';
                btn.style.color = '';
            }, 3000);
        }, 1500);
    });
}

// Checkout Wallet Modal Logic
const checkoutModal = document.getElementById('checkout-modal');
const checkoutOverlay = document.getElementById('checkout-overlay');
const checkoutClose = document.getElementById('checkout-close');

// Elements to populate
const checkoutImg = document.getElementById('checkout-img');
const checkoutName = document.getElementById('checkout-name');
const checkoutPrice = document.getElementById('checkout-price');

// Containers
const paymentOptionsContainer = document.getElementById('payment-options-container');
const checkoutMessage = document.getElementById('checkout-message');

function openCheckoutModal(productData) {
    if(!checkoutModal) return;
    
    // Reset states
    paymentOptionsContainer.style.display = 'block';
    checkoutMessage.style.display = 'none';
    document.querySelectorAll('.payment-btn').forEach(btn => btn.classList.remove('processing'));
    
    // Populate data
    checkoutImg.src = productData.image;
    checkoutImg.alt = productData.name;
    checkoutName.textContent = productData.name;
    checkoutPrice.textContent = '$' + productData.price;
    
    // Show modal
    checkoutModal.classList.add('active');
}

function closeCheckoutModal() {
    if(!checkoutModal) return;
    checkoutModal.classList.remove('active');
}

// Attach event listeners to all "Add to Cart" buttons
document.querySelectorAll('.btn-buy-now').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const productData = {
            id: button.getAttribute('data-id'),
            name: button.getAttribute('data-name'),
            price: button.getAttribute('data-price'),
            image: button.getAttribute('data-image')
        };
        openCheckoutModal(productData);
    });
});

// Close listeners
if (checkoutClose) checkoutClose.addEventListener('click', closeCheckoutModal);
if (checkoutOverlay) checkoutOverlay.addEventListener('click', closeCheckoutModal);

// Payment processing simulation
window.processPayment = function(buttonElement, method) {
    // Add processing state to the clicked button
    buttonElement.classList.add('processing');
    
    // Disable all other buttons
    document.querySelectorAll('.payment-btn').forEach(btn => {
        if (btn !== buttonElement) {
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';
        }
    });

    // Simulate network delay
    setTimeout(() => {
        paymentOptionsContainer.style.display = 'none';
        checkoutMessage.style.display = 'block';
        
        // Reset styles for next time
        buttonElement.classList.remove('processing');
        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.style.opacity = '1';
            btn.style.pointerEvents = 'auto';
        });
    }, 2000);
};

