<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\FloorPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndoorPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat kampus untuk kebutuhan test.
     */
    private function makeCampus(string $slug, string $name): Campus
    {
        return Campus::create([
            'slug' => $slug,
            'name' => $name,
        ]);
    }

    /**
     * Buat gedung untuk kebutuhan test.
     */
    private function makeBuilding(Campus $campus, string $slug, string $name): Building
    {
        return Building::create([
            'campus_id' => $campus->id,
            'slug' => $slug,
            'name' => $name,
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);
    }

    /**
     * Buat denah lantai untuk kebutuhan test.
     */
    private function makeFloor(
        Building $building,
        int $number,
        ?string $name = null,
        ?string $imagePath = null
    ): FloorPlan {
        return FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => $number,
            'name' => $name ?? "Lantai {$number}",
            'image_path' => $imagePath ?? "images/floors/{$building->slug}-{$number}.png",
        ]);
    }

    public function test_indoor_route_is_accessible_and_returns_expected_payload(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonStructure([
            'campuses',
            'selected_campus' => ['id', 'slug', 'name'],
            'buildings',
            'selected_id',
            'selected_building',
            'building_state',
            'selected_floor',
        ]);
        $response->assertJsonPath('selected_campus.slug', 'kampus-a');
        $response->assertJsonPath('building_state', 'no_selection');
    }

    public function test_all_campuses_are_returned_sorted_by_name(): void
    {
        $this->makeCampus('kampus-b', 'Kampus B');
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');

        $building = $this->makeBuilding($campusA, 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonCount(2, 'campuses');
        $response->assertJsonPath('campuses.0.slug', 'kampus-a');
        $response->assertJsonPath('campuses.1.slug', 'kampus-b');
        $response->assertJsonPath('selected_campus.slug', 'kampus-a');
    }

    public function test_buildings_are_sorted_by_name(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');

        $zeta = $this->makeBuilding($campus, 'gedung-zeta', 'Zeta');
        $alpha = $this->makeBuilding($campus, 'gedung-alpha', 'Alpha');

        $this->makeFloor($zeta, 1);
        $this->makeFloor($alpha, 1);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonCount(2, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-alpha');
        $response->assertJsonPath('buildings.1.slug', 'gedung-zeta');
    }

    public function test_only_buildings_from_active_campus_are_listed(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');

        $buildingA = $this->makeBuilding($campusA, 'gedung-a', 'Gedung A');
        $buildingB = $this->makeBuilding($campusB, 'gedung-b', 'Gedung B');

        $this->makeFloor($buildingA, 1);
        $this->makeFloor($buildingB, 1);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonCount(1, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-a');
        $response->assertJsonPath('selected_campus.slug', 'kampus-a');
    }

    public function test_buildings_without_floor_plans_are_not_listed(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');

        $withPlan = $this->makeBuilding($campus, 'gedung-denah', 'Gedung Dengan Denah');
        $withoutPlan = $this->makeBuilding($campus, 'gedung-tanpa-denah', 'Gedung Tanpa Denah');

        $this->makeFloor($withPlan, 1);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonCount(1, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-denah');
        $response->assertJsonMissing(['slug' => $withoutPlan->slug]);
    }

    public function test_floors_are_sorted_by_floor_number_ascending(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor($building, 3);
        $this->makeFloor($building, 1);
        $this->makeFloor($building, 2);

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonCount(3, 'buildings.0.floors');
        $response->assertJsonPath('buildings.0.floors.0.floor_number', 1);
        $response->assertJsonPath('buildings.0.floors.1.floor_number', 2);
        $response->assertJsonPath('buildings.0.floors.2.floor_number', 3);
    }

    public function test_floor_image_url_uses_asset_helper(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor(
            $building,
            2,
            'Lantai Dua',
            'images/floors/denah-khusus.png'
        );

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $this->assertSame(
            asset('images/floors/denah-khusus.png'),
            $response->json('buildings.0.floors.0.image_url')
        );
    }

    public function test_building_from_another_campus_cannot_be_selected(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');

        $buildingA = $this->makeBuilding($campusA, 'gedung-a', 'Gedung A');
        $buildingB = $this->makeBuilding($campusB, 'gedung-b', 'Gedung B');

        $this->makeFloor($buildingA, 1);
        $this->makeFloor($buildingB, 1);

        $response = $this->getJson('/indoor?building=gedung-b');

        $response->assertOk();
        $response->assertJsonPath('selected_id', null);
        $response->assertJsonPath('selected_building', null);
        $response->assertJsonPath('building_state', 'no_selection');
        $response->assertJsonCount(1, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-a');
    }

    public function test_building_without_floor_plans_cannot_be_selected(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');

        $withPlan = $this->makeBuilding($campus, 'gedung-denah', 'Gedung Dengan Denah');
        $withoutPlan = $this->makeBuilding($campus, 'gedung-tanpa-denah', 'Gedung Tanpa Denah');

        $this->makeFloor($withPlan, 1);

        $response = $this->getJson('/indoor?building=gedung-tanpa-denah');

        $response->assertOk();
        $response->assertJsonPath('selected_id', null);
        $response->assertJsonPath('selected_building', null);
        $response->assertJsonPath('building_state', 'no_floor_plan');
    }

    public function test_selected_building_in_active_campus_is_returned_with_its_floors(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor($building, 2);
        $this->makeFloor($building, 1);

        $response = $this->getJson('/indoor?building=gedung-a');

        $response->assertOk();
        $response->assertJsonPath('selected_id', 'gedung-a');
        $response->assertJsonPath('selected_building.slug', 'gedung-a');
        $response->assertJsonCount(2, 'selected_building.floors');
        $response->assertJsonPath('selected_building.floors.0.floor_number', 1);
        $response->assertJsonPath('selected_building.floors.1.floor_number', 2);
        $response->assertJsonPath('selected_floor', 1);
        $response->assertJsonPath('building_state', 'selected');
    }

    public function test_page_is_accessible_when_no_building_has_a_floor_plan(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $this->makeBuilding($campus, 'gedung-tanpa-denah', 'Gedung Tanpa Denah');

        $response = $this->getJson('/indoor');

        $response->assertOk();
        $response->assertJsonPath('buildings', []);
        $response->assertJsonPath('selected_id', null);
        $response->assertJsonPath('selected_building', null);
        $response->assertJsonPath('selected_campus.slug', 'kampus-a');
        $response->assertJsonPath('building_state', 'campus_empty');
    }

    public function test_campus_query_loads_buildings_for_that_campus(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');

        $buildingA = $this->makeBuilding($campusA, 'gedung-a', 'Gedung A');
        $buildingB = $this->makeBuilding($campusB, 'gedung-b', 'Gedung B');

        $this->makeFloor($buildingA, 1);
        $this->makeFloor($buildingB, 1);

        $response = $this->getJson('/indoor?campus=kampus-b');

        $response->assertOk();
        $response->assertJsonPath('selected_campus.slug', 'kampus-b');
        $response->assertJsonCount(1, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-b');
    }

    public function test_invalid_campus_query_falls_back_to_first_campus(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $response = $this->getJson('/indoor?campus=tidak-dikenal');

        $response->assertOk();
        $response->assertJsonPath('selected_campus.slug', 'kampus-a');
        $response->assertJsonCount(1, 'buildings');
        $response->assertJsonPath('buildings.0.slug', 'gedung-a');
    }

    public function test_floor_query_selects_requested_floor(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor($building, 1);
        $this->makeFloor($building, 2);
        $this->makeFloor($building, 3);

        $response = $this->getJson('/indoor?campus=kampus-a&building=gedung-a&floor=2');

        $response->assertOk();
        $response->assertJsonPath('selected_id', 'gedung-a');
        $response->assertJsonPath('selected_floor', 2);
    }

    public function test_invalid_floor_query_falls_back_to_first_floor(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor($building, 1);
        $this->makeFloor($building, 2);

        $response = $this->getJson('/indoor?campus=kampus-a&building=gedung-a&floor=99');

        $response->assertOk();
        $response->assertJsonPath('selected_floor', 1);
    }

    public function test_indoor_page_renders_floor_selector_and_zoom_controls(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->makeFloor($building, 1);
        $this->makeFloor($building, 2);

        $response = $this->get('/indoor?campus=kampus-a&building=gedung-a&floor=2');

        $response->assertOk();
        $response->assertSee('Gedung A');
        $response->assertSee('data-indoor-plan-stage', false);
        $response->assertSee('data-indoor-plan-viewport', false);
        $response->assertSee('data-indoor-plan-key="gedung-a:2"', false);
        $response->assertSee('data-indoor-plan-error', false);
        $response->assertSee('data-indoor-floor-image', false);
        $response->assertSee('origin-center', false);
        $response->assertSee('data-indoor-zoom="in"', false);
        $response->assertSee('data-indoor-zoom="out"', false);
        $response->assertSee('aria-label="Lantai 2"', false);
        $response->assertSee('data-floor-active="true"', false);
        $response->assertSee('data-indoor-page', false);
        $response->assertSee('data-indoor-campus="kampus-a"', false);
        $response->assertSee('data-campus-slug="kampus-a"', false);
        $response->assertDontSee('Zoom tersedia pada tahap berikutnya');
    }

    public function test_floor_selector_renders_only_existing_floors_for_many_floors(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $floorNumbers = [1, 2, 3, 5, 6, 8, 9, 10, 11, 12, 14, 15];

        foreach ($floorNumbers as $number) {
            $this->makeFloor($building, $number);
        }

        $response = $this->get('/indoor?campus=kampus-a&building=gedung-a&floor=9');

        $response->assertOk();
        $response->assertSee('data-indoor-floor-selector', false);
        $response->assertSee('overflow-y-auto', false);
        $response->assertSee('overscroll-contain', false);

        foreach ($floorNumbers as $number) {
            $response->assertSee('aria-label="Lantai '.$number.'"', false);
        }

        $response->assertDontSee('aria-label="Lantai 4"', false);
        $response->assertDontSee('aria-label="Lantai 7"', false);
        $response->assertDontSee('aria-label="Lantai 13"', false);
        $response->assertSee('data-floor-active="true"', false);
    }

    public function test_indoor_page_rejects_building_from_another_campus(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');

        $buildingA = $this->makeBuilding($campusA, 'gedung-a', 'Gedung Alpha');
        $buildingB = $this->makeBuilding($campusB, 'gedung-b', 'Gedung Beta');

        $this->makeFloor($buildingA, 1);
        $this->makeFloor($buildingB, 1);

        $response = $this->get('/indoor?campus=kampus-a&building=gedung-b');

        $response->assertOk();
        $response->assertDontSee('Gedung Beta');
        $response->assertSee('Silakan pilih gedung terlebih dahulu.');
    }

    public function test_indoor_page_lists_only_buildings_from_active_campus(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');

        $buildingA = $this->makeBuilding($campusA, 'gedung-a', 'Gedung Alpha');
        $buildingB = $this->makeBuilding($campusB, 'gedung-b', 'Gedung Beta');

        $this->makeFloor($buildingA, 1);
        $this->makeFloor($buildingB, 1);

        $response = $this->get('/indoor?campus=kampus-b');

        $response->assertOk();
        $response->assertSee('Gedung Beta');
        $response->assertDontSee('Gedung Alpha');
    }

    public function test_indoor_page_prompts_user_to_select_a_building(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $response = $this->get('/indoor?campus=kampus-a');

        $response->assertOk();
        $response->assertSee('Silakan pilih gedung terlebih dahulu.');
    }

    public function test_indoor_page_shows_empty_state_when_campus_has_no_floor_plans(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $this->makeBuilding($campus, 'gedung-tanpa-denah', 'Gedung Tanpa Denah');

        $response = $this->get('/indoor?campus=kampus-a');

        $response->assertOk();
        $response->assertSee('Belum ada denah lantai tersedia untuk kampus ini.');
    }

    public function test_indoor_page_shows_message_for_building_without_floor_plans(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');

        $withPlan = $this->makeBuilding($campus, 'gedung-denah', 'Gedung Dengan Denah');
        $this->makeBuilding($campus, 'gedung-tanpa-denah', 'Gedung Tanpa Denah');

        $this->makeFloor($withPlan, 1);

        $response = $this->get('/indoor?campus=kampus-a&building=gedung-tanpa-denah');

        $response->assertOk();
        $response->assertSee('Denah lantai belum tersedia.');
    }
}
