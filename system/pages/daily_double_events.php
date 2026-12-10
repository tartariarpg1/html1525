<?php
/**
 * Daily Double Events
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Daily Double Events';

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
            <h1><span class="glyphicon glyphicon-flash"></span> Daily Double Events</h1>
            <hr>
            
            <div class="alert alert-success">
                <strong>Automatic Daily Events!</strong><br>
                Thaloria-Global features three automatic daily events that activate every day at specific times. These events double your rates for experience, skills, and loot!
            </div>

            <h2>Event Schedule Overview</h2>
            <div class="table-responsive">
                <table class="table table-bordered" style="background-color: rgba(139, 0, 0, 0.8) !important;">
                    <thead>
                        <tr style="background-color: rgba(139, 0, 0, 0.9) !important;">
                            <th style="color: #ffd700 !important;">Event</th>
                            <th style="color: #ffd700 !important;">Start Time</th>
                            <th style="color: #ffd700 !important;">End Time</th>
                            <th style="color: #ffd700 !important;">Duration</th>
                            <th style="color: #ffd700 !important;">Bonus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background-color: rgba(139, 0, 0, 0.7) !important;">
                            <td><strong>Double Skill Event</strong></td>
                            <td>14:00 (2:00 PM)</td>
                            <td>18:00 (6:00 PM)</td>
                            <td>4 hours</td>
                            <td>200% Skill Rate</td>
                        </tr>
                        <tr style="background-color: rgba(139, 0, 0, 0.7) !important;">
                            <td><strong>Double Experience Event</strong></td>
                            <td>20:00 (8:00 PM)</td>
                            <td>22:00 (10:00 PM)</td>
                            <td>2 hours</td>
                            <td>200% Experience Rate</td>
                        </tr>
                        <tr style="background-color: rgba(139, 0, 0, 0.7) !important;">
                            <td><strong>Double Loot Event</strong></td>
                            <td>22:30 (10:30 PM)</td>
                            <td>01:30 (1:30 AM)</td>
                            <td>3 hours</td>
                            <td>200% Loot Rate</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr>

            <h2>1. Double Skill Event</h2>
            <div class="well">
                <h3>Schedule</h3>
                <ul>
                    <li><strong>Start Time:</strong> 14:00 (2:00 PM) server time</li>
                    <li><strong>Duration:</strong> 4 hours</li>
                    <li><strong>End Time:</strong> 18:00 (6:00 PM) server time</li>
                </ul>

                <h3>What You Get</h3>
                <div class="alert alert-info">
                    <strong>Double Skill Rate!</strong><br>
                    During the event, you receive <strong>200% skill progression</strong> (double the normal rate) for all skills:
                    <ul>
                        <li>Sword, Club, Axe, Distance, Fist Skills</li>
                        <li>Shield Skill</li>
                        <li>Magic Level</li>
                    </ul>
                </div>

                <h3>Perfect For</h3>
                <ul>
                    <li>Training your combat skills</li>
                    <li>Leveling up your magic level</li>
                    <li>Improving your shield blocking</li>
                    <li>Maximizing your character potential</li>
                </ul>

                <h3>Tips</h3>
                <ul>
                    <li>Use training weapons during this time</li>
                    <li>Focus on magic level training</li>
                    <li>Combine with stamina for best results</li>
                    <li>Plan your training session before 14:00</li>
                </ul>
            </div>

            <hr>

            <h2>2. Double Experience Event</h2>
            <div class="well">
                <h3>Schedule</h3>
                <ul>
                    <li><strong>Start Time:</strong> 20:00 (8:00 PM) server time</li>
                    <li><strong>Duration:</strong> 2 hours</li>
                    <li><strong>End Time:</strong> 22:00 (10:00 PM) server time</li>
                </ul>

                <h3>What You Get</h3>
                <div class="alert alert-info">
                    <strong>Double Experience Rate!</strong><br>
                    During the event, you receive <strong>200% experience</strong> (double the normal rate) from all monsters you kill.
                </div>

                <h3>Perfect For</h3>
                <ul>
                    <li>Leveling up your character</li>
                    <li>Completing tasks faster</li>
                    <li>Reaching new level milestones</li>
                    <li>Maximizing your hunting efficiency</li>
                </ul>

                <h3>Tips</h3>
                <ul>
                    <li>Use <code>!stamina</code> to ensure maximum stamina</li>
                    <li>Hunt in areas with high experience monsters</li>
                    <li>Hunt in parties for shared experience</li>
                    <li>Prepare your hunting spots before 20:00</li>
                    <li>Make sure you have enough supplies for 2 hours</li>
                </ul>
            </div>

            <hr>

            <h2>3. Double Loot Event</h2>
            <div class="well">
                <h3>Schedule</h3>
                <ul>
                    <li><strong>Start Time:</strong> 22:30 (10:30 PM) server time</li>
                    <li><strong>Duration:</strong> 3 hours</li>
                    <li><strong>End Time:</strong> 01:30 (1:30 AM) server time</li>
                </ul>

                <h3>What You Get</h3>
                <div class="alert alert-info">
                    <strong>Double Loot Rate!</strong><br>
                    During the event, you receive <strong>200% loot chance</strong> (double the normal rate) from all monsters you kill. This means:
                    <ul>
                        <li>Higher chance to get rare items</li>
                        <li>More gold coins from monsters</li>
                        <li>Better loot from bosses</li>
                        <li>Increased drop rates for all items</li>
                    </ul>
                </div>

                <h3>Perfect For</h3>
                <ul>
                    <li>Farming rare items</li>
                    <li>Collecting gold coins</li>
                    <li>Hunting bosses for better loot</li>
                    <li>Completing item collections</li>
                </ul>

                <h3>Tips</h3>
                <ul>
                    <li>Use your <code>!autoloot</code> system to maximize efficiency</li>
                    <li>Hunt monsters with valuable loot tables</li>
                    <li>Focus on bosses during this time</li>
                    <li>Make sure you have enough capacity for loot</li>
                </ul>
            </div>

            <hr>

            <h2>How All Events Work</h2>
            <div class="alert alert-success">
                <h3>Automatic Activation</h3>
                <p>All events are <strong>completely automatic</strong> and activate every day at their scheduled times. No registration or sign-up required!</p>
                
                <h3>Server Notifications</h3>
                <p>You will receive server-wide messages when:</p>
                <ul>
                    <li><strong>Event Starts:</strong> A broadcast message announces the event is active</li>
                    <li><strong>Event Ends:</strong> A message thanks you for participating</li>
                </ul>

                <h3>All Players Benefit</h3>
                <p>Every player online automatically receives the bonus rates during the event. No need to do anything special!</p>
            </div>

            <h2>Event Timeline (Daily)</h2>
            <div class="well">
                <div class="row">
                    <div class="col-md-12">
                        <h3>Complete Daily Schedule</h3>
                        <ul class="list-unstyled">
                            <li><strong>14:00 - 18:00:</strong> Skill Bonus (4 hours)</li>
                            <li><strong>18:00 - 20:00:</strong> Break (2 hours)</li>
                            <li><strong>20:00 - 22:00:</strong> Experience Bonus (2 hours)</li>
                            <li><strong>22:00 - 22:30:</strong> Break (30 minutes)</li>
                            <li><strong>22:30 - 01:30:</strong> Loot Bonus (3 hours)</li>
                            <li><strong>01:30 - 14:00:</strong> Rest Period (12.5 hours)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2>Maximizing Your Benefits</h2>
            <div class="well">
                <h3>Strategic Planning</h3>
                <p>To get the most out of all events:</p>
                <ol>
                    <li><strong>Afternoon (14:00-18:00):</strong> Focus on training skills</li>
                    <li><strong>Evening (20:00-22:00):</strong> Hunt for experience</li>
                    <li><strong>Night (22:30-01:30):</strong> Farm for loot</li>
                </ol>

                <h3>Combining Events</h3>
                <p>While events don\'t overlap, you can plan your day around them:</p>
                <ul>
                    <li>Train skills in the afternoon (14:00-18:00)</li>
                    <li>Take a break or prepare for evening hunt</li>
                    <li>Level up in the evening (20:00-22:00)</li>
                    <li>Farm items at night (22:30-01:30)</li>
                </ul>

                <h3>Additional Tips</h3>
                <ul>
                    <li>Use <code>!stamina</code> command to manage your stamina efficiently</li>
                    <li>Prepare your supplies before events start</li>
                    <li>Use <code>!autoloot</code> during loot events for maximum efficiency</li>
                    <li>Plan your hunting spots in advance</li>
                    <li>Join parties for shared benefits</li>
                </ul>
            </div>

            <h2>Important Notes</h2>
            <div class="alert alert-warning">
                <ul>
                    <li>All times are in <strong>server time</strong></li>
                    <li>Events run <strong>automatically every day</strong></li>
                    <li>No need to register or sign up</li>
                    <li>All players benefit from the events</li>
                    <li>Events apply to all monsters and activities</li>
                    <li>Rates return to normal after each event ends</li>
                </ul>
            </div>

            <h2>Need Help?</h2>
            <div class="well">
                <p>If you have questions about the Daily Double Events:</p>
                <ul>
                    <li>Check server time using <code>!serverinfo</code> command</li>
                    <li>Look for broadcast messages announcing events</li>
                    <li>Ask other players in-game</li>
                    <li>Visit our Discord server for updates</li>
                </ul>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>

