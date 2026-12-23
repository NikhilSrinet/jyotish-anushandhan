<?php include("include/header.php"); ?>
<div class="abc">
    <style>
        /* Inline CSS for quick fixes; ideally move to style.css */
        .as_appointment_box {
            margin-bottom: 20px;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
                    <h1 class="as_heading as_heading_center" data-en="Book Appointment" data-hi="नियुक्ति बुक करें">Book Appointment / नियुक्ति बुक करें</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Book Appointment</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Appointment Section -->
    <section class="as_appointment_wrapper as_padderTop80 as_padderBottom80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Schedule Your Astrological Consultation" data-hi="अपना ज्योतिषीय परामर्श शेड्यूल करें">Schedule Your Astrological Consultation / अपना ज्योतिषीय परामर्श शेड्यूल करें</h1>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Book a personalized appointment with Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic and KP astrology expertise to address your career, relationships, Vastu, or dosha concerns." data-hi="आचार्य श्री शिवशंकर मिश्रा जी के साथ वैयक्तिकृत नियुक्ति बुक करें, जो 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता का उपयोग करके आपके करियर, रिश्तों, वास्तु या दोष संबंधी चिंताओं को संबोधित करते हैं।">Book a personalized appointment with Acharya Sri Shivshankar Mishra Ji, leveraging 25+ years of Vedic and KP astrology expertise to address your career, relationships, Vastu, or dosha concerns. / आचार्य श्री शिवशंकर मिश्रा जी के साथ वैयक्तिकृत नियुक्ति बुक करें, जो 25+ वर्षों की वैदिक और केपी ज्योतिष विशेषज्ञता का उपयोग करके आपके करियर, रिश्तों, वास्तु या दोष संबंधी चिंताओं को संबोधित करते हैं।</p>
                    <div class="as_language_toggle text-center mb-4">
                        <button type="button" onclick="toggleLanguage('en')" class="as_btn">English</button>
                        <button type="button" onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                    </div>
                </div>
            </div>
            <!-- Appointment Form -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="as_appointment_box">
                        <h3 class="as_subheading text-center" data-en="Book Your Appointment" data-hi="अपनी नियुक्ति बुक करें">Book Your Appointment / अपनी नियुक्ति बुक करें</h3>
                        <form action="submit_appointment.html" method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="name" placeholder="Your Name" class="as_input_feild form-control" required aria-label="Your Name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" name="email" placeholder="Your Email" class="as_input_feild form-control" required aria-label="Your Email">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="tel" name="phone" placeholder="Your Phone Number" class="as_input_feild form-control" required aria-label="Your Phone Number">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="date" name="preferred_date" class="as_input_feild form-control" required aria-label="Preferred Date">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="time" name="preferred_time" class="as_input_feild form-control" required aria-label="Preferred Time">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select name="consultation_type" class="as_input_feild form-control" required aria-label="Consultation Type">
                                        <option value="">Select Consultation Type</option>
                                        <option value="career">Career Guidance</option>
                                        <option value="relationships">Relationship Issues</option>
                                        <option value="vastu">Vastu Consultation</option>
                                        <option value="mangal_dosh">Mangal Dosh Remedies</option>
                                        <option value="gemstone">Gemstone Astrology</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <textarea name="message" placeholder="Additional Details or Concerns" class="as_input_feild form-control" rows="4" aria-label="Additional Details or Concerns"></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="as_btn" data-en="Book Appointment" data-hi="नियुक्ति बुक करें">Book Appointment / नियुक्ति बुक करें</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- FAQ Section -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h3>
                    <div class="accordion" id="appointmentFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="How long does a consultation last?" data-hi="परामर्श कितना समय लेता है?">How long does a consultation last? / परामर्श कितना समय लेता है?</button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1">
                                <div class="accordion-body" data-en="Consultations typically last 45-60 minutes, depending on the complexity of your query." data-hi="परामर्श आमतौर पर 45-60 मिनट तक चलते हैं, आपके प्रश्न की जटिलता के आधार पर।">Consultations typically last 45-60 minutes, depending on the complexity of your query. / परामर्श आमतौर पर 45-60 मिनट तक चलते हैं, आपके प्रश्न की जटिलता के आधार पर।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="What should I prepare for the appointment?" data-hi="नियुक्ति के लिए मुझे क्या तैयार करना चाहिए?">What should I prepare for the appointment? / नियुक्ति के लिए मुझे क्या तैयार करना चाहिए?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2">
                                <div class="accordion-body" data-en="Have your birth details (date, time, place) ready, along with specific questions about career, relationships, or Vastu." data-hi="अपने जन्म विवरण (तारीख, समय, स्थान) तैयार रखें, साथ ही करियर, रिश्तों या वास्तु के बारे में विशिष्ट प्रश्न।">Have your birth details (date, time, place) ready, along with specific questions about career, relationships, or Vastu. / अपने जन्म विवरण (तारीख, समय, स्थान) तैयार रखें, साथ ही करियर, रिश्तों या वास्तु के बारे में विशिष्ट प्रश्न।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Are appointments available online?" data-hi="क्या नियुक्तियाँ ऑनलाइन उपलब्ध हैं?">Are appointments available online? / क्या नियुक्तियाँ ऑनलाइन उपलब्ध हैं?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3">
                                <div class="accordion-body" data-en="Yes, appointments can be conducted via phone, WhatsApp, or video calls for your convenience." data-hi="हां, आपकी सुविधा के लिए नियुक्तियाँ फोन, व्हाट्सएप या वीडियो कॉल के माध्यम से की जा सकती हैं।">Yes, appointments can be conducted via phone, WhatsApp, or video calls for your convenience. / हां, आपकी सुविधा के लिए नियुक्तियाँ फोन, व्हाट्सएप या वीडियो कॉल के माध्यम से की जा सकती हैं।</div>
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
    


    <?php include("include/footer.php");    ?>