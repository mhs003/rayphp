#include <raylib.h>

int main(void)
{
    const int WIDTH = 800;
    const int HEIGHT = 600;
    const int BALL_SIZE = 50;
    const float SPEED = 0.045f;

    InitWindow(WIDTH, HEIGHT, "Test Window");

    Vector2 pos = {WIDTH / 2.0f, HEIGHT / 2.0f};
    Vector2 vel = {SPEED, SPEED};

    while (!WindowShouldClose())
    {
        if (pos.x + BALL_SIZE >= WIDTH || pos.x - BALL_SIZE <= 0)
            vel.x *= -1.0f;

        if (pos.y + BALL_SIZE >= HEIGHT || pos.y - BALL_SIZE <= 0)
            vel.y *= -1.0f;

        pos.x += vel.x;
        pos.y += vel.y;

        BeginDrawing();
        ClearBackground(DARKGRAY);
        DrawCircleV(pos, BALL_SIZE, SKYBLUE);
        EndDrawing();
    }

    CloseWindow();
    return 0;
}
