  <div class="hero-quote-card-container">
            <!-- Card Header -->
            <div class="hero-quote-header">
              <span class="hero-quote-title fs-5">Get Free Moving Quote</span>
              <p class="hero-quote-subtitle">घर एवं ऑफिस शिफ्टिंग - सबसे कम दाम में!</p>
            </div>
            
            <div class="hero-quote-white-card">
              <!-- Card Body / Form -->
              <div class="card-body-form">
                <form id="quoteform" class="ajax-form" data-url="<?php echo site_url('contacts/booking') ?>" data-result="quoteformresults" onsubmit="return false;">
                  
                  <div class="row g-2">
                    <!-- Name Input -->
                    <div class="col-6">
                      <div class="input-wrap-custom form-floating-custom">
                        <i class="bi bi-person input-icon-custom"></i>
                        <input type="text" id="quote_name" name="name" class="form-control-custom" placeholder="Your Name" required>
                        <label for="quote_name" class="floating-label-custom">Your Name</label>
                      </div>
                    </div>
                    
                    <!-- Phone Input -->
                    <div class="col-6">
                      <div class="input-wrap-custom form-floating-custom">
                        <i class="bi bi-telephone input-icon-custom"></i>
                        <input type="tel" id="quote_phone" name="phone" class="form-control-custom" placeholder="Phone Number" required>
                        <label for="quote_phone" class="floating-label-custom">Phone Number</label>
                      </div>
                    </div>
                    
                    <!-- Select Service -->
                    <div class="col-12">
                      <div class="input-wrap-custom select-wrap-custom form-floating-custom">
                        <select id="quote_service" name="mtype" class="form-select-custom" required>
                          <option value="" disabled selected hidden></option>
                          <option value="Home Relocation">Home Relocation</option>
                          <option value="Office Relocation">Office Relocation</option>
                          <option value="Car Transportation">Car Transportation</option>
                          <option value="Bike Transportation">Bike Transportation</option>
                          <option value="Packing &amp; Moving Service">Packing &amp; Moving Service</option>
                          <option value="Loading Unloading Service">Loading Unloading Service</option>
                          <option value="Warehousing and Storage">Warehousing and Storage</option>
                          <option value="IBA Approved Service">IBA Approved Service</option>
                          <option value="Bill For Claim">Bill For Claim</option>
                        </select>
                        <label for="quote_service" class="floating-label-custom">Select Service</label>
                      </div>
                    </div>
                    
                    <!-- Moving From -->
                    <div class="col-6">
                      <div class="input-wrap-custom form-floating-custom">
                        <i class="bi bi-geo-alt input-icon-custom"></i>
                        <input type="text" id="quote_mfrom" name="mfrom" class="form-control-custom" value="<?= @$city ?>" placeholder="Moving From">
                        <label for="quote_mfrom" class="floating-label-custom">Moving From</label>
                      </div>
                    </div>
                    
                    <!-- Moving To -->
                    <div class="col-6">
                      <div class="input-wrap-custom form-floating-custom">
                        <i class="bi bi-geo-alt input-icon-custom"></i>
                        <input type="text" id="quote_mto" name="mto" class="form-control-custom" placeholder="Moving To">
                        <label for="quote_mto" class="floating-label-custom">Moving To</label>
                      </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="col-12 mt-2">
                      <button type="submit" class="btn-submit-custom">
                        <i class="bi bi-send submit-btn-icon-desktop"></i>
                        <i class="bi bi-file-earmark-text submit-btn-icon-mobile"></i>
                        <span>Get Quote</span>
                      </button>
                    </div>
                  </div>
                  
                  <div id="quoteformresults" class="mt-2"></div>
                </form>
            </div>
          </div>

          </div>