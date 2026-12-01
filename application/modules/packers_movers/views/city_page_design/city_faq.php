    <!-- FAQ Section -->
        <div class="pm-city-faq-card mt-4">
          
          <div class="pm-faq-eyebrow d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-2">
            <i class="bi bi-patch-question-fill text-secondry"></i>
            <span class="text-uppercase fw-extrabold">GOT QUESTIONS?</span>
          </div>
          
          <h3 class="pm-table-title fw-extrabold mb-1">
            Frequently Asked Questions — Packers &amp; Movers in <span class="pm-about-accent"><?= $city ?></span>
          </h3>
          <p class="text-secondary small mb-3">Clear, upfront answers to everything you need to know about shifting in <?= $city ?>.</p>

          <div class="city-faq-list mt-3" id="cityFaqAccordion">
            <?php
            $faqs = [
              [
                "q" => "What are the packing charges in $city?",
                "a" => "They depend on the size of your move, distance, packing requirements, floor level, manpower and vehicle. The quotation of 1BHK move will be lower than 2BHK or 3BHK move."
              ],
              [
                "q" => "Do you provide local shifting services in $city?",
                "a" => "Yes, we provide local moving and household shifting within $city. The manpower can organize loading and unloading according to your service selection."
              ],
              [
                "q" => "Can you move a car or bike from $city?",
                "a" => "Yes, the vehicle relocation can be done. The route, vehicle and method of transportation affect the price."
              ],
              [
                "q" => "Are packing materials included in the quotation?",
                "a" => "It depends on your service selection and inventory. You should ask about packing inclusions before booking the service."
              ],
              [
                "q" => "Do you provide interstate shifting from $city?",
                "a" => "Yes, interstate relocation can be done for suitable routes. The quotation depends on destination, size of shipment, packing requirements and distance."
              ],
            ];
            foreach ($faqs as $i => $faq):
            ?>
            <div class="city-faq-item">
              <button class="city-faq-btn <?= $i === 0 ? 'active' : '' ?>" type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#cfaq<?= $i ?>"
                      aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                <i class="bi bi-question-lg faq-q-icon"></i>
                <span><?= $faq['q'] ?></span>
                <i class="bi bi-chevron-down faq-chevron"></i>
              </button>
              <div id="cfaq<?= $i ?>" class="collapse <?= $i === 0 ? 'show' : '' ?>">
                <div class="city-faq-body"><?= $faq['a'] ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Attractive City Call to Action Card -->
        <div class="pm-city-cta-box">
          <span class="pm-city-cta-badge">
            <i class="bi bi-shield-check"></i> Hassle-Free Relocation in <?= $city ?>
          </span>
          <h4 class="pm-city-cta-title">
            Ready to Book a Moving Service in <span class="highlight"><?= $city ?></span>?
          </h4>
          <p class="pm-city-cta-desc">
            Call us at <a href="<?= $phonehtml ?>" class="pm-city-cta-phone"><?= $phone ?></a> or book your move today for a free moving quote. If you're planning to move on a weekend or around month-end, it's better to reserve your preferred date early.
          </p>
          <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
            <a href="<?= $phonehtml ?>" class="pm-city-cta-btn-call">
              <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
            </a>
            <button type="button" class="pm-city-cta-btn-quote" data-bs-toggle="modal" data-bs-target="#qteModal">
              <i class="bi bi-calculator-fill"></i> Get Free Quote
            </button>
          </div>
        </div>