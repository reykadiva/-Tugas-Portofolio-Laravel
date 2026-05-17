<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);
        $techOptions = ['Laravel', 'React', 'Vue.js', 'Node.js', 'Python', 'PHP', 'MySQL', 'PostgreSQL', 'Tailwind CSS', 'Bootstrap', 'Docker', 'AWS', 'Firebase', 'MongoDB', 'TypeScript', 'Next.js', 'Express.js', 'Flutter', 'Kotlin', 'Arduino'];

        $selectedTech = fake()->randomElements($techOptions, fake()->numberBetween(3, 6));

        return [
            'title'        => $title,
            'slug'         => Str::slug($title),
            'description'  => fake()->paragraphs(2, true),
            'technologies' => implode(', ', $selectedTech),
            'github_url'   => fake()->optional(0.7)->url(),
            'demo_url'     => fake()->optional(0.5)->url(),
            'image'        => null,
        ];
    }
}
