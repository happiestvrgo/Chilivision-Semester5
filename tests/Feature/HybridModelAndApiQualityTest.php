<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HybridModelAndApiQualityTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_all_three_onnx_models(): void
    {
        Http::fake();
        Cache::forget('fastapi_inference_offline');

        $response = $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('models', 3)
            ->assertJsonStructure([
                'status',
                'framework',
                'database',
                'models',
                'available_models',
                'system_services' => [
                    'laravel',
                    'inference_engine',
                    'gemini_ai',
                    'telegram_bot',
                    'scheduler',
                ],
                'timestamp',
            ]);

        $available = $response->json('available_models');
        $this->assertContains('yolov8n-chili', $available);
        $this->assertContains('yolov8n-chili-finetune', $available);
        $this->assertContains('cnn-5ch-chili', $available);
    }

    public function test_models_endpoint_lists_yolov8n_hybrid_and_cnn_as_available(): void
    {
        $response = $this->getJson('/api/models')
            ->assertOk()
            ->assertJsonCount(3);

        $byId = [];
        foreach ($response->json() as $item) {
            $byId[$item['id']] = $item;
        }

        $this->assertArrayHasKey('yolov8n-chili', $byId);
        $this->assertArrayHasKey('yolov8n-chili-finetune', $byId);
        $this->assertArrayHasKey('cnn-5ch-chili', $byId);

        $this->assertTrue($byId['yolov8n-chili']['available']);
        $this->assertTrue($byId['yolov8n-chili-finetune']['available']);
        $this->assertTrue($byId['cnn-5ch-chili']['available']);
        $this->assertSame('yolov8n_chili_finetune.onnx', $byId['yolov8n-chili-finetune']['filename']);
    }

    public function test_chatbot_can_select_hybrid_model_with_natural_indonesian_phrases(): void
    {
        Http::fake();
        Cache::put('telegram_selected_model', 'cnn-5ch-chili');

        $this->postJson('/api/chatbot/message', [
            'message' => 'pilih hybrid',
            'source' => 'web',
        ])
            ->assertOk()
            ->assertJsonPath('bot_reply.intent', 'model_selected')
            ->assertJsonPath('selected_model_id', 'yolov8n-chili-finetune');

        Cache::put('telegram_selected_model', 'yolov8n-chili');

        $this->postJson('/api/chatbot/message', [
            'message' => 'gunakan gabungan yolov8n dan cnn',
            'source' => 'telegram',
        ])
            ->assertOk()
            ->assertJsonPath('bot_reply.intent', 'model_selected')
            ->assertJsonPath('selected_model_id', 'yolov8n-chili-finetune');
    }

    public function test_dashboard_state_returns_complete_monitoring_contract(): void
    {
        Http::fake();

        $this->getJson('/api/dashboard/state')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'leaf_detection' => ['latest', 'total_saved', 'auto_pesticide_on_disease'],
                'soil_moisture',
                'dht11',
                'esp32_status',
                'system_services',
                'analytics',
                'spray_history' => [
                    'last_water_spray',
                    'last_pesticide_spray',
                    'pesticide_schedule_2_days',
                    'recent_sprays',
                ],
                'chatbot_messages',
                'selected_model_id',
                'auto_water_threshold',
                'server_time',
            ]);
    }

    public function test_manual_spray_rejects_invalid_spray_type_with_422(): void
    {
        $this->postJson('/api/spray/manual', [
            'type' => 'pupuk_cair',
            'triggered_by' => 'web',
            'duration_seconds' => 5,
        ])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error');
    }

    public function test_leaf_image_upload_without_file_returns_422(): void
    {
        $this->postJson('/api/leaf-image', [])
            ->assertUnprocessable();
    }

    public function test_dht22_endpoint_alias_stores_and_reads_latest_telemetry(): void
    {
        Http::fake();

        $this->postJson('/api/sensor/dht22', [
            'temperature' => 29.4,
            'humidity' => 68.5,
            'source' => 'esp32',
        ])
            ->assertCreated()
            ->assertJsonPath('status', 'success');

        $this->getJson('/api/sensor/dht22')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('latest.temperature', 29.4)
            ->assertJsonPath('latest.humidity', 68.5);
    }

    public function test_csv_report_export_supports_dht22_alias_and_rejects_unknown_type(): void
    {
        $this->get('/api/reports/export/dht22')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->getJson('/api/reports/export/tidak_dikenal')
            ->assertNotFound()
            ->assertJsonPath('status', 'error');
    }
}
