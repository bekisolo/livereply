<?php

namespace Database\Seeders;

use App\Models\Platform;
use App\Models\Tenant;
use App\Models\PlatformConnection;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\AutoReply;
use App\Models\Contact;
use App\Models\ContactNote;
use App\Models\Deal;
use App\Models\Subscription;
use App\Models\ReplyLog;
use App\Models\Analytics;
use App\Models\UsageRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LiveReplySeeder extends Seeder
{
    public function run(): void
    {
        // Platforms
        $tiktok = Platform::create([
            'name' => 'TikTok',
            'slug' => 'tiktok',
            'description' => 'Scrape comments from TikTok live videos and posts',
            'is_active' => true,
            'config_schema' => ['access_token' => 'required', 'video_url' => 'required'],
        ]);

        $facebook = Platform::create([
            'name' => 'Facebook',
            'slug' => 'facebook',
            'description' => 'Scrape comments from Facebook live videos and posts',
            'is_active' => true,
            'config_schema' => ['access_token' => 'required', 'page_id' => 'required'],
        ]);

        $instagram = Platform::create([
            'name' => 'Instagram',
            'slug' => 'instagram',
            'description' => 'Scrape comments from Instagram posts and stories',
            'is_active' => true,
            'config_schema' => ['access_token' => 'required', 'account_id' => 'required'],
        ]);

        // Test user
        $user = User::create([
            'name' => 'Bekisolo',
            'email' => 'bekisolo@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
        ]);

        // Tenant
        $tenant = Tenant::create([
            'user_id' => $user->id,
            'name' => 'EthioCRM Demo',
            'slug' => 'ethiocrm-demo',
            'plan' => 'pro',
            'status' => 'active',
            'settings' => ['timezone' => 'Africa/Addis_Ababa', 'language' => 'en'],
        ]);

        // Platform connection
        $connection = PlatformConnection::create([
            'tenant_id' => $tenant->id,
            'platform_id' => $tiktok->id,
            'account_name' => 'EthioCRM TikTok',
            'account_id' => 'ethicrm_tiktok',
            'access_token' => 'demo_access_token_12345',
            'profile_data' => ['followers' => 12500, 'videos' => 45],
            'is_active' => true,
        ]);

        $fbConnection = PlatformConnection::create([
            'tenant_id' => $tenant->id,
            'platform_id' => $facebook->id,
            'account_name' => 'EthioCRM Facebook',
            'account_id' => 'ethicrm_facebook',
            'access_token' => 'demo_fb_token_12345',
            'profile_data' => ['likes' => 8200, 'page_name' => 'EthioCRM'],
            'is_active' => true,
        ]);

        // Campaigns
        $campaign1 = Campaign::create([
            'tenant_id' => $tenant->id,
            'platform_connection_id' => $connection->id,
            'name' => 'Product Launch Live',
            'status' => 'active',
            'target_type' => 'live_video',
            'target_id' => '7412589632587',
            'target_url' => 'https://www.tiktok.com/@ethicrm/video/7412589632587',
            'auto_reply_enabled' => true,
            'reply_delay_seconds' => 600,
            'started_at' => now()->subDays(3),
        ]);

        $campaign2 = Campaign::create([
            'tenant_id' => $tenant->id,
            'platform_connection_id' => $fbConnection->id,
            'name' => 'Facebook Promo Post',
            'status' => 'active',
            'target_type' => 'post',
            'target_id' => 'fb_post_12345',
            'target_url' => 'https://facebook.com/ethicrm/posts/12345',
            'auto_reply_enabled' => true,
            'reply_delay_seconds' => 900,
            'started_at' => now()->subDays(1),
        ]);

        $campaign3 = Campaign::create([
            'tenant_id' => $tenant->id,
            'platform_connection_id' => $connection->id,
            'name' => 'Old Campaign (Ended)',
            'status' => 'ended',
            'target_type' => 'live_video',
            'target_id' => '7399887766554',
            'target_url' => 'https://www.tiktok.com/@ethicrm/video/7399887766554',
            'auto_reply_enabled' => false,
            'started_at' => now()->subDays(14),
            'ended_at' => now()->subDays(7),
        ]);

        // Auto-reply rules
        AutoReply::create([
            'campaign_id' => $campaign1->id,
            'name' => 'Price Inquiry Reply',
            'trigger_type' => 'keyword',
            'trigger_value' => ['keywords' => ['price', 'cost', 'how much', 'buy', 'order', 'በስንት', 'ዋጋ']],
            'reply_templates' => [
                'Thanks for your interest {user}! Our plans start at $29/month. Visit our website for details or DM us!',
                'Hi {user}! Great question - we offer Starter ($29), Pro ($79), and Enterprise ($199) plans. Which one interests you?',
            ],
            'delay_seconds' => 600,
            'priority' => 10,
            'is_active' => true,
            'max_replies_per_hour' => 30,
        ]);

        AutoReply::create([
            'campaign_id' => $campaign1->id,
            'name' => 'High Intent Auto-Reply',
            'trigger_type' => 'intent',
            'trigger_value' => ['min_score' => 80],
            'reply_templates' => [
                'We appreciate your enthusiasm {user}! Our team will reach out shortly. Stay tuned!',
                '{user} thanks for the amazing comment! Check your DMs for a special offer.',
            ],
            'delay_seconds' => 660,
            'priority' => 5,
            'is_active' => true,
            'max_replies_per_hour' => 20,
        ]);

        AutoReply::create([
            'campaign_id' => $campaign1->id,
            'name' => 'General Welcome',
            'trigger_type' => 'all',
            'trigger_value' => null,
            'reply_templates' => [
                'Welcome {user}! Thanks for joining our live! Feel free to ask any questions.',
                'Hey {user}! Glad you\'re here. Drop any questions below!',
            ],
            'delay_seconds' => 900,
            'priority' => 0,
            'is_active' => false,
            'max_replies_per_hour' => 50,
        ]);

        // Comments with different intents/sentiments
        $comments = [
            ['author' => 'Abebe Kebede', 'content' => 'How much is this? I want to buy!', 'sentiment' => 'positive', 'intent' => 95, 'lang' => 'en'],
            ['author' => 'Sara Chen', 'content' => 'This is amazing! Really cool product!', 'sentiment' => 'positive', 'intent' => 45, 'lang' => 'en'],
            ['author' => 'Li Wei', 'content' => '多少钱？我想买一个', 'sentiment' => 'positive', 'intent' => 90, 'lang' => 'zh'],
            ['author' => 'Hana Tadesse', 'content' => 'በስንት ብር ነው? መግዛት እፈልጋለሁ', 'sentiment' => 'positive', 'intent' => 88, 'lang' => 'am'],
            ['author' => 'John Smith', 'content' => 'Nice! Love it', 'sentiment' => 'positive', 'intent' => 30, 'lang' => 'en'],
            ['author' => 'Fatima Hassan', 'content' => 'Can you tell me more about features?', 'sentiment' => 'neutral', 'intent' => 72, 'lang' => 'en'],
            ['author' => 'David Park', 'content' => 'I need this for my business. Contact me please', 'sentiment' => 'positive', 'intent' => 92, 'lang' => 'en'],
            ['author' => 'Aster Mulugeta', 'content' => 'ውድ ወንድሞች ግሩም ነው!', 'sentiment' => 'positive', 'intent' => 25, 'lang' => 'am'],
            ['author' => 'Mike Johnson', 'content' => 'Bad quality, waste of time', 'sentiment' => 'negative', 'intent' => 5, 'lang' => 'en'],
            ['author' => 'Chen Xiaoming', 'content' => '我想了解更多，请联系我', 'sentiment' => 'positive', 'intent' => 85, 'lang' => 'zh'],
            ['author' => 'Yuki Tanaka', 'content' => 'Hi! 👋', 'sentiment' => 'neutral', 'intent' => 10, 'lang' => 'en'],
            ['author' => 'Tigist Worku', 'content' => 'Love this! When is it available in Ethiopia?', 'sentiment' => 'positive', 'intent' => 68, 'lang' => 'en'],
            ['author' => 'Ahmed Ali', 'content' => 'Price please!!! Want to order now', 'sentiment' => 'positive', 'intent' => 98, 'lang' => 'en'],
            ['author' => 'Emma Wilson', 'content' => 'Looks interesting, follow for more', 'sentiment' => 'neutral', 'intent' => 20, 'lang' => 'en'],
            ['author' => 'Kebede Alemayehu', 'content' => 'Excellent product! Will order for my team', 'sentiment' => 'positive', 'intent' => 87, 'lang' => 'en'],
        ];

        foreach ($comments as $i => $c) {
            Comment::create([
                'campaign_id' => $campaign1->id,
                'platform_connection_id' => $connection->id,
                'external_id' => 'comment_' . ($i + 1),
                'author_name' => $c['author'],
                'author_id' => 'user_' . strtolower(str_replace(' ', '_', $c['author'])),
                'content' => $c['content'],
                'sentiment' => $c['sentiment'],
                'intent_score' => $c['intent'],
                'language' => $c['lang'],
                'is_replied' => $c['intent'] > 70,
                'replied_at' => $c['intent'] > 70 ? now()->subMinutes(rand(5, 30)) : null,
                'raw_data' => ['likes' => rand(0, 50), 'replies_count' => rand(0, 5)],
            ]);
        }

        // Contacts
        $contacts = [
            ['name' => 'Abebe Kebede', 'email' => 'abebe@example.com', 'status' => 'lead', 'score' => 95],
            ['name' => 'Li Wei', 'email' => 'liwei@example.com', 'status' => 'lead', 'score' => 90],
            ['name' => 'Hana Tadesse', 'email' => 'hana@example.com', 'status' => 'customer', 'score' => 88],
            ['name' => 'David Park', 'email' => 'david@example.com', 'status' => 'lead', 'score' => 92],
            ['name' => 'Ahmed Ali', 'email' => 'ahmed@example.com', 'status' => 'lead', 'score' => 98],
            ['name' => 'Chen Xiaoming', 'email' => 'chen@example.com', 'status' => 'vip', 'score' => 85],
        ];

        $contactModels = [];
        foreach ($contacts as $c) {
            $contactModels[] = Contact::create([
                'tenant_id' => $tenant->id,
                'platform_connection_id' => $connection->id,
                'external_id' => strtolower(str_replace(' ', '_', $c['name'])),
                'name' => $c['name'],
                'email' => $c['email'],
                'score' => $c['score'],
                'status' => $c['status'],
                'tags' => $c['status'] === 'vip' ? ['vip', 'premium'] : [$c['status']],
            ]);
        }

        // Contact notes
        ContactNote::create(['contact_id' => $contactModels[0]->id, 'content' => 'Interested in Starter plan. Asked about pricing during live.', 'type' => 'note']);
        ContactNote::create(['contact_id' => $contactModels[2]->id, 'content' => 'Purchased Pro plan on July 15. Happy customer.', 'type' => 'note']);
        ContactNote::create(['contact_id' => $contactModels[4]->id, 'content' => 'High intent buyer. Wants to order immediately.', 'type' => 'note']);

        // Deals
        Deal::create([
            'tenant_id' => $tenant->id,
            'contact_id' => $contactModels[0]->id,
            'campaign_id' => $campaign1->id,
            'title' => 'Abebe - Starter Plan',
            'value' => 29.00,
            'currency' => 'USD',
            'stage' => 'contacted',
            'probability' => 40,
        ]);

        Deal::create([
            'tenant_id' => $tenant->id,
            'contact_id' => $contactModels[4]->id,
            'campaign_id' => $campaign1->id,
            'title' => 'Ahmed - Pro Plan',
            'value' => 79.00,
            'currency' => 'USD',
            'stage' => 'proposal',
            'probability' => 70,
        ]);

        Deal::create([
            'tenant_id' => $tenant->id,
            'contact_id' => $contactModels[5]->id,
            'campaign_id' => $campaign1->id,
            'title' => 'Chen - Enterprise Plan',
            'value' => 199.00,
            'currency' => 'USD',
            'stage' => 'negotiation',
            'probability' => 80,
        ]);

        Deal::create([
            'tenant_id' => $tenant->id,
            'contact_id' => $contactModels[2]->id,
            'campaign_id' => $campaign1->id,
            'title' => 'Hana - Pro Plan (Closed)',
            'value' => 79.00,
            'currency' => 'USD',
            'stage' => 'won',
            'probability' => 100,
            'closed_at' => now()->subDays(2),
        ]);

        // Subscription
        Subscription::create([
            'tenant_id' => $tenant->id,
            'stripe_customer_id' => 'cus_demo_12345',
            'stripe_subscription_id' => 'sub_demo_12345',
            'plan' => 'pro',
            'status' => 'active',
            'current_period_start' => now()->startOfMonth(),
            'current_period_end' => now()->endOfMonth(),
        ]);

        // Usage records
        $types = ['comment_scanned', 'reply_sent', 'api_call'];
        for ($day = 6; $day >= 0; $day--) {
            UsageRecord::create([
                'tenant_id' => $tenant->id,
                'subscription_id' => 1,
                'type' => 'comment_scanned',
                'quantity' => rand(50, 200),
                'recorded_at' => now()->subDays($day),
            ]);
            UsageRecord::create([
                'tenant_id' => $tenant->id,
                'subscription_id' => 1,
                'type' => 'reply_sent',
                'quantity' => rand(10, 50),
                'recorded_at' => now()->subDays($day),
            ]);
        }

        // Analytics (last 7 days)
        for ($day = 6; $day >= 0; $day--) {
            Analytics::create([
                'tenant_id' => $tenant->id,
                'campaign_id' => $campaign1->id,
                'date' => now()->subDays($day)->toDateString(),
                'comments_scanned' => rand(30, 150),
                'replies_sent' => rand(5, 40),
                'unique_commenters' => rand(15, 80),
                'avg_sentiment' => round(rand(60, 90) / 10, 2),
                'avg_intent_score' => round(rand(30, 70) / 10, 2),
                'top_languages' => ['en' => 60, 'am' => 25, 'zh' => 15],
                'top_keywords' => ['price' => 30, 'buy' => 20, 'nice' => 15, 'love' => 10, 'contact' => 8],
            ]);
        }

        $this->command->info('LiveReply seeded successfully!');
        $this->command->info('User: bekisolo@gmail.com / admin123');
        $this->command->info('Tenant: ' . $tenant->name);
        $this->command->info('Campaigns: 3 (2 active, 1 ended)');
        $this->command->info('Comments: 15');
        $this->command->info('Contacts: 6');
        $this->command->info('Deals: 4');
        $this->command->info('Auto-reply rules: 3');
    }
}
