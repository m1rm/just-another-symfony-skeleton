<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpClient\Exception\TransportException;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\Serializer\SerializerInterface;

class WeatherControllerTest extends WebTestCase
{
    public function testWeatherDataShown(): void
    {
        // This calls KernelTestCase::bootKernel(), and creates a
        // "client" that is acting as the browser
        $client = static::createClient();

        // do not hit the real Open-Meteo API: serve a canned response instead
        $httpClient = new MockHttpClient(new JsonMockResponse([
            'latitude' => 52.52,
            'longitude' => 13.42,
            'timezone' => 'GMT',
            'elevation' => 38.0,
            'hourly_units' => ['time' => 'iso8601', 'temperature_2m' => '°C'],
            'hourly' => ['time' => ['2026-12-06T00:00'], 'temperature_2m' => [1.5]],
        ]));
        $container = $client->getContainer();
        $container->set(
            WeatherService::class,
            new WeatherService($httpClient, $container->get(SerializerInterface::class))
        );

        $client->request('GET', '/weather');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Welcome to weather!');
        // in the happy-path, we expect the table to be shown
        $this->assertSelectorTextContains('table', '52.52');
        $this->assertSelectorTextContains('table', 'GMT');
        $this->assertSame(1, $httpClient->getRequestsCount());
    }

    public function testWeatherErrorIsLogged(): void
    {
        $client = static::createClient();
        $weatherServiceStub = $this->createStub(WeatherService::class);
        $weatherServiceStub->method('getWeather')->willThrowException(new TransportException('test exception'));

        $client->getContainer()->set(WeatherService::class, $weatherServiceStub);

        $client->request('GET', '/weather');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('div.alert-danger', 'test exception');

        $logFile = __DIR__ . '/../../var/log/weather.log';
        $this->assertFileExists($logFile);
        $this->assertStringContainsString('test exception', file_get_contents($logFile));

        // Clean up the log file
        unlink($logFile);
    }
}
