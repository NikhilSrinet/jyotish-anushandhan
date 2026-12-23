<?php include("include/header.php"); ?>
<div class="abc">
   


<style>
   

/* Mangal Dosh Section CSS */
.as_mangaldosh_wrapper {
    padding: 80px 0;
}
.as_mangaldosh_box {
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
}
.as_mangaldosh_box:hover {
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
.as_mangaldosh_img {
    max-width: 100%;
    height: auto;
    position: relative;
}
.as_mangaldosh_circle {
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
    .as_mangaldosh_wrapper {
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
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Mangal Dosh" data-hi="मंगल दोष">Mangal Dosh / मंगल दोष</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li>Mangal Dosh</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Mangal Dosh Section -->
<section class="as_mangaldosh_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Mangal Dosh Remedies" data-hi="मंगल दोष उपाय">Mangal Dosh Remedies / मंगल दोष उपाय</h1>
                <span aria-label="Decorative underline for section header">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, offers effective remedies to mitigate the challenges of Mangal Dosh, ensuring harmony in marriage and relationships." data-hi="ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, मंगल दोष की चुनौतियों को कम करने के लिए प्रभावी उपाय प्रदान करते हैं, जिससे विवाह और रिश्तों में सामंजस्य सुनिश्चित होता है।">At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, offers effective remedies to mitigate the challenges of Mangal Dosh, ensuring harmony in marriage and relationships. / ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, मंगल दोष की चुनौतियों को कम करने के लिए प्रभावी उपाय प्रदान करते हैं, जिससे विवाह और रिश्तों में सामंजस्य सुनिश्चित होता है।</p>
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
                        <div class="as_mangaldosh_box">
                            <span class="as_icon" aria-label="Mangal Dosh Puja Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25H25v-5h20ZM45,45H25v-5h20ZM35,55a5,5,0,1,0-5-5A5,5,0,0,0,35,55Zm0-40a5,5,0,1,0,5,5A5,5,0,0,0,35,15Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Mangal Dosh Puja" data-hi="मंगल दोष पूजा">Mangal Dosh Puja / मंगल दोष पूजा</h4>
                            <p class="as_font14" data-en="Performing Mangal Dosh puja at temples like Mangalnath in Ujjain can reduce the malefic effects of Mars and promote marital harmony." data-hi="उज्जैन के मंगलनाथ जैसे मंदिरों में मंगल दोष पूजा करने से मंगल के दुष्प्रभाव कम हो सकते हैं और वैवाहिक सामंजस्य को बढ़ावा मिल सकता है।">Performing Mangal Dosh puja at temples like Mangalnath in Ujjain can reduce the malefic effects of Mars and promote marital harmony. / उज्जैन के मंगलनाथ जैसे मंदिरों में मंगल दोष पूजा करने से मंगल के दुष्प्रभाव कम हो सकते हैं और वैवाहिक सामंजस्य को बढ़ावा मिल सकता है।</p>
                            <a href="mangaldosh_remedy.html?upay=puja" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_mangaldosh_box">
                            <span class="as_icon" aria-label="Gemstone Remedies Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,30H40V20H30v10H25v10h10v10h10V40h10Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Gemstone Remedies" data-hi="रत्न उपाय">Gemstone Remedies / रत्न उपाय</h4>
                            <p class="as_font14" data-en="Wearing a Coral (Moonga) gemstone, as prescribed by Acharya Ji, can balance Mars’ energy and mitigate Mangal Dosh effects." data-hi="आचार्य जी द्वारा निर्धारित मूंगा रत्न पहनने से मंगल की ऊर्जा संतुलित हो सकती है और मंगल दोष के प्रभाव कम हो सकते हैं।">Wearing a Coral (Moonga) gemstone, as prescribed by Acharya Ji, can balance Mars’ energy and mitigate Mangal Dosh effects. / आचार्य जी द्वारा निर्धारित मूंगा रत्न पहनने से मंगल की ऊर्जा संतुलित हो सकती है और मंगल दोष के प्रभाव कम हो सकते हैं।</p>
                            <a href="mangaldosh_remedy.html?upay=gemstone" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_mangaldosh_box">
                            <span class="as_icon" aria-label="Mantra Chanting Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM25,20H45v10H25Zm0,20H45v10H25Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Mantra Chanting" data-hi="मंत्र जाप">Mantra Chanting / मंत्र जाप</h4>
                            <p class="as_font14" data-en="Chanting the Mangal mantra 'Om Mang Mangalaya Namah' daily can appease Mars and reduce the challenges of Mangal Dosh." data-hi="'ॐ मंगल मंगलाय नमः' मंत्र का दैनिक जाप मंगल को शांत कर सकता है और मंगल दोष की चुनौतियों को कम कर सकता है।">Chanting the Mangal mantra 'Om Mang Mangalaya Namah' daily can appease Mars and reduce the challenges of Mangal Dosh. / 'ॐ मंगल मंगलाय नमः' मंत्र का दैनिक जाप मंगल को शांत कर सकता है और मंगल दोष की चुनौतियों को कम कर सकता है।</p>
                            <a href="mangaldosh_remedy.html?upay=mantra" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_mangaldosh_box">
                            <span class="as_icon" aria-label="Kumbh Vivah Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Kumbh Vivah" data-hi="कुंभ विवाह">Kumbh Vivah / कुंभ विवाह</h4>
                            <p class="as_font14" data-en="Performing Kumbh Vivah, a symbolic marriage to a pot or tree, can neutralize Mangal Dosh effects for a harmonious marriage." data-hi="कुंभ विवाह, एक घड़े या पेड़ के साथ प्रतीकात्मक विवाह, मंगल दोष के प्रभावों को निष्प्रभावी कर सकता है और सुखी वैवाहिक जीवन सुनिश्चित कर सकता है।">Performing Kumbh Vivah, a symbolic marriage to a pot or tree, can neutralize Mangal Dosh effects for a harmonious marriage. / कुंभ विवाह, एक घड़े या पेड़ के साथ प्रतीकात्मक विवाह, मंगल दोष के प्रभावों को निष्प्रभावी कर सकता है और सुखी वैवाहिक जीवन सुनिश्चित कर सकता है।</p>
                            <a href="mangaldosh_remedy.html?upay=kumbhvivah" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Booking CTA Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12 text-center">
                <h2 class="as_heading" style="color: #FF9933;" data-en="Book a Mangal Dosh Consultation" data-hi="मंगल दोष परामर्श बुक करें">Book a Mangal Dosh Consultation / मंगल दोष परामर्श बुक करें</h2>
                <p class="as_font14" data-en="Schedule a personalized consultation with Acharya Ji to analyze your Mangal Dosh and receive tailored remedies for marital harmony." data-hi="आचार्य जी के साथ व्यक्तिगत परामर्श बुक करें ताकि आपके मंगल दोष का विश्लेषण हो और वैवाहिक सामंजस्य के लिए अनुकूलित उपाय प्राप्त हों।">Schedule a personalized consultation with Acharya Ji to analyze your Mangal Dosh and receive tailored remedies for marital harmony. / आचार्य जी के साथ व्यक्तिगत परामर्श बुक करें ताकि आपके मंगल दोष का विश्लेषण हो और वैवाहिक सामंजस्य के लिए अनुकूलित उपाय प्राप्त हों।</p>
                <div class="as_booking_form">
                    <form action="submit_booking.html" method="post">
                        <input type="text" name="name" placeholder="Your Name" class="as_input_feild" required>
                        <input type="email" name="email" placeholder="Your Email" class="as_input_feild" required>
                        <select name="mangaldosh_upay" class="as_input_feild" required>
                            <option value="">Select Mangal Dosh Remedy</option>
                            <option value="puja">Mangal Dosh Puja</option>
                            <option value="gemstone">Gemstone Remedies</option>
                            <option value="mantra">Mantra Chanting</option>
                            <option value="kumbhvivah">Kumbh Vivah</option>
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
                <div class="accordion" id="mangaldoshFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is Mangal Dosh?" data-hi="मंगल दोष क्या है?">
                                What is Mangal Dosh? / मंगल दोष क्या है?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#mangaldoshFAQ">
                            <div class="accordion-body" data-en="Mangal Dosh occurs when Mars is placed in the 1st, 4th, 7th, 8th, or 12th house of a horoscope, potentially causing challenges in marriage and relationships." data-hi="मंगल दोष तब होता है जब मंगल कुंडली के 1, 4, 7, 8 या 12वें भाव में स्थित होता है, जिससे विवाह और रिश्तों में चुनौतियाँ आ सकती हैं।">
                                Mangal Dosh occurs when Mars is placed in the 1st, 4th, 7th, 8th, or 12th house of a horoscope, potentially causing challenges in marriage and relationships. / मंगल दोष तब होता है जब मंगल कुंडली के 1, 4, 7, 8 या 12वें भाव में स्थित होता है, जिससे विवाह और रिश्तों में चुनौतियाँ आ सकती हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="How can I know if I have Mangal Dosh?" data-hi="मुझे कैसे पता चलेगा कि मेरे पास मंगल दोष है?">
                                How can I know if I have Mangal Dosh? / मुझे कैसे पता चलेगा कि मेरे पास मंगल दोष है?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#mangaldoshFAQ">
                            <div class="accordion-body" data-en="Acharya Ji can analyze your horoscope to confirm Mangal Dosh by examining Mars’ position and its impact on your chart." data-hi="आचार्य जी आपकी कुंडली का विश्लेषण करके मंगल की स्थिति और इसके आपके चार्ट पर प्रभाव की जाँच करके मंगल दोष की पुष्टि कर सकते हैं।">
                                Acharya Ji can analyze your horoscope to confirm Mangal Dosh by examining Mars’ position and its impact on your chart. / आचार्य जी आपकी कुंडली का विश्लेषण करके मंगल की स्थिति और इसके आपके चार्ट पर प्रभाव की जाँच करके मंगल दोष की पुष्टि कर सकते हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Can Mangal Dosh be fully neutralized?" data-hi="क्या मंगल दोष को पूरी तरह से निष्प्रभावी किया जा सकता है?">
                                Can Mangal Dosh be fully neutralized? / क्या मंगल दोष को पूरी तरह से निष्प्रभावी किया जा सकता है?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#mangaldoshFAQ">
                            <div class="accordion-body" data-en="Mangal Dosh effects can be significantly reduced through remedies like puja, mantra chanting, and Kumbh Vivah, as guided by Acharya Ji." data-hi="आचार्य जी के मार्गदर्शन में पूजा, मंत्र जाप और कुंभ विवाह जैसे उपायों से मंगल दोष के प्रभाव को काफी हद तक कम किया जा सकता है।">
                                Mangal Dosh effects can be significantly reduced through remedies like puja, mantra chanting, and Kumbh Vivah, as guided by Acharya Ji. / आचार्य जी के मार्गदर्शन में पूजा, मंत्र जाप और कुंभ विवाह जैसे उपायों से मंगल दोष के प्रभाव को काफी हद तक कम किया जा सकता है।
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