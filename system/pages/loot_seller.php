<?php
/**
 * Thaloria Loot Seller System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Thaloria Loot Seller';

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
            <h1><span class="glyphicon glyphicon-shopping-cart"></span> Thaloria Loot Seller System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> What is the Thaloria Loot Seller?</strong><br>
                The Thaloria Loot Seller is a comprehensive system with <strong>two components</strong>: an <strong>NPC located in Thais Depot</strong> that buys and sells items, and an <strong>Item available in the Game Store</strong> that automatically sells items from your Loot Pouch!
            </div>

            <h2><span class="glyphicon glyphicon-user"></span> Part 1: Thaloria Loot Seller NPC</h2>
            <div class="well">
                <h3>Location</h3>
                <p>The <strong>Thaloria Loot Seller NPC</strong> is located in <strong>Thais Depot</strong>. You can find it easily by going to the depot in Thais!</p>
                
                <h3>What It Does</h3>
                <div class="alert alert-success">
                    <strong>Buy & Sell System:</strong><br>
                    The NPC allows you to:
                    <ul>
                        <li><strong>Sell items:</strong> Sell your loot items directly to the NPC</li>
                        <li><strong>Buy items:</strong> Purchase various items including potions, armors, weapons, quivers, arrows, and more!</li>
                    </ul>
                </div>

                <h3>Available Items to Buy</h3>
                <p>The NPC sells a wide variety of items including:</p>
                <ul>
                    <li><strong>Potions:</strong> Health, Mana, and other potions</li>
                    <li><strong>Armors:</strong> Various armor pieces</li>
                    <li><strong>Weapons:</strong> Swords, axes, clubs, wands, rods, and more</li>
                    <li><strong>Quivers:</strong> For storing arrows</li>
                    <li><strong>Arrows:</strong> Different types of arrows</li>
                    <li><strong>And many more items!</strong></li>
                </ul>
                <div class="alert alert-info">
                    <strong>Note:</strong> We are continuously adding more items to the NPC\'s shop. Check back regularly for new items!
                </div>

                <h3>How to Use the NPC</h3>
                <ol>
                    <li>Go to <strong>Thais Depot</strong></li>
                    <li>Find the <strong>Thaloria Loot Seller NPC</strong></li>
                    <li>Say <code>trade</code>, <code>sell</code>, or <code>offer</code> to open the shop</li>
                    <li>Browse items to buy or sell your loot items</li>
                </ol>
            </div>

            <h2><span class="glyphicon glyphicon-gift"></span> Part 2: Loot Seller Item (Store)</h2>
            <div class="well">
                <div style="text-align: center; margin: 20px 0;">
                    <img src="https://thaloriarpg.com/images/items/44759.gif" alt="Loot Seller Item" style="max-width: 64px; height: auto;">
                    <p><strong>Loot Seller Item</strong> (Item ID: 44759)</p>
                </div>
                <h3>Available in Game Store</h3>
                <p>The <strong>Loot Seller Item</strong> (Item ID: 44759) is available for purchase in the <strong>Game Store</strong>. This item allows you to automatically sell items from your Loot Pouch!</p>
                
                <div class="alert alert-success">
                    <strong>Automatic Selling:</strong><br>
                    This item works perfectly with:
                    <ul>
                        <li><strong>Autoloot System:</strong> Items collected by autoloot go to your Loot Pouch</li>
                        <li><strong>Loot Pouch:</strong> All items in your Loot Pouch can be sold automatically</li>
                    </ul>
                </div>

                <h3>How It Works</h3>
                <ol>
                    <li>Purchase the <strong>Loot Seller Item</strong> from the Game Store</li>
                    <li>Use the item in your inventory</li>
                    <li>The system automatically scans your <strong>Loot Pouch</strong> and <strong>Store Inbox</strong></li>
                    <li>Items are sold at <strong>90% of market value</strong></li>
                    <li>Gold is added directly to your <strong>bank account</strong></li>
                    <li>You receive a summary of what was sold</li>
                </ol>

                <h3>Features</h3>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Feature</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Sell Price</strong></td>
                                <td>90% of market value</td>
                            </tr>
                            <tr>
                                <td><strong>Cooldown</strong></td>
                                <td>10 minutes (600 seconds) between uses</td>
                            </tr>
                            <tr>
                                <td><strong>Maximum Items</strong></td>
                                <td>200 items per use</td>
                            </tr>
                            <tr>
                                <td><strong>Gold Destination</strong></td>
                                <td>Directly to bank account</td>
                            </tr>
                            <tr>
                                <td><strong>Scans</strong></td>
                                <td>Loot Pouch + Store Inbox</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3>Perfect Integration with Autoloot</h3>
                <div class="alert alert-info">
                    <strong>Workflow:</strong><br>
                    <ol>
                        <li>Enable <code>!autoloot</code> and configure items you want to collect</li>
                        <li>Hunt monsters - items automatically go to your Loot Pouch</li>
                        <li>Every 10 minutes, use the <strong>Loot Seller Item</strong> to sell items</li>
                        <li>Gold is automatically deposited in your bank</li>
                        <li>Repeat the cycle for continuous gold income!</li>
                    </ol>
                </div>
            </div>

            <h2><span class="glyphicon glyphicon-exclamation-sign"></span> Important Notes</h2>
            <div class="alert alert-warning">
                <h3>NPC (Thaloria Loot Seller)</h3>
                <ul>
                    <li>Located in <strong>Thais Depot</strong></li>
                    <li>Can <strong>buy and sell</strong> items</li>
                    <li>Wide variety of items available for purchase</li>
                    <li>More items are being added regularly</li>
                </ul>
                
                <h3>Item (Loot Seller - Store)</h3>
                <ul>
                    <li>Available in <strong>Game Store</strong></li>
                    <li>Item ID: <strong>44759</strong></li>
                    <li>Sells items at <strong>90% of market value</strong></li>
                    <li>Gold goes directly to your <strong>bank account</strong></li>
                    <li><strong>10-minute cooldown</strong> between uses</li>
                    <li>Maximum <strong>200 items</strong> sold per use</li>
                    <li>Works with <strong>Autoloot</strong> and <strong>Loot Pouch</strong></li>
                    <li>Scans both <strong>Loot Pouch</strong> and <strong>Store Inbox</strong></li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-lightbulb"></span> Tips & Best Practices</h2>
            <div class="well">
                <h3>For Maximum Efficiency</h3>
                <ol>
                    <li><strong>Use Autoloot:</strong> Enable autoloot to automatically collect items while hunting</li>
                    <li><strong>Let Items Accumulate:</strong> Let items build up in your Loot Pouch</li>
                    <li><strong>Use Loot Seller Item:</strong> Every 10 minutes, use the item to sell everything</li>
                    <li><strong>Check Bank Balance:</strong> Verify your gold was deposited</li>
                    <li><strong>Repeat:</strong> Continue the cycle for continuous income</li>
                </ol>

                <h3>Using the NPC</h3>
                <ul>
                    <li>Visit the NPC in Thais Depot for quick item purchases</li>
                    <li>Buy potions, arrows, and supplies directly from the NPC</li>
                    <li>Sell valuable loot items manually if needed</li>
                    <li>Check regularly for new items added to the shop</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-shopping-cart"></span> Purchase Information</h2>
            <div class="alert alert-success">
                <div style="text-align: center; margin: 15px 0;">
                    <img src="https://thaloriarpg.com/images/items/44759.gif" alt="Loot Seller Item" style="max-width: 64px; height: auto;">
                </div>
                <h3>Loot Seller Item - Available in Game Store</h3>
                <p>The <strong>Loot Seller Item</strong> is available for purchase in the Game Store. This item allows you to automatically sell items from your Loot Pouch every 10 minutes!</p>
                <p><strong>Item Name:</strong> Loot Seller<br>
                <strong>Item ID:</strong> 44759<br>
                <strong>Function:</strong> Automatic selling of Loot Pouch items<br>
                <strong>Cooldown:</strong> 10 minutes<br>
                <strong>Perfect for:</strong> Players using Autoloot system</p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
