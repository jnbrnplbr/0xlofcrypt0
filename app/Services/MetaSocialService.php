<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MetaSocialService
{
    protected string $baseUrl = "https://graph.facebook.com/v25.0";

    /**
     * Fetch unified posts from FB and IG
     */
    public function getLatestPosts()
    {
        return Cache::remember('meta_social_feed', 600, function () {
            return collect([
                $this->fetchFacebookPosts(),
                $this->fetchInstagramPosts(),
            ])->collapse()->sortByDesc('created_time')->values();
        });
    }

    private function fetchFacebookPosts()
    {
        $response = Http::get("{$this->baseUrl}/me/feed", [
            'access_token' => env('FB_ACCESS_KEY'),
            'fields' => 'id,message,created_time,full_picture',
            'limit' => 5
        ]);

        return collect($response->json('data'))->map(fn($post) => [
            'id' => $post['id'],
            'platform' => 'facebook',
            'content' => $post['message'] ?? 'Photo post',
            'image' => $post['full_picture'] ?? null,
            'created_at' => $post['created_time'],
        ]);
    }

    private function fetchInstagramPosts()
    {
        // For IG, you first need your Business ID which is linked to your FB Page
        $businessId = env('IG_BUSINESS_ID'); 
        
        $response = Http::get("{$this->baseUrl}/{$businessId}/media", [
            'access_token' => env('FB_ACCESS_KEY'), // Usually uses the Page token
            'fields' => 'id,caption,media_url,timestamp,permalink',
            'limit' => 5
        ]);

        return collect($response->json('data'))->map(fn($post) => [
            'id' => $post['id'],
            'platform' => 'instagram',
            'content' => $post['caption'] ?? '',
            'image' => $post['media_url'] ?? null,
            'created_at' => $post['timestamp'],
        ]);
    }
}