<?php

namespace Database\Factories;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use App\Support\SourceUrl;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::ucfirst(fake()->unique()->sentence(6));

        return [
            'source' => ArticleSource::Arsada,
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(),
            'body' => '<p>'.fake()->paragraph().'</p>',
            'status' => ArticleStatus::Published,
            'published_at' => now()->subDay(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => ArticleStatus::Pending, 'published_at' => null]);
    }

    public function fromHospital(?Hospital $hospital = null): static
    {
        return $this->state(function () use ($hospital) {
            $hospital ??= Hospital::factory()->create();
            $url = rtrim($hospital->website_url, '/').'/berita/'.Str::random(10);

            return [
                'source' => ArticleSource::Hospital,
                'hospital_id' => $hospital->id,
                'body' => null,
                'source_url' => $url,
                'source_url_hash' => SourceUrl::hash($url),
                'source_published_at' => now()->subDays(2),
                'ingested_at' => now()->subDay(),
            ];
        });
    }
}
