<?php
require_once __DIR__ . '/includes/data.php';
include __DIR__ . '/includes/header.php';
?>

  <!-- Hero Section -->
  <section id="hero" class="hero-section d-flex align-items-center">
    <div class="container py-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 mb-3">
            <i class="fas fa-rocket me-1"></i> Fast · Clean · Structured Delivery
          </span>
          <h1 class="display-4 fw-extrabold text-white mb-3">
            Modern Web Experiences Engineered for <span class="text-gradient">Speed &amp; Clarity</span>
          </h1>
          <p class="lead text-secondary mb-4">
            A PHP &amp; Bootstrap single-page architecture crafted for rapid load times, clean visual hierarchy, and seamless responsiveness across every device.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#work" class="btn btn-primary btn-lg px-4 rounded-pill">
              <i class="fas fa-compass me-2"></i>Explore Work
            </a>
            <a href="#contact" class="btn btn-outline-light btn-lg px-4 rounded-pill">
              Start a Project
            </a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="small text-secondary fw-semibold">PERFORMANCE METRICS</span>
              <span class="badge bg-success bg-opacity-25 text-success">Live Verified</span>
            </div>
            <div class="row g-3">
              <?php foreach ($stats as $stat): ?>
              <div class="col-6">
                <div class="stat-box p-3 rounded-3">
                  <div class="fs-3 fw-bold text-white"><?php echo $stat['value']; ?><span class="text-primary fs-5"><?php echo $stat['suffix']; ?></span></div>
                  <div class="small text-secondary"><?php echo $stat['label']; ?></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-5">
    <div class="container py-4">
      <div class="text-center mb-5">
        <span class="text-primary fw-semibold small text-uppercase">What We Deliver</span>
        <h2 class="fw-bold text-white mt-1">Structured Digital Capabilities</h2>
      </div>
      <div class="row g-4">
        <?php foreach ($services as $svc): ?>
        <div class="col-md-6 col-lg-3">
          <div class="service-card h-100 p-4 rounded-4">
            <div class="icon-circle mb-3">
              <i class="fas <?php echo $svc['icon']; ?>"></i>
            </div>
            <h5 class="fw-bold text-white mb-2"><?php echo htmlspecialchars($svc['title']); ?></h5>
            <p class="text-secondary small mb-0"><?php echo htmlspecialchars($svc['desc']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Work Section -->
  <section id="work" class="py-5 bg-section-alt">
    <div class="container py-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
          <span class="text-primary fw-semibold small text-uppercase">Portfolio</span>
          <h2 class="fw-bold text-white mt-1 mb-0">Featured Deliverables</h2>
        </div>
        <div class="btn-group" role="group" aria-label="Filter projects">
          <button type="button" class="btn btn-sm btn-outline-light active filter-btn" data-filter="all">All</button>
          <button type="button" class="btn btn-sm btn-outline-light filter-btn" data-filter="web">Web</button>
          <button type="button" class="btn btn-sm btn-outline-light filter-btn" data-filter="ui">UI/UX</button>
          <button type="button" class="btn btn-sm btn-outline-light filter-btn" data-filter="backend">Backend</button>
        </div>
      </div>
      <div class="row g-4" id="projectGrid">
        <?php foreach ($projects as $proj): ?>
        <div class="col-md-6 project-item" data-category="<?php echo $proj['category']; ?>">
          <div class="work-card p-4 rounded-4 h-100">
            <span class="badge bg-primary bg-opacity-15 text-primary mb-2"><?php echo htmlspecialchars($proj['tag']); ?></span>
            <h5 class="fw-bold text-white"><?php echo htmlspecialchars($proj['title']); ?></h5>
            <p class="text-secondary small mb-0"><?php echo htmlspecialchars($proj['desc']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Pricing Section -->
  <section id="pricing" class="py-5">
    <div class="container py-4">
      <div class="text-center mb-5">
        <span class="text-primary fw-semibold small text-uppercase">Packages</span>
        <h2 class="fw-bold text-white mt-1">Simple, Transparent Plans</h2>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="pricing-card p-4 rounded-4 h-100">
            <h6 class="text-secondary text-uppercase">Starter</h6>
            <div class="fs-2 fw-bold text-white my-2">$299</div>
            <p class="small text-secondary">Ideal for personal portfolios &amp; landing pages.</p>
            <ul class="list-unstyled small text-secondary mb-4 d-grid gap-2">
              <li><i class="fas fa-check text-primary me-2"></i>Single-page Bootstrap UI</li>
              <li><i class="fas fa-check text-primary me-2"></i>Mobile-first responsiveness</li>
              <li><i class="fas fa-check text-primary me-2"></i>Contact form integration</li>
            </ul>
            <a href="#contact" class="btn btn-outline-light w-100 rounded-pill">Choose Starter</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="pricing-card featured p-4 rounded-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="text-primary text-uppercase mb-0">Pro</h6>
              <span class="badge bg-primary">Popular</span>
            </div>
            <div class="fs-2 fw-bold text-white my-2">$599</div>
            <p class="small text-secondary">Complete PHP-powered web application.</p>
            <ul class="list-unstyled small text-secondary mb-4 d-grid gap-2">
              <li><i class="fas fa-check text-primary me-2"></i>Modular PHP templates</li>
              <li><i class="fas fa-check text-primary me-2"></i>REST API &amp; form validation</li>
              <li><i class="fas fa-check text-primary me-2"></i>Performance &amp; SEO audit</li>
            </ul>
            <a href="#contact" class="btn btn-primary w-100 rounded-pill">Choose Pro</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-5 bg-section-alt">
    <div class="container py-4" style="max-width: 780px;">
      <div class="text-center mb-4">
        <span class="text-primary fw-semibold small text-uppercase">FAQ</span>
        <h2 class="fw-bold text-white mt-1">Common Questions</h2>
      </div>
      <div class="accordion accordion-flush custom-accordion" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              Why use PHP with Bootstrap for a single-page site?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-secondary small">
              PHP enables clean server-side partials (header, footer, data arrays) and secure form handling, while Bootstrap 5 provides a lightweight, mobile-first grid and accessible UI components.
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              How are fast load times achieved?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-secondary small">
              Minimal render-blocking assets, CDN-cached Bootstrap bundles, semantic HTML, and zero heavy JS frameworks keep first contentful paint under 1 second.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-5">
    <div class="container py-4" style="max-width: 720px;">
      <div class="text-center mb-4">
        <span class="text-primary fw-semibold small text-uppercase">Contact</span>
        <h2 class="fw-bold text-white mt-1">Let's Build Something Fast</h2>
      </div>
      <form id="contactForm" action="contact.php" method="POST" class="glass-card p-4 rounded-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small text-secondary" for="name">Your Name</label>
            <input type="text" class="form-control custom-input" id="name" name="name" required placeholder="Priya Kumar" />
          </div>
          <div class="col-md-6">
            <label class="form-label small text-secondary" for="email">Email Address</label>
            <input type="email" class="form-control custom-input" id="email" name="email" required placeholder="you@example.com" />
          </div>
          <div class="col-12">
            <label class="form-label small text-secondary" for="service">Service Needed</label>
            <select class="form-select custom-input" id="service" name="service">
              <option value="Web Development">Web Development</option>
              <option value="UI/UX Engineering">UI/UX Engineering</option>
              <option value="Backend & APIs">Backend &amp; APIs</option>
              <option value="Performance Optimization">Performance Optimization</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small text-secondary" for="message">Project Details</label>
            <textarea class="form-control custom-input" id="message" name="message" rows="4" required placeholder="Tell us about your project goals..."></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
              <i class="fas fa-paper-plane me-2"></i>Send Inquiry
            </button>
          </div>
        </div>
        <div id="formAlert" class="alert mt-3 d-none mb-0" role="alert"></div>
      </form>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
