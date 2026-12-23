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
        .as_btn {
            background: #FF9933;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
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
                    <h1 class="as_heading as_heading_center" data-en="Gemstone Astrology" data-hi="रत्न ज्योतिष">Gemstone Astrology / रत्न ज्योतिष</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li style="color: white;" class="breadcrumb-item active" aria-current="page">Gemstone Astrology</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Gemstone Astrology Section -->
    <section class="as_gemstoneastrology_wrapper as_padderTop80 as_padderBottom80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Harness Planetary Energies with Gemstones" data-hi="रत्नों के साथ ग्रहीय ऊर्जा का उपयोग करें">Harness Planetary Energies with Gemstones / रत्नों के साथ ग्रहीय ऊर्जा का उपयोग करें</h1>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Discover the power of gemstone astrology with Acharya Sri Shivshankar Mishra Ji's expert guidance, leveraging 25+ years of Vedic and KP astrology to recommend personalized gemstones for prosperity and balance." data-hi="आचार्य श्री शिवशंकर मिश्रा जी के विशेषज्ञ मार्गदर्शन के साथ रत्न ज्योतिष की शक्ति का पता लगाएं, जो 25+ वर्षों की वैदिक और केपी ज्योतिष का उपयोग करके समृद्धि और संतुलन के लिए व्यक्तिगत रत्नों की सिफारिश करते हैं।">Discover the power of gemstone astrology with Acharya Sri Shivshankar Mishra Ji's expert guidance, leveraging 25+ years of Vedic and KP astrology to recommend personalized gemstones for prosperity and balance. / आचार्य श्री शिवशंकर मिश्रा जी के विशेषज्ञ मार्गदर्शन के साथ रत्न ज्योतिष की शक्ति का पता लगाएं, जो 25+ वर्षों की वैदिक और केपी ज्योतिष का उपयोग करके समृद्धि और संतुलन के लिए व्यक्तिगत रत्नों की सिफारिश करते हैं।</p>
                    <div class="as_language_toggle text-center mb-4">
                        <button type="button" onclick="toggleLanguage('en')" class="as_btn">English</button>
                        <button type="button" onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                    </div>
                </div>
            </div>
            <!-- Popular Gemstones -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="as_card">
                        <h3 class="as_subheading" data-en="Popular Gemstones" data-hi="लोकप्रिय रत्न">Popular Gemstones / लोकप्रिय रत्न</h3>
                        <div class="row as_customer_for">
                            <!-- Ruby -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Ruby (Manik).jfif" alt="Ruby Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Ruby (Manik)" data-hi="माणिक (रूबी)">Ruby (Manik) / माणिक (रूबी)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Sun Benefits: Leadership, confidence, health" data-hi="स्वामी ग्रह: सूर्य<br>लाभ: नेतृत्व, आत्मविश्वास, स्वास्थ्य">Ruling Planet: Sun<br>Benefits: Leadership, confidence, health / स्वामी ग्रह: सूर्य<br>लाभ: नेतृत्व, आत्मविश्वास, स्वास्थ्य</p>
                                    <a href="gemstone.html?gem=ruby" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Emerald -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Emerald (Panna).png" alt="Emerald Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Emerald (Panna)" data-hi="पन्ना (एमराल्ड)">Emerald (Panna) / पन्ना (एमराल्ड)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Mercury Benefits: Intelligence, communication, business success" data-hi="स्वामी ग्रह: बुध<br>लाभ: बुद्धिमत्ता, संचार, व्यावसायिक सफलता">Ruling Planet: Mercury<br>Benefits: Intelligence, communication, business success / स्वामी ग्रह: बुध<br>लाभ: बुद्धिमत्ता, संचार, व्यावसायिक सफलता</p>
                                    <a href="gemstone.html?gem=emerald" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Blue Sapphire -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Blue Sapphire (Neelam).webp" alt="Blue Sapphire Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Blue Sapphire (Neelam)" data-hi="नीलम (ब्लू सैफायर)">Blue Sapphire (Neelam) / नीलम (ब्लू सैफायर)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Saturn Benefits: Discipline, wealth, protection from evil" data-hi="स्वामी ग्रह: शनि<br>लाभ: अनुशासन, धन, बुराई से सुरक्षा">Ruling Planet: Saturn<br>Benefits: Discipline, wealth, protection from evil / स्वामी ग्रह: शनि<br>लाभ: अनुशासन, धन, बुराई से सुरक्षा</p>
                                    <a href="gemstone.html?gem=blue_sapphire" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Diamond -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Diamond (Heera).jpg" alt="Diamond Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Diamond (Heera)" data-hi="हीरा (डायमंड)">Diamond (Heera) / हीरा (डायमंड)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Venus Benefits: Love, luxury, creativity" data-hi="स्वामी ग्रह: शुक्र<br>लाभ: प्रेम, विलासिता, रचनात्मकता">Ruling Planet: Venus<br>Benefits: Love, luxury, creativity / स्वामी ग्रह: शुक्र<br>लाभ: प्रेम, विलासिता, रचनात्मकता</p>
                                    <a href="gemstone.html?gem=diamond" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Pearl -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Pearl (Moti).jfif" alt="Pearl Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Pearl (Moti)" data-hi="मोती (पर्ल)">Pearl (Moti) / मोती (पर्ल)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Moon Benefits: Emotional stability, intuition, family harmony" data-hi="स्वामी ग्रह: चंद्रमा<br>लाभ: भावनात्मक स्थिरता, अंतर्ज्ञान, पारिवारिक सामंजस्य">Ruling Planet: Moon<br>Benefits: Emotional stability, intuition, family harmony / स्वामी ग्रह: चंद्रमा<br>लाभ: भावनात्मक स्थिरता, अंतर्ज्ञान, पारिवारिक सामंजस्य</p>
                                    <a href="gemstone.html?gem=pearl" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
                                </div>
                            </div>
                            <!-- Yellow Sapphire -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Yellow Sapphire (Pukhraj).jfif" alt="Yellow Sapphire Gemstone Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Yellow Sapphire (Pukhraj)" data-hi="पुखराज (येलो सैफायर)">Yellow Sapphire (Pukhraj) / पुखराज (येलो सैफायर)</h4>
                                    <p class="as_font14" data-en="Ruling Planet: Jupiter Benefits: Wisdom, prosperity, spiritual growth" data-hi="स्वामी ग्रह: गुरु<br>लाभ: बुद्धिमत्ता, समृद्धि, आध्यात्मिक विकास">Ruling Planet: Jupiter<br>Benefits: Wisdom, prosperity, spiritual growth / स्वामी ग्रह: गुरु<br>लाभ: बुद्धिमत्ता, समृद्धि, आध्यात्मिक विकास</p>
                                    <a href="gemstone.html?gem=yellow_sapphire" class="as_link" data-en="Learn More" data-hi="अधिक जानें">Learn More / अधिक जानें</a>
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
                    <h3 class="as_heading as_heading_center" data-en="Subscribe for Gemstone Updates" data-hi="रत्न अपडेट के लिए सब्सक्राइब करें">Subscribe for Gemstone Updates / रत्न अपडेट के लिए सब्सक्राइब करें</h3>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Receive regular gemstone recommendations and astrology insights directly to your email." data-hi="नियमित रत्न सिफारिशें और ज्योतिष अंतर्दृष्टि सीधे अपने ईमेल पर प्राप्त करें।">Receive regular gemstone recommendations and astrology insights directly to your email. / नियमित रत्न सिफारिशें और ज्योतिष अंतर्दृष्टि सीधे अपने ईमेल पर प्राप्त करें।</p>
                    <div class="as_subscription_form">
                        <form action="submit_gemstone_subscription.html" method="post">
                            <div class="mb-3">
                                <input type="text" name="name" placeholder="Your Name" class="as_input_feild form-control" required aria-label="Your Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" placeholder="Your Email" class="as_input_feild form-control" required aria-label="Your Email">
                            </div>
                            <div class="mb-3">
                                <select name="preferred_gemstone" class="as_input_feild form-control" required aria-label="Preferred Gemstone">
                                    <option value="">Select Preferred Gemstone</option>
                                    <option value="ruby">Ruby</option>
                                    <option value="emerald">Emerald</option>
                                    <option value="blue_sapphire">Blue Sapphire</option>
                                    <option value="diamond">Diamond</option>
                                    <option value="pearl">Pearl</option>
                                    <option value="yellow_sapphire">Yellow Sapphire</option>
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
                                <p data-en="The Ruby recommendation boosted my confidence and career growth!" data-hi="माणिक की सिफारिश ने मेरे आत्मविश्वास और करियर विकास को बढ़ाया!">The Ruby recommendation boosted my confidence and career growth! / माणिक की सिफारिश ने मेरे आत्मविश्वास और करियर विकास को बढ़ाया!</p>
                                <h3>Sunita Rao - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Emerald helped improve my communication skills at work." data-hi="पन्ना ने मेरी कार्यस्थल पर संचार कौशल में सुधार किया।">Emerald helped improve my communication skills at work. / पन्ना ने मेरी कार्यस्थल पर संचार कौशल में सुधार किया।</p>
                                <h3>Karan Mehta - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Blue Sapphire brought stability and protection in my life." data-hi="नीलम ने मेरे जीवन में स्थिरता और सुरक्षा लाई।">Blue Sapphire brought stability and protection in my life. / नीलम ने मेरे जीवन में स्थिरता और सुरक्षा लाई।</p>
                                <h3>Meera Joshi - <span>Client</span></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FAQ Section -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h3>
                    <div class="accordion" id="gemstoneFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is Gemstone Astrology?" data-hi="रत्न ज्योतिष क्या है?">What is Gemstone Astrology? / रत्न ज्योतिष क्या है?</button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1">
                                <div class="accordion-body" data-en="Gemstone astrology involves using specific gemstones to harness planetary energies, balancing astrological influences to enhance life aspects like health, wealth, and relationships." data-hi="रत्न ज्योतिष में विशिष्ट रत्नों का उपयोग ग्रहीय ऊर्जाओं को संतुलित करने के लिए किया जाता है, जिससे स्वास्थ्य, धन और संबंधों जैसे जीवन के पहलुओं को बढ़ाया जाता है।">Gemstone astrology involves using specific gemstones to harness planetary energies, balancing astrological influences to enhance life aspects like health, wealth, and relationships. / रत्न ज्योतिष में विशिष्ट रत्नों का उपयोग ग्रहीय ऊर्जाओं को संतुलित करने के लिए किया जाता है, जिससे स्वास्थ्य, धन और संबंधों जैसे जीवन के पहलुओं को बढ़ाया जाता है।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="How are gemstones chosen?" data-hi="रत्न कैसे चुने जाते हैं?">How are gemstones chosen? / रत्न कैसे चुने जाते हैं?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2">
                                <div class="accordion-body" data-en="Gemstones are selected based on an individual's birth chart, planetary positions, and specific life goals, as advised by an experienced astrologer." data-hi="रत्न व्यक्तिगत जन्म कुंडली, ग्रहीय स्थिति और विशिष्ट जीवन लक्ष्यों के आधार पर चुने जाते हैं, जैसा कि एक अनुभवी ज्योतिषी द्वारा सलाह दी जाती है।">Gemstones are selected based on an individual's birth chart, planetary positions, and specific life goals, as advised by an experienced astrologer. / रत्न व्यक्तिगत जन्म कुंडली, ग्रहीय स्थिति और विशिष्ट जीवन लक्ष्यों के आधार पर चुने जाते हैं, जैसा कि एक अनुभवी ज्योतिषी द्वारा सलाह दी जाती है।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Can anyone wear gemstones?" data-hi="क्या कोई भी रत्न पहन सकता है?">Can anyone wear gemstones? / क्या कोई भी रत्न पहन सकता है?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3">
                                <div class="accordion-body" data-en="Gemstones should be worn only after consulting an astrologer, as incorrect gemstones may cause adverse effects based on planetary alignments." data-hi="रत्न केवल ज्योतिषी से परामर्श के बाद ही पहनने चाहिए, क्योंकि गलत रत्न ग्रहीय संरेखण के आधार पर प्रतिकूल प्रभाव डाल सकते हैं।">Gemstones should be worn only after consulting an astrologer, as incorrect gemstones may cause adverse effects based on planetary alignments. / रत्न केवल ज्योतिषी से परामर्श के बाद ही पहनने चाहिए, क्योंकि गलत रत्न ग्रहीय संरेखण के आधार पर प्रतिकूल प्रभाव डाल सकते हैं।</div>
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