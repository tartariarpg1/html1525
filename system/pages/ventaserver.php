<?php
/**
 * Server Base Sale
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
require_once SYSTEM . 'init.php';

$title = 'Premium Server Base - Thaloria-Global';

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
.pricing-box {
    background: linear-gradient(135deg, rgba(139, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.9) 50%, rgba(139, 0, 0, 0.8) 100%);
    border: 3px solid rgba(255, 215, 0, 0.8);
    border-radius: 10px;
    padding: 30px;
    margin: 20px 0;
    box-shadow: 0 0 40px rgba(255, 0, 0, 0.6), inset 0 0 30px rgba(0, 0, 0, 0.5);
    text-align: center;
}
.pricing-title {
    font-size: 36px;
    color: #ffd700;
    text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.9), 0 0 25px rgba(255, 215, 0, 0.9);
    margin-bottom: 20px;
    font-weight: bold;
}
.price-tag {
    font-size: 48px;
    color: #ffd700;
    font-weight: bold;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
    margin: 15px 0;
}
.feature-section {
    background: rgba(20, 0, 0, 0.8);
    border: 2px solid rgba(255, 215, 0, 0.6);
    border-radius: 8px;
    padding: 25px;
    margin: 25px 0;
}
.feature-title {
    color: #ffd700;
    font-size: 24px;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
}
.feature-list {
    list-style: none;
    padding-left: 0;
}
.feature-list li {
    padding: 10px;
    margin: 8px 0;
    background: rgba(10, 0, 0, 0.6);
    border-left: 3px solid rgba(255, 215, 0, 0.6);
    border-radius: 4px;
}
.feature-list li {
    padding-left: 25px;
    position: relative;
}
.feature-list li:before {
    content: "\\272F";
    color: #ffd700;
    font-weight: bold;
    margin-right: 8px;
    position: absolute;
    left: 0;
    font-size: 18px;
    text-shadow: 0 0 8px rgba(255, 215, 0, 0.9);
    line-height: 1.4;
}
.epic-banner {
    background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.95) 50%, rgba(139, 0, 0, 0.9) 100%);
    border: 3px solid rgba(255, 215, 0, 0.9);
    border-radius: 12px;
    padding: 40px;
    margin: 30px 0;
    text-align: center;
    box-shadow: 0 0 50px rgba(255, 0, 0, 0.7), inset 0 0 40px rgba(0, 0, 0, 0.6);
}
.epic-banner h1 {
    font-size: 48px;
    color: #ffd700;
    text-shadow: 4px 4px 0px rgba(0, 0, 0, 0.9), 0 0 30px rgba(255, 215, 0, 1), 0 0 60px rgba(255, 0, 0, 0.8);
    margin-bottom: 20px;
    font-family: "Cinzel", "MedievalSharp", serif;
    letter-spacing: 4px;
}
.epic-banner p {
    font-size: 20px;
    color: #ffffff;
    line-height: 1.8;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
}
.contact-box {
    background: rgba(20, 0, 0, 0.9);
    border: 2px solid rgba(255, 215, 0, 0.8);
    border-radius: 8px;
    padding: 30px;
    margin: 30px 0;
    text-align: center;
}
.contact-box h3 {
    color: #ffd700;
    font-size: 28px;
    margin-bottom: 20px;
}
.system-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin: 30px 0;
}
.system-card {
    background: rgba(10, 0, 0, 0.8);
    border: 2px solid rgba(255, 215, 0, 0.5);
    border-radius: 8px;
    padding: 20px;
    transition: all 0.3s;
}
.system-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(255, 215, 0, 0.6);
    border-color: rgba(255, 215, 0, 0.9);
}
.system-card h4 {
    color: #ffd700;
    font-size: 20px;
    margin-bottom: 15px;
    border-bottom: 2px solid rgba(255, 215, 0, 0.4);
    padding-bottom: 10px;
}
</style>
<div class="container system-page-content">
    <div class="row">
        <div class="col-md-12">
            <div class="epic-banner">
                <h1><span class="glyphicon glyphicon-fire"></span> PREMIUM SERVER BASE AVAILABLE <span class="glyphicon glyphicon-fire"></span></h1>
                <p>Want a server/system/website like Thaloria-Global? We can sell you the complete base!</p>
                <p style="font-size: 18px; color: #ffd700; margin-top: 20px;">
                    <strong>Experience the power of a professionally developed Tibia server with cutting-edge systems and an epic website!</strong>
                </p>
            </div>

            <div class="alert alert-success" style="font-size: 18px; padding: 25px;">
                <h3 style="color: #ffd700; margin-bottom: 15px;">
                    <span class="glyphicon glyphicon-star"></span> What You Get
                </h3>
                <p>This is not just a server base - it\'s a <strong>complete, battle-tested, production-ready Tibia server</strong> with all systems fully implemented, tested, and optimized. Every feature has been carefully developed and refined to provide the best player experience possible.</p>
                <p><strong>Everything you see on Thaloria-Global can be yours!</strong></p>
            </div>

            <hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

            <h2 style="text-align: center; font-size: 36px; margin-bottom: 30px;">
                <span class="glyphicon glyphicon-cog"></span> Complete Server Systems
            </h2>

            <div class="system-grid">
                <div class="system-card">
                    <h4><span class="glyphicon glyphicon-fire"></span> AutoBots War Event System</h4>
                    <p><strong style="color: #ffd700;">Price: $100 USD</strong></p>
                    <p style="color: #d5c3af; font-size: 13px; margin-top: 10px;">Includes adaptation and implementation</p>
                    <ul class="feature-list" style="text-align: left; margin-top: 15px;">
                        <li>Advanced AI bot system with 3 unique bot types (Sorcerer, Knight, Druid)</li>
                        <li>Custom bot stats, abilities, and combat mechanics</li>
                        <li>Weekly event system (Fridays, Saturdays, Sundays)</li>
                        <li>Automatic event activation and deactivation</li>
                        <li>Custom reward system integration</li>
                        <li>Server-wide announcements</li>
                        <li>Complete Lua scripts and configuration</li>
                    </ul>
                </div>

                <div class="system-card">
                    <h4><span class="glyphicon glyphicon-magnet"></span> Advanced Autoloot System</h4>
                    <p><strong style="color: #ffd700;">Price: $35 USD</strong></p>
                    <ul class="feature-list" style="text-align: left; margin-top: 15px;">
                        <li>Smart item filtering system</li>
                        <li>Loot Pouch integration (Item ID: 23721)</li>
                        <li>Destination selection (Backpack or Loot Pouch)</li>
                        <li>VIP system integration (double capacity)</li>
                        <li>Complete command system (!autoloot, !autoloot add, !autoloot remove, !autoloot list, !autoloot dest)</li>
                        <li>Automatic item collection</li>
                        <li>Full Lua implementation</li>
                    </ul>
                </div>

                <div class="system-card">
                    <h4><span class="glyphicon glyphicon-trophy"></span> Global Achievements System</h4>
                    <p><strong style="color: #ffd700;">Price: $25 USD</strong></p>
                    <ul class="feature-list" style="text-align: left; margin-top: 15px;">
                        <li>Level-based achievements (100, 200, 300, 400, 500, 600, 700, 800, 900, 1000)</li>
                        <li>Boss kill achievements (Oberon, Soul War bosses)</li>
                        <li>House purchase achievement</li>
                        <li>Online time achievement (72 hours)</li>
                        <li>Item selection modals for special rewards</li>
                        <li>Server-wide broadcast system</li>
                        <li>First-player-only reward system</li>
                        <li>Complete tracking and progress system</li>
                        <li>In-game commands (!achievements, !checkachievements)</li>
                    </ul>
                </div>

                <div class="system-card">
                    <h4><span class="glyphicon glyphicon-shopping-cart"></span> Market System</h4>
                    <p><strong style="color: #ffd700;">Price: $40 USD</strong></p>
                    <p style="color: #d5c3af; font-size: 13px;">Includes in-game market and website integration</p>
                    <ul class="feature-list" style="text-align: left; margin-top: 15px;">
                        <li>Complete in-game market system</li>
                        <li>Website marketplace integration</li>
                        <li>Buy and sell functionality</li>
                        <li>Search and filter system</li>
                        <li>Item preview and details</li>
                        <li>Transaction management</li>
                        <li>Complete database integration</li>
                    </ul>
                </div>

                <div class="system-card">
                    <h4><span class="glyphicon glyphicon-flash"></span> Infinite Potions System</h4>
                    <p><strong style="color: #ffd700;">Price: $40 USD</strong></p>
                    <p style="color: #d5c3af; font-size: 13px;">Complete Store integration with unlimited potion use</p>
                    <ul class="feature-list" style="text-align: left; margin-top: 15px;">
                        <li>Single unlock purchase system (1,500 Tibia Coins)</li>
                        <li>Unlimited use for ALL Health and Mana potions</li>
                        <li>30-day duration system with automatic expiration</li>
                        <li>Storage-based tracking system</li>
                        <li>Applies to all potion types: Health, Mana, Strong, Great, Ultimate, Supreme, and Spirit potions</li>
                        <li>Complete GameStore integration</li>
                        <li>Potion consumption prevention system</li>
                        <li>Automatic expiration handling</li>
                        <li>Complete Lua implementation (potions.lua, gamestore.lua, init.lua)</li>
                        <li>Website documentation page (infinite_potions.php)</li>
                        <li>News page integration with featured section</li>
                    </ul>
                </div>
            </div>

            <hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

            <h2 style="text-align: center; font-size: 36px; margin-bottom: 30px;">
                <span class="glyphicon glyphicon-list"></span> Additional Included Systems
            </h2>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-flash"></span> Daily Double Events System</h3>
                <ul class="feature-list">
                    <li>Automatic daily events (Double Skill, Double Experience, Double Loot)</li>
                    <li>Customizable schedule system</li>
                    <li>Automatic activation/deactivation</li>
                    <li>Server-wide rate modifications</li>
                    <li>Complete Lua implementation</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-map-marker"></span> Cube Teleport System</h3>
                <ul class="feature-list">
                    <li>Teleport to 100+ hunting locations</li>
                    <li>City teleportation system</li>
                    <li>Boss teleportation</li>
                    <li>Store item integration (Supreme Cube - Item ID: 31633)</li>
                    <li>Complete destination management</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-usd"></span> Thaloria Loot Seller System</h3>
                <ul class="feature-list">
                    <li>Massive NPC system (Thais Depot)</li>
                    <li>Buy and sell functionality</li>
                    <li>Portable Loot Seller item (Item ID: 44759)</li>
                    <li>Auto-sell from Loot Pouch (10-minute cooldown)</li>
                    <li>Complete pricing system</li>
                    <li>Store integration</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-dashboard"></span> Stamina System</h3>
                <ul class="feature-list">
                    <li>Stamina purchase system (!stamina command)</li>
                    <li>Up to 40 hours of bonus experience</li>
                    <li>Crystal Coin integration</li>
                    <li>Complete tracking system</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-list-alt"></span> Tasks System</h3>
                <ul class="feature-list">
                    <li>Complete task management system</li>
                    <li>Multiple task categories</li>
                    <li>Reward system with item images</li>
                    <li>Progress tracking</li>
                    <li>In-game commands (!task)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-bullseye"></span> Bounty System</h3>
                <ul class="feature-list">
                    <li>Player bounty system (!bounty command)</li>
                    <li>Reward management</li>
                    <li>Crystal Coin integration</li>
                    <li>Complete tracking system</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-heart"></span> Party Experience System</h3>
                <ul class="feature-list">
                    <li>Shared experience system</li>
                    <li>Party management</li>
                    <li>Experience distribution</li>
                    <li>In-game commands (!partyexp)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-gift"></span> VIP System</h3>
                <ul class="feature-list">
                    <li>VIP status management</li>
                    <li>Double autoloot capacity (100 items)</li>
                    <li>10% bonus on tasks</li>
                    <li>Exclusive benefits</li>
                    <li>In-game commands (!vip)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-usd"></span> Bank System</h3>
                <ul class="feature-list">
                    <li>Complete banking system</li>
                    <li>Balance management</li>
                    <li>Deposit and withdraw functionality</li>
                    <li>Transfer system</li>
                    <li>In-game commands (!balance, !deposit, !withdraw, !transfer)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-tower"></span> Guild System</h3>
                <ul class="feature-list">
                    <li>Complete guild management</li>
                    <li>Guild creation and joining</li>
                    <li>Guild war system</li>
                    <li>Rank management</li>
                    <li>In-game commands (!createguild, !joinguild, !war, !invite, !kick, etc.)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-home"></span> House System</h3>
                <ul class="feature-list">
                    <li>House purchase system</li>
                    <li>Decoration Kit rewards</li>
                    <li>Ferumbras Exercise Dummy integration</li>
                    <li>In-game commands (!buyhouse)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-flash"></span> Infinite Potions System</h3>
                <ul class="feature-list">
                    <li>Single unlock purchase from GameStore (1,500 Tibia Coins)</li>
                    <li>Unlimited use for ALL Health and Mana potions for 30 days</li>
                    <li>Automatic potion consumption prevention</li>
                    <li>Storage-based tracking with expiration system</li>
                    <li>Complete GameStore integration</li>
                    <li>Website documentation page with full explanation</li>
                    <li>News page integration with featured banner</li>
                    <li>Applies to all potion types: Health, Mana, Strong, Great, Ultimate, Supreme, and Spirit potions</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-user"></span> Update 15.11 & Custom OTClient</h3>
                <ul class="feature-list">
                    <li>Full Tibia 15.11 client support</li>
                    <li>Custom OTClient with all official features</li>
                    <li>Wheel of Destiny system</li>
                    <li>Forge System</li>
                    <li>Imbuements system</li>
                    <li>Proficiency System</li>
                    <li>Monk vocation support</li>
                    <li>Liberated access system (no quest requirements)</li>
                </ul>
            </div>

            <hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

            <h2 style="text-align: center; font-size: 36px; margin-bottom: 30px;">
                <span class="glyphicon glyphicon-globe"></span> Epic Website Included
            </h2>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-eye-open"></span> Visual Features</h3>
                <ul class="feature-list">
                    <li>Epic dark theme with blood and combat effects</li>
                    <li>Animated particle effects</li>
                    <li>Custom scrollbar</li>
                    <li>Fade-in animations</li>
                    <li>Link hover effects</li>
                    <li>Table improvements with item images</li>
                    <li>Image effects and hover animations</li>
                    <li>Smooth scroll functionality</li>
                    <li>Epic top bar with animated text</li>
                    <li>Custom fonts (Cinzel, MedievalSharp)</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-file"></span> Complete Page System</h3>
                <ul class="feature-list">
                    <li>Welcome section with server statistics</li>
                    <li>Feature showcase with images</li>
                    <li>Daily Events Calendar</li>
                    <li>Server Features & Updates section</li>
                    <li>Complete Achievements page with item images</li>
                    <li>AutoBots War page with outfit images</li>
                    <li>Autoloot page with Loot Pouch information</li>
                    <li>Cube Teleport page with all destinations</li>
                    <li>Loot Seller page (NPC and Store item)</li>
                    <li>Tasks page with reward images</li>
                    <li>Stamina page</li>
                    <li>Bounty page</li>
                    <li>Daily Double Events page</li>
                    <li>Commands table</li>
                    <li>Rules page (EN, ES, PT-BR)</li>
                    <li>All pages styled with consistent epic theme</li>
                </ul>
            </div>

            <div class="feature-section">
                <h3 class="feature-title"><span class="glyphicon glyphicon-cog"></span> Technical Features</h3>
                <ul class="feature-list">
                    <li>Optimized JavaScript (epic_optimized.js)</li>
                    <li>Performance-optimized CSS</li>
                    <li>GPU-accelerated animations</li>
                    <li>Responsive design</li>
                    <li>Cross-browser compatibility</li>
                    <li>Mobile-friendly layout</li>
                    <li>Complete MyAAC integration</li>
                </ul>
            </div>

            <hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

            <h2 style="text-align: center; font-size: 36px; margin-bottom: 30px;">
                <span class="glyphicon glyphicon-usd"></span> Pricing & Packages
            </h2>

            <div class="pricing-box">
                <h3 class="pricing-title">Individual Systems</h3>
                <div class="row" style="margin-top: 30px;">
                    <div class="col-md-3">
                        <div style="background: rgba(10, 0, 0, 0.8); padding: 20px; border-radius: 8px; border: 2px solid rgba(255, 215, 0, 0.5);">
                            <h4 style="color: #ffd700;">AutoBots War</h4>
                            <div class="price-tag">$100</div>
                            <p style="color: #d5c3af; font-size: 12px;">Includes adaptation & implementation</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="background: rgba(10, 0, 0, 0.8); padding: 20px; border-radius: 8px; border: 2px solid rgba(255, 215, 0, 0.5);">
                            <h4 style="color: #ffd700;">Autoloot System</h4>
                            <div class="price-tag">$35</div>
                            <p style="color: #d5c3af; font-size: 12px;">Complete system</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="background: rgba(10, 0, 0, 0.8); padding: 20px; border-radius: 8px; border: 2px solid rgba(255, 215, 0, 0.5);">
                            <h4 style="color: #ffd700;">Achievements</h4>
                            <div class="price-tag">$25</div>
                            <p style="color: #d5c3af; font-size: 12px;">Global system</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="background: rgba(10, 0, 0, 0.8); padding: 20px; border-radius: 8px; border: 2px solid rgba(255, 215, 0, 0.5);">
                            <h4 style="color: #ffd700;">Market System</h4>
                            <div class="price-tag">$40</div>
                            <p style="color: #d5c3af; font-size: 12px;">In-game + Website</p>
                        </div>
                    </div>
                </div>
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-3">
                        <div style="background: rgba(10, 0, 0, 0.8); padding: 20px; border-radius: 8px; border: 2px solid rgba(255, 215, 0, 0.5);">
                            <h4 style="color: #ffd700;">Infinite Potions</h4>
                            <div class="price-tag">$40</div>
                            <p style="color: #d5c3af; font-size: 12px;">Store + Website</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pricing-box" style="margin-top: 40px;">
                <h3 class="pricing-title">Complete Server Base Package</h3>
                <p style="font-size: 20px; color: #ffffff; margin: 20px 0;">
                    Get <strong style="color: #ffd700;">ALL systems</strong> plus the <strong style="color: #ffd700;">complete epic website</strong>!
                </p>
                <div class="price-tag" style="font-size: 64px; color: #ffd700;">
                    Contact for Pricing
                </div>
                <p style="font-size: 18px; color: #d5c3af; margin-top: 20px;">
                    Includes everything: All systems, complete website, documentation, installation support, and customization options.
                </p>
            </div>

            <hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

            <h2 style="text-align: center; font-size: 36px; margin-bottom: 30px;">
                <span class="glyphicon glyphicon-check"></span> What\'s Included
            </h2>

            <div class="alert alert-info" style="font-size: 16px; padding: 25px;">
                <h4 style="color: #ffd700; margin-bottom: 15px;">
                    <span class="glyphicon glyphicon-ok-circle"></span> Complete Package Includes:
                </h4>
                <ul style="line-height: 2;">
                    <li><strong>All Lua scripts</strong> - Fully commented and documented</li>
                    <li><strong>Complete database structure</strong> - Ready to import</li>
                    <li><strong>Website files</strong> - All PHP, CSS, JavaScript files</li>
                    <li><strong>Configuration files</strong> - Pre-configured and ready</li>
                    <li><strong>Item definitions</strong> - All custom items included</li>
                    <li><strong>Monster definitions</strong> - All custom monsters</li>
                    <li><strong>Spell definitions</strong> - All custom spells</li>
                    <li><strong>Documentation</strong> - Complete setup guide</li>
                    <li><strong>Installation support</strong> - We help you set it up</li>
                    <li><strong>Customization options</strong> - We can adapt it to your needs</li>
                </ul>
            </div>

            <div class="contact-box">
                <h3><span class="glyphicon glyphicon-envelope"></span> Contact Us</h3>
                <p style="font-size: 18px; color: #ffffff; margin: 20px 0;">
                    Interested in purchasing the server base or individual systems?
                </p>
                <p style="font-size: 20px; color: #ffd700; font-weight: bold; margin: 25px 0;">
                    Contact us through our official channels to discuss pricing, customization, and implementation!
                </p>
                <div style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 8px; margin-top: 20px;">
                    <p style="color: #ffd700; font-size: 16px; margin: 10px 0;">
                        <span class="glyphicon glyphicon-globe"></span> Website: <strong>https://thaloriarpg.com</strong>
                    </p>
                    <p style="color: #ffd700; font-size: 16px; margin: 10px 0;">
                        <span class="glyphicon glyphicon-comment"></span> Discord: Available on our website
                    </p>
                    <p style="color: #ffd700; font-size: 16px; margin: 10px 0;">
                        <span class="glyphicon glyphicon-envelope"></span> Email: Contact through website
                    </p>
                </div>
            </div>

            <div class="alert alert-warning" style="margin-top: 40px;">
                <h4 style="color: #ffd700;">
                    <span class="glyphicon glyphicon-info-sign"></span> Important Information
                </h4>
                <ul style="line-height: 2;">
                    <li>All prices are in <strong>USD (United States Dollars)</strong></li>
                    <li>Payment methods: PayPal, Bank Transfer, Cryptocurrency (discuss options)</li>
                    <li>Installation support included for complete packages</li>
                    <li>Customization available for additional fees</li>
                    <li>Source code included with all purchases</li>
                    <li>No recurring fees - one-time purchase</li>
                    <li>Updates and bug fixes available</li>
                    <li>Commercial license included</li>
                </ul>
            </div>

            <div class="epic-banner" style="margin-top: 50px;">
                <h2 style="font-size: 36px; color: #ffd700; margin-bottom: 20px;">
                    <span class="glyphicon glyphicon-fire"></span> Ready to Build Your Legend?
                </h2>
                <p style="font-size: 22px; color: #ffffff;">
                    Join the ranks of successful server owners who chose Thaloria-Global as their base!
                </p>
                <p style="font-size: 18px; color: #ffd700; margin-top: 20px;">
                    <strong>Contact us today and start your epic journey!</strong>
                </p>
            </div>
        </div>
    </div>
</div>
';

require_once SYSTEM . 'template.php';
?>

