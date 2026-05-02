<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$question = $data['question'] ?? '';

if (empty($question)) {
    echo json_encode(['response' => 'Nenhuma pergunta enviada.']);
    exit;
}

$ollamaUrl = 'http://localhost:11434/api/generate';

$payload = [
    'model' => 'gemma3:4b',
    'prompt' => $question
];

$ch = curl_init($ollamaUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);

if ($result === false) {
    echo json_encode(['response' => 'Erro ao chamar o servidor de IA.']);
    exit;
}

curl_close($ch);

$lines = explode("\n", $result);
$fullResponse = '';

foreach ($lines as $line) {
    $data = json_decode($line, true);
    if ($data && isset($data['response'])) {
        $fullResponse .= $data['response'];
    }
}

echo json_encode(['response' => $fullResponse]);
?>
