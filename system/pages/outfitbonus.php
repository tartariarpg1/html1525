<?php
/**
 * Outfit & Mount Bonus System
 *
 * @package   MyAAC
 * @author    Drakoria / Thaloria Global
 * @copyright 2026
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Outfit & Mount Bonus System';

// All outfits configured in addons_bonuses.lua (Female, Male, Name, Bonus Key, Value)
$outfitBonuses = array(
    array('female' => 136, 'male' => 128, 'name' => 'Citizen', 'type' => 'hp', 'value' => 20),
    array('female' => 137, 'male' => 129, 'name' => 'Hunter', 'type' => 'life_leech', 'value' => 10),
    array('female' => 138, 'male' => 130, 'name' => 'Mage', 'type' => 'hp', 'value' => 20),
    array('female' => 139, 'male' => 131, 'name' => 'Knight', 'type' => 'crit', 'value' => 10),
    array('female' => 140, 'male' => 132, 'name' => 'Noblewoman / Nobleman', 'type' => 'mp', 'value' => 20),
    array('female' => 141, 'male' => 133, 'name' => 'Summoner', 'type' => 'shield', 'value' => 2),
    array('female' => 142, 'male' => 134, 'name' => 'Warrior', 'type' => 'crit', 'value' => 10),
    array('female' => 147, 'male' => 143, 'name' => 'Barbarian', 'type' => 'fishing', 'value' => 2),
    array('female' => 148, 'male' => 144, 'name' => 'Druid', 'type' => 'mp', 'value' => 20),
    array('female' => 149, 'male' => 145, 'name' => 'Wizard', 'type' => 'fishing', 'value' => 2),
    array('female' => 150, 'male' => 146, 'name' => 'Oriental', 'type' => 'life_leech', 'value' => 10),
    array('female' => 155, 'male' => 151, 'name' => 'Pirate', 'type' => 'hp', 'value' => 20),
    array('female' => 156, 'male' => 152, 'name' => 'Assassin', 'type' => 'mp', 'value' => 20),
    array('female' => 157, 'male' => 153, 'name' => 'Beggar', 'type' => 'crit', 'value' => 10),
    array('female' => 158, 'male' => 154, 'name' => 'Shaman', 'type' => 'fishing', 'value' => 2),
    array('female' => 252, 'male' => 251, 'name' => 'Norsewoman / Norseman', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 269, 'male' => 268, 'name' => 'Nightmare', 'type' => 'life_leech', 'value' => 10),
    array('female' => 270, 'male' => 273, 'name' => 'Jester', 'type' => 'fishing', 'value' => 2),
    array('female' => 279, 'male' => 278, 'name' => 'Brotherhood', 'type' => 'shield', 'value' => 2),
    array('female' => 288, 'male' => 289, 'name' => 'Demonhunter', 'type' => 'crit', 'value' => 10),
    array('female' => 324, 'male' => 325, 'name' => 'Yalaharian', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 329, 'male' => 328, 'name' => 'Newly Wed', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 336, 'male' => 335, 'name' => 'Warmaster', 'type' => 'crit', 'value' => 10),
    array('female' => 366, 'male' => 367, 'name' => 'Wayfarer', 'type' => 'crit', 'value' => 10),
    array('female' => 431, 'male' => 430, 'name' => 'Afflicted', 'type' => 'shield', 'value' => 2),
    array('female' => 433, 'male' => 432, 'name' => 'Elementalist', 'type' => 'life_leech', 'value' => 10),
    array('female' => 464, 'male' => 463, 'name' => 'Deepling', 'type' => 'mp', 'value' => 20),
    array('female' => 466, 'male' => 465, 'name' => 'Insectoid', 'type' => 'life_leech', 'value' => 10),
    array('female' => 471, 'male' => 472, 'name' => 'Entrepreneur', 'type' => 'skill', 'value' => 2),
    array('female' => 513, 'male' => 512, 'name' => 'Crystal Warlord', 'type' => 'shield', 'value' => 2),
    array('female' => 514, 'male' => 516, 'name' => 'Soil Guardian', 'type' => 'fishing', 'value' => 2),
    array('female' => 542, 'male' => 541, 'name' => 'Demon', 'type' => 'skill', 'value' => 2),
    array('female' => 575, 'male' => 574, 'name' => 'Cave Explorer', 'type' => 'fishing', 'value' => 2),
    array('female' => 578, 'male' => 577, 'name' => 'Dream Warden', 'type' => 'mp', 'value' => 20),
    array('female' => 618, 'male' => 610, 'name' => 'Glooth Engineer', 'type' => 'crit', 'value' => 10),
    array('female' => 620, 'male' => 619, 'name' => 'Jersey', 'type' => 'crit', 'value' => 10),
    array('female' => 632, 'male' => 633, 'name' => 'Champion', 'type' => 'mp', 'value' => 20),
    array('female' => 635, 'male' => 634, 'name' => 'Conjurer', 'type' => 'fishing', 'value' => 2),
    array('female' => 636, 'male' => 637, 'name' => 'Beastmaster', 'type' => 'crit', 'value' => 10),
    array('female' => 664, 'male' => 665, 'name' => 'Chaos Acolyte', 'type' => 'skill', 'value' => 2),
    array('female' => 666, 'male' => 667, 'name' => 'Death Herald', 'type' => 'mp', 'value' => 20),
    array('female' => 683, 'male' => 684, 'name' => 'Ranger', 'type' => 'skill', 'value' => 2),
    array('female' => 694, 'male' => 695, 'name' => 'Ceremonial Garb', 'type' => 'life_leech', 'value' => 10),
    array('female' => 696, 'male' => 697, 'name' => 'Puppeteer', 'type' => 'fishing', 'value' => 2),
    array('female' => 698, 'male' => 699, 'name' => 'Spirit Caller', 'type' => 'life_leech', 'value' => 10),
    array('female' => 724, 'male' => 725, 'name' => 'Evoker', 'type' => 'life_leech', 'value' => 10),
    array('female' => 732, 'male' => 733, 'name' => 'Seaweaver', 'type' => 'hp', 'value' => 20),
    array('female' => 745, 'male' => 746, 'name' => 'Recruiter', 'type' => 'shield', 'value' => 2),
    array('female' => 749, 'male' => 750, 'name' => 'Sea Dog', 'type' => 'life_leech', 'value' => 10),
    array('female' => 759, 'male' => 760, 'name' => 'Royal Pumpkin', 'type' => 'skill', 'value' => 2),
    array('female' => 845, 'male' => 846, 'name' => 'Rift Warrior', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 852, 'male' => 853, 'name' => 'Winter Warden', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 874, 'male' => 873, 'name' => 'Philosopher', 'type' => 'hp', 'value' => 20),
    array('female' => 885, 'male' => 884, 'name' => 'Arena Champion', 'type' => 'skill', 'value' => 2),
    array('female' => 900, 'male' => 899, 'name' => 'Lupine Warden', 'type' => 'life_leech', 'value' => 10),
    array('female' => 909, 'male' => 908, 'name' => 'Grove Keeper', 'type' => 'skill', 'value' => 2),
    array('female' => 929, 'male' => 931, 'name' => 'Festive', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 956, 'male' => 955, 'name' => 'Pharaoh', 'type' => 'mp', 'value' => 20),
    array('female' => 958, 'male' => 957, 'name' => 'Trophy Hunter', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 963, 'male' => 962, 'name' => 'Retro Warrior', 'type' => 'fishing', 'value' => 2),
    array('female' => 965, 'male' => 964, 'name' => 'Retro Summoner', 'type' => 'fishing', 'value' => 2),
    array('female' => 967, 'male' => 966, 'name' => 'Retro Noblewoman / Nobleman', 'type' => 'life_leech', 'value' => 10),
    array('female' => 969, 'male' => 968, 'name' => 'Retro Mage', 'type' => 'life_leech', 'value' => 10),
    array('female' => 971, 'male' => 970, 'name' => 'Retro Knight', 'type' => 'shield', 'value' => 2),
    array('female' => 973, 'male' => 972, 'name' => 'Retro Hunter', 'type' => 'hp', 'value' => 20),
    array('female' => 975, 'male' => 974, 'name' => 'Retro Citizen', 'type' => 'fishing', 'value' => 2),
    array('female' => 1020, 'male' => 1021, 'name' => 'Herbalist', 'type' => 'life_leech', 'value' => 10),
    array('female' => 1024, 'male' => 1023, 'name' => 'Sun Priest', 'type' => 'shield', 'value' => 2),
    array('female' => 1043, 'male' => 1042, 'name' => 'Makeshift Warrior', 'type' => 'mp', 'value' => 20),
    array('female' => 1050, 'male' => 1051, 'name' => 'Siege Master', 'type' => 'shield', 'value' => 2),
    array('female' => 1057, 'male' => 1056, 'name' => 'Mercenary', 'type' => 'crit', 'value' => 10),
    array('female' => 1070, 'male' => 1069, 'name' => 'Battle Mage', 'type' => 'life_leech', 'value' => 10),
    array('female' => 1095, 'male' => 1094, 'name' => 'Discoverer', 'type' => 'shield', 'value' => 2),
    array('female' => 1103, 'male' => 1102, 'name' => 'Sinister Archer', 'type' => 'hp', 'value' => 20),
    array('female' => 1128, 'male' => 1127, 'name' => 'Pumpkin Mummy', 'type' => 'mp', 'value' => 20),
    array('female' => 1147, 'male' => 1146, 'name' => 'Dream Warrior', 'type' => 'hp', 'value' => 20),
    array('female' => 1162, 'male' => 1161, 'name' => 'Percht Raider', 'type' => 'mp', 'value' => 20),
    array('female' => 1174, 'male' => 1173, 'name' => 'Owl Keeper', 'type' => 'hp', 'value' => 20),
    array('female' => 1187, 'male' => 1186, 'name' => 'Guidon Bearer', 'type' => 'skill', 'value' => 2),
    array('female' => 1203, 'male' => 1202, 'name' => 'Void Master', 'type' => 'skill', 'value' => 2),
    array('female' => 1205, 'male' => 1204, 'name' => 'Veteran Paladin', 'type' => 'mp', 'value' => 20),
    array('female' => 1207, 'male' => 1206, 'name' => 'Lion of War', 'type' => 'skill', 'value' => 2),
    array('female' => 1211, 'male' => 1210, 'name' => 'Golden', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1244, 'male' => 1243, 'name' => 'Hand of the Inquisition', 'type' => 'mp', 'value' => 20),
    array('female' => 1246, 'male' => 1245, 'name' => 'Breezy Garb', 'type' => 'shield', 'value' => 2),
    array('female' => 1252, 'male' => 1251, 'name' => 'Orcsoberfest Garb', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1271, 'male' => 1270, 'name' => 'Poltergeist', 'type' => 'skill', 'value' => 2),
    array('female' => 1280, 'male' => 1279, 'name' => 'Herder', 'type' => 'crit', 'value' => 10),
    array('female' => 1283, 'male' => 1282, 'name' => 'Falconer', 'type' => 'shield', 'value' => 2),
    array('female' => 1289, 'male' => 1288, 'name' => 'Dragon Slayer', 'type' => 'fishing', 'value' => 2),
    array('female' => 1293, 'male' => 1292, 'name' => 'Trailblazer', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1323, 'male' => 1322, 'name' => 'Revenant', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1332, 'male' => 1331, 'name' => 'Jouster', 'type' => 'shield', 'value' => 2),
    array('female' => 1339, 'male' => 1338, 'name' => 'Moth Cape', 'type' => 'fishing', 'value' => 2),
    array('female' => 1372, 'male' => 1371, 'name' => 'Rascoohan', 'type' => 'hp', 'value' => 20),
    array('female' => 1383, 'male' => 1382, 'name' => 'Merry Garb', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1385, 'male' => 1384, 'name' => 'Issavi Citizen', 'type' => 'fishing', 'value' => 2),
    array('female' => 1387, 'male' => 1386, 'name' => 'Forest Warden', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1416, 'male' => 1415, 'name' => 'Royal Bounacean Advisor', 'type' => 'skill', 'value' => 2),
    array('female' => 1437, 'male' => 1436, 'name' => 'Dragon Knight', 'type' => 'crit', 'value' => 10),
    array('female' => 1445, 'male' => 1444, 'name' => 'Arbalester', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1450, 'male' => 1449, 'name' => 'Royal Costume', 'type' => 'mp', 'value' => 20),
    array('female' => 1456, 'male' => 1457, 'name' => 'Formal Dress', 'type' => 'shield', 'value' => 2),
    array('female' => 1461, 'male' => 1460, 'name' => 'Ghost Blade', 'type' => 'life_leech', 'value' => 10),
    array('female' => 1490, 'male' => 1489, 'name' => 'Nordic Chieftain', 'type' => 'crit', 'value' => 10),
    array('female' => 1501, 'male' => 1500, 'name' => 'Rootwalker', 'type' => 'hp', 'value' => 20),
    array('female' => 1569, 'male' => 1568, 'name' => 'Beekeeper', 'type' => 'crit', 'value' => 10),
    array('female' => 1576, 'male' => 1575, 'name' => 'Phantasmal Jade', 'type' => 'hp', 'value' => 20),
    array('female' => 1582, 'male' => 1581, 'name' => 'Fiend Slayer', 'type' => 'skill', 'value' => 2),
    array('female' => 1598, 'male' => 1597, 'name' => 'Frost Tracer', 'type' => 'shield', 'value' => 2),
    array('female' => 1613, 'male' => 1612, 'name' => 'Armoured Archer', 'type' => 'skill', 'value' => 2),
    array('female' => 1619, 'male' => 1618, 'name' => 'Sunbeam Keeper', 'type' => 'hp', 'value' => 20),
    array('female' => 1663, 'male' => 1662, 'name' => 'Shadowlotus Disciple', 'type' => 'hp', 'value' => 20),
    array('female' => 1676, 'male' => 1675, 'name' => 'Ancient Aucar', 'type' => 'shield', 'value' => 2),
    array('female' => 1681, 'male' => 1680, 'name' => 'Frostbringer', 'type' => 'fishing', 'value' => 2),
    array('female' => 1714, 'male' => 1713, 'name' => 'Draccoon Herald', 'type' => 'crit', 'value' => 10),
    array('female' => 1723, 'male' => 1722, 'name' => 'Celestial Avenger', 'type' => 'mp', 'value' => 20),
    array('female' => 1726, 'male' => 1725, 'name' => 'Blade Dancer', 'type' => 'mana_leech', 'value' => 10),
    array('female' => 1746, 'male' => 1745, 'name' => 'Blight Raiser', 'type' => 'crit', 'value' => 10),
    array('female' => 1775, 'male' => 1774, 'name' => 'Flamefury Mage', 'type' => 'hp', 'value' => 20),
    array('female' => 1777, 'male' => 1776, 'name' => 'Doom Knight', 'type' => 'mp', 'value' => 20),
);

$bonusLabels = array(
    'hp'         => array('label' => '+20 Max Hit Points', 'badge' => 'badge-hp', 'filter' => 'hp'),
    'mp'         => array('label' => '+20 Max Mana Points', 'badge' => 'badge-mp', 'filter' => 'mp'),
    'skill'      => array('label' => '+2 Vocation Skill & Fist', 'badge' => 'badge-skill', 'filter' => 'skill'),
    'shield'     => array('label' => '+2 Shielding Skill', 'badge' => 'badge-shield', 'filter' => 'shield'),
    'crit'       => array('label' => '+10 Critical Hit Damage', 'badge' => 'badge-crit', 'filter' => 'crit'),
    'life_leech' => array('label' => '+10 Life Leech Amount', 'badge' => 'badge-life', 'filter' => 'life_leech'),
    'mana_leech' => array('label' => '+10 Mana Leech Amount', 'badge' => 'badge-mana', 'filter' => 'mana_leech'),
    'fishing'    => array('label' => '+2 Fishing Skill', 'badge' => 'badge-fish', 'filter' => 'fishing'),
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
.system-page-content .table th { background: rgba(139,0,0,0.5) !important; color: #ffd700 !important; text-align: center; }
.system-page-content .table td { color: #ffffff !important; vertical-align: middle !important; }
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
.bonus-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 15px;
    margin: 25px 0;
}
.bonus-summary-card {
    background: rgba(10, 0, 0, 0.8);
    border: 2px solid rgba(255, 215, 0, 0.4);
    border-radius: 8px;
    padding: 18px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}
.bonus-summary-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 20px rgba(255, 215, 0, 0.5);
    border-color: rgba(255, 215, 0, 0.8);
}
.outfit-sprite-box {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.outfit-sprite {
    width: 64px;
    height: 64px;
    object-fit: contain;
    image-rendering: pixelated;
    filter: drop-shadow(0 0 4px rgba(255, 215, 0, 0.4));
}
.bonus-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 13px;
    border: 1px solid rgba(255, 215, 0, 0.4);
}
.badge-hp { background: rgba(180, 0, 0, 0.5); color: #ff8787; }
.badge-mp { background: rgba(0, 70, 180, 0.5); color: #74c0fc; }
.badge-skill { background: rgba(180, 120, 0, 0.5); color: #ffd43b; }
.badge-shield { background: rgba(80, 80, 100, 0.5); color: #dee2e6; }
.badge-crit { background: rgba(160, 0, 120, 0.5); color: #f783ac; }
.badge-life { background: rgba(0, 140, 60, 0.5); color: #69db7c; }
.badge-mana { background: rgba(0, 130, 160, 0.5); color: #66d9e8; }
.badge-fish { background: rgba(40, 100, 140, 0.5); color: #a5d8ff; }

.filter-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    align-items: center;
}
.filter-btn {
    background: rgba(10, 0, 0, 0.85);
    border: 1px solid rgba(255, 215, 0, 0.5);
    color: #ffd700;
    padding: 7px 14px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    font-size: 13px;
    transition: all 0.2s;
}
.filter-btn:hover, .filter-btn.active {
    background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(220, 0, 0, 0.7) 100%);
    color: #ffffff;
    border-color: #ffd700;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.6);
}
.outfit-search-input {
    background: rgba(0, 0, 0, 0.75) !important;
    border: 1px solid rgba(255, 215, 0, 0.6) !important;
    color: #ffffff !important;
    padding: 7px 14px;
    border-radius: 5px;
    min-width: 240px;
}
</style>

<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <h1><span class="glyphicon glyphicon-king"></span> Outfit & Mount Bonus System</h1>
            <hr>

            <div class="alert alert-info">
                <strong><span class="glyphicon glyphicon-info-sign"></span> Permanent Account/Character Progression!</strong><br>
                Every <strong>Full Outfit (Addon 1 + Addon 2)</strong> and every <strong>Mount</strong> you unlock permanently increases your character\'s combat attributes! All unlocked bonuses stack automatically.
            </div>

            <h2><span class="epic-star"></span>How It Works</h2>
            <div class="well">
                <ol style="padding-left: 20px; line-height: 2;">
                    <li><strong>Full Outfits Required:</strong> To activate an outfit\'s bonus, you must have <strong>both Addon 1 and Addon 2</strong> unlocked for that outfit.</li>
                    <li><strong>Mounts Bonus:</strong> Every mount unlocked on your character (Mount IDs <code>1</code> to <code>232</code>) grants <strong>+20 Max HP</strong> and <strong>+20 Max Mana</strong>.</li>
                    <li><strong>Automatic Activation:</strong> All bonuses are calculated and applied automatically when you log in. <em>(If you just unlocked a new full outfit or mount, simply relog to update your stats.)</em></li>
                    <li><strong>Check In-Game:</strong> Type <code>!playerbonus</code> in-game at any time to open a window displaying your total Full Outfits, Mounts, and active stat bonuses.</li>
                </ol>
            </div>

            <h2><span class="epic-star"></span>Bonus Categories & Vocation Scaling</h2>
            <div class="bonus-summary-grid">
                <div class="bonus-summary-card">
                    <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 8px;"><span class="epic-star"></span>Vocation Skills</div>
                    <div style="color: #51cf66; font-size: 20px; font-weight: bold; margin-bottom: 8px;">+2 Skill & +2 Fist</div>
                    <p style="font-size: 13px; margin: 0;">
                        <strong>Knights & Monks:</strong> +2 Melee & +2 Fist<br>
                        <strong>Paladins:</strong> +2 Distance & +2 Fist<br>
                        <strong>Sorcerers & Druids:</strong> +2 Magic Level & +2 Fist
                    </p>
                </div>
                <div class="bonus-summary-card">
                    <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 8px;"><span class="epic-star"></span>Critical Hit Damage</div>
                    <div style="color: #f783ac; font-size: 20px; font-weight: bold; margin-bottom: 8px;">+10 Crit Damage</div>
                    <p style="font-size: 13px; margin: 0;">Increases your Critical Hit Damage output across all attacks and spells.</p>
                </div>
                <div class="bonus-summary-card">
                    <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 8px;"><span class="epic-star"></span>Life & Mana Leech</div>
                    <div style="color: #69db7c; font-size: 20px; font-weight: bold; margin-bottom: 8px;">+10 Leech Amount</div>
                    <p style="font-size: 13px; margin: 0;">Boosts your Life Leech or Mana Leech sustain depending on the outfit.</p>
                </div>
                <div class="bonus-summary-card">
                    <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 8px;"><span class="epic-star"></span>Health & Mana Pools</div>
                    <div style="color: #74c0fc; font-size: 20px; font-weight: bold; margin-bottom: 8px;">+20 Max HP / MP</div>
                    <p style="font-size: 13px; margin: 0;">Granted by specific Full Outfits (+20 HP or +20 MP) and <strong>every Mount</strong> (+20 HP & +20 MP).</p>
                </div>
                <div class="bonus-summary-card">
                    <div style="color: #ffd700; font-size: 18px; font-weight: bold; margin-bottom: 8px;"><span class="epic-star"></span>Shielding & Fishing</div>
                    <div style="color: #dee2e6; font-size: 20px; font-weight: bold; margin-bottom: 8px;">+2 Skill Points</div>
                    <p style="font-size: 13px; margin: 0;">Dedicated defensive and utility outfits grant +2 Shielding or +2 Fishing.</p>
                </div>
            </div>

            <div class="alert alert-success">
                <strong><span class="check-mark"></span> Mounts Universal Bonus (232 Mounts Supported):</strong>
                Every single mount unlocked on your character adds <strong>+20 Maximum Hit Points</strong> and <strong>+20 Maximum Mana Points</strong>. For example, owning 50 mounts gives you <strong>+1,000 Max HP</strong> and <strong>+1,000 Max MP</strong> permanently!
            </div>

            <h2><span class="epic-star"></span>Full Outfits Bonus List (' . count($outfitBonuses) . ' Outfits)</h2>
            <div class="well">
                <div class="filter-controls">
                    <input type="text" id="outfitSearch" class="outfit-search-input" placeholder="Search outfit name or looktype..." onkeyup="filterOutfits()">
                    <button type="button" class="filter-btn active" onclick="setBonusFilter(\'all\', this)">All (' . count($outfitBonuses) . ')</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'skill\', this)">+2 Vocation Skill</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'crit\', this)">+10 Crit Damage</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'life_leech\', this)">+10 Life Leech</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'mana_leech\', this)">+10 Mana Leech</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'hp\', this)">+20 Max HP</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'mp\', this)">+20 Max MP</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'shield\', this)">+2 Shielding</button>
                    <button type="button" class="filter-btn" onclick="setBonusFilter(\'fishing\', this)">+2 Fishing</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="outfitBonusTable">
                        <thead>
                            <tr>
                                <th style="width: 170px;">Preview (Full Addons)</th>
                                <th>Outfit Name</th>
                                <th style="width: 160px;">LookTypes (F / M)</th>
                                <th style="width: 240px;">Full Outfit Bonus</th>
                            </tr>
                        </thead>
                        <tbody>';

foreach ($outfitBonuses as $outfit) {
    $info = $bonusLabels[$outfit['type']];
    $femaleUrl = 'https://outfit-images.ots.me/latest/animoutfit.php?id=' . (int)$outfit['female'] . '&addons=3&head=95&body=113&legs=39&feet=115';
    $maleUrl   = 'https://outfit-images.ots.me/latest/animoutfit.php?id=' . (int)$outfit['male'] . '&addons=3&head=95&body=113&legs=39&feet=115';

    $content .= '
                            <tr class="outfit-row" data-bonus="' . htmlspecialchars($outfit['type']) . '">
                                <td style="text-align: center;">
                                    <div class="outfit-sprite-box">
                                        <img src="' . $femaleUrl . '" alt="' . htmlspecialchars($outfit['name']) . ' Female" class="outfit-sprite" loading="lazy">
                                        <img src="' . $maleUrl . '" alt="' . htmlspecialchars($outfit['name']) . ' Male" class="outfit-sprite" loading="lazy">
                                    </div>
                                </td>
                                <td><span class="epic-star"></span><strong>' . htmlspecialchars($outfit['name']) . '</strong></td>
                                <td style="text-align: center;"><code>' . (int)$outfit['female'] . '</code> / <code>' . (int)$outfit['male'] . '</code></td>
                                <td style="text-align: center;"><span class="bonus-badge ' . $info['badge'] . '">' . htmlspecialchars($info['label']) . '</span></td>
                            </tr>';
}

$content .= '
                        </tbody>
                    </table>
                </div>
            </div>

            <h2><span class="epic-star"></span>In-Game Command & Notes</h2>
            <div class="alert alert-warning">
                <strong><span class="glyphicon glyphicon-exclamation-sign"></span> Important Information:</strong>
                <ul style="margin-top: 10px; margin-left: 20px; line-height: 1.8;">
                    <li>Use <code>!playerbonus</code> in-game to inspect your current <strong>Full Addon Count</strong>, <strong>Mounts Count</strong>, and total accumulated bonuses.</li>
                    <li>Unlocking only Addon 1 or only Addon 2 does <strong>not</strong> grant the outfit bonus—both addons (<strong>Full Outfit</strong>) are required.</li>
                    <li>Female and Male versions of the same outfit share the same bonus entry (unlocking the full outfit counts once per outfit pair).</li>
                    <li>Bonuses are applied on character login. After unlocking a new full outfit or mount, log out and back in to refresh your stats.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
var currentBonusFilter = "all";

function setBonusFilter(type, btn) {
    currentBonusFilter = type;
    var buttons = document.querySelectorAll(".filter-btn");
    buttons.forEach(function(b) { b.classList.remove("active"); });
    if (btn) btn.classList.add("active");
    filterOutfits();
}

function filterOutfits() {
    var input = document.getElementById("outfitSearch").value.toLowerCase();
    var rows = document.querySelectorAll("#outfitBonusTable tbody tr.outfit-row");

    rows.forEach(function(row) {
        var bonusType = row.getAttribute("data-bonus");
        var text = row.textContent.toLowerCase();
        var matchesFilter = (currentBonusFilter === "all" || bonusType === currentBonusFilter);
        var matchesSearch = (text.indexOf(input) !== -1);

        row.style.display = (matchesFilter && matchesSearch) ? "" : "none";
    });
}
</script>
';

require_once SYSTEM . 'template.php';
?>