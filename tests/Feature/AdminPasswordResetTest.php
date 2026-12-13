<?php

namespace Tests\Feature;

use App\Mail\PlainMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\Support\MakesStaff;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use MakesStaff, RefreshDatabase;

    private const SENT = 'If that account can be reset by email, we have sent a link to its address.';

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'smtp', 'td.site_url' => 'https://example.test']);
        Mail::fake();
    }

    /** Ask for a link and return the path and query of the one that was emailed. */
    private function link(string $login): string
    {
        $this->post('/staff/forgot', ['username' => $login]);
        $body = Mail::sent(PlainMessage::class)->last()->body;
        $this->assertMatchesRegularExpression('#https://example\.test/staff/reset/\S+#', $body);
        preg_match('#https://example\.test(/staff/reset/\S+)#', $body, $m);

        return $m[1];
    }

    private function token(string $path): string
    {
        return basename(parse_url($path, PHP_URL_PATH));
    }

    private function choose(string $token, string $password = 'a-new-long-password', string $email = 'boss@gmail.com')
    {
        return $this->post('/staff/reset', ['token' => $token, 'email' => $email, 'password' => $password, 'confirm' => $password]);
    }

    public function test_an_admin_gets_a_link_and_sets_a_new_password(): void
    {
        $user = $this->admin(['username' => 'boss', 'email' => 'boss@gmail.com', 'must_change_password' => true]);
        DB::table('sessions')->insert(['id' => 'old', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);

        $path = $this->link('Boss');
        Mail::assertSent(PlainMessage::class, fn ($m) => $m->hasTo('boss@gmail.com'));
        $this->get($path)->assertOk()->assertSee('Choose a new password');
        $this->choose($this->token($path))->assertRedirect('/staff/login');

        $user->refresh();
        $this->assertTrue(Hash::check('a-new-long-password', $user->password));
        $this->assertFalse($user->must_change_password);
        $this->assertDatabaseMissing('sessions', ['id' => 'old']);
    }

    public function test_a_link_works_once(): void
    {
        $this->admin(['username' => 'boss', 'email' => 'boss@gmail.com']);
        $token = $this->token($this->link('boss@gmail.com'));
        $this->choose($token)->assertRedirect('/staff/login');
        $this->choose($token, 'another-long-password')->assertDontSee('staff/login');
        $this->assertFalse(Hash::check('another-long-password', \App\Models\User::first()->password));
    }

    public function test_a_link_expires_after_an_hour(): void
    {
        $user = $this->admin(['username' => 'boss', 'email' => 'boss@gmail.com']);
        $token = $this->token($this->link('boss'));
        $this->travel(61)->minutes();
        $this->choose($token);
        $this->assertTrue(Hash::check('a-long-password-1', $user->refresh()->password));
    }

    public function test_a_weak_password_is_refused_and_the_link_still_works(): void
    {
        $this->admin(['username' => 'boss', 'email' => 'boss@gmail.com']);
        $token = $this->token($this->link('boss'));
        $this->post('/staff/reset', ['token' => $token, 'email' => 'boss@gmail.com', 'password' => 'short', 'confirm' => 'short'], ['X-Enhance' => '1'])
            ->assertSee('Use at least 10 characters.');
        $this->choose($token)->assertRedirect('/staff/login');
    }

    public function test_nobody_else_is_sent_anything_and_the_answer_is_the_same(): void
    {
        $this->staff(['username' => 'pema', 'email' => 'pema@gmail.com']);       // not an admin
        $this->admin(['username' => 'off', 'email' => 'off@gmail.com', 'active' => false]);
        $this->admin(['username' => 'noemail']);                                  // placeholder address only
        foreach (['pema', 'off', 'noemail', 'nobody', 'x@gmail.com'] as $login) {
            $this->post('/staff/forgot', ['username' => $login], ['X-Enhance' => '1'])->assertOk()->assertSee(self::SENT);
        }
        Mail::assertNothingSent();
    }

    public function test_asking_twice_in_a_minute_sends_one_email(): void
    {
        $this->admin(['username' => 'boss', 'email' => 'boss@gmail.com']);
        $this->post('/staff/forgot', ['username' => 'boss']);
        $this->post('/staff/forgot', ['username' => 'boss']);
        Mail::assertSent(PlainMessage::class, 1);
    }

    public function test_both_sign_in_pages_link_to_it(): void
    {
        $this->get('/staff/login')->assertSee('href="/staff/forgot"', false);
        $this->get('/admin/login')->assertSee('href="/staff/forgot"', false);
    }

    public function test_an_admin_saves_a_reset_email_with_their_password(): void
    {
        $user = $this->admin(['username' => 'boss']);
        $this->actingAs($user)->get('/staff/password')->assertSee('Email for password reset');

        $this->post('/staff/recovery-email', ['email' => 'Boss@Gmail.com', 'current' => 'wrong'], ['X-Enhance' => '1'])->assertSee('not your current password');
        $this->assertStringEndsWith('.invalid', $user->refresh()->email);

        $this->post('/staff/recovery-email', ['email' => 'Boss@Gmail.com', 'current' => 'a-long-password-1'], ['X-Enhance' => '1'])->assertSee('Saved');
        $this->assertSame('boss@gmail.com', $user->refresh()->email);
    }

    public function test_ordinary_staff_have_no_reset_email(): void
    {
        $this->actingAs($this->staff())->get('/staff/password')->assertDontSee('Email for password reset');
        $this->post('/staff/recovery-email', ['email' => 'a@gmail.com', 'current' => 'a-long-password-1'])->assertForbidden();
    }

    public function test_the_first_admin_can_be_created_with_an_email(): void
    {
        $this->artisan('staff:create', ['username' => 'boss', 'name' => 'Boss', '--admin' => true, '--email' => 'Boss@Gmail.com', '--password' => 'a-long-password-1'])->assertSuccessful();
        $this->assertDatabaseHas('users', ['username' => 'boss', 'email' => 'boss@gmail.com']);
    }
}
