<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subreddit;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Vote;
use Illuminate\Support\Facades\Hash;

class RedditDataSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get existing users or create new ones
        $adminUser = User::first();
        $users = collect([
            $adminUser,
            User::firstOrCreate(
                ['email' => 'dev@laravel.com'],
                [
                    'name' => 'Laravel Developer',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            ),
            User::firstOrCreate(
                ['email' => 'designer@web.com'],
                [
                    'name' => 'Web Designer',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            ),
            User::firstOrCreate(
                ['email' => 'tech@example.com'],
                [
                    'name' => 'Tech Enthusiast',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            ),
        ]);

        // Create subreddits
        $subreddits = collect([
            Subreddit::firstOrCreate(
                ['slug' => 'laravel'],
                [
                    'name' => 'laravel',
                    'description' => 'A PHP web application framework with expressive, elegant syntax.',
                    'color' => '#FF2D20',
                    'icon' => '🚀',
                    'user_id' => $adminUser->id,
                    'is_private' => false,
                    'subscribers_count' => 1250,
                ]
            ),
            Subreddit::firstOrCreate(
                ['slug' => 'programming'],
                [
                    'name' => 'programming',
                    'description' => 'Computer programming discussion and news.',
                    'color' => '#0079D3',
                    'icon' => '💻',
                    'user_id' => $users[1]->id,
                    'is_private' => false,
                    'subscribers_count' => 890,
                ]
            ),
            Subreddit::firstOrCreate(
                ['slug' => 'webdev'],
                [
                    'name' => 'webdev',
                    'description' => 'A community for web developers to share knowledge and experiences.',
                    'color' => '#8B5CF6',
                    'icon' => '🌐',
                    'user_id' => $users[2]->id,
                    'is_private' => false,
                    'subscribers_count' => 670,
                ]
            ),
            Subreddit::firstOrCreate(
                ['slug' => 'filamentphp'],
                [
                    'name' => 'filamentphp',
                    'description' => 'FilamentPHP - The full-stack framework for Laravel.',
                    'color' => '#F59E0B',
                    'icon' => '⚡',
                    'user_id' => $adminUser->id,
                    'is_private' => false,
                    'subscribers_count' => 320,
                ]
            ),
        ]);

        // Create posts
        $posts = collect([
            Post::create([
                'title' => 'Welcome to our Reddit Clone built with Laravel!',
                'content' => 'This is a demonstration of a Reddit-like social platform built with Laravel 12, FilamentPHP 4, and TailwindCSS. Features include communities (subreddits), posts, comments, and voting system.',
                'type' => 'text',
                'user_id' => 1,
                'subreddit_id' => 1,
                'votes_count' => 42,
                'comments_count' => 15,
                'is_approved' => true,
                'is_pinned' => true,
            ]),
            Post::create([
                'title' => 'FilamentPHP 4 Admin Panel Integration',
                'content' => 'Check out the admin panel at /admin - it includes full CRUD operations for managing subreddits, posts, comments, and votes. The admin interface is built with FilamentPHP 4 and provides a beautiful management interface.',
                'type' => 'text',
                'user_id' => 2,
                'subreddit_id' => 4,
                'votes_count' => 128,
                'comments_count' => 32,
                'is_approved' => true,
                'is_pinned' => false,
            ]),
            Post::create([
                'title' => 'Laravel 12 New Features',
                'content' => 'Laravel 12 brings amazing new features including improved performance, better developer experience, and enhanced security. Let\'s discuss what you\'re most excited about!',
                'type' => 'text',
                'user_id' => 3,
                'subreddit_id' => 1,
                'votes_count' => 89,
                'comments_count' => 24,
                'is_approved' => true,
                'is_pinned' => false,
            ]),
            Post::create([
                'title' => 'Best Practices for Modern Web Development',
                'content' => 'Share your favorite modern web development practices, tools, and techniques. What has made the biggest impact on your development workflow?',
                'type' => 'text',
                'user_id' => 2,
                'subreddit_id' => 3,
                'votes_count' => 67,
                'comments_count' => 18,
                'is_approved' => true,
                'is_pinned' => false,
            ]),
        ]);

        // Create comments
        $comments = collect([
            Comment::create([
                'content' => 'This is amazing! Great work on the implementation.',
                'user_id' => 2,
                'post_id' => 1,
                'votes_count' => 12,
                'is_approved' => true,
            ]),
            Comment::create([
                'content' => 'I love how clean the interface looks with TailwindCSS.',
                'user_id' => 3,
                'post_id' => 1,
                'votes_count' => 8,
                'is_approved' => true,
            ]),
            Comment::create([
                'content' => 'The admin panel is really impressive. FilamentPHP makes it so easy to manage content.',
                'user_id' => 1,
                'post_id' => 2,
                'votes_count' => 15,
                'is_approved' => true,
            ]),
            Comment::create([
                'content' => 'Can\'t wait to see more features being added!',
                'user_id' => 2,
                'post_id' => 2,
                'votes_count' => 6,
                'is_approved' => true,
            ]),
        ]);

        // Create some votes (avoiding duplicates)
        foreach ($posts as $post) {
            // Random votes for posts
            $voteCount = rand(5, 15);
            $usedUsers = collect();
            for ($i = 0; $i < $voteCount; $i++) {
                $user = $users->random();
                if (!$usedUsers->contains($user->id)) {
                    Vote::create([
                        'user_id' => $user->id,
                        'votable_id' => $post->id,
                        'votable_type' => 'App\Models\Post',
                        'type' => rand(0, 1) ? 'upvote' : 'downvote',
                    ]);
                    $usedUsers->push($user->id);
                }
            }
        }

        foreach ($comments as $comment) {
            // Random votes for comments
            $voteCount = rand(3, 8);
            $usedUsers = collect();
            for ($i = 0; $i < $voteCount; $i++) {
                $user = $users->random();
                if (!$usedUsers->contains($user->id)) {
                    Vote::create([
                        'user_id' => $user->id,
                        'votable_id' => $comment->id,
                        'votable_type' => 'App\Models\Comment',
                        'type' => rand(0, 1) ? 'upvote' : 'downvote',
                    ]);
                    $usedUsers->push($user->id);
                }
            }
        }
    }
}