<?php include("include/header.php"); ?>
<div class="abc">
   

<style>


/* Jyotish Upay Section CSS */
.as_jyotish_wrapper {
    padding: 80px 0;
}
.as_jyotish_box {
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
}
.as_jyotish_box:hover {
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
.as_jyotish_img {
    max-width: 100%;
    height: auto;
    position: relative;
}
.as_jyotish_circle {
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
    .as_jyotish_wrapper {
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
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Jyotish Upay" data-hi="ज्योतिष उपाय">Jyotish Upay / ज्योतिष उपाय</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li>Jyotish Upay</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Jyotish Upay Section -->
<section class="as_jyotish_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Jyotish Upay" data-hi="ज्योतिष उपाय">Jyotish Upay / ज्योतिष उपाय</h1>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, offers personalized astrological remedies to balance planetary influences, promoting prosperity, health, and harmony." data-hi="ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, ग्रहों के प्रभावों को संतुलित करने के लिए व्यक्तिगत ज्योतिष उपाय प्रदान करते हैं, जो समृद्धि, स्वास्थ्य और सामंजस्य को बढ़ावा देते हैं।">At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji, with over 25 years of expertise in Vedic and KP astrology, offers personalized astrological remedies to balance planetary influences, promoting prosperity, health, and harmony. / ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी, जिनके पास वैदिक और केपी ज्योतिष में 25+ वर्षों की विशेषज्ञता है, ग्रहों के प्रभावों को संतुलित करने के लिए व्यक्तिगत ज्योतिष उपाय प्रदान करते हैं, जो समृद्धि, स्वास्थ्य और सामंजस्य को बढ़ावा देते हैं।</p>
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
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Gemstone Therapy Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25H25v-5h20ZM45,45H25v-5h20ZM35,55a5,5,0,1,0-5-5A5,5,0,0,0,35,55Zm0-40a5,5,0,1,0,5,5A5,5,0,0,0,35,15Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Gemstone Therapy" data-hi="रत्न चिकित्सा">Gemstone Therapy / रत्न चिकित्सा</h4>
                            <p class="as_font14" data-en="Wearing specific gemstones like ruby for Sun or emerald for Mercury strengthens beneficial planetary influences, improving health, wealth, and relationships." data-hi="सूर्य के लिए माणिक्य या बुध के लिए पन्ना जैसे विशिष्ट रत्न पहनने से लाभकारी ग्रहों के प्रभाव मजबूत होते हैं, जिससे स्वास्थ्य, धन और रिश्तों में सुधार होता है।">Wearing specific gemstones like ruby for Sun or emerald for Mercury strengthens beneficial planetary influences, improving health, wealth, and relationships. / सूर्य के लिए माणिक्य या बुध के लिए पन्ना जैसे विशिष्ट रत्न पहनने से लाभकारी ग्रहों के प्रभाव मजबूत होते हैं, जिससे स्वास्थ्य, धन और रिश्तों में सुधार होता है।</p>
                            <a href="jyotish_remedy.html?upay=gemstone" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Mantra Chanting Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,30H40V20H30v10H25v10h10v10h10V40h10Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Mantra Chanting" data-hi="मंत्र जप">Mantra Chanting / मंत्र जप</h4>
                            <p class="as_font14" data-en="Chanting specific Vedic mantras, such as the Gayatri Mantra or planetary mantras, pacifies malefic planets and enhances positive energy." data-hi="गायत्री मंत्र या ग्रहों के मंत्र जैसे विशिष्ट वैदिक मंत्रों का जप करने से अशुभ ग्रह शांत होते हैं और सकारात्मक ऊर्जा बढ़ती है।">Chanting specific Vedic mantras, such as the Gayatri Mantra or planetary mantras, pacifies malefic planets and enhances positive energy. / गायत्री मंत्र या ग्रहों के मंत्र जैसे विशिष्ट वैदिक मंत्रों का जप करने से अशुभ ग्रह शांत होते हैं और सकारात्मक ऊर्जा बढ़ती है।</p>
                            <a href="jyotish_remedy.html?upay=mantra" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Yantra Installation Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25L35,35L25,25L30,20H40ZM25,45L35,35L45,45L40,50H30Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Yantra Installation" data-hi="यंत्र स्थापना">Yantra Installation / यंत्र स्थापना</h4>
                            <p class="as_font14" data-en="Installing energized yantras, like Shri Yantra or Navagraha Yantra, in specific directions balances planetary energies and attracts prosperity." data-hi="श्री यंत्र या नवग्रह यंत्र जैसे ऊर्जावान यंत्रों को विशिष्ट दिशाओं में स्थापित करने से ग्रहों की ऊर्जा संतुलित होती है और समृद्धि आकर्षित होती है।">Installing energized yantras, like Shri Yantra or Navagraha Yantra, in specific directions balances planetary energies and attracts prosperity. / श्री यंत्र या नवग्रह यंत्र जैसे ऊर्जावान यंत्रों को विशिष्ट दिशाओं में स्थापित करने से ग्रहों की ऊर्जा संतुलित होती है और समृद्धि आकर्षित होती है।</p>
                            <a href="jyotish_remedy.html?upay=yantra" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Charity and Rituals Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Charity and Rituals" data-hi="दान और अनुष्ठान">Charity and Rituals / दान और अनुष्ठान</h4>
                            <p class="as_font14" data-en="Performing specific charities (e.g., donating food for Jupiter) or rituals like havan pacifies malefic planets and fosters positivity." data-hi="विशिष्ट दान (जैसे, गुरु के लिए भोजन दान करना) या हवन जैसे अनुष्ठान करने से अशुभ ग्रह शांत होते हैं और सकारात्मकता बढ़ती है।">Performing specific charities (e.g., donating food for Jupiter) or rituals like havan pacifies malefic planets and fosters positivity. / विशिष्ट दान (जैसे, गुरु के लिए भोजन दान करना) या हवन जैसे अनुष्ठान करने से अशुभ ग्रह शांत होते हैं और सकारात्मकता बढ़ती है।</p>
                            <a href="jyotish_remedy.html?upay=charity" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Fasting Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM25,20H45v10H25Zm0,20H45v10H25Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Fasting" data-hi="उपवास">Fasting / उपवास</h4>
                            <p class="as_font14" data-en="Fasting on specific days, like Thursday for Jupiter or Saturday for Saturn, aligns energies and reduces planetary afflictions." data-hi="विशिष्ट दिनों पर उपवास करना, जैसे गुरुवार को गुरु के लिए या शनिवार को शनि के लिए, ऊर्जा को संरेखित करता है और ग्रहों के कष्ट को कम करता है।">Fasting on specific days, like Thursday for Jupiter or Saturday for Saturn, aligns energies and reduces planetary afflictions. / विशिष्ट दिनों पर उपवास करना, जैसे गुरुवार को गुरु के लिए या शनिवार को शनि के लिए, ऊर्जा को संरेखित करता है और ग्रहों के कष्ट को कम करता है।</p>
                            <a href="jyotish_remedy.html?upay=fasting" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_jyotish_box">
                            <span class="as_icon" aria-label="Rudraksha Therapy Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Rudraksha Therapy" data-hi="रुद्राक्ष चिकित्सा">Rudraksha Therapy / रुद्राक्ष चिकित्सा</h4>
                            <p class="as_font14" data-en="Wearing Rudraksha beads, such as 5-mukhi for Jupiter or 7-mukhi for Saturn, enhances spiritual growth and mitigates planetary doshas." data-hi="रुद्राक्ष मोतियों को पहनना, जैसे गुरु के लिए 5-मुखी या शनि के लिए 7-मुखी, आध्यात्मिक विकास को बढ़ाता है और ग्रहों के दोषों को कम करता है।">Wearing Rudraksha beads, such as 5-mukhi for Jupiter or 7-mukhi for Saturn, enhances spiritual growth and mitigates planetary doshas. / रुद्राक्ष मोतियों को पहनना, जैसे गुरु के लिए 5-मुखी या शनि के लिए 7-मुखी, आध्यात्मिक विकास को बढ़ाता है और ग्रहों के दोषों को कम करता है।</p>
                            <a href="jyotish_remedy.html?upay=rudraksha" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
   
        <!-- FAQ Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <h2 class="as_heading text-center" style="color: #FF9933;" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h2>
                <div class="accordion" id="jyotishFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What are Jyotish Upay?" data-hi="ज्योतिष उपाय क्या हैं?">
                                What are Jyotish Upay? / ज्योतिष उपाय क्या हैं?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#jyotishFAQ">
                            <div class="accordion-body" data-en="Jyotish upay are astrological remedies designed to balance planetary influences in your Kundli, addressing challenges in health, wealth, and relationships." data-hi="ज्योतिष उपाय आपके कुंडली में ग्रहों के प्रभावों को संतुलित करने के लिए डिज़ाइन किए गए उपाय हैं, जो स्वास्थ्य, धन और रिश्तों में चुनौतियों को संबोधित करते हैं।">
                                Jyotish upay are astrological remedies designed to balance planetary influences in your Kundli, addressing challenges in health, wealth, and relationships. / ज्योतिष उपाय आपके कुंडली में ग्रहों के प्रभावों को संतुलित करने के लिए डिज़ाइन किए गए उपाय हैं, जो स्वास्थ्य, धन और रिश्तों में चुनौतियों को संबोधित करते हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="Do I need to consult an astrologer for remedies?" data-hi="क्या मुझे उपायों के लिए ज्योतिषी से परामर्श करना होगा?">
                                Do I need to consult an astrologer for remedies? / क्या मुझे उपायों के लिए ज्योतिषी से परामर्श करना होगा?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#jyotishFAQ">
                            <div class="accordion-body" data-en="While general remedies can be followed, consulting an expert like Acharya Ji ensures remedies are tailored to your specific planetary positions." data-hi="हालांकि सामान्य उपायों का पालन किया जा सकता है, लेकिन आचार्य जी जैसे विशेषज्ञ से परामर्श करने से यह सुनिश्चित होता है कि उपाय आपके विशिष्ट ग्रहों की स्थिति के अनुसार अनुकूलित हों।">
                                While general remedies can be followed, consulting an expert like Acharya Ji ensures remedies are tailored to your specific planetary positions. / हालांकि सामान्य उपायों का पालन किया जा सकता है, लेकिन आचार्य जी जैसे विशेषज्ञ से परामर्श करने से यह सुनिश्चित होता है कि उपाय आपके विशिष्ट ग्रहों की स्थिति के अनुसार अनुकूलित हों।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="How long do remedies take to show results?" data-hi="उपायों को परिणाम दिखाने में कितना समय लगता है?">
                                How long do remedies take to show results? / उपायों को परिणाम दिखाने में कितना समय लगता है?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#jyotishFAQ">
                            <div class="accordion-body" data-en="Results depend on the remedy and planetary influence, but many clients notice improvements within weeks to months with consistent practice." data-hi="परिणाम उपाय और ग्रहों के प्रभाव पर निर्भर करते हैं, लेकिन लगातार अभ्यास के साथ कई ग्राहक हफ्तों से महीनों के भीतर सुधार देखते हैं।">
                                Results depend on the remedy and planetary influence, but many clients notice improvements within weeks to months with consistent practice. / परिणाम उपाय और ग्रहों के प्रभाव पर निर्भर करते हैं, लेकिन लगातार अभ्यास के साथ कई ग्राहक हफ्तों से महीनों के भीतर सुधार देखते हैं।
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