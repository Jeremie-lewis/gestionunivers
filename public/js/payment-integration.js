// Intégration frontend Kkiapay pour GestEtud
// Ce fichier contient toutes les fonctions nécessaires pour gérer les paiements côté client

class KkiapayPaymentManager {
    constructor(config) {
        this.config = {
            publicKey: config.publicKey,
            amount: config.amount || 50000,
            currency: config.currency || 'XOF',
            position: config.position || 'center',
            theme: config.theme || '#2563eb',
            sandbox: config.sandbox || true,
            callback: config.callback || null,
            ...config
        };
        
        this.isKkiapayLoaded = false;
        this.loadKkiapaySDK();
    }

    /**
     * Charger le SDK Kkiapay
     */
    loadKkiapaySDK() {
        if (window.openKkiapayWidget) {
            this.isKkiapayLoaded = true;
            return Promise.resolve();
        }

        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://cdn.kkiapay.me/k.js';
            script.onload = () => {
                this.isKkiapayLoaded = true;
                resolve();
            };
            script.onerror = () => {
                reject(new Error('Impossible de charger le SDK Kkiapay'));
            };
            document.head.appendChild(script);
        });
    }

    /**
     * Ouvrir le widget de paiement Kkiapay
     */
    async openPaymentWidget(customConfig = {}) {
        try {
            // Attendre que le SDK soit chargé
            if (!this.isKkiapayLoaded) {
                await this.loadKkiapaySDK();
            }

            const paymentConfig = {
                amount: customConfig.amount || this.config.amount,
                position: customConfig.position || this.config.position,
                callback: customConfig.callback || this.config.callback,
                data: JSON.stringify({
                    user_id: customConfig.userId || window.userId,
                    payment_type: customConfig.paymentType || 'inscription',
                    amount: customConfig.amount || this.config.amount,
                    timestamp: Date.now()
                }),
                theme: customConfig.theme || this.config.theme,
                key: this.config.publicKey,
                sandbox: this.config.sandbox
            };

            // Ouvrir le widget Kkiapay
            window.openKkiapayWidget(paymentConfig);

        } catch (error) {
            console.error('Erreur lors de l\'ouverture du widget de paiement:', error);
            this.showNotification('Erreur lors du chargement du système de paiement', 'error');
        }
    }

    /**
     * Vérifier le statut d'un paiement
     */
    async verifyPayment(transactionId, userId) {
        try {
            const response = await fetch('/payment/verify', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    transaction_id: transactionId,
                    user_id: userId
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Paiement confirmé avec succès !', 'success');
                // Recharger la page après 2 secondes
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
                return true;
            } else {
                this.showNotification(data.message || 'Erreur lors de la vérification du paiement', 'error');
                return false;
            }

        } catch (error) {
            console.error('Erreur lors de la vérification:', error);
            this.showNotification('Erreur de connexion lors de la vérification', 'error');
            return false;
        }
    }

    /**
     * Afficher une notification
     */
    showNotification(message, type = 'info', duration = 5000) {
        // Créer le conteneur de notifications s'il n'existe pas
        let container = document.getElementById('notification-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notification-container';
            container.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                max-width: 350px;
            `;
            document.body.appendChild(container);
        }

        // Créer la notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };
        
        const icons = {
            success: 'bi-check-circle',
            error: 'bi-x-circle',
            warning: 'bi-exclamation-triangle',
            info: 'bi-info-circle'
        };

        notification.innerHTML = `
            <div style="
                background: white;
                border-radius: 8px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                margin-bottom: 10px;
                padding: 16px;
                transform: translateX(400px);
                transition: transform 0.3s ease;
                border-left: 4px solid ${colors[type]};
            ">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="bi ${icons[type]}" style="color: ${colors[type]}; font-size: 1.2rem;"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1f2937; margin-bottom: 4px;">
                            ${type.charAt(0).toUpperCase() + type.slice(1)}
                        </div>
                        <div style="color: #6b7280; font-size: 0.875rem;">
                            ${message}
                        </div>
                    </div>
                    <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                            style="background: none; border: none; color: #9ca3af; cursor: pointer; font-size: 1.2rem;">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;

        container.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => {
            notification.firstElementChild.style.transform = 'translateX(0)';
        }, 100);

        // Suppression automatique
        if (duration > 0) {
            setTimeout(() => {
                notification.firstElementChild.style.transform = 'translateX(400px)';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }, duration);
        }
    }

    /**
     * Gérer le callback de succès de paiement
     */
    handlePaymentSuccess(response) {
        console.log('Paiement réussi:', response);
        
        // Extraire les données du callback
        const transactionId = response.transactionId;
        const userId = JSON.parse(response.data || '{}').user_id;

        if (transactionId && userId) {
            // Vérifier le paiement côté serveur
            this.verifyPayment(transactionId, userId);
        } else {
            this.showNotification('Données de transaction manquantes', 'error');
        }
    }

    /**
     * Gérer l'échec de paiement
     */
    handlePaymentFailure(error) {
        console.error('Échec du paiement:', error);
        this.showNotification('Le paiement a échoué. Veuillez réessayer.', 'error');
    }

    /**
     * Gérer l'annulation de paiement
     */
    handlePaymentCancel() {
        console.log('Paiement annulé par l\'utilisateur');
        this.showNotification('Paiement annulé', 'warning');
    }
}

// Fonctions globales pour l'intégration avec le tableau de bord
let paymentManager;

/**
 * Initialiser le gestionnaire de paiement
 */
function initializePaymentManager(config) {
    paymentManager = new KkiapayPaymentManager(config);
    return paymentManager;
}

/**
 * Ouvrir la modal de paiement
 */
function openPaymentModal() {
    const modal = document.getElementById('paymentModal');
    if (modal) {
        modal.style.display = 'flex';
    }
}

/**
 * Fermer la modal de paiement
 */
function closePaymentModal() {
    const modal = document.getElementById('paymentModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

/**
 * Initier le paiement Kkiapay
 */
function initKkiapayPayment() {
    if (!paymentManager) {
        console.error('Gestionnaire de paiement non initialisé');
        return;
    }

    // Configuration du paiement
    const paymentConfig = {
        userId: window.userId || document.querySelector('meta[name="user-id"]')?.getAttribute('content'),
        amount: window.paymentAmount || 50000,
        paymentType: 'inscription',
        callback: '/payment/callback'
    };

    // Ouvrir le widget de paiement
    paymentManager.openPaymentWidget(paymentConfig);
    
    // Fermer la modal
    closePaymentModal();
}

/**
 * Vérifier le statut de paiement de l'utilisateur
 */
async function checkPaymentStatus() {
    try {
        const response = await fetch('/payment/status', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });

        const data = await response.json();
        
        if (data.paid) {
            // Masquer les alertes de paiement
            const paymentAlerts = document.querySelectorAll('.payment-alert');
            paymentAlerts.forEach(alert => alert.style.display = 'none');
            
            // Déverrouiller le contenu
            const lockedContent = document.querySelectorAll('.locked-content');
            lockedContent.forEach(content => {
                content.classList.remove('locked-content');
                const overlay = content.querySelector('.locked-overlay');
                if (overlay) overlay.remove();
            });
        }

    } catch (error) {
        console.error('Erreur lors de la vérification du statut:', error);
    }
}

/**
 * Afficher l'historique des paiements
 */
async function loadPaymentHistory() {
    try {
        const response = await fetch('/payment/history', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });

        const data = await response.json();
        
        // Afficher l'historique dans une modal ou une section dédiée
        displayPaymentHistory(data.payments);

    } catch (error) {
        console.error('Erreur lors du chargement de l\'historique:', error);
        paymentManager?.showNotification('Erreur lors du chargement de l\'historique', 'error');
    }
}

/**
 * Afficher l'historique des paiements
 */
function displayPaymentHistory(payments) {
    // Créer ou mettre à jour la section d'historique
    let historyContainer = document.getElementById('payment-history-container');
    
    if (!historyContainer) {
        historyContainer = document.createElement('div');
        historyContainer.id = 'payment-history-container';
        historyContainer.className = 'payment-history-modal';
        historyContainer.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Historique des paiements</h4>
                    <button onclick="closePaymentHistory()" class="btn-close">&times;</button>
                </div>
                <div class="modal-body" id="payment-history-list">
                    <!-- Contenu généré dynamiquement -->
                </div>
            </div>
        `;
        document.body.appendChild(historyContainer);
    }

    const historyList = document.getElementById('payment-history-list');
    
    if (payments.length === 0) {
        historyList.innerHTML = '<p class="text-center text-muted">Aucun paiement trouvé</p>';
    } else {
        historyList.innerHTML = payments.map(payment => `
            <div class="payment-item">
                <div class="payment-info">
                    <div class="payment-ref">${payment.transaction_reference}</div>
                    <div class="payment-date">${new Date(payment.created_at).toLocaleDateString('fr-FR')}</div>
                </div>
                <div class="payment-amount">${payment.formatted_amount}</div>
                <div class="payment-status">
                    <span class="badge badge-${payment.status_badge_color}">${payment.status_label}</span>
                </div>
            </div>
        `).join('');
    }

    historyContainer.style.display = 'flex';
}

/**
 * Fermer l'historique des paiements
 */
function closePaymentHistory() {
    const historyContainer = document.getElementById('payment-history-container');
    if (historyContainer) {
        historyContainer.style.display = 'none';
    }
}

// Initialisation automatique au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Configuration par défaut
    const defaultConfig = {
        publicKey: window.kkiapayPublicKey || 'YOUR_KKIAPAY_PUBLIC_KEY',
        amount: window.paymentAmount || 50000,
        sandbox: window.kkiapaySandbox !== false,
        theme: '#2563eb'
    };

    // Initialiser le gestionnaire de paiement
    initializePaymentManager(defaultConfig);

    // Vérifier le statut de paiement
    checkPaymentStatus();

    // Gérer les callbacks Kkiapay globaux
    window.kkiapaySuccessCallback = function(response) {
        paymentManager?.handlePaymentSuccess(response);
    };

    window.kkiapayFailureCallback = function(error) {
        paymentManager?.handlePaymentFailure(error);
    };

    window.kkiapayCancelCallback = function() {
        paymentManager?.handlePaymentCancel();
    };

    // Fermer les modals en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-payment')) {
            closePaymentModal();
        }
        if (e.target.classList.contains('payment-history-modal')) {
            closePaymentHistory();
        }
    });
});

// Export pour utilisation dans d'autres scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { KkiapayPaymentManager, initializePaymentManager };
}

