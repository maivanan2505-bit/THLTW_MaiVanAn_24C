<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordChangeOtp;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_registration_profile_and_logout(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'full_name' => 'Nguyen An',
            'email' => 'an@example.com',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertCreated()->assertJsonMissingPath('member.password');

        $token = $response->json('token');
        $this->withToken($token)->getJson('/api/auth/me')->assertOk();
        $this->withToken($token)->patchJson('/api/auth/me', ['phone' => '0123456789'])
            ->assertOk()->assertJsonPath('data.phone', '0123456789');
        $this->withToken($token)->getJson('/api/admin/categories')->assertForbidden();
        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
        $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_admin_access_and_registration_permissions(): void
    {
        $admin = Admin::create(['username' => 'admin', 'full_name' => 'Admin', 'password' => '123456', 'role' => 'admin', 'status' => 1]);
        $editor = Admin::create(['username' => 'editor', 'full_name' => 'Editor', 'password' => '123456', 'role' => 'editor', 'status' => 1]);
        $token = $this->postJson('/api/admin/login', ['username' => 'admin', 'password' => '123456'])
            ->assertOk()->json('token');
        $this->withToken($token)->getJson('/api/admin/categories')->assertOk();
        $this->withToken($token)->postJson('/api/admin/register', [
            'username' => 'sale', 'full_name' => 'Sale', 'role' => 'sale',
            'password' => '123456', 'password_confirmation' => '123456',
        ])->assertCreated();
        $editorToken = $editor->createToken('test')->plainTextToken;
        $this->withToken($editorToken)->postJson('/api/admin/register', [])->assertForbidden();
        $admin->update(['status' => 0]);
        $this->withToken($token)->getJson('/api/admin/me')->assertForbidden();
    }

    public function test_password_change_requires_otp_and_revokes_tokens(): void
    {
        Mail::fake();
        $member = Member::create(['full_name' => 'An', 'email' => 'an@example.com', 'password' => '123456', 'status' => 1]);
        $token = $member->createToken('test')->plainTextToken;
        $this->withToken($token)->postJson('/api/auth/password/otp', ['current_password' => 'wrong'])->assertUnprocessable();
        $this->withToken($token)->postJson('/api/auth/password/otp', ['current_password' => '123456'])->assertOk();
        $otp = null;
        Mail::assertSent(PasswordChangeOtp::class, function ($mail) use (&$otp, $member) {
            $otp = $mail->otp;
            return $mail->hasTo($member->email);
        });
        $this->withToken($token)->putJson('/api/auth/password', [
            'otp' => $otp, 'password' => 'newpass123', 'password_confirmation' => 'newpass123',
        ])->assertOk();
        $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
        $this->postJson('/api/auth/login', ['email' => $member->email, 'password' => 'newpass123'])->assertOk();
    }
}