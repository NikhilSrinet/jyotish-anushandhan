<?php include("include/header.php"); ?>
<div class="abc">
   


<style>
    
/* Kaal Sarp Dosh Section CSS */
.as_kaalsarp_wrapper {
    padding: 80px 0;
}
.as_kaalsarp_box {
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
}
.as_kaalsarp_box:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}
.as_icon svg {
    fill: #FF9933;
    margin-bottom: 10px;
}
.as_subheading {
    font-size: 1.2rem;
    color: #2C3E50;
    margin-bottom: 10px;
}
.as_font14 {
    font-size: 14px;
    line-height: 1.6;
}
.as_kaalsarp_img {
    max-width: 100%;
    height: auto;
    position: relative;
}
.as_kaalsarp_circle {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 1;
    opacity: 0.8;
    background: radial-gradient(circle, rgba(255,153,51,0.5), transparent);
}
.as_link {
    display: inline-block;
    margin-top: 10px;
    font-size: 14px;
}
.as_link:hover {
    text-decoration: underline;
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
.as_btn {
    cursor: pointer;
}
.as_btn:hover {
    background: #e6892e;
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
    .as_kaalsarp_wrapper {
        padding: 40px 0;
    }
    .as_heading_center {
        font-size: 1.5rem;
    }
    .as_subheading {
        font-size: 1.1rem;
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
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Kaal Sarp Dosh" data-hi="काल सर्प दोष">Kaal Sarp Dosh / काल सर्प दोष</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li>Kaal Sarp Dosh</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Kaal Sarp Dosh Section -->
<section class="as_kaalsarp_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Kaal Sarp Dosh Remedies" data-hi="काल सर्प दोष उपाय">Kaal Sarp Dosh Remedies / काल सर्प दोष उपाय</h1>
                <span aria-label="Decorative underline for section header">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, provides effective remedies to mitigate the challenges of Kaal Sarp Dosh, helping you achieve balance and success." data-hi="ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, काल सर्प दोष की चुनौतियों को कम करने के लिए प्रभावी उपाय प्रदान करते हैं, जिससे आप संतुलन और सफलता प्राप्त कर सकते हैं।">At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, provides effective remedies to mitigate the challenges of Kaal Sarp Dosh, helping you achieve balance and success. / ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, काल सर्प दोष की चुनौतियों को कम करने के लिए प्रभावी उपाय प्रदान करते हैं, जिससे आप संतुलन और सफलता प्राप्त कर सकते हैं।</p>
                <div class="as_language_toggle text-center mb-3">
                    <button onclick="toggleLanguage('en')" class="as_btn" style="background: #FF9933; color: #fff; padding: 8px 15px; border-radius: 5px; margin-right: 10px;">English</button>
                    <button onclick="toggleLanguage('hi')" class="as_btn" style="background: #FF9933; color: #fff; padding: 8px 15px; border-radius: 5px;">हिन्दी</button>
                </div>
            </div>
        </div>
        <div class="row as_verticle_center">
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="as_service_img">
                    <img src="assets/images/service_img2.png" alt="" class="as_service_circle img-responsive">
                    <img src="assets/images/unnamed.jpg" alt="" class="as_service_img img-responsive">
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_kaalsarp_box">
                            <span class="as_icon" aria-label="Kaal Sarp Dosh Puja Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25H25v-5h20ZM45,45H25v-5h20ZM35,55a5,5,0,1,0-5-5A5,5,0,0,0,35,55Zm0-40a5,5,0,1,0,5,5A5,5,0,0,0,35,15Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Kaal Sarp Dosh Puja" data-hi="काल सर्प दोष पूजा">Kaal Sarp Dosh Puja / काल सर्प दोष पूजा</h4>
                            <p class="as_font14" data-en="Performing Kaal Sarp Dosh puja at sacred sites like Trimbakeshwar or Ujjain mitigates the dosh’s effects, bringing peace and prosperity." data-hi="त्र्यंबकेश्वर या उज्जैन जैसे पवित्र स्थानों पर काल सर्प दोष पूजा करने से दोष के प्रभाव कम होते हैं, जिससे शांति और समृद्धि प्राप्त होती है।">Performing Kaal Sarp Dosh puja at sacred sites like Trimbakeshwar or Ujjain mitigates the dosh’s effects, bringing peace and prosperity. / त्र्यंबकेश्वर या उज्जैन जैसे पवित्र स्थानों पर काल सर्प दोष पूजा करने से दोष के प्रभाव कम होते हैं, जिससे शांति और समृद्धि प्राप्त होती है।</p>
                            <a href="kaalsarp_remedy.html?upay=puja" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_kaalsarp_box">
                            <span class="as_icon" aria-label="Gemstone Remedies Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,30H40V20H30v10H25v10h10v10h10V40h10Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Gemstone Remedies" data-hi="रत्न उपाय">Gemstone Remedies / रत्न उपाय</h4>
                            <p class="as_font14" data-en="Wearing specific gemstones like Gomed (Hessonite) or Cat’s Eye, prescribed by Acharya Ji, can neutralize the dosh’s negative energies." data-hi="आचार्य जी द्वारा निर्धारित गोमेद या वैदूर्य जैसे विशिष्ट रत्न पहनने से दोष की नकारात्मक ऊर्जाएँ निष्प्रभावी हो सकती हैं।">Wearing specific gemstones like Gomed (Hessonite) or Cat’s Eye, prescribed by Acharya Ji, can neutralize the dosh’s negative energies. / आचार्य जी द्वारा निर्धारित गोमेद या वैदूर्य जैसे विशिष्ट रत्न पहनने से दोष की नकारात्मक ऊर्जाएँ निष्प्रभावी हो सकती हैं।</p>
                            <a href="kaalsarp_remedy.html?upay=gemstone" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_kaalsarp_box">
                            <span class="as_icon" aria-label="Mantra Chanting Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM25,20H45v10H25Zm0,20H45v10H25Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Mantra Chanting" data-hi="मंत्र जाप">Mantra Chanting / मंत्र जाप</h4>
                            <p class="as_font14" data-en="Chanting Rahu and Ketu mantras, such as 'Om Raam Rahave Namah,' daily can reduce the dosh’s impact and enhance positive energies." data-hi="राहु और केतु मंत्र, जैसे 'ॐ राम राहवे नमः' का दैनिक जाप, दोष के प्रभाव को कम कर सकता है और सकारात्मक ऊर्जाएँ बढ़ा सकता है।">Chanting Rahu and Ketu mantras, such as 'Om Raam Rahave Namah,' daily can reduce the dosh’s impact and enhance positive energies. / राहु और केतु मंत्र, जैसे 'ॐ राम राहवे नमः' का दैनिक जाप, दोष के प्रभाव को कम कर सकता है और सकारात्मक ऊर्जाएँ बढ़ा सकता है।</p>
                            <a href="kaalsarp_remedy.html?upay=mantra" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_kaalsarp_box">
                            <span class="as_icon" aria-label="Charity and Donations Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Charity and Donations" data-hi="दान और पुण्य">Charity and Donations / दान और पुण्य</h4>
                            <p class="as_font14" data-en="Donating items like black sesame seeds, blankets, or food to the needy on specific days can appease Rahu and Ketu." data-hi="विशिष्ट दिनों पर काले तिल, कंबल या भोजन जैसे सामान जरूरतमंदों को दान करने से राहु और केतु को शांत किया जा सकता है।">Donating items like black sesame seeds, blankets, or food to the needy on specific days can appease Rahu and Ketu. / विशिष्ट दिनों पर काले तिल, कंबल या भोजन जैसे सामान जरूरतमंदों को दान करने से राहु और केतु को शांत किया जा सकता है।</p>
                            <a href="kaalsarp_remedy.html?upay=charity" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Booking CTA Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12 text-center">
                <h2 class="as_heading" style="color: #FF9933;" data-en="Book a Kaal Sarp Dosh Consultation" data-hi="काल सर्प दोष परामर्श बुक करें">Book a Kaal Sarp Dosh Consultation / काल सर्प दोष परामर्श बुक करें</h2>
                <p class="as_font14" data-en="Schedule a personalized consultation with Acharya Ji to identify your Kaal Sarp Dosh type and receive tailored remedies." data-hi="आचार्य जी के साथ व्यक्तिगत परामर्श बुक करें ताकि आपके काल सर्प दोष के प्रकार की पहचान हो और अनुकूलित उपाय प्राप्त हों।">Schedule a personalized consultation with Acharya Ji to identify your Kaal Sarp Dosh type and receive tailored remedies. / आचार्य जी के साथ व्यक्तिगत परामर्श बुक करें ताकि आपके काल सर्प दोष के प्रकार की पहचान हो और अनुकूलित उपाय प्राप्त हों।</p>
                <div class="as_booking_form">
                    <form action="submit_booking.html" method="post">
                        <input type="text" name="name" placeholder="Your Name" class="as_input_feild" required>
                        <input type="email" name="email" placeholder="Your Email" class="as_input_feild" required>
                        <select name="kaalsarp_upay" class="as_input_feild" required>
                            <option value="">Select Kaal Sarp Remedy</option>
                            <option value="puja">Kaal Sarp Dosh Puja</option>
                            <option value="gemstone">Gemstone Remedies</option>
                            <option value="mantra">Mantra Chanting</option>
                            <option value="charity">Charity and Donations</option>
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
                <div class="accordion" id="kaalsarpFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is Kaal Sarp Dosh?" data-hi="काल सर्प दोष क्या है?">
                                What is Kaal Sarp Dosh? / काल सर्प दोष क्या है?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#kaalsarpFAQ">
                            <div class="accordion-body" data-en="Kaal Sarp Dosh occurs when all planets in a horoscope are positioned between Rahu and Ketu, potentially causing obstacles in career, relationships, and health." data-hi="काल सर्प दोष तब होता है जब कुंडली में सभी ग्रह राहु और केतु के बीच स्थित होते हैं, जिससे करियर, रिश्तों और स्वास्थ्य में बाधाएँ आ सकती हैं।">
                                Kaal Sarp Dosh occurs when all planets in a horoscope are positioned between Rahu and Ketu, potentially causing obstacles in career, relationships, and health. / काल सर्प दोष तब होता है जब कुंडली में सभी ग्रह राहु और केतु के बीच स्थित होते हैं, जिससे करियर, रिश्तों और स्वास्थ्य में बाधाएँ आ सकती हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="How do I know if I have Kaal Sarp Dosh?" data-hi="मुझे कैसे पता चलेगा कि मेरे पास काल सर्प दोष है?">
                                How do I know if I have Kaal Sarp Dosh? / मुझे कैसे पता चलेगा कि मेरे पास काल सर्प दोष है?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#kaalsarpFAQ">
                            <div class="accordion-body" data-en="A detailed horoscope analysis by Acharya Ji can confirm the presence of Kaal Sarp Dosh by examining the positions of Rahu, Ketu, and other planets." data-hi="आचार्य जी द्वारा विस्तृत कुंडली विश्लेषण राहु, केतु और अन्य ग्रहों की स्थिति की जाँच करके काल सर्प दोष की उपस्थिति की पुष्टि कर सकता है।">
                                A detailed horoscope analysis by Acharya Ji can confirm the presence of Kaal Sarp Dosh by examining the positions of Rahu, Ketu, and other planets. / आचार्य जी द्वारा विस्तृत कुंडली विश्लेषण राहु, केतु और अन्य ग्रहों की स्थिति की जाँच करके काल सर्प दोष की उपस्थिति की पुष्टि कर सकता है।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Can Kaal Sarp Dosh be fully cured?" data-hi="क्या काल सर्प दोष को पूरी तरह ठीक किया जा सकता है?">
                                Can Kaal Sarp Dosh be fully cured? / क्या काल सर्प दोष को पूरी तरह ठीक किया जा सकता है?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#kaalsarpFAQ">
                            <div class="accordion-body" data-en="While Kaal Sarp Dosh cannot be eliminated, its effects can be significantly reduced through remedies like puja, mantras, and charity, as guided by Acharya Ji." data-hi="हालांकि काल सर्प दोष को समाप्त नहीं किया जा सकता, लेकिन आचार्य जी के मार्गदर्शन में पूजा, मंत्र और दान जैसे उपायों से इसके प्रभाव को काफी हद तक कम किया जा सकता है।">
                                While Kaal Sarp Dosh cannot be eliminated, its effects can be significantly reduced through remedies like puja, mantras, and charity, as guided by Acharya Ji. / हालांकि काल सर्प दोष को समाप्त नहीं किया जा सकता, लेकिन आचार्य जी के मार्गदर्शन में पूजा, मंत्र और दान जैसे उपायों से इसके प्रभाव को काफी हद तक कम किया जा सकता है।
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