<?php
/**
 * Autoloot System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Autoloot System';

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
.loot-pouch-image { margin: 10px 0; }
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-magnet"></span> Autoloot System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> What is Autoloot?</strong><br>
                Autoloot automatically collects specific items from monsters you kill. The items will be moved to your <strong>Backpack</strong> or <strong>Loot Pouch</strong> (depending on your configuration). This saves time and makes hunting more efficient!
            </div>

            <h2><span class="glyphicon glyphicon-shopping-bag"></span> Loot Pouch</h2>
            <div class="well">
                <div style="text-align: center; margin: 20px 0;">
                    <img src="https://thaloriarpg.com/images/items/23721.gif" alt="Loot Pouch" class="loot-pouch-image" style="max-width: 64px; height: auto;">
                    <p><strong>Loot Pouch</strong> (Item ID: 23721)</p>
                </div>
                <p>The <strong>Loot Pouch</strong> is a special container that stores autolooted items automatically. You can purchase it from the <strong>Game Store</strong>.</p>
                <div class="alert alert-success">
                    <strong>Loot Pouch Benefits:</strong>
                    <ul>
                        <li>Stores autolooted items automatically</li>
                        <li>Can hold gold, platinum, and crystal coins</li>
                        <li>Capacity depends on your character\'s capacity</li>
                        <li>Keeps your main backpack organized</li>
                        <li>Perfect for long hunting sessions</li>
                    </ul>
                </div>
            </div>

            <h2><span class="glyphicon glyphicon-cog"></span> Requirements</h2>
            <ul>
                <li><strong>Loot Pouch</strong> (Item ID: 23721) - Available in Game Store</li>
                <li>Regular players can configure up to <strong>50 items</strong></li>
                <li>VIP players can configure up to <strong>100 items</strong></li>
                <li>System is activated by default when you log in</li>
            </ul>

            <h2><span class="glyphicon glyphicon-list"></span> All Commands</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Command</th>
                            <th>Description</th>
                            <th>Example</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>!autoloot monsterName</code></td>
                            <td>Check a monster\'s loot. Shows all possible items that monster can drop.</td>
                            <td><code>!autoloot rat</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot list</code></td>
                            <td>Shows all items in your Autoloot list. You can also edit your items list from here.</td>
                            <td><code>!autoloot list</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot clear</code></td>
                            <td>Clear all items from your Autoloot list.</td>
                            <td><code>!autoloot clear</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot add, itemName</code></td>
                            <td>Add an item by name to your Autoloot list.</td>
                            <td><code>!autoloot add, gold coin</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot remove, itemName</code></td>
                            <td>Remove an item by name from your Autoloot list.</td>
                            <td><code>!autoloot remove, gold coin</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot destination</code></td>
                            <td>Choose the destination container for your loot. You can select <strong>Backpack</strong> or <strong>Loot Pouch</strong>.</td>
                            <td><code>!autoloot destination</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot on</code></td>
                            <td>Enable the Auto Loot system.</td>
                            <td><code>!autoloot on</code></td>
                        </tr>
                        <tr>
                            <td><code>!autoloot off</code></td>
                            <td>Disable the Auto Loot system.</td>
                            <td><code>!autoloot off</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2><span class="glyphicon glyphicon-play-circle"></span> How to Use</h2>
            <div class="well">
                <h3>Step 1: Check Monster Loot</h3>
                <p>When you kill a monster, use:</p>
                <code>!autoloot monsterName</code>
                <p>Example: <code>!autoloot rat</code></p>
                <p>This will show you a window with all possible loot from that monster. You can click on items to add them to your autoloot list.</p>

                <h3>Step 2: Configure Destination</h3>
                <p>Use the command:</p>
                <code>!autoloot destination</code>
                <p>This allows you to choose where autolooted items will be stored:</p>
                <ul>
                    <li><strong>Backpack:</strong> Items go directly to your main backpack</li>
                    <li><strong>Loot Pouch:</strong> Items go to your Loot Pouch (recommended for organization)</li>
                </ul>
                <div class="alert alert-info">
                    <strong>Recommended:</strong> Use <strong>Loot Pouch</strong> as destination to keep your main backpack clean and organized!
                </div>

                <h3>Step 3: Manage Your List</h3>
                <p>You can manage your autoloot list using:</p>
                <ul>
                    <li><code>!autoloot list</code> - View and edit your current list</li>
                    <li><code>!autoloot add, itemName</code> - Add items manually</li>
                    <li><code>!autoloot remove, itemName</code> - Remove items from list</li>
                    <li><code>!autoloot clear</code> - Clear entire list</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-refresh"></span> How It Works</h2>
            <div class="well">
                <ol>
                    <li>Kill a monster</li>
                    <li>If the monster has items in your autoloot list, they are automatically collected</li>
                    <li>Items are moved to your configured destination (<strong>Backpack</strong> or <strong>Loot Pouch</strong>)</li>
                    <li>Gold, platinum, and crystal coins are automatically converted to bank balance</li>
                    <li>You receive notifications when items are collected</li>
                </ol>
            </div>

            <h2><span class="glyphicon glyphicon-folder-open"></span> Destination Configuration</h2>
            <div class="alert alert-success">
                <h3>Choose Your Destination</h3>
                <p>Use <code>!autoloot destination</code> to choose where autolooted items will be stored:</p>
                <ul>
                    <li><strong>Backpack:</strong> Items go directly to your main backpack</li>
                    <li><strong>Loot Pouch:</strong> Items go to your Loot Pouch (Item ID: 23721)</li>
                </ul>
                <p><strong>Why use Loot Pouch?</strong></p>
                <ul>
                    <li>Keeps your main backpack clean and organized</li>
                    <li>Perfect for long hunting sessions</li>
                    <li>Easy to manage and sell items later</li>
                    <li>Works perfectly with the Loot Seller system</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-exclamation-sign"></span> Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li>You must have <strong>capacity</strong> to collect items</li>
                    <li>If you don\'t have capacity, you\'ll receive a warning</li>
                    <li>Gold, platinum, and crystal coins are automatically converted to bank balance</li>
                    <li>Regular players: <strong>50 item limit</strong> in autoloot list</li>
                    <li>VIP players: <strong>100 item limit</strong> in autoloot list</li>
                    <li>System is <strong>activated by default</strong> when you log in</li>
                    <li>Use <code>!autoloot destination</code> to choose between Backpack or Loot Pouch</li>
                    <li>Make sure you have a Loot Pouch if you choose it as destination</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-lightbulb"></span> Tips & Best Practices</h2>
            <div class="well">
                <h3>For Maximum Efficiency</h3>
                <ul>
                    <li><strong>Use Loot Pouch as destination:</strong> Keeps your backpack organized</li>
                    <li><strong>Check monster loot first:</strong> Use <code>!autoloot monsterName</code> to see what drops</li>
                    <li><strong>Focus on valuable items:</strong> Add items that drop frequently and are worth collecting</li>
                    <li><strong>Regular cleanup:</strong> Use <code>!autoloot list</code> to manage your list regularly</li>
                    <li><strong>Combine with Loot Seller:</strong> Use the Loot Seller item to automatically sell items from your Loot Pouch</li>
                    <li><strong>VIP advantage:</strong> VIP players can configure up to 100 items (double the regular limit)</li>
                </ul>

                <h3>Workflow Example</h3>
                <ol>
                    <li>Purchase <strong>Loot Pouch</strong> from Game Store</li>
                    <li>Use <code>!autoloot destination</code> and select <strong>Loot Pouch</strong></li>
                    <li>Kill monsters and use <code>!autoloot monsterName</code> to see loot</li>
                    <li>Add valuable items to your autoloot list</li>
                    <li>Hunt and let items accumulate in your Loot Pouch</li>
                    <li>Use Loot Seller item to sell items every 10 minutes</li>
                    <li>Repeat for continuous gold income!</li>
                </ol>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>

