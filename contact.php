<?php include("include/header.php"); ?>

<div class="abc">

    <style>
        /* Inline CSS for quick fixes; ideally move to style.css */
        .as_contact_box {
            margin-bottom: 20px;
            padding: 15px;
           
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .as_contact_img img {
            width: 245px;
            object-fit:cover;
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
      
        
        .as_contact_icon {
            margin-right: 10px;
            color: #FF9933;
        }
    </style>

    <!-- Breadcrumb Section -->
    <section class="as_breadcrum_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Contact Us" data-hi="हमसे संपर्क करें">Contact Us / हमसे संपर्क करें</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li style="color: white;" class="breadcrumb-item active" aria-current="page">Contact Us</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="as_contact_wrapper as_padderTop80 as_padderBottom80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Connect with Acharya Sri Shivshankar Mishra Ji" data-hi="आचार्य श्री शिवशंकर मिश्रा जी से संपर्क करें">Connect with Acharya Sri Shivshankar Mishra Ji / आचार्य श्री शिवशंकर मिश्रा जी से संपर्क करें</h1>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Reach out for personalized astrological consultations with 25+ years of Vedic and KP astrology expertise to address your career, relationships, or Vastu concerns." data-hi="करियर, रिश्तों या वास्तु संबंधी चिंताओं के लिए 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता के साथ वैयक्तिकृत ज्योतिषीय परामर्श के लिए संपर्क करें।">Reach out for personalized astrological consultations with 25+ years of Vedic and KP astrology expertise to address your career, relationships, or Vastu concerns. / करियर, रिश्तों या वास्तु संबंधी चिंताओं के लिए 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता के साथ वैयक्तिकृत ज्योतिषीय परामर्श के लिए संपर्क करें।</p>
                    <div class="as_language_toggle text-center mb-4">
                        <button type="button" onclick="toggleLanguage('en')" class="as_btn">English</button>
                        <button type="button" onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                    </div>
                </div>
            </div>
            <!-- Contact Form and Details -->
       <div class="row">
  <!-- Left Side : Contact Form -->
  <div class="col-lg-6 col-md-12">
    <div class="as_contact_box h-100 d-flex flex-column justify-content-center">
      <h3 class="as_subheading" data-en="Send Us a Message" data-hi="हमें एक संदेश भेजें">
        Send Us a Message / हमें एक संदेश भेजें
      </h3>
      <form action="submit_contact.html" method="post" class="flex-grow-1 d-flex flex-column">
        <div class="mb-3">
          <input type="text" name="name" placeholder="Your Name" class="as_input_feild form-control" required>
        </div>
        <div class="mb-3">
          <input type="email" name="email" placeholder="Your Email" class="as_input_feild form-control" required>
        </div>
        <div class="mb-3">
          <input type="tel" name="phone" placeholder="Your Phone Number" class="as_input_feild form-control" required>
        </div>
        <div class="mb-3">
          <select name="consultation_type" class="as_input_feild form-control" required>
            <option value="">Select Consultation Type</option>
            <option value="career">Career Guidance</option>
            <option value="relationships">Relationship Issues</option>
            <option value="vastu">Vastu Consultation</option>
            <option value="mangal_dosh">Mangal Dosh Remedies</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="mb-3">
          <textarea name="message" placeholder="Your Message" class="as_input_feild form-control" rows="5" required></textarea>
        </div>
        <div class="mt-auto">
          <button type="submit" class="as_btn">Submit / जमा करें</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Right Side : Contact Details + Map -->
  <div class="col-lg-6 col-md-12 d-flex flex-column">
    <!-- Contact Details -->
    <div class="as_contact_box mb-3">
      <h3 class="as_subheading" data-en="Contact Details" data-hi="संपर्क विवरण">
        Contact Details / संपर्क विवरण
      </h3>
      <ul class="list-unstyled as_font14">
        <li class="mb-3">
          <i class="bi bi-telephone as_contact_icon"></i>
          Phone: +91-9876543210
        </li>
        <li class="mb-3">
          <i class="bi bi-envelope as_contact_icon"></i>
          Email: contact@acharyashivshankar.com
        </li>
        <li class="mb-3">
          <i class="bi bi-whatsapp as_contact_icon"></i>
          WhatsApp: +91-9876543210
        </li>
        <li class="mb-3">
          <i class="bi bi-twitter-x as_contact_icon"></i>
          X: @AcharyaShivJi
        </li>
        <li class="mb-3">
          <i class="bi bi-instagram as_contact_icon"></i>
          Instagram: @acharyashivshankar
        </li>
      </ul>
    </div>

    <!-- Map -->
    <div class="rounded overflow-hidden shadow-sm flex-grow-1">
     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28464.57907430226!2d80.97549552477216!3d26.901197777786795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399959cdd215fcfb%3A0xdb3399df04aa91bd!2sManas%20Enclave%2C%20Indira%20Nagar!5e0!3m2!1sen!2sin!4v1758719030815!5m2!1sen!2sin"
      width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</div>



            <!-- FAQ Section -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h3>
                    <div class="accordion" id="contactFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="How can I book a consultation?" data-hi="मैं परामर्श कैसे बुक कर सकता हूँ?">How can I book a consultation? / मैं परामर्श कैसे बुक कर सकता हूँ?</button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1">
                                <div class="accordion-body" data-en="Fill out the contact form above, or reach out via phone, email, or WhatsApp to schedule a consultation." data-hi="ऊपर दिए गए संपर्क फॉर्म को भरें, या फोन, ईमेल या व्हाट्सएप के माध्यम से परामर्श शेड्यूल करने के लिए संपर्क करें।">Fill out the contact form above, or reach out via phone, email, or WhatsApp to schedule a consultation. / ऊपर दिए गए संपर्क फॉर्म को भरें, या फोन, ईमेल या व्हाट्सएप के माध्यम से परामर्श शेड्यूल करने के लिए संपर्क करें।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="What information do I need to provide for a consultation?" data-hi="परामर्श के लिए मुझे कौन सी जानकारी प्रदान करनी होगी?">What information do I need to provide for a consultation? / परामर्श के लिए मुझे कौन सी जानकारी प्रदान करनी होगी?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2">
                                <div class="accordion-body" data-en="Please provide your name, birth details (date, time, place), and specific concerns (e.g., career, relationships, Vastu)." data-hi="कृपया अपना नाम, जन्म विवरण (तारीख, समय, स्थान) और विशिष्ट चिंताएँ (जैसे, करियर, रिश्ते, वास्तु) प्रदान करें।">Please provide your name, birth details (date, time, place), and specific concerns (e.g., career, relationships, Vastu). / कृपया अपना नाम, जन्म विवरण (तारीख, समय, स्थान) और विशिष्ट चिंताएँ (जैसे, करियर, रिश्ते, वास्तु) प्रदान करें।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Are consultations available online?" data-hi="क्या परामर्श ऑनलाइन उपलब्ध हैं?">Are consultations available online? / क्या परामर्श ऑनलाइन उपलब्ध हैं?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3">
                                <div class="accordion-body" data-en="Yes, consultations are available via phone, WhatsApp, or video calls for your convenience." data-hi="हां, आपकी सुविधा के लिए फोन, व्हाट्सएप या वीडियो कॉल के माध्यम से परामर्श उपलब्ध हैं।">Yes, consultations are available via phone, WhatsApp, or video calls for your convenience. / हां, आपकी सुविधा के लिए फोन, व्हाट्सएप या वीडियो कॉल के माध्यम से परामर्श उपलब्ध हैं।</div>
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
    
    <!-- Bootstrap Icons for Contact Details -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<?php include("include/footer.php"); ?>




































