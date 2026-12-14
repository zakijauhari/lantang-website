<?php

namespace Tests\Feature;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Tests\TestCase;

class Phase12RedirectSecurityTest extends TestCase
{
    public function test_framework_version_is_patched_for_ghsa_fm9p_5jp3_v552(): void
    {
        $this->assertTrue(version_compare(app()->version(), '13.46.0', '>='));
    }

    public function test_enforce_same_origin_blocks_backslash_url_parser_mismatch(): void
    {
        $request = Request::create('http://localhost/login', 'GET');
        $this->app->instance('request', $request);

        $response = new RedirectResponse('https://evil.example\\@localhost/akun');
        $response->setRequest($request);

        $result = $response->enforceSameOrigin('/akun');

        $this->assertSame('/akun', $result->getTargetUrl());
        $this->assertStringNotContainsString('evil.example', $result->getTargetUrl());
    }

    public function test_enforce_same_origin_blocks_external_url(): void
    {
        $request = Request::create('http://localhost/login', 'GET');
        $this->app->instance('request', $request);

        $response = new RedirectResponse('https://evil.example/path');
        $response->setRequest($request);

        $result = $response->enforceSameOrigin('/akun');

        $this->assertSame('/akun', $result->getTargetUrl());
    }

    public function test_enforce_same_origin_allows_same_origin_url(): void
    {
        $request = Request::create('http://localhost/login', 'GET');
        $this->app->instance('request', $request);

        $response = new RedirectResponse('http://localhost/akun/profil');
        $response->setRequest($request);

        $result = $response->enforceSameOrigin('/akun');

        $this->assertSame('http://localhost/akun/profil', $result->getTargetUrl());
    }
}
