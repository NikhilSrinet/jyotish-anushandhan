<?php include("include/header.php"); ?>
<div class="abc">
   

    <style>
        /* Inline CSS for quick fixes; ideally move to style.css */
        .as_customer_box {
            margin-bottom: 20px;
            padding: 45px;
         
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .as_customer_img img {
            max-height: 150px;
            object-fit: cover;
        }
    
        .as_heading {
            color: #FF9933;
        }
        .as_subheading {
            color: #2C3E50;
        }
        .as_font14 {
            font-size: 14px;
            color: #2C3E50;
        }
 
    </style>

    <!-- Breadcrumb Section -->
    <section class="as_breadcrum_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Vastu Guidance" data-hi="वास्तु मार्गदर्शन">Vastu Guidance / वास्तु मार्गदर्शन</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li style="color: white;" class="breadcrumb-item active" aria-current="page">Vastu Guidance</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Vastu Guidance Section -->
    <section class="as_vastu_wrapper as_padderTop80 as_padderBottom80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Create Harmony with Vastu Shastra" data-hi="वास्तु शास्त्र के साथ सामंजस्य बनाएं">Create Harmony with Vastu Shastra / वास्तु शास्त्र के साथ सामंजस्य बनाएं</h1>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Transform your living and working spaces with Vastu guidance from Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic astrology and Vastu expertise to promote prosperity and well-being." data-hi="आचार्य श्री शिवशंकर मिश्रा जी के वास्तु मार्गदर्शन के साथ अपने रहने और काम करने की जगहों को बदलें, जो 25+ वर्षों की वैदिक ज्योतिष और वास्तु विशेषज्ञता का उपयोग करके समृद्धि और कल्याण को बढ़ावा देते हैं।">Transform your living and working spaces with Vastu guidance from Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic astrology and Vastu expertise to promote prosperity and well-being. / आचार्य श्री शिवशंकर मिश्रा जी के वास्तु मार्गदर्शन के साथ अपने रहने और काम करने की जगहों को बदलें, जो 25+ वर्षों की वैदिक ज्योतिष और वास्तु विशेषज्ञता का उपयोग करके समृद्धि और कल्याण को बढ़ावा देते हैं।</p>
                    <div class="as_language_toggle text-center mb-4">
                        <button type="button" onclick="toggleLanguage('en')" class="as_btn">English</button>
                        <button type="button" onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                    </div>
                </div>
            </div>
            <!-- Vastu Tips -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="as_card">
                        <h3 class="as_subheading" data-en="Essential Vastu Tips" data-hi="आवश्यक वास्तु सुझाव">Essential Vastu Tips / आवश्यक वास्तु सुझाव</h3>
                        <div class="row as_customer_for">
                            <!-- Main Entrance Placement -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Vastu Adjustments.webp" alt="Main Entrance Placement Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Main Entrance Placement" data-hi="मुख्य प्रवेश द्वार स्थान">Main Entrance Placement / मुख्य प्रवेश द्वार स्थान</h4>
                                    <p class="as_font14" data-en="Ensure main entrance faces Northeast Benefits: Attracts positive energy, prosperity" data-hi="मुख्य प्रवेश द्वार को उत्तर-पूर्व की ओर रखें<br>लाभ: सकारात्मक ऊर्जा, समृद्धि आकर्षित करता है">Ensure main entrance faces Northeast<br>Benefits: Attracts positive energy, prosperity / मुख्य प्रवेश द्वार को उत्तर-पूर्व की ओर रखें<br>लाभ: सकारात्मक ऊर्जा, समृद्धि आकर्षित करता है</p>
                                    <a href="vastu.html?tip=entrance" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Bedroom Direction -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Bedroom Vastu Icon.webp" alt="Bedroom Direction Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Bedroom Direction" data-hi="शयनकक्ष दिशा">Bedroom Direction / शयनकक्ष दिशा</h4>
                                    <p class="as_font14" data-en="Place bedroom in Southwest for stability Benefits: Promotes restful sleep, harmony" data-hi="स्थिरता के लिए शयनकक्ष को दक्षिण-पश्चिम में रखें<br>लाभ: शांतिपूर्ण नींद, सामंजस्य को बढ़ावा देता है">Place bedroom in Southwest for stability<br>Benefits: Promotes restful sleep, harmony / स्थिरता के लिए शयनकक्ष को दक्षिण-पश्चिम में रखें<br>लाभ: शांतिपूर्ण नींद, सामंजस्य को बढ़ावा देता है</p>
                                    <a href="vastu.html?tip=bedroom" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Kitchen Placement -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/kitchen.png" alt="Kitchen Placement Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Kitchen Placement" data-hi="रसोई स्थान">Kitchen Placement / रसोई स्थान</h4>
                                    <p class="as_font14" data-en="Locate kitchen in Southeast corner Benefits: Enhances health, positive energy" data-hi="रसोई को दक्षिण-पूर्व कोने में रखें<br>लाभ: स्वास्थ्य, सकारात्मक ऊर्जा बढ़ाता है">Locate kitchen in Southeast corner<br>Benefits: Enhances health, positive energy / रसोई को दक्षिण-पूर्व कोने में रखें<br>लाभ: स्वास्थ्य, सकारात्मक ऊर्जा बढ़ाता है</p>
                                    <a href="vastu.html?tip=kitchen" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Wealth Corner Enhancement -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Wealth Corner Enhancement.jpg" alt="Wealth Corner Enhancement Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Wealth Corner Enhancement" data-hi="धन कोने का संवर्धन">Wealth Corner Enhancement / धन कोने का संवर्धन</h4>
                                    <p class="as_font14" data-en="Place a money plant in Northeast Benefits: Attracts wealth, financial stability" data-hi="उत्तर-पूर्व में मनी प्लांट रखें<br>लाभ: धन, वित्तीय स्थिरता आकर्षित करता है">Place a money plant in Northeast<br>Benefits: Attracts wealth, financial stability / उत्तर-पूर्व में मनी प्लांट रखें<br>लाभ: धन, वित्तीय स्थिरता आकर्षित करता है</p>
                                    <a href="vastu.html?tip=wealth" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Mirror Placement -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Mirror Placement.jfif" alt="Mirror Placement Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Mirror Placement" data-hi="दर्पण स्थान">Mirror Placement / दर्पण स्थान</h4>
                                    <p class="as_font14" data-en="Avoid mirrors facing beds Benefits: Prevents energy disruption, promotes peace" data-hi="बिस्तरों के सामने दर्पण न रखें<br>लाभ: ऊर्जा व्यवधान को रोकता है, शांति को बढ़ावा देता है">Avoid mirrors facing beds<br>Benefits: Prevents energy disruption, promotes peace / बिस्तरों के सामने दर्पण न रखें<br>लाभ: ऊर्जा व्यवधान को रोकता है, शांति को बढ़ावा देता है</p>
                                    <a href="vastu.html?tip=mirror" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Plant Placement -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Plant Placement.jfif" alt="Plant Placement Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Plant Placement" data-hi="पौधों का स्थान">Plant Placement / पौधों का स्थान</h4>
                                    <p class="as_font14" data-en="Place green plants in East Benefits: Enhances growth, positive environment" data-hi="पूर्व में हरे पौधे रखें<br>लाभ: विकास को बढ़ाता है, सकारात्मक वातावरण बनाता है">Place green plants in East<br>Benefits: Enhances growth, positive environment / पूर्व में हरे पौधे रखें<br>लाभ: विकास को बढ़ाता है, सकारात्मक वातावरण बनाता है</p>
                                    <a href="vastu.html?tip=plant" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <a href="contact.php" class="as_link" data-en="Ask a question" data-hi="&#2346;&#2381;&#2352;&#2358;&#2381;&#2344; &#2346;&#2370;&#2331;&#2375;&#2306;">Ask a question</a>
                        </div>
                    </div>
                </div>
            </div>
         
            <!-- Subscription Form -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Subscribe for Vastu Updates" data-hi="वास्तु अपडेट के लिए सब्सक्राइब करें">Subscribe for Vastu Updates / वास्तु अपडेट के लिए सब्सक्राइब करें</h3>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Receive regular Vastu tips and astrological guidance directly to your email." data-hi="नियमित वास्तु सुझाव और ज्योतिषीय मार्गदर्शन सीधे अपने ईमेल पर प्राप्त करें।">Receive regular Vastu tips and astrological guidance directly to your email. / नियमित वास्तु सुझाव और ज्योतिषीय मार्गदर्शन सीधे अपने ईमेल पर प्राप्त करें।</p>
                    <div class="as_subscription_form">
                        <form action="submit_vastu_subscription.html" method="post">
                            <div class="mb-3">
                                <input type="text" name="name" placeholder="Your Name" class="as_input_feild form-control" required aria-label="Your Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" placeholder="Your Email" class="as_input_feild form-control" required aria-label="Your Email">
                            </div>
                            <div class="mb-3">
                                <select name="preferred_tip" class="as_input_feild form-control" required aria-label="Preferred Vastu Tip">
                                    <option value="">Select Preferred Vastu Tip</option>
                                    <option value="entrance">Main Entrance Placement</option>
                                    <option value="bedroom">Bedroom Direction</option>
                                    <option value="kitchen">Kitchen Placement</option>
                                    <option value="wealth">Wealth Corner Enhancement</option>
                                    <option value="mirror">Mirror Placement</option>
                                    <option value="plant">Plant Placement</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="as_btn" data-en="Subscribe" data-hi="सब्सक्राइब करें">Subscribe / सब्सक्राइब करें</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Client Testimonials -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Client Testimonials" data-hi="ग्राहक प्रशंसापत्र">Client Testimonials / ग्राहक प्रशंसापत्र</h3>
                    <div class="row as_customer_for">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Adjusting my entrance to Northeast brought prosperity to my home!" data-hi="मेरे प्रवेश द्वार को उत्तर-पूर्व में समायोजित करने से मेरे घर में समृद्धि आई!">Adjusting my entrance to Northeast brought prosperity to my home! / मेरे प्रवेश द्वार को उत्तर-पूर्व में समायोजित करने से मेरे घर में समृद्धि आई!</p>
                                <h3>Suman Gupta - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Vastu bedroom placement improved my sleep and relationships." data-hi="वास्तु शयनकक्ष स्थान ने मेरी नींद और रिश्तों में सुधार किया।">Vastu bedroom placement improved my sleep and relationships. / वास्तु शयनकक्ष स्थान ने मेरी नींद और रिश्तों में सुधार किया।</p>
                                <h3>Rohit Sharma - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Adding a money plant in the Northeast boosted my finances!" data-hi="उत्तर-पूर्व में मनी प्लांट जोड़ने से मेरी वित्तीय स्थिति में सुधार हुआ!">Adding a money plant in the Northeast boosted my finances! / उत्तर-पूर्व में मनी प्लांट जोड़ने से मेरी वित्तीय स्थिति में सुधार हुआ!</p>
                                <h3>Neha Patel - <span>Client</span></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FAQ Section -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h3>
                    <div class="accordion" id="vastuFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is Vastu Shastra?" data-hi="वास्तु शास्त्र क्या है?">What is Vastu Shastra? / वास्तु शास्त्र क्या है?</button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1">
                                <div class="accordion-body" data-en="Vastu Shastra is an ancient Indian science of architecture that promotes harmony by aligning buildings with natural energy forces." data-hi="वास्तु शास्त्र एक प्राचीन भारतीय वास्तुकला विज्ञान है जो इमारतों को प्राकृतिक ऊर्जा बलों के साथ संरेखित करके सामंजस्य को बढ़ावा देता है।">Vastu Shastra is an ancient Indian science of architecture that promotes harmony by aligning buildings with natural energy forces. / वास्तु शास्त्र एक प्राचीन भारतीय वास्तुकला विज्ञान है जो इमारतों को प्राकृतिक ऊर्जा बलों के साथ संरेखित करके सामंजस्य को बढ़ावा देता है।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="Can Vastu be applied to existing homes?" data-hi="क्या वास्तु को मौजूदा घरों में लागू किया जा सकता है?">Can Vastu be applied to existing homes? / क्या वास्तु को मौजूदा घरों में लागू किया जा सकता है?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2">
                                <div class="accordion-body" data-en="Yes, Vastu remedies like mirrors, plants, and minor adjustments can enhance energy flow in existing homes without major renovations." data-hi="हां, दर्पण, पौधे और छोटे समायोजन जैसे वास्तु उपाय बिना बड़े नवीकरण के मौजूदा घरों में ऊर्जा प्रवाह को बढ़ा सकते हैं।">Yes, Vastu remedies like mirrors, plants, and minor adjustments can enhance energy flow in existing homes without major renovations. / हां, दर्पण, पौधे और छोटे समायोजन जैसे वास्तु उपाय बिना बड़े नवीकरण के मौजूदा घरों में ऊर्जा प्रवाह को बढ़ा सकते हैं।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="How does Vastu affect prosperity?" data-hi="वास्तु समृद्धि को कैसे प्रभावित करता है?">How does Vastu affect prosperity? / वास्तु समृद्धि को कैसे प्रभावित करता है?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3">
                                <div class="accordion-body" data-en="Proper Vastu alignment enhances positive energy, attracting wealth, health, and harmony to your space." data-hi="उचित वास्तु संरेखण सकारात्मक ऊर्जा को बढ़ाता है, आपके स्थान में धन, स्वास्थ्य और सामंजस्य को आकर्षित करता है।">Proper Vastu alignment enhances positive energy, attracting wealth, health, and harmony to your space. / उचित वास्तु संरेखण सकारात्मक ऊर्जा को बढ़ाता है, आपके स्थान में धन, स्वास्थ्य और सामंजस्य को आकर्षित करता है।</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript for Language Toggle -->
    <script>
        function toggleLanguage(lang) {
            document.querySelectorAll('[data-en][data-hi]').forEach(element => {
                element.textContent = lang === 'en' ? element.getAttribute('data-en') : element.getAttribute('data-hi');
            });
        }
        // Set default language to English
        document.addEventListener('DOMContentLoaded', () => {
            toggleLanguage('en');
        });
    </script>
    


<?php include("include/footer.php"); ?>