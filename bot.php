<?php
// ----------------------------
// CONFIGURATION
// ----------------------------
$botToken = "8298868783:AAGlGPOL819As8MtB-3x1KRlRh3wLYTa_gc"; 
$chatId = "-1003783324454";   
$bountyUrl = "https://superteam.fun/earn/s/superteamnetherlands";
$lastPostedFile = "last_bounty.txt"; // to track last posted bounty

// ----------------------------
// 1. Fetch the page
// ----------------------------
$html = file_get_contents($bountyUrl);
if (!$html) {
    die("Could not fetch the page!");
}

// ----------------------------
// 2. Parse the latest bounty
// ----------------------------
$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML($html);
libxml_clear_errors();

$xpath = new DOMXPath($dom);
$bounties = $xpath->query("//div[contains(@class,'bounty-card')]");

if ($bounties->length == 0) {
    die("No bounties found!");
}

$latest = $bounties->item(0);
$title = $xpath->query(".//h3", $latest)->item(0)->nodeValue;
$reward = $xpath->query(".//span[contains(@class,'reward')]", $latest)->item(0)->nodeValue;
$deadline = $xpath->query(".//span[contains(@class,'deadline')]", $latest)->item(0)->nodeValue;
$link = $xpath->query(".//a[contains(@class,'view-listing')]", $latest)->item(0)->getAttribute("href");

// ----------------------------
// 3. Check if already posted
// ----------------------------
$lastPosted = file_exists($lastPostedFile) ? file_get_contents($lastPostedFile) : "";

if ($lastPosted) {
    echo "Last posted bounty link: " . $lastPosted . "\n"; // show last posted
}

if ($link == $lastPosted) {
    die("Bounty already posted.");
}

// ----------------------------
// 4. Send to Telegram
// ----------------------------
$message = "⚡️ New Bounty!\n\n";
$message .= "$title\n";
$message .= "Reward: $reward\n";
$message .= "Deadline: $deadline\n";
$message .= "View listing → $link";

$send = file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($message));

if ($send) {
    file_put_contents($lastPostedFile, $link);
    echo "Bounty sent successfully!";
} else {
    echo "Failed to send bounty.";
}

?>