<?php

declare(strict_types=1);

namespace SdkTests;

use CatastroSDK\Client;
use CatastroSDK\Configuration;
use CatastroSDK\DTOs\Error;
use CatastroSDK\Params\Query\ObtenerMunicipios\Get;
use CatastroSDK\Resources\ObtenerMunicipios;
use PHPUnit\Framework\TestCase;
use SDKGenerator\Runtime\Transport\HttpResponse;
use SDKGenerator\Runtime\Transport\TransportInterface;

final class MunicipalitiesTest extends TestCase
{
    public function testHydratesAMunicipalityFromTheSuccessEnvelope(): void
    {
        $body = '{"consulta_municipieroResult":{"control":{"cumun":1},"municipiero":{"muni":[{"loine":{"cp":"15","cm":"93"},"nm":"ZAS"}]}}}';
        $result = $this->resource($body, 'ZAS')->get(new Get(Provincia: 'A CORUÑA', Municipio: 'ZAS'));

        self::assertSame(1, $result->consulta_municipieroResult->control->cumun);
        self::assertSame('ZAS', $result->consulta_municipieroResult->municipiero->muni[0]->nm);
    }

    public function testHydratesAnErrorEnvelopeReturnedWithHttp200(): void
    {
        $unknown = 'MUNICIPIOINEXISTENTEZZZ';
        $body = '{"consulta_municipieroResult":{"control":{"cuerr":1},"lerr":{"err":[{"cod":"7","des":"No hay coincidencias en la búsqueda de municipio"}]}}}';
        $result = $this->resource($body, $unknown)->get(new Get(Provincia: 'A CORUÑA', Municipio: $unknown));
        $error = $result->consulta_municipieroResult->lerr->err[0];

        self::assertSame(1, $result->consulta_municipieroResult->control->cuerr);
        self::assertInstanceOf(Error::class, $error);
        self::assertSame('7', $error->cod);
    }

    private function resource(string $response, string $town): ObtenerMunicipios
    {
        $configuration = new Configuration();
        $configuration->transport = new class($response, $town) implements TransportInterface {
            public function __construct(private string $response, private string $town) {}

            public function send(string $method, string $url, array $headers, ?string $body): HttpResponse
            {
                TestCase::assertSame('GET', $method);
                TestCase::assertSame('/OVCServWeb/OVCWcfCallejero/COVCCallejero.svc/json/ObtenerMunicipios', parse_url($url, PHP_URL_PATH));
                parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
                TestCase::assertSame(['Municipio' => $this->town, 'Provincia' => 'A CORUÑA'], $query);
                TestCase::assertNull($body);
                return new HttpResponse(200, $this->response, ['Content-Type' => 'application/json']);
            }
        };
        return Client::connect($configuration)->resource(ObtenerMunicipios::class);
    }
}
