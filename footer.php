<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ChittagongIdealCollege
 */

// থিম সেটিংস লোড করুন
$college_settings = get_option('chittagong_ideal_college_theme_settings');
?>

<style>
.fab-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0s linear 0.3s;
}

.fab-container.active {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease;
}

.fab-main {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #84cc16, #65a30d);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 25px rgba(132, 204, 22, 0.4);
    cursor: pointer;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
}

.fab-main:hover {
    transform: scale(1.1) translateY(-2px);
    box-shadow: 0 12px 35px rgba(132, 204, 22, 0.6);
}

.fab-sub {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px) scale(0.8);
    transition: transform 0.4s ease-out, opacity 0.3s ease;
}

.fab-container.active .fab-sub {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.fab-sub:nth-child(1) { transition-delay: 0.1s; }
.fab-sub:nth-child(2) { transition-delay: 0.15s; }
.fab-sub:nth-child(3) { transition-delay: 0.2s; }

.fab-whatsapp {
    background: #25D366;
}

.fab-phone {
    background: #075985;
}

.fab-email {
    background: #0f766e;
}

.fab-sub:hover {
    transform: scale(1.1) translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
}

.fab-tooltip {
    position: absolute;
    right: 60px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    pointer-events: none;
}

.fab-sub:hover .fab-tooltip {
    opacity: 1;
    visibility: visible;
    right: 65px;
}

.fab-tooltip::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 100%;
    transform: translateY(-50%);
    border: 5px solid transparent;
    border-left-color: rgba(0, 0, 0, 0.8);
}

/* Back to Top Button */
#back-to-top {
    position: fixed;
    bottom: 20px;
    right: 100px;
    background: #164e63;
    border-bottom: 4px solid #f59e0b;
    color: #e2e8f0;
    padding: 12px;
    border-radius: 50%;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    cursor: pointer;
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    z-index: 1000;
}

#back-to-top:hover {
    transform: scale(1.1) translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
}

#back-to-top.visible {
    opacity: 1;
    visibility: visible;
}
</style>

<div class="fab-container" id="fabContainer">
    <div class="fab-sub fab-whatsapp" onclick="openWhatsApp()">
  <svg xmlns="http://www.w3.org/2000/svg"
       viewBox="0 0 16 16"
       class="w-5 h-5 text-white"
       fill="currentColor"
       role="img" aria-label="WhatsApp">
    <path d="M13.601 2.326A7.88 7.88 0 0 0 8.005 0C3.584 0 .077 3.508.077 7.828c0 1.377.36 2.716 1.043 3.896L0 16l4.3-1.112a7.9 7.9 0 0 0 3.705.943h.003c4.42 0 7.927-3.508 7.927-7.828a7.78 7.78 0 0 0-2.334-5.677zM8.005 14.5a6.43 6.43 0 0 1-3.278-.896l-.235-.14-2.55.66.68-2.487-.153-.256a6.35 6.35 0 0 1-.973-3.343c0-3.54 2.904-6.414 6.515-6.414a6.47 6.47 0 0 1 4.606 1.9 6.32 6.32 0 0 1 1.9 4.515c0 3.54-2.904 6.414-6.515 6.414zm3.63-4.766c-.2-.1-1.18-.58-1.36-.646-.18-.06-.31-.1-.44.1s-.5.647-.62.78c-.12.13-.23.15-.43.05-.2-.1-.83-.31-1.58-.99-.58-.517-.97-1.16-1.08-1.36-.12-.2-.01-.3.09-.4.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.04-.25-.01-.35-.05-.1-.44-1.06-.6-1.45-.16-.39-.32-.34-.44-.35-.11-.01-.25-.01-.38-.01a.73.73 0 0 0-.53.25c-.18.2-.69.67-.69 1.63s.71 1.88.81 2 .14.2.28.32c.14.12.3.3.51.48.2.17.43.37.73.6.36.28.77.54 1.23.73.61.27 1.09.43 1.47.55.62.2 1.19.17 1.64.1.5-.08 1.18-.48 1.35-.94.17-.46.17-.86.12-.94-.05-.08-.18-.13-.38-.23z"/>
  </svg>
  <div class="fab-tooltip">WhatsApp Chat</div>
</div>

    <div class="fab-sub fab-phone" onclick="makeCall()">
        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
        <div class="fab-tooltip">Call Us</div>
    </div>
    <div class="fab-sub fab-email" onclick="sendEmail()">
        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
        </svg>
        <div class="fab-tooltip">Send Email</div>
    </div>
    <div class="fab-main" onclick="toggleFab()">
        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24" id="fabIcon">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>
        </svg>
        <div class="fab-tooltip">Contact Us</div>
    </div>
</div>

<button id="back-to-top" class="fixed bottom-20 right-100px bg-cyan-800 hover:bg-cyan-700 text-college-text-light p-3 rounded-full shadow-lg opacity-0 invisible transition-all duration-300 z-50 border-b-4 border-amber-600">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="arrow-up">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
    </svg>
</button>

<script>
let fabOpen = false;
const fabContainer = document.getElementById('fabContainer');
const fabIcon = document.getElementById('fabIcon');
const backToTop = document.getElementById('back-to-top');

function toggleFab() {
    fabOpen = !fabOpen;
    fabContainer.classList.toggle('active', fabOpen);
    if (fabOpen) {
        fabIcon.innerHTML = '<path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>';
    } else {
        fabIcon.innerHTML = '<path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>';
    }
}

function openWhatsApp() {
    window.open('https://wa.me/<?php echo esc_attr(isset($college_settings['school_phone_en']) ? $college_settings['school_phone_en'] : '1234567890'); ?>?text=Hello! I need assistance.', '_blank');
}

function makeCall() {
    window.open('tel:+<?php echo esc_attr(isset($college_settings['school_phone_en']) ? $college_settings['school_phone_en'] : '1234567890'); ?>', '_self');
}

function sendEmail() {
    window.open('mailto:<?php echo esc_attr(isset($college_settings['school_email']) ? $college_settings['school_email'] : 'info@chittagongideal.edu.bd'); ?>?subject=Inquiry&body=Hello! I need more information.', '_self');
}

// Show/hide FAB and Back to Top based on scroll position
window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        fabContainer.style.opacity = '1';
        fabContainer.style.visibility = 'visible';
        backToTop.classList.add('visible');
    } else {
        fabContainer.style.opacity = '0';
        fabContainer.style.visibility = 'hidden';
        backToTop.classList.remove('visible');
    }
});

// Back to Top functionality
backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Initialize buttons
document.addEventListener('DOMContentLoaded', () => {
    fabContainer.style.transition = 'opacity 0.3s ease, visibility 0s linear 0.3s';
    backToTop.style.transition = 'all 0.3s ease';
});
</script>

<!-- Footer -->
<footer class="bg-college-notice text-stone-400 text-sm pb-4">
    <?php
    // থিম সেটিংস থেকে ডেটা আনুন
    $college_settings = get_option('chittagong_ideal_college_theme_settings');

    // ডিফল্ট মান সেট করুন যদি সেটিংস না থাকে
    $school_name_bn = isset($college_settings['school_name_bn']) ? $college_settings['school_name_bn'] : 'চট্টগ্রাম আদর্শ কলেজ';
    $school_name_en = isset($college_settings['school_name_en']) ? $college_settings['school_name_en'] : 'Chittagong Ideal College';
    $school_address_bn = isset($college_settings['school_address_bn']) ? $college_settings['school_address_bn'] : 'নাসিরাবাদ, চট্টগ্রাম';
    $school_address_en = isset($college_settings['school_address_en']) ? $college_settings['school_address_en'] : 'Nasirabad, Chittagong';
    $school_phone_bn = isset($college_settings['school_phone_bn']) ? $college_settings['school_phone_bn'] : '০১৭৬৯-০৬৯৭০১';
    $school_phone_en = isset($college_settings['school_phone_en']) ? $college_settings['school_phone_en'] : '01769-069701';
    $school_email = isset($college_settings['school_email']) ? $college_settings['school_email'] : 'info@chittagongideal.edu.bd';
    $google_map_embed_url = isset($college_settings['google_map_embed_url']) ? $college_settings['google_map_embed_url'] : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3689.8479073370143!2d91.79731831495508!3d22.35736998530684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30acd8a64dafa8c3%3A0x5045a6fd3d3a3b2a!2sChittagong%20College!5e0!3m2!1sen!2sbd!4v1627555377579!5m2!1sen!2sbd';

    // সোশ্যাল মিডিয়া লিংক
    $facebook_url = isset($college_settings['facebook_url']) ? $college_settings['facebook_url'] : '#';
    $youtube_url = isset($college_settings['youtube_url']) ? $college_settings['youtube_url'] : '#';
    $twitter_url = isset($college_settings['twitter_url']) ? $college_settings['twitter_url'] : '#';
    $linkedin_url = isset($college_settings['linkedin_url']) ? $college_settings['linkedin_url'] : '#';
    ?>
    <div class="bg-college-header border-b-4 border-college-accent py-6">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
          
          <!-- College Info -->
          <div>
            <h3 class="text-lg font-bold mb-2 text-college-text-light">
              <span class="lang-bn"><?php echo esc_html($school_name_bn); ?></span>
              <span class="lang-en"><?php echo esc_html($school_name_en); ?></span>
            </h3>
            <div class="space-y-1 text-college-text-light">
              <p>
                <span class="lang-bn"><?php echo esc_html($school_address_bn); ?></span>
                <span class="lang-en"><?php echo esc_html($school_address_en); ?></span>
              </p>
              <p><strong>
                <span class="lang-bn">ফোন:</span>
                <span class="lang-en">Phone:</span>
              </strong> <span class="lang-bn"><?php echo esc_html($school_phone_bn); ?></span> <span class="lang-en"><?php echo esc_html($school_phone_en); ?></span></p>
              <p><strong>
                <span class="lang-bn">ইমেইল:</span>
                <span class="lang-en">Email:</span>
              </strong> <?php echo esc_html($school_email); ?></p>
            </div>
            <div class="mt-2 flex space-x-1">
              <?php if (!empty($facebook_url) && $facebook_url !== '#') : ?>
              <a href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-8 h-8 bg-college-accent hover:bg-college-accent-dark rounded-full text-college-text-light transition-colors duration-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
              </a>
              <?php endif; ?>
              <?php if (!empty($youtube_url) && $youtube_url !== '#') : ?>
              <a href="<?php echo esc_url($youtube_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-8 h-8 bg-college-accent hover:bg-college-accent-dark rounded-full text-college-text-light transition-colors duration-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm6.204 16.946c-.198.665-.769 1.15-1.455 1.332-1.61.437-8.749.437-10.359 0-.686-.182-1.257-.667-1.455-1.332-.437-1.61-.437-8.749 0-10.359.198-.665.769-1.15 1.455-1.332 1.61-.437 8.749-.437 10.359 0 .686.182 1.257.667 1.455 1.332.437 1.61.437 8.749 0 10.359zM9.999 8.418v7.164l6.002-3.582-6.002-3.582z"/>
                </svg>
              </a>
              <?php endif; ?>
              <?php if (!empty($twitter_url) && $twitter_url !== '#') : ?>
              <a href="<?php echo esc_url($twitter_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-8 h-8 bg-college-accent hover:bg-college-accent-dark rounded-full text-college-text-light transition-colors duration-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.594 0-6.492 2.901-6.492 6.492 0 .509.058 1.007.163 1.49-5.407-.272-10.187-2.868-13.387-6.848-.568.974-.898 2.1-.898 3.313 0 2.278 1.159 4.287 2.919 5.465-.85-.025-1.65-.262-2.35-.615v.08c0 3.15 2.24 5.786 5.21 6.39-.54.148-1.107.23-1.69.23-.414 0-.814-.04-1.202-.115.834 2.57 3.254 4.474 6.13 4.526-2.227 1.748-5.027 2.787-8.093 2.787-.53 0-1.05-.031-1.56-.092 2.874 1.817 6.292 2.872 9.957 2.872 11.954 0 18.46-9.916 18.46-18.46 0-.281-.006-.562-.018-.842.805-.583 1.503-1.305 2.053-2.127z"/>
                </svg>
              </a>
              <?php endif; ?>
              <?php if (!empty($linkedin_url) && $linkedin_url !== '#') : ?>
              <a href="<?php echo esc_url($linkedin_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-8 h-8 bg-college-accent hover:bg-college-accent-dark rounded-full text-college-text-light transition-colors duration-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.153V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm-.008 13.012H8.91V9H5.33c0 .008-.004.01-.008.012v11.433z"/>
                </svg>
              </a>
              <?php endif; ?>
            </div>
          </div>

          <!-- Quick Links -->
          <div>
            <h3 class="text-lg font-bold mb-2 text-college-text-light">
              <span class="lang-bn">দ্রুত লিংক</span>
              <span class="lang-en">Quick Links</span>
            </h3>
            <ul class="space-y-1 text-college-text-light">
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
                  <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
                  <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
                </svg>
                <a href="<?php echo esc_url(get_site_url(null, '/about-us/')); ?>" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">আমাদের সম্পর্কে</span>
                  <span class="lang-en">About Us</span>
                </a>
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
                  <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
                  <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
                </svg>
                <a href="<?php echo esc_url(get_post_type_archive_link('notice')); ?>" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">সকল নোটিশ</span>
                  <span class="lang-en">All Notices</span>
                </a>
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
                  <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
                  <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
                </svg>
                <a href="<?php echo esc_url(get_site_url(null, '/teachers/')); ?>" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">শিক্ষক-কর্মচারী</span>
                  <span class="lang-en">Faculty & Staff</span>
                </a>
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
                  <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
                  <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
                </svg>
                <a href="<?php echo esc_url(get_site_url(null, '/admission/')); ?>" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">ভর্তি তথ্য</span>
                  <span class="lang-en">Admission Info</span>
                </a>
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
                  <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
                  <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
                </svg>
                <a href="<?php echo esc_url(get_site_url(null, '/contact/')); ?>" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">যোগাযোগ</span>
                  <span class="lang-en">Contact Us</span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Important External Links -->
          <div>
            <h3 class="text-lg font-bold mb-2 text-college-text-light">
              <span class="lang-bn">গুরুত্বপূর্ণ লিংক</span>
              <span class="lang-en">Important Links</span>
            </h3>
            <ul class="space-y-1 text-college-text-light">
<li class="flex items-center">
  <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="external-link">
    <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
    <polyline points="15 3 21 3 21 9"></polyline>
    <line x1="10" y1="14" x2="21" y2="3"></line>
  </svg>
  <a href="https://dhakaeducationboard.gov.bd" target="_blank" rel="noopener noreferrer" class="hover:text-college-accent transition-colors duration-300 text-sm">
    <span class="lang-bn">ঢাকা শিক্ষাবোর্ড</span>
    <span class="lang-en">Dhaka Education Board</span>
  </a>
</li>
<li class="flex items-center">
  <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="external-link">
    <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
    <polyline points="15 3 21 3 21 9"></polyline>
    <line x1="10" y1="14" x2="21" y2="3"></line>
  </svg>
  <a href="https://www.moedu.gov.bd/" target="_blank" rel="noopener noreferrer" class="hover:text-college-accent transition-colors duration-300 text-sm">
    <span class="lang-bn">শিক্ষা মন্ত্রণালয়</span>
    <span class="lang-en">Ministry of Education</span>
  </a>
</li>

              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="external-link">
                  <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
                  <polyline points="15 3 21 3 21 9"></polyline>
                  <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
                <a href="https://www.dshe.gov.bd/" target="_blank" rel="noopener noreferrer" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">মাধ্যমিক ও উচ্চশিক্ষা অধিদপ্তর</span>
                  <span class="lang-en">Directorate of Secondary & Higher Education</span>
                </a>
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="external-link">
                  <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
                  <polyline points="15 3 21 3 21 9"></polyline>
                  <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
                <a href="http://www.nctb.gov.bd/" target="_blank" rel="noopener noreferrer" class="hover:text-college-accent transition-colors duration-300 text-sm">
                  <span class="lang-bn">জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড</span>
                  <span class="lang-en">National Curriculum & Textbook Board</span>
                </a>
              </li>
            </ul>
          </div>
        
          
          <!-- Map Section -->
          <div>
              <h3 class="text-lg font-bold mb-2 text-college-text-light">
                  <span class="lang-bn">আমাদের অবস্থান</span>
                  <span class="lang-en">Our Location</span>
              </h3>
              <?php if (!empty($google_map_embed_url)) : ?>
                <iframe src="<?php echo esc_url($google_map_embed_url); ?>" class="w-full h-40 border border-stone-400 p-1"
                  loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              <?php else : ?>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3653.642591900043!2d90.42674507424005!3d23.688736178712503!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b985ed15f385%3A0x60180145dc17c017!2z4Kaw4Ka_4Kat4Ka-4Kaw4Kat4Ka_4KaJIOCmleCnjeCmr-CmvuCmqOCnjeCmn-CmqOCmruCnh-CmqOCnjeCmnyDgpqzgp4vgprDgp43gpqEg4Ka44KeN4KaV4KeB4Kay!5e0!3m2!1sen!2sbd!4v1754498361943!5m2!1sen!2sbd" class="w-full h-40 border border-stone-400 p-1"
                  loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              <?php endif; ?>
          </div>

        </div>
      </div>
    </div>
    
    <!-- Copyright -->
    <div class="container mx-auto px-4 py-4 text-center">
      <p class="text-base text-college-text-light">
        <span class="lang-bn">© কপিরাইট ২০২৫  । সকল অধিকার সংরক্ষিত। রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল। ডিজাইন ও ডেভেলপমেন্ট: <a href="https://ezydream.com/">Ezydream Limited</a></span>
      </p>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>