<?php
$BOT_TOKEN = "YOUR_TELEGRAM_BOT_TOKEN";
$API_URL = "https://api.telegram.org/bot$BOT_TOKEN/";

$content = file_get_contents("php://input");
$update = json_decode($content, true);

$chat_id = $update["message"]["chat"]["id"];
$text = $update["message"]["text"];

if ($text == "/start") {
    $reply = "🙏 Welcome to SARAS Mela 2025 Bot
कृपया विकल्प चुनें:
1. SHG Registration
2. Buyer Registration
3. Seller Registration
4. Gulak 2.0
5. Stall / Packaging Info
6. Accommodation Info";
}
elseif ($text == "1") {
    $reply = "SHG Registration: कृपया नाम, ब्लॉक, उत्पाद और ठहरने की आवश्यकता भेजें।";
}
elseif ($text == "2") {
    $reply = "Buyer Registration: कृपया नाम, संस्था और रुचि उत्पाद बताएं।";
}
elseif ($text == "3") {
    $reply = "Seller Registration: कृपया Stall Block, उत्पाद और पैकेजिंग स्थिति लिखें।";
}
else {
    $reply = "आपका संदेश दर्ज किया गया: $text";
}

// Send reply
file_get_contents($API_URL."sendMessage?chat_id=".$chat_id."&text=".urlencode($reply));
