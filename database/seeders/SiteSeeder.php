<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Ellsiax News',
            'site_tagline' => 'Lead the world through knowledge',
            'site_description' => 'Fast, accurate stories from your community and beyond.',
            'contact_email' => 'info@example.com',
            'contact_phone' => '+94 77 000 0000',
            'contact_address' => 'Jaffna, Sri Lanka',
            'facebook_url' => 'https://facebook.com',
            'x_url' => 'https://x.com',
            'youtube_url' => 'https://youtube.com',
            'instagram_url' => 'https://instagram.com',
            'google_analytics_id' => '',
            'recaptcha_site_key' => '',
            'footer_text' => '',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $pages = [
            'about' => ['About Us', "We bring readers fast, accurate and local news.\n\nOur editors and reporters cover community stories, business, technology, sports, entertainment and education."],
            'privacy-policy' => ['Privacy Policy', "We collect only the information needed to run your account, comments and newsletter.\n\nWe never sell personal data. You can ask us to delete your account at any time."],
            'terms' => ['Terms & Conditions', "By using this website you agree to follow our community rules.\n\nComments are moderated. Content may be removed if it is abusive, misleading or unlawful."],
        ];

        foreach ($pages as $slug => [$title, $content]) {
            Page::updateOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content, 'is_published' => true]);
        }

        $faqs = [
            ['How do I create an account?', 'Click Login, then Register, and fill in your name, email and password.'],
            ['Why is my comment not visible?', 'Comments are reviewed by our team before they appear.'],
            ['How can I save an article?', 'Log in and use the Save button on any article to add it to your favourites.'],
            ['How do I subscribe to the newsletter?', 'Enter your email in the newsletter box in the footer.'],
            ['How can I contact the editors?', 'Use the Contact Us page and we will reply by email.'],
        ];

        foreach ($faqs as $order => [$question, $answer]) {
            Faq::create(['question' => $question, 'answer' => $answer, 'sort_order' => $order, 'is_active' => true]);
        }
    }
}
