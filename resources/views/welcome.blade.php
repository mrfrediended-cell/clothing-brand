<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA | Premium Clothing Brand</title>
    <meta name="description" content="AURA - A premium luxury clothing brand featuring modern designs with a touch of gold.">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ time() }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav id="navbar">
        <div class="logo">AURA</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#reviews">Reviews</a></li>
            @auth
                @if(auth()->user()->role === 'admin')
                    <li><a href="{{ url('/admin') }}">Admin Panel</a></li>
                @else
                    <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                @endif
            @else
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            @endauth
        </ul>
        <div class="nav-actions">
            <button id="themeToggle" class="theme-toggle" aria-label="Toggle Theme">
                <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </button>
            <div class="hamburger">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-background" style="background-image: url('{{ asset(\App\Models\Setting::get('hero_background_image', 'assets/images/hero.png')) }}');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>{{ \App\Models\Setting::get('hero_title', 'Redefine Your Style') }}</h1>
            <p>{{ \App\Models\Setting::get('hero_subtitle', 'Experience the pinnacle of luxury fashion. Deep tones. Rich gold.') }}</p>
            <a href="#products" class="btn btn-primary">Shop the Collection</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section-padding">
        <div class="container">
            <div class="section-title ">
                <h2>Our Story</h2>
                <div class="divider"></div>
            </div>
            <div class="about-content">
                <div class="about-text fade-in-left">
                    <h3>Crafted for the Elite</h3>
                    <p>At AURA, we believe that true luxury lies in the details. Founded with a vision to blend minimalist aesthetics with opulent materials, every piece in our collection is meticulously crafted to make a statement.</p>
                    <p>Our signature black and gold palette reflects power, elegance, and unyielding confidence. Join the movement.</p>
                </div>
                <div class="about-image fade-in-right">
                    <img src="{{ asset('assets/images/product_jacket.png') }}" alt="AURA Craftsmanship">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="products section-padding bg-alternate">
        <div class="container">
            <div class="section-title ">
                <h2>Featured Collection</h2>
                <div class="divider"></div>
            </div>
            <div class="product-grid">
                @foreach(\App\Models\Product::all() as $index => $product)
                <div class="product-card fade-in-up" data-delay="{{ 0.1 * ($index + 1) }}s">
                    <div class="product-image">
                        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <p class="price">${{ number_format($product->price, 2) }}</p>
                        <button class="btn btn-outline btn-buy-now" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ number_format($product->price, 2) }}" data-image="{{ asset($product->image_path) }}">Add to Cart</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Product Gallery -->
    <section id="gallery" class="gallery section-padding">
        <div class="container">
            <div class="section-title ">
                <h2>The Lookbook</h2>
                <div class="divider"></div>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item " data-delay="0.1s">
                    <img src="{{ asset('assets/images/gallery_1.png') }}" alt="Fashion Model">
                </div>
                <div class="gallery-item " data-delay="0.2s">
                    <img src="{{ asset('assets/images/gallery_2.png') }}" alt="Fabric Texture Detail">
                </div>
                <div class="gallery-item " data-delay="0.3s">
                    <img src="{{ asset('assets/images/hero.png') }}" alt="Editorial Campaign">
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Carousel -->
    <section id="reviews" class="reviews section-padding bg-alternate">
        <div class="container">
            <div class="section-title ">
                <h2>Testimonials</h2>
                <div class="divider"></div>
            </div>
            <div class="carousel-container ">
                <button class="carousel-btn prev-btn" aria-label="Previous Review">&#10094;</button>
                <div class="carousel-track">
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p class="review-text">"The quality is unmatched. The gold accents on the black fabric look incredibly premium. Worth every penny."</p>
                        <p class="reviewer">- James T.</p>
                    </div>
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p class="review-text">"AURA has completely elevated my wardrobe. The leather jacket is a masterpiece of design and comfort."</p>
                        <p class="reviewer">- Sarah L.</p>
                    </div>
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p class="review-text">"Fast shipping, exquisite packaging, and the clothing is just stunning. A true luxury experience."</p>
                        <p class="reviewer">- Michael B.</p>
                    </div>
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p class="review-text">"I get compliments every time I wear my AURA hoodie. The materials feel so expensive."</p>
                        <p class="reviewer">- David R.</p>
                    </div>
                </div>
                <button class="carousel-btn next-btn" aria-label="Next Review">&#10095;</button>
            </div>
            <div class="carousel-dots"></div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq section-padding">
        <div class="container">
            <div class="section-title ">
                <h2>Frequently Asked Questions</h2>
                <div class="divider"></div>
            </div>
            <div class="faq-container ">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What makes AURA clothing premium?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We source only the finest fabrics from top-tier mills across the globe. Our garments are meticulously handcrafted by experienced artisans, ensuring perfect fits and uncompromising quality in every stitch.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you ship internationally?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer worldwide shipping via express couriers. International orders typically arrive within 3-7 business days depending on the destination.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What is your return policy?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We accept returns within 30 days of delivery. Items must be unworn, with all original tags attached. VIP Gold members enjoy complimentary return shipping.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How do I care for my garments?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Each piece comes with specific care instructions. Generally, we recommend dry cleaning for our leather and delicate items to preserve the richness of the fabric and gold accents.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="pricing section-padding bg-alternate">
        <div class="container">
            <div class="section-title ">
                <h2>Membership Tiers</h2>
                <div class="divider"></div>
                <p class="section-subtitle">Unlock exclusive access to limited drops and VIP events.</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card " data-delay="0.1s">
                    <h3>Silver</h3>
                    <div class="price"><span>$</span>99<span>/mo</span></div>
                    <ul>
                        <li>Early access to sales</li>
                        <li>Free standard shipping</li>
                        <li>Exclusive newsletter</li>
                    </ul>
                    <button class="btn btn-outline">Join Silver</button>
                </div>
                <div class="pricing-card premium " data-delay="0.2s">
                    <div class="badge">Most Popular</div>
                    <h3>Gold</h3>
                    <div class="price"><span>$</span>199<span>/mo</span></div>
                    <ul>
                        <li>Guaranteed limited drops</li>
                        <li>Free express shipping</li>
                        <li>VIP event invites</li>
                        <li>Personal styling session</li>
                    </ul>
                    <button class="btn btn-primary">Join Gold</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Map -->
    <section id="contact" class="contact section-padding">
        <div class="container">
            <div class="section-title ">
                <h2>Get in Touch</h2>
                <div class="divider"></div>
            </div>
            <div class="contact-content">
                <div class="contact-form-container fade-in-left">
                    <form id="contactForm" class="contact-form">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
                <div class="map-container fade-in-right">
                    <!-- Google Maps Embed -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.1583091352!2d-74.11976373946229!3d40.69766374859258!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h2>AURA</h2>
                    <p>The new standard of luxury.</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Dashboard</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#products">Shop</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-social">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#">IG</a>
                        <a href="#">TW</a>
                        <a href="#">FB</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 AURA Clothing. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank" aria-label="Chat with us on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
        </svg>
    </a>

    <!-- Checkout Wallet Modal -->
    <div id="checkout-modal" class="checkout-modal">
        <div class="checkout-overlay" id="checkout-overlay"></div>
        <div class="checkout-card">
            <button class="checkout-close" id="checkout-close">&times;</button>
            <div class="checkout-header">
                <h2>Checkout</h2>
                <p>Complete your purchase securely.</p>
            </div>
            
            <div class="checkout-product">
                <img id="checkout-img" src="" alt="Product">
                <div class="checkout-product-details">
                    <h3 id="checkout-name">Product Name</h3>
                    <p id="checkout-price" class="price">$0.00</p>
                </div>
            </div>

            <div id="payment-options-container">
                <div class="checkout-payment-methods">
                    <p class="method-label">Select Payment Method</p>
                    
                    <button class="payment-btn paypal-btn" onclick="processPayment(this, 'PayPal')">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.47 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05 1.002l-1.12 7.004z" fill="#253B80"/>
                            <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.47 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05 1.002l-1.12 7.004z" fill="#179BD7"/>
                            <path d="M10.957 14.284c4.298 0 7.664-1.747 8.647-6.797.03-.15.054-.294.077-.437-.23 1.547-.79 2.766-1.782 3.518-1.12 1.258-3.04 1.767-5.59 1.767H10.12c-.524 0-.968.38-1.05.997l-1.12 7.005h-4.6l.72-4.523.364-2.274c.08-.507.524-.89 1.048-.89h5.475z" fill="#222D65"/>
                            <path d="M10.957 14.284c4.298 0 7.664-1.747 8.647-6.797.03-.15.054-.294.077-.437-.23 1.547-.79 2.766-1.782 3.518-1.12 1.258-3.04 1.767-5.59 1.767H10.12c-.524 0-.968.38-1.05.997l-1.12 7.005h-4.6l.72-4.523.364-2.274c.08-.507.524-.89 1.048-.89h5.475z" fill="#253B80"/>
                        </svg>
                        Pay with PayPal
                    </button>
                    
                    <button class="payment-btn card-btn" onclick="processPayment(this, 'Card')">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        Credit / Debit Card
                    </button>
                </div>
            </div>
            
            <div id="checkout-message" class="checkout-message" style="display: none;">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#d4af37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <h3 style="color: var(--color-gold); margin-bottom: 0.5rem;">Payment Successful!</h3>
                <p style="color: var(--color-text-muted); font-size: 0.875rem;">Your order is being processed.</p>
                <button class="btn btn-outline" style="margin-top: 1.5rem; width: 100%;" onclick="closeCheckoutModal()">Continue Shopping</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('main.js') }}?v={{ time() }}"></script>
</body>
</html>
