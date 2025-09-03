<?php
/**
 * Template Name: Teachers Page
 * Description: A modern bilingual teachers page template with card design
 */

get_header(); 

$college_settings = get_option('chittagong_ideal_college_theme_settings');
?>

<main class="bg-college-content">
    <!-- Hero Section -->
    <section class="bg-college-header text-college-text-light py-16 md:py-24">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in">
                    <span class="lang-bn">আমাদের শিক্ষক মণ্ডলী</span>
                    <span class="lang-en">Our Teaching Faculty</span>
                </h1>
                <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto">
                    <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুলের অভিজ্ঞ ও দক্ষ শিক্ষকবৃন্দ</span>
                    <span class="lang-en">Experienced and skilled teachers of Riverview Cantonment Board School</span>
                </p>
                <div class="w-24 h-1 bg-college-accent mx-auto mt-6 rounded-full"></div>
            </div>
        </div>
    </section>

    <!-- Teachers Grid Section -->
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Updated grid to be more mobile-friendly and ensure better spacing -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
                
                <!-- Principal Card -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <!-- Fixed image container with better aspect ratio and positioning -->
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/headmaster.jpg" 
                                 alt="রবীন্দ্রনাথ দাস" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <!-- Removed badge completely -->
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব রবীন্দ্রনাথ দাস</span>
                            <span class="lang-en">Mr. Rabindranath Das</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">প্রধান শিক্ষক</span>
                            <span class="lang-en">Head Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01717036116</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">rnd81067@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Updated all assistant teachers with correct information from text file -->
                <!-- Assistant Teachers -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/শিপ্রা-চক্রবর্তী.jpg" 
                                 alt="শিপ্রা চক্রবর্তী" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব শিপ্রা চক্রবর্তী</span>
                            <span class="lang-en">Ms. Shipra Chakraborty</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (বাংলা)</span>
                            <span class="lang-en">Assistant Teacher (Bengali)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01924936678</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">chakrabortyshipra367@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/বিশ্বজিৎ-দাস.jpg" 
                                 alt="বিশ্বজিৎ দাস" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব বিশ্বজিৎ দাস</span>
                            <span class="lang-en">Mr. Bishwajit Das</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (ইংরেজি)</span>
                            <span class="lang-en">Assistant Teacher (English)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01912-197552</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">bishwajitdas769@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/মাইনুদ্দীন-সরকার.jpeg" 
                                 alt="মাইনউদ্দিন সরকার" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: মাইনউদ্দিন সরকার</span>
                            <span class="lang-en">Mr. Md. Mainuddin Sarkar</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (শারীরিক শিক্ষা)</span>
                            <span class="lang-en">Assistant Teacher (Physical Education)</span>
                        </p>

<div class="space-y-2">
    <div class="flex items-center text-gray-600">
        <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
        </svg>
        <span class="text-sm">01859-444655</span>
    </div>
    <div class="flex items-center text-gray-600">
        <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
        </svg>
        <span class="text-sm break-all">mynuddin.cant.board@gmail.com</span>
    </div>
</div>

						
						
						
						
						
                    </div>
                </div>

				
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/লাবনী-আক্তার.jpeg" 
                                 alt="লাবনী আক্তার" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব লাবনী আক্তার</span>
                            <span class="lang-en">Ms. Laboni Akter</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (কৃষি)</span>
                            <span class="lang-en">Assistant Teacher (Agriculture)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01741-776550</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">labonysau67@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/শারমীন-আক্তার.jpeg" 
                                 alt="শারমীন আক্তার" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব শারমীন আক্তার</span>
                            <span class="lang-en">Ms. Sharmin Akter</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (গার্হস্থ্য বিজ্ঞান)</span>
                            <span class="lang-en">Assistant Teacher (Home Science)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01303-307679</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">sharminmun4@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/নাসির-উদ্দিন.jpeg" 
                                 alt="নাসির উদ্দিন" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মোহাম্মদ নাসির উদ্দিন</span>
                            <span class="lang-en">Mr. Mohammad Nasir Uddin</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (ইসলাম শিক্ষা)</span>
                            <span class="lang-en">Assistant Teacher (Islamic Studies)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01603459030</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">nasiruddinrt1@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/রফিকুল-ইসলাম.jpeg" 
                                 alt="রফিকুল ইসলাম" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: রফিকুল ইসলাম</span>
                            <span class="lang-en">Mr. Md. Rafiqul Islam</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (ভৌত বিজ্ঞান)</span>
                            <span class="lang-en">Assistant Teacher (Physics)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01912-127725</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">rafiq2500islam@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/মো.-মাহাবুব-আলম.jpeg" 
                                 alt="মাহাবুব আলম" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো. মাহাবুব আলম</span>
                            <span class="lang-en">Mr. Md. Mahabub Alam</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (গণিত)</span>
                            <span class="lang-en">Assistant Teacher (Mathematics)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01748-012584</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">mahabub.math.iu@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/জাফর-খান.jpeg" 
                                 alt="জাফর খান" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: জাফর খান</span>
                            <span class="lang-en">Mr. Md. Jafar Khan</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক (তথ্য ও যোগাযোগ প্রযুক্তি)</span>
                            <span class="lang-en">Assistant Teacher (ICT)</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01750-589731</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">khanmdjafar92@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/নয়ন-কুমার-অধিকারী.jpeg" 
                                 alt="নয়ন কুমার অধিকারী" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব নয়ন কুমার অধিকারী</span>
                            <span class="lang-en">Mr. Nayan Kumar Adhikari</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">সহকারী শিক্ষক</span>
                            <span class="lang-en">Assistant Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01912-074881</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">nayan.finearts@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Added all junior teachers with correct information -->
                <!-- Junior Teachers Section -->
                <div class="col-span-full">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষকবৃন্দ</span>
                            <span class="lang-en">Junior Teachers</span>
                        </h2>
                        <div class="w-24 h-1 bg-college-accent mx-auto rounded-full"></div>
                    </div>
                </div>

                <!-- Junior Teacher 1 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/লস্কর-নাজমুল-আলম.jpeg?height=400&width=320" 
                                 alt="লস্কর নাজমুল আলম" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব লস্কর নাজমুল আলম</span>
                            <span class="lang-en">Mr. Laskar Nazmul Alam</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01911330422</span>
                            </div>

							
							<div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                                <span class="text-sm break-all">laskernazmulalam@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 2 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/নীলিমা-নাজনীন-নাহার.jpg?height=400&width=320" 
                                 alt="নীলিমা নাজনীন নাহার" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব নীলিমা নাজনীন নাহার</span>
                            <span class="lang-en">Ms. Nilima Naznin Nahar</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01912-636496</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">neelemaliza89@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 3 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/মো-সাইফুল-ইসলাম.jpg?height=400&width=320" 
                                 alt="সাইফুল ইসলাম" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: সাইফুল ইসলাম</span>
                            <span class="lang-en">Mr. Md. Saiful Islam</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01777-901403</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">sayful95sara@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 4 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/আজমিন-নাহার-আলো.jpeg?height=400&width=320" 
                                 alt="আজমীন নাহার আলো" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব আজমীন নাহার আলো</span>
                            <span class="lang-en">Ms. Azmin Nahar Alo</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01679-613144</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">azminnaharalow@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 5 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/মো-আমীর-হোসাইন.jpeg?height=400&width=320" 
                                 alt="আমীর হোসাইন" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: আমীর হোসাইন</span>
                            <span class="lang-en">Mr. Md. Amir Hossain</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01917-267541</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">mramir13402185@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 6 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/মোছা-আক্তারুন-নেছা-scaled.jpg?height=400&width=320" 
                                 alt="আক্তারুন নেছা" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মোছা: আক্তারুন নেছা</span>
                            <span class="lang-en">Ms. Mosa Aktarun Nesa</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01518-394900</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">aktarunqnu@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior Teacher 7 -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/ওসমান-গনি-সাদ্দাম.jpeg?height=400&width=320" 
                                 alt="ওসমান গণি সাদ্দাম" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: ওসমান গণি সাদ্দাম</span>
                            <span class="lang-en">Mr. Md. Osman Goni Saddam</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">জুনিয়র শিক্ষক</span>
                            <span class="lang-en">Junior Teacher</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01949-708505</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="text-sm break-all">osmangoniakgbd@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Assistant -->
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="relative overflow-hidden">
                        <div class="w-full aspect-[4/5] bg-gray-100 overflow-hidden">
                            <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/09/মো-শহিদুল-ইসলাম-ফরাজী.jpeg.jpg" 
                                 alt="শহিদুল ইসলাম ফরাজী" 
                                 class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <span class="lang-bn">জনাব মো: শহিদুল ইসলাম ফরাজী</span>
                            <span class="lang-en">Mr. Md. Shahidul Islam Forazi</span>
                        </h3>
                        <p class="text-college-accent font-medium mb-4">
                            <span class="lang-bn">অফিস সহায়ক</span>
                            <span class="lang-en">Office Assistant</span>
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="text-sm">01735-505928</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


 

</main>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 1s ease-out;
}

.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}
</style>

<?php get_footer(); ?>