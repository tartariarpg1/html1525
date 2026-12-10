<?php
/**
 * Infinite Potions System
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Infinite Potions';

// Potion types and their details
$potionTypes = array(
    array('name' => 'Health Potion', 'itemId' => 266, 'icon' => 'Health_Potion.png', 'description' => 'Restores your character\'s hit points.'),
    array('name' => 'Mana Potion', 'itemId' => 268, 'icon' => 'Mana_Potion.png', 'description' => 'Refills your character\'s mana.'),
    array('name' => 'Strong Health Potion', 'itemId' => 236, 'icon' => 'Strong_Health_Potion.png', 'description' => 'Restores your character\'s hit points. Requires level 50+ (Knights, Paladins, Monks).'),
    array('name' => 'Strong Mana Potion', 'itemId' => 237, 'icon' => 'Strong_Mana_Potion.png', 'description' => 'Refills your character\'s mana. Requires level 50+.'),
    array('name' => 'Great Health Potion', 'itemId' => 239, 'icon' => 'Great_Health_Potion.png', 'description' => 'Restores your character\'s hit points. Requires level 80+ (Knights).'),
    array('name' => 'Great Mana Potion', 'itemId' => 238, 'icon' => 'Great_Mana_Potion.png', 'description' => 'Refills your character\'s mana. Requires level 80+ (Sorcerers, Druids, Paladins, Monks).'),
    array('name' => 'Great Spirit Potion', 'itemId' => 7642, 'icon' => 'Great_Spirit_Potion.png', 'description' => 'Restores your character\'s hit points and mana. Requires level 80+ (Paladins, Monks).'),
    array('name' => 'Ultimate Health Potion', 'itemId' => 7643, 'icon' => 'Ultimate_Health_Potion.png', 'description' => 'Restores your character\'s hit points. Requires level 130+ (Knights).'),
    array('name' => 'Ultimate Mana Potion', 'itemId' => 23373, 'icon' => 'Ultimate_Mana_Potion.png', 'description' => 'Refills your character\'s mana. Requires level 130+ (Sorcerers, Druids).'),
    array('name' => 'Ultimate Spirit Potion', 'itemId' => 23374, 'icon' => 'Ultimate_Spirit_Potion.png', 'description' => 'Restores your character\'s hit points and mana. Requires level 130+ (Paladins, Monks).'),
    array('name' => 'Supreme Health Potion', 'itemId' => 23375, 'icon' => 'Supreme_Health_Potion.png', 'description' => 'Restores your character\'s hit points. Requires level 200+ (Knights).'),
);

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
.price-highlight { color: #ffd700 !important; font-weight: bold; font-size: 18px; }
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
.check-mark {
    display: inline-block;
    color: #51cf66;
    font-size: 1.2em;
    margin-right: 8px;
    text-shadow: 0 0 8px rgba(81, 207, 102, 0.9);
    vertical-align: middle;
    font-weight: bold;
}
.check-mark:before {
    content: "\2713";
}
.potion-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin: 30px 0;
}
.potion-card {
    background: rgba(10, 0, 0, 0.8);
    border: 2px solid rgba(255, 215, 0, 0.4);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}
.potion-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(255, 215, 0, 0.6);
    border-color: rgba(255, 215, 0, 0.8);
}
.potion-name {
    color: #ffd700;
    font-size: 18px;
    font-weight: bold;
    margin: 15px 0 10px 0;
}
.potion-description {
    color: #ffffff;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 15px;
}
.potion-price {
    color: #ffd700;
    font-size: 20px;
    font-weight: bold;
    margin-top: 10px;
}
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-flash"></span> Infinite Potions System</h1>
            <hr>
            
            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> What are Infinite Potions?</strong><br>
                Infinite Potions are special unlocks that allow you to use <strong>specific potion types</strong> without consuming them for 30 days! 
                Purchase individual unlocks from the Store (prices from <span class="price-highlight">750 to 1,750 Tibia Coins</span>) and enjoy unlimited use of your chosen potion types for 30 days.
            </div>

            <h2><span class="epic-star"></span>How It Works</h2>
            <div class="well">
                <h3><span class="glyphicon glyphicon-shopping-cart"></span> Purchase Process</h3>
                <ol style="padding-left: 20px; line-height: 2;">
                    <li>Open the <strong>Store</strong> in-game (default key: <code>Ctrl+O</code>)</li>
                    <li>Navigate to <strong>Consumables → Potions</strong></li>
                    <li>Find the <strong>"Infinite Potions"</strong> options for the potion types you want</li>
                    <li>Purchase the unlock for your desired potion type (prices: 750, 1,000, 1,250, 1,500, or 1,750 Tibia Coins)</li>
                    <li>The system will automatically activate unlimited use for that specific potion type for 30 days</li>
                    <li>You can purchase multiple unlocks for different potion types</li>
                </ol>
                <br>
                <h3><span class="glyphicon glyphicon-flash"></span> Usage</h3>
                <ul style="padding-left: 20px; line-height: 2;">
                    <li>Once purchased, the <strong>specific potion types</strong> you unlocked can be used <strong>unlimited times</strong></li>
                    <li>Potions will <strong>NOT be consumed</strong> when used during the 30-day period</li>
                    <li>The healing/mana restoration effect is <strong>exactly the same</strong> as regular potions</li>
                    <li>Each unlock applies to a specific potion tier (Basic, Strong, Great, Ultimate, or Supreme)</li>
                    <li>After 30 days, the effect expires and potions will be consumed normally again</li>
                </ul>
            </div>

            <h2><span class="epic-star"></span>Potion Types & Pricing</h2>
            <div class="alert alert-success">
                <strong><span class="glyphicon glyphicon-ok-sign"></span> Individual Unlocks Available!</strong><br>
                Purchase individual unlocks for specific potion types. Each unlock lasts 30 days and applies to the potions in that tier:
            </div>
            <div class="potion-grid">';

// Define potion groups with prices
$potionGroups = array(
    array('name' => 'Health Potion', 'itemId' => 266, 'price' => 750, 'group' => 'Basic'),
    array('name' => 'Mana Potion', 'itemId' => 268, 'price' => 750, 'group' => 'Basic'),
    array('name' => 'Strong Health Potion', 'itemId' => 236, 'price' => 1000, 'group' => 'Strong'),
    array('name' => 'Strong Mana Potion', 'itemId' => 237, 'price' => 1000, 'group' => 'Strong'),
    array('name' => 'Great Health Potion', 'itemId' => 239, 'price' => 1250, 'group' => 'Great'),
    array('name' => 'Great Mana Potion', 'itemId' => 238, 'price' => 1250, 'group' => 'Great'),
    array('name' => 'Great Spirit Potion', 'itemId' => 7642, 'price' => 1250, 'group' => 'Great'),
    array('name' => 'Ultimate Health Potion', 'itemId' => 7643, 'price' => 1500, 'group' => 'Ultimate'),
    array('name' => 'Ultimate Mana Potion', 'itemId' => 23373, 'price' => 1500, 'group' => 'Ultimate'),
    array('name' => 'Ultimate Spirit Potion', 'itemId' => 23374, 'price' => 1500, 'group' => 'Ultimate'),
    array('name' => 'Supreme Health Potion', 'itemId' => 23375, 'price' => 1750, 'group' => 'Supreme'),
);

foreach ($potionGroups as $potion) {
    // Find description from original potionTypes array
    $description = '';
    foreach ($potionTypes as $pt) {
        if ($pt['itemId'] == $potion['itemId']) {
            $description = $pt['description'];
            break;
        }
    }
    
    $content .= '
                <div class="potion-card">
                    <div class="potion-name"><span class="epic-star"></span>' . htmlspecialchars($potion['name']) . '</div>
                    <div style="color: #ffd700; font-size: 12px; margin-bottom: 8px; font-weight: bold;">' . htmlspecialchars($potion['group']) . ' Tier</div>
                    <div class="potion-description">' . htmlspecialchars($description) . '</div>
                    <div style="color: #51cf66; font-size: 16px; margin-top: 10px; font-weight: bold;"><span class="check-mark"></span>' . number_format($potion['price']) . ' Coins</div>
                </div>';
}

$content .= '
            </div>
            <div class="well" style="text-align: center; margin-top: 30px;">
                <h3 style="color: #ffd700; margin-bottom: 15px;"><span class="glyphicon glyphicon-flash"></span> Pricing by Tier</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                    <div style="background: rgba(10, 0, 0, 0.6); padding: 15px; border-radius: 6px; border: 1px solid rgba(255, 215, 0, 0.4);">
                        <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 5px;">Basic</div>
                        <div style="color: #51cf66; font-size: 20px; font-weight: bold;">750 Coins</div>
                        <div style="color: #ffffff; font-size: 12px; margin-top: 5px;">Health/Mana</div>
                    </div>
                    <div style="background: rgba(10, 0, 0, 0.6); padding: 15px; border-radius: 6px; border: 1px solid rgba(255, 215, 0, 0.4);">
                        <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 5px;">Strong</div>
                        <div style="color: #51cf66; font-size: 20px; font-weight: bold;">1,000 Coins</div>
                        <div style="color: #ffffff; font-size: 12px; margin-top: 5px;">Strong Health/Mana</div>
                    </div>
                    <div style="background: rgba(10, 0, 0, 0.6); padding: 15px; border-radius: 6px; border: 1px solid rgba(255, 215, 0, 0.4);">
                        <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 5px;">Great</div>
                        <div style="color: #51cf66; font-size: 20px; font-weight: bold;">1,250 Coins</div>
                        <div style="color: #ffffff; font-size: 12px; margin-top: 5px;">Great Health/Mana/Spirit</div>
                    </div>
                    <div style="background: rgba(10, 0, 0, 0.6); padding: 15px; border-radius: 6px; border: 1px solid rgba(255, 215, 0, 0.4);">
                        <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 5px;">Ultimate</div>
                        <div style="color: #51cf66; font-size: 20px; font-weight: bold;">1,500 Coins</div>
                        <div style="color: #ffffff; font-size: 12px; margin-top: 5px;">Ultimate Health/Mana/Spirit</div>
                    </div>
                    <div style="background: rgba(10, 0, 0, 0.6); padding: 15px; border-radius: 6px; border: 1px solid rgba(255, 215, 0, 0.4);">
                        <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 5px;">Supreme</div>
                        <div style="color: #51cf66; font-size: 20px; font-weight: bold;">1,750 Coins</div>
                        <div style="color: #ffffff; font-size: 12px; margin-top: 5px;">Supreme Health</div>
                    </div>
                </div>
            </div>

            <h2><span class="epic-star"></span>Important Information</h2>
            <div class="alert alert-warning">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Requirements:</strong>
                <ul style="margin-top: 10px; margin-left: 20px; line-height: 1.8;">
                    <li>You must have enough <strong>Tibia Coins</strong> (not transferable coins) to purchase the unlock for your desired potion type</li>
                    <li>Potion types still require the same <strong>level and vocation</strong> restrictions as regular potions</li>
                    <li>The 30-day period starts immediately after purchase</li>
                    <li>Each purchase unlocks unlimited use for a <strong>specific potion tier</strong> (Basic, Strong, Great, Ultimate, or Supreme)</li>
                    <li>You can purchase multiple unlocks for different potion types</li>
                    <li>You can purchase again before expiration to extend the duration (resets to 30 days from new purchase)</li>
                </ul>
            </div>

            <div class="alert alert-success">
                <strong><span class="glyphicon glyphicon-ok-sign"></span> Benefits:</strong>
                <ul style="margin-top: 10px; margin-left: 20px; line-height: 1.8;">
                    <li><strong>Save capacity:</strong> No need to carry hundreds of potions</li>
                    <li><strong>Save money:</strong> No need to constantly buy potions from NPCs</li>
                    <li><strong>Convenience:</strong> Unlimited use for 30 days without worrying about running out</li>
                    <li><strong>Same effects:</strong> Identical healing/mana restoration as regular potions</li>
                </ul>
            </div>

            <h2><span class="epic-star"></span>How to Access the Store</h2>
            <div class="well">
                <h3><span class="glyphicon glyphicon-console"></span> In-Game Access</h3>
                <p>To open the Store in-game:</p>
                <ul style="padding-left: 20px; line-height: 2;">
                    <li>Press <code>Ctrl+O</code> (default key binding)</li>
                    <li>Or click the <strong>Store</strong> button in your game client</li>
                    <li>Navigate to <strong>Consumables → Potions</strong></li>
                    <li>Look for potions with <strong>"Infinite"</strong> in their name</li>
                </ul>
            </div>

            <h2><span class="epic-star"></span>Frequently Asked Questions</h2>
            <div class="well">
                <h3><span class="glyphicon glyphicon-question-sign"></span> FAQ</h3>
                <p><strong>Q: Does one purchase unlock all potion types?</strong></p>
                <p>A: No, each purchase unlocks a specific potion tier. You can purchase individual unlocks for Basic (750), Strong (1,000), Great (1,250), Ultimate (1,500), or Supreme (1,750) potions. Each unlock lasts 30 days.</p>
                <br>
                <p><strong>Q: Can I extend the duration?</strong></p>
                <p>A: Yes! If you purchase again before expiration, the timer resets to 30 days from the new purchase date.</p>
                <br>
                <p><strong>Q: Do I need to have the potions in my inventory?</strong></p>
                <p>A: Yes, you still need to have at least one potion of each type you want to use. The infinite effect prevents them from being consumed when used.</p>
                <br>
                <p><strong>Q: Can I use transferable coins to purchase?</strong></p>
                <p>A: No, the Infinite Potions Unlock can only be purchased with regular Tibia Coins (not transferable coins).</p>
                <br>
                <p><strong>Q: What happens after 30 days?</strong></p>
                <p>A: After 30 days, the infinite effect expires and potions will be consumed normally when used. You can purchase again to reactivate the effect.</p>
                <br>
                <p><strong>Q: Does it work with all potion types?</strong></p>
                <p>A: It works with all potions that restore Health or Mana. Special potions (like berserk, mastermind, etc.) are not included as they don\'t restore HP/Mana.</p>
            </div>

            <h2><span class="epic-star"></span>Support</h2>
            <div class="well">
                <p>If you have any questions or problems with the Infinite Potions system, contact the server administrators:</p>
                <ul>';

// Build support links dynamically
$support_links = array();

// Add Discord link if configured
if (!empty($config['discord_link'])) {
    $support_links[] = '<li><strong><span class="glyphicon glyphicon-comment"></span> Discord:</strong> <a href="' . htmlspecialchars($config['discord_link']) . '" target="_blank" style="color: #7289da;">Join our Discord</a></li>';
}

// Add WhatsApp link if configured
if (!empty($config['whatsapp_link'])) {
    $whatsapp_url = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $config['whatsapp_link']);
    $support_links[] = '<li><strong><span class="glyphicon glyphicon-phone"></span> WhatsApp:</strong> <a href="' . htmlspecialchars($whatsapp_url) . '" target="_blank" style="color: #25d366;">Contact us on WhatsApp</a></li>';
}

// Always show in-game contact
$support_links[] = '<li><strong><span class="glyphicon glyphicon-user"></span> In-game:</strong> Contact any administrator</li>';

$content .= implode('', $support_links);
$content .= '
                </ul>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>
