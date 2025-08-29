<?php
$username = "Tugade Mark";
$lastLoginDaysAgo = 0;
$role = "premium";
$isActive = true;
$premium = true;
$notificationPreference = "email";

echo "<pre>";

echo "Welcome, $username!\n";
echo ($lastLoginDaysAgo <= 1) ? "You logged in recently.\n\n" : "It's been a while since your last login.\n\n";

if (!$isActive) {
    echo "❌ Account inactive. Please contact support.\n\n";
} elseif ($role === "administrator") {
    echo "✅ Full administrator access granted.\n\n";
} elseif ($role === "moderator") {
    echo "✅ Access to Forum Moderation Tools.\n";
    if ($premium) echo "⭐ Premium moderation features unlocked!\n\n";
} elseif ($role === "member" || $role === "premium") {
    echo "✅ Access to Forum Posts and Profile Editor.\n";
    if ($premium) echo "⭐ Premium content library unlocked!\n\n";
} else {
    echo "❌ Limited access. Guest mode enabled.\n\n";
}

switch ($notificationPreference) {
    case "email":
        echo "✉️ Email notifications are enabled.\n";
        break;
    case "sms":
        echo "📱 SMS notifications are enabled.\n";
        break;
    case "both":
        echo "📬 Email and SMS notifications are enabled.\n";
        break;
    case "none":
        echo "🔕 Notifications are disabled.\n";
        break;
    default:
        echo "⚠️ Unknown notification setting.\n";
}

echo "</pre>";
?>