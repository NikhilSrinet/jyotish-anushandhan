<?php include("include/header.php"); ?>
<div class="abc">
   



<style>/* Breadcrumb CSS */

/* Vastu Dosh & Upay Section CSS */
.as_vastu_wrapper {
    padding: 80px 0;
}
.as_vastu_box {
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
}
.as_vastu_box:hover {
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
.as_vastu_img {
    max-width: 100%;
    height: auto;
    position: relative;
}
.as_vastu_circle {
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
    .as_vastu_wrapper {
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
}</style>









<!-- Breadcrumb Section -->
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Vastu Dosh & Upay" data-hi="वास्तु दोष और उपाय">Vastu Dosh & Upay / वास्तु दोष और उपाय</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li>Vastu Dosh & Upay</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Vastu Dosh & Upay Section -->
<section class="as_vastu_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Vastu Dosh & Upay" data-hi="वास्तु दोष और उपाय">Vastu Dosh & Upay / वास्तु दोष और उपाय</h1>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji leverages over 25 years of Vastu Shastra expertise to identify and resolve common Vastu dosh, offering non-invasive, practical remedies to restore balance, prosperity, and harmony in your home or workplace." data-hi="ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी 25+ वर्षों की वास्तु शास्त्र विशेषज्ञता का उपयोग करके सामान्य वास्तु दोषों की पहचान और समाधान करते हैं, आपके घर या कार्यस्थल में संतुलन, समृद्धि और सामंजस्य को बहाल करने के लिए गैर-आक्रामक, व्यावहारिक उपाय प्रदान करते हैं।">At Jyotish Anusandhan, Acharya Sri Shivshankar Mishra Ji leverages over 25 years of Vastu Shastra expertise to identify and resolve common Vastu dosh, offering non-invasive, practical remedies to restore balance, prosperity, and harmony in your home or workplace. / ज्योतिष अनुसंधान में, आचार्य श्री शिवशंकर मिश्रा जी 25+ वर्षों की वास्तु शास्त्र विशेषज्ञता का उपयोग करके सामान्य वास्तु दोषों की पहचान और समाधान करते हैं, आपके घर या कार्यस्थल में संतुलन, समृद्धि और सामंजस्य को बहाल करने के लिए गैर-आक्रामक, व्यावहारिक उपाय प्रदान करते हैं।</p>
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
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Northeast Entrance Issues Icon">
                                <svg xmlns="http://www.w3.org/2000" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25H25v-5h20ZM45,45H25v-5h20ZM35,55a5,5,0,1,0-5-5A5,5,0,0,0,35,55Zm0-40a5,5,0,1,0,5,5A5,5,0,0,0,35,15Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Northeast Entrance Issues" data-hi="उत्तर-पूर्व प्रवेश दोष">Northeast Entrance Issues / उत्तर-पूर्व प्रवेश दोष</h4>
                            <p class="as_font14" data-en="A blocked or misaligned northeast entrance, the most auspicious direction, can hinder prosperity and health. Remedies include installing a Vastu pyramid, placing a water fountain, or using a convex mirror to enhance positive energy flow." data-hi="उत्तर-पूर्व प्रवेश, जो सबसे शुभ दिशा है, का अवरोधित या गलत संरेखण समृद्धि और स्वास्थ्य को बाधित कर सकता है। उपायों में वास्तु पिरामिड स्थापित करना, जल फव्वारा रखना, या सकारात्मक ऊर्जा प्रवाह को बढ़ाने के लिए उत्तल दर्पण का उपयोग करना शामिल है।">A blocked or misaligned northeast entrance, the most auspicious direction, can hinder prosperity and health. Remedies include installing a Vastu pyramid, placing a water fountain, or using a convex mirror to enhance positive energy flow. / उत्तर-पूर्व प्रवेश, जो सबसे शुभ दिशा है, का अवरोधित या गलत संरेखण समृद्धि और स्वास्थ्य को बाधित कर सकता है। उपायों में वास्तु पिरामिड स्थापित करना, जल फव्वारा रखना, या सकारात्मक ऊर्जा प्रवाह को बढ़ाने के लिए उत्तल दर्पण का उपयोग करना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=northeast" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Kitchen Placement Errors Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,30H40V20H30v10H25v10h10v10h10V40h10Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Kitchen Placement Errors" data-hi="रसोई स्थान दोष">Kitchen Placement Errors / रसोई स्थान दोष</h4>
                            <p class="as_font14" data-en="A kitchen in the northeast or center disrupts financial stability and health due to fire element imbalance. Remedies include facing southeast while cooking, using warm Vastu colors (red, orange), or placing a Vastu salt bowl." data-hi="उत्तर-पूर्व या केंद्र में रसोई अग्नि तत्व के असंतुलन के कारण वित्तीय स्थिरता और स्वास्थ्य को बाधित करती है। उपायों में दक्षिण-पूर्व की ओर मुंह करके खाना पकाना, गर्म वास्तु रंगों (लाल, नारंगी) का उपयोग करना, या वास्तु नमक का कटोरा रखना शामिल है।">A kitchen in the northeast or center disrupts financial stability and health due to fire element imbalance. Remedies include facing southeast while cooking, using warm Vastu colors (red, orange), or placing a Vastu salt bowl. / उत्तर-पूर्व या केंद्र में रसोई अग्नि तत्व के असंतुलन के कारण वित्तीय स्थिरता और स्वास्थ्य को बाधित करती है। उपायों में दक्षिण-पूर्व की ओर मुंह करके खाना पकाना, गर्म वास्तु रंगों (लाल, नारंगी) का उपयोग करना, या वास्तु नमक का कटोरा रखना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=kitchen" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Bedroom Direction Issues Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM45,25L35,35L25,25L30,20H40ZM25,45L35,35L45,45L40,50H30Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Bedroom Direction Issues" data-hi="शयनकक्ष दिशा दोष">Bedroom Direction Issues / शयनकक्ष दिशा दोष</h4>
                            <p class="as_font14" data-en="Bedrooms in the northeast can cause restless sleep and strained relationships due to excessive energy flow. Remedies include repositioning the bed to face south or west, using Vastu yantras, or incorporating calming colors like blue." data-hi="उत्तर-पूर्व में शयनकक्ष अत्यधिक ऊर्जा प्रवाह के कारण बेचैन नींद और तनावपूर्ण रिश्तों का कारण बन सकते हैं। उपायों में बिस्तर को दक्षिण या पश्चिम की ओर पुनर्स्थापित करना, वास्तु यंत्रों का उपयोग करना, या नीले जैसे शांत रंगों को शामिल करना शामिल है।">Bedrooms in the northeast can cause restless sleep and strained relationships due to excessive energy flow. Remedies include repositioning the bed to face south or west, using Vastu yantras, or incorporating calming colors like blue. / उत्तर-पूर्व में शयनकक्ष अत्यधिक ऊर्जा प्रवाह के कारण बेचैन नींद और तनावपूर्ण रिश्तों का कारण बन सकते हैं। उपायों में बिस्तर को दक्षिण या पश्चिम की ओर पुनर्स्थापित करना, वास्तु यंत्रों का उपयोग करना, या नीले जैसे शांत रंगों को शामिल करना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=bedroom" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Mirror Placement Mistakes Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Mirror Placement Mistakes" data-hi="दर्पण स्थान दोष">Mirror Placement Mistakes / दर्पण स्थान दोष</h4>
                            <p class="as_font14" data-en="Mirrors facing beds or entrances amplify negative energy, causing disturbances. Remedies include repositioning mirrors to north or east walls, covering them at night, or using Vastu mirrors to deflect negativity." data-hi="बिस्तर या प्रवेश द्वार के सामने दर्पण नकारात्मक ऊर्जा को बढ़ाते हैं, जिससे व्यवधान होता है। उपायों में दर्पणों को उत्तर या पूर्व की दीवारों पर पुनर्स्थापित करना, रात में उन्हें ढकना, या नकारात्मकता को हटाने के लिए वास्तु दर्पणों का उपयोग करना शामिल है।">Mirrors facing beds or entrances amplify negative energy, causing disturbances. Remedies include repositioning mirrors to north or east walls, covering them at night, or using Vastu mirrors to deflect negativity. / बिस्तर या प्रवेश द्वार के सामने दर्पण नकारात्मक ऊर्जा को बढ़ाते हैं, जिससे व्यवधान होता है। उपायों में दर्पणों को उत्तर या पूर्व की दीवारों पर पुनर्स्थापित करना, रात में उन्हें ढकना, या नकारात्मकता को हटाने के लिए वास्तु दर्पणों का उपयोग करना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=mirror" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Toilet Placement Issues Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM25,20H45v10H25Zm0,20H45v10H25Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Toilet Placement Issues" data-hi="शौचालय स्थान दोष">Toilet Placement Issues / शौचालय स्थान दोष</h4>
                            <p class="as_font14" data-en="Toilets in the northeast or center disrupt spiritual and financial energy. Remedies include keeping the toilet lid closed, using Vastu salt for cleansing, or placing a Vastu pyramid near the door." data-hi="उत्तर-पूर्व या केंद्र में शौचालय आध्यात्मिक और वित्तीय ऊर्जा को बाधित करते हैं। उपायों में शौचालय का ढक्कन बंद रखना, सफाई के लिए वास्तु नमक का उपयोग करना, या दरवाजे के पास वास्तु पिरामिड रखना शामिल है।">Toilets in the northeast or center disrupt spiritual and financial energy. Remedies include keeping the toilet lid closed, using Vastu salt for cleansing, or placing a Vastu pyramid near the door. / उत्तर-पूर्व या केंद्र में शौचालय आध्यात्मिक और वित्तीय ऊर्जा को बाधित करते हैं। उपायों में शौचालय का ढक्कन बंद रखना, सफाई के लिए वास्तु नमक का उपयोग करना, या दरवाजे के पास वास्तु पिरामिड रखना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=toilet" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_vastu_box">
                            <span class="as_icon" aria-label="Clutter and Blockages Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70">
                                    <path d="M35,0A35,35,0,1,0,70,35,35,35,0,0,0,35,0Zm0,64A29,29,0,1,1,64,35,29,29,0,0,1,35,64ZM30,25H25v10h5Zm10,0H35v10h5Zm5,15H25v10h20Z"/>
                                </svg>
                            </span>
                            <h4 class="as_subheading" data-en="Clutter and Blockages" data-hi="अव्यवस्था और रुकावटें">Clutter and Blockages / अव्यवस्था और रुकावटें</h4>
                            <p class="as_font14" data-en="Clutter in corners or entrances traps positive energy, causing stagnation. Remedies include regular decluttering, using incense for purification, or placing wind chimes to promote energy flow." data-hi="कोनों या प्रवेश द्वारों में अव्यवस्था सकारात्मक ऊर्जा को रोकती है, जिससे ठहराव होता है। उपायों में नियमित रूप से अव्यवस्था हटाना, शुद्धिकरण के लिए धूप का उपयोग करना, या ऊर्जा प्रवाह को बढ़ावा देने के लिए विंड चाइम्स रखना शामिल है।">Clutter in corners or entrances traps positive energy, causing stagnation. Remedies include regular decluttering, using incense for purification, or placing wind chimes to promote energy flow. / कोनों या प्रवेश द्वारों में अव्यवस्था सकारात्मक ऊर्जा को रोकती है, जिससे ठहराव होता है। उपायों में नियमित रूप से अव्यवस्था हटाना, शुद्धिकरण के लिए धूप का उपयोग करना, या ऊर्जा प्रवाह को बढ़ावा देने के लिए विंड चाइम्स रखना शामिल है।</p>
                            <a href="vastu_remedy.html?dosha=clutter" class="as_link" style="color: #FF9933; text-decoration: none;">Learn More <span>...</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <!-- FAQ Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <h2 class="as_heading text-center" style="color: #FF9933;" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h2>
                <div class="accordion" id="vastuFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is Vastu Dosh?" data-hi="वास्तु दोष क्या है?">
                                What is Vastu Dosh? / वास्तु दोष क्या है?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#vastuFAQ">
                            <div class="accordion-body" data-en="Vastu dosh refers to imbalances in the energy flow of a space due to improper placement of elements, directions, or structures, which can affect health, wealth, and harmony." data-hi="वास्तु दोष उस स्थान में ऊर्जा प्रवाह के असंतुलन को संदर्भित करता है जो तत्वों, दिशाओं, या संरचनाओं के अनुचित स्थान के कारण होता है, जो स्वास्थ्य, धन और सामंजस्य को प्रभावित कर सकता है।">
                                Vastu dosh refers to imbalances in the energy flow of a space due to improper placement of elements, directions, or structures, which can affect health, wealth, and harmony. / वास्तु दोष उस स्थान में ऊर्जा प्रवाह के असंतुलन को संदर्भित करता है जो तत्वों, दिशाओं, या संरचनाओं के अनुचित स्थान के कारण होता है, जो स्वास्थ्य, धन और सामंजस्य को प्रभावित कर सकता है।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="Can Vastu remedies be applied without structural changes?" data-hi="क्या वास्तु उपाय बिना संरचनात्मक परिवर्तनों के लागू किए जा सकते हैं?">
                                Can Vastu remedies be applied without structural changes? / क्या वास्तु उपाय बिना संरचनात्मक परिवर्तनों के लागू किए जा सकते हैं?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#vastuFAQ">
                            <div class="accordion-body" data-en="Yes, Acharya Ji specializes in non-invasive remedies like Vastu pyramids, mirrors, colors, and rituals that balance energy without altering structures." data-hi="हां, आचार्य जी गैर-आक्रामक उपायों जैसे वास्तु पिरामिड, दर्पण, रंगों और अनुष्ठानों में विशेषज्ञ हैं जो संरचनाओं में परिवर्तन किए बिना ऊर्जा को संतुलित करते हैं।">
                                Yes, Acharya Ji specializes in non-invasive remedies like Vastu pyramids, mirrors, colors, and rituals that balance energy without altering structures. / हां, आचार्य जी गैर-आक्रामक उपायों जैसे वास्तु पिरामिड, दर्पण, रंगों और अनुष्ठानों में विशेषज्ञ हैं जो संरचनाओं में परिवर्तन किए बिना ऊर्जा को संतुलित करते हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="How long do Vastu remedies take to show results?" data-hi="वास्तु उपायों को परिणाम दिखाने में कितना समय लगता है?">
                                How long do Vastu remedies take to show results? / वास्तु उपायों को परिणाम दिखाने में कितना समय लगता है?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#vastuFAQ">
                            <div class="accordion-body" data-en="Results vary based on the severity of the dosh, but many clients notice improvements in energy, mood, and prosperity within weeks of applying remedies." data-hi="परिणाम दोष की गंभीरता के आधार पर भिन्न होते हैं, लेकिन कई ग्राहक उपाय लागू करने के कुछ हफ्तों के भीतर ऊर्जा, मनोदशा और समृद्धि में सुधार देखते हैं।">
                                Results vary based on the severity of the dosh, but many clients notice improvements in energy, mood, and prosperity within weeks of applying remedies. / परिणाम दोष की गंभीरता के आधार पर भिन्न होते हैं, लेकिन कई ग्राहक उपाय लागू करने के कुछ हफ्तों के भीतर ऊर्जा, मनोदशा और समृद्धि में सुधार देखते हैं।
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