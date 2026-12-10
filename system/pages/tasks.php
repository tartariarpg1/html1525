<?php
/**
 * Task System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Task System';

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
            <h1><span class="glyphicon glyphicon-list-alt"></span> Task System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong>What are Tasks?</strong><br>
                Tasks are quests where you must kill a certain number of monsters. Complete tasks to earn experience, gold, and special items!
            </div>

            <h2>How to Use</h2>
            <div class="well">
                <h3>Opening the Task Menu</h3>
                <p>To access the task system, use the following command:</p>
                <code>!task</code>
                <br><br>
                <p>From the menu you can:</p>
                <ul>
                    <li>View all available tasks</li>
                    <li>Start a task</li>
                    <li>Claim your reward when you complete a task</li>
                    <li>View detailed information about each task</li>
                </ul>
            </div>

            <h2>Task Types</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-warning">
                        <strong>ONCE Tasks</strong><br>
                        Can only be completed <strong>once</strong>. Once finished, you cannot do it again.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <strong>REPEATABLE Tasks</strong><br>
                        Can be completed <strong>multiple times</strong>. Finish it, claim reward, and start again!
                    </div>
                </div>
            </div>

            <h2>VIP Bonus</h2>
            <div class="alert alert-success">
                <strong>VIP Advantage:</strong><br>
                Any player can do tasks - VIP is NOT required!<br>
                However, if you have <strong>VIP active</strong>, you receive a <strong>10% bonus</strong> on all experience and item rewards!
            </div>

            <h2>Basic Level Tasks (ONCE)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Kill</th>
                            <th>Reward</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Rotworms</strong></td>
                            <td>250 Rotworms/Carrion Worms</td>
                            <td>100,000 gold + 20,000 exp</td>
                        </tr>
                        <tr>
                            <td><strong>Minotaurs</strong></td>
                            <td>500 Minotaurs</td>
                            <td class="reward-cell">250,000 exp + <span style="color: #ffd700;">Assassin Outfit</span> (Full Outfit)</td>
                        </tr>
                        <tr>
                            <td><strong>Dwarfs</strong></td>
                            <td>500 Dwarfs</td>
                            <td class="reward-cell">50,000 exp + <img src="https://thaloriarpg.com/images/items/3398.gif" alt="Dwarven Legs" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Dwarven Legs</td>
                        </tr>
                        <tr>
                            <td><strong>Dragons</strong></td>
                            <td>250 Dragons</td>
                            <td class="reward-cell">80,000 exp + <span style="color: #ffd700;">Warrior Outfit</span> (Full Outfit)</td>
                        </tr>
                        <tr>
                            <td><strong>Skeletons</strong></td>
                            <td>500 Skeletons</td>
                            <td class="reward-cell">150,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Ghouls</strong></td>
                            <td>300 Ghouls</td>
                            <td class="reward-cell">120,000 exp + <img src="https://thaloriarpg.com/images/items/3049.gif" alt="Stealth Ring" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Stealth Ring</td>
                        </tr>
                        <tr>
                            <td><strong>Orcs</strong></td>
                            <td>500 Orcs</td>
                            <td class="reward-cell">180,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Trolls</strong></td>
                            <td>400 Trolls</td>
                            <td class="reward-cell">150,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Cyclops</strong></td>
                            <td>300 Cyclops</td>
                            <td class="reward-cell">200,000 exp + <img src="https://thaloriarpg.com/images/items/9596.gif" alt="Squeezing Gear" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Squeezing Gear</td>
                        </tr>
                        <tr>
                            <td><strong>Serpents</strong></td>
                            <td>500 Serpents</td>
                            <td class="reward-cell">400,000 exp + <img src="https://thaloriarpg.com/images/items/3397.gif" alt="Dwarven Armor" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Dwarven Armor</td>
                        </tr>
                        <tr>
                            <td><strong>Behemoths</strong></td>
                            <td>200 Behemoths</td>
                            <td class="reward-cell">500,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Lizards</strong></td>
                            <td>600 Lizards</td>
                            <td class="reward-cell">300,000 exp + <img src="https://thaloriarpg.com/images/items/5908.gif" alt="Obsidian Knife" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Obsidian Knife</td>
                        </tr>
                        <tr>
                            <td><strong>Spiders</strong></td>
                            <td>400 Spiders</td>
                            <td class="reward-cell">250,000 exp + <img src="https://thaloriarpg.com/images/items/50187.gif" alt="Legs of Wisdom" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Legs of Wisdom</td>
                        </tr>
                        <tr>
                            <td><strong>Quara</strong></td>
                            <td>500 Quaras</td>
                            <td class="reward-cell">350,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Vampires</strong></td>
                            <td>300 Vampires</td>
                            <td class="reward-cell">450,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Necromancers</strong></td>
                            <td>400 Necromancers</td>
                            <td class="reward-cell">500,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">10 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Demons</strong></td>
                            <td>2000 Demons</td>
                            <td class="reward-cell">1,800,000 exp + <img src="https://thaloriarpg.com/images/items/3389.gif" alt="Demon Legs" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Demon Legs + <span style="color: #ffd700;">Demon Hunter Outfit</span> (Full Outfit)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>Advanced Level Tasks (REPEATABLE)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Kill</th>
                            <th>Reward</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Catacombs</strong></td>
                            <td>2000 monsters</td>
                            <td class="reward-cell">740,000 exp + <img src="https://thaloriarpg.com/images/items/22516.gif" alt="Silver Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">15 Silver Tokens + <span style="color: #ffd700;">Glooth Engineer Outfit</span> (Full Outfit)</td>
                        </tr>
                        <tr>
                            <td><strong>Asuras</strong></td>
                            <td>1000 Asuras</td>
                            <td class="reward-cell">500,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">50 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Dragolisk</strong></td>
                            <td>1000 Dragolisks</td>
                            <td class="reward-cell">500,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">30 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>True Asuras</strong></td>
                            <td>2000 True Asuras</td>
                            <td class="reward-cell">1,800,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">50 Gold Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Flimsy</strong></td>
                            <td>1000 Lost Souls</td>
                            <td class="reward-cell">495,000 exp + <img src="https://thaloriarpg.com/images/items/22516.gif" alt="Silver Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">15 Silver Tokens</td>
                        </tr>
                        <tr>
                            <td><strong>Warlocks</strong></td>
                            <td>1000 Warlocks</td>
                            <td class="reward-cell">1,000,000 exp + <img src="https://thaloriarpg.com/images/items/3549.gif" alt="Soft Boots" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Soft Boots</td>
                        </tr>
                        <tr>
                            <td><strong>Hydras</strong></td>
                            <td>1000 Hydras</td>
                            <td class="reward-cell">900,000 exp + <img src="https://thaloriarpg.com/images/items/27565.gif" alt="Foxtail Amulet" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Foxtail Amulet</td>
                        </tr>
                        <tr>
                            <td><strong>Sea Serpents</strong></td>
                            <td>800 Sea Serpents</td>
                            <td class="reward-cell">850,000 exp + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">30 Gold Tokens</td>
                        </tr>
                        <tr class="success">
                            <td><strong>AutoBots</strong></td>
                            <td>100 AutoBots (Bot Sorcerer + Bot Knight + Bot Druid)</td>
                            <td class="reward-cell">1,000,000 exp + <img src="https://thaloriarpg.com/images/items/3031.gif" alt="Gold Coin" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">2,000,000 gold</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="alert alert-info">
                <strong>AutoBots Task - Special Event Task!</strong><br>
                This task is available during the <strong>AutoBots Thais War Weekly Event</strong> (Fridays, Saturdays, and Sundays from 20:30 to 03:30).<br>
                Kill 100 AutoBots (Bot Sorcerer, Bot Knight and Bot Druid combined) to receive <strong>1,000,000 experience</strong> and <strong>2,000,000 gold</strong>!<br>
                <a href="?subtopic=autobots_war" class="btn btn-primary btn-sm" style="margin-top: 10px;">Learn More About AutoBots Event</a>
            </div>

            <h2>Very Advanced Level Tasks (REPEATABLE)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Kill</th>
                            <th>Reward</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Inferno</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">3,496,000 exp + <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Desire</td>
                        </tr>
                        <tr>
                            <td><strong>Mirrored Nightmare</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">3,774,000 exp + <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Desire</td>
                        </tr>
                        <tr>
                            <td><strong>Ebb and Flow</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">5,841,000 exp + <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Desire</td>
                        </tr>
                        <tr>
                            <td><strong>Furious Crater</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">5,670,000 exp + <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Desire</td>
                        </tr>
                        <tr>
                            <td><strong>Rotten Wasteland</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">5,358,000 exp + <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Desire</td>
                        </tr>
                        <tr>
                            <td><strong>Jaded Roots</strong></td>
                            <td>5000 monsters</td>
                            <td class="reward-cell">12,325,000 exp + <img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Covet</td>
                        </tr>
                        <tr>
                            <td><strong>Darklight Core</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">12,500,000 exp + <img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Covet</td>
                        </tr>
                        <tr>
                            <td><strong>Gloom Pillars</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">10,300,000 exp + <img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Covet</td>
                        </tr>
                        <tr>
                            <td><strong>Putre Factory</strong></td>
                            <td>3000 monsters</td>
                            <td class="reward-cell">10,490,000 exp + <img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Bag You Covet</td>
                        </tr>
                        <tr>
                            <td><strong>Primal Ordeal</strong></td>
                            <td>4000 monsters</td>
                            <td class="reward-cell">9,500,000 exp + <img src="https://thaloriarpg.com/images/items/39546.gif" alt="Primal Bag" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Primal Bag</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>How to Complete Tasks</h2>
            <ol>
                <li>Use <code>!task</code> to open the task menu</li>
                <li>Select a task you want to complete</li>
                <li>Start the task</li>
                <li>Kill the required monsters</li>
                <li>When completed, use <code>!task</code> again to claim your reward</li>
            </ol>

            <h2>Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li><strong>Any player</strong> can do tasks - VIP is NOT required to start them</li>
                    <li>VIP gives a <strong>10% bonus</strong> on all rewards</li>
                    <li>ONCE tasks can only be completed <strong>one time</strong></li>
                    <li>REPEATABLE tasks can be done <strong>multiple times</strong></li>
                    <li>Make sure you have <strong>capacity</strong> before claiming rewards</li>
                    <li>Experience rewards are multiplied by your level stage rate</li>
                </ul>
            </div>

            <h2>Tips</h2>
            <ul>
                <li>Start with basic level tasks to get familiar with the system</li>
                <li>Focus on REPEATABLE tasks for continuous rewards</li>
                <li>Combine tasks with hunting sessions for efficiency</li>
                <li>Use VIP status to maximize your rewards</li>
                <li>Plan your tasks based on your hunting preferences</li>
            </ul>
        </div>
    </div>
</div>
';
?>

