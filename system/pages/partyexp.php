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
.party-exp-container {
    max-width: 900px;
    margin: 20px auto;
    padding: 20px;
    background: rgba(10,0,0,0.6);
    border-radius: 8px;
}
.party-exp-title {
    font-size: 28px;
    font-weight: bold;
    color: #ffd700 !important;
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 3px solid rgba(255,215,0,0.5);
}
.party-exp-section {
    margin-bottom: 25px;
    padding: 15px;
    background: rgba(10,0,0,0.7);
    border-left: 4px solid rgba(139,0,0,0.5);
    border-radius: 4px;
}
.party-exp-section h3 {
    color: #ffd700 !important;
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 20px;
}
.party-exp-table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    background: rgba(10,0,0,0.6);
}
.party-exp-table th {
    background: rgba(139,0,0,0.5) !important;
    color: #ffd700 !important;
    padding: 12px;
    text-align: center;
    border: 1px solid rgba(139,0,0,0.3);
    font-weight: bold;
}
.party-exp-table td {
    padding: 10px;
    text-align: center;
    border: 1px solid rgba(139,0,0,0.3);
    color: #ffffff !important;
}
.party-exp-table tr:nth-child(even) {
    background: rgba(20,0,0,0.4);
}
.party-exp-table tr:hover {
    background: rgba(30,0,0,0.5);
}
.party-exp-info {
    background: rgba(20,0,0,0.7);
    padding: 15px;
    border-radius: 4px;
    margin-top: 20px;
    border-left: 4px solid rgba(255,215,0,0.6);
    color: #ffffff !important;
}
.party-exp-info strong {
    color: #ffd700 !important;
}
.party-exp-bonus {
    color: #00ff00 !important;
    font-weight: bold;
}
</style>
<?php
/**
 * Party Experience System
 *
 * @package   MyAAC
 * @author    Slawkens <slawkens@gmail.com>
 * @copyright 2023 MyAAC
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Party Experience System';

// Calculate multipliers for different party sizes
$partyMultipliers = array();
for($size = 1; $size <= 60; $size++) {
    $multiplier = 1.20; // 20% base
    
    if($size <= 20) {
        // From 1.20 to 2.0 with 20 players
        $multiplier = 1.20 + ((2.0 - 1.20) / (20 - 1)) * ($size - 1);
    } elseif($size <= 30) {
        // From 2.0 to 2.5 with 30 players
        $multiplier = 2.0 + ((2.5 - 2.0) / (30 - 20)) * ($size - 20);
    } elseif($size <= 40) {
        // From 2.5 to 3.0 with 40 players
        $multiplier = 2.5 + ((3.0 - 2.5) / (40 - 30)) * ($size - 30);
    } elseif($size <= 50) {
        // From 3.0 to 3.5 with 50 players
        $multiplier = 3.0 + ((3.5 - 3.0) / (50 - 40)) * ($size - 40);
    } else {
        // Maximum 3.5x for more than 50 players
        $multiplier = 3.5;
    }
    
    $partyMultipliers[$size] = round($multiplier, 2);
}

// Key points to display in the table
$keyPoints = array(1, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60);
?>

<div class="party-exp-container system-page-content">
    <h1 class="party-exp-title"><span class="glyphicon glyphicon-user"></span> Party Experience System</h1>
    
    <div class="party-exp-section">
        <h3>📊 How does it work?</h3>
        <p>The party experience system rewards players who hunt in groups. The more players in the party, the higher the experience multiplier all members will receive.</p>
        <p><strong>Main features:</strong></p>
        <ul>
            <li>✅ <strong>20% base bonus</strong> - All parties receive at least 20% additional experience</li>
            <li>✅ <strong>Progressive scale</strong> - The bonus increases based on the number of players</li>
            <li>✅ <strong>No vocation limit</strong> - It doesn't matter what vocations you have in the party</li>
            <li>✅ <strong>Shared experience</strong> - Experience is divided equally among all members</li>
        </ul>
    </div>
    
    <div class="party-exp-section">
        <h3>📈 Multiplier Table</h3>
        <table class="party-exp-table">
            <thead>
                <tr>
                    <th>Players</th>
                    <th>Multiplier</th>
                    <th>Bonus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($keyPoints as $size): ?>
                <?php 
                    $multiplier = $partyMultipliers[$size];
                    $bonus = round(($multiplier - 1) * 100, 1);
                ?>
                <tr>
                    <td><strong><?php echo $size; ?></strong></td>
                    <td><span class="party-exp-bonus"><?php echo number_format($multiplier, 2); ?>x</span></td>
                    <td><?php echo $bonus; ?>%</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="party-exp-section">
        <h3>🎯 Progressive Scale</h3>
        <p>The system uses a progressive scale that increases the multiplier in different ranges:</p>
        <ul>
            <li><strong>1-20 players:</strong> Scale from 1.20x to 2.00x (20% to 100% bonus)</li>
            <li><strong>20-30 players:</strong> Scale from 2.00x to 2.50x (100% to 150% bonus)</li>
            <li><strong>30-40 players:</strong> Scale from 2.50x to 3.00x (150% to 200% bonus)</li>
            <li><strong>40-50 players:</strong> Scale from 3.00x to 3.50x (200% to 250% bonus)</li>
            <li><strong>50+ players:</strong> Maximum of 3.50x (250% bonus) - Stays at maximum</li>
        </ul>
    </div>
    
    <div class="party-exp-info">
        <strong>💡 Practical example:</strong><br>
        If a monster gives 10,000 base experience and you have a party of 20 players:<br>
        • Experience is multiplied by <strong>2.00x</strong> = 20,000 total experience<br>
        • Divided among 20 players = <strong>1,000 experience per player</strong><br>
        <br>
        <strong>Note:</strong> Experience is always divided equally among all party members (including the leader).
    </div>
</div>
