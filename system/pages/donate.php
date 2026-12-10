<?php
/**
 * Donate Page - Multiple Payment Methods
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Donate Thaloria';

// Informacion de metodos de pago
$paymentMethods = array(
    'binance' => array(
        'name' => 'Binance (USDT)',
        'icon' => 'fa-bitcoin',
        'account_number' => 'TU_NUMERO_BINANCE',
        'account_name' => 'Nombre en Binance',
        'instructions' => 'Envia USDT a la direccion proporcionada. Asegurate de usar la red correcta.',
        'whatsapp_message' => 'Hola quiero donar via binance'
    ),
    'mexico' => array(
        'name' => 'Transferencia/OXXO México',
        'icon' => 'fa-money-bill-wave',
        'account_number' => 'NUMERO_CUENTA_MEXICO',
        'account_name' => 'Nombre Banco México',
        'instructions' => 'Puedes realizar transferencia bancaria o pago en OXXO. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via transferencia oxxo mexico'
    ),
    'chile' => array(
        'name' => 'Transferencia Chile',
        'icon' => 'fa-university',
        'account_number' => 'NUMERO_CUENTA_CHILE',
        'account_name' => 'Nombre Banco Chile',
        'instructions' => 'Realiza transferencia bancaria. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via transferencia chile'
    ),
    'venezuela' => array(
        'name' => 'Pago Móvil Venezuela',
        'icon' => 'fa-mobile-alt',
        'account_number' => 'NUMERO_TELEFONO_VENEZUELA',
        'account_name' => 'Nombre Pago Móvil',
        'instructions' => 'Realiza pago móvil desde tu banco. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via pago movil venezuela'
    ),
    'tibia_coins' => array(
        'name' => 'Tibia Coins Tibia Global',
        'icon' => 'fa-coins',
        'account_number' => 'NOMBRE_PERSONAJE_TIBIA',
        'account_name' => 'Personaje Receptor',
        'instructions' => 'Compra Tibia Coins en Tibia Global y transferelas al personaje indicado. 125 TC = $5 USD, 250 TC = $10 USD, 500 TC = $20 USD, 1,250 TC = $50 USD.',
        'whatsapp_message' => 'Hola quiero donar via tibia coins'
    ),
    'europa' => array(
        'name' => 'Transferencias Europa',
        'icon' => 'fa-euro-sign',
        'account_number' => 'IBAN_EUROPA',
        'account_name' => 'Nombre Banco Europa',
        'instructions' => 'Realiza transferencia SEPA. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via transferencia europa'
    ),
    'colombia' => array(
        'name' => 'Nequi / Bancolombia',
        'icon' => 'fa-wallet',
        'account_number' => 'NUMERO_NEQUI_BANCOLOMBIA',
        'account_name' => 'Nombre Nequi/Bancolombia',
        'instructions' => 'Puedes pagar por Nequi o transferencia Bancolombia. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via nequi bancolombia'
    ),
    'peru' => array(
        'name' => 'Yape Perú',
        'icon' => 'fa-mobile-alt',
        'account_number' => 'NUMERO_YAPE',
        'account_name' => 'Nombre Yape',
        'instructions' => 'Realiza pago por Yape. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via yape peru'
    ),
    'zelle' => array(
        'name' => 'Zelle EEUU',
        'icon' => 'fa-dollar-sign',
        'account_number' => 'EMAIL_ZELLE',
        'account_name' => 'Nombre Zelle',
        'instructions' => 'Realiza pago por Zelle desde tu banco estadounidense. El cambio se calcula a tasa Binance del dia.',
        'whatsapp_message' => 'Hola quiero donar via zelle'
    )
);

// Precios disponibles
// Proporción: $10 USD = 250 Tibia Coins Global
// $5 USD = 125 Tibia Coins Global (mitad de $10)
// $50 USD = 1,250 Tibia Coins Global (5 veces $10)
$prices = array(
    array('usd' => 5, 'coins' => 750, 'tibia_coins_rl' => 125),
    array('usd' => 10, 'coins' => 1500, 'tibia_coins_rl' => 250),
    array('usd' => 20, 'coins' => 3000, 'tibia_coins_rl' => 500),
    array('usd' => 50, 'coins' => 7500, 'tibia_coins_rl' => 1250)
);

$content = '
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 style="margin-bottom: 20px; text-align: center;">Donate Thaloria</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong>Important Information:</strong><br><br>
                All prices are in <strong>USD Dollars</strong>, but the exchange rate to your local currency will be calculated at <strong>Binance rate</strong> of the day.<br><br>
                <strong>After making your payment:</strong> Send the payment proof photo via WhatsApp:<br>
                <a href="https://wa.me/+584143367968?text=Hola%2C%20quiero%20enviar%20comprobante%20de%20pago" target="_blank" class="btn btn-success btn-sm" style="margin-top: 10px;">
                    <i class="fa fa-whatsapp"></i> Send Payment Proof via WhatsApp
                </a>
            </div>

            <h2>Available Packages</h2>
            <div class="row">
';
foreach ($prices as $price) {
    $content .= '
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center" style="border: 2px solid #337ab7;">
                        <div class="panel-heading" style="background-color: #337ab7; color: white;">
                            <h3 style="margin: 10px 0;">$' . $price['usd'] . ' USD</h3>
                        </div>
                        <div class="panel-body" style="min-height: 150px;">
                            <h4 style="color: #5cb85c; font-weight: bold; margin-bottom: 15px;">' . number_format($price['coins']) . ' Thaloria Tibia Coins</h4>';
    if ($price['tibia_coins_rl']) {
        $content .= '<hr style="margin: 15px 0;">';
        $content .= '<p style="color: #f0ad4e; margin-bottom: 5px;"><strong>OR</strong></p>';
        $content .= '<p style="color: #f0ad4e; margin-bottom: 0;">' . number_format($price['tibia_coins_rl']) . ' Tibia Coins<br><small>(Tibia Global)</small></p>';
    }
    $content .= '
                        </div>
                    </div>
                </div>';
}

$content .= '
            </div>

            <hr>

            <h2 style="margin-top: 30px;">Payment Methods</h2>
            <p class="lead" style="margin-bottom: 20px;">Select your preferred payment method:</p>

            <div class="row">
                <div class="col-md-12">
                    <div class="btn-group-vertical btn-group-lg" role="group" style="width: 100%;">
';

foreach ($paymentMethods as $key => $method) {
    $content .= '
                        <button type="button" class="btn btn-default payment-method-btn" data-method="' . $key . '" style="margin-bottom: 10px; text-align: left; padding: 15px;">
                            <i class="fa ' . $method['icon'] . '" style="margin-right: 10px;"></i>
                            <strong>' . htmlspecialchars($method['name']) . '</strong>
                        </button>';
}

$content .= '
                    </div>
                </div>
            </div>

            <hr>

            <!-- Payment Method Details (Hidden by default) -->
            <div id="payment-details" style="display: none;">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 id="payment-method-name" class="panel-title"></h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12" style="text-align: center;">
                                <div style="margin-bottom: 30px;">
                                    <a id="whatsapp-button" href="https://wa.me/+584143367968" target="_blank" class="btn btn-success btn-lg" style="padding: 20px 50px; font-size: 20px;">
                                        <i class="fa fa-whatsapp"></i> Contactar por WhatsApp
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-12" style="margin-top: 20px;">
                                <h4>Available Packages</h4>
                                <div class="list-group">';

foreach ($prices as $price) {
    $content .= '
                                    <div class="list-group-item">
                                        <h5 class="list-group-item-heading" style="margin-bottom: 10px;">
                                            <strong>$' . $price['usd'] . ' USD</strong> - ' . number_format($price['coins']) . ' Thaloria Tibia Coins';
    if ($price['tibia_coins_rl']) {
        $content .= ' <small>o ' . number_format($price['tibia_coins_rl']) . ' Tibia Coins (Tibia Global)</small>';
    }
    $content .= '
                                        </h5>
                                    </div>';
}

$content .= '
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h2>Important Notes</h2>
            <div class="well">
                <ul style="line-height: 1.8;">
                    <li style="margin-bottom: 10px;"><strong>Exchange Rate:</strong> All prices are in USD, but the conversion to your local currency will be calculated at the <strong>Binance exchange rate</strong> of the day.</li>
                    <li style="margin-bottom: 10px;"><strong>Tibia Coins RL:</strong> You can also pay with Tibia Coins from Tibia Global (125 TC = $5 USD, 250 TC = $10 USD, 500 TC = $20 USD, 1,250 TC = $50 USD).</li>
                    <li style="margin-bottom: 10px;"><strong>Payment Confirmation:</strong> After making your payment, send the payment proof photo via WhatsApp: <a href="https://wa.me/+584143367968?text=Hola%2C%20quiero%20enviar%20comprobante%20de%20pago" target="_blank">https://wa.me/+584143367968</a> to receive your Tibia Coins.</li>
                    <li style="margin-bottom: 10px;"><strong>Processing Time:</strong> Tibia Coins are usually delivered within 24 hours after payment confirmation.</li>
                    <li style="margin-bottom: 10px;"><strong>Support:</strong> If you have any questions, contact us via Discord or in-game.</li>
                </ul>
            </div>

            <h2>Contact Information</h2>
            <div class="well">
                <p style="margin-bottom: 10px;"><strong>WhatsApp:</strong> <a href="https://wa.me/+584143367968?text=Hola%2C%20quiero%20enviar%20comprobante%20de%20pago" target="_blank">Send Payment Proof</a></p>
                <p style="margin-bottom: 10px;"><strong>Discord:</strong> [Your Discord Server Link]</p>
                <p style="margin-bottom: 10px;"><strong>In-Game:</strong> Contact any administrator</p>
                <p style="margin-bottom: 0;"><strong>Email:</strong> [Your Email]</p>
            </div>
        </div>
    </div>
</div>

<script>
// Payment method data
var paymentMethods = ' . json_encode($paymentMethods) . ';

// Handle payment method selection
document.addEventListener("DOMContentLoaded", function() {
    var buttons = document.querySelectorAll(".payment-method-btn");
    var detailsPanel = document.getElementById("payment-details");
    var methodName = document.getElementById("payment-method-name");
    var whatsappButton = document.getElementById("whatsapp-button");
    
    buttons.forEach(function(button) {
        button.addEventListener("click", function() {
            var methodKey = this.getAttribute("data-method");
            var method = paymentMethods[methodKey];
            
            if (method) {
                methodName.textContent = method.name;
                
                // Update WhatsApp button with personalized message
                if (method.whatsapp_message) {
                    var encodedMessage = encodeURIComponent(method.whatsapp_message);
                    whatsappButton.href = "https://wa.me/+584143367968?text=" + encodedMessage;
                } else {
                    whatsappButton.href = "https://wa.me/+584143367968";
                }
                
                detailsPanel.style.display = "block";
                
                // Scroll to details
                detailsPanel.scrollIntoView({ behavior: "smooth", block: "start" });
                
                // Update button styles
                buttons.forEach(function(btn) {
                    btn.classList.remove("btn-primary");
                    btn.classList.add("btn-default");
                });
                this.classList.remove("btn-default");
                this.classList.add("btn-primary");
            }
        });
    });
});
</script>
';

require_once SYSTEM . 'template.php';
?>
