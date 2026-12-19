<div class="a-photos" data-scroll-snap-point='[{ "viewport": 0, "element": 0 }]'>
    <div class="sticky__layer sticky__layer--sticky sticky__layer--sticky:lg-up sticky--full-height ui-background">
        <div>
            <div class="a-photos__gradient blur-fix">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div class="a-photos__inner row" data-plugin="parallax" data-parallax-clamp="true" data-parallax-enable-mq="md-up" data-parallax-100-0='{"transform": "translateY(30%)"}' data-parallax--100-0='{"transform": "translateY(-30%)"}'>
                <h3 class="a-photos__text h2 px-layout px-0:lg col col--md-8 mb-1 offset--md-2 leading-trim">
                  JOIN BST “𝑰𝑵𝑵𝑬𝑹 𝑪𝑰𝑹𝑪𝑳𝑬”
               </h3>
               <p class="description  col col--md-8 mb-2 text-center offset--md-2 leading-trim">
                    JOIN BST “𝑰𝑵𝑵𝑬𝑹 𝑪𝑰𝑹𝑪𝑳𝑬” program is our endeavor to forge new partnerships that are mutually beneficial for our business growth. We look forward to create bonds that will help us and our partners in achieving unwavering success and scale new heights with BST.
               <br>
                    If you are interested to work with BST, please register with us as a partner by filling in the form below and start on your journey of growth with JOIN BST “𝑰𝑵𝑵𝑬𝑹 𝑪𝑰𝑹𝑪𝑳𝑬”.
                </p>
               
                <div class="col col--md-10 offset--md-1  text-t1 leading-trim" data-reveal="text">
                        <div class="container glass-card">
                            <form action="<?php echo base_url('channelpartner/submit'); ?>" method="POST" enctype="multipart/form-data">
                                <!-- <input type="hidden" name="<?php //echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> -->
                                <div class="row">
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="fullname">*YOUR FULL NAME</label>
                                            <input type="text" id="fullname" name="fullname" placeholder="Full Name" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="address">COMMUNICATION ADDRESS</label>
                                            <input type="text" id="address" name="address" placeholder="Communication Address">
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="mobile">*MOBILE NO</label>
                                            <input type="tel" id="mobile" name="mobile" placeholder="+91 XXXXX XXXXX" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="city">CITY</label>
                                            <input type="text" id="city" name="city" placeholder="City Name">
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="email">*EMAIL ID</label>
                                            <input type="email" id="email" name="email" placeholder="Email ID" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="state">STATE</label>
                                            <input type="text" id="state" name="state" placeholder="State">
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="rera-no">*RERA REGISTRATION NUMBER</label>
                                            <input type="text" name="rera_no" id="rera-no" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="region">*REGION OF OPERATION</label>
                                            <select id="region" name="region" required>
                                                <option value="" disabled selected>Select Region</option>
                                                <option value="North India">North India</option>
                                                <option value="South India">South India</option>
                                                <option value="East India">East India</option>
                                                <option value="West India">West India</option>
                                                <option value="Central India">Central India</option>
                                                <option value="North East India">North East India</option>
                                                <option value="Pan India">Pan India</option>
                                                <option value="International">International</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="pan-no">*PAN NUMBER</label>
                                            <input type="text" name="pan_no" id="pan-no" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="member-of">MEMBER OF</label>
                                           <select name="member_of" id="member-of">
                                                <option value="">Select Association</option>
                                                <option value="NAR-India">NAR-India</option>
                                                <option value="CREDAI">CREDAI</option>
                                                <option value="NAREDCO">NAREDCO</option>
                                                <option value="RERA Registered">RERA Registered Association</option>
                                                <option value="Local Real Estate Association">Local Real Estate Association</option>
                                                <option value="Other Association">Other</option>
                                                <option value="None">Not a Member</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label>GST CERTIFICATE <span style="text-transform: none; font-weight: normal; font-size: small;" font-size: small;>(File Types: Jpg, Jpeg, Png, Pdf, Max Size: 2 MB)</span></label>
                                            <input type="file" name="gst_file" id="gst-file" accept=".jpg,.jpeg,.png,.pdf">
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label>*RERA CERTIFICATE <span style="text-transform: none; font-weight: normal; font-size: small;">(File Types: Jpg, Jpeg, Png, Pdf, Max Size: 2 MB)</span></label>
                                            <input type="file" name="rera_file" id="rera-file" accept=".jpg,.jpeg,.png,.pdf" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label>*SCANNED PAN CARD <span style="text-transform: none; font-weight: normal;">(File Types: Jpg, Jpeg, Png, Pdf, Max Size: 2 MB)</span></label>
                                            <input type="file" name="pan_file" id="pan-file" accept=".jpg,.jpeg,.png,.pdf" required>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="firm-name">FIRM NAME</label>
                                            <input type="text" name="firm_name" id="firm-name">
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group widthfix">
                                            <label for="sourcing-manager">SOURCING MANAGER</label>
                                            <select name="sourcing_manager" id="sourcing-manager">
                                                <option value="">Select Sourcing Manager</option>
                                                <option value="Direct">Direct</option>
                                                <option value="Sales Team">Sales Team</option>
                                                <option value="Reference">Reference</option>
                                                <option value="Digital Marketing">Digital Marketing</option>
                                                <option value="Website">Website</option>
                                                <option value="Social Media">Social Media</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col--md-5">
                                        <div class="form-group ">
                                            <label for="firm-type">*TYPE OF FIRM</label>
                                            <select name="firm_type" id="firm-type" required>
                                                <option value="">Select Firm Type</option>
                                                <option value="Proprietorship">Proprietorship</option>
                                                <option value="Partnership">Partnership Firm</option>
                                                <option value="LLP">Limited Liability Partnership (LLP)</option>
                                                <option value="Private Limited">Private Limited Company</option>
                                                <option value="Public Limited">Public Limited Company</option>
                                                <option value="Individual">Individual / Freelancer</option>
                                                <option value="HUF">Hindu Undivided Family (HUF)</option>
                                                <option value="Trust">Trust</option>
                                                <option value="Society">Society</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col--md-10 offset--md- text-center">
                                        <div class="terms-container" style="display:none;">
                                            <input type="checkbox" id="terms" name="terms" required checked>
                                            <label for="terms" style="text-transform: none; font-weight: normal;">
                                                I agree with&nbsp;
                                                <a href="<?php echo base_url('privacy'); ?>" target="_blank" rel="noopener noreferrer">
                                                    T &amp; C
                                                </a>
                                            </label>
                                        </div>
                                        <div class="submit-container">
                                                <!-- <button
                                                    class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down"
                                                    type="submit"
                                                    data-plugin="button"
                                                    data-button-clone-content="true">
                                                    <span class="btn__content">
                                                        <span class="btn__text">
                                                            Submit request
                                                        </span>
                                                    </span>
                                                </button> -->

                                                 <button type="submit" class="btn btn--secondary  golden mobbtngolden is-hidden--sm-down" 
                                                    style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                    Submit a request   <span class="blogs-view-arrow">&#8594;</span>         
                                                </button>
                                                
                                                <!-- Mobile Button -->
                                                <!-- <button class="btn btn--sm btn--primary btn--text-small is-hidden--md-up" type="submit">
                                                    <span class="btn__content"><span class="btn__text">Submit request</span></span>
                                                </button> -->
                                                <!-- <button type="submit" class="btn btn--secondary  golden mobbtngolden is-hidden--md-up" 
                                                    style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                    Submit a request   <span class="blogs-view-arrow">&#8594;</span>         
                                                </button> -->
                                                <button type="submit"
                                                    class="btn btn--secondary golden mobbtngolden is-hidden--md-up"
                                                    style="border:none !important;
                                                        display:inline-flex;
                                                        align-items:center;
                                                        justify-content:center;
                                                        color:#2a2f31 !important;
                                                        position:relative;
                                                        z-index:10;
                                                        cursor:pointer;
                                                        pointer-events:auto;">
                                                    Submit a request
                                                    <span class="blogs-view-arrow">&#8594;</span>
                                                </button>
                                            </div>
                                    </div>
                                </div>
                            </form>
                            <div class="footer-note">
                                 <div class="mandatory-note">(* Mandatory Fields)</div>
                                For any queries you may get in touch with us at the following co-ordinates
                            </div>
                        </div>
                </div>
              
            </div>
        </div>
    </div>
</div>

<style>
.glass-card {
  background: rgba(255, 255, 255, 0.10);

 border: 1px solid rgba(36, 81, 63, 0.85);
backdrop-filter: blur(14px);
-webkit-backdrop-filter: blur(14px);

  border-radius: 20px;

  /* Green glass border */
  border: 1px solid rgba(36, 81, 63, 0.65);

  box-shadow:
    0 8px 32px rgba(0, 0, 0, 0.10),
    inset 0 1px 0 rgba(36, 81, 63, 0.45),
    inset 0 -1px 0 rgba(36, 81, 63, 0.15),
    inset 0 0 14px 7px rgba(36, 81, 63, 0.20);

  position: relative;
  overflow: hidden;
  box-sizing: border-box;
  margin-left: auto !important;
  margin-right: auto !important;
  width: 100% !important;
  max-width: 100% !important;
  padding: 48px 56px 40px 56px;
}

@media (max-width: 979px) {
    .glass-card {
        padding: 32px 24px 28px 24px;
    }
}

.glass-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 1px;

  background: linear-gradient(
    90deg,
    transparent,
    rgba(36, 81, 63, 0.8),
    transparent
  );
}

.glass-card::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 1px;
  height: 100%;

  background: linear-gradient(
    180deg,
    rgba(36, 81, 63, 0.8),
    transparent,
    rgba(36, 81, 63, 0.3)
  );
}
@media (min-width: 568px) and (max-width: 667px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (max-aspect-ratio: 10 / 11), (min-width: 668px) and (min-height: 416px), (min-width: 980px) {
    .col--md-5 {
        flex: 0 1 39vw;
        width: 39vw;
        padding: 10px;
    }
}
    </style>
<style>
.a-photos__text.h2 {
    color: #d4ecd9 !important;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
}

.a-photos__inner .description {
    color: #c7e0cc !important;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.3);
}

.glass-card {
    color: #e6f3e9 !important;
}

.glass-card .form-group {
    margin-bottom: 25px;
}

.glass-card .form-group label {
    display: block;
    color: #f0faf2 !important;
    font-weight: 500;
    letter-spacing: 0.5px;
    font-size: 14px;
    margin-bottom: 8px;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
}

.glass-card .form-group label span {
    color: #b8d4bf;
}

.glass-card .form-group input,
.glass-card .form-group select,
.glass-card .form-group textarea {
    width: 100%;
    box-sizing: border-box;
    background-color: rgba(255, 255, 255, 0.06);
    border: none;
    border-bottom: 1px solid rgba(170, 205, 180);
    color: #f5fbf6 !important;
    padding: 12px 14px;
    font-size: 16px;
    outline: none;
    transition: border-color 0.3s ease, background-color 0.3s ease;
}

.glass-card .form-group input::placeholder,
.glass-card .form-group textarea::placeholder {
    color: #9fbfaa !important;
    opacity: 0.85;
}

.glass-card .form-group select {
    color: #f5fbf6 !important;
    cursor: pointer;
}

.glass-card .form-group select option {
    background-color: #12251e;
    color: #e6f3e9;
}

.glass-card .form-group input:focus,
.glass-card .form-group select:focus,
.glass-card .form-group textarea:focus {
    border-bottom-color: #a6ceb2;
    background-color: rgba(255, 255, 255, 0.10);
}

.glass-card .file-upload-wrapper {
    padding-top: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(170, 205, 180);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.glass-card .file-upload-wrapper input[type="file"] {
    color: #e6f3e9;
}

.glass-card .terms-container,
.glass-card .terms-container label {
    color: #e6f3e9 !important;
    font-size: 13px;
}

.glass-card .terms-container a {
    color: #c2efd0 !important;
    text-decoration: underline;
}

.glass-card .submit-btn {
    color: #e6f3e9;
}

.glass-card .submit-container .btn--primary {
    color: #0d1f16 !important;
    background-color: #dff2a7 !important;
}

.glass-card .submit-container .btn--primary .btn__text {
    color: #0d1f16 !important;
}

.glass-card .submit-container .btn--clone:hover .btn__content::after {
    color: #0d1f16 !important;
}

.glass-card .footer-note {
    color: #e6f3e9 !important;
    margin-top: 30px;
    text-align: center;
}

.glass-card .mandatory-note {
    color: #f4cccc !important;
    font-weight: 600;
    margin-bottom: 12px;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
}

.glass-card .submit-container .btn--clone .btn__content {
    height: 2.2em !important;
    min-height: 2.2em !important;
    line-height: 2.2em !important;
    position: relative !important;
    display: block !important;
    overflow: hidden !important;
    text-align: center !important;
}

.glass-card .submit-container .btn--clone .btn__text {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 2.2em !important;
    min-height: 2.2em !important;
    line-height: 2.2em !important;
    text-align: center !important;
    font-weight: 600 !important;
    color: #0d1f16 !important;
}

.glass-card .submit-container .btn--clone .btn__content::after {
    content: "Submit request" !important;
    position: absolute !important;
    left: 0 !important;
    top: 0 !important;
    width: 100% !important;
    height: 2.2em !important;
    line-height: 2.2em !important;
    text-align: center !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #0d1f16 !important;
    font-weight: 600 !important;
}

.glass-card .submit-container .btn--clone {
    padding-top: 0.5em !important;
    padding-bottom: 0.5em !important;
    padding-left: 2.2em !important;
    padding-right: 2.2em !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    min-width: 180px !important;
}

.glass-card > form > .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

.glass-card > form > .row > .col {
    box-sizing: border-box;
    padding-left: 20px;
    padding-right: 20px;
}

@media (min-width: 980px) {
    .glass-card > form > .row > .col--md-5 {
        flex: 0 1 50% !important;
        width: 50% !important;
        max-width: 50% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
}

.glass-card .terms-container {
    padding-left: 20px;
    padding-right: 20px;
    margin-bottom: 8px;
}

.glass-card .submit-container {
    padding-left: 20px;
    padding-right: 20px;
    margin-bottom: 20px;
}

.glass-card .footer-note {
    margin-top: 8px;
    margin-bottom: 0;
    padding-bottom: 0;
    margin-bottom: 23px;
}
.container.glass-card{
    margin-bottom: 40%;
}
</style>
<script>
(function () {
    function cloneButton(btn) {
        var $btn = jQuery(btn);
        if ($btn.closest(".submit-container").length) return;
        if ($btn.data("clone-fixed")) return;
        $btn.data("clone-fixed", true);

        var $container = $btn;
        var $text = $container.children(".btn__content").children(".btn__text");
        var $icon = $container.children(".btn__content").children(".btn__icon");

        if ($text.length && !$text.find('[data-plugin~="button"]').length) {
            $text.addClass("btn__text--clone");
            if (!$text.next().hasClass("btn__text--clone")) {
                $text
                    .clone()
                    .attr("aria-hidden", "true")
                    .attr("data-nosnippet", "")
                    .insertAfter($text);
            }
        }

        if ($icon.length && !$icon.is('[data-plugin~="button"]') && !$icon.find('[data-plugin~="button"]').length) {
            $icon.addClass("btn__icon--clone");
            if (!$icon.next().hasClass("btn__icon--clone")) {
                $icon
                    .clone()
                    .attr("aria-hidden", "true")
                    .attr("data-nosnippet", "")
                    .insertAfter($icon);
            }
        }

        $container.addClass("btn--cloned");
    }

    function initAllCloneButtons() {
        jQuery('.btn--clone[data-button-clone-content="true"]').each(function () {
            cloneButton(this);
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            initAllCloneButtons();
        }, 100);

        setTimeout(function () {
            initAllCloneButtons();
        }, 500);

        setTimeout(function () {
            initAllCloneButtons();
        }, 1500);

        setInterval(initAllCloneButtons, 2000);
    });
})();
</script>