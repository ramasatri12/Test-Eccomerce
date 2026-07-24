<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Exception;

class OrderController extends Controller
{
    use ApiResponse;

    protected $orderService;

    // Inject OrderService melalui constructor
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    // Public: POST /api/orders
    public function store(OrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->createOrder($request->validated());
            
            return $this->successResponse($order, 201);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 400);
        }
    }

    // Admin Only: GET /api/orders
    public function index(): JsonResponse
    {
        $orders = Order::with('items')->get();
        return $this->successResponse($orders);
    }

    // Admin Only: GET /api/orders/{id}
    public function show($id): JsonResponse
    {
        $order = Order::with('items.product')->find($id);

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan', null, 404);
        }

        return $this->successResponse($order);
    }
}