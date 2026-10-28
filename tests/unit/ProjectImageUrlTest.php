<?php

namespace Tests\Unit;

use App\Models\ProjectModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Project images were stored with the full address of the machine they were uploaded on
 * (http://localhost:8080/uploads/...), so they broke on any other server. They are now
 * re-based on the current site when read, and new uploads are stored as relative paths.
 */
final class ProjectImageUrlTest extends CIUnitTestCase
{
    public function testAnUploadedImageLosesTheHostItWasSavedOn(): void
    {
        $this->assertSame('uploads/projects/a.png', ProjectModel::relativeImage('http://localhost:8080/uploads/projects/a.png'));
        $this->assertSame('uploads/projects/a.png', ProjectModel::relativeImage('https://test.example.com/uploads/projects/a.png'));
        $this->assertSame('uploads/projects/a.png', ProjectModel::relativeImage('uploads/projects/a.png'));
        $this->assertSame('uploads/projects/a.png', ProjectModel::relativeImage('/uploads/projects/a.png'));
    }

    public function testALinkToAnotherSiteIsKept(): void
    {
        $this->assertSame('https://cdn.example.com/x.png', ProjectModel::relativeImage('https://cdn.example.com/x.png'));
    }

    public function testStoredImagesAreServedFromThisSite(): void
    {
        $urls = ProjectModel::imageUrls('["http://localhost:8080/uploads/projects/a.png","uploads/projects/b.png"]');

        $this->assertSame([base_url('uploads/projects/a.png'), base_url('uploads/projects/b.png')], $urls);
        $this->assertSame([], ProjectModel::imageUrls(null));
        $this->assertSame([], ProjectModel::imageUrls('not json'));
    }
}
