<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Connector;
use App\Models\Bundle;
use App\Models\Licence;
use App\Models\OrderItem;
use App\Services\LicenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class LicenceController extends Controller
{
    protected LicenceService $licenceService;

    public function __construct(LicenceService $licenceService)
    {
        $this->licenceService = $licenceService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(OrderItem $orderItem): JsonResponse
    {
        return response()->json(
            $orderItem->licences->all()
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    public function overview(OrderItem $orderItem): JsonResponse
    {
        return response()->json([
            'available' => $orderItem->getAvailableLicencesCount()
        ]);
    }

    public function createLmsBundleConnectorToken(Request $request, Client $client, Bundle $bundle): JsonResponse
    {
        $inputs = $this->TokenEndpointValidatedInputs($request);

        $connector = Connector::getLmsBundleConnector($client, $bundle);

        if (!empty($connector)) {
            $token = $this->licenceService->getTokenFromConnector(
                $connector,
                $inputs->get('user_id'),
                $inputs->get('user_name')
            );

            return response()->json(['token' => $token]);
        } else {
            throw new ApiException('No Connector found for this Client and Bundle', 403);
        }
    }

    /**
     * Create a token for a given LMS user
     *
     * @param Request $request
     * @param Connector $connector
     * @return JsonResponse
     * @throws ApiException
     */
    public function createCustomScormConnectorToken(Request $request, Connector $connector): JsonResponse
    {
        $inputs = $this->TokenEndpointValidatedInputs($request);

        $token = $this->licenceService->getTokenFromConnector($connector, $inputs->get('user_id'), $inputs->get('user_name'));
        return response()->json(['token' => $token]);
    }

    public function activate(Request $request, OrderItem $orderItem)
    {
        $request->validate(['user_id' => 'required|string|max:254']); //254 chars is IETF max email length
        $userId = $request->input('user_id');

        $licence = $this->licenceService->enrolUser($userId, $orderItem);

        if ($licence) {
            return response()->json($licence);
        }

        return response()->json(['message' => 'Cannot Assign: All Licences are currently in use.'])->setNotModified();
    }

    public function isUserEnrolled(OrderItem $orderItem, string $userId): JsonResponse
    {
        $enrolled = $this->licenceService->isUserLicencedForOrderItem($userId, $orderItem);
        return response()->json(['enrolled' => $enrolled]);
    }

    public function reset(Licence $licence): JsonResponse
    {
        $this->authorize('reset', $licence);

        return response()->json(
            $licence->reset()
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param OrderItem $orderItem
     * @param Licence $licence
     * @return JsonResponse
     */
    public function update(Request $request, OrderItem $orderItem, Licence $licence): JsonResponse
    {
        //TODO: refactor into form request if more rules are added
        $request->validate(
            [
                'activated' => 'required|in:true,1',
                'user_id' => 'required|string|max:32',
            ],
            [
                'activated.in' => 'Field must be True.'
            ]
        );

        $activated = $this->licenceService
            ->setLicence($licence)
            ->activateLicence($request->input('user_id'));

        if ($activated) {
            return response()->json($licence);
        }

        return response()->json()->setNotModified();
    }

    protected function TokenEndpointValidatedInputs(Request $request): Collection
    {
        return collect($request->validate([
            'user_id' => 'required|string|max:254',
            'user_name' => 'required|string|max:50',
        ]));
    }
}
