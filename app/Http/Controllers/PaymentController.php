<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kkiapay\Kkiapay;
use App\Models\Payment;

class PaymentController extends Controller
{
    private $kkiapay;
    
    public function __construct()
    {
        // Initialiser Kkiapay avec les clés depuis le .env
        $this->kkiapay = new \Kkiapay\Kkiapay(
            config("services.kkiapay.public_key"),
            config("services.kkiapay.private_key"),
            config("services.kkiapay.secret"),
            config("services.kkiapay.sandbox", true) // true pour sandbox, false pour production
        );
    }

    /**
     * Callback après paiement (appelé par Kkiapay)
     */
    public function paymentCallback(Request $request)
    {
        try {
            // Récupérer les données du callback
            $transactionId = $request->input("transaction_id");
            $status = $request->input("status");
            $amount = $request->input("amount");
            $userData = json_decode($request->input("data"), true);
            
            Log::info("Callback Kkiapay reçu", [
                "transaction_id" => $transactionId,
                "status" => $status,
                "amount" => $amount,
                "user_data" => $userData
            ]);
            
            if ($status === "SUCCESS") {
                // Vérifier la transaction avec Kkiapay
                $verification = $this->verifyPayment($transactionId);
                
                if ($verification["success"]) {
                    // Récupérer l'étudiant via student_id du data payload
                    $etudiant = Etudiant::find($userData["etudiant_id"]);

                    if ($etudiant) {
                        // Enregistrer la transaction
                        Payment::create([
                            "etudiant_id" => $etudiant->id,
                            "transaction_id" => $transactionId,
                            "amount" => $amount,
                            "status" => "completed",
                            "payment_method" => "kkiapay",
                            "payment_type" => $userData["payment_type"] ?? "inscription",
                            "academic_year" => date('Y') . '-' . (date('Y') + 1),
                            "payment_data" => json_encode($request->all())
                        ]);
                        
                        Log::info("Paiement confirmé pour l'étudiant", ["etudiant_id" => $etudiant->id]);
                        
                        return response()->json([
                            "success" => true,
                            "message" => "Paiement confirmé avec succès"
                        ]);
                    }
                }
            }
            
            return response()->json([
                "success" => false,
                "message" => "Échec de la vérification du paiement"
            ], 400);
            
        } catch (\Exception $e) {
            Log::error("Erreur lors du callback de paiement", [
                "error" => $e->getMessage(),
                "trace" => $e->getTraceAsString()
            ]);
            
            return response()->json([
                "success" => false,
                "message" => "Erreur interne du serveur"
            ], 500);
        }
    }

    /**
     * Vérifier un paiement via l'API Kkiapay
     */
    public function verifyPayment($transactionId)
    {
        try {
            $response = $this->kkiapay->verifyTransaction($transactionId);
            
            Log::info("Vérification de transaction Kkiapay", [
                "transaction_id" => $transactionId,
                "response" => $response
            ]);
            
            if (isset($response["status"]) && $response["status"] === "SUCCESS") {
                return [
                    "success" => true,
                    "data" => $response
                ];
            }
            
            return [
                "success" => false,
                "message" => "Transaction non confirmée",
                "data" => $response
            ];
            
        } catch (\Exception $e) {
            Log::error("Erreur lors de la vérification de paiement", [
                "transaction_id" => $transactionId,
                "error" => $e->getMessage()
            ]);
            
            return [
                "success" => false,
                "message" => "Erreur lors de la vérification"
            ];
        }
    }

    /**
     * Vérifier le paiement via AJAX (appelé depuis le frontend)
     */
    public function ajaxVerifyPayment(Request $request)
    {
        $request->validate([
            "transaction_id" => "required|string",
            "etudiant_id" => "required|integer"
        ]);
        
        try {
            $transactionId = $request->input("transaction_id");
            $etudiantId = $request->input("etudiant_id");
            
            // Vérifier que l'étudiant appartient à l'utilisateur connecté
            $user = Auth::user();
            $etudiant = $user->etudiant;

            if (!$etudiant || $etudiant->id !== $etudiantId) {
                return response()->json([
                    "success" => false,
                    "message" => "Étudiant non autorisé"
                ], 403);
            }

            // Vérifier la transaction
            $verification = $this->verifyPayment($transactionId);
            
            if ($verification["success"]) {
                // Enregistrer la transaction si elle n'existe pas déjà
                $existingPayment = Payment::where("transaction_id", $transactionId)->first();
                if (!$existingPayment) {
                    Payment::create([
                        "etudiant_id" => $etudiant->id,
                        "transaction_id" => $transactionId,
                        "amount" => $verification["data"]["amount"] ?? 0,
                        "status" => "completed",
                        "payment_method" => "kkiapay",
                        "payment_type" => "inscription",
                        "academic_year" => date('Y') . '-' . (date('Y') + 1),
                        "payment_data" => json_encode($verification["data"])
                    ]);
                }
                
                return response()->json([
                    "success" => true,
                    "message" => "Paiement vérifié et confirmé"
                ]);
            }
            
            return response()->json([
                "success" => false,
                "message" => "Paiement non confirmé"
            ], 400);
            
        } catch (\Exception $e) {
            Log::error("Erreur lors de la vérification AJAX", [
                "error" => $e->getMessage(),
                "request" => $request->all()
            ]);
            
            return response()->json([
                "success" => false,
                "message" => "Erreur interne du serveur"
            ], 500);
        }
    }

    /**
     * Vérifier le statut de paiement (pour AJAX)
     */
    public function checkPaymentStatus()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant;

        if (!$etudiant) {
            return response()->json([
                "paid" => false,
                "message" => "Profil étudiant non trouvé"
            ]);
        }

        return response()->json([
            "paid" => $etudiant->hasPaidInscription()
        ]);
    }

    /**
     * Afficher l'historique des paiements
     */
    public function paymentHistory()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant;

        if (!$etudiant) {
            return response()->json([], 404);
        }

        $payments = Payment::where("etudiant_id", $etudiant->id)
                          ->orderBy("created_at", "desc")
                          ->get();
        
        return response()->json([
            "payments" => $payments
        ]);
    }
}

