<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_question = strtolower(trim($_POST['question'] ?? ''));
    $response = "🤖 I'm not sure I understand. Could you rephrase or ask something else?";

    // Greeting
    if (preg_match('/\b(hello|hi|hey)\b/', $user_question)) {
        $response = "👋 Hello! I'm Finder's help bot. How can I assist you today?";
    }

    // Gratitude
    elseif (preg_match('/\b(thank you|thanks|thx)\b/', $user_question)) {
        $response = "😊 You're welcome! If you need more help, just ask!";
    }

    // Asking for help
    elseif (preg_match('/\b(help|support|how can i|contact)\b/', $user_question)) {
        $response = "💡 I’m here to help! You can also contact us at support@finderapp.com.";
    }

    // Lost item report
    elseif (strpos($user_question, 'lost') !== false && strpos($user_question, 'report') !== false) {
        $response = "📝 To report a lost item, go to the 'Lost' page and fill out the form with the item's name, description, lost date, and location.";
    }

    // Found item report
    elseif (strpos($user_question, 'found') !== false && strpos($user_question, 'report') !== false) {
        $response = "📸 To report a found item, visit the 'Found' page. Upload a clear photo and describe the item in detail.";
    }

    // Matching / Status
    elseif (strpos($user_question, 'match') !== false || strpos($user_question, 'status') !== false) {
        $response = "🔍 Check your matches in the 'Status' page. We use AI to match lost and found items.";
    }

    // Image / Upload questions
    elseif (strpos($user_question, 'image') !== false || strpos($user_question, 'upload') !== false) {
        $response = "🖼️ Found items require an image (JPG/PNG). For lost items, images are optional but helpful.";
    }

    // Login problems
    elseif (strpos($user_question, 'login') !== false || strpos($user_question, 'signin') !== false) {
        $response = "🔐 Trouble logging in? Double-check your email and password. Or click 'Forgot Password' to reset.";
    }

    // Registration
    elseif (strpos($user_question, 'signup') !== false || strpos($user_question, 'register') !== false) {
        $response = "🆕 To create an account, click 'Sign Up' at the top and fill out the required info.";
    }

    // Password reset
    elseif (strpos($user_question, 'password') !== false || strpos($user_question, 'reset') !== false) {
        $response = "🔄 Reset your password by clicking 'Forgot Password' on the login page. Follow the instructions sent to your email.";
    }

    // Profile update
    elseif (strpos($user_question, 'profile') !== false || strpos($user_question, 'update') !== false) {
        $response = "👤 You can update your profile by clicking your name (top right) and selecting 'Edit Profile'.";
    }

    // My Items
    elseif (strpos($user_question, 'my items') !== false || strpos($user_question, 'my submissions') !== false) {
        $response = "📦 You can view and manage your submitted items in the 'My Items' section after logging in.";
    }

    echo json_encode(['response' => $response]);
    exit;
}

echo json_encode(['response' => "Invalid request."]);
