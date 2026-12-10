<?php
/**
 * Bounty System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Bounty System';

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
.item-image { max-width: 32px; height: auto; vertical-align: middle; margin-right: 8px; }
.item-with-image { display: inline-flex; align-items: center; margin: 5px 0; }
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-usd"></span> Bounty System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong>What is the Bounty System?</strong><br>
                The Bounty System allows players to place a price on another player\'s head. When that player is killed by another player, the killer receives the bounty reward automatically.
            </div>

            <h2>How to Use</h2>
            <div class="well">
                <h3>Placing a Bounty</h3>
                <p>To place a bounty on a player, use the following command:</p>
                <code>!bounty playerName, amount</code>
                <br><br>
                <strong>Example:</strong><br>
                <code>!bounty PlayerName, 1000000</code>
                <p>This will place a bounty of <img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 24px; vertical-align: middle; margin-right: 5px;">1,000,000 gold coins on "PlayerName".</p>
            </div>

            <h2>Requirements</h2>
            <ul>
                <li>The target player must be <strong>online</strong></li>
                <li>You must have enough money (bank + inventory)</li>
                <li>You cannot place a bounty on yourself</li>
                <li>Each player can only have one active bounty at a time</li>
            </ul>

            <h2>Viewing Active Bounties</h2>
            <p>To see all active bounties in the server, use:</p>
            <code>!bounties</code>
            <p>or</p>
            <code>!bounty list</code>
            <br><br>
            <p>This will show you a list of all players with active bounties, the reward amount, and who placed the bounty.</p>

            <h2>How It Works</h2>
            <ol>
                <li>You place a bounty using <code>!bounty playerName, amount</code></li>
                <li>The money is automatically deducted from your bank/inventory</li>
                <li>A server-wide message announces the bounty</li>
                <li>The target player receives a warning message</li>
                <li>When the target is killed by another player, the killer automatically receives the bounty reward (<img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 24px; vertical-align: middle; margin-right: 5px;">gold coins) in their bank</li>
                <li>A server-wide message announces the bounty collection</li>
                <li>The bounty is removed from the system</li>
            </ol>

            <h2>Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li>Bounties can only be placed on <strong>online players</strong></li>
                    <li>The bounty persists even if the target player logs out</li>
                    <li>Only PvP kills count (killed by another player)</li>
                    <li>The reward is automatically added to the killer\'s bank account</li>
                    <li>All players on the server are notified when a bounty is placed or collected</li>
                </ul>
            </div>

            <h2>Tips</h2>
            <ul>
                <li>Check active bounties regularly to see opportunities</li>
                <li>Bounties create exciting PvP situations</li>
                <li>Use bounties strategically to create competition</li>
                <li>Remember that placing a bounty requires the full amount upfront</li>
            </ul>
        </div>
    </div>
</div>
';
?>

