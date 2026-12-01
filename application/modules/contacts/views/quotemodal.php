<div class="modal fade contact-custom-modal" id="qteModal" tabindex="-1" role="dialog" aria-labelledby="qteModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="contact-form-header">
                <span>Get a free quote</span>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" onclick="setClose()">
                    <span aria-hidden="true"><i class="bi bi-x-lg"></i></span>
                </button>
                <div class="cnt-header-wave">
                    <svg viewBox="0 0 500 30" preserveAspectRatio="none">
                        <path d="M0,0 C150,25 350,5 500,20 L500,30 L0,30 Z"></path>
                    </svg>
                </div>
            </div>
            <form id="quotemodal" class="ajax-form" data-url="<?php echo site_url('contacts/booking') ?>" data-result="resultquotemodal" onsubmit="return false;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="form-icon form-floating-custom">
                                <i class="bi bi-person-badge"></i>
                                <input type="text" class="form-control" id="modal_quote_name" name="name" placeholder="Your Name" required>
                                <label for="modal_quote_name" class="floating-label-custom">Your Name</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="form-icon form-floating-custom">
                                <i class="bi bi-phone-vibrate"></i>
                                <input type="tel" class="form-control" id="modal_quote_phone" name="phone" placeholder="Mobile Number" required>
                                <label for="modal_quote_phone" class="floating-label-custom">Mobile Number</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <div class="form-icon form-floating-custom">
                                <i class="bi bi-geo-alt-fill"></i>
                                <input type="text" class="form-control" id="modal_quote_mfrom" name="mfrom" placeholder="From City">
                                <label for="modal_quote_mfrom" class="floating-label-custom">From City</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <div class="form-icon form-floating-custom">
                                <i class="bi bi-map-fill"></i>
                                <input type="text" class="form-control" id="modal_quote_mto" name="mto" placeholder="To City">
                                <label for="modal_quote_mto" class="floating-label-custom">To City</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-icon form-floating-custom">
                        <i class="bi bi-chat-left-text"></i>
                        <textarea name="message" id="modal_quote_message" cols="30" rows="3" class="form-control" placeholder="Describe your relocation needs..."></textarea>
                        <label for="modal_quote_message" class="floating-label-custom">Describe your relocation needs...</label>
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-2 contact-quote-gap">
                    <button id="submitbquotemodal" type="submit" class="theme-btn">Get My Free Quote <i class="bi bi-send-fill"></i></button>
                    <button onclick="document.getElementById('resultquotemodal').innerHTML = '';" type="reset" class="theme-btn">Clear Form</button>
                </div>
 
                <div id="resultquotemodal"></div>
            </form>
        </div>
    </div>
</div>