<?php

namespace App\Doctrine\Dql;

use App\Geocoding\PublicLocation;
use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;

/**
 * `PUBLIC_DISTANCE_KM(latitude, longitude, :latitude, :longitude)`: the haversine distance in km
 * from a listing's public position, its coordinates rounded as the API gives them
 * (PublicLocation), to a point. Plain PostgreSQL arithmetic: no PostGIS nor earthdistance to
 * install in the shared Postgres image, and the lists it filters stay small.
 */
final class PublicDistanceKm extends FunctionNode
{
    private Node|string $latitude;
    private Node|string $longitude;
    private Node|string $pointLatitude;
    private Node|string $pointLongitude;

    public function parse(Parser $parser): void
    {
        $parser->match(TokenType::T_IDENTIFIER);
        $parser->match(TokenType::T_OPEN_PARENTHESIS);
        $this->latitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->longitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->pointLatitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->pointLongitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_CLOSE_PARENTHESIS);
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        $latitude = self::rounded($this->latitude, $sqlWalker);
        $longitude = self::rounded($this->longitude, $sqlWalker);

        // The point's parameters are bound once each, then read from the subquery as often as
        // the formula needs them: a placeholder written twice would have a single value.
        return \sprintf(
            '(SELECT 12742.0 * ASIN(LEAST(1.0, SQRT(POWER(SIN(RADIANS(point.latitude - %1$s) / 2), 2) + COS(RADIANS(%1$s)) * COS(RADIANS(point.latitude)) * POWER(SIN(RADIANS(point.longitude - %2$s) / 2), 2)))) FROM (SELECT CAST(%3$s AS double precision) AS latitude, CAST(%4$s AS double precision) AS longitude) AS point)',
            $latitude,
            $longitude,
            $sqlWalker->walkArithmeticPrimary($this->pointLatitude),
            $sqlWalker->walkArithmeticPrimary($this->pointLongitude),
        );
    }

    private static function rounded(Node|string $coordinate, SqlWalker $sqlWalker): string
    {
        return \sprintf(
            'CAST(ROUND(CAST(%s AS numeric), %d) AS double precision)',
            $sqlWalker->walkArithmeticPrimary($coordinate),
            PublicLocation::PRECISION,
        );
    }
}
