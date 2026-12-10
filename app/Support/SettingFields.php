<?php

namespace App\Support;

/** Every editable site-wide value, grouped into admin tabs: key => [label, type]. */
class SettingFields
{
    public static function groups(): array
    {
        return [
            'company' => ['label' => 'Company and branding', 'fields' => [
                'company_name' => ['Company name', 'text'], 'tagline' => ['Tagline', 'text'],
                'logo' => ['Logo (header)', 'image'], 'logo_light' => ['Logo (dark backgrounds)', 'image'],
                'footer_about' => ['Footer introduction', 'textarea'], 'meta_description' => ['Search engine description', 'textarea'],
                'header_image' => ['Default page header image', 'image'], 'preloader' => ['Show page preloader', 'checkbox'],
                'fallback_image_url' => ['Remote fallback image address (optional)', 'url'],
            ]],
            'contact' => ['label' => 'Contacts and map', 'fields' => [
                'phone' => ['Phone', 'text'], 'email' => ['Public email', 'email'], 'notify_email' => ['Send enquiries to', 'email'],
                'address' => ['Address', 'textarea'], 'hours' => ['Business hours', 'textarea'],
                'map_query' => ['Map location (address or place name)', 'text'],
                'facebook' => ['Facebook link', 'url'], 'instagram' => ['Instagram link', 'url'], 'youtube' => ['YouTube link', 'url'], 'tiktok' => ['TikTok link', 'url'],
            ]],
            'buttons' => ['label' => 'WhatsApp and back to top', 'fields' => [
                'whatsapp_enabled' => ['Show WhatsApp button', 'checkbox'], 'whatsapp_number' => ['WhatsApp number (country code, digits only)', 'text'],
                'whatsapp_message' => ['Default WhatsApp message', 'textarea'], 'whatsapp_side' => ['WhatsApp side (left or right)', 'text'],
                'totop_enabled' => ['Show back to top button', 'checkbox'], 'totop_label' => ['Back to top label', 'text'],
            ]],
            'home' => ['label' => 'Home page sections', 'fields' => [
                'home_search' => ['Show search bar', 'checkbox'], 'home_why' => ['Show "Why us"', 'checkbox'],
                'why_title' => ['"Why us" heading', 'text'], 'why_items' => ['"Why us" points (Title | text, one per line)', 'textarea'],
                'home_categories' => ['Show categories', 'checkbox'], 'categories_title' => ['Categories heading', 'text'],
                'home_featured' => ['Show featured products', 'checkbox'], 'featured_title' => ['Featured heading', 'text'],
                'home_cta' => ['Show quote banner', 'checkbox'], 'cta_title' => ['Banner heading', 'text'], 'cta_text' => ['Banner text', 'textarea'],
                'home_financing' => ['Show financing band', 'checkbox'], 'financing_title' => ['Financing heading', 'text'], 'financing_text' => ['Financing text', 'textarea'],
                'home_news' => ['Show news', 'checkbox'], 'home_faqs' => ['Show FAQs', 'checkbox'], 'home_clients' => ['Show client carousel', 'checkbox'],
                'clients_title' => ['Client carousel heading', 'text'],
                'home_newsletter' => ['Show newsletter sign-up', 'checkbox'], 'newsletter_title' => ['Newsletter heading', 'text'], 'newsletter_text' => ['Newsletter text', 'textarea'],
            ]],
            'about' => ['label' => 'About page', 'fields' => [
                'mission' => ['Mission', 'textarea'], 'vision' => ['Vision', 'textarea'],
                'values' => ['Values (Title | text, one per line)', 'textarea'],
                'process' => ['How we work (Title | text, one per line)', 'textarea'],
                'sectors' => ['Industries served (one per line)', 'textarea'],
                'registration' => ['Company registration / VAT details', 'text'],
            ]],
        ];
    }
}
