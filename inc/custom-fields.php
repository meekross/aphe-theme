<?php
/**
 * Custom Fields for Aphè Theme
 *
 * @package aphe
 */

// 1. Register Meta Boxes (Product Level)
function aphe_register_meta_boxes() {
    // Specs from Mainplan
    add_meta_box('aphe_specs', 'Technical Specs (Noir)', 'aphe_render_specs', 'product', 'normal', 'high');
    
    // Front Page Sections (Only on Front Page)
    $post_id = isset($_GET['post']) ? $_GET['post'] : (isset($_POST['post_ID']) ? $_POST['post_ID'] : 0);
    if ($post_id == get_option('page_on_front')) {
        add_meta_box('aphe_front_sections', 'Front Page Sections', 'aphe_render_front_sections', 'page', 'normal', 'high');
    }
}
add_action('add_meta_boxes', 'aphe_register_meta_boxes');

// 2. Render Specs (from Mainplan)
function aphe_render_specs($post) {
    $fabric = get_post_meta($post->ID, '_aphe_fabric', true);
    $fit    = get_post_meta($post->ID, '_aphe_fit', true);
    wp_nonce_field('save_specs', 'aphe_specs_nonce');
    ?>
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Fabric Composition (Greek/Eng)</label>
            <input type="text" name="aphe_fabric" value="<?php echo esc_attr($fabric); ?>" style="width:100%; padding:8px;">
            <p class="description">Ex: 90% Silk, 10% Elastane / 90% Μετάξι</p>
        </div>
        <div>
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Model Fit Info</label>
            <input type="text" name="aphe_fit" value="<?php echo esc_attr($fit); ?>" style="width:100%; padding:8px;">
        </div>
    </div>
    <?php
}

// 2.5 Render Front Page Sections
function aphe_render_front_sections($post) {
    // Hero
    $hero_heading = get_post_meta($post->ID, '_aphe_hero_heading', true);
    $hero_img     = get_post_meta($post->ID, '_aphe_hero_image', true);
    $hero_cta     = get_post_meta($post->ID, '_aphe_hero_cta_text', true);
    $hero_link    = get_post_meta($post->ID, '_aphe_hero_cta_link', true);

    // Marquee
    $marquee_1 = get_post_meta($post->ID, '_aphe_marquee_1', true);
    $marquee_2 = get_post_meta($post->ID, '_aphe_marquee_2', true);
    $marquee_3 = get_post_meta($post->ID, '_aphe_marquee_3', true);
    $marquee_4 = get_post_meta($post->ID, '_aphe_marquee_4', true);

    // Philosophy
    $phil_heading = get_post_meta($post->ID, '_aphe_phil_heading', true);
    $phil_p1      = get_post_meta($post->ID, '_aphe_phil_p1', true);
    $phil_p2      = get_post_meta($post->ID, '_aphe_phil_p2', true);

    // New Arrivals
    $new_heading = get_post_meta($post->ID, '_aphe_new_heading', true);
    $new_body    = get_post_meta($post->ID, '_aphe_new_body', true);
    $new_img     = get_post_meta($post->ID, '_aphe_new_image', true);
    $new_cta     = get_post_meta($post->ID, '_aphe_new_cta_text', true);
    $new_link    = get_post_meta($post->ID, '_aphe_new_cta_link', true);

    // Seasonal
    $seas_heading = get_post_meta($post->ID, '_aphe_seasonal_heading', true);
    $seas_body    = get_post_meta($post->ID, '_aphe_seasonal_body', true);
    $seas_img     = get_post_meta($post->ID, '_aphe_seasonal_image', true);
    $seas_cta     = get_post_meta($post->ID, '_aphe_seasonal_cta_text', true);
    $seas_link    = get_post_meta($post->ID, '_aphe_seasonal_cta_link', true);

    // Attitude Banner
    $att_img     = get_post_meta($post->ID, '_aphe_att_image', true);
    $att_title_1 = get_post_meta($post->ID, '_aphe_att_title_1', true);
    $att_title_2 = get_post_meta($post->ID, '_aphe_att_title_2', true);
    $att_foot_1  = get_post_meta($post->ID, '_aphe_att_foot_1', true);
    $att_foot_2  = get_post_meta($post->ID, '_aphe_att_foot_2', true);

    wp_nonce_field('save_front_sections', 'aphe_front_nonce');
    ?>
    <style>
        .aphe-meta-section {
            background: #f9f9f9;
            border: 1px solid #e5e5e5;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .aphe-meta-section h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.1em;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            color: #23282d;
        }
        .aphe-field-row {
            margin-bottom: 15px;
        }
        .aphe-field-row label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #444;
        }
        .aphe-field-row input[type="text"],
        .aphe-field-row textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.07);
        }
        .aphe-field-row input[type="text"]:focus,
        .aphe-field-row textarea:focus {
            border-color: #007cba;
            box-shadow: 0 0 0 1px #007cba;
        }
        .aphe-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .aphe-description {
            font-style: italic;
            color: #666;
            font-size: 0.9em;
            margin-top: 4px;
            display: block;
        }
    </style>

    <div class="aphe-meta-section">
        <h3>Hero Section</h3>
        <div class="aphe-field-row">
            <label>Heading (HTML allowed)</label>
            <input type="text" name="aphe_hero_heading" value="<?php echo esc_attr($hero_heading); ?>">
            <span class="aphe-description">Default: Goddess &lt;span style="font-style:italic; color:var(--gold-main);"&gt;Energy&lt;/span&gt;</span>
        </div>
        <div class="aphe-field-row">
            <label>Image URL</label>
            <input type="text" name="aphe_hero_image" value="<?php echo esc_attr($hero_img); ?>">
        </div>
        <div class="aphe-grid-2">
            <div class="aphe-field-row">
                <label>CTA Text</label>
                <input type="text" name="aphe_hero_cta_text" value="<?php echo esc_attr($hero_cta); ?>">
            </div>
            <div class="aphe-field-row">
                <label>CTA Link</label>
                <input type="text" name="aphe_hero_cta_link" value="<?php echo esc_attr($hero_link); ?>">
            </div>
        </div>
    </div>

    <div class="aphe-meta-section">
        <h3>Marquee Strip</h3>
        <div class="aphe-grid-2">
            <div class="aphe-field-row"><label>Text 1</label><input type="text" name="aphe_marquee_1" value="<?php echo esc_attr($marquee_1); ?>"></div>
            <div class="aphe-field-row"><label>Text 2</label><input type="text" name="aphe_marquee_2" value="<?php echo esc_attr($marquee_2); ?>"></div>
            <div class="aphe-field-row"><label>Text 3</label><input type="text" name="aphe_marquee_3" value="<?php echo esc_attr($marquee_3); ?>"></div>
            <div class="aphe-field-row"><label>Text 4</label><input type="text" name="aphe_marquee_4" value="<?php echo esc_attr($marquee_4); ?>"></div>
        </div>
    </div>

    <div class="aphe-meta-section">
        <h3>Philosophy Section</h3>
        <div class="aphe-field-row">
            <label>Heading (HTML allowed)</label>
            <textarea name="aphe_phil_heading" rows="2"><?php echo esc_textarea($phil_heading); ?></textarea>
        </div>
        <div class="aphe-field-row">
            <label>Paragraph 1 (HTML allowed)</label>
            <textarea name="aphe_phil_p1" rows="3"><?php echo esc_textarea($phil_p1); ?></textarea>
        </div>
        <div class="aphe-field-row">
            <label>Paragraph 2 (HTML allowed)</label>
            <textarea name="aphe_phil_p2" rows="3"><?php echo esc_textarea($phil_p2); ?></textarea>
        </div>
    </div>

    <div class="aphe-meta-section">
        <h3>New Arrivals Section</h3>
        <div class="aphe-field-row">
            <label>Heading</label>
            <input type="text" name="aphe_new_heading" value="<?php echo esc_attr($new_heading); ?>">
        </div>
        <div class="aphe-field-row">
            <label>Body Copy</label>
            <textarea name="aphe_new_body" rows="3"><?php echo esc_textarea($new_body); ?></textarea>
        </div>
        <div class="aphe-field-row">
            <label>Image URL</label>
            <input type="text" name="aphe_new_image" value="<?php echo esc_attr($new_img); ?>">
            <span class="aphe-description">Paste the full URL of the image from the Media Library.</span>
        </div>
        <div class="aphe-grid-2">
            <div class="aphe-field-row">
                <label>CTA Text</label>
                <input type="text" name="aphe_new_cta_text" value="<?php echo esc_attr($new_cta); ?>">
            </div>
            <div class="aphe-field-row">
                <label>CTA Link</label>
                <input type="text" name="aphe_new_cta_link" value="<?php echo esc_attr($new_link); ?>">
            </div>
        </div>
    </div>

    <div class="aphe-meta-section">
        <h3>Seasonal Section</h3>
        <div class="aphe-field-row">
            <label>Heading</label>
            <input type="text" name="aphe_seasonal_heading" value="<?php echo esc_attr($seas_heading); ?>">
        </div>
        <div class="aphe-field-row">
            <label>Body Copy</label>
            <textarea name="aphe_seasonal_body" rows="3"><?php echo esc_textarea($seas_body); ?></textarea>
        </div>
        <div class="aphe-field-row">
            <label>Image URL</label>
            <input type="text" name="aphe_seasonal_image" value="<?php echo esc_attr($seas_img); ?>">
            <span class="aphe-description">Paste the full URL of the image from the Media Library.</span>
        </div>
        <div class="aphe-grid-2">
            <div class="aphe-field-row">
                <label>CTA Text</label>
                <input type="text" name="aphe_seasonal_cta_text" value="<?php echo esc_attr($seas_cta); ?>">
            </div>
            <div class="aphe-field-row">
                <label>CTA Link</label>
                <input type="text" name="aphe_seasonal_cta_link" value="<?php echo esc_attr($seas_link); ?>">
            </div>
        </div>
    </div>

    <div class="aphe-meta-section">
        <h3>Attitude Banner</h3>
        <div class="aphe-field-row">
            <label>Image URL</label>
            <input type="text" name="aphe_att_image" value="<?php echo esc_attr($att_img); ?>">
        </div>
        <div class="aphe-grid-2">
            <div class="aphe-field-row"><label>Title Line 1</label><input type="text" name="aphe_att_title_1" value="<?php echo esc_attr($att_title_1); ?>"></div>
            <div class="aphe-field-row"><label>Title Line 2</label><input type="text" name="aphe_att_title_2" value="<?php echo esc_attr($att_title_2); ?>"></div>
        </div>
        <div class="aphe-grid-2">
            <div class="aphe-field-row"><label>Footer Line 1</label><input type="text" name="aphe_att_foot_1" value="<?php echo esc_attr($att_foot_1); ?>"></div>
            <div class="aphe-field-row"><label>Footer Line 2</label><input type="text" name="aphe_att_foot_2" value="<?php echo esc_attr($att_foot_2); ?>"></div>
        </div>
    </div>
    <?php
}
function aphe_save_meta_data($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // Save Specs
    if (isset($_POST['aphe_specs_nonce']) && wp_verify_nonce($_POST['aphe_specs_nonce'], 'save_specs')) {
        if (isset($_POST['aphe_fabric'])) update_post_meta($post_id, '_aphe_fabric', sanitize_text_field($_POST['aphe_fabric']));
        if (isset($_POST['aphe_fit'])) update_post_meta($post_id, '_aphe_fit', sanitize_text_field($_POST['aphe_fit']));
    }

    // Save Front Page Sections
    if (isset($_POST['aphe_front_nonce']) && wp_verify_nonce($_POST['aphe_front_nonce'], 'save_front_sections')) {
        // Hero
        if (isset($_POST['aphe_hero_heading'])) update_post_meta($post_id, '_aphe_hero_heading', wp_kses_post($_POST['aphe_hero_heading']));
        if (isset($_POST['aphe_hero_image'])) update_post_meta($post_id, '_aphe_hero_image', esc_url_raw($_POST['aphe_hero_image']));
        if (isset($_POST['aphe_hero_cta_text'])) update_post_meta($post_id, '_aphe_hero_cta_text', sanitize_text_field($_POST['aphe_hero_cta_text']));
        if (isset($_POST['aphe_hero_cta_link'])) update_post_meta($post_id, '_aphe_hero_cta_link', esc_url_raw($_POST['aphe_hero_cta_link']));

        // Marquee
        if (isset($_POST['aphe_marquee_1'])) update_post_meta($post_id, '_aphe_marquee_1', sanitize_text_field($_POST['aphe_marquee_1']));
        if (isset($_POST['aphe_marquee_2'])) update_post_meta($post_id, '_aphe_marquee_2', sanitize_text_field($_POST['aphe_marquee_2']));
        if (isset($_POST['aphe_marquee_3'])) update_post_meta($post_id, '_aphe_marquee_3', sanitize_text_field($_POST['aphe_marquee_3']));
        if (isset($_POST['aphe_marquee_4'])) update_post_meta($post_id, '_aphe_marquee_4', sanitize_text_field($_POST['aphe_marquee_4']));

        // Philosophy
        if (isset($_POST['aphe_phil_heading'])) update_post_meta($post_id, '_aphe_phil_heading', wp_kses_post($_POST['aphe_phil_heading']));
        if (isset($_POST['aphe_phil_p1'])) update_post_meta($post_id, '_aphe_phil_p1', wp_kses_post($_POST['aphe_phil_p1']));
        if (isset($_POST['aphe_phil_p2'])) update_post_meta($post_id, '_aphe_phil_p2', wp_kses_post($_POST['aphe_phil_p2']));

        // New Arrivals
        if (isset($_POST['aphe_new_heading'])) update_post_meta($post_id, '_aphe_new_heading', sanitize_text_field($_POST['aphe_new_heading']));
        if (isset($_POST['aphe_new_body'])) update_post_meta($post_id, '_aphe_new_body', sanitize_textarea_field($_POST['aphe_new_body']));
        if (isset($_POST['aphe_new_image'])) update_post_meta($post_id, '_aphe_new_image', esc_url_raw($_POST['aphe_new_image']));
        if (isset($_POST['aphe_new_cta_text'])) update_post_meta($post_id, '_aphe_new_cta_text', sanitize_text_field($_POST['aphe_new_cta_text']));
        if (isset($_POST['aphe_new_cta_link'])) update_post_meta($post_id, '_aphe_new_cta_link', esc_url_raw($_POST['aphe_new_cta_link']));

        // Seasonal
        if (isset($_POST['aphe_seasonal_heading'])) update_post_meta($post_id, '_aphe_seasonal_heading', sanitize_text_field($_POST['aphe_seasonal_heading']));
        if (isset($_POST['aphe_seasonal_body'])) update_post_meta($post_id, '_aphe_seasonal_body', sanitize_textarea_field($_POST['aphe_seasonal_body']));
        if (isset($_POST['aphe_seasonal_image'])) update_post_meta($post_id, '_aphe_seasonal_image', esc_url_raw($_POST['aphe_seasonal_image']));
        if (isset($_POST['aphe_seasonal_cta_text'])) update_post_meta($post_id, '_aphe_seasonal_cta_text', sanitize_text_field($_POST['aphe_seasonal_cta_text']));
        if (isset($_POST['aphe_seasonal_cta_link'])) update_post_meta($post_id, '_aphe_seasonal_cta_link', esc_url_raw($_POST['aphe_seasonal_cta_link']));

        // Attitude
        if (isset($_POST['aphe_att_image'])) update_post_meta($post_id, '_aphe_att_image', esc_url_raw($_POST['aphe_att_image']));
        if (isset($_POST['aphe_att_title_1'])) update_post_meta($post_id, '_aphe_att_title_1', sanitize_text_field($_POST['aphe_att_title_1']));
        if (isset($_POST['aphe_att_title_2'])) update_post_meta($post_id, '_aphe_att_title_2', sanitize_text_field($_POST['aphe_att_title_2']));
        if (isset($_POST['aphe_att_foot_1'])) update_post_meta($post_id, '_aphe_att_foot_1', sanitize_text_field($_POST['aphe_att_foot_1']));
        if (isset($_POST['aphe_att_foot_2'])) update_post_meta($post_id, '_aphe_att_foot_2', sanitize_text_field($_POST['aphe_att_foot_2']));
    }
}
add_action('save_post', 'aphe_save_meta_data');

// ---------------------------------------------------------
// 4. Category Meta Fields (Size Guide Assignment)
// ---------------------------------------------------------

// Add field to "Add New Category" screen
function aphe_taxonomy_add_size_guide_field() {
    $size_guides = get_posts(array('post_type' => 'aphe_size_guide', 'numberposts' => -1, 'post_status' => 'publish'));
    ?>
    <div class="form-field">
        <label for="aphe_size_guide_id"><?php _e('Size Guide', 'aphe'); ?></label>
        <select name="aphe_size_guide_id" id="aphe_size_guide_id">
            <option value=""><?php _e('Select a Size Guide', 'aphe'); ?></option>
            <?php foreach ($size_guides as $guide) : ?>
                <option value="<?php echo esc_attr($guide->ID); ?>"><?php echo esc_html($guide->post_title); ?></option>
            <?php endforeach; ?>
        </select>
        <p class="description"><?php _e('Assign a Size Guide to this category. Products in this category will display this guide.', 'aphe'); ?></p>
    </div>
    <?php
}
add_action('product_cat_add_form_fields', 'aphe_taxonomy_add_size_guide_field', 10, 2);

// Add field to "Edit Category" screen
function aphe_taxonomy_edit_size_guide_field($term) {
    $selected_guide = get_term_meta($term->term_id, 'aphe_size_guide_id', true);
    $size_guides = get_posts(array('post_type' => 'aphe_size_guide', 'numberposts' => -1, 'post_status' => 'publish'));
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="aphe_size_guide_id"><?php _e('Size Guide', 'aphe'); ?></label></th>
        <td>
            <select name="aphe_size_guide_id" id="aphe_size_guide_id">
                <option value=""><?php _e('Select a Size Guide', 'aphe'); ?></option>
                <?php foreach ($size_guides as $guide) : ?>
                    <option value="<?php echo esc_attr($guide->ID); ?>" <?php selected($selected_guide, $guide->ID); ?>>
                        <?php echo esc_html($guide->post_title); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description"><?php _e('Assign a Size Guide to this category. Products in this category will display this guide.', 'aphe'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'aphe_taxonomy_edit_size_guide_field', 10, 2);

// Save Category Meta
function aphe_save_taxonomy_size_guide($term_id) {
    if (isset($_POST['aphe_size_guide_id'])) {
        update_term_meta($term_id, 'aphe_size_guide_id', sanitize_text_field($_POST['aphe_size_guide_id']));
    }
}
add_action('created_product_cat', 'aphe_save_taxonomy_size_guide', 10, 2);
add_action('edited_product_cat', 'aphe_save_taxonomy_size_guide', 10, 2);
