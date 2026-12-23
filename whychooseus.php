<?php include("include/header.php"); ?>
<div class="abc">
   
   
       <section class="as_breadcrum_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Why Choose Us?</h1> 

                        <ul class="breadcrumb"> 
                            <li><a href="#">Home</a></li>
                             <li>Our Specialities</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
<style>
    /* Why Choose Us CSS Start */
    .as_why_choose_wrapper {
        background-color: #f9f9f9;
        padding: 80px 0;
    }
    .as_why_choose, .as_success_stories {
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
    .as_why_choose h2, .as_success_stories h2 {
        color: #FF9933;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }
    .as_why_choose h3, .as_success_stories h3 {
        color: #2C3E50;
        font-size: 1.3rem;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    .as_why_choose p, .as_success_stories p {
        font-size: 1rem;
        color: #666;
        line-height: 1.5;
    }
    .as_why_choose ul {
        list-style: none;
        padding: 0;
    }
    .as_why_choose ul li {
        font-size: 1rem;
        color: #666;
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .as_why_choose ul li img {
        width: 20px;
        height: 20px;
    }
    .as_why_choose ul li strong {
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
        .as_why_choose, .as_success_stories {
            padding: 20px;
        }
        .as_why_choose h2, .as_success_stories h2 {
            font-size: 1.5rem;
        }
        .as_why_choose h3, .as_success_stories h3 {
            font-size: 1.2rem;
        }
        .as_why_choose p, .as_success_stories p {
            font-size: 0.95rem;
        }
    }
    /* Why Choose Us CSS End */

</style>



<section class="as_why_choose_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading" style="color: #FF9933;">Why Choose Acharya Sri Shiv Shankar Mishra Ji?</h1>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                        <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom10">Discover why thousands trust Acharya Sri Shiv Shankar Mishra Ji for astrology and Vastu guidance.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="as_why_choose">
                    <h2>Why Choose Us? / हमें क्यों चुनें?</h2>
                    <p>“25 वर्षों का अनुभव – विश्वास, ज्ञान और सेवा का संगम”</p>
                    <p>At Jyotish Anusandhan Kendra, led by Acharya Sri Shiv Shankar Mishra Ji, we combine 25+ years of expertise in Vedic astrology and Vastu Shastra with a commitment to transforming lives. Whether you’re facing challenges in career, relationships, health, or finances, our personalized and ethical approach ensures you receive practical solutions rooted in ancient wisdom and modern accessibility.</p>
                    <h3>Our Unique Strengths / हमारी विशेषताएँ</h3>
                    <ul>
                        <li><img src="assets/images/25.svg" alt="Check"><strong>25+ Years of Experience / 25+ वर्षों का अनुभव:</strong> Acharya Ji’s deep knowledge in Vedic and KP Astrology, Vastu, and spiritual rituals has guided thousands through life’s challenges.</li>
                        <li><img src="assets/images/Personalized Guidance.png" alt="Check"><strong>Personalized Guidance / व्यक्तिगत मार्गदर्शन:</strong> Tailored consultations based on your unique kundli, addressing career, marriage, health, and dosha remedies with precision.</li>
                        <li><img src="assets/images/Vastu Expertise.png" alt="Check"><strong>Vastu Expertise / वास्तु विशेषज्ञता:</strong> Optimize your home or workplace energy with practical Vastu solutions for prosperity, harmony, and peace.</li>
                        <li><img src="assets/images/Gemstone Remedies.svg" alt="Check"><strong>Gemstone Remedies / रत्न ज्योतिष:</strong> Authentic gemstone recommendations (e.g., ruby for success, emerald for health) to enhance career, wealth, and well-being.</li>
                        <li><img src="assets/images/Spiritual Healing & Sanatan Dharma Service.png" alt="Check"><strong>Spiritual Healing & Sanatan Dharma / आध्यात्मिक उपचार:</strong> Strengthening faith through aarti, rituals, and spiritual practices rooted in Sanatan Dharma.</li>
                        <li><img src="assets/images/Thousands of Happy Clients.png" alt="Check"><strong>Thousands of Happy Clients / हजारों संतुष्ट ग्राहक:</strong> Over 10,000 consultations with a 95% satisfaction rate, serving clients in India and globally.</li>
                        <li><img src="assets/images/Easy Access & Modern Approach.png" alt="Check"><strong>Easy Access & Modern Approach / आसान पहुँच:</strong> Seamless phone/WhatsApp consultations, online booking, and UPI/bank payment options.</li>
                        <li><img src="assets/images/Client-Centric Approach.jpg" alt="Check"><strong>Client-Centric Approach / ग्राहक-केंद्रित दृष्टिकोण:</strong> Empathetic, individualized solutions designed to address your specific needs and goals.</li>
                        <li><img src="assets/images/Ethical Practices.png" alt="Check"><strong>Ethical Practices / नैतिक व्यवहार:</strong> Transparent consultations and genuine gemstone recommendations, building trust and reliability.</li>
                        <li><img src="assets/images/Global Reach svg.jpg" alt="Check"><strong>Global Reach / वैश्विक पहुँच:</strong> Multilingual support (Hindi, English) and virtual consultations for NRIs and international clients.</li>
                        <li><img src="assets/images/Proven Track Record.webp" alt="Check"><strong>Proven Track Record / सिद्ध परिणाम:</strong> Consistent success in resolving complex issues like Manglik Dosha, financial setbacks, and career stagnation.</li>
                        <li><img src="assets/images/Holistic Solutions.png" alt="Check"><strong>Holistic Solutions / समग्र समाधान:</strong> Combining astrology, Vastu, gemstones, and spiritual rituals for comprehensive life improvement.</li>
                        <li><img src="assets/images/community.svg" alt="Check"><strong>Community Trust / सामुदायिक विश्वास:</strong> Trusted by local communities in Lucknow and beyond through free astrology camps and charity initiatives.</li>
                        <li><img src="assets/images/Innovative Tools.png" alt="Check"><strong>Innovative Tools / नवाचार उपकरण:</strong> Offering online kundli analysis, daily horoscope updates, and digital consultation platforms for convenience.</li>
                    </ul>
                    <p>Choose Acharya Sri Shiv Shankar Mishra Ji for guidance that blends tradition, expertise, and compassion. Let us help you navigate life’s challenges with confidence and clarity.</p>
                    <div class="text-center as_padderTop20">
                        <a href="appointments.php" class="as_btn">Book Your Appointment Now</a>
                    </div>
                </div>
                <div class="as_success_stories">
                    <h2>Client Success Stories / ग्राहक सफलता की कहानियाँ</h2>
                    <p>Our clients’ transformations reflect the impact of Acharya Ji’s guidance. Here are a few examples of how we’ve helped individuals achieve peace, prosperity, and success.</p>
                    <div class="story">
                        <p><strong>Resolved Marriage Delays:</strong> A young professional from Delhi faced repeated rejections in marriage proposals due to Manglik Dosha. Acharya Ji’s analysis and remedies, including a coral gemstone and Hanuman Chalisa recitation, led to a successful match within six months.</p>
                    </div>
                    <div class="story">
                        <p><strong>Business Turnaround:</strong> A Lucknow-based entrepreneur struggling with financial losses received Vastu consultation and a yellow sapphire recommendation. Within a year, their business saw a 40% revenue increase.</p>
                    </div>
                    <div class="story">
                        <p><strong>Career Advancement:</strong> A government employee seeking promotion followed Acharya Ji’s kundli-based guidance, including specific rituals and an emerald gemstone. They secured a senior position within months.</p>
                    </div>
                    <p><strong>Our Impact:</strong> With over 10,000 consultations and a 95% satisfaction rate, Acharya Ji has empowered clients across India and abroad to overcome challenges and achieve their goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include("include/footer.php"); ?>