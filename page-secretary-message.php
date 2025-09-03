<?php
/**
 * Template Name: Secretary Message Page
 * 
 * Custom page template for displaying the Secretary/President's message
 * 
 * @package ChittagongIdealCollege
 */

get_header(); // Load header.php

// Load theme settings
$college_settings = get_option('chittagong_ideal_college_theme_settings');

// Get president/chairman information from theme settings
$chairman_name_bn = isset($college_settings['chairman_name_bn']) ? $college_settings['chairman_name_bn'] : 'লে. কর্ণেল রেহ্গীর আল শহীদ,পিএসসি';
$chairman_name_en = isset($college_settings['chairman_name_en']) ? $college_settings['chairman_name_en'] : 'Lt. Colonel Rehgir Al Shahid, PSC';
$chairman_designation_bn = isset($college_settings['chairman_designation_bn']) ? $college_settings['chairman_designation_bn'] : 'সভাপতি, রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল';
$chairman_designation_en = isset($college_settings['chairman_designation_en']) ? $college_settings['chairman_designation_en'] : 'Chairman, Riverview Cantonment Board School';
$chairman_photo_url = isset($college_settings['chairman_photo']) ? $college_settings['chairman_photo'] : '/placeholder.svg?height=400&width=300';
?>

<!-- Main Content -->
<main class="bg-college-content min-h-screen">
    <div class="container mx-auto px-4 py-8">
        
        <!-- Page Header -->
        <div class="text-center mb-12">
            <div class="bg-college-header rounded-lg shadow-xl p-8 border-l-4 border-r-4 border-college-accent">
                <h1 class="text-4xl md:text-5xl font-bold text-college-text-light mb-4">
                    <span class="lang-bn">সভাপতির বাণী</span>
                    <span class="lang-en">Chairman's Message</span>
                </h1>
                <div class="w-24 h-1 bg-college-accent mx-auto rounded-full"></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Chairman Photo Section -->
            <div class="lg:col-span-4">
                <div class="bg-college-header rounded-lg shadow-xl overflow-hidden border-2 border-college-accent">
                    <!-- Photo Container -->
                    <div class="relative">
                        <img src="<?php echo esc_url($chairman_photo_url); ?>" 
                             alt="<?php echo esc_attr($chairman_name_en); ?>" 
                             class="w-full h-96 md:h-[500px] object-cover">
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        
                        <!-- Name and Title Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            <h2 class="text-xl md:text-2xl font-bold mb-2">
                                <span class="lang-bn"><?php echo esc_html($chairman_name_bn); ?></span>
                                <span class="lang-en"><?php echo esc_html($chairman_name_en); ?></span>
                            </h2>
                            <p class="text-college-accent text-sm md:text-base font-medium">
                                <span class="lang-bn">অধিনায়ক, ৭ আরই ব্যাটালিয়ন</span>
                                <span class="lang-en">Commanding Officer, 7 RE Battalion</span>
                            </p>
                            <p class="text-college-accent text-sm md:text-base font-medium">
                                <span class="lang-bn">পোস্তগোলা ক্যান্টনমেন্ট, ঢাকা</span>
                                <span class="lang-en">Postgola Cantonment, Dhaka</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Designation Card -->
                    <div class="bg-college-nav p-4 text-center">
                        <h3 class="text-college-text-light font-semibold text-lg">
                            <span class="lang-bn"><?php echo esc_html($chairman_designation_bn); ?></span>
                            <span class="lang-en"><?php echo esc_html($chairman_designation_en); ?></span>
                        </h3>
                        <p class="text-college-accent text-sm mt-1">
                            <span class="lang-bn">পোস্তগোলা, ঢাকা</span>
                            <span class="lang-en">Postgola, Dhaka</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Message Content Section -->
            <div class="lg:col-span-8">
                <div class="bg-college-header rounded-lg shadow-xl p-8 border-2 border-college-accent">
                    
                    <!-- Message Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-college-text-light mb-4">
                            <span class="lang-bn">প্রিয় শিক্ষার্থী, অভিভাবক ও সম্মানিত সহকর্মীবৃন্দ,</span>
                            <span class="lang-en">Dear Students, Parents & Esteemed Colleagues,</span>
                        </h2>
                        <div class="w-16 h-1 bg-college-accent mx-auto rounded-full"></div>
                    </div>

                    <!-- Message Content -->
                    <div class="prose prose-lg max-w-none text-college-text-light space-y-6">
                        
                        <!-- Bengali Content -->
                        <div class="lang-bn space-y-6 text-justify leading-relaxed">
                            <p class="text-lg">
                                শিক্ষা মানবজীবনের শ্রেষ্ঠ সম্পদ। এটি মানুষকে কেবল জ্ঞানী করে তোলে না, বরং নৈতিকতা, শৃঙ্খলা, সৃজনশীলতা ও মানবিকতার সমন্বয়ে একজন পূর্ণাঙ্গ মানুষ হিসেবে গড়ে তোলে। শিক্ষার আলোয় আলোকিত মানুষই সমাজ ও দেশের প্রকৃত সম্পদ।
                            </p>
                            
                            <p class="text-lg">
                                আমাদের বিদ্যালয় প্রতিষ্ঠার মূল উদ্দেশ্য হচ্ছে—শিক্ষার্থীদের এমন এক পরিবেশ প্রদান করা, যেখানে তারা জ্ঞানের পাশাপাশি চরিত্রের দৃঢ়তা, নৈতিক মূল্যবোধ ও দেশপ্রেমে উজ্জীবিত হতে পারে। আমি দৃঢ়ভাবে বিশ্বাস করি, সঠিক দিকনির্দেশনা, শিক্ষক-শিক্ষার্থীর আন্তরিকতা এবং অভিভাবকদের সহযোগিতায় আমরা একটি জ্ঞানসমৃদ্ধ, সৎ ও দায়িত্বশীল প্রজন্ম উপহার দিতে পারব।
                            </p>
                            
                            <p class="text-lg">
                                আমাদের শিক্ষার্থীরা আগামী দিনের নেতৃত্বের আসনে বসবে—এই বিশ্বাস নিয়ে আমি তাদের জন্য সর্বোচ্চ সহযোগিতা, দিকনির্দেশনা ও অনুপ্রেরণা প্রদান করার অঙ্গীকার করছি। আসুন, আমরা সবাই একসাথে হাত মেলাই জ্ঞান, সততা ও মানবতার পথে এগিয়ে যাওয়ার জন্য।
                            </p>
                        </div>

                        <!-- English Content -->
                        <div class="lang-en space-y-6 text-justify leading-relaxed">
                            <p class="text-lg">
                                Education is the greatest treasure of human life. It not only makes people knowledgeable but also shapes them into complete human beings through the combination of morality, discipline, creativity, and humanity. People enlightened by the light of education are the true assets of society and the nation.
                            </p>
                            
                            <p class="text-lg">
                                The main purpose of establishing our school is to provide students with an environment where they can be inspired by knowledge as well as character strength, moral values, and patriotism. I firmly believe that with proper guidance, sincerity between teachers and students, and cooperation from parents, we can gift a knowledgeable, honest, and responsible generation.
                            </p>
                            
                            <p class="text-lg">
                                With the belief that our students will occupy leadership positions in the future, I pledge to provide them with maximum support, guidance, and inspiration. Let us all join hands together to move forward on the path of knowledge, honesty, and humanity.
                            </p>
                        </div>

                        <!-- Inspirational Quote -->
                        <div class="bg-college-nav rounded-lg p-6 my-8 border-l-4 border-college-accent">
                            <blockquote class="text-center">
                                <div class="lang-bn">
                                    <p class="text-xl font-semibold text-college-text-light italic mb-4">
                                        "শিক্ষার আলো জ্বালো প্রাণে,<br>
                                        অজ্ঞতার আঁধার হোক ক্ষয়;<br>
                                        সত্য-সাহসে গড়ি আগামী,<br>
                                        বাংলাদেশ হোক বিশ্বের শ্রেষ্ঠময়।"
                                    </p>
                                </div>
                                <div class="lang-en">
                                    <p class="text-xl font-semibold text-college-text-light italic mb-4">
                                        "Light the flame of education in your heart,<br>
                                        Let the darkness of ignorance fade away;<br>
                                        Build the future with truth and courage,<br>
                                        Let Bangladesh be the best in the world."
                                    </p>
                                </div>
                            </blockquote>
                        </div>

                        <!-- Signature Section -->
                        <div class="text-right mt-8 pt-6 border-t border-college-accent/30">
                            <div class="inline-block text-right">
                                <p class="text-lg font-bold text-college-accent mb-2">
                                    <span class="lang-bn"><?php echo esc_html($chairman_name_bn); ?></span>
                                    <span class="lang-en"><?php echo esc_html($chairman_name_en); ?></span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">অধিনায়ক, ৭ আরই ব্যাটালিয়ন</span>
                                    <span class="lang-en">Commanding Officer, 7 RE Battalion</span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">পোস্তগোলা ক্যান্টনমেন্ট, ঢাকা</span>
                                    <span class="lang-en">Postgola Cantonment, Dhaka</span>
                                </p>
                                <p class="text-sm text-college-accent font-semibold mt-2">
                                    <span class="lang-bn">সভাপতি</span>
                                    <span class="lang-en">Chairman</span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল, পোস্তগোলা, ঢাকা</span>
                                    <span class="lang-en">Riverview Cantonment Board School, Postgola, Dhaka</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            
            <!-- Vision Card -->
            <div class="bg-college-header rounded-lg shadow-lg p-6 border-2 border-college-accent hover:shadow-xl transition-shadow duration-300">
                <div class="text-center">
                    <div class="w-16 h-16 bg-college-accent rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-college-header" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-college-text-light mb-3">
                        <span class="lang-bn">আমাদের দৃষ্টিভঙ্গি</span>
                        <span class="lang-en">Our Vision</span>
                    </h3>
                    <p class="text-college-text-light text-sm">
                        <span class="lang-bn">জ্ঞান, সততা ও মানবতার আলোয় আলোকিত একটি প্রজন্ম গড়ে তোলা</span>
                        <span class="lang-en">Building a generation enlightened by knowledge, honesty and humanity</span>
                    </p>
                </div>
            </div>

            <!-- Mission Card -->
            <div class="bg-college-header rounded-lg shadow-lg p-6 border-2 border-college-accent hover:shadow-xl transition-shadow duration-300">
                <div class="text-center">
                    <div class="w-16 h-16 bg-college-accent rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-college-header" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-college-text-light mb-3">
                        <span class="lang-bn">আমাদের লক্ষ্য</span>
                        <span class="lang-en">Our Mission</span>
                    </h3>
                    <p class="text-college-text-light text-sm">
                        <span class="lang-bn">চরিত্রবান, দেশপ্রেমিক ও দায়িত্বশীল নাগরিক তৈরি করা</span>
                        <span class="lang-en">Creating characterful, patriotic and responsible citizens</span>
                    </p>
                </div>
            </div>

            <!-- Values Card -->
            <div class="bg-college-header rounded-lg shadow-lg p-6 border-2 border-college-accent hover:shadow-xl transition-shadow duration-300">
                <div class="text-center">
                    <div class="w-16 h-16 bg-college-accent rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-college-header" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-college-text-light mb-3">
                        <span class="lang-bn">আমাদের মূল্যবোধ</span>
                        <span class="lang-en">Our Values</span>
                    </h3>
                    <p class="text-college-text-light text-sm">
                        <span class="lang-bn">নৈতিকতা, শৃঙ্খলা, সৃজনশীলতা ও মানবিকতা</span>
                        <span class="lang-en">Morality, discipline, creativity and humanity</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); // Load footer.php ?>
