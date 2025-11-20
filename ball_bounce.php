<?php

require_once 'raylib.php';

$raylib = new Raylib();

const WIDTH = 800;
const HEIGHT = 600;
const BALL_SIZE = 50;
const SPEED = 0.045;

$raylib->InitWindow(WIDTH, HEIGHT, "Hello World");

$pos = $raylib->Vector2(WIDTH / 2, HEIGHT / 2);
$vel = $raylib->Vector2(SPEED, SPEED);

while (!$raylib->WindowShouldClose()) {

    if ($pos->x + BALL_SIZE >= WIDTH || $pos->x - BALL_SIZE <= 0) {
        $vel->x *= -1;
    }

    if ($pos->y + BALL_SIZE >= HEIGHT || $pos->y - BALL_SIZE <= 0) {
        $vel->y *= -1;
    }

    $pos->x += $vel->x;
    $pos->y += $vel->y;

    $raylib->BeginDrawing();
    $raylib->ClearBackground($raylib->Color(40, 40, 40));
    $raylib->DrawText("Hello Raylib", 20, 20, 30, $raylib->Color(255, 255, 255));
    $raylib->DrawText("From PHP", 20, 60, 20, $raylib->Color(195, 195, 195));
    $raylib->DrawCircleV($pos, BALL_SIZE, $raylib->Colors()->SKYBLUE);
    $raylib->EndDrawing();
}

$raylib->CloseWindow();
