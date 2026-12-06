<?php

declare(strict_types=1);

namespace Wundii\DataMapper\LaravelPackage\Tests;

use Illuminate\Http\Request;
use Orchestra\Testbench\TestCase;
use Wundii\DataMapper\Enum\ApproachEnum;
use Wundii\DataMapper\LaravelPackage\DataMapper as DataMapperService;
use Wundii\DataMapper\LaravelPackage\DataMapperServiceProvider;
use Wundii\DataMapper\LaravelPackage\Enum\MapStatusEnum;
use Wundii\DataMapper\LaravelPackage\Facades\DataMapper;
use Wundii\DataMapper\LaravelPackage\Tests\MockClasses\DataMapperFacadeMock;
use Wundii\DataMapper\LaravelPackage\Tests\MockClasses\TypeString;

class DataMapperFacadeTest extends TestCase
{
    public function testFacadeAccessor(): void
    {
        $accessor = DataMapperFacadeMock::getFacadeAccessor();

        $this->assertSame(DataMapperService::class, $accessor);
    }

    public function testRequestListViaFacade(): void
    {
        $this->app['config']->set('data-mapper.data_config.approach', ApproachEnum::CONSTRUCTOR);

        $request = Request::create('/dummy-uri', 'POST', server: [
            'CONTENT_TYPE' => 'application/json',
        ], content: '[{"string": "Nostromo"}, {"string": "Sulaco"}]');

        $result = DataMapper::requestList($request, TypeString::class);

        $this->assertEquals([new TypeString('Nostromo'), new TypeString('Sulaco')], $result);
    }

    public function testTryRequestListViaFacadeReportsTheError(): void
    {
        $request = Request::create('/dummy-uri', 'POST', server: [
            'CONTENT_TYPE' => 'text/csv',
        ], content: '');

        $this->assertNull(DataMapper::tryRequestList($request, TypeString::class));
        $this->assertSame(MapStatusEnum::ERROR, DataMapper::getMapStatusEnum());
        $this->assertSame('No content provided in request', DataMapper::getErrorMessage());
    }

    protected function getPackageProviders($app)
    {
        return [DataMapperServiceProvider::class];
    }
}
