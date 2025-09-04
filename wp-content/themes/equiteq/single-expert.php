<?php
/*
Template Post Type: expert
*/
get_header();

$id = get_the_ID();

// Commented out to avoid errors unless this function is defined elsewhere
// $expert = get_expert($id);

// ==========================
// Get ACF custom fields
// ==========================
$profile_image = get_field('profile_image', $id);
$expert_title = get_field('title', $id);
$expert_email = get_field('email', $id);
$contact_no = get_field('contact_no', $id);
$linkedin = get_field('linkedin', $id);
$expert_location = get_field('location', $id);
$industry_expertise = get_field('industry_expertise', $id);

// ==========================
// Handle location (object or ID)
// ==========================
if (is_numeric($expert_location)) {
    $expert_location = get_post($expert_location);
} elseif (is_string($expert_location) && !empty($expert_location)) {
    $unserialized_location = maybe_unserialize($expert_location);
    if (is_numeric($unserialized_location)) {
        $expert_location = get_post($unserialized_location);
    }
}

// ==========================
// Handle industry expertise (array or single ID)
// ==========================
if (is_string($industry_expertise) && !empty($industry_expertise)) {
    $industry_expertise = maybe_unserialize($industry_expertise);
}

$industry_objects = array();
if (is_array($industry_expertise)) {
    foreach ($industry_expertise as $industry_id) {
        if (is_numeric($industry_id)) {
            $industry_objects[] = get_post($industry_id);
        } elseif (is_object($industry_id)) {
            $industry_objects[] = $industry_id;
        }
    }
} elseif (is_numeric($industry_expertise)) {
    $industry_objects[] = get_post($industry_expertise);
}
$industry_expertise = $industry_objects;

// ==========================
// Resolve profile image URL (works for Array, ID, or URL)
// ==========================
$image_url = '';
if ($profile_image) {
    if (is_array($profile_image) && isset($profile_image['url'])) {
        // ACF returning array
        $image_url = $profile_image['url'];
    } elseif (is_numeric($profile_image)) {
        // ACF returning ID
        $image_url = wp_get_attachment_image_url($profile_image, 'medium');
    } elseif (filter_var($profile_image, FILTER_VALIDATE_URL)) {
        // ACF returning direct URL
        $image_url = $profile_image;
    }
}
?>

<section style="padding: 60px 0;">
    <div class="container no-pad-gutters">
        
        <!-- Back to Team Button -->
        <div class="back mb-4 mb-md-5">
            <i class="fa fa-caret-left align-bottom" style="font-size: 22px;" aria-hidden="true"></i> 
            <a href="<?= home_url(); ?>/our-team" class="btn-outline-success text-uppercase px-0 ml-2" style="text-decoration: none; font-weight: bold;">Back to team</a>
        </div>
        
        <div class="row align-items-start">
            
            <!-- ==========================
                 Left Column - Profile Image
            ========================== -->
            <div class="col-md-4 col-lg-3 mb-4">
                <?php if($image_url): ?>
                    <div style="position: relative;">
                        <img src="<?php echo esc_url($image_url); ?>" 
                             alt="<?php the_title_attribute(); ?>" 
                             style="width: 100%; max-width: 300px; border-radius: 50%; aspect-ratio: 1/1; object-fit: cover; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    </div>
                <?php else: ?>
                    <div style="width: 100%; max-width: 300px; height: 300px; border-radius: 50%; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <span style="color: #6c757d; font-size: 18px;">No Image</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- ==========================
                 Right Column - Expert Details
            ========================== -->
            <div class="col-md-8 col-lg-9">
                
                <!-- Expert Name -->
                <h1 style="font-size: 48px; font-weight: bold; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                    <?php the_title(); ?>
                </h1>
                
                <!-- Expert Title -->
                <?php if($expert_title): ?>
                    <h2 style="font-size: 24px; font-weight: 600; color: #34495e; margin-bottom: 20px; text-transform: uppercase;">
                        <?php echo esc_html($expert_title); ?>
                    </h2>
                <?php endif; ?>
                
                <!-- Location -->
                <?php if($expert_location && is_object($expert_location)): ?>
                    <div style="margin-bottom: 25px;">
                        <span style="color: #95a5a6; font-size: 18px; font-weight: 500;">
                            <i class="fa fa-map-marker" style="color: #f1c40f; margin-right: 8px; font-size: 20px;"></i>
                            <?php echo strtoupper($expert_location->post_title); ?>
                        </span>
                    </div>
                <?php endif; ?>
                
                <!-- Contact Icons -->
                <div style="margin-bottom: 40px;">
                    <?php if($expert_email): ?>
                        <a href="mailto:<?php echo esc_attr($expert_email); ?>" 
                           style="display: inline-block; margin-right: 20px; color: #34495e; font-size: 24px; text-decoration: none;"
                           onmouseover="this.style.color='#3498db'"
                           onmouseout="this.style.color='#34495e'">
                            <i class="fa fa-envelope"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php if($contact_no): ?>
                        <a href="tel:<?php echo esc_attr($contact_no); ?>" 
                           style="display: inline-block; margin-right: 20px; color: #34495e; font-size: 24px; text-decoration: none;"
                           onmouseover="this.style.color='#27ae60'"
                           onmouseout="this.style.color='#34495e'">
                            <i class="fa fa-phone"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php if($linkedin): ?>
                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank" 
                           style="display: inline-block; margin-right: 20px; color: #34495e; font-size: 24px; text-decoration: none;"
                           onmouseover="this.style.color='#0077B5'"
                           onmouseout="this.style.color='#34495e'">
                            <i class="fa fa-linkedin"></i>
                        </a>
                    <?php endif; ?>
                </div>
                
                <!-- Expert Biography -->
                <div style="font-size: 16px; line-height: 1.7; color: #2c3e50; margin-bottom: 40px;">
                    <?php 
                    if(have_posts()):
                        while(have_posts()): the_post();
                            $content = get_the_content();
                            if (!empty($content)) {
                                the_content();
                            } else {
                                echo '<p>No biography available for this expert.</p>';
                            }
                        endwhile; 
                    endif;
                    ?>
                </div>
                
                <!-- Industry Expertise Section -->
                <?php if($industry_expertise && is_array($industry_expertise) && count($industry_expertise) > 0): ?>
                    <div>
                        <h3 style="font-size: 24px; font-weight: bold; color: #2c3e50; margin-bottom: 25px;">
                            Value to clients
                        </h3>
                        
                        <div style="font-size: 16px; line-height: 1.7; color: #2c3e50; margin-bottom: 20px;">
                            <p><?php echo get_the_title(); ?> provides strategic guidance to business owners and boards on key aspects of growth and value realization, including:</p>
                        </div>
                        
                        <ul style="font-size: 16px; line-height: 1.8; color: #2c3e50; padding-left: 20px;">
                            <?php foreach($industry_expertise as $industry): ?>
                                <?php if(is_object($industry) && isset($industry->post_title)): ?>
                                    <li style="margin-bottom: 8px;">
                                        <strong><?php echo esc_html($industry->post_title); ?></strong>
                                        <?php if(!empty($industry->post_content)): ?>
                                            - <?php echo wp_trim_words($industry->post_content, 15, ''); ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div style="font-size: 16px; line-height: 1.7; color: #2c3e50; margin-top: 25px;">
                            <p>He brings a rare combination of entrepreneurial flair and commercial insight, grounded in hands-on experience.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>
