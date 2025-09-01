<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Repositories\Lms;
use App\Http\Requests\OrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Models\OrderItem;
use App\Services\OrderItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class OrderItemController extends Controller
{
    protected Lms $lms;
    protected OrderItemService $orderItemService;

    public function __construct(Lms $lms, OrderItemService $orderItemService)
    {
        $this->lms = $lms;
        $this->orderItemService = $orderItemService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(
            $this->orderItemService->getAll()
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param OrderItemRequest $request
     * @return JsonResponse
     * @throws ApiException
     */
    public function store(OrderItemRequest $request): JsonResponse
    {
        $attrs = $request->safe()->collect();

        $orderItem = $this->orderItemService->store($attrs);

        return response()->json($orderItem, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     *
     * @param OrderItem $item
     * @return JsonResponse
     */
    public function show(OrderItem $item): JsonResponse
    {
        return response()->json(
            $this->orderItemService
                ->setOrderItem($item)
                ->get()
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateOrderItemRequest $request
     * @param OrderItem $item
     * @return Response
     * @throws ApiException
     */
    public function update(UpdateOrderItemRequest $request, OrderItem $item): Response
    {
        $validatedData = $request->safe()->collect();

        $this->orderItemService->update($item->id, $validatedData);

        return response()->noContent();
    }
}
