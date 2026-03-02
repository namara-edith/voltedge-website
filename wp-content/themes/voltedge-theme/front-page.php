<?php
/**
 * Voltedge Electronics - Homepage Template
 * @package voltedge-theme
 */

get_header(); ?>

<!-- ═══════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════ -->
<section class="vt-hero" id="hero" aria-label="Hero">
  <div class="vt-hero__grid-overlay" aria-hidden="true"></div>
  <div class="vt-hero__scanline" aria-hidden="true"></div>

  <div class="vt-container vt-hero__inner">

    <!-- ── Left Column: Text Content ── -->
    <div class="vt-hero__left">
      <div class="vt-hero__badge">
        <span class="vt-hero__badge-dot"></span>
        Next-Gen Electronics
      </div>

      <h1 class="vt-hero__headline">
        Welcome to<br>
        <span class="vt-hero__headline--accent">Voltedge</span><br>
        Electronics
      </h1>

      <p class="vt-hero__sub">
        Engineering the future one circuit at a time — precision hardware,
        intelligent systems, and relentless innovation since 2009.
      </p>

      <div class="vt-hero__actions">
        <a href="<?php echo esc_url( site_url('/products') ); ?>" class="vt-btn vt-btn--primary">
          Explore Products
          <svg class="vt-btn__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="<?php echo esc_url( site_url('/about') ); ?>" class="vt-btn vt-btn--ghost">
          Our Story
        </a>
      </div>

      <div class="vt-hero__stats" aria-label="Company statistics">
        <div class="vt-hero__stat">
          <span class="vt-hero__stat-num" data-target="15">0</span><span class="vt-hero__stat-unit">+</span>
          <span class="vt-hero__stat-label">Years</span>
        </div>
        <div class="vt-hero__stat-divider" aria-hidden="true"></div>
        <div class="vt-hero__stat">
          <span class="vt-hero__stat-num" data-target="200">0</span><span class="vt-hero__stat-unit">K+</span>
          <span class="vt-hero__stat-label">Units Shipped</span>
        </div>
        <div class="vt-hero__stat-divider" aria-hidden="true"></div>
        <div class="vt-hero__stat">
          <span class="vt-hero__stat-num" data-target="98">0</span><span class="vt-hero__stat-unit">%</span>
          <span class="vt-hero__stat-label">Satisfaction</span>
        </div>
      </div>

      <!-- Circuit SVG stays in left column -->
      <div class="vt-hero__circuit" aria-hidden="true">
        <svg viewBox="0 0 600 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M50 100 H200 V40 H400 V80 H550"  stroke="#007bff" stroke-width="1.5" opacity="0.4"/>
          <path d="M50 150 H150 V180 H350 V120 H500 V60" stroke="#00d4ff" stroke-width="1"   opacity="0.25"/>
          <path d="M100 60  V120 H300 V160 H450"    stroke="#007bff" stroke-width="1"   opacity="0.2"/>
          <circle cx="200" cy="100" r="5" fill="#007bff" opacity="0.8"/>
          <circle cx="400" cy="40"  r="5" fill="#00d4ff" opacity="0.8"/>
          <circle cx="300" cy="160" r="5" fill="#007bff" opacity="0.6"/>
          <circle cx="150" cy="180" r="5" fill="#00d4ff" opacity="0.6"/>
          <rect x="380" y="24"  width="32" height="32" rx="2" stroke="#007bff" stroke-width="1.5" opacity="0.5"/>
          <rect x="130" y="164" width="32" height="32" rx="2" stroke="#00d4ff" stroke-width="1.5" opacity="0.5"/>
        </svg>
      </div>
    </div>

    <!-- ── Right Column: Rotating Image Gallery ── -->
    <div class="vt-hero__right" aria-label="Featured imagery">
      <div class="vt-gallery" role="img" aria-label="Voltedge product gallery">

        <!-- Decorative frame corners -->
        <div class="vt-gallery__corner vt-gallery__corner--tl" aria-hidden="true"></div>
        <div class="vt-gallery__corner vt-gallery__corner--tr" aria-hidden="true"></div>
        <div class="vt-gallery__corner vt-gallery__corner--bl" aria-hidden="true"></div>
        <div class="vt-gallery__corner vt-gallery__corner--br" aria-hidden="true"></div>

        <!-- Slide 1 -->
        <div class="vt-gallery__slide vt-gallery__slide--1" aria-hidden="true">
          <img
            src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=500&h=600&fit=crop"
            alt="Advanced electronics dashboard"
            width="500"
            height="600"
            loading="eager"
          >
        </div>

        <!-- Slide 2 -->
        <div class="vt-gallery__slide vt-gallery__slide--2" aria-hidden="true">
          <img
            src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=600&fit=crop"
            alt="Engineer working on laptop code"
            width="500"
            height="600"
            loading="lazy"
          >
        </div>

        <!-- Slide 3 -->
        <div class="vt-gallery__slide vt-gallery__slide--3" aria-hidden="true">
          <img
            src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=500&h=600&fit=crop"
            alt="Team collaboration on tech project"
            width="500"
            height="600"
            loading="lazy"
          >
        </div>

        <!-- Progress indicators -->
        <div class="vt-gallery__dots" aria-hidden="true">
          <span class="vt-gallery__dot vt-gallery__dot--active"></span>
          <span class="vt-gallery__dot"></span>
          <span class="vt-gallery__dot"></span>
        </div>

        <!-- Accent label -->
        <div class="vt-gallery__label" aria-hidden="true">
          <span class="vt-gallery__label-dot"></span>
          Innovation in Focus
        </div>

      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════
     ABOUT SECTION
═══════════════════════════════════════════ -->
<section class="vt-about" id="about" aria-labelledby="about-heading">
  <div class="vt-container">

    <div class="vt-section-label">
      <span class="vt-section-label__line" aria-hidden="true"></span>
      About Voltedge
    </div>

    <div class="vt-about__layout">
      <div class="vt-about__text">
        <h2 id="about-heading" class="vt-section-heading">
          Built for engineers.<br>Trusted by industry.
        </h2>
        <p class="vt-about__desc">
          Voltedge Electronics is a global leader in precision electronic components,
          embedded systems, and smart hardware solutions. From prototype to production,
          we power the devices that power the world.
        </p>
        <p class="vt-about__desc">
          Our vertically integrated manufacturing and R&D labs ensure every product
          meets the tightest tolerances in the industry — backed by a team obsessed
          with performance and reliability.
        </p>
        <a href="<?php echo esc_url( site_url('/about') ); ?>" class="vt-link-arrow">
          Read our story
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>

      <div class="vt-about__cards">
        <?php
        $about_cards = [
          [ 'icon' => '⚡', 'title' => 'High Performance', 'desc' => 'Components engineered to exceed spec under real-world loads.' ],
          [ 'icon' => '🔬', 'title' => 'R&D Driven',       'desc' => 'Continuous investment in research ensures you get tomorrow\'s tech today.' ],
          [ 'icon' => '🌐', 'title' => 'Global Supply',    'desc' => 'Seamless delivery to 80+ countries with certified logistics partners.' ],
          [ 'icon' => '🛡️', 'title' => 'Certified Quality', 'desc' => 'ISO 9001 & IEC 62443 certified manufacturing with full traceability.' ],
        ];
        foreach ( $about_cards as $card ) : ?>
          <div class="vt-feature-card">
            <div class="vt-feature-card__icon" aria-hidden="true"><?php echo $card['icon']; ?></div>
            <h3 class="vt-feature-card__title"><?php echo esc_html($card['title']); ?></h3>
            <p class="vt-feature-card__desc"><?php echo esc_html($card['desc']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════
     SERVICES SECTION
═══════════════════════════════════════════ -->
<section class="vt-services" id="services" aria-labelledby="services-heading">
  <div class="vt-container">

    <div class="vt-section-label">
      <span class="vt-section-label__line" aria-hidden="true"></span>
      What We Do
    </div>

    <h2 id="services-heading" class="vt-section-heading vt-section-heading--center">
      Our Core Services
    </h2>
    <p class="vt-section-sub">
      End-to-end electronics solutions from concept to mass production.
    </p>

    <div class="vt-services__grid">
      <?php
      $services = [
        [
          'svg'   => '<path d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>',
          'title' => 'PCB Design & Manufacturing',
          'desc'  => 'Multi-layer PCB design, DFM analysis, and precision fabrication for any volume — prototype to production.',
          'link'  => '/services/pcb',
        ],
        [
          'svg'   => '<path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
          'title' => 'Embedded Systems',
          'desc'  => 'Custom firmware, RTOS integration, and IoT-ready embedded solutions tailored to your application.',
          'link'  => '/services/embedded',
        ],
        [
          'svg'   => '<path d="M13 10V3L4 14h7v7l9-11h-7z"/>',
          'title' => 'Power Electronics',
          'desc'  => 'High-efficiency power supplies, converters, and energy management systems for demanding environments.',
          'link'  => '/services/power',
        ],
        [
          'svg'   => '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
          'title' => 'Testing & Certification',
          'desc'  => 'Comprehensive EMC, environmental stress screening, and international compliance certification support.',
          'link'  => '/services/testing',
        ],
      ];
      foreach ($services as $i => $svc) : ?>
        <article class="vt-service-card" data-index="<?php echo $i; ?>">
          <div class="vt-service-card__number" aria-hidden="true">0<?php echo $i+1; ?></div>
          <div class="vt-service-card__icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="28" height="28">
              <?php echo $svc['svg']; ?>
            </svg>
          </div>
          <h3 class="vt-service-card__title"><?php echo esc_html($svc['title']); ?></h3>
          <p class="vt-service-card__desc"><?php echo esc_html($svc['desc']); ?></p>
          <a href="<?php echo esc_url(site_url($svc['link'])); ?>" class="vt-service-card__link" aria-label="Learn more about <?php echo esc_attr($svc['title']); ?>">
            Learn more
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════
     WHY CHOOSE US SECTION
═══════════════════════════════════════════ -->
<section class="vt-why" id="why-us" aria-labelledby="why-heading">
  <div class="vt-container">

    <div class="vt-why__inner">
      <div class="vt-why__left">
        <div class="vt-section-label vt-section-label--light">
          <span class="vt-section-label__line" aria-hidden="true"></span>
          Why Voltedge
        </div>
        <h2 id="why-heading" class="vt-section-heading vt-section-heading--light">
          The Voltedge<br>Difference
        </h2>
        <p class="vt-why__intro">
          Thousands of engineers and procurement teams choose Voltedge because
          we don't just deliver parts — we deliver confidence.
        </p>
      </div>

      <div class="vt-why__pillars">
        <?php
        $pillars = [
          [ 'num' => '01', 'title' => 'Uncompromising Quality',  'desc' => 'Every component is validated through 14-point QA before leaving our facilities. No exceptions.' ],
          [ 'num' => '02', 'title' => 'Innovation at Core',      'desc' => '12% of revenue reinvested in R&D annually — keeping you ahead of the technology curve.' ],
          [ 'num' => '03', 'title' => '24/7 Expert Support',     'desc' => 'Dedicated applications engineers available around the clock to solve your toughest challenges.' ],
          [ 'num' => '04', 'title' => 'On-Time Reliability',     'desc' => '99.2% on-time delivery rate backed by real inventory and a resilient supply chain network.' ],
        ];
        foreach ($pillars as $p) : ?>
          <div class="vt-pillar">
            <div class="vt-pillar__num" aria-hidden="true"><?php echo $p['num']; ?></div>
            <div class="vt-pillar__body">
              <h3 class="vt-pillar__title"><?php echo esc_html($p['title']); ?></h3>
              <p class="vt-pillar__desc"><?php echo esc_html($p['desc']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════
     CALL TO ACTION SECTION
═══════════════════════════════════════════ -->
<section class="vt-cta" id="cta" aria-labelledby="cta-heading">
  <div class="vt-cta__bg-pattern" aria-hidden="true"></div>
  <div class="vt-container">
    <div class="vt-cta__inner">
      <p class="vt-cta__eyebrow">Ready to build something extraordinary?</p>
      <h2 id="cta-heading" class="vt-cta__heading">
        Let's power your<br>next project together.
      </h2>
      <p class="vt-cta__desc">
        Talk to our engineering team about your requirements — custom solutions,
        bulk orders, or technical consultation. We respond within 24 hours.
      </p>
      <div class="vt-cta__actions">
        <a href="<?php echo esc_url(site_url('/contact')); ?>" class="vt-btn vt-btn--primary vt-btn--lg">
          Get in Touch
          <svg class="vt-btn__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="<?php echo esc_url(site_url('/services')); ?>" class="vt-btn vt-btn--outline-light vt-btn--lg">
          View All Services
        </a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
