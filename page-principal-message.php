<?php
/**
 * Template Name: Principal Message Page
 * 
 * Custom page template for displaying the Principal's message
 * 
 * @package ChittagongIdealCollege
 */

get_header(); // Load header.php

// Load theme settings
$college_settings = get_option('chittagong_ideal_college_theme_settings');

$principal_name_bn = isset($college_settings['principal_name_bn']) ? $college_settings['principal_name_bn'] : 'রবীন্দ্রনাথ দাস';
$principal_name_en = isset($college_settings['principal_name_en']) ? $college_settings['principal_name_en'] : 'Rabindranath Das';
$principal_designation_bn = isset($college_settings['principal_designation_bn']) ? $college_settings['principal_designation_bn'] : 'প্রধান শিক্ষক';
$principal_designation_en = isset($college_settings['principal_designation_en']) ? $college_settings['principal_designation_en'] : 'Principal';
$principal_photo_url = isset($college_settings['principal_photo']) ? $college_settings['principal_photo'] : 'https://rvcbs.edu.bd/wp-content/uploads/2025/08/headmaster.jpg';
?>

<!-- Main Content -->
<main class="bg-college-content min-h-screen">
    <div class="container mx-auto px-4 py-8">
        
        <!-- Page Header -->
        <div class="text-center mb-12">
            <div class="bg-college-header rounded-lg shadow-xl p-8 border-l-4 border-r-4 border-college-accent">
                <h1 class="text-4xl md:text-5xl font-bold text-college-text-light mb-4">
                    <span class="lang-bn">প্রধান শিক্ষকের বাণী</span>
                    <span class="lang-en">Principal's Message</span>
                </h1>
                <div class="w-24 h-1 bg-college-accent mx-auto rounded-full"></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Principal Photo Section -->
            <div class="lg:col-span-4">
                <div class="bg-college-header rounded-lg shadow-xl overflow-hidden border-2 border-college-accent">
                    <!-- Photo Container -->
                    <div class="relative">
                        <img src="<?php echo esc_url($principal_photo_url); ?>" 
                             alt="<?php echo esc_attr($principal_name_en); ?>" 
                             class="w-full h-96 md:h-[500px] object-cover">
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        
                        <!-- Name and Title Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            <h2 class="text-xl md:text-2xl font-bold mb-2">
                                <span class="lang-bn"><?php echo esc_html($principal_name_bn); ?></span>
                                <span class="lang-en"><?php echo esc_html($principal_name_en); ?></span>
                            </h2>
                            <p class="text-college-accent text-sm md:text-base font-medium">
                                <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল</span>
                                <span class="lang-en">Riverview Cantonment Board School</span>
                            </p>
                            <p class="text-college-accent text-sm md:text-base font-medium">
                                <span class="lang-bn">পোস্তগোলা, ঢাকা</span>
                                <span class="lang-en">Postgola, Dhaka</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Designation Card -->
                    <div class="bg-college-nav p-4 text-center">
                        <h3 class="text-college-text-light font-semibold text-lg">
                            <span class="lang-bn"><?php echo esc_html($principal_designation_bn); ?></span>
                            <span class="lang-en"><?php echo esc_html($principal_designation_en); ?></span>
                        </h3>
                        <p class="text-college-accent text-sm mt-1">
                            <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল</span>
                            <span class="lang-en">Riverview Cantonment Board School</span>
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
                            <span class="lang-bn">প্রিয় শিক্ষার্থী, সম্মানিত অভিভাবক ও প্রিয় সহকর্মীবৃন্দ,</span>
                            <span class="lang-en">Dear Students, Respected Parents & Dear Colleagues,</span>
                        </h2>
                        <div class="w-16 h-1 bg-college-accent mx-auto rounded-full"></div>
                    </div>

                    <!-- Message Content -->
                    <div class="prose prose-lg max-w-none text-college-text-light space-y-6">
                        
                        <!-- Bengali Content -->
                        <div class="lang-bn space-y-6 text-justify leading-relaxed">
                            <p class="text-lg">
                                মানব জীবনের মহিমা শিক্ষা দ্বারা বিকশিত হয়। শিক্ষা আমাদের শুধু জ্ঞানের দ্বার উন্মোচন করে না, বরং শাণিত করে বুদ্ধিকে, পরিশুদ্ধ করে চরিত্রকে, এবং প্রজ্বলিত করে মানবতার অনন্ত শিখা। যে জাতি শিক্ষায় সমৃদ্ধ, সে জাতি ইতিহাসের অমর পাতায় নিজের স্থান করে নেয়—গৌরব, প্রজ্ঞা ও সাফল্যের উজ্জ্বল অক্ষরে।
                            </p>
                            
                            <p class="text-lg">
                                আমাদের এই বিদ্যালয় কেবল একটি শিক্ষালয় নয়; এটি স্বপ্নের নন্দনকানন, যেখানে প্রতিটি শিক্ষার্থীকে আমরা গড়ে তুলি সৎ, সাহসী, ন্যায়পরায়ণ ও দেশপ্রেমিক নাগরিক হিসেবে। এখানে আমরা বিশ্বাস করি—জ্ঞানই শক্তি, নৈতিকতাই শক্তির প্রাণ, আর মানবতা সেই শক্তির চূড়ান্ত মহিমা।
                            </p>
                            
                            <p class="text-lg">
                                অভিভাবকগণ, আপনাদের সহযোগিতা আমাদের যাত্রাপথকে করবে দৃঢ় ও গতিশীল। পরিবার ও বিদ্যালয়ের যৌথ প্রচেষ্টায়ই গড়ে উঠবে আগামী দিনের আলোকিত প্রজন্ম, যারা শুধু নিজেদের নয়, সমগ্র জাতির জন্য হবে আশীর্বাদস্বরূপ।
                            </p>
                            
                            <p class="text-lg">
                                আসুন, আমরা সবাই মিলে শিক্ষা, সততা ও মানবতার পতাকা উঁচিয়ে ধরি এবং আলোকিত ভবিষ্যতের দিকে দৃপ্ত পদক্ষেপে এগিয়ে যাই।
                            </p>
                        </div>

                        <!-- English Content -->
                        <div class="lang-en space-y-6 text-justify leading-relaxed">
                            <p class="text-lg">
                                The glory of human life is developed through education. Education not only opens the door of knowledge for us, but also sharpens the intellect, purifies the character, and ignites the eternal flame of humanity. A nation that is rich in education makes its place in the immortal pages of history—in bright letters of glory, wisdom and success.
                            </p>
                            
                            <p class="text-lg">
                                Our school is not just an educational institution; it is a garden of dreams, where we build each student as honest, brave, just and patriotic citizens. Here we believe—knowledge is power, morality is the soul of power, and humanity is the ultimate glory of that power.
                            </p>
                            
                            <p class="text-lg">
                                Dear parents, your cooperation will make our journey strong and dynamic. Only through the joint efforts of family and school will the enlightened generation of tomorrow be built, who will be a blessing not only for themselves but for the entire nation.
                            </p>
                            
                            <p class="text-lg">
                                Come, let us all together raise the flag of education, honesty and humanity and move forward with confident steps towards a bright future.
                            </p>
                        </div>

                        <!-- Inspirational Quote -->
                        <div class="bg-college-nav rounded-lg p-6 my-8 border-l-4 border-college-accent">
                            <blockquote class="text-center">
                                <div class="lang-bn">
                                    <p class="text-xl font-semibold text-college-text-light italic mb-4">
                                        "শিক্ষার আলোয় গড়বো জীবন,<br>
                                        মানবতার পথে রাখবো পা;<br>
                                        আলোকিত হবো জ্ঞানের শিখায়,<br>
                                        উজ্জ্বল হবে দেশ-মা।"
                                    </p>
                                </div>
                                <div class="lang-en">
                                    <p class="text-xl font-semibold text-college-text-light italic mb-4">
                                        "We will build life with the light of education,<br>
                                        We will walk on the path of humanity;<br>
                                        We will be enlightened by the flame of knowledge,<br>
                                        Our motherland will be bright."
                                    </p>
                                </div>
                            </blockquote>
                        </div>

                        <!-- Signature Section -->
                        <div class="text-right mt-8 pt-6 border-t border-college-accent/30">
                            <div class="inline-block text-right">
                                <p class="text-lg font-bold text-college-accent mb-2">
                                    <span class="lang-bn"><?php echo esc_html($principal_name_bn); ?></span>
                                    <span class="lang-en"><?php echo esc_html($principal_name_en); ?></span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">প্রধান শিক্ষক</span>
                                    <span class="lang-en">Principal</span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল</span>
                                    <span class="lang-en">Riverview Cantonment Board School</span>
                                </p>
                                <p class="text-sm text-college-text-light">
                                    <span class="lang-bn">পোস্তগোলা, ঢাকা</span>
                                    <span class="lang-en">Postgola, Dhaka</span>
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
                        <span class="lang-bn">নৈতিকতা, শৃঙ্খলা, সৃজনশীলতা ও মানবতা</span>
                        <span class="lang-en">Morality, discipline, creativity and humanity</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); // Load footer.php ?>