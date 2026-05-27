<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Lead;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function contact_page_loads_successfully()
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('How can we help you?');
    }

    /** @test */
    public function contact_form_submission_saves_lead()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'contact' => '9876543210',
            'grade' => 'Class 10',
            'message' => 'This is a test message.',
            'formname' => 'ContactPage',
            'form_type' => 'FullPage',
            'inquiryType' => 'General Inquiry'
        ];

        $response = $this->postJson('/submit-lead', $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('leads', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'contact' => '9876543210',
            'grade' => 'Class 10',
            'message' => 'This is a test message.',
            'formname' => 'ContactPage'
        ]);
    }
}
