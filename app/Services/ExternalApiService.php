<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ExternalApiService
{
    protected $baseUrl;
    protected $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.external_api.base_url');
        $this->timeout = config('services.external_api.timeout', 30);
    }

    /**
     * Get all posts from external API
     */
    public function getAllPosts()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->baseUrl . '/posts');

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status()
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch posts',
                'status' => $response->status()
            ];

        } catch (Exception $e) {
            Log::error('External API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get single post by ID
     */
    public function getPostById($id)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->baseUrl . "/posts/{$id}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            if ($response->status() === 404) {
                return [
                    'success' => false,
                    'message' => 'Post not found'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch post'
            ];

        } catch (Exception $e) {
            Log::error('External API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create new post to external API
     */
    public function createPost($data)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post($this->baseUrl . '/posts', [
                    'title' => $data['title'],
                    'body' => $data['body'],
                    'userId' => $data['userId'] ?? 1
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'message' => 'Post created successfully'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to create post'
            ];

        } catch (Exception $e) {
            Log::error('External API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get posts with query parameters
     */
    public function getPostsByUserId($userId)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->baseUrl . '/posts', [
                    'userId' => $userId
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'count' => count($response->json())
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch user posts'
            ];

        } catch (Exception $e) {
            Log::error('External API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Example with headers and authentication
     */
    public function getDataWithAuth($endpoint)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . config('services.external_api.api_key')
                ])
                ->get($this->baseUrl . $endpoint);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            if ($response->status() === 401) {
                return [
                    'success' => false,
                    'message' => 'Unauthorized - Invalid API key'
                ];
            }

            return [
                'success' => false,
                'message' => 'Request failed',
                'status' => $response->status()
            ];

        } catch (Exception $e) {
            Log::error('External API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }
}
