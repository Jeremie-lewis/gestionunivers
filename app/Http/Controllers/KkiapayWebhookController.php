<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Payment; // Si tu as un modèle de paiement
use Illuminate\Support\Facades\Http;

class KkiapayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Log ou debug du corps reçu
        Log::info('Kkiapay webhook reçu:', $request->all());

        // Extraire les infos utiles
        $transactionId = $request->input('transactionId');
        $status = $request->input('status'); // En général: SUCCESSFUL, FAILED, etc.
        $metadata = json_decode($request->input('data'), true);
        $userId = $metadata['user_id'] ?? null;

        // Exemple de traitement
        if ($status === 'SUCCESS' && $transactionId && $userId) {
            // Mettre à jour ou enregistrer dans ta table de paiements
            Payment::updateOrCreate(
                ['transaction_id' => $transactionId],
                [
                    'user_id' => $userId,
                    'status' => 'success',
                    'amount' => $request->input('amount'),
                    'payment_method' => 'kkiapay',
                    'raw_response' => json_encode($request->all())
                ]
            );

            return response()->json(['message' => 'Webhook traité avec succès'], 200);
        }

        return response()->json(['message' => 'Transaction non valide ou incomplète'], 400);
    }
}
