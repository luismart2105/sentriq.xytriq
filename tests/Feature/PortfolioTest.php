<?php

namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioWork;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\DatabaseTestCase;

class PortfolioTest extends DatabaseTestCase
{
    public function test_administrator_can_manage_categories_and_cannot_delete_one_in_use(): void
    {
        $this->get(route('admin.portfolio.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.portfolio-categories.store'), ['name' => 'Videovigilancia'])
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.portfolio.create'))->assertOk()->assertSee('Crear categoría');
        $this->get(route('admin.portfolio-categories.create'))->assertOk();

        $this->post(route('admin.portfolio-categories.store'), ['name' => 'Videovigilancia'])
            ->assertRedirect(route('admin.portfolio-categories.index'));
        $category = PortfolioCategory::sole();

        $this->put(route('admin.portfolio-categories.update', $category), ['name' => 'Cámaras'])
            ->assertRedirect(route('admin.portfolio-categories.index'));
        $this->assertSame('Cámaras', $category->fresh()->name);

        $category->works()->create(['title' => 'Bodega', 'description' => 'Instalamos cuatro cámaras.']);
        $this->delete(route('admin.portfolio-categories.destroy', $category))->assertSessionHasErrors('category');
        $this->assertModelExists($category);

        $unusedCategory = PortfolioCategory::create(['name' => 'Portones']);
        $this->delete(route('admin.portfolio-categories.destroy', $unusedCategory))
            ->assertRedirect(route('admin.portfolio-categories.index'));
        $this->assertModelMissing($unusedCategory);
    }

    public function test_work_can_be_published_filtered_unpublished_and_deleted_with_its_files(): void
    {
        $disk = Storage::fake('local');
        $cameras = PortfolioCategory::create(['name' => 'Cámaras']);
        $gates = PortfolioCategory::create(['name' => 'Portones']);
        $gateWork = $gates->works()->create(['title' => 'Portón corredizo', 'description' => 'Automatización residencial.', 'is_published' => true]);
        $this->actingAs(User::factory()->create());

        $data = [
            'title' => 'Cámaras en bodega',
            'description' => 'Instalamos cuatro cámaras.',
            'portfolio_category_id' => $cameras->id,
            'is_published' => '0',
        ];
        $photo = new UploadedFile(public_path('assets/images/kits/hilook-thc-b120-ps-official.png'), 'instalacion.png', null, null, true);
        $videoBytes = UploadedFile::fake()->createWithContent('instalacion.mp4', hex2bin('00000018667479706d703432000000006d70343269736f6d'));
        $video = new UploadedFile($videoBytes->getPathname(), 'instalacion.mp4', 'video/mp4', null, true);

        $response = $this->post(route('admin.portfolio.store'), $data + ['uploads' => [$video, $photo]])->assertSessionHasNoErrors();
        $work = PortfolioWork::where('title', $data['title'])->sole();
        $response->assertRedirect(route('admin.portfolio.edit', $work));
        [$video, $photo] = $work->media;
        $this->assertSame('video/mp4', $video->mime_type);
        $disk->assertExists([$photo->path, $video->path]);

        $this->get(route('admin.portfolio.edit', $work))->assertOk()->assertSee(route('admin.portfolio.media', $video));
        $this->get(route('admin.portfolio.media', $video))->assertOk()->assertHeader('Content-Type', 'video/mp4');
        $this->get(route('portfolio.index'))->assertDontSee($work->title);
        $this->get(route('portfolio.show', $work))->assertNotFound();
        $this->get(route('portfolio.media', $video))->assertNotFound();

        $data['is_published'] = '1';
        $this->put(route('admin.portfolio.update', $work), $data)->assertRedirect(route('admin.portfolio.edit', $work));
        $this->get(route('portfolio.index', ['categoria' => $cameras->id]))
            ->assertOk()->assertSee($work->title)->assertSee(route('portfolio.media', $photo))->assertDontSee($gateWork->title);
        $this->get(route('portfolio.index', ['categoria' => $gates->id]))->assertSee($gateWork->title)->assertDontSee($work->title);
        $this->get(route('portfolio.show', $work))->assertOk()->assertSee($data['description'])->assertSee('<video', false);
        $this->get(route('portfolio.media', $video), ['Range' => 'bytes=0-7'])
            ->assertStatus(206)->assertHeader('Content-Type', 'video/mp4')->assertHeader('Content-Range', 'bytes 0-7/24');

        $this->put(route('admin.portfolio.update', $work), $data + ['remove_media' => [$photo->id, $video->id]])
            ->assertSessionHasErrors('uploads');
        $disk->assertExists([$photo->path, $video->path]);

        $data['is_published'] = '0';
        $this->put(route('admin.portfolio.update', $work), $data + ['remove_media' => [$photo->id]])
            ->assertRedirect(route('admin.portfolio.edit', $work));
        $disk->assertMissing($photo->path);
        $this->get(route('portfolio.media', $video))->assertNotFound();
        $this->delete(route('admin.portfolio.destroy', $work))->assertRedirect(route('admin.portfolio.index'));
        $disk->assertMissing($video->path);
        $this->assertModelMissing($work);
    }

    public function test_invalid_upload_and_foreign_media_are_rejected(): void
    {
        $disk = Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $category = PortfolioCategory::create(['name' => 'Cámaras']);
        $data = [
            'title' => 'Acceso principal',
            'description' => 'Ajustamos la cobertura.',
            'portfolio_category_id' => $category->id,
            'is_published' => '0',
        ];

        $invalidBytes = UploadedFile::fake()->createWithContent('video.mp4', 'Texto con extensión de video');
        $this->post(route('admin.portfolio.store'), $data + [
            'uploads' => [new UploadedFile($invalidBytes->getPathname(), 'video.mp4', 'video/mp4', null, true)],
        ])->assertSessionHasErrors('uploads.0');
        $this->assertDatabaseCount('portfolio_works', 0);
        $this->assertSame([], $disk->allFiles());

        $work = PortfolioWork::create($data);
        $anotherWork = PortfolioWork::create($data);
        $media = $anotherWork->media()->create(['path' => 'portfolio/otra.png', 'mime_type' => 'image/png']);

        $this->put(route('admin.portfolio.update', $work), $data + ['remove_media' => [$media->id]])
            ->assertSessionHasErrors('remove_media.0');
        $this->assertModelExists($media);
    }
}
