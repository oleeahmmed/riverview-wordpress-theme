// assets/js/theme-media-uploader.js
jQuery(document).ready(function($){
    // কাস্টম থিম সেটিংসের জন্য মিডিয়া আপলোডার
    $('.chittagong-ideal-college-media-upload-button').on('click', function(e) {
        e.preventDefault();

        var button = $(this);
        var custom_uploader = wp.media({
            title: 'Select Image', // মিডিয়া লাইব্রেরির টাইটেল
            library: {
                type: 'image' // শুধুমাত্র ছবি দেখাবে
            },
            button: {
                text: 'Select Image' // সিলেক্ট বাটনের টেক্সট
            },
            multiple: false // একাধিক ছবি সিলেক্ট করার অনুমতি দেবে না
        }).on('select', function() {
            var attachment = custom_uploader.state().get('selection').first().toJSON();
            button.prev('.chittagong-ideal-college-media-url').val(attachment.url); // URL ইনপুট ফিল্ডে সেট করুন
            button.next('.chittagong-ideal-college-media-preview').html('<img src="' + attachment.url + '" style="max-width:150px; height:auto; display:block; margin-top:10px;" />'); // প্রিভিউ দেখান
        }).open();
    });
});
