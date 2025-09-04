<?php
/* Template Name: Expert Page */
get_header();
$id = get_the_ID();
$page = get_post($id);
?>

<section class="bg-dark-blue">
    <div class="container text-white no-pad-gutters">
        <!-- Page Title -->
        <h3 class="text-uppercase mb-4"><?php echo get_the_title($page->ID); ?></h3>

        <!-- Page Content -->
        <div class="row">
            <div class="col-md-8 mb-4">
                <?php echo $page->post_content; ?>
            </div>
        </div>
        
        <!-- Search and Filter Implementation -->
        <div class="row">
            <div class="col-12">
                <h4 class="text-uppercase mb-3">FILTERS</h4>
                <form id="expert-filters" class="expert-filters">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <!-- Filter by Industry -->
                                <select id="filter-industry" name="industry" class="col-md-3 form-control mr-3 bg-transparent text-white border-0">
                                    <option value="" class="text-dark">Sector</option>
                                    <?php
                                    $industries = get_posts(array(
                                        'post_type' => 'industry',
                                        'numberposts' => -1,
                                        'orderby' => 'title',
                                        'order' => 'ASC'
                                    ));
                                    foreach($industries as $industry) {
                                        echo '<option value="' . $industry->ID . '" class="text-dark">' . esc_html($industry->post_title) . '</option>';
                                    }
                                    ?>
                                </select>

                                <!-- Filter by Location -->
                                <select id="filter-location" name="location" class="col-md-3 form-control bg-transparent text-white border-0">
                                    <option value="" class="text-dark">Locations</option>
                                    <?php
                                    $locations = get_posts(array(
                                        'post_type' => 'location',
                                        'numberposts' => -1,
                                        'orderby' => 'title',
                                        'order' => 'ASC'
                                    ));
                                    foreach($locations as $location) {
                                        echo '<option value="' . $location->ID . '" class="text-dark">' . esc_html($location->post_title) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Search by Name -->
                        <div class="col-md-4 ml-auto">
                            <div class="position-relative">
                                <input type="text" id="search-name" name="search" 
                                       class="form-control bg-transparent text-white pr-5" 
                                       placeholder="Search by name...">
                                <button type="submit" class="btn position-absolute text-white border-0 bg-transparent" style="right: 5px; top: 50%; transform: translateY(-50%);">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Expert Profiles Grid -->
<section>
    <div class="container no-pad-gutters">
        <div id="experts-grid" class="row justify-content-center">
            <?php
            // Query all experts
            $experts_query = new WP_Query(array(
                'post_type' => 'expert',
                'posts_per_page' => -1,
                'post_status' => 'publish'
            ));

            if ($experts_query->have_posts()) {
                while ($experts_query->have_posts()) {
                    $experts_query->the_post();
                    $expert_id = get_the_ID();

                    // Get custom fields
                    $profile_image = get_field('profile_image', $expert_id);
                    $expert_title = get_field('title', $expert_id);
                    $expert_location = get_field('location', $expert_id);
                    $industry_expertise = get_field('industry_expertise', $expert_id);

                    // Fallback to post meta if ACF not used
                    if (!$profile_image) $profile_image = get_post_meta($expert_id, 'profile_image', true);
                    if (!$expert_title) $expert_title = get_post_meta($expert_id, 'title', true);
                    if (!$expert_location) $expert_location = get_post_meta($expert_id, 'location', true);
                    if (!$industry_expertise) $industry_expertise = get_post_meta($expert_id, 'industry_expertise', true);

                    // If location is an ID, get post object
                    if (is_numeric($expert_location)) {
                        $expert_location = get_post($expert_location);
                    }

                    // If industry_expertise is serialized, unserialize it
                    if (is_string($industry_expertise) && !empty($industry_expertise)) {
                        $industry_expertise = maybe_unserialize($industry_expertise);
                    }

                    // Convert industry IDs to objects
                    if (is_array($industry_expertise)) {
                        $industry_expertise = array_map(function($item) {
                            return is_numeric($item) ? get_post($item) : $item;
                        }, $industry_expertise);
                    }

                    // Prepare industry IDs for filtering
                    $industry_ids = array();
                    if (is_array($industry_expertise)) {
                        foreach ($industry_expertise as $industry) {
                            if (is_object($industry) && isset($industry->ID)) {
                                $industry_ids[] = $industry->ID;
                            }
                        }
                    }

                    // Get social/contact fields
                    $email = get_field('email', $expert_id) ?: get_post_meta($expert_id, 'email', true);
                    $contact_no = get_field('contact_no', $expert_id) ?: get_post_meta($expert_id, 'contact_no', true);
                    $linkedin = get_field('linkedin', $expert_id) ?: get_post_meta($expert_id, 'linkedin', true);
                    ?>
                    
                    <!-- Expert Card -->
                    <div class="col-md-3 col-sm-6 mb-5 expert-card"
                         data-name="<?php echo strtolower(get_the_title()); ?>"
                         data-location="<?php echo is_object($expert_location) ? $expert_location->ID : ''; ?>"
                         data-industries="<?php echo esc_attr(implode(',', $industry_ids)); ?>">
                        
                        <div class="text-center bg-white p-4 rounded">
        
                            <!-- Expert Image -->
                            <div class="mb-4">
                                <a href="<?php echo get_permalink($expert_id); ?>" class="text-decoration-none">
                                    <?php
                                    $image_url = '';
                                    if (is_array($profile_image) && isset($profile_image['url'])) {
                                        $image_url = $profile_image['url'];
                                    } elseif (is_numeric($profile_image)) {
                                        $image_url = wp_get_attachment_image_url($profile_image, 'medium');
                                    } elseif (is_string($profile_image)) {
                                        $image_url = $profile_image;
                                    }
                                    ?>
                                    <?php if ($image_url): ?>
                                        <img src="<?php echo esc_url($image_url); ?>" 
                                             class="rounded-circle border border-light mx-auto d-block"
                                             alt="<?php echo esc_attr(get_the_title()); ?>"
                                             style="width: 150px; height: 150px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle mx-auto text-center bg-light d-flex align-items-center justify-content-center border border-light" style="width: 150px; height: 150px;">
                                            <span class="text-muted">No Image</span>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            </div>

                            <!-- Expert Name -->
                            <div class="mb-2">
                                <a href="<?php echo get_permalink($expert_id); ?>" class="text-decoration-none text-dark">
                                    <h5 class="fw-bold mb-2 fs-5">
                                        <?php the_title(); ?>
                                    </h5>
                                </a>
                            </div>

                            <!-- Expert Title -->
                            <?php if($expert_title): ?>
                                <div class="mb-2">
                                    <p class="text-secondary mb-2 small fw-medium">
                                        <?php echo esc_html($expert_title); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- Expert Location -->
                            <?php if($expert_location && is_object($expert_location)): ?>
                                <div class="mb-3">
                                    <p class="text-muted mb-0 small fst-italic">
                                        <?php echo esc_html($expert_location->post_title); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- Social Links -->
                            <div class="social-links">
                                <?php if($email || $contact_no || $linkedin): ?>
                                <div class="d-flex justify-content-center gap-3 mt-3">
                                    <!-- Email -->
                                    <?php if($email): ?>
                                        <a href="mailto:<?php echo esc_attr($email); ?>" 
                                           class="text-secondary fs-5"
                                           onmouseover="this.style.color='#3498db'"
                                           onmouseout="this.style.color='#34495e'">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Phone -->
                                    <?php if($contact_no): ?>
                                        <a href="tel:<?php echo esc_attr($contact_no); ?>" 
                                           class="text-secondary fs-5 mx-2"
                                           onmouseover="this.style.color='#27ae60'"
                                           onmouseout="this.style.color='#34495e'">
                                            <i class="fa fa-phone"></i>
                                        </a>
                                    <?php endif; ?>

                                    <!-- LinkedIn -->
                                    <?php if($linkedin): ?>
                                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank"
                                           class="text-secondary fs-5"
                                           onmouseover="this.style.color='#0077B5'"
                                           onmouseout="this.style.color='#34495e'">
                                            <i class="fa fa-linkedin"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- End Expert Card -->

                    <?php
                } // end while
                wp_reset_postdata();
                } else {
                echo '<div class="col-12"><p class="text-center">No experts found.</p></div>';
            } 
            ?>
        </div>

        <!-- Always present no-results message -->
        <div id="no-results" class="text-center py-5" style="display: none;">
            <p class="lead">No experts found.</p>
        </div>
    </div>
</section>

<?php
get_footer();
?>
