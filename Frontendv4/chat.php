<?php
// ... [Keep Section 1, 3, and 4 exactly the same] ...

// 2. CONFIGURATION - UPDATED
// -------------------------
$workerUrl = 'https://yellow-wind-026c.calvingdlee.workers.dev/'; 

// 5. PREPARE REQUEST FOR CLOUDFLARE
// -------------------------
$postData = [
    "message" => $userMessage,
    "system_prompt" => $systemContext // From your Section 4 logic
];

// 6. SEND REQUEST TO CLOUDFLARE
// -------------------------
$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => json_encode($postData),
        'ignore_errors' => true 
    ]
];

$context  = stream_context_create($options);
$response = file_get_contents($workerUrl, false, $context);

// 7. HANDLE RESPONSE
// -------------------------
$data = json_decode($response, true);

// Groq returns an OpenAI-style JSON. We re-format it 
// so your frontend (HTML/JS) doesn't break!
if (isset($data['choices'][0]['message']['content'])) {
    $botText = $data['choices'][0]['message']['content'];
    
    echo json_encode([
        'candidates' => [
            [
                'content' => [
                    'parts' => [['text' => $botText]]
                ]
            ]
        ]
    ]);
} else {
    // If something went wrong, echo the raw error for debugging
    header('HTTP/1.1 500 Internal Server Error');
    echo $response;
}
?>