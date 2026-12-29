<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\Filmlog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilmlogControllerTest extends TestCase
{
    use RefreshDatabase;

    private function createFilmlogFor(User $user): Filmlog
    {
        $film = Film::create(['title' => 'Inception', 'imdb_id' => 'tt1375666']);

        $filmlog = new Filmlog();
        $filmlog->user_id = $user->id;
        $filmlog->film_id = $film->id;
        $filmlog->status = 'seen';
        $filmlog->save();

        return $filmlog;
    }

    public function test_user_can_delete_own_filmlog()
    {
        $user = User::factory()->create();
        $filmlog = $this->createFilmlogFor($user);

        $response = $this->actingAs($user)->post('/delete-filmlog/'.$filmlog->id);

        $response->assertSessionHas('success_delete', 'Inception');
        $this->assertDatabaseMissing('filmlogs', ['id' => $filmlog->id]);
    }

    public function test_user_cannot_delete_filmlog_of_another_user()
    {
        $filmlog = $this->createFilmlogFor(User::factory()->create());

        $response = $this->actingAs(User::factory()->create())->post('/delete-filmlog/'.$filmlog->id);

        $response->assertForbidden();
        $this->assertDatabaseHas('filmlogs', ['id' => $filmlog->id]);
    }
}
