<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'etudiant_id',
        'transaction_id',
        'amount',
        'status',
        'payment_method',
        'payment_type',
        'academic_year',
        'semester',
        'payment_data',
        'refund_reason',
        'refunded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_data' => 'array',
        'refunded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the student that owns the payment.
     */
    public function student()
    {
        return $this->belongsTo(Etudiant::class);
    }

    /**
     * Get the user through the student relationship.
     */
    public function user()
    {
        return $this->hasOneThrough(User::class, Etudiant::class, 'id', 'id', 'etudiant_id', 'user_id');
    }

    /**
     * Scope a query to only include successful payments.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include failed payments.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include refunded payments.
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    /**
     * Scope a query to only include pending payments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include inscription payments.
     */
    public function scopeInscription($query)
    {
        return $query->where('payment_type', 'inscription');
    }

    /**
     * Scope a query to only include tuition payments.
     */
    public function scopeTuition($query)
    {
        return $query->where('payment_type', 'tuition');
    }

    /**
     * Get the formatted amount.
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Get the status badge color.
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'completed' => 'success',
            'failed' => 'danger',
            'refunded' => 'warning',
            'pending' => 'info',
            default => 'secondary'
        };
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'completed' => 'Complété',
            'failed' => 'Échoué',
            'refunded' => 'Remboursé',
            'pending' => 'En attente',
            default => 'Inconnu'
        };
    }

    /**
     * Get the payment type label.
     */
    public function getPaymentTypeLabelAttribute()
    {
        return match($this->payment_type) {
            'inscription' => 'Frais d\'inscription',
            'tuition' => 'Frais de scolarité',
            'exam_fee' => 'Frais d\'examen',
            'library_fee' => 'Frais de bibliothèque',
            'other' => 'Autres frais',
            default => ucfirst($this->payment_type)
        };
    }

    /**
     * Check if the payment can be refunded.
     */
    public function canBeRefunded()
    {
        return $this->status === 'completed' && 
               $this->created_at->diffInDays(now()) <= 30; // Remboursement possible dans les 30 jours
    }

    /**
     * Get the payment method label.
     */
    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'kkiapay' => 'KkiaPay',
            'mobile_money' => 'Mobile Money',
            'bank_card' => 'Carte bancaire',
            'bank_transfer' => 'Virement bancaire',
            default => ucfirst($this->payment_method)
        };
    }

    /**
     * Get the transaction reference for display.
     */
    public function getTransactionReferenceAttribute()
    {
        return strtoupper(substr($this->transaction_id, 0, 8)) . '...';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            // Générer un ID de transaction unique si non fourni
            if (empty($payment->transaction_id)) {
                $payment->transaction_id = 'TXN_' . time() . '_' . uniqid();
            }

            // Définir l'année académique par défaut
            if (empty($payment->academic_year)) {
                $payment->academic_year = date('Y') . '-' . (date('Y') + 1);
            }
        });
    }
}

