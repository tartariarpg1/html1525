<?php
/**
 * Monster & Boss Spawn Information
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Monster & Boss Spawn Times';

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
.spawn-time-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 5px;
    font-weight: bold;
    margin: 5px;
}
.spawn-time-normal {
    background: rgba(0, 150, 0, 0.7);
    color: #90ee90;
    border: 1px solid rgba(0, 255, 0, 0.5);
}
.spawn-time-boss {
    background: rgba(150, 0, 0, 0.7);
    color: #ff6b6b;
    border: 1px solid rgba(255, 0, 0, 0.5);
}
.boss-category {
    margin: 20px 0;
    padding: 15px;
    background: rgba(20, 0, 0, 0.6);
    border-left: 4px solid #ffd700;
    border-radius: 5px;
}
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-time"></span> Monster & Boss Spawn Times</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> Spawn System Information</strong><br>
                Our server features optimized spawn times: <strong>All monsters respawn every 60 seconds</strong> for continuous gameplay, while <strong>mini bosses respawn every 4 hours</strong> to maintain their special status and rewards.
            </div>

            <h2><span class="epic-star"></span><span class="glyphicon glyphicon-stats"></span> Spawn Time Overview</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="well">
                        <h3><span class="spawn-time-badge spawn-time-normal">60 Seconds</span></h3>
                        <p><strong>All Monsters</strong></p>
                        <p><strong>All monsters</strong> in the server respawn every <strong>60 seconds</strong> (1 minute). This ensures continuous hunting opportunities and maintains a dynamic gameplay experience.</p>
                        <ul>
                            <li>Fast respawn for continuous gameplay</li>
                            <li>All regular monsters included</li>
                            <li>Optimized for hunting efficiency</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="well">
                        <h3><span class="spawn-time-badge spawn-time-boss">4 Hours</span></h3>
                        <p><strong>Mini Bosses</strong></p>
                        <p>All <strong>mini bosses</strong> respawn every <strong>4 hours</strong> (14,400 seconds). This includes world mini bosses, quest mini bosses, and special event mini bosses.</p>
                        <ul>
                            <li>Maintains mini boss exclusivity</li>
                            <li>Balanced reward distribution</li>
                            <li>Strategic hunting opportunities</li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr>

            <h2><span class="epic-star"></span><span class="glyphicon glyphicon-list"></span> Mini Bosses List</h2>
            
            <div class="alert alert-warning">
                <strong><span class="glyphicon glyphicon-info-sign"></span> Note:</strong> All mini bosses listed below respawn every <strong>4 hours</strong> (14,400 seconds). Regular monsters (not listed) respawn every 60 seconds.
            </div>

            <div class="boss-category">
                <h3><span class="glyphicon glyphicon-knight"></span> The Secret Library Mini Bosses</h3>
                <ul>
                    <li><strong>Grand Commander Soeren</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Preceptor Lazare</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Grand Chaplain Gaunder</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Grand Canon Dominus</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                </ul>
            </div>

            <div class="boss-category">
                <h3><span class="glyphicon glyphicon-tower"></span> World Mini Bosses</h3>
                <ul>
                    <li><strong>Ashmunrah</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Jaul</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Obujos</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Tanjis</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Guard Captain Quaid</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>The Collector</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Mephiles</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Heoni</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Gaffir</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Dirtbeard</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Doctor Perhaps</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                </ul>
            </div>

            <div class="boss-category">
                <h3><span class="glyphicon glyphicon-fire"></span> Quest Mini Bosses</h3>
                <ul>
                    <li><strong>Rahemos</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Morguthis</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Thalas</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Omruc</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Diseased Fred</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Diseased Bill</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Diseased Dan</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Renegade Orc</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Mooh\'Tah Master</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                </ul>
            </div>

            <div class="boss-category">
                <h3><span class="glyphicon glyphicon-dragon"></span> Special Mini Bosses</h3>
                <ul>
                    <li><strong>Evil Mastermind</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Monstor</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>The Flaming Orchid</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Glitterscale</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Custodian</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Mozradek</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Hellgorak</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Ushuriel</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Latrivan</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Golgordan</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Madareth</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Ungreez</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Sharptooth</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Snake God Essence</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Splasher</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Xogixath</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Zugurosh</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                    <li><strong>Shard of Corruption</strong> - <span class="spawn-time-badge spawn-time-boss">4 Hours</span></li>
                </ul>
            </div>

            <hr>

            <h2><span class="epic-star"></span><span class="glyphicon glyphicon-question-sign"></span> Frequently Asked Questions</h2>
            <div class="well">
                <h3>Q: How do I know if a monster is a boss?</h3>
                <p><strong>A:</strong> Bosses typically have unique names, higher health points, special abilities, and drop valuable loot. They are usually found in specific locations related to quests or special areas.</p>
                
                <h3>Q: Can I track boss respawn times?</h3>
                <p><strong>A:</strong> Bosses respawn exactly 4 hours after being killed. You can track this manually or use community tools to coordinate boss hunts.</p>
                
                <h3>Q: Are all mini bosses on a 4-hour timer?</h3>
                <p><strong>A:</strong> Yes, all mini bosses in the server are set to respawn every 4 hours. All regular monsters respawn every 60 seconds.</p>
                
                <h3>Q: What happens if a mini boss is killed right before server save?</h3>
                <p><strong>A:</strong> The respawn timer starts from the moment the mini boss is killed. Server saves do not affect respawn timers.</p>
                
                <h3>Q: Are there any exceptions to these spawn times?</h3>
                <p><strong>A:</strong> No, the spawn system is consistent: All monsters = 60 seconds, Mini bosses = 4 hours.</p>
            </div>

            <hr>

            <h2><span class="epic-star"></span><span class="glyphicon glyphicon-tips"></span> Tips for Mini Boss Hunting</h2>
            <div class="alert alert-warning">
                <h4><span class="glyphicon glyphicon-exclamation-sign"></span> Important Tips</h4>
                <ul>
                    <li><strong>Coordinate with your team:</strong> Mini bosses are powerful and often require multiple players</li>
                    <li><strong>Plan your hunts:</strong> With 4-hour respawn times, timing is crucial</li>
                    <li><strong>Check spawn locations:</strong> Mini bosses spawn at fixed locations</li>
                    <li><strong>Be prepared:</strong> Bring adequate supplies and equipment</li>
                    <li><strong>Respect other players:</strong> Mini boss hunting etiquette is important</li>
                </ul>
            </div>

            <hr>

            <div class="alert alert-success">
                <h3><span class="glyphicon glyphicon-ok"></span> Summary</h3>
                <p><strong>All Monsters:</strong> <span class="spawn-time-badge spawn-time-normal">60 Seconds</span> - Fast respawn for continuous gameplay</p>
                <p><strong>Mini Bosses:</strong> <span class="spawn-time-badge spawn-time-boss">4 Hours</span> - Balanced respawn for strategic hunting</p>
                <p><strong>Total Mini Bosses:</strong> <strong style="color: #ffd700;">42+ mini bosses</strong> with 4-hour respawn times</p>
                <p><strong>Total Regular Monsters:</strong> <strong style="color: #ffd700;">All monsters</strong> with 60-second respawn times</p>
            </div>

            <hr>

            <div class="alert alert-info">
                <h4><span class="glyphicon glyphicon-link"></span> Related Information</h4>
                <p>For more information about specific bosses, quests, or hunting strategies, check our other pages or join our community Discord.</p>
                <p>Need help? Contact us through our support channels!</p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>

