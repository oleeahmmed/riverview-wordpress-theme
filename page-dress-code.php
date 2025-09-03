<?php
/**
 * Template Name: Dress Code
 *
 * This is the template for the Dress Code page.
 *
 * @package ChittagongIdealCollege
 */

get_header();
?>

<main id="primary" class="site-main bg-college-content py-16">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header matching page-contact.php -->
        <header class="page-header bg-gradient-to-r from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-12 mb-20 text-center transform transition-all duration-500 hover:scale-[1.02] border border-college-accent/20">
            <h1 class="page-title text-6xl font-extrabold mb-6 bg-gradient-to-r from-college-accent to-yellow-400 bg-clip-text text-transparent">
                <span class="lang-bn">পোশাক কোড</span>
                <span class="lang-en">Dress Code</span>
            </h1>
            <div class="archive-description text-xl leading-relaxed opacity-90 max-w-4xl mx-auto">
                <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুলের ছাত্র-ছাত্রীদের জন্য নির্ধারিত পোশাক কোড নীচে দেওয়া হল। গ্রীষ্মকালীন এবং শীতকালীন ইউনিফর্মের বিস্তারিত বিবরণ এবং ছবি দেখুন।</span>
                <span class="lang-en">Below is the prescribed dress code for students of Riverview Cantonment Board School. View the detailed descriptions and images of summer and winter uniforms.</span>
            </div>
        </header>

        <!-- Boys Uniform Section (Full-width Row) -->
        <section class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center border-b-2 border-college-accent pb-4 flex items-center justify-center">
                <svg class="w-8 h-8 mr-3 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="lang-bn">ছেলেদের ইউনিফর্ম (নার্সারি-দ্বাদশ শ্রেণি)</span>
                <span class="lang-en">Boys' Uniform (Nursery-Class XII)</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Boys Summer Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">গ্রীষ্মকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Summer Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/school-dress-boy.png" alt="ছেলেদের গ্রীষ্মকালীন ইউনিফর্ম / Boys' Summer Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">হাফ হাতা শার্ট: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Half sleeve shirt: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ</span> <span class="lang-en">Shoulder flap</span></li>
                        <li><span class="lang-bn">দুই পাশে বুকের পকেট সহ ফ্ল্যাপ</span> <span class="lang-en">Flap with chest pocket on both sides</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">ফুল প্যান্ট: নেভি ব্লু (নার্সারি থেকে দ্বিতীয় শ্রেণি হাফ প্যান্ট)</span> <span class="lang-en">Full pants: Navy blue (Nursery to Class II half pants)</span></li>
                        <li><span class="lang-bn">ক্যাডস (একাদশ-দ্বাদশ শ্রেণি কালো জুতা)</span> <span class="lang-en">Cades (Class XI-XII black shoes)</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">বেল্ট</span> <span class="lang-en">Belt</span></li>
                    </ul>
                </div>
                <!-- Boys Winter Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">শীতকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Winter Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/school-dress-boy.png" alt="ছেলেদের শীতকালীন ইউনিফর্ম / Boys' Winter Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">ফুল হাতা শার্ট: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Full sleeve shirt: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ</span> <span class="lang-en">Shoulder flap</span></li>
                        <li><span class="lang-bn">দুই পাশে বুকের পকেট সহ ফ্ল্যাপ</span> <span class="lang-en">Flap with chest pocket on both sides</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">ফুল প্যান্ট: নেভি ব্লু (নার্সারি থেকে দ্বিতীয় শ্রেণি হাফ প্যান্ট)</span> <span class="lang-en">Full pants: Navy blue (Nursery to Class II half pants)</span></li>
                        <li><span class="lang-bn">ক্যাডস (একাদশ-দ্বাদশ শ্রেণি কালো জুতা)</span> <span class="lang-en">Cades (Class XI-XII black shoes)</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">সোয়েটার: নেভি ব্লু ফুল হাতা “ভি” নেক</span> <span class="lang-en">Sweater: Navy blue full sleeve “V” neck</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Girls Uniform Section (Nursery–Class II, Full-width Row) -->
        <section class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center border-b-2 border-college-accent pb-4 flex items-center justify-center">
                <svg class="w-8 h-8 mr-3 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="lang-bn">মেয়েদের ইউনিফর্ম (নার্সারি-দ্বিতীয় শ্রেণি)</span>
                <span class="lang-en">Girls' Uniform (Nursery–Class II)</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Girls Nursery–Class II Summer Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">গ্রীষ্মকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Summer Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের নার্সারি-দ্বিতীয় শ্রেণি গ্রীষ্মকালীন ইউনিফর্ম / Girls' Nursery–Class II Summer Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">হাফ হাতা ফ্রক: আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Half sleeve frock: Sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ</span> <span class="lang-en">Shoulder flap</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">হাফ প্যান্ট: নেভি ব্লু</span> <span class="lang-en">Half pants: Navy blue</span></li>
                        <li><span class="lang-bn">ক্যাডস</span> <span class="lang-en">Cades</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                    </ul>
                </div>
                <!-- Girls Nursery–Class II Winter Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">শীতকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Winter Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের নার্সারি-দ্বিতীয় শ্রেণি শীতকালীন ইউনিফর্ম / Girls' Nursery–Class II Winter Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">ফুল হাতা ফ্রক: আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Full sleeve frock: Sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ – বেবি কলার</span> <span class="lang-en">Shoulder flap – baby collar</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">হাফ প্যান্ট: নেভি ব্লু</span> <span class="lang-en">Half pants: Navy blue</span></li>
                        <li><span class="lang-bn">ক্যাডস</span> <span class="lang-en">Cades</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">সোয়েটার: নেভি ব্লু ফুল হাতা কলার সহ</span> <span class="lang-en">Sweater: Navy blue full sleeve with collar</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Girls Uniform Section (Class III–V, Full-width Row) -->
        <section class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center border-b-2 border-college-accent pb-4 flex items-center justify-center">
                <svg class="w-8 h-8 mr-3 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="lang-bn">মেয়েদের ইউনিফর্ম (তৃতীয়-পঞ্চম শ্রেণি)</span>
                <span class="lang-en">Girls' Uniform (Class III–V)</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Girls Class III–V Summer Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">গ্রীষ্মকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Summer Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের তৃতীয়-পঞ্চম শ্রেণি গ্রীষ্মকালীন ইউনিফর্ম / Girls' Class III–V Summer Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">ফ্রক: হাফ/কোয়ার্টার হাতা, আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Frock: Half/quarter sleeve, sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ – বেবি কলার ও দোপাট্টা</span> <span class="lang-en">Shoulder flap – baby collar with dupatta</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">সালোয়ার: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Salwar: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">ক্যাডস (একাদশ-দ্বাদশ শ্রেণি কালো জুতা)</span> <span class="lang-en">Cades (Class XI–XII black shoes)</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">স্কার্ফ: লম্বা সাদা</span> <span class="lang-en">Scarf: Long white</span></li>
                    </ul>
                </div>
                <!-- Girls Class III–V Winter Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">শীতকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Winter Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের তৃতীয়-পঞ্চম শ্রেণি শীতকালীন ইউনিফর্ম / Girls' Class III–V Winter Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">ফুল হাতা ফ্রক: আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Full sleeve frock: Sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ – বেবি কলার ও দোপাট্টা</span> <span class="lang-en">Shoulder flap – baby collar with dupatta</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">সালোয়ার: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Salwar: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">ক্যাডস</span> <span class="lang-en">Cades</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">স্কার্ফ: লম্বা সাদা</span> <span class="lang-en">Scarf: Long white</span></li>
                        <li><span class="lang-bn">সোয়েটার: নেভি ব্লু ফুল হাতা কলার সহ</span> <span class="lang-en">Sweater: Navy blue full sleeve with collar</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Girls Uniform Section (Class VI–XII, Full-width Row) -->
        <section class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center border-b-2 border-college-accent pb-4 flex items-center justify-center">
                <svg class="w-8 h-8 mr-3 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="lang-bn">মেয়েদের ইউনিফর্ম (ষষ্ঠ-দ্বাদশ শ্রেণি)</span>
                <span class="lang-en">Girls' Uniform (Class VI–XII)</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Girls Class VI–XII Summer Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">গ্রীষ্মকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Summer Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের ষষ্ঠ-দ্বাদশ শ্রেণি গ্রীষ্মকালীন ইউনিফর্ম / Girls' Class VI–XII Summer Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">কামিজ: হাফ/কোয়ার্টার হাতা, আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Kamiz: Half/quarter sleeve, sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ – বেবি কলার ও দোপাট্টা</span> <span class="lang-en">Shoulder flap – baby collar with dupatta</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">সালোয়ার: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Salwar: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">ক্যাডস</span> <span class="lang-en">Cades</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">স্কার্ফ: লম্বা সাদা</span> <span class="lang-en">Scarf: Long white</span></li>
                        <li><span class="lang-bn">এপ্রোন: সাদা, ফুল হাতা তিন-চতুর্থাংশ এপ্রোন</span> <span class="lang-en">Apron: White, full sleeve three-quarters apron</span></li>
                    </ul>
                </div>
                <!-- Girls Class VI–XII Winter Uniform Card -->
                <div class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
                    <h3 class="text-xl font-semibold text-college-accent mb-4">
                        <span class="lang-bn">শীতকালীন ইউনিফর্ম</span>
                        <span class="lang-en">Winter Uniform</span>
                    </h3>
                    <img src="https://rvcbs.edu.bd/wp-content/uploads/2025/08/girldress.png" alt="মেয়েদের ষষ্ঠ-দ্বাদশ শ্রেণি শীতকালীন ইউনিফর্ম / Girls' Class VI–XII Winter Uniform" class="w-full aspect-[4/3] object-contain max-h-64 mx-auto bg-gray-100 rounded-xl mb-4">
                    <ul class="list-disc pl-6 space-y-2 text-base">
                        <li><span class="lang-bn">কামিজ: ফুল হাতা, আকাশী নীল ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Kamiz: Full sleeve, sky blue 65x35 tetron</span></li>
                        <li><span class="lang-bn">কাঁধের ফ্ল্যাপ – বেবি কলার ও দোপাট্টা</span> <span class="lang-en">Shoulder flap – baby collar with dupatta</span></li>
                        <li><span class="lang-bn">ছবিসহ পরিচয়পত্র</span> <span class="lang-en">Identity card with photograph</span></li>
                        <li><span class="lang-bn">সালোয়ার: সাদা ৬৫x৩৫ টেট্রন</span> <span class="lang-en">Salwar: White 65x35 tetron</span></li>
                        <li><span class="lang-bn">ক্যাডস (একাদশ-দ্বাদশ শ্রেণি কালো জুতা)</span> <span class="lang-en">Cades (Class XI–XII black shoes)</span></li>
                        <li><span class="lang-bn">মোজা: সাধারণ সাদা</span> <span class="lang-en">Socks: Plain white</span></li>
                        <li><span class="lang-bn">স্কার্ফ: লম্বা সাদা</span> <span class="lang-en">Scarf: Long white</span></li>
                        <li><span class="lang-bn">সোয়েটার: নেভি ব্লু ফুল হাতা কলার সহ</span> <span class="lang-en">Sweater: Navy blue full sleeve with collar</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Epaulette Note Section -->
        <section class="bg-gradient-to-br from-college-header to-college-nav text-college-text-light rounded-2xl shadow-2xl p-8 border border-college-accent/20 transform transition-all duration-500 hover:translate-y-[-8px] hover:shadow-3xl">
            <h3 class="text-2xl font-bold mb-6 flex items-center justify-center">
                <svg class="w-6 h-6 mr-3 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="lang-bn">বিশেষ নোট</span>
                <span class="lang-en">Special Note</span>
            </h3>
            <div class="text-base bg-college-dark/30 p-6 rounded-xl border border-college-accent/10">
                <p>
                    <span class="lang-bn">ছাত্র-ছাত্রীদের তাদের হাউসের নির্ধারিত রঙের এপোলেট কাঁধে ব্যবহার করতে হবে।</span>
                    <span class="lang-en">Students will have to use epaulettes of the prescribed colors of their houses on the shoulder.</span>
                </p>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();
?>