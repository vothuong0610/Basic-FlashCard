<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Users;


class SignupControllerTest extends TestCase
{
     use RefreshDatabase;

    /** @test */
    public function user_can_register_with_valid_information()
    {
        $response = $this->post(route('signup'), [
            'user_name' => 'VoCongThuong',
            'email' => 'thuong@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertRedirect('/signin'); // Kiểm tra redirect
        $this->assertDatabaseHas('users', [
            'email' => 'thuong@example.com',
            'user_name' => 'VoCongThuong',
        ]);
    }

    /** @test */
    public function user_cannot_register_with_existing_email()
    {
        users::factory()->create([
            'user_name' => 'Thuong',
            'email' => 'duplicate@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->post(route('signup'), [
            'user_name' => 'AnotherUser',
            'email' => 'duplicate@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function user_cannot_register_when_password_confirmation_does_not_match()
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
    public function user_cannot_register_with_missing_required_fields()
    {
        $response = $this->post(route('signup'), [
            'user_name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['user_name', 'email', 'password', 'password_confirmation']);
    }

    /** @test */
    public function after_register_success_redirect_to_signin_page_with_message()
    {
        $response = $this->post(route('signup'), [
            'user_name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/signin');
        $response->assertSessionHas('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }
}