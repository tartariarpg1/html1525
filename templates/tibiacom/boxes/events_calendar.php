<style>
    .events_calendar {
        width: 180px;
        margin-bottom: 10px;
    }
    .events_calendar_header {
        height: 45px;
        width: 180px;
        background-image: url('templates/tibiacom/images/themeboxes/box_top.png');
        font-family: Verdana;
        font-weight: bold;
        color: #ffd700;
        line-height: 65px;
        text-align: center;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8), 0 0 8px rgba(255, 215, 0, 0.6);
    }
    .events_calendar_bottom {
        height: 30px;
        width: 180px;
        margin-top: -20px;
        background-image: url('templates/tibiacom/images/themeboxes/box_bottom.png');
    }
    .events_calendar_content {
        padding: 8px 10px;
        width: 160px;
        min-height: 300px;
        background-image: url('templates/tibiacom/images/themeboxes/box_bg.png');
        background-color: rgba(10, 0, 0, 0.9);
    }
    .event-item {
        margin-bottom: 12px;
        padding: 8px;
        background: rgba(20, 0, 0, 0.7);
        border: 1px solid rgba(255, 215, 0, 0.3);
        border-radius: 4px;
        position: relative;
    }
    .event-item.active {
        background: rgba(139, 0, 0, 0.8);
        border: 2px solid rgba(255, 215, 0, 0.8);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        animation: eventPulse 2s ease-in-out infinite;
    }
    @keyframes eventPulse {
        0%, 100% { box-shadow: 0 0 10px rgba(255, 215, 0, 0.5); }
        50% { box-shadow: 0 0 20px rgba(255, 215, 0, 0.8); }
    }
    .event-name {
        font-family: Verdana;
        font-size: 11px;
        font-weight: bold;
        color: #ffd700;
        margin-bottom: 4px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
    }
    .event-time {
        font-family: Verdana;
        font-size: 10px;
        color: #d5c3af;
        margin-bottom: 4px;
    }
    .event-status {
        font-family: Verdana;
        font-size: 9px;
        font-weight: bold;
        margin-top: 4px;
    }
    .event-status.active {
        color: #00ff00;
        text-shadow: 0 0 5px rgba(0, 255, 0, 0.8);
    }
    .event-status.inactive {
        color: #888888;
    }
    .event-countdown {
        font-family: 'Courier New', monospace;
        font-size: 10px;
        color: #ffd700;
        font-weight: bold;
        margin-top: 4px;
        text-shadow: 0 0 5px rgba(255, 215, 0, 0.8);
    }
    .event-icon {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 16px;
        height: 16px;
        background: rgba(255, 215, 0, 0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }
    .event-icon.active {
        background: rgba(0, 255, 0, 0.5);
        animation: iconBlink 1s ease-in-out infinite;
    }
    @keyframes iconBlink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    .events_calendar_button {
        height: 30px;
        width: 148px;
        border: 0;
        background: url('templates/tibiacom/images/themeboxes/button.png');
        font-family: Verdana;
        font-weight: 100;
        color: #d5c3af;
        font-size: 11px;
        cursor: pointer;
        margin-top: 8px;
    }
    .events_calendar_button:hover {
        background: url('templates/tibiacom/images/themeboxes/button_over.png');
        color: #ffd700;
    }
</style>

<div class="events_calendar">
    <div class="events_calendar_header">Daily Events</div>
    <div class="events_calendar_content">
        <div id="event-skill" class="event-item">
            <div class="event-icon" id="icon-skill">○</div>
            <div class="event-name">Double Skill</div>
            <div class="event-time">14:00 - 18:00</div>
            <div class="event-status inactive" id="status-skill">Inactive</div>
            <div class="event-countdown" id="countdown-skill">Loading...</div>
        </div>

        <div id="event-exp" class="event-item">
            <div class="event-icon" id="icon-exp">○</div>
            <div class="event-name">Double Experience</div>
            <div class="event-time">20:00 - 22:00</div>
            <div class="event-status inactive" id="status-exp">Inactive</div>
            <div class="event-countdown" id="countdown-exp">Loading...</div>
        </div>

        <div id="event-loot" class="event-item">
            <div class="event-icon" id="icon-loot">○</div>
            <div class="event-name">Double Loot</div>
            <div class="event-time">22:30 - 01:30</div>
            <div class="event-status inactive" id="status-loot">Inactive</div>
            <div class="event-countdown" id="countdown-loot">Loading...</div>
        </div>

        <a href="<?php echo BASE_URL; ?>?subtopic=daily_double_events">
            <button type="button" class="events_calendar_button">View Full Schedule</button>
        </a>
    </div>
    <div class="events_calendar_bottom"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Event definitions
    var events = [
        {
            id: 'skill',
            name: 'Double Skill',
            startHour: 14,
            startMinute: 0,
            endHour: 18,
            endMinute: 0
        },
        {
            id: 'exp',
            name: 'Double Experience',
            startHour: 20,
            startMinute: 0,
            endHour: 22,
            endMinute: 0
        },
        {
            id: 'loot',
            name: 'Double Loot',
            startHour: 22,
            startMinute: 30,
            endHour: 1,
            endMinute: 30
        }
    ];

    function updateEvents() {
        var now = new Date();
        var currentHour = now.getHours();
        var currentMinute = now.getMinutes();
        var currentTime = currentHour * 60 + currentMinute;

        for (var i = 0; i < events.length; i++) {
            var event = events[i];
            var startTime = event.startHour * 60 + event.startMinute;
            var endTime = event.endHour * 60 + event.endMinute;
            
            // Handle events that cross midnight
            if (endTime < startTime) {
                endTime += 24 * 60;
            }

            var eventElement = document.getElementById('event-' + event.id);
            var statusElement = document.getElementById('status-' + event.id);
            var countdownElement = document.getElementById('countdown-' + event.id);
            var iconElement = document.getElementById('icon-' + event.id);

            if (!eventElement || !statusElement || !countdownElement || !iconElement) {
                continue;
            }

            var currentTimeForEvent = currentTime;
            if (event.endHour < event.startHour && currentHour < event.startHour) {
                currentTimeForEvent += 24 * 60;
            }

            var isActive = currentTimeForEvent >= startTime && currentTimeForEvent < endTime;
            
            if (isActive) {
                // Event is active
                eventElement.classList.add('active');
                statusElement.textContent = 'ACTIVE NOW';
                statusElement.classList.remove('inactive');
                statusElement.classList.add('active');
                iconElement.classList.add('active');
                iconElement.textContent = '!';
                
                // Calculate time remaining
                var remainingMinutes = endTime - currentTimeForEvent;
                var hours = Math.floor(remainingMinutes / 60);
                var minutes = remainingMinutes % 60;
                countdownElement.textContent = 'Ends in: ' + hours + 'h ' + minutes + 'm';
            } else {
                // Event is inactive
                eventElement.classList.remove('active');
                statusElement.textContent = 'Inactive';
                statusElement.classList.remove('active');
                statusElement.classList.add('inactive');
                iconElement.classList.remove('active');
                iconElement.textContent = '○';
                
                // Calculate time until start
                var timeUntilStart = startTime - currentTimeForEvent;
                if (timeUntilStart < 0) {
                    timeUntilStart += 24 * 60; // Next day
                }
                
                var hours = Math.floor(timeUntilStart / 60);
                var minutes = timeUntilStart % 60;
                countdownElement.textContent = 'Starts in: ' + hours + 'h ' + minutes + 'm';
            }
        }
    }

    // Update immediately and then every minute
    updateEvents();
    setInterval(updateEvents, 60000); // Update every minute
});
</script>

