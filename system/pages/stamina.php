<?php
/**
 * Stamina System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Stamina System';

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
.reward-cell { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-dashboard"></span> Stamina System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong>What is Stamina?</strong><br>
                Stamina affects your experience gain. When you have high stamina, you receive bonus experience. You can buy stamina using gold coins!
            </div>

            <h2>How to Buy Stamina</h2>
            <div class="well">
                <h3>Using the Command</h3>
                <p>To buy stamina, use the following command:</p>
                <code>!stamina</code>
                <br><br>
                <p>This will open a menu where you can choose:</p>
                <ul>
                    <li>Buy 60 minutes (1 hour) of stamina</li>
                    <li>Fill stamina to maximum (40 hours)</li>
                </ul>
            </div>

            <h2>Pricing</h2>
            <div class="alert alert-success">
                <strong>Price per Minute:</strong> <img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 24px; vertical-align: middle; margin-right: 5px;">15,000 gold coins<br>
                <strong>Maximum Stamina:</strong> 2,400 minutes (40 hours)<br>
                <strong>Example:</strong> 1 hour (60 minutes) = <img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 24px; vertical-align: middle; margin-right: 5px;">900,000 gold coins
            </div>

            <h2>Stamina Benefits</h2>
            <ul>
                <li><strong>High Stamina:</strong> Bonus experience gain</li>
                <li><strong>Maximum Stamina:</strong> Maximum experience bonus</li>
                <li><strong>Low Stamina:</strong> Reduced experience gain</li>
                <li>Stamina regenerates naturally over time</li>
            </ul>

            <h2>How It Works</h2>
            <ol>
                <li>Use <code>!stamina</code> command</li>
                <li>Choose how much stamina you want to buy</li>
                <li>Gold is deducted from your bank account</li>
                <li>Stamina is added to your character</li>
                <li>You receive a confirmation message</li>
            </ol>

            <h2>Purchase Options</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Option</th>
                        <th>Stamina</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1 Hour</td>
                        <td>60 minutes</td>
                        <td class="reward-cell"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">900,000 gold (0.9kks)</td>
                    </tr>
                    <tr>
                        <td>Fill to Max</td>
                        <td>Up to 2,400 minutes</td>
                        <td>Varies based on current stamina</td>
                    </tr>
                </tbody>
            </table>

            <h2>Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li>Gold is deducted from your <strong>bank account</strong></li>
                    <li>Maximum stamina is <strong>2,400 minutes (40 hours)</strong></li>
                    <li>You cannot buy more than the maximum</li>
                    <li>If you already have maximum stamina, you\'ll receive a message</li>
                    <li>Stamina affects your experience gain rate</li>
                </ul>
            </div>

            <h2>Tips</h2>
            <ul>
                <li>Buy stamina before important hunting sessions</li>
                <li>Fill to maximum for long hunting periods</li>
                <li>Combine with Double Experience Event for maximum gains</li>
                <li>Plan your stamina purchases based on your hunting schedule</li>
                <li>Keep some gold in your bank for stamina purchases</li>
            </ul>

            <h2>Example Costs</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Stamina Needed</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1 hour (60 min)</td>
                        <td class="reward-cell"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">900,000 gold (0.9kks)</td>
                    </tr>
                    <tr>
                        <td>10 hours (600 min)</td>
                        <td class="reward-cell"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">9,000,000 gold (9kks)</td>
                    </tr>
                    <tr>
                        <td>40 hours (2,400 min)</td>
                        <td class="reward-cell"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">36,000,000 gold (36kks)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
';
?>

