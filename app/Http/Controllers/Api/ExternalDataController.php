<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExternalDataController extends Controller
{
    protected $externalApiService;

    public function __construct(ExternalApiService $externalApiService)
    {
        $this->externalApiService = $externalApiService;
    }

    /**
     * Get all posts from external API
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $result = $this->externalApiService->getAllPosts();

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Posts retrieved successfully',
                'data' => $result['data']
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 500);
    }

    /**
     * Get single post by ID
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $result = $this->externalApiService->getPostById($id);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 404);
    }

    /**
     * Create new post
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'userId' => 'nullable|integer'
        ]);

        $result = $this->externalApiService->createPost($validated);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['data']
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 500);
    }

    /**
     * Get posts by user ID
     * 
     * @param int $userId
     * @return JsonResponse
     */
    public function getByUser($userId): JsonResponse
    {
        $result = $this->externalApiService->getPostsByUserId($userId);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'User posts retrieved successfully',
                'data' => $result['data'],
                'total' => $result['count']
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 500);
    }
}
