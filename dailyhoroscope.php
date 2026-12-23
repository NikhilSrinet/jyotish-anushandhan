<?php include("include/header.php"); ?>
<div class="abc">
   
<!-- Breadcrumb Section -->
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center" style="color: #FF9933;" data-en="Daily Horoscope" data-hi="&#2342;&#2376;&#2344;&#2367;&#2325; &#2352;&#2366;&#2358;&#2367;&#2347;&#2354;">Daily Horoscope</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="dailyhoroscope.php">Daily Horoscope</a></li>
                  
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Daily Horoscope Section -->
<section class="as_page_wrapper as_dailyhoroscope_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center " data-en="Your Daily Horoscope" data-hi="आपका दैनिक राशिफल">Your Daily Horoscope / आपका दैनिक राशिफल</h1>
                <span aria-label="Decorative underline for section header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom20" data-en="Discover your daily horoscope crafted by Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic and KP astrology expertise to guide you through today’s opportunities and challenges." data-hi="आचार्य श्री शिवशंकर मिश्रा जी द्वारा तैयार किए गए दैनिक राशिफल को जानें, जो 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता का उपयोग करके आपको आज के अवसरों और चुनौतियों के माध्यम से मार्गदर्शन देता है।">Discover your daily horoscope crafted by Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic and KP astrology expertise to guide you through today’s opportunities and challenges. / आचार्य श्री शिवशंकर मिश्रा जी द्वारा तैयार किए गए दैनिक राशिफल को जानें, जो 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता का उपयोग करके आपको आज के अवसरों और चुनौतियों के माध्यम से मार्गदर्शन देता है।</p>
                <div class="as_language_toggle text-center mb-4">
                    <button onclick="toggleLanguage('en')" class="as_btn">English</button>
                    <button onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                </div>
            </div>
        </div>
        <!-- Zodiac Signs -->
        <div class="row">
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-1" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h1.svg" alt="Aries">
                                </span>
                                <div>
                                    <h5>मेष / Aries</h5>
                                  
                                    <p class="as_font14">Energetic and bold, Aries leads with courage. Embrace leadership roles, but practice patience to avoid impulsiveness. Channel energy into creative pursuits for success.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-2" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h2.svg" alt="Taurus">
                                </span>
                                <div>
                                    <h5>वृषभ / Taurus</h5>
                                    
                                    <p class="as_font14">Grounded and reliable, Taurus thrives in stability. Focus on long-term goals and avoid stubbornness. Financial planning and self-care enhance your strength.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-3" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h3.svg" alt="Gemini">
                                </span>
                                <div>
                                    <h5>मिथुन / Gemini</h5>
                                   
                                    <p class="as_font14">Curious and adaptable, Gemini excels in communication. Stay focused to avoid distractions. Networking and learning new skills will boost your versatility.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-4" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h4.svg" alt="Cancer">
                                </span>
                                <div>
                                    <h5>कर्क / Cancer</h5>
                                   
                                    <p class="as_font14">Nurturing and intuitive, Cancer values emotional security. Set boundaries to avoid overgiving. Home-based projects and self-reflection foster inner peace.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-5" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h5.svg" alt="Leo">
                                </span>
                                <div>
                                    <h5>सिंह / Leo</h5>
                                   
                                    <p class="as_font14">Charismatic and confident, Leo shines in the spotlight. Lead with humility to inspire others. Creative expression and teamwork amplify your influence.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-6" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h6.svg" alt="Virgo">
                                </span>
                                <div>
                                    <h5>कन्या / Virgo</h5>
                                    
                                    <p class="as_font14">Analytical and diligent, Virgo excels in precision. Avoid perfectionism and delegate tasks. Organizing and planning will pave the way for success.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-7" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h7.svg" alt="Libra">
                                </span>
                                <div>
                                    <h5>तुला / Libra</h5>
                                    
                                    <p class="as_font14">Diplomatic and charming, Libra seeks balance. Prioritize fairness but avoid indecision. Relationships and artistic pursuits bring harmony.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-8" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h8.svg" alt="Scorpio">
                                </span>
                                <div>
                                    <h5>वृश्चिक / Scorpio</h5>
                                   
                                    <p class="as_font14">Passionate and resourceful, Scorpio thrives in transformation. Embrace change but avoid secrecy. Deep connections and focus drive success.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-9" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h9.svg" alt="Sagittarius">
                                </span>
                                <div>
                                    <h5>धनु / Sagittarius</h5>
                                    
                                    <p class="as_font14">Adventurous and optimistic, Sagittarius loves freedom. Stay grounded to achieve goals. Travel and learning expand your horizons.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-10" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h10.svg" alt="Capricorn">
                                </span>
                                <div>
                                    <h5>मकर / Capricorn</h5>
                                   
                                    <p class="as_font14">Ambitious and disciplined, Capricorn builds success steadily. Balance work with rest. Long-term planning and persistence lead to rewards.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-11" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h11.svg" alt="Aquarius">
                                </span>
                                <div>
                                    <h5>कुम्भ / Aquarius</h5>
                                    
                                    <p class="as_font14">Innovative and independent, Aquarius drives change. Collaborate to amplify impact. Embrace creativity and avoid detachment for growth.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-4 col-xs-6">
                        <div id="sign-12" class="as_sign_box text-center">
                            <a href="appointments.php">
                                <span class="as_sign">
                                    <img src="assets/images/svg/horoscope/h12.svg" alt="Pisces">
                                </span>
                                <div>
                                    <h5>मीन / Pisces</h5>
                                   
                                    <p class="as_font14">Compassionate and dreamy, Pisces excels in creativity. Set boundaries to stay grounded. Artistic pursuits and empathy lead to fulfillment.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 text-center mt-4">
                    <h3 style="color: #FF9933; text-align: center;">सारांश / Summary</h3>
                    <p class="as_font14">Understanding your zodiac sign’s strengths helps you navigate life’s challenges with confidence and clarity.</p>
                    <ul  style="text-align: center;" class="list-unstyled text-start ps-4">
                        <li style="text-align: center;" class="as_font14 mb-2">• Fire signs (मेष, सिंह, धनु / Aries, Leo, Sagittarius): Lead with passion but balance with patience to achieve goals.</li>
                        <li style="text-align: center;" class="as_font14 mb-2">• Earth signs (वृषभ, कन्या, मकर / Taurus, Virgo, Capricorn): Stay grounded and plan strategically for long-term success.</li>
                        <li style="text-align: center;" class="as_font14 mb-2">• Air signs (मिथुन, तुला, कुम्भ / Gemini, Libra, Aquarius): Leverage communication and adaptability to foster connections.</li>
                        <li style="text-align: center;" class="as_font14 mb-2">• Water signs (कर्क, वृश्चिक, मीन / Cancer, Scorpio, Pisces): Embrace intuition but maintain boundaries for emotional balance.</li>
                    </ul>
                </div>
        <!-- Sample Horoscope Previews -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <div class="as_card">
                    <h3 class="as_subheading " data-en="Today’s Horoscope Previews (September 23, 2025)" data-hi="आज का राशिफल पूर्वावलोकन (23 सितंबर, 2025)">Today’s Horoscope Previews (September 23, 2025) / आज का राशिफल पूर्वावलोकन (23 सितंबर, 2025)</h3>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h4 data-en="Aries" data-hi="मेष">Aries / मेष</h4>
                            <p class="as_font14" data-en="Mars energizes your career sector, urging bold actions. Chant 'Om Mangalaya Namah' 11 times for clarity and wear red to enhance confidence." data-hi="मंगल आपके करियर क्षेत्र को ऊर्जा देता है, साहसिक कदमों के लिए प्रेरित करता है। स्पष्टता के लिए 'ॐ मंगलाय नमः' 11 बार जपें और आत्मविश्वास बढ़ाने के लिए लाल रंग पहनें।">Mars energizes your career sector, urging bold actions. Chant 'Om Mangalaya Namah' 11 times for clarity and wear red to enhance confidence. / मंगल आपके करियर क्षेत्र को ऊर्जा देता है, साहसिक कदमों के लिए प्रेरित करता है। स्पष्टता के लिए 'ॐ मंगलाय नमः' 11 बार जपें और आत्मविश्वास बढ़ाने के लिए लाल रंग पहनें।</p>
                            <a href="#" class="as_link">Read Full Horoscope</a>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h4 data-en="Libra" data-hi="तुला">Libra / तुला</h4>
                            <p class="as_font14" data-en="The Moon in Libra fosters harmony in relationships. Offer water to Lord Shiva for emotional balance and avoid conflicts today." data-hi="तुला राशि में चंद्रमा रिश्तों में सामंजस्य को बढ़ावा देता है। भावनात्मक संतुलन के लिए भगवान शिव को जल अर्पित करें और आज विवादों से बचें।">The Moon in Libra fosters harmony in relationships. Offer water to Lord Shiva for emotional balance and avoid conflicts today. / तुला राशि में चंद्रमा रिश्तों में सामंजस्य को बढ़ावा देता है। भावनात्मक संतुलन के लिए भगवान शिव को जल अर्पित करें और आज विवादों से बचें।</p>
                            <a href="#" class="as_link">Read Full Horoscope</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Planetary Influences -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <div class="as_card">
                    <h3 class="as_subheading " data-en="Planetary Influences for September 23, 2025" data-hi="23 सितंबर, 2025 के लिए ग्रहीय प्रभाव">Planetary Influences for September 23, 2025 / 23 सितंबर, 2025 के लिए ग्रहीय प्रभाव</h3>
                    <ul class="as_font14">
                        <li data-en="Sun in Virgo: Promotes precision and discipline in daily tasks." data-hi="सूर्य कन्या राशि में: दैनिक कार्यों में सटीकता और अनुशासन को बढ़ावा देता है।">Sun in Virgo: Promotes precision and discipline in daily tasks. / सूर्य कन्या राशि में: दैनिक कार्यों में सटीकता और अनुशासन को बढ़ावा देता है।</li>
                        <li data-en="Moon in Libra: Enhances balance and harmony in relationships." data-hi="चंद्रमा तुला राशि में: रिश्तों में संतुलन और सामंजस्य को बढ़ाता है।">Moon in Libra: Enhances balance and harmony in relationships. / चंद्रमा तुला राशि में: रिश्तों में संतुलन और सामंजस्य को बढ़ाता है।</li>
                        <li data-en="Mars in Gemini: Boosts communication and quick decision-making." data-hi="मंगल मिथुन राशि में: संचार और त्वरित निर्णय लेने को बढ़ावा देता है।">Mars in Gemini: Boosts communication and quick decision-making. / मंगल मिथुन राशि में: संचार और त्वरित निर्णय लेने को बढ़ावा देता है।</li>
                        <li data-en="Mercury in Libra: Encourages diplomatic conversations." data-hi="बुध तुला राशि में: कूटनीतिक बातचीत को प्रोत्साहित करता है।">Mercury in Libra: Encourages diplomatic conversations. / बुध तुला राशि में: कूटनीतिक बातचीत को प्रोत्साहित करता है।</li>
                    </ul>
                    <a href="#" class="as_link">Explore More Planetary Insights</a>
                </div>
            </div>
        </div>
        <!-- Zodiac Chart (Placeholder Image) -->
        <div class="row as_padderTop40">
            <div class="col-lg-12 text-center">
                <div class="as_card">
                    <h3 class="as_subheading " data-en="Zodiac Chart" data-hi="राशि चक्र">Zodiac Chart / राशि चक्र</h3>
                    <img src="assets/images/Zodiac Chart.png" alt="Zodiac Chart Illustration" class="as_page_img">
                    <p class="as_font14" data-en="Visualize the zodiac signs and their planetary rulers with this chart." data-hi="इस चक्र के साथ राशि चिन्हों और उनके ग्रहीय स्वामियों को देखें।">Visualize the zodiac signs and their planetary rulers with this chart. / इस चक्र के साथ राशि चिन्हों और उनके ग्रहीय स्वामियों को देखें।</p>
                </div>
            </div>
        </div>
        <!-- Testimonials -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <h3 class="as_heading text-center " data-en="Client Testimonials" data-hi="ग्राहक प्रशंसापत्र">Client Testimonials / ग्राहक प्रशंसापत्र</h3>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="as_testimonial_box">
                            <p data-en="Acharya Ji’s horoscopes guide my daily decisions with remarkable accuracy!" data-hi="आचार्य जी के राशिफल मेरे दैनिक निर्णयों को उल्लेखनीय सटीकता के साथ मार्गदर्शन करते हैं!">Acharya Ji’s horoscopes guide my daily decisions with remarkable accuracy! / आचार्य जी के राशिफल मेरे दैनिक निर्णयों को उल्लेखनीय सटीकता के साथ मार्गदर्शन करते हैं!</p>
                            <p>- Anita Sharma</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="as_testimonial_box">
                            <p data-en="The daily insights helped me navigate a tough career phase." data-hi="दैनिक अंतर्दृष्टि ने मुझे करियर के कठिन चरण में नेविगेट करने में मदद की।">The daily insights helped me navigate a tough career phase. / दैनिक अंतर्दृष्टि ने मुझे करियर के कठिन चरण में नेविगेट करने में मदद की।</p>
                            <p>- Rahul Verma</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="as_testimonial_box">
                            <p data-en="Subscribing to daily updates keeps me prepared and confident!" data-hi="दैनिक अपडेट की सदस्यता मुझे तैयार और आत्मविश्वास से भरा रखती है!">Subscribing to daily updates keeps me prepared and confident! / दैनिक अपडेट की सदस्यता मुझे तैयार और आत्मविश्वास से भरा रखती है!</p>
                            <p>- Priya Singh</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Subscription Form -->
        <div class="row as_padderTop40">
            <div class="col-lg-12 text-center">
                <h2 class="as_heading " data-en="Subscribe for Daily Updates" data-hi="दैनिक अपडेट के लिए सब्सक्राइब करें">Subscribe for Daily Updates / दैनिक अपडेट के लिए सब्सक्राइब करें</h2>
                <p class="as_font14" data-en="Receive personalized daily horoscope updates directly to your email." data-hi="अपने ईमेल पर व्यक्तिगत दैनिक राशिफल अपडेट प्राप्त करें।">Receive personalized daily horoscope updates directly to your email. / अपने ईमेल पर व्यक्तिगत दैनिक राशिफल अपडेट प्राप्त करें।</p>
                <div class="as_subscription_form">
                    <form action="submit_subscription.html" method="post">
                        <input type="text" name="name" placeholder="Your Name" class="as_input_feild" required>
                        <input type="email" name="email" placeholder="Your Email" class="as_input_feild" required>
                        <select name="zodiac_sign" class="as_input_feild" required>
                            <option value="">Select Zodiac Sign</option>
                            <option value="aries">Aries / मेष</option>
                            <option value="taurus">Taurus / वृषभ</option>
                            <option value="gemini">Gemini / मिथुन</option>
                            <option value="cancer">Cancer / कर्क</option>
                            <option value="leo">Leo / सिंह</option>
                            <option value="virgo">Virgo / कन्या</option>
                            <option value="libra">Libra / तुला</option>
                            <option value="scorpio">Scorpio / वृश्चिक</option>
                            <option value="sagittarius">Sagittarius / धनु</option>
                            <option value="capricorn">Capricorn / मकर</option>
                            <option value="aquarius">Aquarius / कुंभ</option>
                            <option value="pisces">Pisces / मीन</option>
                        </select>
                        <button type="submit" class="as_btn">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- FAQ Section -->
        <div class="row as_padderTop40">
            <div class="col-lg-12">
                <h2 class="as_heading text-cente " data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h2>
                <div class="accordion" id="dailyhoroscopeFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="How accurate are daily horoscopes?" data-hi="दैनिक राशिफल कितने सटीक हैं?">
                                How accurate are daily horoscopes? / दैनिक राशिफल कितने सटीक हैं?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#dailyhoroscopeFAQ">
                            <div class="accordion-body" data-en="Acharya Ji’s horoscopes are based on precise Vedic and KP astrology calculations, offering reliable guidance for daily decisions." data-hi="आचार्य जी के राशिफल वैदिक और केपी ज्योतिष की सटीक गणनाओं पर आधारित हैं, जो दैनिक निर्णयों के लिए विश्वसनीय मार्गदर्शन प्रदान करते हैं।">
                                Acharya Ji’s horoscopes are based on precise Vedic and KP astrology calculations, offering reliable guidance for daily decisions. / आचार्य जी के राशिफल वैदिक और केपी ज्योतिष की सटीक गणनाओं पर आधारित हैं, जो दैनिक निर्णयों के लिए विश्वसनीय मार्गदर्शन प्रदान करते हैं।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="Can I get a personalized horoscope?" data-hi="क्या मुझे व्यक्तिगत राशिफल मिल सकता है?">
                                Can I get a personalized horoscope? / क्या मुझे व्यक्तिगत राशिफल मिल सकता है?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#dailyhoroscopeFAQ">
                            <div class="accordion-body" data-en="Yes, Acharya Ji offers personalized consultations based on your birth chart for detailed insights. Contact us to schedule." data-hi="हाँ, आचार्य जी आपकी जन्म कुंडली के आधार पर व्यक्तिगत परामर्श प्रदान करते हैं। शेड्यूल करने के लिए हमसे संपर्क करें।">
                                Yes, Acharya Ji offers personalized consultations based on your birth chart for detailed insights. Contact us to schedule. / हाँ, आचार्य जी आपकी जन्म कुंडली के आधार पर व्यक्तिगत परामर्श प्रदान करते हैं। शेड्यूल करने के लिए हमसे संपर्क करें।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="How often are horoscopes updated?" data-hi="राशिफल कितनी बार अपडेट होते हैं?">
                                How often are horoscopes updated? / राशिफल कितनी बार अपडेट होते हैं?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#dailyhoroscopeFAQ">
                            <div class="accordion-body" data-en="Horoscopes are updated daily at midnight IST to reflect the latest planetary alignments, ensuring timely and relevant advice." data-hi="राशिफल नवीनतम ग्रहीय संरेखण को दर्शाने के लिए प्रतिदिन मध्यरात्रि IST पर अपडेट किए जाते हैं, जिससे समय पर और प्रासंगिक सलाह सुनिश्चित होती है।">
                                Horoscopes are updated daily at midnight IST to reflect the latest planetary alignments, ensuring timely and relevant advice. / राशिफल नवीनतम ग्रहीय संरेखण को दर्शाने के लिए प्रतिदिन मध्यरात्रि IST पर अपडेट किए जाते हैं, जिससे समय पर और प्रासंगिक सलाह सुनिश्चित होती है।
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4" data-en="What are the benefits of daily horoscopes?" data-hi="दैनिक राशिफल के क्या लाभ हैं?">
                                What are the benefits of daily horoscopes? / दैनिक राशिफल के क्या लाभ हैं?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#dailyhoroscopeFAQ">
                            <div class="accordion-body" data-en="Daily horoscopes provide insights into opportunities, challenges, and remedies, helping you make informed decisions and align with cosmic energies." data-hi="दैनिक राशिफल अवसरों, चुनौतियों और उपायों की अंतर्दृष्टि प्रदान करते हैं, जिससे आप सूचित निर्णय ले सकते हैं और ब्रह्मांडीय ऊर्जा के साथ संरेखित हो सकते हैं।">
                                Daily horoscopes provide insights into opportunities, challenges, and remedies, helping you make informed decisions and align with cosmic energies. / दैनिक राशिफल अवसरों, चुनौतियों और उपायों की अंतर्दृष्टि प्रदान करते हैं, जिससे आप सूचित निर्णय ले सकते हैं और ब्रह्मांडीय ऊर्जा के साथ संरेखित हो सकते हैं।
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
    function toggleLanguage(lang) {
        document.querySelectorAll('[data-en][data-hi]').forEach(element => {
            element.textContent = element.getAttribute(`data-${lang}`);
        });
    }
</script>



<style>


/* General Section CSS */

.as_card {
    background: #fff;
    border: 2px solid #FF9933; /* Saffron border */
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.as_card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(255,153,51,0.3);
}
.as_icon svg {
    fill: #FF9933;
    stroke: #2C3E50;
    stroke-width: 1;
    margin-bottom: 15px;
}
.as_subheading {
    font-size: 1.3rem;
    font-weight: 700;
    color: #fd7e14;
    margin-bottom: 10px;
}
.as_font14 {
    font-size: 14px;
    line-height: 1.7;
    color: #2C3E50;
}
.as_page_img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.as_link {
    display: inline-block;
    margin-top: 12px;
    font-size: 14px;
    color: #FF9933;
    text-decoration: none;
    font-family: 'Roboto', sans-serif;
}
.as_link:hover {
    color: #e6892e;
    text-decoration: underline;
}
.as_language_toggle .as_btn {
    font-family: 'Roboto', sans-serif;
    background: #fd7e14;
    color: #fff;
    padding: 8px 20px;
    border-radius: 25px;
    margin: 0 10px;
    transition: background 0.3s ease;
}
.as_language_toggle .as_btn:hover {
    background: #FF9933;
}
.as_subscription_form {
    max-width: 500px;
    margin: 0 auto;
}
.as_input_feild {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-family: 'Roboto', sans-serif;
}
.as_btn {
    font-family: 'Roboto', sans-serif;
    background: #FF9933;
    color: #fff;
    padding: 12px 25px;
    border-radius: 25px;
    cursor: pointer;
    transition: background 0.3s ease;
}
.as_btn:hover {
    background: #e6892e;
}
.accordion-button {
    font-family: 'Roboto', sans-serif;
    background: #fff;
    color: #2C3E50;
    font-size: 1.1rem;
    border-radius: 8px;
}
.accordion-button:not(.collapsed) {
    background: #FF9933;
    color: #fff;
}
.accordion-body {
    background: #f9f9f9;
    font-size: 14px;
    line-height: 1.7;
    border-radius: 8px;
}
.as_customer_box {
    background: #fff;
    border: 2px solid #FF9933;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.as_customer_box p {
    font-style: italic;
    margin: 0;
}
.as_customer_box h3 {
    font-size: 1.1rem;
    color: #2C3E50;
    margin-top: 10px;
}
.as_customer_box h3 span {
    font-size: 0.9rem;
    color: #FF9933;
}
.as_customer_for {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    flex-wrap: nowrap;
    gap: 20px;
    padding: 0;
}
@media (max-width: 767px) {
    .as_dailyhoroscope_wrapper {
        padding: 40px 0;
    }
    .as_heading_center {
        font-size: 1.6rem;
    }
    .as_subheading {
        font-size: 1.2rem;
    }
    .as_subscription_form {
        padding: 0 15px;
    }
    .as_customer_for {
        overflow-x: auto;
        flex-wrap: nowrap;
    }
    .as_customer_box {
        min-width: 200px;
    }
}
</style>




<?php include("include/footer.php"); ?>