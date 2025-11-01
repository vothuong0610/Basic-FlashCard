<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SignupTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_signup_with_valid_data()
    {
        $response = $this->post(route('signup'), [
            'user_name' => 'VoCongThuong',
            'email' => 'thuong@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        // Kiểm tra redirect (thường về trang chủ hoặc trang đăng nhập)
        $response->assertStatus(302);

        // Kiểm tra dữ liệu có trong DB
        $this->assertDatabaseHas('users', [
            'email' => 'thuong@example.com',
            'name'  => 'VoCongThuong'
        ]);
    }

    /** @test */
    public function signup_fails_when_email_is_already_taken()
    {
        User::factory()->create(['email' => 'duplicate@example.com']);

        $response = $this->post(route('signup'), [
            'user_name' => 'Thuong2',
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function signup_fails_when_password_confirmation_does_not_match()
    {
        $response = $this->post(route('signup'), [
            'user_name' => 'VoThuong',
            'email' => 'vo@example.com',
            'password' => '12345678',
            'password_confirmation' => '87654321',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function signup_fails_when_required_fields_missing()
    {
        $response = $this->post(route('signup'), [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    /** @test */
    public function after_successful_signup_user_is_redirected_correctly()
    {
        $response = $this->post(route('signup'), [
            'user_name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Kiểm tra redirect (VD: về trang chủ)
        $response->assertRedirect('/');
    }
}