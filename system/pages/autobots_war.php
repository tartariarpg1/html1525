<?php
/**
 * AutoBots Thais War Weekly Event
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'AutoBots Thais War - Weekly Event';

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
.reward-cell { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; margin: 5px 0; }
.monster-icon { width: 48px; height: 48px; display: inline-block; vertical-align: middle; margin-right: 10px; background: rgba(139,0,0,0.3); border: 2px solid rgba(255,0,0,0.5); border-radius: 5px; text-align: center; line-height: 44px; font-size: 24px; }
.panel-heading { display: flex; align-items: center; gap: 10px; }
.panel-heading .outfit-image { max-width: 64px; height: auto; image-rendering: pixelated; }
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-fire"></span> AutoBots Thais War - Weekly Event</h1>
            <hr>
            
            <div class="alert alert-danger">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Massive War Event!</strong><br>
                On Fridays, Saturdays, and Sundays, Thais becomes an epic battlefield with advanced bots fighting each other and against players. Join the most intense war on the server!
            </div>

            <h2><span class="glyphicon glyphicon-calendar"></span> Event Schedule</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr class="danger">
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Friday</strong></td>
                            <td>20:30 (8:30 PM)</td>
                            <td>03:30 (3:30 AM)</td>
                            <td>7 hours</td>
                            <td style="text-align: center;"><strong style="color: #5cb85c;">ACTIVE</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Saturday</strong></td>
                            <td>20:30 (8:30 PM)</td>
                            <td>03:30 (3:30 AM)</td>
                            <td>7 hours</td>
                            <td style="text-align: center;"><strong style="color: #5cb85c;">ACTIVE</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Sunday</strong></td>
                            <td>20:30 (8:30 PM)</td>
                            <td>03:30 (3:30 AM)</td>
                            <td>7 hours</td>
                            <td style="text-align: center;"><strong style="color: #5cb85c;">ACTIVE</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-user"></span> Bot Types</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <img src="https://outfit-images.ots.me/latest/animoutfit.php?id=130&addons=0&head=95&body=113&legs=39&feet=115" alt="Bot Sorcerer" class="outfit-image">
                            <h3 class="panel-title">Bot Sorcerer</h3>
                        </div>
                        <div class="panel-body">
                            <ul>
                                <li><strong>HP:</strong> 10,000</li>
                                <li><strong>Experience:</strong> 34,860 (double that of Infernal Demon)</li>
                                <li><strong>Melee:</strong> 0-75 damage every 1.5 seconds</li>
                                <li><strong>SD (Sudden Death):</strong> 150-450 damage every 1 second</li>
                                <li><strong>Exevo gran mas vis:</strong> 250-350 damage (Energy, 6x6 area) every 4 seconds, 70% probability</li>
                                <li><strong>Exevo gran mas flam:</strong> 250-350 damage (Fire, 5x5 area) every 6 seconds, 80% probability</li>
                                <li><strong>Wild Growth:</strong> Creates wild growth runes every 8 seconds, 60% probability</li>
                                <li><strong>Healing:</strong> 1,000 HP every 1 second (only if HP is below 8,501)</li>
                                <li><strong>Attack Range:</strong> 3 sqm</li>
                                <li><strong>Speed:</strong> 200 (very fast)</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <img src="https://outfit-images.ots.me/latest/animoutfit.php?id=131&addons=0&head=95&body=113&legs=39&feet=115" alt="Bot Knight" class="outfit-image">
                            <h3 class="panel-title">Bot Knight</h3>
                        </div>
                        <div class="panel-body">
                            <ul>
                                <li><strong>HP:</strong> 15,000</li>
                                <li><strong>Experience:</strong> 34,860 (double that of Infernal Demon)</li>
                                <li><strong>Melee:</strong> 200-400 damage every 1 second</li>
                                <li><strong>Exori gran:</strong> 400-700 damage (3x3 area) every 2 seconds, 90% probability</li>
                                <li><strong>Exori gran ico:</strong> 600-900 damage every 4 seconds, 90% probability</li>
                                <li><strong>Healing:</strong> 1,500 HP every 1 second (only if HP is below 12,000)</li>
                                <li><strong>Attack Range:</strong> 1 sqm (always close combat)</li>
                                <li><strong>Speed:</strong> 200 (very fast)</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <img src="https://outfit-images.ots.me/latest/animoutfit.php?id=132&addons=0&head=95&body=113&legs=39&feet=115" alt="Bot Druid" class="outfit-image">
                            <h3 class="panel-title">Bot Druid</h3>
                        </div>
                        <div class="panel-body">
                            <ul>
                                <li><strong>HP:</strong> 10,000</li>
                                <li><strong>Experience:</strong> 34,860 (double that of Infernal Demon)</li>
                                <li><strong>Melee:</strong> 0-56 damage every 1.5 seconds</li>
                                <li><strong>SD (Sudden Death):</strong> 150-450 damage every 1 second</li>
                                <li><strong>Exevo gran mas frigo:</strong> 250-350 damage (Ice, 6x6 area) every 4 seconds, 70% probability</li>
                                <li><strong>Exevo gran mas tera:</strong> 250-350 damage (Earth, 5x5 area) every 6 seconds, 80% probability</li>
                                <li><strong>Healing (Self):</strong> 1,000 HP every 1 second (only if HP is below 8,501)</li>
                                <li><strong>Healing (Area - Mas Res):</strong> 1,250 HP every 3 seconds to nearby bots (3x3 area)</li>
                                <li><strong>Attack Range:</strong> 3 sqm</li>
                                <li><strong>Speed:</strong> 200 (very fast)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-info-sign"></span> How It Works</h2>
            <div class="well">
                <h3>1. Automatic Activation</h3>
                <p>The event automatically activates every Friday, Saturday, and Sunday at 20:30 (8:30 PM) server time. You don\'t need to do anything, just go to Thais and join the battle.</p>
                
                <h3>2. Bot Spawn</h3>
                <p>When the event starts, the following bots are automatically spawned:</p>
                <ul>
                    <li><strong>20 Bot Sorcerers</strong> (40%) on the configured routes in Thais</li>
                    <li><strong>20 Bot Knights</strong> (40%) 2-3 sqm away from Bot Sorcerers</li>
                    <li><strong>10 Bot Druids</strong> (20%) supporting and healing other bots</li>
                </ul>
                <p><strong>Total: 50 bots</strong> fighting simultaneously in Thais.</p>
                
                <h3>3. Bot Behavior</h3>
                <ul>
                    <li>Bots <strong>attack each other</strong> and also attack players</li>
                    <li>Bots <strong>are always running</strong> and constantly moving</li>
                    <li>Bots <strong>patrol all routes in Thais</strong> when they don\'t have a target</li>
                    <li>Bots <strong>change targets every few seconds</strong> to maintain dynamic combat</li>
                    <li>Bots <strong>heal automatically</strong> when their HP drops</li>
                    <li>Bots <strong>do not prioritize players</strong> - they attack the closest target, ensuring fair combat for everyone</li>
                </ul>
                
                <h3>4. Event Completion</h3>
                <p>The event automatically ends at 03:30 (3:30 AM) and all bots are removed from the server.</p>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-trophy"></span> Advantages and Benefits</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <h4><span class="glyphicon glyphicon-star"></span> Extra Experience</h4>
                        <p>Each bot gives <strong>34,860 experience</strong> (double that of an Infernal Demon). With 50 bots on the map, there are many opportunities to gain experience while participating in the war.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <h4><span class="glyphicon glyphicon-flash"></span> Intense PvP</h4>
                        <p>Bots create a constant war atmosphere. You can join the battle, help one side, or simply watch the epic chaos that unfolds in Thais.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-warning">
                        <h4><span class="glyphicon glyphicon-eye-open"></span> Entertainment</h4>
                        <p>It\'s a unique spectacle to see 50 advanced bots fighting each other with powerful spells, constant movement, and dynamic strategies.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-danger">
                        <h4><span class="glyphicon glyphicon-heart"></span> Challenge</h4>
                        <p>Bots are very powerful and aggressive. Surviving in the middle of the war requires skill and strategy. It\'s a real challenge!</p>
                    </div>
                </div>
            </div>
            <hr>

            <h2><span class="glyphicon glyphicon-tasks"></span> Task System Integration</h2>
            <div class="alert alert-success">
                <h3><span class="glyphicon glyphicon-star"></span> AutoBots Task Available!</h3>
                <p>Complete the <strong>AutoBots Task</strong> by killing bots during the event and earn amazing rewards!</p>
                
                <h4>Task Details:</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="success">
                                <th>Task Name</th>
                                <th>Type</th>
                                <th>Objective</th>
                                <th>Rewards</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>AutoBots</strong></td>
                                <td style="text-align: center;"><strong style="color: #5cb85c;">REPEATABLE</strong></td>
                                <td>Kill <strong>100 AutoBots</strong><br>(Bot Sorcerer + Bot Knight + Bot Druid combined)</td>
                                <td>
                                    <div class="reward-cell"><strong>1,000,000 Experience</strong></div>
                                    <div class="reward-cell"><img src="https://thaloriarpg.com/images/items/3031.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>2,000,000 Gold</strong></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <h4>How to Start:</h4>
                <ol>
                    <li>Use the command <code>!task</code> in-game to open the task menu</li>
                    <li>Select the <strong>"AutoBots"</strong> task from the list</li>
                    <li>Start the task</li>
                    <li>Kill bots during the event (Bot Sorcerer, Bot Knight and Bot Druid count towards the same task)</li>
                    <li>When you reach 100 kills, use <code>!task</code> again to claim your reward</li>
                    <li>You can repeat this task as many times as you want!</li>
                </ol>
                
                <div class="alert alert-info" style="margin-top: 15px;">
                    <strong>VIP Bonus:</strong> If you have VIP active, you receive a <strong>10% bonus</strong> on experience and gold rewards!<br>
                    <strong>Note:</strong> Experience rewards are also multiplied by your level stage rate.
                </div>
                
                <p style="margin-top: 15px;"><strong>This task is perfect for players participating in the AutoBots Thais War Event!</strong></p>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-lightbulb"></span> Tips for Participation</h2>
            <div class="well">
                <h3>Recommended Strategies</h3>
                <ul>
                    <li><strong>Minimum Level:</strong> Level 100+ is recommended for safe participation</li>
                    <li><strong>Equipment:</strong> Use your best equipment and many potions</li>
                    <li><strong>Positioning:</strong> Bot Knights attack at 1sqm (close combat), Bot Sorcerers and Bot Druids at 3sqm. Keep distance from Knights</li>
                    <li><strong>Bot Druids:</strong> They heal other bots in area, so be careful when fighting near them - they support their allies!</li>
                    <li><strong>Targets:</strong> Bots attack the closest target, so you won\'t be overwhelmed by multiple bots focusing on you</li>
                    <li><strong>Observation:</strong> You can watch the war from a distance without directly participating</li>
                    <li><strong>Timing:</strong> The event lasts 7 hours (from 20:30 to 03:30), so you have time to participate whenever you want</li>
                </ul>
                
                <h3>⚠️ Warnings</h3>
                <div class="alert alert-danger">
                    <ul>
                        <li>Bots are <strong>very powerful</strong> and can easily kill you</li>
                        <li>There are <strong>50 bots</strong> fighting simultaneously, the area can be very dangerous</li>
                        <li>Bots <strong>are always running</strong> and are difficult to predict</li>
                        <li>If you die, you will <strong>lose experience and items</strong> normally</li>
                        <li>The event is <strong>active PvP</strong>, other players can also attack you</li>
                    </ul>
                </div>
            </div>

            <hr>

            <div class="alert alert-info">
                <h3><span class="glyphicon glyphicon-calendar"></span> Next Event</h3>
                <p>The event automatically activates every <strong>Friday, Saturday, and Sunday at 20:30</strong> server time. You don\'t need to register or do anything special, just go to Thais when the event is active.</p>
                <p><strong>Join the most epic war in Thaloria-Global!</strong></p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
