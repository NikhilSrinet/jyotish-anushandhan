<?php include("include/header.php"); ?>
<div class="abc">
   
       <section class="as_breadcrum_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>About Acharya Ji</h1> 

                        <ul class="breadcrumb"> 
                            <li><a href="index.php">Home</a></li>
                            <li>About Acharya Ji</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <style>



    /* About CSS Start */
    .as_about_wrapper {
        background-color: #f9f9f9;
        padding: 80px 0;
    }
    .as_bio_box, .as_why_choose, .as_mission_vision, .as_values, .as_success_stories {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border: 2px solid transparent;
        background-image: linear-gradient(white, white), linear-gradient(45deg, #FF9933, #2C3E50);
        background-origin: border-box;
        background-clip: padding-box, border-box;
        padding: 30px;
        margin-bottom: 30px;
    }
    .as_bio_box h2, .as_why_choose h2, .as_mission_vision h2, .as_values h2, .as_success_stories h2 {
        color: #FF9933;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }
    .as_bio_box h3, .as_why_choose h3, .as_mission_vision h3, .as_values h3, .as_success_stories h3 {
        color: #2C3E50;
        font-size: 1.3rem;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    .as_bio_box p, .as_why_choose p, .as_mission_vision p, .as_values p, .as_success_stories p {
        font-size: 1rem;
        color: #666;
        line-height: 1.5;
    }
    .as_bio_box ul, .as_why_choose ul, .as_values ul {
        list-style: none;
        padding: 0;
    }
    .as_bio_box ul li, .as_why_choose ul li, .as_values ul li {
        font-size: 1rem;
        color: #666;
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .as_bio_box ul li img, .as_why_choose ul li img, .as_values ul li img {
        width: 20px;
        height: 20px;
    }
    .as_why_choose ul li strong, .as_values ul li strong {
        color: #2C3E50;
    }
    .as_success_stories .story {
        border-left: 3px solid #FF9933;
        padding-left: 15px;
        margin-bottom: 20px;
    }
    .as_btn {
        background: linear-gradient(45deg, #FF9933, #2C3E50);
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        text-transform: uppercase;
        text-decoration: none;
        display: inline-block;
    }
    .as_btn:hover {
        background: linear-gradient(45deg, #2C3E50, #FF9933);
    }
    @media (max-width: 767px) {
        .as_bio_box, .as_why_choose, .as_mission_vision, .as_values, .as_success_stories {
            padding: 20px;
        }
        .as_bio_box h2, .as_why_choose h2, .as_mission_vision h2, .as_values h2, .as_success_stories h2 {
            font-size: 1.5rem;
        }
        .as_bio_box h3, .as_why_choose h3, .as_mission_vision h3, .as_values h3, .as_success_stories h3 {
            font-size: 1.2rem;
        }
        .as_bio_box p, .as_why_choose p, .as_mission_vision p, .as_values p, .as_success_stories p {
            font-size: 0.95rem;
        }
    }
    /* About CSS End */

    
</style>


<section class="as_about_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading" style="color: #FF9933;">About Acharya Sri Shiv Shankar Mishra Ji</h1>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom10">Discover the journey, expertise, and mission of Acharya Sri Shiv Shankar Mishra Ji, guiding thousands towards a brighter future.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="as_bio_box">
                    <h2>आचार्य – श्री शिवशंकर मिश्रा जी (Acharya Shri Shiv Shankar Mishra Ji)</h2>
                    <p>"25 वर्षों से सनातन धर्म की सेवा एवं मानव जीवन में शांति, समृद्धि और संतुलन का संचार"</p>
                    <p>आचार्य श्री शिवशंकर मिश्रा जी का नाम ज्योतिष, वास्तु, और धार्मिक परामर्श के क्षेत्र में अत्यंत सम्मान और विश्वास के साथ लिया जाता है। विगत 25 वर्षों से, उन्होंने लखनऊ एवं संपूर्ण उत्तर प्रदेश में हजारों लोगों के जीवन में सकारात्मक परिवर्तन लाने का कार्य किया है। उनका उद्देश्य सिर्फ भविष्यवाणी करना नहीं, बल्कि जीवन की दिशा और दशा को सही मार्ग पर ले जाना है।</p>
                    <h3>🕉 Early Life & Education / प्रारंभिक जीवन एवं शिक्षा</h3>
                    <p>Shiv Shankar Mishra Ji का जन्म एक धार्मिक एवं विद्वान ब्राह्मण परिवार में हुआ। बचपन से ही उन्हें ज्योतिष शास्त्र, वेद, पुराण, और मंत्र साधना में गहरी रुचि थी। उन्होंने अपनी शिक्षा पारंपरिक गुरुकुल प्रणाली और आधुनिक पद्धति, दोनों से प्राप्त की। Acharya Ji ने Vedic Astrology, KP Astrology, Gemstone Therapy, और Vastu Shastra में गहन अध्ययन किया। उनकी शिक्षा में वेदों के साथ-साथ ग्रहों की गति, नक्षत्रों का प्रभाव, और प्राचीन शास्त्रों की गूढ़ व्याख्या शामिल थी। उन्होंने बनारस और हरिद्वार के प्रसिद्ध गुरुकुलों में विद्वानों से ज्ञान अर्जित किया, जिसने उनकी ज्योतिषीय और आध्यात्मिक दृष्टि को और मजबूत किया।</p>
                    <h3>🌟 Journey & Contributions / यात्रा और योगदान</h3>
                    <p>आचार्य जी ने 1998 में ज्योतिष अनुसंधान केंद्र, लखनऊ की स्थापना की, जिसका उद्देश्य लोगों को वैदिक ज्योतिष और वास्तु शास्त्र के माध्यम से मार्गदर्शन प्रदान करना था। उन्होंने न केवल व्यक्तिगत परामर्श बल्कि सामुदायिक सेवा के लिए भी कई पहल कीं, जैसे कि मुफ्त ज्योतिष शिविर, धार्मिक कार्यशालाएँ, और सनातन धर्म के प्रचार-प्रसार के लिए आयोजन। उनकी पुस्तकें और लेख, जो ज्योतिष और वास्तु पर आधारित हैं, विभिन्न पत्रिकाओं और ऑनलाइन मंचों पर प्रकाशित हो चुके हैं। इसके अतिरिक्त, उन्होंने कई युवा ज्योतिषियों को प्रशिक्षित किया, जो आज उनके मार्गदर्शन में इस प्राचीन विज्ञान को आगे बढ़ा रहे हैं।</p>
                    <h3>🔮 Expertise & Specialization / विशेषज्ञता एवं विशेष कार्यक्षेत्र</h3>
                    <ul>
                        <li><img src="assets/images/aaj ka rashifal.webp" alt="Service">आज का राशिफल – Accurate daily horoscope based on planetary positions, analyzing the impact of celestial bodies like Sun, Moon, and Jupiter.</li>
                        <li><img src="assets/images/ashutosh.webp" alt="Service">आशुतोष दोष एवं उपाय – Removal of Ashutosh Dosha for peace of mind, using mantra recitation and spiritual remedies.</li>
                        <li><img src="assets/images/Manglik Dosha remedies.jpg" alt="Service">मंगल दोष एवं उपाय – Manglik Dosha remedies for marriage harmony, including specific pujas and gemstone recommendations like coral.</li>
                        <li><img src="assets/images/Selection of auspicious gemstones.webp" alt="Service">रत्न ज्योतिष समाधान – Selection of auspicious gemstones (e.g., ruby for success, emerald for health) for success & health, based on Vedic principles.</li>
                        <li><img src="assets/images/energy balance.webp" alt="Service">वास्तु परामर्श – Energy balancing for home and workplace, ensuring proper directional alignment and elemental harmony.</li>
                        <li><img src="assets/images/career.jpg" alt="Service">नौकरी एवं व्यापार समाधान – Career guidance & business prosperity tips, tailored to individual kundli and planetary transits.</li>
                    </ul>
                    <h3>🌍 Community Service / सामुदायिक सेवा</h3>
                    <p>आचार्य जी ने समाज के लिए कई निःशुल्क पहल शुरू की हैं, जिनमें वार्षिक ज्योतिष शिविर, मंदिरों में धार्मिक अनुष्ठान, और गरीब परिवारों के लिए वास्तु परामर्श शामिल हैं। उन्होंने लखनऊ में कई सामाजिक संगठनों के साथ मिलकर शिक्षा और स्वास्थ्य के लिए दान कार्य किए। उनकी ये पहल सनातन धर्म के प्रति उनकी गहरी निष्ठा और मानव कल्याण के प्रति समर्पण को दर्शाती हैं।</p>
                    <h3>🌟 Approach & Philosophy / दृष्टिकोण एवं दर्शन</h3>
                    <p>Acharya Ji मानते हैं कि ज्योतिष एक विज्ञान और आध्यात्मिक साधना का संगम है। उनका कहना है – <em>"ज्योतिष केवल भविष्य बताने का साधन नहीं, बल्कि यह जीवन की चुनौतियों का समाधान और दिशा देने का विज्ञान है।"</em> वे अपनी हर परामर्श में शास्त्रों के सिद्धांत, वैज्ञानिक विश्लेषण, और व्यक्तिगत अनुभव को मिलाकर, सटीक और व्यावहारिक समाधान प्रदान करते हैं। उनकी परामर्श प्रक्रिया में प्रत्येक व्यक्ति की कुंडली का गहन विश्लेषण, ग्रहों की स्थिति, और जीवन की परिस्थितियों का समग्र अध्ययन शामिल होता है।</p>
                    <h3>🏆 Recognition & Trust / सम्मान एवं विश्वास</h3>
                    <p>पिछले 25 वर्षों में, हजारों लोगों ने Acharya Ji की सलाह से जीवन में खुशहाली, आर्थिक उन्नति, विवाह योग, मानसिक शांति, और पारिवारिक सामंजस्य प्राप्त किया है। उनके क्लाइंट्स में व्यवसायी, नौकरीपेशा लोग, विद्यार्थी, राजनेता, फिल्म इंडस्ट्री, और विदेशों में बसे भारतीय शामिल हैं। उनकी सटीक भविष्यवाणियों और प्रभावी उपायों ने उन्हें उत्तर प्रदेश में एक विश्वसनीय नाम बनाया है।</p>
                    <h3>💬 Client Success Stories / ग्राहक सफलता की कहानियाँ</h3>
                    <div class="story">
                        <p><strong>Resolved Marriage Delays:</strong> A young professional from Delhi, struggling with repeated marriage proposal rejections, consulted Acharya Ji. Through detailed Manglik Dosha analysis and recommended remedies (coral gemstone and Hanuman Chalisa recitation), they found a compatible partner within six months.</p>
                    </div>
                    <div class="story">
                        <p><strong>Business Growth:</strong> A Lucknow-based entrepreneur faced continuous financial losses. Acharya Ji’s Vastu consultation and gemstone recommendation (yellow sapphire) transformed their business, leading to a 40% revenue increase within a year.</p>
                    </div>
                    <div class="story">
                        <p><strong>Career Advancement:</strong> A government employee seeking promotion received Acharya Ji’s career guidance based on their kundli. Following specific rituals and wearing an emerald, they secured a senior position within months.</p>
                    </div>
                </div>
                <div class="as_mission_vision">
                    <h2>Our Mission & Vision / हमारा मिशन और विजन</h2>
                    <h3>Our Mission / हमारा मिशन</h3>
                    <p>At Jyotish Anusandhan Kendra, our mission is to empower lives through the ancient sciences of Vedic astrology and Vastu Shastra, rooted in the principles of Sanatan Dharma. We aim to provide practical and personalized solutions that bring peace, prosperity, and balance to individuals and families worldwide.</p>
                    <h3>Our Vision / हमारा विजन</h3>
                    <p>Our vision is to become a global leader in spiritual and astrological guidance, blending traditional wisdom with modern accessibility to foster a world where everyone can harness the power of the stars for a fulfilling life.</p>
                </div>
                <div class="as_values">
                    <h2>Our Values / हमारे मूल्य</h2>
                    <ul>
                        <li><img src="assets/images/integrity.jpg" alt="Check"><strong>Integrity / सत्यनिष्ठा:</strong> Providing honest, accurate, and transparent astrological predictions and remedies.</li>
                        <li><img src="assets/images/compassion.jfif" alt="Check"><strong>Compassion / करुणा:</strong> Offering empathetic guidance to understand and address each client’s unique challenges.</li>
                        <li><img src="assets/images/Excellence.webp" alt="Check"><strong>Excellence / उत्कृष्टता:</strong> Combining traditional Vedic knowledge with modern scientific analysis for superior outcomes.</li>
                    </ul>
                </div>
                <div class="as_why_choose">
                    <h2>Why Choose आचार्य – श्री शिवशंकर मिश्रा जी?</h2>
                    <p>“25 वर्षों का अनुभव – विश्वास, ज्ञान और सेवा का संगम”</p>
                    <p>जब जीवन में अनिश्चितता, तनाव, और समस्याओं का सामना होता है, तब हमें ऐसे मार्गदर्शक की आवश्यकता होती है जो न केवल हमारी परेशानियों को समझे, बल्कि उनके सही समाधान भी दे सके। आचार्य श्री शिवशंकर मिश्रा जी, ज्योतिष अनुसंधान केंद्र, लखनऊ के प्रमुख आचार्य, पिछले 25 वर्षों से ज्योतिष (Astrology) और वास्तु (Vastu) के माध्यम से हजारों लोगों के जीवन को सकारात्मक दिशा दे रहे हैं।</p>
                    <ul>
                        <li><img src="assets/images/25.svg" alt="Check"><strong>25+ Years of Experience / 25+ वर्षों का अनुभव:</strong> Acharya Ji brings deep expertise in astrology, Vastu, and religious rituals, helping countless individuals overcome life’s challenges.</li>
                        <li><img src="assets/images/Personalized Guidance.png" alt="Check"><strong>Personalized Guidance / व्यक्तिगत मार्गदर्शन:</strong> Customized consultations for career, marriage, health, and dosha remedies, tailored to individual kundli charts.</li>
                        <li><img src="assets/images/Vastu Adjustments.webp" alt="Check"><strong>Vastu Expertise / वास्तु विशेषज्ञता:</strong> Practical Vastu solutions to enhance business growth, family harmony, and mental peace.</li>
                        <li><img src="assets/images/Gemstone Remedies.svg" alt="Check"><strong>Gemstone Remedies / रत्न ज्योतिष:</strong> Authentic gemstone recommendations (e.g., ruby, emerald) for career growth, health, and financial stability.</li>
                        <li><img src="assets/images/Spiritual Healing & Sanatan Dharma Service.png" alt="Check"><strong>Spiritual Healing & Sanatan Dharma Service / आध्यात्मिक उपचार:</strong> Promoting faith and positivity through aarti, rituals, and spiritual practices.</li>
                        <li><img src="assets/images/Thousands of Happy Clients.png" alt="Check"><strong>Thousands of Happy Clients / हजारों संतुष्ट ग्राहक:</strong> Over 10,000 consultations with a 95% satisfaction rate, serving clients in India and abroad.</li>
                        <li><img src="assets/images/Easy Access & Modern Approach.png" alt="Check"><strong>Easy Access & Modern Approach / आसान पहुँच:</strong> Phone/WhatsApp consultations, online booking, and UPI/bank payments for convenience.</li>
                        <li><img src="assets/images/Client-Centric Approach.jpg" alt="Check"><strong>Client-Centric Approach / ग्राहक-केंद्रित दृष्टिकोण:</strong> Prioritizing individual needs with empathetic and tailored solutions.</li>
                        <li><img src="assets/images/Ethical Practices.png" alt="Check"><strong>Ethical Practices / नैतिक व्यवहार:</strong> Transparent consultations and genuine gemstone recommendations, ensuring trust.</li>
                        <li><img src="assets/images/Global Reach svg.jpg" alt="Check"><strong>Global Reach / वैश्विक पहुँच:</strong> Serving NRIs and international clients through virtual platforms, with multilingual support (Hindi, English).</li>
                    </ul>
                    <p>अगर आप जीवन की चुनौतियों से जूझ रहे हैं और सही मार्गदर्शन चाहते हैं, तो आचार्य श्री शिवशंकर मिश्रा जी से मिलें। उनका ज्ञान, अनुभव, और मानव कल्याण की भावना आपके जीवन में नई रोशनी और खुशियों का संचार करेगी।</p>
                    <div class="text-center as_padderTop20">
                        <a href="appointments.php" class="as_btn">Book Appointment Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <style>
    /* Blog CSS Start */
    .as_blog_wrapper {
        background-color: #f9f9f9;
        padding: 80px 0;
    }
    .as_blog_box {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border: 2px solid transparent;
        background-image: linear-gradient(white, white), linear-gradient(45deg, #FF9933, #2C3E50);
        background-origin: border-box;
        background-clip: padding-box, border-box;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 30px;
    }
    .as_blog_box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .as_blog_img img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }
    .as_blog_img .as_btn {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: #FF9933;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.9rem;
    }
    .as_blog_detail {
        padding: 15px;
    }
    .as_blog_detail ul {
        display: flex;
        gap: 15px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }
    .as_blog_detail ul li a {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.85rem;
        color: #666;
        text-decoration: none;
    }
    .as_blog_detail ul li a:hover {
        color: #FF9933;
    }
    .as_blog_detail ul li a img {
        width: 16px;
        height: 16px;
    }
    .as_subheading {
        font-size: 1.2rem;
        margin: 10px 0;
    }
    .as_subheading a {
        color: #2C3E50;
        text-decoration: none;
    }
    .as_subheading a:hover {
        color: #FF9933;
    }
    .as_blog_detail p {
        font-size: 1rem;
        color: #666;
        line-height: 1.5;
    }
    .as_btn.view-more {
        background: linear-gradient(45deg, #FF9933, #2C3E50);
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        text-transform: uppercase;
        text-decoration: none;
    }
    @media (max-width: 767px) {
        .as_blog_box {
            margin-bottom: 20px;
        }
        .as_blog_img img {
            height: 180px;
        }
        .as_subheading {
            font-size: 1.1rem;
        }
        .as_blog_detail p {
            font-size: 0.95rem;
        }
    }
    /* Blog CSS End */

   
    
</style>


<?php include("include/footer.php"); ?>