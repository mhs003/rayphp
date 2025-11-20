<?php

use FFI\CData;

class Raylib
{
    private static $raylib_lib = 'libraylib.so.550';
    public $ffi;

    public function __construct()
    {
        $this->ffi = FFI::cdef("
            typedef struct Color {
                unsigned char r;
                unsigned char g;
                unsigned char b;
                unsigned char a;
            } Color;
            typedef struct Vector2 {
                float x;
                float y;
            } Vector2;
            
            void InitWindow(int width, int height, const char *title);
            bool WindowShouldClose(void);
            void BeginDrawing(void);
            void EndDrawing(void);
            void ClearBackground(Color color);
            void DrawText(const char *text, int posX, int posY, int fontSize, Color color);
            void DrawCircleV(Vector2 center, float radius, Color color);
            void CloseWindow(void);
        ", self::$raylib_lib);
    }

    public function Color(int $r, int $g, int $b, int $a = 255): CData
    {
        $color = $this->ffi->new('Color');
        $color->r = $r;
        $color->g = $g;
        $color->b = $b;
        $color->a = $a;
        return $color;
    }

    public function Colors()
    {
        return (object) [
            'LIGHTGRAY' => $this->Color(200, 200, 200, 255),
            'GRAY' => $this->Color(130, 130, 130, 255),
            'DARKGRAY' => $this->Color(80, 80, 80, 255),
            'YELLOW' => $this->Color(253, 249, 0, 255),
            'GOLD' => $this->Color(255, 203, 0, 255),
            'ORANGE' => $this->Color(255, 161, 0, 255),
            'PINK' => $this->Color(255, 109, 194, 255),
            'RED' => $this->Color(230, 41, 55, 255),
            'MAROON' => $this->Color(190, 33, 55, 255),
            'GREEN' => $this->Color(0, 228, 48, 255),
            'LIME' => $this->Color(0, 158, 47, 255),
            'DARKGREEN' => $this->Color(0, 117, 44, 255),
            'SKYBLUE' => $this->Color(102, 191, 255, 255),
            'BLUE' => $this->Color(0, 121, 241, 255),
            'DARKBLUE' => $this->Color(0, 82, 172, 255),
            'PURPLE' => $this->Color(200, 122, 255, 255),
            'VIOLET' => $this->Color(135, 60, 190, 255),
            'DARKPURPLE' => $this->Color(112, 31, 126, 255),
            'BEIGE' => $this->Color(211, 176, 131, 255),
            'BROWN' => $this->Color(127, 106, 79, 255),
            'DARKBROWN' => $this->Color(76, 63, 47, 255),
            'WHITE' => $this->Color(255, 255, 255, 255),
            'BLACK' => $this->Color(0, 0, 0, 255),
            'BLANK' => $this->Color(0, 0, 0, 0),
            'MAGENTA' => $this->Color(255, 0, 255, 255),
            'RAYWHITE' => $this->Color(245, 245, 245, 255),
        ];
    }

    public function Vector2(float $x, float $y): CData
    {
        $vector2 = $this->ffi->new('Vector2');
        $vector2->x = $x;
        $vector2->y = $y;
        return $vector2;
    }

    public function InitWindow(int $width, int $height, string $title): void
    {
        $this->ffi->InitWindow($width, $height, $title);
    }

    public function WindowShouldClose(): bool
    {
        return $this->ffi->WindowShouldClose();
    }

    public function BeginDrawing(): void
    {
        $this->ffi->BeginDrawing();
    }

    public function EndDrawing(): void
    {
        $this->ffi->EndDrawing();
    }

    public function CloseWindow(): void
    {
        $this->ffi->CloseWindow();
    }

    public function ClearBackground(CData $color)
    {
        $this->ffi->ClearBackground($color);
    }

    public function DrawCircleV(CData $center, float $radius, CData $color)
    {
        $this->ffi->DrawCircleV($center, $radius, $color);
    }

    public function DrawText(string $text, int $posX, int $posY, int $fontSize, CData $color)
    {
        $this->ffi->DrawText($text, $posX, $posY, $fontSize, $color);
    }
}
