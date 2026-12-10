<?php
/**
 * Cube Teleport System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Cube Teleport System';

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
            <h1><span class="glyphicon glyphicon-map-marker"></span> Cube Teleport System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> What is Cube Teleport?</strong><br>
                The Cube Teleport System allows you to quickly travel to cities, hunting spots, bosses, and other important locations using a <strong>Teleport Scroll</strong>. This item is available for purchase in the <strong>Game Store</strong>!
            </div>

            <h2><span class="glyphicon glyphicon-shopping-cart"></span> How to Get Teleport Scroll</h2>
            <div class="well">
                <div style="text-align: center; margin: 20px 0;">
                    <img src="https://thaloriarpg.com/images/items/31633.gif" alt="Teleport Scroll" style="max-width: 64px; height: auto;">
                    <p><strong>Teleport Scroll</strong> (Item ID: 31633)</p>
                </div>
                <h3>Purchase from Game Store</h3>
                <p>The <strong>Teleport Scroll</strong> (Supreme Cube) can be purchased from the <strong>Game Store</strong>. Once you have it, simply use it to open the teleport menu!</p>
                <div class="alert alert-success">
                    <strong>Available in Store:</strong> Yes<br>
                    <strong>Item Name:</strong> Supreme Cube (Teleport Scroll)<br>
                    <strong>Item ID:</strong> 31633
                </div>
            </div>

            <h2><span class="glyphicon glyphicon-play-circle"></span> How to Use</h2>
            <div class="well">
                <ol>
                    <li>Purchase a <strong>Teleport Scroll</strong> from the Game Store</li>
                    <li>Use the item in your inventory</li>
                    <li>Select a category: <strong>Cities</strong>, <strong>Bosses</strong>, <strong>Hunts</strong>, <strong>Trainer</strong>, or <strong>House</strong></li>
                    <li>Choose your destination from the list</li>
                    <li>You will be teleported instantly!</li>
                </ol>
            </div>

            <h2><span class="glyphicon glyphicon-time"></span> Cooldown System</h2>
            <div class="alert alert-warning">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Teleport Cooldown:</strong> 1 minute<br>
                You must wait <strong>1 minute</strong> between teleports to prevent abuse. The cooldown timer starts after each teleport.
            </div>

            <h2><span class="glyphicon glyphicon-home"></span> Available Destinations</h2>
            
            <h3><span class="glyphicon glyphicon-globe"></span> Cities (19 Locations)</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>City Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Thais</td></tr>
                        <tr><td>Ab\'dendriel</td></tr>
                        <tr><td>Carlin</td></tr>
                        <tr><td>Venore</td></tr>
                        <tr><td>Yalahar</td></tr>
                        <tr><td>Edron</td></tr>
                        <tr><td>Svargrond</td></tr>
                        <tr><td>Kazordoon</td></tr>
                        <tr><td>Ankrahmun</td></tr>
                        <tr><td>Darashia</td></tr>
                        <tr><td>Farmine</td></tr>
                        <tr><td>Liberty Bay</td></tr>
                        <tr><td>Port Hope</td></tr>
                        <tr><td>Gray Beach</td></tr>
                        <tr><td>Krailos</td></tr>
                        <tr><td>Rathleton</td></tr>
                        <tr><td>Roshamuul</td></tr>
                        <tr><td>Gnomprona</td></tr>
                        <tr><td>Issavi</td></tr>
                    </tbody>
                </table>
            </div>

            <h3><span class="glyphicon glyphicon-tower"></span> Bosses (47+ Locations)</h3>
            <div class="alert alert-danger">
                <strong>Direct teleport to boss locations!</strong> This includes all major bosses such as:
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Boss Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Count Vlarkorth</td></tr>
                        <tr><td>Lord Azaram</td></tr>
                        <tr><td>Earl Osam</td></tr>
                        <tr><td>Sir Baeloc-Nictros</td></tr>
                        <tr><td>Duke Krule</td></tr>
                        <tr><td>King Zelos</td></tr>
                        <tr><td>Gaffir</td></tr>
                        <tr><td>Custodian</td></tr>
                        <tr><td>Guard Captain Quaid</td></tr>
                        <tr><td>Scarlett Etzel</td></tr>
                        <tr><td>Lady Tenebris</td></tr>
                        <tr><td>Lloyd</td></tr>
                        <tr><td>Thorn Knight</td></tr>
                        <tr><td>Dragonking Zyrtarch</td></tr>
                        <tr><td>Frozen Horror</td></tr>
                        <tr><td>Time Guardian</td></tr>
                        <tr><td>Last Lore Keeper</td></tr>
                        <tr><td>Brain Head</td></tr>
                        <tr><td>Unaz the Mean</td></tr>
                        <tr><td>Irgix the Flimsy</td></tr>
                        <tr><td>Vok the Freakish</td></tr>
                        <tr><td>Dread Maiden</td></tr>
                        <tr><td>Unwelcome</td></tr>
                        <tr><td>Fear Feaster</td></tr>
                        <tr><td>Pale Worm</td></tr>
                        <tr><td>Goshnar Malice</td></tr>
                        <tr><td>Goshnar Hatred</td></tr>
                        <tr><td>Goshnar Spite</td></tr>
                        <tr><td>Goshnar Cruelty</td></tr>
                        <tr><td>Goshnar Greed</td></tr>
                        <tr><td>Goshnar Megalomania</td></tr>
                        <tr><td>Lion Sanctum</td></tr>
                        <tr><td>Shadowpelt</td></tr>
                        <tr><td>Black Vixen</td></tr>
                        <tr><td>Sharpclaw</td></tr>
                        <tr><td>Darkfang</td></tr>
                        <tr><td>Bloodback</td></tr>
                        <tr><td>Timira</td></tr>
                        <tr><td>The Primal Menace</td></tr>
                        <tr><td>Magma Bubble</td></tr>
                        <tr><td>Kroazur</td></tr>
                        <tr><td>Drume</td></tr>
                        <tr><td>Urmahlullu</td></tr>
                        <tr><td>Murcion</td></tr>
                        <tr><td>Chagorz</td></tr>
                        <tr><td>Ichgahal</td></tr>
                        <tr><td>Vemiath</td></tr>
                        <tr><td>Bakragore</td></tr>
                    </tbody>
                </table>
            </div>

            <h3><span class="glyphicon glyphicon-sword"></span> Hunting Spots (58+ Locations)</h3>
            <div class="alert alert-success">
                <strong>Quick access to popular hunting locations!</strong> Perfect for efficient leveling and farming.
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Hunting Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Asuras Palace</td></tr>
                        <tr><td>Asuras Mirror</td></tr>
                        <tr><td>Behemoth</td></tr>
                        <tr><td>Burster Darashia</td></tr>
                        <tr><td>Catacombs</td></tr>
                        <tr><td>Carnivors</td></tr>
                        <tr><td>Cobra Bastion</td></tr>
                        <tr><td>Draken Walls</td></tr>
                        <tr><td>Dragons Lord Mistrok</td></tr>
                        <tr><td>Dragon Lord Poi</td></tr>
                        <tr><td>Dragon Lord Darashia</td></tr>
                        <tr><td>Deathlings Cave</td></tr>
                        <tr><td>Dragonblaze Cave</td></tr>
                        <tr><td>Deepling Cave</td></tr>
                        <tr><td>Deathlings Gray Island</td></tr>
                        <tr><td>Ferumbras Ascendant</td></tr>
                        <tr><td>Ferumbras Entrance</td></tr>
                        <tr><td>Falcon Bastion</td></tr>
                        <tr><td>Fury Dungeon</td></tr>
                        <tr><td>Flimsys Port Hope</td></tr>
                        <tr><td>Flimsys Port Hope 2</td></tr>
                        <tr><td>Flimsys Port Hope 3</td></tr>
                        <tr><td>Flimsys Port Hope 4</td></tr>
                        <tr><td>Flimsy Jakundaf</td></tr>
                        <tr><td>Goroma Places</td></tr>
                        <tr><td>Gazer Port Hope</td></tr>
                        <tr><td>Girtablilu</td></tr>
                        <tr><td>GT Svar</td></tr>
                        <tr><td>GT Zao</td></tr>
                        <tr><td>GT Ankrahmun</td></tr>
                        <tr><td>Hero Cave</td></tr>
                        <tr><td>Hydras Oramond</td></tr>
                        <tr><td>Hydras Port Hope</td></tr>
                        <tr><td>Marapur</td></tr>
                        <tr><td>Minos Oramond</td></tr>
                        <tr><td>Mini Rosha</td></tr>
                        <tr><td>Mini Rosha 2</td></tr>
                        <tr><td>Nagas Cave</td></tr>
                        <tr><td>Okolnir Frost Dragons</td></tr>
                        <tr><td>Pirats</td></tr>
                        <tr><td>Roshamuul</td></tr>
                        <tr><td>Roshamuul Lower</td></tr>
                        <tr><td>Retchings Horror Roshamuul</td></tr>
                        <tr><td>Rotten Blood</td></tr>
                        <tr><td>Ripper Venore</td></tr>
                        <tr><td>Summer Elfs</td></tr>
                        <tr><td>True Asuras</td></tr>
                        <tr><td>Tortoises Marapur</td></tr>
                        <tr><td>Winter Elfs</td></tr>
                        <tr><td>Warlocks Demona</td></tr>
                        <tr><td>Warzones 4, 5, 6</td></tr>
                        <tr><td>Warzones 7, 8, 9</td></tr>
                        <tr><td>Wyrms Drefia</td></tr>
                        <tr><td>Wyrms Liberty Bay</td></tr>
                        <tr><td>Wyrms Cave</td></tr>
                        <tr><td>Yalahar Magician Quarter</td></tr>
                    </tbody>
                </table>
            </div>

            <h3><span class="glyphicon glyphicon-education"></span> Trainer</h3>
            <div class="well">
                <p>Teleport directly to the training area to improve your skills efficiently!</p>
            </div>

            <h3><span class="glyphicon glyphicon-home"></span> House</h3>
            <div class="well">
                <p>If you own a house, you can teleport directly to it using this option. This only works if you have purchased a house using the <code>!buyhouse</code> command.</p>
            </div>

            <h2><span class="glyphicon glyphicon-exclamation-sign"></span> Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li><strong>Teleport Scroll required:</strong> You must purchase the item from the Game Store</li>
                    <li><strong>Cooldown:</strong> 1 minute between teleports</li>
                    <li><strong>Cannot use in combat:</strong> You cannot teleport while in PvP combat or PZ locked (unless in protection zone)</li>
                    <li><strong>House teleport:</strong> Only works if you own a house</li>
                    <li><strong>Boss teleports:</strong> Help you quickly reach boss locations for farming</li>
                    <li><strong>Hunting teleports:</strong> Save time traveling to popular hunting spots</li>
                    <li><strong>Available in Store:</strong> The Teleport Scroll is sold in the Game Store</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-lightbulb"></span> Tips</h2>
            <div class="well">
                <ul>
                    <li>Keep a Teleport Scroll in your inventory for quick access</li>
                    <li>Use boss teleports to quickly farm bosses</li>
                    <li>Combine with hunting teleports for efficient leveling</li>
                    <li>Plan your teleports to maximize the cooldown efficiency</li>
                    <li>Use city teleports to quickly return to major cities</li>
                    <li>Trainer teleport is perfect for skill training sessions</li>
                </ul>
            </div>

            <h2><span class="glyphicon glyphicon-shopping-cart"></span> Purchase Information</h2>
            <div class="alert alert-success">
                <div style="text-align: center; margin: 15px 0;">
                    <img src="https://thaloriarpg.com/images/items/31633.gif" alt="Teleport Scroll" style="max-width: 64px; height: auto;">
                </div>
                <h3>Available in Game Store</h3>
                <p>The <strong>Teleport Scroll</strong> (Supreme Cube) is available for purchase in the Game Store. Visit the store to buy this convenient item and start teleporting across the map instantly!</p>
                <p><strong>Item Name:</strong> Supreme Cube (Teleport Scroll)<br>
                <strong>Item ID:</strong> 31633<br>
                <strong>Function:</strong> Instant teleportation to 100+ locations</p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
