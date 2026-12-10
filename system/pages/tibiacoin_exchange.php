<?php
/**
 * Tibia Coin Exchange System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Tibia Coin Exchange';

// Price configuration
$BASE_COINS = 250;
$BUY_PRICE_PER_250 = 35000000;  // 35kk
$SELL_PRICE_PER_250 = 7000000;   // 7kk

// Available options
$COIN_OPTIONS = array(125, 250, 500, 1000, 2500);

// Function to calculate price
function calculateBuyPrice($amount, $baseCoins, $pricePerBase) {
    return floor(($amount / $baseCoins) * $pricePerBase);
}

function calculateSellPrice($amount, $baseCoins, $pricePerBase) {
    return floor(($amount / $baseCoins) * $pricePerBase);
}

// Function to format numbers in kk
function formatNumber($num) {
    $kk = floor($num / 1000000);
    $remainder = $num % 1000000;
    if ($remainder > 0) {
        return number_format($kk) . '.' . floor($remainder / 100000) . 'kk';
    }
    return number_format($kk) . 'kk';
}

$content = '
<style>
.system-page-content { color: #ffffff !important; }
.system-page-content h1, .system-page-content h2, .system-page-content h3, .system-page-content h4 { color: #ffd700 !important; }
.system-page-content p, .system-page-content li, .system-page-content td, .system-page-content th { color: #ffffff !important; }
.system-page-content code { background: rgba(0,0,0,0.5); color: #ffd700 !important; padding: 2px 6px; border-radius: 3px; }
.system-page-content .alert { background: rgba(20,0,0,0.8) !important; border-color: rgba(255,0,0,0.6) !important; }
.system-page-content .well { background: rgba(10,0,0,0.7) !important; border-color: rgba(139,0,0,0.5) !important; }
.system-page-content .table { background: rgba(10,0,0,0.6) !important; }
.system-page-content .table th { background: rgba(139,0,0,0.5) !important; color: #ffd700 !important; }
.system-page-content .table td { color: #ffffff !important; }
.price-buy { color: #ff6b6b !important; font-weight: bold; }
.price-sell { color: #51cf66 !important; font-weight: bold; }
.epic-star {
    display: inline-block;
    color: #ffd700;
    font-size: 0.9em;
    margin-right: 8px;
    text-shadow: 0 0 8px rgba(255, 215, 0, 0.9);
    vertical-align: middle;
}
.epic-star:before {
    content: "\272F";
}
.command-highlight {
    background: rgba(0,0,0,0.6);
    border: 2px solid rgba(255, 215, 0, 0.6);
    border-radius: 5px;
    padding: 15px;
    margin: 15px 0;
    text-align: center;
}
.command-highlight code {
    font-size: 24px;
    font-weight: bold;
    color: #ffd700;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.8);
    letter-spacing: 2px;
}
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-transfer"></span> Tibia Coin Exchange System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> What is the Exchange System?</strong><br>
                Buy and sell Tibia Coins easily from the game using the command <code>!tibiacoin</code>. 
                Exchange your gold for Tibia Coins or sell your Tibia Coins for gold quickly and securely.
            </div>

            <h2><span class="epic-star"></span>How to Use the System</h2>
            <div class="well">
                <h3><span class="glyphicon glyphicon-console"></span> Main Command</h3>
                <div class="command-highlight">
                    <code>!tibiacoin</code>
                </div>
                <p>To open the exchange window, type this command in the game chat.</p>
                <br>
                <p>From the modal window you can:</p>
                <ul>
                    <li>View your current Tibia Coins balance</li>
                    <li>Buy Tibia Coins with gold</li>
                    <li>Sell Tibia Coins for gold</li>
                    <li>View current buy and sell prices</li>
                </ul>
            </div>

            <h2><span class="epic-star"></span>Prices and Exchange Rates</h2>
            <div class="alert alert-warning">
                <strong><span class="glyphicon glyphicon-usd"></span> Base Price:</strong> Per 250 Tibia Coins<br>
                <span class="price-buy">Buy: ' . number_format($BUY_PRICE_PER_250) . ' gold (' . formatNumber($BUY_PRICE_PER_250) . ')</span><br>
                <span class="price-sell">Sell: ' . number_format($SELL_PRICE_PER_250) . ' gold (' . formatNumber($SELL_PRICE_PER_250) . ')</span>
            </div>

            <h3><span class="glyphicon glyphicon-list"></span> Available Options</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tibia Coins Amount</th>
                            <th>Buy Price</th>
                            <th>Sell Price</th>
                        </tr>
                    </thead>
                    <tbody>';

foreach ($COIN_OPTIONS as $amount) {
    $buyPrice = calculateBuyPrice($amount, $BASE_COINS, $BUY_PRICE_PER_250);
    $sellPrice = calculateSellPrice($amount, $BASE_COINS, $SELL_PRICE_PER_250);
    
    $content .= '
                        <tr>
                            <td><strong>' . number_format($amount) . '</strong></td>
                            <td class="price-buy">' . number_format($buyPrice) . ' gold (' . formatNumber($buyPrice) . ')</td>
                            <td class="price-sell">' . number_format($sellPrice) . ' gold (' . formatNumber($sellPrice) . ')</td>
                        </tr>';
}

$content .= '
                    </tbody>
                </table>
            </div>

            <h2><span class="epic-star"></span>Step-by-Step Instructions</h2>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="well">
                        <h3><span class="glyphicon glyphicon-shopping-cart"></span> To Buy Tibia Coins:</h3>
                        <ol style="padding-left: 20px;">
                            <li style="margin-bottom: 10px;">Type <code>!tibiacoin</code> in the game chat</li>
                            <li style="margin-bottom: 10px;">Select the option <strong>"Buy Tibia Coins"</strong></li>
                            <li style="margin-bottom: 10px;">Choose the amount you want to buy (125, 250, 500, 1000 or 2500)</li>
                            <li style="margin-bottom: 10px;">Confirm the transaction</li>
                            <li style="margin-bottom: 10px;">Tibia Coins will be automatically added to your account</li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="well">
                        <h3><span class="glyphicon glyphicon-usd"></span> To Sell Tibia Coins:</h3>
                        <ol style="padding-left: 20px;">
                            <li style="margin-bottom: 10px;">Type <code>!tibiacoin</code> in the game chat</li>
                            <li style="margin-bottom: 10px;">Select the option <strong>"Sell Tibia Coins"</strong></li>
                            <li style="margin-bottom: 10px;">Choose the amount you want to sell (125, 250, 500, 1000 or 2500)</li>
                            <li style="margin-bottom: 10px;">Confirm the transaction</li>
                            <li style="margin-bottom: 10px;">Gold will be automatically added to your inventory</li>
                        </ol>
                    </div>
                </div>
            </div>

            <h2><span class="epic-star"></span>Requirements and Considerations</h2>
            <div class="alert alert-danger">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Important:</strong>
                <ul style="margin-top: 10px; margin-left: 20px; line-height: 1.8;">
                    <li>You must have enough <strong>money</strong> (in inventory or bank) to buy Tibia Coins</li>
                    <li>You must have enough <strong>Tibia Coins</strong> in your account to sell</li>
                    <li>When selling, you need enough <strong>capacity</strong> in your inventory to receive the gold</li>
                    <li>Transactions are <strong>instant</strong> and cannot be reversed</li>
                </ul>
            </div>

            <div class="alert alert-success">
                <strong><span class="glyphicon glyphicon-ok-sign"></span> System Advantages:</strong>
                <ul style="margin-top: 10px; margin-left: 20px; line-height: 1.8;">
                    <li>Easy-to-use interface with modal windows</li>
                    <li>Predefined options for greater convenience</li>
                    <li>Secure and fast transactions</li>
                    <li>You can view your current balance before making transactions</li>
                </ul>
            </div>

            <h2><span class="epic-star"></span>Usage Examples</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="well">
                        <strong><span class="glyphicon glyphicon-shopping-cart"></span> Example 1 - Buy:</strong><br>
                        If you want to buy 500 Tibia Coins, you will need ' . number_format(calculateBuyPrice(500, $BASE_COINS, $BUY_PRICE_PER_250)) . ' gold (' . formatNumber(calculateBuyPrice(500, $BASE_COINS, $BUY_PRICE_PER_250)) . '). 
                        The system will automatically calculate the price and show you the total before confirming.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="well">
                        <strong><span class="glyphicon glyphicon-usd"></span> Example 2 - Sell:</strong><br>
                        If you have 1000 Tibia Coins and want to sell them, you will receive ' . number_format(calculateSellPrice(1000, $BASE_COINS, $SELL_PRICE_PER_250)) . ' gold (' . formatNumber(calculateSellPrice(1000, $BASE_COINS, $SELL_PRICE_PER_250)) . ') 
                        directly in your inventory.
                    </div>
                </div>
            </div>

            <h2><span class="epic-star"></span>Support</h2>
            <div class="well">
                <p>If you have any questions or problems with the exchange system, contact the server administrators:</p>
                <ul>';

// Build support links dynamically
$support_links = array();

// Add Discord link if configured
if (!empty($config['discord_link'])) {
    $support_links[] = '<li><strong><span class="glyphicon glyphicon-comment"></span> Discord:</strong> <a href="' . htmlspecialchars($config['discord_link']) . '" target="_blank" style="color: #7289da;">Join our Discord</a></li>';
}

// Add WhatsApp link if configured
if (!empty($config['whatsapp_link'])) {
    $whatsapp_url = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $config['whatsapp_link']);
    $support_links[] = '<li><strong><span class="glyphicon glyphicon-phone"></span> WhatsApp:</strong> <a href="' . htmlspecialchars($whatsapp_url) . '" target="_blank" style="color: #25d366;">Contact us on WhatsApp</a></li>';
}

// Always show in-game contact
$support_links[] = '<li><strong><span class="glyphicon glyphicon-user"></span> In-game:</strong> Contact any administrator</li>';

$content .= implode('', $support_links);
$content .= '
                </ul>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
