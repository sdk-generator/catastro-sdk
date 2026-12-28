<?php

declare(strict_types=1);

namespace SdkTests;

use \CatastroSDK\Api\ObtenerMunicipiosApi;
use \CatastroSDK\DTOs\{Error, MunicipiosResponse};
use \CatastroSDK\Query\ObtenerMunicipios\Get as ObtenerMunicipiosQuery;
use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;

final class MunicipalitiesTest extends TestCase
{
    public function testHydratesAMunicipalityFromTheSuccessEnvelope(): void
    {
        $body = '{"consulta_municipieroResult":{"control":{"cumun":1},"municipiero":{"muni":[{"loine":{"cp":"15","cm":"93"},"nm":"ZAS"}]}}}';
        $result = $this->lookup('ZAS', $body);

        self::assertSame(1, $result->consulta_municipieroResult->control->cumun);
        self::assertSame('ZAS', $result->consulta_municipieroResult->municipiero->muni[0]->nm);
    }

    public function testHydratesAnErrorEnvelopeReturnedWithHttp200(): void
    {
        $body = '{"consulta_municipieroResult":{"control":{"cuerr":1},"lerr":{"err":[{"cod":"7","des":"No hay coincidencias en la búsqueda de municipio"}]}}}';
        $result = $this->lookup('MUNICIPIOINEXISTENTEZZZ', $body);
        $error = $result->consulta_municipieroResult->lerr->err[0];

        self::assertSame(1, $result->consulta_municipieroResult->control->cuerr);
        self::assertInstanceOf(Error::class, $error);
        self::assertSame('7', $error->cod);
    }

    private function lookup(string $town, string $body): MunicipiosResponse
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects(self::once())->method('send')->willReturnCallback(
            static function (RequestInterface $request) use ($town, $body): Response {
                self::assertSame('GET', $request->getMethod());
                self::assertSame('/OVCServWeb/OVCWcfCallejero/COVCCallejero.svc/json/ObtenerMunicipios', $request->getUri()->getPath());
                parse_str($request->getUri()->getQuery(), $query);
                self::assertSame(['Municipio' => $town, 'Provincia' => 'A CORUÑA'], $query);
                self::assertSame('', (string) $request->getBody());
                return new Response(200, ['Content-Type' => 'application/json'], $body);
            },
        );

        return ObtenerMunicipiosApi::get(
            new ObtenerMunicipiosQuery(['Provincia' => 'A CORUÑA', 'Municipio' => $town]),
            new Connector(ObtenerMunicipiosApi::SERVERS[0]['url'], http_errors: true, transport: $transport),
        );
    }
}
