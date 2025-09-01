<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ExemptClientEmailAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ExemptClientEmailAddressController extends Controller
{
    public function index(string $clientId): JsonResponse
    {
        return response()->json(ExemptClientEmailAddress::where('scope', $clientId)->get());
    }

    public function store(Request $request, Client $client): JsonResponse
    {
        $attrs = collect($this->validateRequest($request));

        $model = ExemptClientEmailAddress::create([
            'email_address' => $attrs->get('email_address'),
            'scope' => $client->id
        ]);

        return response()->json($model, Response::HTTP_CREATED);
    }

    public function destroy(string $clientId,string $email): Response
    {
        $model = ExemptClientEmailAddress::where('email_address', $email)
            ->where('scope', $clientId)
            ->first();

        $model?->delete();

        return response()->noContent();
    }

    public function destroyBulk(Request $request): Response
    {
        $data = collect($request->validate(['email_addresses.*' => ['required', 'email']]));

        ExemptClientEmailAddress::whereIn(
            'email_address',
            $data->get('email_addresses')
        )->delete();

        return response()->noContent();
    }

    protected function validateRequest(Request $request): Collection
    {
        $fields = [
            'email_address' => 'required|max:254'
        ];

        return collect($request->validate($fields));
    }
}
