<?php

namespace Tests\Feature;

use App\Models\PublicUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    public function test_admin_dashboard_requires_admin_authentication(): void
    {
        $response = $this->get('/admin-dashboard');

        $response->assertRedirect('/adminlogin');
    }

    public function test_user_dashboard_requires_public_user_authentication(): void
    {
        $response = $this->get('/userdashboard');

        $response->assertRedirect('/login');
    }

    public function test_destructive_admin_endpoints_reject_get_requests(): void
    {
        foreach ([
            '/deleteBooks/1',
            '/deleteAuthor/1',
            '/deleteUserRole/1',
            '/deleteUserDistrict/1',
            '/deleteServicesData/1',
        ] as $uri) {
            $this->get($uri)->assertStatus(405);
        }
    }

    public function test_public_user_is_a_real_authentication_model_and_can_reset_passwords(): void
    {
        $user = new PublicUser();

        $this->assertInstanceOf(Authenticatable::class, $user);
        $this->assertInstanceOf(CanResetPassword::class, $user);
    }

    public function test_password_reset_page_is_publicly_reachable(): void
    {
        $this->get('/forgetpassword')->assertOk();
    }
}
