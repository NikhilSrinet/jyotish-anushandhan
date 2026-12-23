<?php include("include/header.php"); ?>
<div class="abc">

    <style>


        /* Inline CSS for quick fixes; ideally move to style.css */
        .as_youtube_embed {
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .as_youtube_embed iframe {
            border-radius: 8px;
        }
        .modal-body p {
            white-space: pre-line;
            font-size: 14px;
            line-height: 1.6;
        }
        .as_customer_box {
            margin-bottom: 20px;
        }
    </style>

    <!-- Breadcrumb Section -->
    <section class="as_breadcrum_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" style="color: white;" data-en="Aarti Collection" data-hi="आरती संग्रह">Aarti Collection / आरती संग्रह</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" style="color: white;" aria-current="page">Aarti Collection</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Aarti Collection Section -->
    <section class="as_aarticollection_wrapper as_padderTop80 as_padderBottom80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center" data-en="Connect with Divinity through Aartis" data-hi="आरतियों के माध्यम से दिव्यता से जुड़ें">Connect with Divinity through Aartis / आरतियों के माध्यम से दिव्यता से जुड़ें</h1>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Experience spiritual upliftment with our collection of sacred Aartis, curated by Acharya Sri Shivshankar Mishra Ji, to enhance your daily prayers." data-hi="आचार्य श्री शिवशंकर मिश्रा जी द्वारा संकलित पवित्र आरतियों के संग्रह के साथ आध्यात्मिक उत्थान का अनुभव करें, जो आपके दैनिक प्रार्थनाओं को बढ़ाता है।">Experience spiritual upliftment with our collection of sacred Aartis, curated by Acharya Sri Shivshankar Mishra Ji, to enhance your daily prayers. / आचार्य श्री शिवशंकर मिश्रा जी द्वारा संकलित पवित्र आरतियों के संग्रह के साथ आध्यात्मिक उत्थान का अनुभव करें, जो आपके दैनिक प्रार्थनाओं को बढ़ाता है।</p>
                    <div class="as_language_toggle text-center mb-4">
                        <button type="button" onclick="toggleLanguage('en')" class="as_btn">English</button>
                        <button type="button" onclick="toggleLanguage('hi')" class="as_btn">हिन्दी</button>
                    </div>
                </div>
            </div>
            <!-- Popular Aartis -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="as_card">
                        <h3 class="as_subheading" data-en="Popular Aartis" data-hi="लोकप्रिय आरतियाँ">Popular Aartis / लोकप्रिय आरतियाँ</h3>
                        <div class="row as_customer_for">
                            <!-- Ganesha Aarti -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/Ganesh Ji.jpg" alt="Lord Ganesha Aarti Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Jai Ganesh Ji Ki Aarti" data-hi="जय गणेश जी की आरती">Jai Ganesh Ji Ki Aarti / जय गणेश जी की आरती</h4>
                                    <p class="as_font14" data-en="Jai Ganesh, Jai Ganesh, Jai Ganesh Deva<br>Mata Jaki Parvati, Pita Mahadeva..." data-hi="जय गणेश, जय गणेश, जय गणेश देवा<br>माता जाकी पार्वती, पिता महादेवा...">Jai Ganesh, Jai Ganesh, Jai Ganesh Deva<br>Mata Jaki Parvati, Pita Mahadeva... / जय गणेश, जय गणेश, जय गणेश देवा<br>माता जाकी पार्वती, पिता महादेवा...</p>
                                <div class="as_youtube_embed">
  <iframe width="100%" height="200" 
    src="https://www.youtube.com/embed/QrlPVGYmrHs?si=-LOe8JYN7dB8jOj6" 
    title="Jai Ganesh Ji Ki Aarti" frameborder="0" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
  </iframe>
</div>

                                    <a href="#" class="as_link" data-bs-toggle="modal" data-bs-target="#aartiModalGanesha" data-en="View Full Lyrics" data-hi="पूरा गीत देखें">View Full Lyrics / पूरा गीत देखें</a>
                                </div>
                            </div>
                            <!-- Durga Aarti -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/maa durga.jpg" alt="Maa Durga Aarti Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Jai Ambe Gauri Aarti" data-hi="जय अम्बे गौरी आरती">Jai Ambe Gauri Aarti / जय अम्बे गौरी आरती</h4>
                                    <p class="as_font14" data-en="Jai Ambe Gauri, Maiya Jai Shyama Gauri<br>Tumko Nishdin Dhyavat, Hari Brahma Shivji..." data-hi="जय अम्बे गौरी, मइया जय श्यामा गौरी<br>तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी...">Jai Ambe Gauri, Maiya Jai Shyama Gauri<br>Tumko Nishdin Dhyavat, Hari Brahma Shivji... / जय अम्बे गौरी, मइया जय श्यामा गौरी<br>तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी...</p>
                                    <div class="as_youtube_embed">
                                        <iframe width="100%" height="200" src=" https://www.youtube.com/embed/OH8mxbIp_Ro?si=mwXW_MSTBcBOVR2D    " title="Jai Ambe Gauri Aarti" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen aria-label="YouTube video for Jai Ambe Gauri Aarti"></iframe>
                                    </div>
                                    <a href="#" class="as_link" data-bs-toggle="modal" data-bs-target="#aartiModalDurga" data-en="View Full Lyrics" data-hi="पूरा गीत देखें">View Full Lyrics / पूरा गीत देखें</a>
                                </div>
                            </div>
                            <!-- Shiva Aarti -->
                            
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/shiv ji.jpg" alt="Lord Shiva Aarti Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Om Jai Shiv Omkara" data-hi="ॐ जय शिव ओमकारा">Om Jai Shiv Omkara / ॐ जय शिव ओमकारा</h4>
                                    <p class="as_font14" data-en="Om Jai Shiv Omkara, Prabhu Hari Omkara<br>Brahma Vishnu Sadashiv, Ardhangi Dhara..." data-hi="ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा<br>ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा...">Om Jai Shiv Omkara, Prabhu Hari Omkara<br>Brahma Vishnu Sadashiv, Ardhangi Dhara... / ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा<br>ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा...</p>
                                    <div class="as_youtube_embed">
                                        <iframe width="100%" height="200" src="  https://www.youtube.com/embed/VAVtpKVNmL8?si=kh8srod45eqXvgxh  " title="Jai Ambe Gauri Aarti" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen aria-label="YouTube video for Jai Ambe Gauri Aarti"></iframe>
                                    </div>
                                    <a href="#" class="as_link" data-bs-toggle="modal" data-bs-target="#aartiModalShiva" data-en="View Full Lyrics" data-hi="पूरा गीत देखें">View Full Lyrics / पूरा गीत देखें</a>
                                </div>
                            </div>
                            <!-- Vishnu Aarti -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/vishnu ji.jpg" alt="Lord Vishnu Aarti Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Om Jai Jagdish Hare" data-hi="ॐ जय जगदीश हरे">Om Jai Jagdish Hare / ॐ जय जगदीश हरे</h4>
                                    <p class="as_font14" data-en="Om Jai Jagdish Hare, Swami Jai Jagdish Hare<br>Bhakt Jano Ke Sankat, Kshan Mein Door Kare..." data-hi="ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे<br>भक्त जनों के संकट, क्षण में दूर करे...">Om Jai Jagdish Hare, Swami Jai Jagdish Hare<br>Bhakt Jano Ke Sankat, Kshan Mein Door Kare... / ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे<br>भक्त जनों के संकट, क्षण में दूर करे...</p>
                                    <div class="as_youtube_embed">
                                        <iframe width="100%" height="200" src="https://www.youtube.com/embed/rBqrA_xfecw?si=wJIfHhBLc5bpyHd-" title="Om Jai Jagdish Hare" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen aria-label="YouTube video for Om Jai Jagdish Hare"></iframe>
                                    </div>
                                    <a href="#" class="as_link" data-bs-toggle="modal" data-bs-target="#aartiModalVishnu" data-en="View Full Lyrics" data-hi="पूरा गीत देखें">View Full Lyrics / पूरा गीत देखें</a>
                                </div>
                            </div>
                            <!-- Hanuman Aarti -->
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="as_customer_box text-center">
                                    <div class="as_customer_img">
                                        <img src="assets/images/hanuman ji.jpg" alt="Lord Hanuman Aarti Image" class="img-fluid">
                                    </div>
                                    <h4 data-en="Jai Hanuman Ki Aarti" data-hi="जय हनुमान की आरती">Jai Hanuman Ki Aarti / जय हनुमान की आरती</h4>
                                    <p class="as_font14" data-en="Aarti Kije Hanuman Lala Ki<br>Dusht Dalan Ragunath Kala Ki..." data-hi="आरती कीजे हनुमान लाला की<br>दुष्ट दलन रघुनाथ कला की...">Aarti Kije Hanuman Lala Ki<br>Dusht Dalan Ragunath Kala Ki... / आरती कीजे हनुमान लाला की<br>दुष्ट दलन रघुनाथ कला की...</p>
                                    <div class="as_youtube_embed">
                                        <iframe width="100%" height="200" src="https://www.youtube.com/embed/1sSBZZZ6UFc?si=PtL2PEqRT6wffd7h" title="Jai Hanuman Ki Aarti" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen aria-label="YouTube video for Jai Hanuman Ki Aarti"></iframe>
                                    </div>
                                    <a href="#" class="as_link" data-bs-toggle="modal" data-bs-target="#aartiModalHanuman" data-en="View Full Lyrics" data-hi="पूरा गीत देखें">View Full Lyrics / पूरा गीत देखें</a>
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
                    <h3 class="as_heading as_heading_center" data-en="Subscribe for Aarti Updates" data-hi="आरती अपडेट के लिए सब्सक्राइब करें">Subscribe for Aarti Updates / आरती अपडेट के लिए सब्सक्राइब करें</h3>
                    <p class="as_font14 as_padderTop20 as_padderBottom50" data-en="Receive regular Aarti updates and spiritual guidance directly to your email." data-hi="नियमित आरती अपडेट और आध्यात्मिक मार्गदर्शन सीधे अपने ईमेल पर प्राप्त करें।">Receive regular Aarti updates and spiritual guidance directly to your email. / नियमित आरती अपडेट और आध्यात्मिक मार्गदर्शन सीधे अपने ईमेल पर प्राप्त करें।</p>
                    <div class="as_subscription_form">
                        <form action="submit_aarti_subscription.html" method="post">
                            <div class="mb-3">
                                <input type="text" name="name" placeholder="Your Name" class="as_input_feild form-control" required aria-label="Your Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" placeholder="Your Email" class="as_input_feild form-control" required aria-label="Your Email">
                            </div>
                            <div class="mb-3">
                                <select name="preferred_deity" class="as_input_feild form-control" required aria-label="Preferred Deity">
                                    <option value="">Select Preferred Deity</option>
                                    <option value="ganesha">Lord Ganesha</option>
                                    <option value="durga">Maa Durga</option>
                                    <option value="shiva">Lord Shiva</option>
                                    <option value="vishnu">Lord Vishnu</option>
                                    <option value="hanuman">Lord Hanuman</option>
                                </select>
                            </div>
                            <button type="submit" class="as_btn" data-en="Subscribe" data-hi="सब्सक्राइब करें">Subscribe / सब्सक्राइब करें</button>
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
                                <p data-en="Acharya Ji’s Aarti collection has deepened my spiritual connection!" data-hi="आचार्य जी के आरती संग्रह ने मेरे आध्यात्मिक संबंध को और गहरा किया है!">Acharya Ji’s Aarti collection has deepened my spiritual connection! / आचार्य जी के आरती संग्रह ने मेरे आध्यात्मिक संबंध को और गहरा किया है!</p>
                                <h3>Rita Patel - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="The YouTube Aartis make my daily prayers so peaceful and meaningful." data-hi="यूट्यूब आरतियाँ मेरी दैनिक प्रार्थनाओं को बहुत शांतिपूर्ण और सार्थक बनाती हैं।">The YouTube Aartis make my daily prayers so peaceful and meaningful. / यूट्यूब आरतियाँ मेरी दैनिक प्रार्थनाओं को बहुत शांतिपूर्ण और सार्थक बनाती हैं।</p>
                                <h3>Vikram Singh - <span>Client</span></h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="as_customer_box">
                                <p data-en="Subscribing to Aarti updates has enriched my worship routine." data-hi="आरती अपडेट की सदस्यता ने मेरी पूजा दिनचर्या को समृद्ध किया है।">Subscribing to Aarti updates has enriched my worship routine. / आरती अपडेट की सदस्यता ने मेरी पूजा दिनचर्या को समृद्ध किया है।</p>
                                <h3>Anjali Sharma - <span>Client</span></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FAQ Section -->
            <div class="row as_padderTop50">
                <div class="col-lg-12 text-center">
                    <h3 class="as_heading as_heading_center" data-en="Frequently Asked Questions" data-hi="अक्सर पूछे जाने वाले प्रश्न">Frequently Asked Questions / अक्सर पूछे जाने वाले प्रश्न</h3>
                    <div class="accordion" id="aartiCollectionFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1" data-en="What is an Aarti?" data-hi="आरती क्या है?">What is an Aarti? / आरती क्या है?</button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1">
                                <div class="accordion-body" data-en="An Aarti is a Hindu ritual of worship where light from wicks soaked in ghee or camphor is offered to deities with devotional songs." data-hi="आरती एक हिंदू पूजा अनुष्ठान है जिसमें घी या कपूर में डूबी हुई बत्तियों से प्रकाश को भक्ति भजनों के साथ देवताओं को अर्पित किया जाता है।">An Aarti is a Hindu ritual of worship where light from wicks soaked in ghee or camphor is offered to deities with devotional songs. / आरती एक हिंदू पूजा अनुष्ठान है जिसमें घी या कपूर में डूबी हुई बत्तियों से प्रकाश को भक्ति भजनों के साथ देवताओं को अर्पित किया जाता है।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2" data-en="How often should I perform Aartis?" data-hi="मुझे कितनी बार आरती करनी चाहिए?">How often should I perform Aartis? / मुझे कितनी बार आरती करनी चाहिए?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2">
                                <div class="accordion-body" data-en="Aartis are typically performed daily during morning or evening prayers, or during special occasions and festivals." data-hi="आरतियाँ आमतौर पर सुबह या शाम की प्रार्थनाओं के दौरान रोजाना, या विशेष अवसरों और त्योहारों पर की जाती हैं।">Aartis are typically performed daily during morning or evening prayers, or during special occasions and festivals. / आरतियाँ आमतौर पर सुबह या शाम की प्रार्थनाओं के दौरान रोजाना, या विशेष अवसरों और त्योहारों पर की जाती हैं।</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3" data-en="Can I perform Aartis at home?" data-hi="क्या मैं घर पर आरती कर सकता हूँ?">Can I perform Aartis at home? / क्या मैं घर पर आरती कर सकता हूँ?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3">
                                <div class="accordion-body" data-en="Yes, Aartis can be performed at home with a simple setup of a lamp, incense, and offerings, following traditional guidelines." data-hi="हाँ, पारंपरिक दिशानिर्देशों का पालन करते हुए, एक साधारण दीपक, धूप और भेंट के साथ घर पर आरती की जा सकती है।">Yes, Aartis can be performed at home with a simple setup of a lamp, incense, and offerings, following traditional guidelines. / हाँ, पारंपरिक दिशानिर्देशों का पालन करते हुए, एक साधारण दीपक, धूप और भेंट के साथ घर पर आरती की जा सकती है।</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modals for Full Lyrics -->
    <!-- Ganesha Aarti Modal -->
    <div class="modal fade" id="aartiModalGanesha" tabindex="-1" aria-labelledby="aartiModalGaneshaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aartiModalGaneshaLabel" data-en="Jai Ganesh Ji Ki Aarti - Full Lyrics" data-hi="जय गणेश जी की आरती - पूरा गीत">Jai Ganesh Ji Ki Aarti - Full Lyrics / जय गणेश जी की आरती - पूरा गीत</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="as_font14" data-en="Jai Ganesh, Jai Ganesh, Jai Ganesh Deva
Mata Jaki Parvati, Pita Mahadeva
Ekadanta Dantachara, Vighna Vinashan
Deva Ho Deva, Ganpati Deva
Siddhi Vinayak, Mangal Data
Pratham Namo, Ganesh Bhagwan
Pan Chadhe, Phool Chadhe, Aur Chadhe Meva
Laddooan Ka Bhog Lage, Sant Kare Seva
Jai Ganesh, Jai Ganesh, Jai Ganesh Deva
Mata Jaki Parvati, Pita Mahadeva" data-hi="जय गणेश, जय गणेश, जय गणेश देवा
माता जाकी पार्वती, पिता महादेवा
एकदंत दंतचारा, विघ्न विनाशन
देवा हो देवा, गणपति देवा
सिद्धि विनायक, मंगल दाता
प्रथम नमो, गणेश भगवान
पान चढ़े, फूल चढ़े, और चढ़े मेवा
लड्डुओं का भोग लगे, संत करे सेवा
जय गणेश, जय गणेश, जय गणेश देवा
माता जाकी पार्वती, पिता महादेवा">Jai Ganesh, Jai Ganesh, Jai Ganesh Deva
Mata Jaki Parvati, Pita Mahadeva
Ekadanta Dantachara, Vighna Vinashan
Deva Ho Deva, Ganpati Deva
Siddhi Vinayak, Mangal Data
Pratham Namo, Ganesh Bhagwan
Pan Chadhe, Phool Chadhe, Aur Chadhe Meva
Laddooan Ka Bhog Lage, Sant Kare Seva
Jai Ganesh, Jai Ganesh, Jai Ganesh Deva
Mata Jaki Parvati, Pita Mahadeva / जय गणेश, जय गणेश, जय गणेश देवा
माता जाकी पार्वती, पिता महादेवा
एकदंत दंतचारा, विघ्न विनाशन
देवा हो देवा, गणपति देवा
सिद्धि विनायक, मंगल दाता
प्रथम नमो, गणेश भगवान
पान चढ़े, फूल चढ़े, और चढ़े मेवा
लड्डुओं का भोग लगे, संत करे सेवा
जय गणेश, जय गणेश, जय गणेश देवा
माता जाकी पार्वती, पिता महादेवा</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="as_btn" data-bs-dismiss="modal" data-en="Close" data-hi="बंद करें">Close / बंद करें</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Durga Aarti Modal -->
    <div class="modal fade" id="aartiModalDurga" tabindex="-1" aria-labelledby="aartiModalDurgaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aartiModalDurgaLabel" data-en="Jai Ambe Gauri Aarti - Full Lyrics" data-hi="जय अम्बे गौरी आरती - पूरा गीत">Jai Ambe Gauri Aarti - Full Lyrics / जय अम्बे गौरी आरती - पूरा गीत</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="as_font14" data-en="Jai Ambe Gauri, Maiya Jai Shyama Gauri
Tumko Nishdin Dhyavat, Hari Brahma Shivji
Mang Sindoor Virajat, Tiko Mrigmad Ko
Ujjwal Se Dou Naina, Chandravadan Niko
Kanchan Thal Virajat, Agar Kapoor Bati
Shree Mal Ketu Mein Rajat, Koti Ratan Jyoti
Jai Ambe Gauri, Maiya Jai Shyama Gauri
Tumko Nishdin Dhyavat, Hari Brahma Shivji" data-hi="जय अम्बे गौरी, मइया जय श्यामा गौरी
तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी
माँग सिंदूर विराजत, टीको मृगमद को
उज्ज्वल से दो नैना, चंद्रवदन नीको
कंचन थाल विराजत, अगर कपूर बत्ती
श्री माल केतु में राजत, कोटि रतन ज्योति
जय अम्बे गौरी, मइया जय श्यामा गौरी
तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी">Jai Ambe Gauri, Maiya Jai Shyama Gauri
Tumko Nishdin Dhyavat, Hari Brahma Shivji
Mang Sindoor Virajat, Tiko Mrigmad Ko
Ujjwal Se Dou Naina, Chandravadan Niko
Kanchan Thal Virajat, Agar Kapoor Bati
Shree Mal Ketu Mein Rajat, Koti Ratan Jyoti
Jai Ambe Gauri, Maiya Jai Shyama Gauri
Tumko Nishdin Dhyavat, Hari Brahma Shivji / जय अम्बे गौरी, मइया जय श्यामा गौरी
तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी
माँग सिंदूर विराजत, टीको मृगमद को
उज्ज्वल से दो नैना, चंद्रवदन नीको
कंचन थाल विराजत, अगर कपूर बत्ती
श्री माल केतु में राजत, कोटि रतन ज्योति
जय अम्बे गौरी, मइया जय श्यामा गौरी
तुमको निशदिन ध्यावत, हरि ब्रह्मा शिवजी</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="as_btn" data-bs-dismiss="modal" data-en="Close" data-hi="बंद करें">Close / बंद करें</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Shiva Aarti Modal -->
    <div class="modal fade" id="aartiModalShiva" tabindex="-1" aria-labelledby="aartiModalShivaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aartiModalShivaLabel" data-en="Om Jai Shiv Omkara - Full Lyrics" data-hi="ॐ जय शिव ओमकारा - पूरा गीत">Om Jai Shiv Omkara - Full Lyrics / ॐ जय शिव ओमकारा - पूरा गीत</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="as_font14" data-en="Om Jai Shiv Omkara, Prabhu Hari Omkara
Brahma Vishnu Sadashiv, Ardhangi Dhara
Ekanan Chaturanan, Panchanan Raje
Hansanan Garudasan, Vrishvahan Saje
Do Bhuj Char Chaturbhuj, Das Bhuj Te Saje
Akshmala Vanmala, Mundmala Dhari
Om Jai Shiv Omkara, Prabhu Hari Omkara
Brahma Vishnu Sadashiv, Ardhangi Dhara" data-hi="ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा
ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा
एकानन चतुरानन, पंचानन राजे
हंसानन गरुड़ासन, वृषवाहन सजे
दो भुज चार चतुर्भुज, दस भुज ते सजे
अक्षमाला वनमाला, मुंडमाला धारी
ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा
ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा">Om Jai Shiv Omkara, Prabhu Hari Omkara
Brahma Vishnu Sadashiv, Ardhangi Dhara
Ekanan Chaturanan, Panchanan Raje
Hansanan Garudasan, Vrishvahan Saje
Do Bhuj Char Chaturbhuj, Das Bhuj Te Saje
Akshmala Vanmala, Mundmala Dhari
Om Jai Shiv Omkara, Prabhu Hari Omkara
Brahma Vishnu Sadashiv, Ardhangi Dhara / ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा
ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा
एकानन चतुरानन, पंचानन राजे
हंसानन गरुड़ासन, वृषवाहन सजे
दो भुज चार चतुर्भुज, दस भुज ते सजे
अक्षमाला वनमाला, मुंडमाला धारी
ॐ जय शिव ओमकारा, प्रभु हरि ओमकारा
ब्रह्मा विष्णु सदाशिव, अर्धांगी धारा</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="as_btn" data-bs-dismiss="modal" data-en="Close" data-hi="बंद करें">Close / बंद करें</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Vishnu Aarti Modal -->
    <div class="modal fade" id="aartiModalVishnu" tabindex="-1" aria-labelledby="aartiModalVishnuLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aartiModalVishnuLabel" data-en="Om Jai Jagdish Hare - Full Lyrics" data-hi="ॐ जय जगदीश हरे - पूरा गीत">Om Jai Jagdish Hare - Full Lyrics / ॐ जय जगदीश हरे - पूरा गीत</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="as_font14" data-en="Om Jai Jagdish Hare, Swami Jai Jagdish Hare
Bhakt Jano Ke Sankat, Kshan Mein Door Kare
Jo Dhyave Phal Pave, Dukh Binse Man Ka
Sukh Sampati Ghar Aave, Kasht Mite Tan Ka
Mat Pita Tum Mere, Sharan Gahoon Kiski
Tum Bin Aur Na Dooja, Aas Karoon Jiski
Om Jai Jagdish Hare, Swami Jai Jagdish Hare
Bhakt Jano Ke Sankat, Kshan Mein Door Kare" data-hi="ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे
भक्त जनों के संकट, क्षण में दूर करे
जो ध्यावे फल पावे, दुख बिनसे मन का
सुख सम्पति घर आवे, कष्ट मिटे तन का
मात पिता तुम मेरे, शरण गहूं किसकी
तुम बिन और न दूजा, आस करूं जिसकी
ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे
भक्त जनों के संकट, क्षण में दूर करे">Om Jai Jagdish Hare, Swami Jai Jagdish Hare
Bhakt Jano Ke Sankat, Kshan Mein Door Kare
Jo Dhyave Phal Pave, Dukh Binse Man Ka
Sukh Sampati Ghar Aave, Kasht Mite Tan Ka
Mat Pita Tum Mere, Sharan Gahoon Kiski
Tum Bin Aur Na Dooja, Aas Karoon Jiski
Om Jai Jagdish Hare, Swami Jai Jagdish Hare
Bhakt Jano Ke Sankat, Kshan Mein Door Kare / ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे
भक्त जनों के संकट, क्षण में दूर करे
जो ध्यावे फल पावे, दुख बिनसे मन का
सुख सम्पति घर आवे, कष्ट मिटे तन का
मात पिता तुम मेरे, शरण गहूं किसकी
तुम बिन और न दूजा, आस करूं जिसकी
ॐ जय जगदीश हरे, स्वामी जय जगदीश हरे
भक्त जनों के संकट, क्षण में दूर करे</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="as_btn" data-bs-dismiss="modal" data-en="Close" data-hi="बंद करें">Close / बंद करें</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Hanuman Aarti Modal -->
    <div class="modal fade" id="aartiModalHanuman" tabindex="-1" aria-labelledby="aartiModalHanumanLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aartiModalHanumanLabel" data-en="Jai Hanuman Ki Aarti - Full Lyrics" data-hi="जय हनुमान की आरती - पूरा गीत">Jai Hanuman Ki Aarti - Full Lyrics / जय हनुमान की आरती - पूरा गीत</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="as_font14" data-en="Aarti Kije Hanuman Lala Ki
Dusht Dalan Ragunath Kala Ki
Jake Bal Se Girivar Kaanpe
Bhoot Pishach Nikat Nahi Jaaye
Anjani Putra Pavan Sut Nama
Mahabir Bikram Bajrangi
Jo Sumirat Siddhi Hoye Ghat Mein
Bandhi Sab Sukh Pavaye Hanumat
Aarti Kije Hanuman Lala Ki
Dusht Dalan Ragunath Kala Ki" data-hi="आरती कीजे हनुमान लाला की
दुष्ट दलन रघुनाथ कला की
जाके बल से गिरिवर कांपे
भूत पिशाच निकट नहीं जाये
अंजनी पुत्र पवन सुत नामा
महाबीर बिक्रम बजरंगी
जो सुमिरत सिद्धि होये घट में
बांधी सब सुख पावये हनुमत
आरती कीजे हनुमान लाला की
दुष्ट दलन रघुनाथ कला की">Aarti Kije Hanuman Lala Ki
Dusht Dalan Ragunath Kala Ki
Jake Bal Se Girivar Kaanpe
Bhoot Pishach Nikat Nahi Jaaye
Anjani Putra Pavan Sut Nama
Mahabir Bikram Bajrangi
Jo Sumirat Siddhi Hoye Ghat Mein
Bandhi Sab Sukh Pavaye Hanumat
Aarti Kije Hanuman Lala Ki
Dusht Dalan Ragunath Kala Ki / आरती कीजे हनुमान लाला की
दुष्ट दलन रघुनाथ कला की
जाके बल से गिरिवर कांपे
भूत पिशाच निकट नहीं जाये
अंजनी पुत्र पवन सुत नामा
महाबीर बिक्रम बजरंगी
जो सुमिरत सिद्धि होये घट में
बांधी सब सुख पावये हनुमत
आरती कीजे हनुमान लाला की
दुष्ट दलन रघुनाथ कला की</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="as_btn" data-bs-dismiss="modal" data-en="Close" data-hi="बंद करें">Close / बंद करें</button>
                </div>
            </div>
        </div>
    </div>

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