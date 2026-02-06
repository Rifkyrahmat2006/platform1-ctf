<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\DigitalMarketing\Channel;
use App\Models\DigitalMarketing\ContentPlan;
use App\Models\DigitalMarketing\ContentType;
use App\Models\DigitalMarketing\ContentPillar;
use App\Models\DigitalMarketing\Brand;
use App\Models\DigitalMarketing\ContentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DigitalMarketing\ContentPlan>
 */
class ContentPlanFactory extends Factory
{
    protected $model = ContentPlan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get existing data from reference tables
        $channelIds = Channel::pluck('id')->toArray();
        $typeIds = ContentType::pluck('id')->toArray();
        $pillarIds = ContentPillar::pluck('id')->toArray();
        $brandIds = Brand::pluck('id')->toArray();
        $statusIds = ContentStatus::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        // Content titles for digital marketing
        $titles = [
            'Promo Akhir Tahun 2025',
            'Tips Digital Marketing untuk UMKM',
            'Behind The Scene Tim Digiyok',
            'Testimoni Client Terbaru',
            'Infografis: Trend Social Media 2025',
            'Q&A Session dengan Followers',
            'Launching Produk Baru',
            'Giveaway Spesial Natal',
            'Reels: Day in The Life',
            'Carousel: 5 Tips Branding',
            'Story Polling Interaktif',
            'Ucapan Hari Natal',
            'Countdown Tahun Baru',
            'Recap Highlights 2025',
            'Tips Meningkatkan Engagement',
            'Video Tutorial Canva',
            'Kolaborasi dengan Influencer',
            'User Generated Content',
            'Meme Marketing Friday',
            'Motivational Monday Post',
            'Throwback Thursday',
            'Flash Sale Announcement',
            'New Team Member Introduction',
            'Client Spotlight Series',
            'Weekly Tips & Tricks',
            'Live Q&A Session',
            'Podcast Episode Baru',
            'Event Announcement',
            'Thank You Post for 10K Followers',
            'Year End Summary',
        ];

        // Captions
        $captions = [
            'Jangan lewatkan kesempatan ini! Promo spesial untuk kamu yang ingin memulai digital marketing journey. 🚀',
            'Tahukah kamu? 80% konsumen melakukan research online sebelum membeli. Yuk, optimalkan digital presence bisnismu! 💡',
            'Behind every great content, ada tim yang luar biasa! ✨ Swipe untuk lihat proses kreatif kami.',
            'Terima kasih sudah mempercayakan brand-mu kepada kami! 🙏 Ini kata mereka tentang Digiyok.',
            'Save post ini untuk referensi strategi kontenmu di tahun 2025! 📌',
            'Mau tau lebih banyak tentang kami? Drop pertanyaanmu di kolom komentar! 👇',
            'Introducing our latest service! 🎉 Tap link in bio untuk info lengkap.',
            'GIVEAWAY ALERT! 🎁 Ikuti langkah mudah ini untuk berkesempatan menang!',
            'A day in the life of social media manager... relatable? 😂',
            'Tips membangun brand yang kuat di era digital. Swipe untuk baca selengkapnya! 👉',
        ];

        // Generate random date in Nov-Dec 2025
        $startDate = '2025-11-01';
        $endDate = '2025-12-31';
        $randomDate = $this->faker->dateTimeBetween($startDate, $endDate);

        // Generate random time between 08:00 - 21:00
        $hours = $this->faker->numberBetween(8, 21);
        $minutes = $this->faker->randomElement(['00', '15', '30', '45']);
        $randomTime = sprintf('%02d:%s:00', $hours, $minutes);

        // Get status to determine if publish date/time should be set
        $statusId = $this->faker->randomElement($statusIds);
        $status = ContentStatus::find($statusId);
        
        // Set publish date/time only for Published status
        $publishDate = null;
        $publishTime = null;
        
        if ($status && $status->name === 'Published') {
            // Publish date is same as planned or 0-2 days after
            $plannedDateCarbon = \Carbon\Carbon::parse($randomDate);
            $daysAfter = $this->faker->numberBetween(0, 2);
            $publishDateCarbon = $plannedDateCarbon->copy()->addDays($daysAfter);
            $publishDate = $publishDateCarbon->format('Y-m-d');
            
            // If same day, publish time must be after planned time
            if ($daysAfter === 0) {
                $publishHours = $this->faker->numberBetween($hours, min($hours + 2, 23));
                if ($publishHours === $hours) {
                    // Add 15-45 minutes
                    $minuteIndex = array_search($minutes, ['00', '15', '30', '45']);
                    $publishMinuteIndex = min($minuteIndex + $this->faker->numberBetween(1, 2), 3);
                    $publishMinutes = ['00', '15', '30', '45'][$publishMinuteIndex];
                } else {
                    $publishMinutes = $this->faker->randomElement(['00', '15', '30', '45']);
                }
            } else {
                // Different day, any time is fine
                $publishHours = $this->faker->numberBetween(8, 21);
                $publishMinutes = $this->faker->randomElement(['00', '15', '30', '45']);
            }
            $publishTime = sprintf('%02d:%s:00', $publishHours, $publishMinutes);
        }

        return [
            'title' => $this->faker->randomElement($titles),
            'channel_id' => $this->faker->randomElement($channelIds),
            'type_id' => $this->faker->randomElement($typeIds),
            'caption' => $this->faker->randomElement($captions),
            'pillar_id' => $this->faker->randomElement($pillarIds),
            'brand_id' => $this->faker->randomElement($brandIds),
            'status_id' => $statusId,
            'planned_post_date' => $randomDate->format('Y-m-d'),
            'planned_post_time' => $randomTime,
            'publish_date' => $publishDate,
            'publish_time' => $publishTime,
            'pic_id' => $this->faker->randomElement($userIds),
            'notes' => $this->faker->optional(0.5)->sentence(),
            'created_by' => $this->faker->randomElement($userIds),
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
