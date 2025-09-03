<?php
/**
 * Template Name: Principal Message Page
 * Description: A custom page template for displaying the Principal's message
 */

get_header(); ?>

<main class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-college-header to-blue-800 text-white py-16 md:py-24">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">
                প্রধান শিক্ষকের বাণী
            </h1>
            <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto">
                রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল
            </p>
            <div class="mt-8 w-24 h-1 bg-college-accent mx-auto rounded-full"></div>
        </div>
    </section>

    <!-- Principal Profile Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Principal Image -->
                    <div class="text-center lg:text-left">
                        <div class="relative inline-block">
                            <div class="w-80 h-80 mx-auto lg:mx-0 rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-college-header to-blue-600">
                                <img src="/placeholder.svg?height=320&width=320" 
                                     alt="রবীন্দ্রনাথ দাস - প্রধান শিক্ষক" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="absolute -bottom-4 -right-4 bg-college-accent text-white p-4 rounded-xl shadow-lg">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Principal Info -->
                    <div class="space-y-6">
                        <div class="bg-gradient-to-r from-college-header/10 to-blue-100 p-8 rounded-2xl">
                            <h2 class="text-3xl md:text-4xl font-bold text-college-header mb-4">
                                রবীন্দ্রনাথ দাস
                            </h2>
                            <p class="text-xl text-gray-700 mb-4">প্রধান শিক্ষক</p>
                            <p class="text-lg text-gray-600">
                                রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল<br>
                                পোস্তগোলা, ঢাকা
                            </p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-college-accent">
                                <h3 class="font-semibold text-college-header mb-2">শিক্ষার দর্শন</h3>
                                <p class="text-gray-600 text-sm">জ্ঞানই শক্তি, নৈতিকতাই প্রাণ</p>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
                                <h3 class="font-semibold text-college-header mb-2">লক্ষ্য</h3>
                                <p class="text-gray-600 text-sm">আলোকিত প্রজন্ম গঠন</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Message Content Section -->
    <section class="py-16 bg-gradient-to-br from-slate-50 to-blue-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Greeting -->
                <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 mb-8">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl md:text-3xl font-bold text-college-header mb-4">
                            প্রিয় শিক্ষার্থী, সম্মানিত অভিভাবক ও প্রিয় সহকর্মীবৃন্দ,
                        </h3>
                        <div class="w-16 h-1 bg-college-accent mx-auto rounded-full"></div>
                    </div>

                    <!-- Main Message -->
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-6">
                        <p class="text-lg md:text-xl leading-relaxed">
                            মানব জীবনের মহিমা শিক্ষা দ্বারা বিকশিত হয়। শিক্ষা আমাদের শুধু জ্ঞানের দ্বার উন্মোচন করে না, বরং শাণিত করে বুদ্ধিকে, পরিশুদ্ধ করে চরিত্রকে, এবং প্রজ্বলিত করে মানবতার অনন্ত শিখা। যে জাতি শিক্ষায় সমৃদ্ধ, সে জাতি ইতিহাসের অমর পাতায় নিজের স্থান করে নেয়—গৌরব, প্রজ্ঞা ও সাফল্যের উজ্জ্বল অক্ষরে।
                        </p>

                        <p class="text-lg md:text-xl leading-relaxed">
                            আমাদের এই বিদ্যালয় কেবল একটি শিক্ষালয় নয়; এটি স্বপ্নের নন্দনকানন, যেখানে প্রতিটি শিক্ষার্থীকে আমরা গড়ে তুলি সৎ, সাহসী, ন্যায়পরায়ণ ও দেশপ্রেমিক নাগরিক হিসেবে। এখানে আমরা বিশ্বাস করি—জ্ঞানই শক্তি, নৈতিকতাই শক্তির প্রাণ, আর মানবতা সেই শক্তির চূড়ান্ত মহিমা।
                        </p>

                        <p class="text-lg md:text-xl leading-relaxed">
                            অভিভাবকগণ, আপনাদের সহযোগিতা আমাদের যাত্রাপথকে করবে দৃঢ় ও গতিশীল। পরিবার ও বিদ্যালয়ের যৌথ প্রচেষ্টায়ই গড়ে উঠবে আগামী দিনের আলোকিত প্রজন্ম, যারা শুধু নিজেদের নয়, সমগ্র জাতির জন্য হবে আশীর্বাদস্বরূপ।
                        </p>

                        <p class="text-lg md:text-xl leading-relaxed">
                            আসুন, আমরা সবাই মিলে শিক্ষা, সততা ও মানবতার পতাকা উঁচিয়ে ধরি এবং আলোকিত ভবিষ্যতের দিকে দৃপ্ত পদক্ষেপে এগিয়ে যাই।
                        </p>
                    </div>
                </div>

                <!-- Inspirational Poem -->
                <div class="bg-gradient-to-r from-college-header to-blue-800 text-white rounded-2xl shadow-xl p-8 md:p-12 mb-8">
                    <div class="text-center">
                        <svg class="w-12 h-12 mx-auto mb-6 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                        
                        <div class="text-xl md:text-2xl leading-relaxed space-y-4 font-medium">
                            <p>"শিক্ষার আলোয় গড়বো জীবন,</p>
                            <p>মানবতার পথে রাখবো পা;</p>
                            <p>আলোকিত হবো জ্ঞানের শিখায়,</p>
                            <p>উজ্জ্বল হবে দেশ-মা।"</p>
                        </div>
                    </div>
                </div>

                <!-- Core Values -->
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-college-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-college-accent" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-college-header mb-2">শ্রেষ্ঠত্ব</h4>
                        <p class="text-gray-600 text-sm">জ্ঞান ও নৈতিকতায় উৎকর্ষতা</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-blue-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-college-header mb-2">মানবতা</h4>
                        <p class="text-gray-600 text-sm">সেবা ও সহানুভূতির মনোভাব</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-college-header mb-2">সততা</h4>
                        <p class="text-gray-600 text-sm">নৈতিক মূল্যবোধ ও চরিত্র গঠন</p>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
                    <h3 class="text-2xl font-bold text-college-header mb-4">
                        আমাদের সাথে যোগ দিন
                    </h3>
                    <p class="text-gray-600 mb-6">
                        শিক্ষা, সততা ও মানবতার পথে একসাথে এগিয়ে চলুন
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="#contact" class="bg-college-header text-white px-8 py-3 rounded-lg hover:bg-college-header/90 transition-colors duration-300 font-medium">
                            যোগাযোগ করুন
                        </a>
                        <a href="#about" class="border-2 border-college-header text-college-header px-8 py-3 rounded-lg hover:bg-college-header hover:text-white transition-colors duration-300 font-medium">
                            আরও জানুন
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
