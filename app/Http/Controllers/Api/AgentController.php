<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgentInferenceRequest;
use App\Services\NewDealAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class AgentController extends Controller
{
    public function __construct(
        private readonly NewDealAgentService $agentService
    ) {}

    /**
     * POST /api/agent/infer
     *
     * Reçoit un message utilisateur et retourne la réponse de l'agent NewDeal.
     *
     * Body JSON attendu :
     * {
     *   "input_as_text": "Votre question ici"
     * }
     *
     * Réponse JSON :
     * {
     *   "success": true,
     *   "output_text": "Réponse de l'agent...",
     *   "guardrail_triggered": false
     * }
     */
    public function infer(AgentInferenceRequest $request): JsonResponse
    {
        try {
            $result = $this->agentService->runWorkflow(
                $request->validated('input_as_text')
            );

            return response()->json([
                'success'            => true,
                'output_text'        => $result['output_text'],
                'guardrail_triggered' => $result['guardrail_triggered'],
            ]);
        } catch (\Throwable $e) {
            Log::error('AgentController: erreur lors de l\'inférence.', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement de votre requête.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
