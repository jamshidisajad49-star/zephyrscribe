<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zephyr Scribe - Expert Content Creation & Brand Storytelling</title>
  <meta name="description" content="Elevate your brand with Zephyr Scribe. We specialize in copywriting, content strategy, editing, proofreading, and brand storytelling.">
  <link rel="icon" href="favicon.ico">
  <style>
    :root {
      /* Colors */
      --color-primary-dark: oklch(0.34 0.16 270);
      --color-primary: oklch(0.49 0.15 270);
      --color-primary-light: oklch(0.69 0.15 270);
      --color-surface: oklch(0.95 0.02 270);
      --color-surface-highlight: oklch(0.98 0.01 270);
      --color-surface-shadow: oklch(0.85 0.05 270);
      --color-text-main: oklch(0.20 0.05 270);
      --color-text-muted: oklch(0.40 0.05 270);

      /* Typography */
      --font-primary: 'Lato', system-ui, sans-serif;
      --font-secondary: 'Playfair Display', serif;
      
      /* Spacing */
      --spacing-section-vertical: 3rem;
      --spacing-element-gap: 1.5rem;

      /* Components */
      --border-radius-base: 4px;
      --shadow-medium: 0 4px 12px rgba(0,0,0,0.15);
      --neomorphic-flat: 6px 6px 12px var(--color-surface-shadow), -6px -6px 12px var(--color-surface-highlight);
      --neomorphic-pressed: inset 6px 6px 12px var(--color-surface-shadow), inset -6px -6px 12px var(--color-surface-highlight);
    }

    /* Base styles */
    body {
      font-family: var(--font-primary);
      color: var(--color-text-main);
      background-color: var(--color-surface);
      margin: 0;
      line-height: 1.6;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--font-secondary);
      font-weight: 600;
      margin-top: 0;
      margin-bottom: var(--spacing-element-gap);
      color: var(--color-primary-dark);
    }

    p {
      margin-bottom: var(--spacing-element-gap);
    }

    a {
      color: var(--color-primary);
      text-decoration: none;
      transition: color 0.3s ease;
    }

    a:hover {
      color: var(--color-primary-dark);
    }

    /* Utility Classes */
    .container {
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
      padding-left: 1rem;
      padding-right: 1rem;
    }
    
    .container--narrow {
      max-width: 800px;
    }

    .text-center {
      text-align: center;
    }

    .section-padding {
      padding-top: var(--spacing-section-vertical);
      padding-bottom: var(--spacing-section-vertical);
    }
    
    .visually-hidden {
      position: absolute;
      width: 1px;
      height: 1px;
      margin: -1px;
      padding: 0;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      border: 0;
    }

    /* Buttons */
    .btn {
      display: inline-block;
      padding: 0.8rem 1.8rem;
      border-radius: var(--border-radius-base);
      font-weight: 600;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      font-family: var(--font-primary);
      font-size: 1rem;
    }

    .btn--primary {
      background-color: var(--color-primary);
      color: var(--color-surface);
      border: 2px solid var(--color-primary);
      box-shadow: var(--shadow-medium);
    }

    .btn--primary:hover {
      background-color: var(--color-primary-dark);
      border-color: var(--color-primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.20);
    }

    .btn--outline {
      border: 2px solid var(--color-primary);
      background: transparent;
      color: var(--color-primary);
    }

    .btn--outline:hover {
      background: var(--color-primary);
      color: var(--color-surface);
      box-shadow: var(--shadow-medium);
      transform: translateY(-2px);
    }

    /* Header */
    .header {
      background-color: var(--color-surface);
      box-shadow: var(--neomorphic-flat);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header__container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap; 
    }

    .header__brand {
      font-family: var(--font-secondary);
      font-size: 1.8rem;
      color: var(--color-primary-dark);
      font-weight: 600;
      margin: 0;
      padding: 0.5rem 0;
    }

    .header__nav {
      flex: 1; /* Allows nav to take available space */
      display: flex;
      justify-content: flex-end; /* Align to the right */
      align-items: center;
      gap: var(--spacing-element-gap);
      flex-basis: 100%; /* Full width on mobile */
      order: 3; /* Move to bottom on mobile */
      padding-top: 1rem;
      border-top: 1px solid var(--color-surface-shadow);
      margin-top: 1rem;
    }

    .header__nav-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: var(--spacing-element-gap);
      flex-wrap: wrap;
      justify-content: center;
    }

    .header__nav-link {
      color: var(--color-text-main);
      padding: 0.5rem 0;
      transition: color 0.3s ease;
    }

    .header__nav-link:hover {
      color: var(--color-primary);
    }

    .header__cta {
      padding: 0.5rem 0;
      order: 2; /* Place after brand on mobile */
      margin-left: auto; /* Push to the right on mobile if not enough space */
    }

    @media (min-width: 768px) {
      .header__nav {
        flex-basis: auto;
        order: initial;
        padding-top: 0;
        border-top: none;
        margin-top: 0;
      }
      .header__cta {
        margin-left: var(--spacing-element-gap);
        order: initial;
      }
      .header__container {
        flex-wrap: nowrap;
      }
    }

    /* Hero Section */
    .hero {
      color: var(--color-surface);
      background: linear-gradient(135deg, var(--color-primary-light), var(--color-primary));
      position: relative;
      overflow: hidden;
      text-align: center;
    }

    .hero__content {
      padding: var(--spacing-section-vertical) 1rem 0;
      max-width: 900px;
      margin: 0 auto;
      position: relative;
      z-index: 2;
    }

    .hero__heading {
      color: var(--color-surface);
      font-size: 2.8rem;
      line-height: 1.1;
      margin-bottom: 1rem;
    }

    .hero__subheading {
      font-size: 1.25rem;
      margin-bottom: 2rem;
      font-weight: 400;
      opacity: 0.9;
    }

    .hero__cta {
      margin-bottom: var(--spacing-section-vertical);
    }

    .hero__image-wrapper {
      position: relative;
      width: 100%;
      padding-bottom: 50%; /* Aspect ratio 2:1 (640/1280) */
      overflow: hidden;
    }

    .hero__image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.8s ease-out;
      transform: scale(1.0);
    }
    
    .hero__image:hover {
        transform: scale(1.05); /* Subtle zoom effect on hover */
    }

    @media (min-width: 768px) {
      .hero__heading {
        font-size: 4rem;
      }
      .hero__subheading {
        font-size: 1.5rem;
      }
    }

    /* About Section */
    .about-section__content {
      box-shadow: var(--neomorphic-pressed);
      border-radius: var(--border-radius-base);
      padding: var(--spacing-element-gap) * 2;
      background-color: var(--color-surface);
      text-align: center;
      max-width: 66%;
      margin: var(--spacing-section-vertical) auto;
      transition: all 0.3s ease;
    }
    
    .about-section__content:hover {
      box-shadow: inset 4px 4px 8px var(--color-surface-shadow), inset -4px -4px 8px var(--color-surface-highlight);
    }

    .about-section__heading {
      color: var(--color-primary-dark);
    }

    /* Services Section */
    .services__grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: var(--spacing-element-gap) * 2;
      margin-top: var(--spacing-section-vertical);
    }

    @media (min-width: 600px) {
      .services__grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (min-width: 992px) {
      .services__grid {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    .service-card {
      background-color: var(--color-surface);
      box-shadow: var(--neomorphic-flat);
      border-radius: var(--border-radius-base);
      padding: var(--spacing-element-gap);
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .service-card:hover {
      box-shadow: 0 8px 24px rgba(0,0,0,0.20);
      transform: translateY(-4px);
    }

    .service-card__icon-wrapper {
      width: 96px; /* 64px + padding/border */
      height: 96px;
      border: 2px solid var(--color-primary);
      border-radius: 50%;
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: var(--spacing-element-gap);
      flex-shrink: 0;
      transition: border-color 0.3s ease;
    }
    
    .service-card:hover .service-card__icon-wrapper {
      border-color: var(--color-primary-dark);
    }

    .service-card__icon {
      width: 64px;
      height: 64px;
      object-fit: contain;
    }

    .service-card__title {
      font-family: var(--font-secondary);
      color: var(--color-primary-dark);
      margin-bottom: 0.5rem;
      font-size: 1.4rem;
    }

    .service-card__description {
      font-size: 0.95rem;
      color: var(--color-text-muted);
      flex-grow: 1;
    }

    /* Testimonials Section */
    .testimonials {
      background-color: var(--color-surface-highlight);
      padding: var(--spacing-section-vertical) 0;
    }

    .testimonials__heading {
      text-align: center;
      margin-bottom: var(--spacing-section-vertical);
      color: var(--color-primary-dark);
    }

    .carousel-container {
      position: relative;
      max-width: 900px;
      margin: 0 auto;
      box-shadow: var(--neomorphic-pressed);
      border-radius: var(--border-radius-base);
      padding: var(--spacing-element-gap);
      background-color: var(--color-surface);
    }

    .carousel-track {
      display: flex;
      overflow: hidden;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
      margin: 0 -1rem; /* Adjust for padding on individual cards */
    }

    .testimonial-card-wrapper {
      flex: 0 0 100%; /* Each card takes full width */
      scroll-snap-align: center;
      padding: 0 1rem;
      box-sizing: border-box; /* Include padding in width calculation */
    }

    .testimonial-card {
      background-color: var(--color-surface);
      box-shadow: var(--neomorphic-flat);
      border-radius: var(--border-radius-base);
      padding: var(--spacing-element-gap) * 1.5;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      min-height: 250px; /* Ensure consistent height */
    }

    .testimonial-card__quote {
      font-style: italic;
      margin-bottom: var(--spacing-element-gap);
      color: var(--color-text-main);
      font-size: 1.1rem;
    }

    .testimonial-card__author {
      font-weight: 600;
      color: var(--color-primary-dark);
      margin-bottom: 0.25rem;
    }

    .testimonial-card__role {
      font-size: 0.9rem;
      color: var(--color-text-muted);
    }

    .carousel-nav-dots {
      display: flex;
      justify-content: center;
      margin-top: var(--spacing-element-gap);
      gap: 0.75rem;
    }

    .carousel-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: var(--color-surface-shadow);
      cursor: pointer;
      box-shadow: var(--neomorphic-flat);
      transition: all 0.3s ease;
    }

    .carousel-dot--active {
      background-color: var(--color-primary);
      box-shadow: var(--neomorphic-pressed);
      transform: scale(1.1);
    }
    
    /* Contact Section */
    .contact-form-wrapper {
      max-width: 66%;
      margin: 0 auto;
      padding: var(--spacing-section-vertical) 0;
      text-align: center;
    }

    .contact-form__heading {
      color: var(--color-primary-dark);
    }

    .contact-form__field-group {
      margin-bottom: var(--spacing-element-gap);
      text-align: left;
    }

    .contact-form__input,
    .contact-form__textarea {
      width: 100%;
      padding: 0.8rem 1rem;
      border: none;
      border-radius: var(--border-radius-base);
      background-color: var(--color-surface);
      box-shadow: var(--neomorphic-pressed);
      color: var(--color-text-main);
      font-family: var(--font-primary);
      font-size: 1rem;
      transition: all 0.3s ease;
      box-sizing: border-box; /* Include padding in width */
    }

    .contact-form__input:focus,
    .contact-form__textarea:focus {
      outline: none;
      box-shadow: inset 4px 4px 8px var(--color-surface-shadow), inset -4px -4px 8px var(--color-primary-light);
    }
    
    .contact-form__textarea {
      min-height: 120px;
      resize: vertical;
    }
    
    .contact-info {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--color-surface-shadow);
        color: var(--color-text-muted);
    }

    .contact-info p {
        margin-bottom: 0.5rem;
    }

    /* Footer */
    .footer {
      background-color: var(--color-primary-dark); /* Dark background for contrast */
      color: var(--color-surface); /* Light text on dark background */
      padding: var(--spacing-element-gap) * 1.5 0;
      text-align: center;
      font-size: 0.9rem;
      margin-top: auto; /* Push footer to the bottom */
      box-shadow: var(--neomorphic-flat); /* Footer also gets neomorphic style */
    }

    .footer p {
      margin: 0.5rem 0;
      line-height: normal;
    }

    .footer a {
      color: var(--color-surface-highlight);
      transition: color 0.3s ease;
    }

    .footer a:hover {
      color: var(--color-primary-light);
    }

    /* Cookie Consent */
    .cookie-consent {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: var(--color-text-main); /* Dark background for visibility */
      color: var(--color-surface);
      padding: 1rem;
      text-align: center;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 10000;
    }

    .cookie-consent p {
      margin: 0 0 1rem 0;
      font-size: 0.9rem;
    }

    .cookie-consent__button {
      padding: 0.7rem 1.5rem;
      background-color: var(--color-primary);
      color: var(--color-surface);
      border: none;
      border-radius: var(--border-radius-base);
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease;
      font-family: var(--font-primary);
      font-weight: 600;
      font-size: 0.9rem;
    }

    .cookie-consent__button:hover {
      background-color: var(--color-primary-dark);
      transform: translateY(-1px);
    }
    
    @media (min-width: 768px) {
        .cookie-consent {
            flex-direction: row;
            justify-content: center;
            gap: 1rem;
        }
        .cookie-consent p {
            margin: 0;
        }
    }
  </style>
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YTP08B4056"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YTP08B4056');
</script>

</head>
<body>
  <header class="header">
    <div class="container header__container">
      <a href="#" class="header__brand">Zephyr Scribe</a>
      <nav class="header__nav" aria-label="Main navigation">
        <ul class="header__nav-list">
          <li><a href="#about" class="header__nav-link">About</a></li>
          <li><a href="#services" class="header__nav-link">Services</a></li>
          <li><a href="#testimonials" class="header__nav-link">Testimonials</a></li>
        </ul>
      </nav>
      <div class="header__cta">
        <a href="#contact" class="btn btn--outline">Let's Talk</a>
      </div>
    </div>
  </header>
<main>
    <section id="hero" class="hero">
      <div class="hero__content">
        <h1 class="hero__heading">Crafting Words That Move Markets</h1>
        <p class="hero__subheading">Welcome to Zephyr Scribe. We transform complex ideas into compelling brand storytelling that drives engagement and growth.</p>
        <div class="hero__cta">
          <a href="#services" class="btn btn--primary">View Our Services</a>
        </div>
      </div>
      <div class="hero__image-wrapper">
        <img src="images/hero-content-creation-workspace.jpeg" alt="Top down view of a neat workspace with a laptop, notebooks, and coffee, representing content creation" width="1280" height="640" class="hero__image">
      </div>
    </section>

    <section id="about" class="section-padding">
      <div class="container container--narrow">
        <div class="about-section__content">
          <h2 class="about-section__heading">The Zephyr Scribe Philosophy</h2>
          <p>In a world overwhelmed by noise, clarity is your ultimate asset. At Zephyr Scribe, we believe that every brand has a unique narrative waiting to be uncovered. Our approach intertwines deep strategic thinking with meticulous editorial precision. We don't just write words; we architect communication frameworks that resonate powerfully with your audience.</p>
        </div>
      </div>
    </section>

    <section id="services" class="section-padding">
      <div class="container">
        <h2 class="text-center">Our Expertise</h2>
        <p class="text-center" style="color:var(--color-text-muted); margin-bottom: 2rem;">Comprehensive content solutions tailored to your strategic goals.</p>
        <div class="services__grid">
          <div class="service-card">
            <div class="service-card__icon-wrapper">
              <img src="images/service-copywriting-typewriter.jpeg" alt="Vintage typewriter icon" width="64" height="64" class="service-card__icon">
            </div>
            <h3 class="service-card__title">Copywriting</h3>
            <p class="service-card__description">Persuasive, conversion-focused copy for landing pages, ads, and email campaigns that turn readers into loyal customers.</p>
          </div>
          <div class="service-card">
            <div class="service-card__icon-wrapper">
              <img src="images/service-strategy-blueprint.jpeg" alt="Blueprint and planning icon" width="64" height="64" class="service-card__icon">
            </div>
            <h3 class="service-card__title">Content Strategy</h3>
            <p class="service-card__description">Data-driven editorial calendars, audience personas, and distribution plans to ensure your message reaches the right target.</p>
          </div>
          <div class="service-card">
            <div class="service-card__icon-wrapper">
              <img src="images/service-storytelling-book.jpeg" alt="Open notebook with handwritten text icon" width="64" height="64" class="service-card__icon">
            </div>
            <h3 class="service-card__title">Brand Storytelling</h3>
            <p class="service-card__description">Developing your brand's voice, mission, and manifestos. We build authentic narratives that foster emotional connections.</p>
          </div>
          <div class="service-card">
            <div class="service-card__icon-wrapper">
              <img src="images/service-editing-redpen.jpeg" alt="Red pen highlighting text icon" width="64" height="64" class="service-card__icon">
            </div>
            <h3 class="service-card__title">Editing & Proofreading</h3>
            <p class="service-card__description">Rigorous copyediting and proofreading to ensure your communications are flawless, consistent, and strictly adhere to your style guide.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="testimonials" class="testimonials">
      <div class="container">
        <h2 class="testimonials__heading">Voices of Success</h2>
        <div class="carousel-container">
          <div class="carousel-track" role="region" aria-label="Customer Testimonials">
            <div class="testimonial-card-wrapper">
              <div class="testimonial-card">
                <p class="testimonial-card__quote">"Zephyr Scribe completely revitalized our brand messaging. Their strategic approach to our web copy resulted in a 40% increase in engagement."</p>
                <p class="testimonial-card__author">Elena Rostova</p>
                <p class="testimonial-card__role">Marketing Director, TechNova</p>
              </div>
            </div>
            <div class="testimonial-card-wrapper">
              <div class="testimonial-card">
                <p class="testimonial-card__quote">"The proofreading and editing services are unmatched. They catch every nuance and helped us publish a flawless annual report."</p>
                <p class="testimonial-card__author">Marcus Thorne</p>
                <p class="testimonial-card__role">CEO, Thorne Logistics</p>
              </div>
            </div>
            <div class="testimonial-card-wrapper">
              <div class="testimonial-card">
                <p class="testimonial-card__quote">"From content strategy to final execution, Zephyr Scribe acted as an extension of our team. Brilliant brand storytellers."</p>
                <p class="testimonial-card__author">Sarah Jenkins</p>
                <p class="testimonial-card__role">Founder, Bloom Creatives</p>
              </div>
            </div>
            
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <p class="testimonial-card__quote">"Our content backlog was overwhelming until Zephyr Scribe streamlined our process and delivered exceptional blog posts, month after month. Absolutely vital partnership!"</p>
                    <p class="testimonial-card__author">David Chen</p>
                    <p class="testimonial-card__role">Content Lead, InnovateCore</p>
                </div>
            </div>
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <p class="testimonial-card__quote">"They helped us articulate our complex technical solutions into clear, engaging narratives for our sales team. The difference in client understanding is palpable."</p>
                    <p class="testimonial-card__author">Priya Sharma</p>
                    <p class="testimonial-card__role">Product Manager, Quantum Systems</p>
                </div>
            </div>
          </div>
          <div class="carousel-nav-dots" aria-label="Testimonial navigation dots"></div>
        </div>
      </div>
    </section>

    <section id="contact" class="section-padding">
      <div class="container contact-form-wrapper">
        <h2 class="contact-form__heading">Start Your Story With Zephyr Scribe</h2>
        <p style="color:var(--color-text-muted); margin-bottom: 2rem;">Reach out to discuss your content needs, strategy, or any editorial projects.</p>
        <form action="#" method="POST" class="contact-form">
          <div class="contact-form__field-group">
            <label for="name" class="visually-hidden">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Your Name" class="contact-form__input" required>
          </div>
          <div class="contact-form__field-group">
            <label for="email" class="visually-hidden">Your Email</label>
            <input type="email" id="email" name="email" placeholder="Your Email" class="contact-form__input" required>
          </div>
          <div class="contact-form__field-group">
            <label for="project_details" class="visually-hidden">Tell us about your project</label>
            <textarea id="project_details" name="project_details" placeholder="Tell us about your project" class="contact-form__textarea" required></textarea>
          </div>
          <button type="submit" class="btn btn--outline">Request Consultation</button>
        </form>
        <div class="contact-info">
            <h3>Our Details</h3>
            <p>Address: 1613 Eastern Parkway, New York, NY 11233, USA</p>
            <p>Phone: <a href="tel:+13057087078">+1 (305) 708-7078</a></p>
            <p>Email: <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>">info@<?php echo $_SERVER['HTTP_HOST']; ?></a></p>
            <div style="margin-top: 2rem;">
              <iframe 
                src="https://maps.google.com/maps?q=New%20York,USA&z=10&output=embed" 
                width="100%" 
                height="300" 
                style="border:0; border-radius:var(--border-radius-base); box-shadow:var(--shadow-medium);" 
                allowfullscreen="" 
                loading="lazy">
              </iframe>
            </div>
        </div>
      </div>
    </section>
  </main>
<footer class="footer">
    <div class="container">
      <p>&copy; 2024 Zephyr Scribe. All rights reserved.</p>
      <p>
        <a href="./privacy.html">Privacy Policy</a> | 
        <a href="./tos.html">Terms of Service</a>
      </p>
    </div>
  </footer>

  <div id="cookieConsentBanner" class="cookie-consent" style="display: none;">
    <p>We use cookies to enhance your browsing experience and analyze our traffic. By clicking "Accept", you consent to our use of cookies.</p>
    <button id="acceptCookies" class="cookie-consent__button">Accept</button>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Carousel Logic
      const carouselTrack = document.querySelector('.carousel-track');
      const testimonialCards = document.querySelectorAll('.testimonial-card-wrapper');
      const navDotsContainer = document.querySelector('.carousel-nav-dots');
      let currentIndex = 0;
      const uniqueId = Math.random().toString(36).substring(2, 15); 
      const consentCookieName = `consent_${uniqueId}`;

      if (carouselTrack && testimonialCards.length > 0) {
        testimonialCards.forEach((_, index) => {
          const dot = document.createElement('span');
          dot.classList.add('carousel-dot');
          if (index === 0) dot.classList.add('carousel-dot--active');
          dot.addEventListener('click', () => {
            scrollToSlide(index);
          });
          navDotsContainer.appendChild(dot);
        });

        function scrollToSlide(index) {
          carouselTrack.scrollTo({
            left: index * carouselTrack.offsetWidth,
            behavior: 'smooth'
          });
          updateDots(index);
          currentIndex = index;
        }

        function updateDots(index) {
          document.querySelectorAll('.carousel-dot').forEach((dot, i) => {
            dot.classList.toggle('carousel-dot--active', i === index);
          });
        }

        carouselTrack.addEventListener('scroll', () => {
          const newIndex = Math.round(carouselTrack.scrollLeft / carouselTrack.offsetWidth);
          if (newIndex !== currentIndex) {
            updateDots(newIndex);
            currentIndex = newIndex;
          }
        });

        // Optional: Auto-advance (uncomment to enable)
        // setInterval(() => {
        //   let nextIndex = (currentIndex + 1) % testimonialCards.length;
        //   scrollToSlide(nextIndex);
        // }, 5000); // Change slide every 5 seconds
      }

      // Cookie Consent Logic
      const cookieConsentBanner = document.getElementById('cookieConsentBanner');
      const acceptCookiesButton = document.getElementById('acceptCookies');

      // Check if consent has been given
      if (localStorage.getItem(consentCookieName) !== 'accepted') {
        cookieConsentBanner.style.display = 'flex'; // Show banner
      }

      acceptCookiesButton.addEventListener('click', function() {
        localStorage.setItem(consentCookieName, 'accepted');
        cookieConsentBanner.style.display = 'none'; // Hide banner
      });
    });
  </script>
</body>
</html>
