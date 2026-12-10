<?php
/**
 * Dust Event System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Dust Event';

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
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-star"></span> Dust Event System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong>What is the Dust Event?</strong><br>
                The Dust Event rewards players with dust for staying online. You receive dust automatically every hour you\'re logged in!
            </div>

            <h2>How It Works</h2>
            <div class="well">
                <h3>Automatic Rewards</h3>
                <p>Every hour you stay online, you automatically receive dust:</p>
                <ul>
                    <li><strong>Regular Players:</strong> 10 dust per hour</li>
                    <li><strong>VIP Players:</strong> 15 dust per hour</li>
                </ul>
            </div>

            <h2>Reward Schedule</h2>
            <ul>
                <li><strong>Frequency:</strong> Every hour</li>
                <li><strong>Maximum Storage:</strong> 150 dust</li>
                <li><strong>Notification:</strong> You receive a message when dust is added</li>
            </ul>

            <h2>VIP Bonus</h2>
            <div class="alert alert-success">
                <strong>VIP Advantage:</strong><br>
                VIP players receive <strong>50% more dust</strong> (15 instead of 10) for staying online!
            </div>

            <h2>Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li>You must be <strong>online</strong> to receive dust</li>
                    <li>Dust is awarded automatically every hour</li>
                    <li>Maximum storage is 150 dust</li>
                    <li>You\'ll receive a notification message when dust is added</li>
                    <li>VIP status significantly increases your dust income</li>
                </ul>
            </div>

            <h2>Tips</h2>
            <ul>
                <li>Stay online to accumulate dust over time</li>
                <li>VIP status gives you 50% more dust per hour</li>
                <li>Check your dust storage regularly</li>
                <li>Use dust for various in-game purposes</li>
                <li>Plan your online time to maximize dust collection</li>
            </ul>

            <h2>How to Check Your Dust</h2>
            <p>You will receive a message every hour showing how much dust you received:</p>
            <code>"You have received X dust for staying online."</code>
            <br><br>
            <p>Where X is the amount (10 for regular players, 15 for VIP players).</p>
        </div>
    </div>
</div>
';
?>

