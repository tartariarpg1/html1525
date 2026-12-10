<?php
/**
 * Achievements System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

global $db;

$title = 'Achievements System';

// Niveles de logros
$levels = array(100, 200, 300, 400, 500, 600, 700, 800, 900, 1000);


// Construir las filas de la tabla de logros de nivel
$levelRows = '';
$levelRewards = array(
    100 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Crystal Coin" class="item-image" style="max-width: 32px;"><strong>100 Crystal Coins</strong></div><small style="color: #cccccc;">(1,000,000 gold)</small>',
    200 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Crystal Coin" class="item-image" style="max-width: 32px;"><strong>200 Crystal Coins</strong></div><small style="color: #cccccc;">(2,000,000 gold)</small>',
    300 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/3043.gif" alt="Crystal Coin" class="item-image" style="max-width: 32px;"><strong>300 Crystal Coins</strong></div><small style="color: #cccccc;">(3,000,000 gold)</small>',
    400 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" class="item-image" style="max-width: 32px;"><strong style="color: #8b0000;">Bag You Desire</strong></div><small style="color: #8b0000;">(Epic Item!)</small>',
    500 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" class="item-image" style="max-width: 32px;"><strong>250 Tibia Coins</strong></div>',
    600 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" class="item-image" style="max-width: 32px;"><strong style="color: #8b0000;">Bag You Covet</strong></div><small style="color: #8b0000;">(Epic Item!)</small>',
    700 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" class="item-image" style="max-width: 32px;"><strong>350 Tibia Coins</strong></div>',
    800 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" class="item-image" style="max-width: 32px;"><strong>400 Tibia Coins</strong></div>',
    900 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" class="item-image" style="max-width: 32px;"><strong>500 Tibia Coins</strong></div>',
    1000 => '<div class="item-with-image"><img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet" class="item-image" style="max-width: 32px;"><strong style="color: #8b0000;">Grand Sanguine Item</strong></div> <small style="color: #8b0000;">(Choose from 11 options!)</small><br><div class="item-with-image"><img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" class="item-image" style="max-width: 32px;"><strong style="color: #8b0000;">+ 1,500 Tibia Coins</strong></div>'
);

$rowClasses = array(
    100 => '',
    200 => '',
    300 => '',
    400 => 'success',
    500 => '',
    600 => 'success',
    700 => '',
    800 => '',
    900 => '',
    1000 => 'warning'
);

foreach ($levels as $level) {
    $rowClass = isset($rowClasses[$level]) ? $rowClasses[$level] : '';
    $rowClassAttr = $rowClass ? ' class="' . $rowClass . '"' : '';
    
    // Construir la fila completa sin columna Winner
    $levelRows .= '<tr' . $rowClassAttr . '><td style="text-align: center; vertical-align: middle;"><strong>' . $level . '</strong></td><td style="vertical-align: middle;">' . $levelRewards[$level] . '</td></tr>';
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
.system-page-content small { color: #cccccc !important; }
.item-image { max-width: 32px; height: auto; vertical-align: middle; margin-right: 8px; }
.item-with-image { display: inline-flex; align-items: center; margin: 5px 0; }
.item-list-item { display: flex; align-items: center; margin: 8px 0; }
.item-list-item img { margin-right: 10px; }
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-trophy"></span> Achievements System</h1>
            <hr>
            
            <div class="alert alert-success">
                <h3><span class="glyphicon glyphicon-star"></span> Global Achievements System!</h3>
                <p><strong>Thaloria-Global</strong> features an epic global achievement system where only the <strong>FIRST player</strong> to complete each achievement receives the reward. All achievements are tracked automatically and rewards are given instantly to the first player who completes them!</p>
                <p><strong>This is your chance to make history on the server!</strong></p>
            </div>

            <h2><span class="glyphicon glyphicon-info-sign"></span> How It Works</h2>
            <div class="well">
                <p>The achievement system automatically tracks your progress and rewards you when you complete specific goals. Use the command <code>!achievements</code> in-game to view your progress.</p>
                <ul>
                    <li><strong>All achievements are tracked automatically</strong> - No need to register or activate anything</li>
                    <li><strong>Rewards are given instantly</strong> when you complete an achievement</li>
                    <li><strong>Each achievement can only be completed once per character</strong> - Make sure you\'re ready!</li>
                    <li><strong>Some achievements offer item selection modals</strong> - Choose your reward wisely!</li>
                    <li><strong>Global System:</strong> Only the FIRST player to complete each achievement wins the reward</li>
                    <li><strong>Server Broadcast:</strong> When someone completes an achievement, a message is broadcast to all players</li>
                </ul>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-level-up"></span> Level Achievements</h2>
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Important:</strong> These achievements are automatically checked when you level up. If you\'re already at a high level, use the command <code>!checkachievements</code> to verify retroactive achievements.
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="success">
                            <th style="text-align: center;"><span class="glyphicon glyphicon-level-up"></span> Level</th>
                            <th><span class="glyphicon glyphicon-gift"></span> Reward</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . $levelRows . '
                    </tbody>
                </table>
            </div>

            <div class="alert alert-warning">
                <h4><span class="glyphicon glyphicon-star"></span> Level 1000 Achievement - The Ultimate Reward!</h4>
                <p>When you reach <strong>level 1000</strong>, you will receive a <strong>modal window</strong> where you can choose <strong>one Grand Sanguine item</strong> from the available options, plus <strong>1,500 Tibia Coins</strong>!</p>
                <p><strong>Available Grand Sanguine Items:</strong></p>
                <ul style="list-style: none; padding-left: 0;">
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43865.gif" alt="Grand Sanguine Blade" style="max-width: 32px;"> Grand Sanguine Blade</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43867.gif" alt="Grand Sanguine Cudgel" style="max-width: 32px;"> Grand Sanguine Cudgel</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43869.gif" alt="Grand Sanguine Hatchet" style="max-width: 32px;"> Grand Sanguine Hatchet</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43871.gif" alt="Grand Sanguine Razor" style="max-width: 32px;"> Grand Sanguine Razor</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43873.gif" alt="Grand Sanguine Bludgeon" style="max-width: 32px;"> Grand Sanguine Bludgeon</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43875.gif" alt="Grand Sanguine Battleaxe" style="max-width: 32px;"> Grand Sanguine Battleaxe</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43878.gif" alt="Grand Sanguine Bow" style="max-width: 32px;"> Grand Sanguine Bow</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43880.gif" alt="Grand Sanguine Crossbow" style="max-width: 32px;"> Grand Sanguine Crossbow</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43883.gif" alt="Grand Sanguine Coil" style="max-width: 32px;"> Grand Sanguine Coil</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/43886.gif" alt="Grand Sanguine Rod" style="max-width: 32px;"> Grand Sanguine Rod</li>
                    <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/50158.gif" alt="Grand Sanguine Claws" style="max-width: 32px;"> Grand Sanguine Claws</li>
                </ul>
                <p><strong>Choose wisely - this is a once-in-a-lifetime opportunity!</strong></p>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-knight"></span> Boss Achievements</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="glyphicon glyphicon-fire"></span> First Oberon Kill</h3>
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-success">
                                <strong><span class="glyphicon glyphicon-gift"></span> Reward:</strong> Choose one <strong>Falcon item</strong> from a selection modal<br>
                                <strong><span class="glyphicon glyphicon-screenshot"></span> Requirement:</strong> Kill <strong>Grand Master Oberon</strong> for the first time
                            </div>
                            <p>When you kill <strong>Grand Master Oberon</strong> for the first time, you will receive a modal window where you can choose one of the following <strong>Falcon items</strong>:</p>
                            <ul style="list-style: none; padding-left: 0;">
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28714.gif" alt="Falcon Circlet" style="max-width: 32px;"> Falcon Circlet</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28715.gif" alt="Falcon Coif" style="max-width: 32px;"> Falcon Coif</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28716.gif" alt="Falcon Rod" style="max-width: 32px;"> Falcon Rod</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28717.gif" alt="Falcon Wand" style="max-width: 32px;"> Falcon Wand</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28718.gif" alt="Falcon Bow" style="max-width: 32px;"> Falcon Bow</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28719.gif" alt="Falcon Plate" style="max-width: 32px;"> Falcon Plate</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28720.gif" alt="Falcon Greaves" style="max-width: 32px;"> Falcon Greaves</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28721.gif" alt="Falcon Shield" style="max-width: 32px;"> Falcon Shield</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28722.gif" alt="Falcon Escutcheon" style="max-width: 32px;"> Falcon Escutcheon</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28723.gif" alt="Falcon Longsword" style="max-width: 32px;"> Falcon Longsword</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28724.gif" alt="Falcon Battleaxe" style="max-width: 32px;"> Falcon Battleaxe</li>
                                <li class="item-list-item"><img src="https://thaloriarpg.com/images/items/28725.gif" alt="Falcon Mace" style="max-width: 32px;"> Falcon Mace</li>
                            </ul>
                            <p><strong>Note:</strong> The modal will appear automatically when you kill Oberon. If you close it without selecting, contact an administrator.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="glyphicon glyphicon-tower"></span> First Soul Boss Kill</h3>
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-success">
                                <strong><span class="glyphicon glyphicon-gift"></span> Reward:</strong> <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>Bag You Desire</strong><br>
                                <strong><span class="glyphicon glyphicon-screenshot"></span> Requirement:</strong> Kill any <strong>Soul War boss</strong> for the first time
                            </div>
                            <p>Kill any of the following <strong>Soul War bosses</strong> for the first time to receive a <img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>Bag You Desire</strong>:</p>
                            <ul>
                                <li>Goshnar\'s Malice</li>
                                <li>Goshnar\'s Hatred</li>
                                <li>Goshnar\'s Spite</li>
                                <li>Goshnar\'s Cruelty</li>
                                <li>Goshnar\'s Greed</li>
                                <li>Goshnar\'s Megalomania</li>
                            </ul>
                            <p><strong>Note:</strong> You only need to kill ONE of these bosses to complete the achievement. The reward is given instantly upon the kill.</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-home"></span> Other Achievements</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="glyphicon glyphicon-home"></span> First House Purchase</h3>
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-success">
                                <strong><span class="glyphicon glyphicon-gift"></span> Reward:</strong> <img src="https://thaloriarpg.com/images/items/23398.gif" alt="Decoration Kit" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>Decoration Kit</strong> (<img src="https://thaloriarpg.com/images/items/28559.gif" alt="Ferumbras Exercise Dummy" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">Ferumbras Exercise Dummy)<br>
                                <strong><span class="glyphicon glyphicon-screenshot"></span> Requirement:</strong> Buy your first house using <code>!buyhouse</code> command
                            </div>
                            <p>When you purchase your first house, you will automatically receive a <img src="https://thaloriarpg.com/images/items/23398.gif" alt="Decoration Kit" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>Decoration Kit</strong> in your <strong>Store Inbox</strong>. Unwrap it in your own house to create a <img src="https://thaloriarpg.com/images/items/28559.gif" alt="Ferumbras Exercise Dummy" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>Ferumbras Exercise Dummy</strong> that you can use to train your skills!</p>
                            <div class="alert alert-info">
                                <strong><span class="glyphicon glyphicon-info-sign"></span> Important:</strong> The Decoration Kit will arrive in your <strong>Store Inbox</strong> (like items purchased from the Store). You must unwrap it <strong>inside your house</strong> to create the Ferumbras Exercise Dummy.
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="glyphicon glyphicon-time"></span> 72 Hours Online</h3>
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-success">
                                <strong><span class="glyphicon glyphicon-gift"></span> Reward:</strong> <img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>250 Tibia Coins</strong> + <img src="https://thaloriarpg.com/images/items/22721.gif" alt="Gold Token" style="max-width: 32px; vertical-align: middle; margin-right: 5px;"><strong>50 Gold Tokens</strong><br>
                                <strong><span class="glyphicon glyphicon-screenshot"></span> Requirement:</strong> Be the first player to reach <strong>72 hours</strong> of online time
                            </div>
                            <p>This achievement is awarded to the <strong>first player</strong> who accumulates <strong>72 hours</strong> of total online time. Your online time is tracked automatically while you are logged in.</p>
                            <div class="alert alert-warning">
                                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Note:</strong> Only the first player to reach 72 hours will receive this achievement. Check your progress using <code>!achievements</code> command in-game.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-question-sign"></span> How to Check Your Progress</h2>
            <div class="well">
                <h3><span class="glyphicon glyphicon-console"></span> In-Game Command</h3>
                <p>Use the command <code>!achievements</code> in-game to open a modal window showing:</p>
                <ul>
                    <li>All level achievements and their completion status</li>
                    <li>All other achievements and their completion status</li>
                    <li>Progress for achievements in progress (like 72 hours online)</li>
                    <li>Rewards for each achievement</li>
                    <li>Who won each achievement (if already completed)</li>
                </ul>
                
                <h3><span class="glyphicon glyphicon-refresh"></span> Retroactive Achievement Check</h3>
                <p>If you\'re already at a high level and want to check if you\'re eligible for any achievements, use the command:</p>
                <p><code>!checkachievements</code></p>
                <p>This will check all your retroactive achievements and update your status.</p>

                <h3><span class="glyphicon glyphicon-gift"></span> Reward Collection</h3>
                <p>Most achievements give rewards automatically when completed. However, some achievements (like First Oberon Kill and Level 1000) require you to select an item from a modal window:</p>
                <ul>
                    <li>The modal will appear <strong>automatically</strong> when you complete the achievement</li>
                    <li>Select your desired item and click <strong>"Select"</strong></li>
                    <li>If you close the modal without selecting, you can contact an administrator to receive your reward</li>
                </ul>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-exclamation-sign"></span> Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li><strong><span class="glyphicon glyphicon-globe"></span> Global Achievements:</strong> Each achievement can only be completed by <strong>ONE player</strong> in the entire server</li>
                    <li><strong><span class="glyphicon glyphicon-flag"></span> First Come, First Served:</strong> Only the <strong>first player</strong> to complete each achievement receives the reward</li>
                    <li><strong><span class="glyphicon glyphicon-bullhorn"></span> Broadcast Messages:</strong> When a player completes an achievement, a <strong>server-wide message</strong> is broadcast to all players</li>
                    <li><strong><span class="glyphicon glyphicon-flash"></span> Instant Rewards:</strong> Rewards are given <strong>instantly</strong> when achievements are completed</li>
                    <li><strong><span class="glyphicon glyphicon-list"></span> Item Selection:</strong> Some achievements require item selection from a modal window (Oberon Kill, Level 1000)</li>
                    <li><strong><span class="glyphicon glyphicon-time"></span> Online Time:</strong> Online time is tracked <strong>automatically</strong> while you are logged in</li>
                    <li><strong><span class="glyphicon glyphicon-trophy"></span> Winners Display:</strong> Check this page to see who completed each achievement</li>
                    <li><strong><span class="glyphicon glyphicon-check"></span> Retroactive Check:</strong> Use <code>!checkachievements</code> if you\'re already at a high level</li>
                </ul>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-lightbulb"></span> Tips & Strategies</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <h4><span class="glyphicon glyphicon-ok"></span> Achievement Tips</h4>
                        <ul>
                            <li>Check your progress regularly using <code>!achievements</code> command</li>
                            <li>Plan your leveling to maximize achievement rewards</li>
                            <li>Focus on boss hunting to complete boss achievements</li>
                            <li>Save up gold to purchase your first house</li>
                            <li>Stay online to accumulate time for the 72-hour achievement</li>
                            <li>Use <code>!checkachievements</code> if you\'re already high level</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <h4><span class="glyphicon glyphicon-star"></span> Strategy Guide</h4>
                        <ul>
                            <li><strong>Level Achievements:</strong> Focus on leveling efficiently to reach milestone levels first</li>
                            <li><strong>Boss Achievements:</strong> Prepare well for boss fights - you only get one chance!</li>
                            <li><strong>House Achievement:</strong> Save gold early to be the first to buy a house</li>
                            <li><strong>72 Hours:</strong> This is a race - stay online as much as possible!</li>
                            <li><strong>Item Selection:</strong> Research Grand Sanguine and Falcon items before choosing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr>

            <h2><span class="glyphicon glyphicon-question-circle"></span> Need Help?</h2>
            <div class="well">
                <p>If you have questions about the Achievements System:</p>
                <ul>
                    <li>Use <code>!achievements</code> command in-game to check your progress</li>
                    <li>Use <code>!checkachievements</code> to verify retroactive achievements</li>
                    <li>Contact an administrator if you believe you should have received a reward</li>
                    <li>Check this page for detailed information about each achievement</li>
                    <li>Read the achievement descriptions carefully before attempting them</li>
                </ul>
            </div>

            <hr>

            <div class="alert alert-success text-center">
                <h3><span class="glyphicon glyphicon-trophy"></span> Make Your Mark on Thaloria-Global!</h3>
                <p>Be the first to complete these epic achievements and earn your place in server history!</p>
                <p><strong>Good luck, and may the best player win!</strong></p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
