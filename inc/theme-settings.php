<?php
/**
* Chittagong Ideal College Theme Settings
*
* এই ফাইলটি থিমের কাস্টম সেটিংস অপশন যোগ করার জন্য ব্যবহৃত হয়।
* এখানে স্কুলের নাম, লোগো, চেয়ারম্যান ও অধ্যক্ষের তথ্য ইত্যাদি ম্যানেজ করা যাবে।
*
* @package ChittagongIdealCollege
*/

// থিম সেটিংস পেজ যোগ করুন
function chittagong_ideal_college_add_theme_page() {
  add_menu_page( // add_theme_page এর পরিবর্তে add_menu_page ব্যবহার করা হয়েছে
      __('College Settings', 'chittagong-ideal-college'), // পেজের টাইটেল
      __('College Settings', 'chittagong-ideal-college'), // মেনু টাইটেল
      'manage_options', // এই পেজ অ্যাক্সেস করার জন্য প্রয়োজনীয় ক্যাপাবিলিটি
      'chittagong-ideal-college-settings', // মেনু স্লাগ
      'chittagong_ideal_college_theme_settings_page_content', // পেজ রেন্ডার করার জন্য কলব্যাক ফাংশন
      'dashicons-building', // মেনু আইকন
      20 // মেনু পজিশন (অন্যান্য মেনুর উপরে দেখানোর জন্য)
  );
}
add_action('admin_menu', 'chittagong_ideal_college_add_theme_page');

// সেটিংস, সেকশন এবং ফিল্ড রেজিস্টার করুন
function chittagong_ideal_college_theme_settings_init() {
  register_setting(
      'chittagong_ideal_college_theme_settings_group', // অপশন গ্রুপ, এটি একটি একক অপশন হিসেবে ডেটা সেভ করবে
      'chittagong_ideal_college_theme_settings', // অপশন নাম (একটি অ্যারে হিসেবে সকল সেটিংস স্টোর করবে)
      'chittagong_ideal_college_sanitize_theme_settings' // স্যানিটাইজ কলব্যাক ফাংশন
  );

  // স্কুল তথ্য সেকশন
  add_settings_section(
      'chittagong_ideal_college_school_info_section', // আইডি
      __('School Information', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_school_info_section_callback', // কলব্যাক ফাংশন
      'chittagong-ideal-college-settings' // পেজ স্লাগ
  );

  add_settings_field(
      'school_name_bn', // আইডি
      __('School Name (Bengali)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // ফিল্ড রেন্ডার করার জন্য কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_name_bn',
          'field_name' => 'school_name_bn',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_name_en', // আইডি
      __('School Name (English)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_name_en',
          'field_name' => 'school_name_en',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_logo', // আইডি
      __('School Logo', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_media_upload_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_logo',
          'field_name' => 'school_logo',
      )
  );
  add_settings_field(
      'school_slogan_bn', // নতুন স্লোগান ফিল্ড
      __('School Slogan (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_school_info_section',
      array(
          'label_for' => 'school_slogan_bn',
          'field_name' => 'school_slogan_bn',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_slogan_en', // নতুন স্লোগান ফিল্ড
      __('School Slogan (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_school_info_section',
      array(
          'label_for' => 'school_slogan_en',
          'field_name' => 'school_slogan_en',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_address_bn', // আইডি
      __('School Address (Bengali)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_address_bn',
          'field_name' => 'school_address_bn',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'school_address_en', // আইডি
      __('School Address (English)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_address_en',
          'field_name' => 'school_address_en',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'school_phone_bn', // আইডি
      __('School Phone (Bengali)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_phone_bn',
          'field_name' => 'school_phone_bn',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_phone_en', // আইডি
      __('School Phone (English)', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_phone_en',
          'field_name' => 'school_phone_en',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'school_email', // আইডি
      __('School Email', 'chittagong-ideal-college'), // টাইটেল
      'chittagong_ideal_college_text_field_callback', // কলব্যাক
      'chittagong-ideal-college-settings', // পেজ স্লাগ
      'chittagong_ideal_college_school_info_section', // সেকশন আইডি
      array(
          'label_for' => 'school_email',
          'field_name' => 'school_email',
          'field_type' => 'email',
      )
  );
  add_settings_field(
      'google_map_embed_url', // নতুন গুগল ম্যাপ ফিল্ড
      __('Google Map Embed URL', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_school_info_section',
      array(
          'label_for' => 'google_map_embed_url',
          'field_name' => 'google_map_embed_url',
          'field_type' => 'textarea', // iframe কোড রাখার জন্য textarea
      )
  );

  // সোশ্যাল মিডিয়া সেকশন
  add_settings_section(
      'chittagong_ideal_college_social_media_section',
      __('Social Media Links', 'chittagong-ideal-college'),
      'chittagong_ideal_college_social_media_section_callback',
      'chittagong-ideal-college-settings'
  );
  add_settings_field(
      'facebook_url',
      __('Facebook URL', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_social_media_section',
      array(
          'label_for' => 'facebook_url',
          'field_name' => 'facebook_url',
          'field_type' => 'url',
      )
  );
  add_settings_field(
      'youtube_url',
      __('YouTube URL', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_social_media_section',
      array(
          'label_for' => 'youtube_url',
          'field_name' => 'youtube_url',
          'field_type' => 'url',
      )
  );
  add_settings_field(
      'twitter_url',
      __('Twitter URL', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_social_media_section',
      array(
          'label_for' => 'twitter_url',
          'field_name' => 'twitter_url',
          'field_type' => 'url',
      )
  );
  add_settings_field(
      'linkedin_url',
      __('LinkedIn URL', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_social_media_section',
      array(
          'label_for' => 'linkedin_url',
          'field_name' => 'linkedin_url',
          'field_type' => 'url',
      )
  );

  // অধ্যক্ষ ও চেয়ারম্যান সেকশন
  add_settings_section(
      'chittagong_ideal_college_management_section',
      __('Principal and Chairman', 'chittagong-ideal-college'),
      'chittagong_ideal_college_management_section_callback',
      'chittagong-ideal-college-settings'
  );

  add_settings_field(
      'chairman_name_bn',
      __('Chairman Name (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'chairman_name_bn',
          'field_name' => 'chairman_name_bn',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'chairman_name_en',
      __('Chairman Name (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'chairman_name_en',
          'field_name' => 'chairman_name_en',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'chairman_photo',
      __('Chairman Photo', 'chittagong-ideal-college'),
      'chittagong_ideal_college_media_upload_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'chairman_photo',
          'field_name' => 'chairman_photo',
      )
  );
  add_settings_field(
      'chairman_message_bn',
      __('Chairman Message (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'chairman_message_bn',
          'field_name' => 'chairman_message_bn',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'chairman_message_en',
      __('Chairman Message (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'chairman_message_en',
          'field_name' => 'chairman_message_en',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'principal_name_bn',
      __('Principal Name (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'principal_name_bn',
          'field_name' => 'principal_name_bn',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'principal_name_en',
      __('Principal Name (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'principal_name_en',
          'field_name' => 'principal_name_en',
          'field_type' => 'text',
      )
  );
  add_settings_field(
      'principal_photo',
      __('Principal Photo', 'chittagong-ideal-college'),
      'chittagong_ideal_college_media_upload_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'principal_photo',
          'field_name' => 'principal_photo',
      )
  );
  add_settings_field(
      'principal_message_bn',
      __('Principal Message (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'principal_message_bn',
          'field_name' => 'principal_message_bn',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'principal_message_en',
      __('Principal Message (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_management_section',
      array(
          'label_for' => 'principal_message_en',
          'field_name' => 'principal_message_en',
          'field_type' => 'textarea',
      )
  );

  // প্রতিষ্ঠান পরিচিতি
  add_settings_section(
      'chittagong_ideal_college_about_section',
      __('About the College', 'chittagong-ideal-college'),
      'chittagong_ideal_college_about_section_callback',
      'chittagong-ideal-college-settings'
  );
  add_settings_field(
      'institution_intro_bn',
      __('Introduction (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_about_section',
      array(
          'label_for' => 'institution_intro_bn',
          'field_name' => 'institution_intro_bn',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'institution_intro_en',
      __('Introduction (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_about_section',
      array(
          'label_for' => 'institution_intro_en',
          'field_name' => 'institution_intro_en',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'permission_recognition_bn',
      __('Permission & Recognition (Bengali)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_about_section',
      array(
          'label_for' => 'permission_recognition_bn',
          'field_name' => 'permission_recognition_bn',
          'field_type' => 'textarea',
      )
  );
  add_settings_field(
      'permission_recognition_en',
      __('Permission & Recognition (English)', 'chittagong-ideal-college'),
      'chittagong_ideal_college_text_field_callback',
      'chittagong-ideal-college-settings',
      'chittagong_ideal_college_about_section',
      array(
          'label_for' => 'permission_recognition_en',
          'field_name' => 'permission_recognition_en',
          'field_type' => 'textarea',
      )
  );
}
add_action('admin_init', 'chittagong_ideal_college_theme_settings_init');

// স্যানিটাইজেশন কলব্যাক ফাংশন
function chittagong_ideal_college_sanitize_theme_settings($input) {
  $output = get_option('chittagong_ideal_college_theme_settings', array());

  // স্কুল তথ্য
  $output['school_name_bn'] = sanitize_text_field($input['school_name_bn']);
  $output['school_name_en'] = sanitize_text_field($input['school_name_en']);
  $output['school_logo'] = esc_url_raw($input['school_logo']);
  $output['school_slogan_bn'] = sanitize_text_field($input['school_slogan_bn']);
  $output['school_slogan_en'] = sanitize_text_field($input['school_slogan_en']);
  $output['school_address_bn'] = sanitize_textarea_field($input['school_address_bn']);
  $output['school_address_en'] = sanitize_textarea_field($input['school_address_en']);
  $output['school_phone_bn'] = sanitize_text_field($input['school_phone_bn']);
  $output['school_phone_en'] = sanitize_text_field($input['school_phone_en']);
  $output['school_email'] = sanitize_email($input['school_email']);
  $output['google_map_embed_url'] = wp_kses_post($input['google_map_embed_url']);

  // সোশ্যাল মিডিয়া
  $output['facebook_url'] = esc_url_raw($input['facebook_url']);
  $output['youtube_url'] = esc_url_raw($input['youtube_url']);
  $output['twitter_url'] = esc_url_raw($input['twitter_url']);
  $output['linkedin_url'] = esc_url_raw($input['linkedin_url']);

  // অধ্যক্ষ ও চেয়ারম্যান
  $output['chairman_name_bn'] = sanitize_text_field($input['chairman_name_bn']);
  $output['chairman_name_en'] = sanitize_text_field($input['chairman_name_en']);
  $output['chairman_photo'] = esc_url_raw($input['chairman_photo']);
  $output['chairman_message_bn'] = sanitize_textarea_field($input['chairman_message_bn']);
  $output['chairman_message_en'] = sanitize_textarea_field($input['chairman_message_en']);
  $output['principal_name_bn'] = sanitize_text_field($input['principal_name_bn']);
  $output['principal_name_en'] = sanitize_text_field($input['principal_name_en']);
  $output['principal_photo'] = esc_url_raw($input['principal_photo']);
  $output['principal_message_bn'] = sanitize_textarea_field($input['principal_message_bn']);
  $output['principal_message_en'] = sanitize_textarea_field($input['principal_message_en']);

  // প্রতিষ্ঠান পরিচিতি
  $output['institution_intro_bn'] = sanitize_textarea_field($input['institution_intro_bn']);
  $output['institution_intro_en'] = sanitize_textarea_field($input['institution_intro_en']);
  $output['permission_recognition_bn'] = sanitize_textarea_field($input['permission_recognition_bn']);
  $output['permission_recognition_en'] = sanitize_textarea_field($input['permission_recognition_en']);

  return $output;
}

// সেকশন কলব্যাক ফাংশন
function chittagong_ideal_college_school_info_section_callback() {
  echo '<p>' . esc_html__('Manage school general information, contact details and other basic information.', 'chittagong-ideal-college') . '</p>';
}

function chittagong_ideal_college_management_section_callback() {
  echo '<p>' . esc_html__('Manage Principal and Chairman information and messages.', 'chittagong-ideal-college') . '</p>';
}

function chittagong_ideal_college_social_media_section_callback() {
  echo '<p>' . esc_html__('Manage social media links.', 'chittagong-ideal-college') . '</p>';
}

function chittagong_ideal_college_about_section_callback() {
  echo '<p>' . esc_html__('Manage college introduction and recognition details.', 'chittagong-ideal-college') . '</p>';
}

// ফিল্ড রেন্ডারিং কলব্যাক
function chittagong_ideal_college_text_field_callback($args) {
  $options = get_option('chittagong_ideal_college_theme_settings');
  $field_name = esc_attr($args['field_name']);
  $field_type = esc_attr($args['field_type']);
  $value = isset($options[$field_name]) ? $options[$field_name] : '';

  if ($field_type === 'textarea') {
      echo '<textarea id="' . $field_name . '" name="chittagong_ideal_college_theme_settings[' . $field_name . ']" class="regular-text w-full h-24">' . esc_textarea($value) . '</textarea>';
  } else {
      echo '<input type="' . $field_type . '" id="' . $field_name . '" name="chittagong_ideal_college_theme_settings[' . $field_name . ']" value="' . esc_attr($value) . '" class="regular-text">';
  }
  if ($field_name == 'google_map_embed_url') {
      echo '<p class="description">' . esc_html__('Paste the iframe embed code from Google Maps here.', 'chittagong-ideal-college') . '</p>';
  }
}

function chittagong_ideal_college_media_upload_callback($args) {
  $options = get_option('chittagong_ideal_college_theme_settings');
  $field_name = esc_attr($args['field_name']);
  $value = isset($options[$field_name]) ? $options[$field_name] : '';

  echo '<div class="media-uploader-field">';
  echo '<input type="text" id="' . $field_name . '" name="chittagong_ideal_college_theme_settings[' . $field_name . ']" value="' . esc_url($value) . '" class="regular-text chittagong-ideal-college-media-url">';
  echo '<input type="button" class="button button-secondary chittagong-ideal-college-media-upload-button" value="' . esc_attr__('Upload Image', 'chittagong-ideal-college') . '">';
  echo '<br><img src="' . esc_url($value) . '" style="max-width: 150px; height: auto; margin-top: 10px;" class="chittagong-ideal-college-media-preview">';
  echo '</div>';
}

// সেটিংস পেজ রেন্ডার করুন
function chittagong_ideal_college_theme_settings_page_content() {
  ?>
  <div class="wrap">
      <h1><?php esc_html_e('College Settings', 'chittagong-ideal-college'); ?></h1>
      <form method="post" action="options.php">
          <?php
          settings_fields('chittagong_ideal_college_theme_settings_group');
          do_settings_sections('chittagong-ideal-college-settings');
          submit_button();
          ?>
      </form>
  </div>
  <?php
}

// মিডিয়া আপলোডার স্ক্রিপ্ট এনকিউ করুন
function chittagong_ideal_college_enqueue_media_uploader_scripts($hook) {
  // শুধুমাত্র আমাদের সেটিংস পেজে স্ক্রিপ্ট লোড করুন
  // $hook হলো 'toplevel_page_chittagong-ideal-college-settings'
  if ('toplevel_page_chittagong-ideal-college-settings' !== $hook) {
      return;
  }

  // ওয়ার্ডপ্রেস মিডিয়া আপলোডার লাইব্রেরি লোড করুন
  wp_enqueue_media();

  // কাস্টম মিডিয়া আপলোডার স্ক্রিপ্ট লোড করুন
  wp_enqueue_script(
      'chittagong-ideal-college-media-uploader',
      get_template_directory_uri() . '/assets/js/theme-media-uploader.js',
      array('jquery', 'wp-media'), // 'wp-media' ডিপেন্ডেন্সি হিসেবে যোগ করা হয়েছে
      '1.0.0',
      true
  );
}
add_action('admin_enqueue_scripts', 'chittagong_ideal_college_enqueue_media_uploader_scripts');

/**
 * Get bilingual phone number based on current language
 */
function get_school_phone() {
    $settings = get_option('chittagong_ideal_college_theme_settings', array());
    $current_lang = isset($_COOKIE['site_language']) ? $_COOKIE['site_language'] : 'bn';
    
    if ($current_lang === 'en' && !empty($settings['school_phone_en'])) {
        return $settings['school_phone_en'];
    } elseif (!empty($settings['school_phone_bn'])) {
        return $settings['school_phone_bn'];
    }
    
    // Fallback to either available phone number
    return $settings['school_phone_en'] ?? $settings['school_phone_bn'] ?? '';
}

/**
 * Display bilingual phone field with labels
 */
function display_bilingual_phone() {
    $phone = get_school_phone();
    if (!empty($phone)) {
        echo '<p><strong>';
        echo '<span class="lang-bn">ফোন:</span>';
        echo '<span class="lang-en">Phone:</span>';
        echo '</strong> ' . esc_html($phone) . '</p>';
    }
}
