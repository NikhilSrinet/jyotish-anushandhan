<?php include("include/header.php"); ?>
<div class="abc">
   
<style>
   
/* Pricing Plans Section CSS */
.as_pricing_wrapper {
    padding: 80px 0;
}
.as_pricing_box {
    padding: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}
.as_pricing_box:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.as_subheading {
    font-size: 1.5rem;
    color: #FF9933;
    margin-bottom: 10px;
}
.as_price {
    font-size: 1.5rem;
    color: #2C3E50;
    margin-bottom: 20px;
}
.as_pricing_features li {
    margin-bottom: 10px;
    font-size: 14px;
    line-height: 1.6;
}
.as_btn {
    background: #FF9933;

    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    transition: background 0.2s;
}
.as_btn:hover {
    background: #e6892e;
}
.as_language_toggle .as_btn {
    transition: background 0.2s;
}
.as_language_toggle .as_btn:hover {
    background: #e6892e;
}
.as_booking_form {
    max-width: 500px;
    margin: 0 auto;
}
.as_input_feild {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.accordion-button {
    background: #fff;
    color: #2C3E50;
    font-size: 1.1rem;
}
.accordion-button:not(.collapsed) {
    background: #FF9933;
    color: #fff;
}
.accordion-body {
    background: #f9f9f9;
    font-size: 14px;
    line-height: 1.6;
}
@media (max-width: 767px) {
    .as_pricing_wrapper {
        padding: 40px 0;
    }
    .as_heading_center {
        font-size: 1.5rem;
    }
    .as_subheading {
        font-size: 1.3rem;
    }
    .as_booking_form {
        padding: 0 15px;
    }
}
</style>











<!-- Breadcrumb Section -->
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Pricing Plans" data-hi="मूल्य निर्धारण योजनाएँ">Pricing Plans / मूल्य निर्धारण योजनाएँ</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Pricing Plans</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Plans Section -->
<section class="as_pricing_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Choose Your Astrology Plan" data-hi="अपनी ज्योतिष योजना चुनें">Choose Your Astrology Plan / अपनी ज्योतिष योजना चुनें</h1>
                <span aria-label="Decorative underline for section header">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji offers personalized astrology and numerology consultation plans to suit your needs, helping you achieve balance and prosperity." data-hi="ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी आपकी आवश्यकताओं के अनुरूप वैदिक ज्योतिष और अंक ज्योतिष परामर्श योजनाएँ प्रदान करते हैं, जो आपको संतुलन और समृद्धि प्राप्त करने में मदद करती हैं।">At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji offers personalized astrology and numerology consultation plans to suit your needs, helping you achieve balance and prosperity. / ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी आपकी आवश्यकताओं के अनुरूप वैदिक ज्योतिष और अंक ज्योतिष परामर्श योजनाएँ प्रदान करते हैं, जो आपको संतुलन और समृद्धि प्राप्त करने में मदद करती हैं।</p>
                <div class="as_language_toggle text-center mb-3">
                    <button onclick="toggleLanguage('en')" class="as_btn" style="background: #FF9933; color: #fff; padding: 8px 15px; border-radius: 5px; margin-right: 10px;">English</button>
                    <button onclick="toggleLanguage('hi')" class="as_btn" style="background: #FF9933; color: #fff; padding: 8px 15px; border-radius: 5px;">हिन्दी</button>
                </div>
            </div>
        </div>
        <div class="row as_padderTop40">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="as_pricing_box" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); padding: 30px; text-align: center;">
                    <h3 class="as_subheading" style="color: #FF9933;" data-en="Basic Plan" data-hi="बेसिक योजना">Basic Plan / बेसिक योजना</h3>
                    <p class="as_price" style="font-size: 1.5rem; color: #2C3E50;" data-en="₹2,500" data-hi="₹2,500">₹2,500</p>
                    <ul class="as_pricing_features as_font14" style="list-style: none; padding: 0;">
                        <li data-en="30-minute consultation" data-hi="30 मिनट का परामर्श">30-minute consultation / 30 मिनट का परामर्श</li>
                        <li data-en="Basic horoscope analysis" data-hi="मूल कुंडली विश्लेषण">Basic horoscope analysis / मूल कुंडली विश्लेषण</li>
                        <li data-en="One numerology remedy" data-hi="एक अंक ज्योतिष उपाय">One numerology remedy / एक अंक ज्योतिष उपाय</li>
                        <li data-en="General astrology advice" data-hi="सामान्य ज्योतिष सलाह">General astrology advice / सामान्य ज्योतिष सलाह</li>
                    </ul>
                    <a href="booking.html?plan=basic" class="as_btn" style="background: #FF9933; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Choose Plan</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="as_pricing_box" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); padding: 30px; text-align: center; border: 2px solid #FF9933;">
                    <h3 class="as_subheading" style="color: #FF9933;" data-en="Standard Plan" data-hi="मानक योजना">Standard Plan / मानक योजना</h3>
                    <p class="as_price" style="font-size: 1.5rem; color: #2C3E50;" data-en="₹5,000" data-hi="₹5,000">₹5,000</p>
                    <ul class="as_pricing_features as_font14" style="list-style: none; padding: 0;">
                        <li data-en="60-minute consultation" data-hi="60 मिनट का परामर्श">60-minute consultation / 60 मिनट का परामर्श</li>
                        <li data-en="Detailed horoscope and numerology analysis" data-hi="विस्तृत कुंडली और अंक ज्योतिष विश्लेषण">Detailed horoscope and numerology analysis / विस्तृत कुंडली और अंक ज्योतिष विश्लेषण</li>
                        <li data-en="Personalized Jyotish remedies" data-hi="वैयक्तिकृत ज्योतिष उपाय">Personalized Jyotish remedies / वैयक्तिकृत ज्योतिष उपाय</li>
                        <li data-en="One follow-up session" data-hi="एक अनुवर्ती सत्र">One follow-up session / एक अनुवर्ती सत्र</li>
                        <li data-en="Basic Vastu consultation" data-hi="मूल वास्तु परामर्श">Basic Vastu consultation / मूल वास्तु परामर्श</li>
                    </ul>
                    <a href="booking.html?plan=standard" class="as_btn" style="background: #FF9933; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Choose Plan</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="as_pricing_box" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); padding: 30px; text-align: center;">
                    <h3 class="as_subheading" style="color: #FF9933;" data-en="Premium Plan" data-hi="प्रीमियम योजना">Premium Plan / प्रीमियम योजना</h3>
                    <p class="as_price" style="font-size: 1.5rem; color: #2C3E50;" data-en="₹10,000" data-hi="₹10,000">₹10,000</p>
                    <ul class="as_pricing_features as_font14" style="list-style: none; padding: 0;">
                        <li data-en="90-minute consultation" data-hi="90 मिनट का परामर्श">90-minute consultation / 90 मिनट का परामर्श</li>
                        <li data-en="Comprehensive horoscope, numerology, and Vastu analysis" data-hi="व्यापक कुंडली, अंक ज्योतिष और वास्तु विश्लेषण">Comprehensive horoscope, numerology, and Vastu analysis / व्यापक कुंडली, अंक ज्योतिष और वास्तु विश्लेषण</li>
                        <li data-en="Customized Jyotish and numerology remedies" data-hi="अनुकूलित ज्योतिष और अंक ज्योतिष उपाय">Customized Jyotish and numerology remedies / अनुकूलित ज्योतिष और अंक ज्योतिष उपाय</li>
                        <li data-en="Detailed report and two follow-up sessions" data-hi="विस्तृत रिपोर्ट और दो अनुवर्ती सत्र">Detailed report and two follow-up sessions / विस्तृत रिपोर्ट और दो अनुवर्ती सत्र</li>
                        <li data-en="Priority support" data-hi="प्राथमिकता समर्थन">Priority support / प्राथमिकता समर्थन</li>
                    </ul>
                    <a href="booking.html?plan=premium" class="as_btn" style="background: #FF9933; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Choose Plan</a>
                </div>
            </div>
        </div>
        <!-- Booking CTA Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12 text-center">
                <h2 class="as_heading" style="color: #FF9933;" data-en="Book Your Consultation" data-hi="अपना परामर्श बुक करें">Book Your Consultation / अपना परामर्श बुक करें</h2>
                <p class="as_font14" data-en="Select a plan and schedule a personalized consultation with Acharya Ji to receive tailored astrology and numerology guidance." data-hi="एक योजना चुनें और आचार्य जी के साथ वैयक्तिकृत ज्योतिष और अंक ज्योतिष मार्गदर्शन प्राप्त करने के लिए परामर्श बुक करें।">Select a plan and schedule a personalized consultation with Acharya Ji to receive tailored astrology and numerology guidance. / एक योजना चुनें और आचार्य जी के साथ वैयक्तिकृत ज्योतिष और अंक ज्योतिष मार्गदर्शन प्राप्त करने के लिए परामर्श बुक करें।</p>
                <div class="as_booking_form">
                    <form action="submit_booking.html" method="post">
                        <input type="text" name="name" placeholder="Your Name" class="as_input_feild" required>
                        <input type="email" name="email" placeholder="Your Email" class="as_input_feild" required>
                        <select name="plan" class="as_input_feild" required>
                            <option value="">Select Plan</option>
                            <option value="basic">Basic Plan (₹2,500)</option>
                            <option value="standard">Standard Plan (₹5,000)</option>
                            <option value="premium">Premium Plan (₹10,000)</option>
                        </select>
                        <button type="submit" class="as_btn" style="background: #FF9933; color: #fff; padding: 10px 20px; border-radius: 5px;">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- FAQ Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <h2 class="as_heading text-center" style="color: #FF9933;" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h2>
                <div class="accordion" id="pricingFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is included in each plan?" data-hi="प्रत्येक योजना में क्या शामिल है?">
                                What is included in each plan? / प्रत्येक योजना में क्या शामिल है?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#pricingFAQ">
                            <div class="accordion-body" data-en="Each plan offers different levels of consultation, analysis, and remedies. The Basic Plan includes a 30-minute session, the Standard Plan includes a 60-minute session with follow-ups, and the Premium Plan offers a 90-minute session with detailed reports and priority support." data-hi="प्रत्येक योजना में परामर्श, विश्लेषण और उपायों के विभिन्न स्तर शामिल हैं। बेसिक योजना में 30 मिनट का सत्र, मानक योजना में 60 मिनट का सत्र और अनुवर्ती सत्र, और प्रीमियम योजना में 90 मिनट का सत्र, विस्तृत रिपोर्ट और प्राथमिकता समर्थन शामिल हैं।">
                                Each plan offers different levels of consultation, analysis, and remedies. The Basic Plan includes a 30-minute session, the Standard Plan includes a 60-minute session with follow-ups, and the Premium Plan offers a 90-minute session with detailed reports and priority support. / प्रत्येक योजना में परामर्श, विश्लेषण और उपायों के विभिन्न स्तर शामिल हैं। बेसिक योजना में 30 मिनट का सत्र, मानक योजना में 60 मिनट का सत्र और अनुवर्ती सत्र, और प्रीमियम योजना में 90 मिनट का सत्र, विस्तृत रिपोर्ट और प्राथमिकता समर्थन शामिल हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="Can I upgrade my plan later?" data-hi="क्या मैं बाद में अपनी योजना को अपग्रेड कर सकता हूँ?">
                                Can I upgrade my plan later? / क्या मैं बाद में अपनी योजना को अपग्रेड कर सकता हूँ?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#pricingFAQ">
                            <div class="accordion-body" data-en="Yes, you can upgrade to a higher plan by paying the difference in price. Contact our support team to assist with the upgrade process." data-hi="हां, आप कीमत के अंतर का भुगतान करके उच्च योजना में अपग्रेड कर सकते हैं। अपग्रेड प्रक्रिया में सहायता के लिए हमारी सहायता टीम से संपर्क करें।">
                                Yes, you can upgrade to a higher plan by paying the difference in price. Contact our support team to assist with the upgrade process. / हां, आप कीमत के अंतर का भुगतान करके उच्च योजना में अपग्रेड कर सकते हैं। अपग्रेड प्रक्रिया में सहायता के लिए हमारी सहायता टीम से संपर्क करें।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Are refunds available?" data-hi="क्या रिफंड उपलब्ध हैं?">
                                Are refunds available? / क्या रिफंड उपलब्ध हैं?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#pricingFAQ">
                            <div class="accordion-body" data-en="Refunds are available within 7 days of booking if no consultation has taken place. Please review our refund policy for details." data-hi="यदि कोई परामर्श नहीं हुआ है, तो बुकिंग के 7 दिनों के भीतर रिफंड उपलब्ध हैं। कृपया विवरण के लिए हमारी रिफंड नीति की समीक्षा करें।">
                                Refunds are available within 7 days of booking if no consultation has taken place. Please review our refund policy for details. / यदि कोई परामर्श नहीं हुआ है, तो बुकिंग के 7 दिनों के भीतर रिफंड उपलब्ध हैं। कृपया विवरण के लिए हमारी रिफंड नीति की समीक्षा करें।
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Language Toggle -->
<script>
    // Language Toggle Function
    function toggleLanguage(lang) {
        document.querySelectorAll('[data-en][data-hi]').forEach(element => {
            element.textContent = element.getAttribute(`data-${lang}`);
        });
    }
</script>



<?php include("include/footer.php"); ?>