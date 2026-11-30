<?php

namespace Tests\Feature;

use App\Models\BnContent;
use App\Models\User;
use App\Services\ContentHistoryService;
use App\Services\ManagePositionService;
use App\Services\TagOperationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DeskPublishingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('bn_categories', function (Blueprint $table) { $table->id(); });
        Schema::create('writers', function (Blueprint $table) { $table->id(); });
        Schema::create('bn_contents', function (Blueprint $table) {
            $table->id();
            foreach (['category_id', 'secondary_category_ids', 'category_home_position', 'category_inner_position', 'sub_category_id', 'special_category_id', 'special_category_position', 'district_id', 'upazila_id', 'sub_heading', 'heading', 'writer_id', 'writers', 'initial', 'meta_title', 'meta_keywords', 'meta_description', 'content_brief', 'content_details', 'bg_image_caption', 'sound_path', 'video_path', 'show_content', 'show_in_scroll', 'show_in_latest', 'show_in_mobile', 'e_paper_date', 'ip_address', 'created_by', 'updated_by', 'tag_ids', 'bg_image_path', 'editable', 'editing_by', 'editing_by_id', 'editing_started_at'] as $column) {
                $table->text($column)->nullable();
            }
            $table->timestamps();
            $table->softDeletes();
        });
        DB::table('bn_categories')->insert(['id' => 1]);
        DB::table('writers')->insert(['id' => 1]);
        $this->mock(ContentHistoryService::class)->shouldIgnoreMissing();
        $this->mock(ManagePositionService::class)->shouldIgnoreMissing();
        $this->mock(TagOperationService::class)->shouldIgnoreMissing();
    }

    public function test_desk_can_publish_create_edit_and_toggle_without_approval(): void
    {
        $user = new User(['name' => 'Desk', 'role_id' => 2, 'status' => 1]);
        $user->id = 2;
        $this->actingAs($user);
        $data = ['category_id' => 1, 'writer_id' => 1, 'heading' => 'Original', 'content_details' => '<p>News</p>', 'show_content' => 1, 'show_in_scroll' => 1, 'show_in_latest' => 1, 'show_in_mobile' => 1];

        $this->post(route('bn-content.store'), $data)->assertRedirect(route('bn-content.index'));
        $content = BnContent::firstOrFail();
        $this->assertEquals(1, $content->show_content);

        $this->put(route('bn-content.update', $content), array_merge($data, ['heading' => 'Edited']))->assertRedirect();
        $this->assertSame('Edited', $content->fresh()->heading);
        $this->assertEquals(1, $content->fresh()->show_content);

        $this->post(route('bn-content.toggle-status', $content->id))->assertOk()->assertJsonPath('show_content', 2);
        $this->put(route('bn-content.update', $content), array_merge($data, ['heading' => 'Republished']))->assertRedirect();
        $this->assertEquals(1, $content->fresh()->show_content);
        $this->post(route('bn-content.toggle-status', $content->id))->assertOk()->assertJsonPath('show_content', 2);
        $this->post(route('bn-content.toggle-status', $content->id))->assertOk()->assertJsonPath('show_content', 1);
    }

    public function test_reporter_cannot_publish_or_toggle_status(): void
    {
        $user = new User(['name' => 'Reporter', 'role_id' => 4, 'status' => 1]);
        $user->id = 4;
        $this->actingAs($user);
        $data = ['category_id' => 1, 'writer_id' => 1, 'heading' => 'Reporter news', 'content_details' => '<p>News</p>', 'show_content' => 1, 'show_in_scroll' => 1, 'show_in_latest' => 1, 'show_in_mobile' => 1];

        $this->post(route('bn-content.store'), $data)->assertRedirect(route('bn-content.index'));
        $content = BnContent::firstOrFail();
        $this->assertEquals(2, $content->show_content);
        $this->put(route('bn-content.update', $content), $data)->assertRedirect();
        $this->assertEquals(2, $content->fresh()->show_content);
        $this->post(route('bn-content.toggle-status', $content->id))->assertRedirect(route('adminDashboard'));
        $this->assertEquals(2, $content->fresh()->show_content);
    }
}
