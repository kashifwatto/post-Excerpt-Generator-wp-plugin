<?php

if (!defined('ABSPATH')) exit;

class APEG_Excerpt_Generator {

    public function __construct() {
        add_filter('wp_insert_post_data', [$this, 'generate_excerpt'], 10, 2);
    }

    /**
     * Auto-generate excerpt if empty
     */
    public function generate_excerpt($data, $postarr) {

        // Only generate for posts (not pages, products, etc.)
        if ($data['post_type'] !== 'post') {
            return $data;
        }

        // If excerpt already provided → skip
        if (!empty($data['post_excerpt'])) {
            return $data;
        }

        // If content is empty → skip
        if (empty($data['post_content'])) {
            return $data;
        }

        // Create excerpt from content
        $clean = wp_strip_all_tags($data['post_content']);   // remove HTML
        $clean = trim(preg_replace('/\s+/', ' ', $clean));     // clean spaces

        // Limit excerpt to 25 words (WordPress default)
        $words = explode(' ', $clean);
        $excerpt = implode(' ', array_slice($words, 0, 25));

        // Add ellipsis if content longer
        if (count($words) > 25) {
            $excerpt .= '...';
        }

        // Assign excerpt
        $data['post_excerpt'] = $excerpt;

        return $data;
    }
}

