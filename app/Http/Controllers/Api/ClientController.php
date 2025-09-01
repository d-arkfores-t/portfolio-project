<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Helpers\UtilityHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Course;
use App\Models\Licence;
use App\Models\OrderItem;
use App\Models\UserCourseProgress;
use App\Services\ClientService;
use App\Services\LicenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ClientController extends Controller
{
    protected ClientService $clientService;
    protected LicenceService $licenceService;

    public function __construct(ClientService $clientService, LicenceService $licenceService)
    {
        $this->clientService = $clientService;
        $this->licenceService = $licenceService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $clients = $this->clientService->getAll();

        return response()->json($clients);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ClientRequest $request
     * @return JsonResponse
     * @throws ApiException
     */
    public function store(ClientRequest $request): JsonResponse
    {
        $attrs = $request->safe()->collect();

        $client = $this->clientService->register($attrs);

        return response()->json($client, Response::HTTP_CREATED);
    }

    /**
     * Get the specified Client
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $client = $this->clientService->get($id);

        if (!empty($client)) {
            return response()->json($client);
        }

        throw new NotFoundHttpException();
    }

    public function showClientCourses(Client $client): JsonResponse
    {
        return response()->json(
            $client->getCourses()
        );
    }

    public function showClientOrders(Request $request, Client $client): JsonResponse
    {
        $inputs = $request->validate ([
            'bundle_id' => 'sometimes|integer',
            'course_ids' => 'sometimes|array|exists:course,id',
        ]);

        $query = $client->orderItems();

        $query->withCount([
            'licences as available_licences_count' => function ($query) {
                $query->whereNull('activated');
            },
            'licences as used_licences_count' => function ($query) {
                $query->whereNotNull('activated');
            }
        ]);

        if (UtilityHelper::keyNotEmpty('bundle_id', $inputs)) {
            $query->where('bundle_id', $inputs['bundle_id']);
        }
        if (UtilityHelper::keyNotEmpty('course_ids', $inputs)) {
            $query->wherehas('courses', function ($q) use ($inputs) {
                $q->whereIn('id', $inputs['course_ids']);
            });
        }

        return response()->json($query->get());
    }

    public function showClientConnectors(Request $request, Client $client): JsonResponse
    {
        $inputs = $request->validate([
            'bundle_id' => 'sometimes|integer',
            'course_ids' => 'sometimes|array|exists:course,id',
        ]);

        $query = $client->connectors();

        if (UtilityHelper::keyNotEmpty('bundle_id', $inputs)) {
            $query->where('bundle_id', $inputs['bundle_id']);
        }
        if (UtilityHelper::keyNotEmpty('course_ids', $inputs)) {
            $query->wherehas('course', function ($q) use ($inputs) {
                $q->whereIn('course.id', $inputs['course_ids']);
            });
        }

        return response()->json($query->get());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Client $client
     * @return void
     */
    public function update(Request $request, Client $client)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Client $client
     * @return void
     */
    public function destroy(Client $client)
    {
        //
    }
}
