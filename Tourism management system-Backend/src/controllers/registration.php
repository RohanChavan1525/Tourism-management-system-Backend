<?php
function handle_register($method) {

    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        return;
    }

    $pdo = getPDO();
    $input = json_decode(file_get_contents("php://input"), true);

    // Basic validation
    if (!isset($input['name'], $input['email'], $input['password'])) {
        http_response_code(422);
        echo json_encode(['error' => 'name, email, password are required']);
        return;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$input['email']]);
    if ($stmt->fetch()) {
        http_response_code(409); // Conflict
        echo json_encode(['error' => 'Email already registered']);
        return;
    }

    // Insert new user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([
        $input['name'],
        $input['email'],
        password_hash($input['password'], PASSWORD_DEFAULT)
    ]);

    http_response_code(201);
    echo json_encode([
        'message' => 'User registered successfully',
        'id' => $pdo->lastInsertId()
    ]);
}
