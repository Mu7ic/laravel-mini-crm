<?php

namespace App\Http\Controllers\Api;

use App\Actions\CaptureLead;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use Illuminate\Http\JsonResponse;

class LeadController extends Controller
{
    public function __invoke(StoreLeadRequest $request, CaptureLead $captureLead): JsonResponse
    {
        /** @var array{name: string, email?: string|null, phone?: string|null, company?: string|null, message?: string|null, page?: string|null} $lead */
        $lead = $request->validated();

        $deal = $captureLead($lead);

        return response()->json(['deal_id' => $deal->getKey()], 201);
    }
}
