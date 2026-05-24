<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\CrmLead;
use App\Models\CrmPipelineStage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $phone = $request->input('phone');
        $name  = $request->input('name', 'Novo Contato');
        $body  = $request->input('message', '');

        if (! $phone) {
            return response()->json(['error' => 'Phone required'], 400);
        }

        // 1. Find or create client
        $client = Client::firstOrCreate(
            ['phone' => $phone],
            ['name' => $name, 'cpf_cnpj' => '00000000000']
        );

        // 2. Get default "Lead" stage
        $leadStage = CrmPipelineStage::firstOrCreate(
            ['name' => 'Lead'],
            ['color' => '#6366f1', 'order' => 0]
        );

        // 3. Create lead if client doesn't have an active one
        CrmLead::firstOrCreate(
            ['client_id' => $client->id, 'crm_pipeline_stage_id' => $leadStage->id],
            ['title' => 'Oportunidade: ' . $client->name, 'value' => 0]
        );

        // 4. Update/Create conversation (from Phase 6 logic)
        $conversation = Conversation::updateOrCreate(
            ['contact_phone' => $phone],
            [
                'contact_name'           => $name,
                'last_client_message_at' => now(),
                'last_message_at'        => now(),
                'is_answered'            => false,
            ]
        );

        $conversation->messages()->create([
            'tenant_id'      => $conversation->tenant_id,
            'body'           => $body,
            'is_from_client' => true,
        ]);

        return response()->json(['status' => 'ok']);
    }
}
