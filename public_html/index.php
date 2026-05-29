<?php
$page_title = "Parker Pest Pro - Eco-Friendly Pest Control in Northern California";
include 'includes/header.php';
?>

<div class="ppp-home">
  <!-- ① HERO -->
  <section class="ppp-hero">
    <div class="ppp-hero__content">
      <div>
        <div class="ppp-hero__eyebrow">
          <span class="ppp-eyebrow-dot"></span>
          Northern California's Trusted Pest Experts Since 2013
        </div>
        <h1>Protecting Your Home,<br><em>Family, and Business</em></h1>
        <p class="ppp-hero__sub">Over 23 years of experience in eco-friendly pest control across Lake, Mendocino, and Sonoma Counties. Safe, reliable, and 100% satisfaction guaranteed.</p>
        <div class="ppp-hero__ctas">
          <a href="contact.php" class="ppp-btn-primary">Get a Service Quote →</a>
          <a href="all-seasons-pest-control.php" class="ppp-btn-outline">Seasonal Protection Plan</a>
        </div>
        <div class="ppp-hero__trust">
          <span class="ppp-trust-pill">📅 Founded 2013</span>
          <span class="ppp-trust-pill">🌿 Eco-Friendly IPM</span>
          <span class="ppp-trust-pill">🔁 Satisfaction Guaranteed</span>
          <span class="ppp-trust-pill">✅ Licensed &amp; Insured</span>
        </div>
      </div>
      
      <div class="ppp-hero__card">
        <div class="ppp-hero__card-head">
          <span>📞 Call Your Nearest Office</span>
        </div>
        <div class="ppp-hero__offices">
          <div class="ppp-office-line">
            <span class="ppp-office-city">Fort Bragg</span>
            <a href="tel:7079627015" class="ppp-office-phone">(707) 962-7015</a>
          </div>
          <div class="ppp-office-line">
            <span class="ppp-office-city">Ukiah</span>
            <a href="tel:7075136283" class="ppp-office-phone">(707) 513-6283</a>
          </div>
          <div class="ppp-office-line">
            <span class="ppp-office-city">Windsor</span>
            <a href="tel:7078376317" class="ppp-office-phone">(707) 837-6317</a>
          </div>
          <div class="ppp-office-line">
            <span class="ppp-office-city">Lakeport</span>
            <a href="tel:7072649372" class="ppp-office-phone">(707) 264-9372</a>
          </div>
        </div>
        <a href="contact.php" class="ppp-hero__card-cta">Request Inspection Online</a>
        <span class="ppp-hero__card-note">We respond within 1 hour during business hours</span>
      </div>
    </div>
  </section>

  <!-- ② STATS BAR -->
  <div class="ppp-stats">
    <div class="ppp-stat">
      <span class="ppp-stat__num">23+</span>
      <span class="ppp-stat__label">Years In Business</span>
    </div>
    <div class="ppp-stat">
      <span class="ppp-stat__num">4</span>
      <span class="ppp-stat__label">Local Offices</span>
    </div>
    <div class="ppp-stat">
      <span class="ppp-stat__num">5,000+</span>
      <span class="ppp-stat__label">Homes Protected</span>
    </div>
    <div class="ppp-stat">
      <span class="ppp-stat__num">4.9 ★</span>
      <span class="ppp-stat__label">Google Rating</span>
    </div>
  </div>

  <!-- ②.5 INSPECTION FORM SECTION -->
  <section class="inspection-form-section">
    <div class="inspection-form-container">
      
      <!-- Left Column: Info -->
      <div class="inspection-info-col">
        <span class="inspection-eyebrow">GET IN TOUCH</span>
        <h2 class="inspection-heading">Request Your Inspection</h2>
        <p class="inspection-subtitle">Fill out the form and one of our local technicians will be in touch within 1 hour during business hours. No obligation. No pressure.</p>
        
        <ul class="inspection-bullets">
          <li>
            <span class="bullet-icon">⚡</span>
            <span class="bullet-text">Fast Response</span>
          </li>
          <li>
            <span class="bullet-icon">🌿</span>
            <span class="bullet-text">Eco-Friendly Treatments</span>
          </li>
          <li>
            <span class="bullet-icon">🔁</span>
            <span class="bullet-text">Satisfaction Guaranteed</span>
          </li>
          <li>
            <span class="bullet-icon">📍</span>
            <span class="bullet-text">4 Local Offices</span>
          </li>
        </ul>
      </div>
      
      <!-- Right Column: Form Card -->
      <div class="inspection-form-col">
        <div class="form-card" id="pppHomeFormCard">
          <form id="pppHomeInspectionForm" action="https://formspree.io/f/xgorbaba" method="POST">
            
            <!-- Row 1: Dual inline fields -->
            <div class="form-row form-row--dual">
              <div class="form-group">
                <label for="home_fname" class="form-label">First Name</label>
                <input type="text" id="home_fname" name="first_name" placeholder="John" required class="form-input">
              </div>
              <div class="form-group">
                <label for="home_lname" class="form-label">Last Name</label>
                <input type="text" id="home_lname" name="last_name" placeholder="Smith" required class="form-input">
              </div>
            </div>
            
            <!-- Row 2: Full-width email -->
            <div class="form-group form-group--full">
              <label for="home_email" class="form-label">Email Address</label>
              <input type="email" id="home_email" name="email" placeholder="john@example.com" required class="form-input">
            </div>
            
            <!-- Row 3: Full-width phone -->
            <div class="form-group form-group--full">
              <label for="home_phone" class="form-label">Phone Number</label>
              <input type="tel" id="home_phone" name="phone" placeholder="(707) 000-0000" required class="form-input">
            </div>
            
            <!-- Row 4: Dual inline dropdown fields -->
            <div class="form-row form-row--dual">
              <div class="form-group">
                <label for="home_city" class="form-label">Your City</label>
                <select id="home_city" name="city" required class="form-input form-select">
                  <option value="" disabled selected>Select city</option>
                  <option>Lakeport, CA</option>
                  <option>Windsor, CA</option>
                  <option>Ukiah, CA</option>
                  <option>Fort Bragg, CA</option>
                  <option>Clearlake, CA</option>
                  <option>Willits, CA</option>
                  <option>Healdsburg, CA</option>
                  <option>Cloverdale, CA</option>
                  <option>Kelseyville, CA</option>
                  <option>Redwood Valley, CA</option>
                  <option>Mendocino, CA</option>
                  <option>Santa Rosa, CA</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label for="home_pest" class="form-label">Pest Type</label>
                <select id="home_pest" name="pest_type" required class="form-input form-select">
                  <option value="" disabled selected>What pest?</option>
                  <option>Rodents / Mice / Rats</option>
                  <option>Ants</option>
                  <option>Cockroaches</option>
                  <option>Bed Bugs</option>
                  <option>Spiders</option>
                  <option>Mosquitoes</option>
                  <option>Wasps / Bees</option>
                  <option>Fleas / Ticks</option>
                  <option>Commercial Pest Control</option>
                  <option>General Pest Control</option>
                  <option>Not Sure — Need Inspection</option>
                </select>
              </div>
            </div>
            
            <!-- Row 5: Full-width textarea -->
            <div class="form-group form-group--full">
              <label for="home_message" class="form-label">Message (optional)</label>
              <textarea id="home_message" name="message" placeholder="Tell us about your pest problem..." class="form-input form-textarea"></textarea>
            </div>
            
            <!-- Row 6: Submit Button -->
            <button type="submit" class="form-submit-btn" id="pppHomeSubmitBtn">
              <span id="pppHomeBtnText">Request Inspection →</span>
              <span id="pppHomeBtnLoad" style="display:none;">Sending request...</span>
            </button>
            
            <!-- Row 7: Bottom text node -->
            <p class="form-privacy-text">🔒 Your information is private and never shared. No spam, ever.</p>
            
          </form>
          
          <!-- Thank you state (matching other forms) -->
          <div class="form-thanks-msg" id="pppHomeThankYou" style="display:none;">
            <span class="thanks-icon">✅</span>
            <h3>Request Submitted!</h3>
            <p>Thank you for choosing Parker Pest Pro. A local technician from our nearest office will call you within <strong>1 hour</strong> during business hours.</p>
          </div>
        </div>
      </div>
      
    </div>
  </section>

  <!-- ③ SERVICES -->
  <section class="ppp-services">
    <span class="ppp-section-label">Our Services</span>
    <h2 class="ppp-section-h2">Complete protection for your property.</h2>
    <p class="ppp-section-sub">From common household insects to complex commercial infestations, our team has the tools and expertise to keep you pest-free.</p>
    
    <div class="ppp-services-grid">
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🐜</span>
        <h3>General Pest Control</h3>
        <p>Comprehensive interior and exterior treatments for ants, cockroaches, spiders, and dozens of other common household pests.</p>
        <a href="general-pest-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🪳</span>
        <h3>Cockroach Control</h3>
        <p>Full-scale cockroach extermination — Turkestan, German, and Oriental cockroaches treated with targeted baiting systems.</p>
        <a href="cockroach-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🛏️</span>
        <h3>Bed Bug Removal</h3>
        <p>Highly effective thermal heat and chemical treatments to clear bed bug infestations, often in a single visit.</p>
        <a href="bed-bug-removal.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🐜</span>
        <h3>Ant Control</h3>
        <p>Colony-targeting treatments that eliminate Argentine, carpenter, and pavement ants at the source. Long-lasting prevention included.</p>
        <a href="ant-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🪲</span>
        <h3>Cockroach Control</h3>
        <p>Turkestan cockroach specialist treatments, including deep-crack injection and perimeter barriers across Northern California.</p>
        <a href="cockroach-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🕷️</span>
        <h3>Spider Control</h3>
        <p>Targeted barrier treatments and web removal for black widows, brown recluses, wolf spiders, and common house spiders.</p>
        <a href="general-pest-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🐝</span>
        <h3>Yellow Jacket Control</h3>
        <p>Safe nest removal and colony elimination for yellow jackets, paper wasps, and hornets threatening your property and family.</p>
        <a href="bee-removal.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🐾</span>
        <h3>Flea & Tick Control</h3>
        <p>Interior and outdoor treatments that break the flea and tick lifecycle and protect your family, pets, and outdoor spaces.</p>
        <a href="flea-tick-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🏢</span>
        <h3>Commercial Pest Control</h3>
        <p>Custom pest management programs for restaurants, offices, retail, and multi-unit buildings. Discreet, code-compliant service.</p>
        <a href="commercial-pest-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🏠</span>
        <h3>Residential Pest Control</h3>
        <p>Ongoing protection plans tailored to your household, your community, and your family's lifestyle.</p>
        <a href="general-pest-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
      
      <div class="ppp-svc-card">
        <span class="ppp-svc-icon">🌿</span>
        <h3>Eco-Friendly Pest Control</h3>
        <p>Low-toxicity IPM-based solutions that protect Lake County, Mendocino, and Sonoma's waterways, pets, and children.</p>
        <a href="eco-friendly-pest-control.php" class="ppp-svc-arrow">Learn more →</a>
      </div>
    </div>
    
    <div class="ppp-services-cta">
      <a href="all-seasons-pest-control.php" class="ppp-link-text">View all seasonal protection plans &rarr;</a>
    </div>
  </section>

  <!-- ④ WHY PARKER -->
  <section class="ppp-why">
    <div class="ppp-why__image-wrap">
      <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=900&auto=format&fit=crop&q=80" alt="Professional pest control technician conducting home inspection" class="ppp-why__img-main" loading="lazy">
      <div class="ppp-why__img-badge">
        <span class="ppp-why__badge-num">23+</span>
        <span class="ppp-why__badge-text">Years of Local<br>Expertise</span>
      </div>
    </div>
    
    <div>
      <span class="ppp-section-label">Why Choose Us</span>
      <h2 class="ppp-section-h2">What makes us Northern California's top choice.</h2>
      
      <div class="ppp-why__pillars">
        <div class="ppp-pillar">
          <div class="ppp-pillar__icon-wrap">🌿</div>
          <div>
            <h3>Eco-Friendly Treatments First</h3>
            <p>Our solutions focus on Integrated Pest Management (IPM). We target pests directly while keeping children, pets, and the local watershed safe.</p>
          </div>
        </div>
        
        <div class="ppp-pillar">
          <div class="ppp-pillar__icon-wrap">🏠</div>
          <div>
            <h3>Truly Local Offices</h3>
            <p>We operate 4 local offices in Lakeport, Windsor, Ukiah, and Fort Bragg. We live and work in the communities we protect.</p>
          </div>
        </div>
        
        <div class="ppp-pillar">
          <div class="ppp-pillar__icon-wrap">🔁</div>
          <div>
            <h3>Satisfaction Guaranteed</h3>
            <p>If pests return between our scheduled visits, we'll return and retreat at no additional cost. Your peace of mind is our commitment.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ⑤ HOW IT WORKS -->
  <section class="ppp-process">
    <span class="ppp-section-label">Our Process</span>
    <h2 class="ppp-section-h2">Simple, transparent, and effective.</h2>
    <p class="ppp-section-sub">We make pest protection simple. From first contact to year-round maintenance, we have you covered.</p>
    
    <div class="ppp-steps">
      <div class="ppp-step">
        <div class="ppp-step__num">1</div>
        <h3>Assessment</h3>
        <p>We inspect your property and identify exact pest species, nesting areas, and entry points.</p>
      </div>
      
      <div class="ppp-step">
        <div class="ppp-step__num">2</div>
        <h3>Targeted Treatment</h3>
        <p>We design a custom treatment plan using low-toxicity, pollinator-safe products.</p>
      </div>
      
      <div class="ppp-step">
        <div class="ppp-step__num">3</div>
        <h3>Exclusion Sealing</h3>
        <p>We seal up cracks, gaps, and vents to stop pests and rodents from getting back inside.</p>
      </div>
      
      <div class="ppp-step">
        <div class="ppp-step__num">4</div>
        <h3>Seasonal Maintenance</h3>
        <p>We return quarterly to refresh the barrier and monitor for changing seasonal pest activity.</p>
      </div>
    </div>
  </section>

  <!-- ⑥ ECO STRIP -->
  <div class="ppp-eco">
    <span class="ppp-eco__icon">🌿</span>
    <div class="ppp-eco__content">
      <h3>Eco-Friendly Pest Control Without Compromise</h3>
      <p>We use Integrated Pest Management (IPM) to eliminate pests while protecting the delicate ecosystems, lakes, and watersheds of Lake, Mendocino, and Sonoma Counties. <a href="eco-friendly-pest-control.php">Learn about our eco approach &rarr;</a></p>
    </div>
    <div class="ppp-eco__pills">
      <span class="ppp-eco-pill">🐾 Pet Safe</span>
      <span class="ppp-eco-pill">👶 Family Safe</span>
      <span class="ppp-eco-pill">💧 Watershed Friendly</span>
    </div>
  </div>

  <!-- ⑦ LOCATIONS -->
  <section class="ppp-locations">
    <div class="ppp-locs-header">
      <div>
        <span class="ppp-section-label">Service Areas</span>
        <h2 class="ppp-section-h2">We're in your neighborhood.</h2>
        <p class="ppp-loc-desc">Four offices. 18 communities. One hundred-mile coverage zone.<br>Your city isn't listed? Call us at <a href="tel:7075136283">(707) 513-6283</a>.</p>
      </div>
      <a href="contact.php" class="ppp-btn-primary">Get a Quote →</a>
    </div>
    
    <div class="ppp-locations-grid ppp-locations-grid--18">
      <a href="lakeport-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Lakeport, CA</span></a>
      <a href="windsor-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Windsor, CA</span></a>
      <a href="ukiah-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Ukiah, CA</span></a>
      <a href="fort-bragg-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Fort Bragg, CA</span></a>
      <a href="clearlake-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Clearlake, CA</span></a>
      <a href="willits-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Willits, CA</span></a>
      <a href="cloverdale-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Cloverdale, CA</span></a>
      <a href="healdsburg-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Healdsburg, CA</span></a>
      <a href="nice-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Nice, CA</span></a>
      <a href="lucerne-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Lucerne, CA</span></a>
      <a href="kelseyville-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Kelseyville, CA</span></a>
      <a href="redwood-valley-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Redwood Valley, CA</span></a>
      <a href="boonville-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Boonville, CA</span></a>
      <a href="mendocino-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Mendocino, CA</span></a>
      <a href="gualala-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Gualala, CA</span></a>
      <a href="santa-rosa-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Santa Rosa, CA</span></a>
      <a href="hillsborough-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Hillsborough, CA</span></a>
      <a href="calistoga-ca.php" class="ppp-loc-card"><span class="ppp-loc-icon">📍</span><span>Calistoga, CA</span></a>
    </div>
  </section>

  <!-- ⑧ REVIEWS -->
  <section class="ppp-reviews">
    <div class="ppp-reviews-top">
      <div>
        <span class="ppp-section-label">Testimonials</span>
        <h2 class="ppp-section-h2">What your neighbors say about us.</h2>
      </div>
      <div class="ppp-reviews-meta">
        <span class="ppp-reviews-meta__num">4.9</span>
        <div>
          <span class="ppp-reviews-meta__stars">⭐⭐⭐⭐⭐</span>
          <span class="ppp-reviews-meta__label">Average Google Rating</span>
        </div>
      </div>
    </div>
    
    <div class="ppp-reviews-grid">
      <div class="ppp-review-card">
        <span class="ppp-review-card__quote">“</span>
        <span class="ppp-review-stars">⭐⭐⭐⭐⭐</span>
        <p class="ppp-review-text">"Parker Pest Pro has been handling our home for years. Their quarterly service keeps ants and spiders away completely. Highly recommend."</p>
        <div class="ppp-reviewer">
          <div class="ppp-reviewer__avatar">M</div>
          <div>
            <span class="ppp-reviewer__name">Michelle T.</span>
            <span class="ppp-reviewer__city">Windsor, CA</span>
          </div>
        </div>
      </div>
      
      <div class="ppp-review-card">
        <span class="ppp-review-card__quote">“</span>
        <span class="ppp-review-stars">⭐⭐⭐⭐⭐</span>
        <p class="ppp-review-text">"We had a major rodent issue in our crawl space. They sealed all the entry points and we haven't seen a mouse since. Prompt and professional!"</p>
        <div class="ppp-reviewer">
          <div class="ppp-reviewer__avatar">J</div>
          <div>
            <span class="ppp-reviewer__name">Jim B.</span>
            <span class="ppp-reviewer__city">Lakeport, CA</span>
          </div>
        </div>
      </div>
      
      <div class="ppp-review-card">
        <span class="ppp-review-card__quote">“</span>
        <span class="ppp-review-stars">⭐⭐⭐⭐⭐</span>
        <p class="ppp-review-text">"Response time is amazing. Called in the morning and they had a technician out to deal with a wasp nest that afternoon. Friendly and knowledgeable."</p>
        <div class="ppp-reviewer">
          <div class="ppp-reviewer__avatar">P</div>
          <div>
            <span class="ppp-reviewer__name">Patricia N.</span>
            <span class="ppp-reviewer__city">Fort Bragg, CA</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ⑨ FINAL CTA -->
  <section class="ppp-cta-final">
    <div class="ppp-cta-inner">
      <div>
        <h2>Ready for a <em>pest-free</em> home?</h2>
        <p>Contact your nearest office today to schedule your inspection or request an estimate online. Same-day appointments available.</p>
        <div class="ppp-cta-actions">
          <a href="contact.php" class="ppp-btn-primary">Request Quote Online &rarr;</a>
          <a href="all-seasons-pest-control.php" class="ppp-btn-outline">Seasonal Protection Plan</a>
        </div>
      </div>
      
      <div class="ppp-cta-card">
        <span class="ppp-cta-card-title">📞 Call Us Directly</span>
        <div class="ppp-cta-phones">
          <div class="ppp-cta-phone-row">
            <span class="ppp-cta-phone-city">Ukiah Office</span>
            <a href="tel:7075136283" class="ppp-cta-phone-num">(707) 513-6283</a>
          </div>
          <div class="ppp-cta-phone-row">
            <span class="ppp-cta-phone-city">Lakeport Office</span>
            <a href="tel:7072649372" class="ppp-cta-phone-num">(707) 264-9372</a>
          </div>
          <div class="ppp-cta-phone-row">
            <span class="ppp-cta-phone-city">Windsor Office</span>
            <a href="tel:7078376317" class="ppp-cta-phone-num">(707) 837-6317</a>
          </div>
          <div class="ppp-cta-phone-row">
            <span class="ppp-cta-phone-city">Fort Bragg Office</span>
            <a href="tel:7079627015" class="ppp-cta-phone-num">(707) 962-7015</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
include 'includes/footer.php';
?>
