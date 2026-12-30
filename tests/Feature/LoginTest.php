<?php

namespace Tests\Feature;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kneu\Petition\User;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.kneu' => [
            'client_id' => 'test-client',
            'client_secret' => 'test-secret',
            'redirect' => 'http://localhost/login/complete',
        ]]);
    }

    public function test_login_redirects_to_kneu(): void
    {
        $response = $this->get('/login');

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith('https://auth.kneu.edu.ua/oauth?', $location);
        $this->assertStringContainsString('client_id=test-client', $location);
        $this->assertStringContainsString('redirect_uri=' . urlencode('http://localhost/login/complete'), $location);
    }

    public function test_login_redirect_uri_has_no_double_slashes(): void
    {
        config(['services.kneu.redirect' => 'http://localhost//login/complete']);

        $location = $this->get('/login')->headers->get('Location');

        $this->assertStringContainsString('redirect_uri=' . urlencode('http://localhost/login/complete'), $location);
    }

    public function test_login_redirect_uri_defaults_to_route(): void
    {
        config(['services.kneu.redirect' => null]);

        $location = $this->get('/login')->headers->get('Location');

        $this->assertStringContainsString('redirect_uri=' . urlencode(route('login.complete')), $location);
    }

    public function test_login_complete_creates_and_authenticates_user(): void
    {
        $raw = [
            'id' => 123,
            'email' => 'student@kneu.edu.ua',
            'first_name' => 'Тарас',
            'middle_name' => 'Григорович',
            'last_name' => 'Шевченко',
            'type' => 'student',
            'student_id' => 456,
            'name' => 'Шевченко Тарас Григорович',
        ];

        // відповіді auth.kneu.edu.ua: спершу токен, потім профіль
        $sent = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], json_encode(['access_token' => 'the-token', 'token_type' => 'Bearer', 'expires_in' => 3600, 'user_id' => 123])),
            new Response(200, [], json_encode($raw)),
        ]));
        $stack->push(Middleware::history($sent));
        config([
            'services.kneu.guzzle' => ['handler' => $stack],
            'services.kneu.redirect' => 'http://localhost//login/complete',
        ]);

        parse_str(parse_url($this->get('/login')->headers->get('Location'), PHP_URL_QUERY), $query);
        // провайдер пам'ятає запит, для якого його створено
        Socialite::forgetDrivers();

        $this->get('/login/complete?' . http_build_query(['code' => 'the-code', 'state' => $query['state']]))
            ->assertRedirect('/')
            ->assertSessionHas('userName', 'Тарас Шевченко');

        parse_str((string) $sent[0]['request']->getBody(), $form);
        $this->assertSame('the-code', $form['code']);
        $this->assertSame($query['redirect_uri'], $form['redirect_uri']);
        $this->assertSame(
            $query['code_challenge'],
            rtrim(strtr(base64_encode(hash('sha256', $form['code_verifier'], true)), '+/', '-_'), '=')
        );
        $this->assertSame('Bearer the-token', $sent[1]['request']->getHeaderLine('Authorization'));

        $user = User::findOrFail(123);
        $this->assertSame('Шевченко', $user->last_name);
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_redirects_to_kneu(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post('/logout');

        $this->assertGuest();
        $this->assertStringStartsWith(
            'https://auth.kneu.edu.ua/oauth/logout?client_id=test-client',
            $response->headers->get('Location')
        );
    }
}
