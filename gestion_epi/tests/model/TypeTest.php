<?php
namespace tests\model;

use PHPUnit\Framework\TestCase;
use model\Type;

/**
 * Tests unitaires de la classe métier Type
 * La classe ne dépend ni de la base de données ni d'une autre classe :
 * ces tests peuvent être lancés sans aucune fusion de branche.
 * @version 20261216
 */
class TypeTest extends TestCase {

    /**
     * Un type créé sans argument est vide
     */
    public function testConstructorWithoutArguments(): void {
        $type = new Type();
        $this->assertNull($type->getId());
        $this->assertNull($type->getName());
    }

    /**
     * Un type pas encore enregistré n'a pas d'id
     */
    public function testConstructorWithNameOnly(): void {
        $type = new Type('carabiner');
        $this->assertSame('carabiner', $type->getName());
        $this->assertNull($type->getId());
    }

    /**
     * Un type lu en base a un nom et un id
     */
    public function testConstructorWithNameAndId(): void {
        $type = new Type('rope', 2);
        $this->assertSame('rope', $type->getName());
        $this->assertSame(2, $type->getId());
    }

    /**
     * PDO fournit l'id sous forme de chaîne : il doit être converti en entier
     */
    public function testConstructorConvertsNumericStringId(): void {
        $type = new Type('helmet', '7');
        $this->assertSame(7, $type->getId());
    }

    /**
     * Un id qui n'est pas un nombre est refusé
     */
    public function testConstructorRejectsNonNumericId(): void {
        $this->expectException(\TypeError::class);
        new Type('helmet', 'abc');
    }

    public function testSetName(): void {
        $type = new Type('harness');
        $type->setName('ascender');
        $this->assertSame('ascender', $type->getName());
    }

    public function testSetId(): void {
        $type = new Type('harness');
        $type->setId(12);
        $this->assertSame(12, $type->getId());
    }

    public function testToString(): void {
        $type = new Type('helmet', 3);
        $this->assertSame('name = helmet', (string) $type);
    }

    /**
     * Les attributs JSON suivent les règles de nommage de l'API (snake_case)
     */
    public function testJsonSerializeKeys(): void {
        $type = new Type('harness', 4);
        $this->assertSame(array('id' => 4, 'name' => 'harness'), $type->jsonSerialize());
    }

    /**
     * Représentation envoyée par l'API pour GET /types/5
     */
    public function testJsonEncode(): void {
        $type = new Type('ascender', 5);
        $this->assertJsonStringEqualsJsonString('{"id":5,"name":"ascender"}', json_encode($type));
    }

    /**
     * Un type pas encore enregistré a un id null dans le JSON
     */
    public function testJsonEncodeWithoutId(): void {
        $type = new Type('pulley');
        $this->assertJsonStringEqualsJsonString('{"id":null,"name":"pulley"}', json_encode($type));
    }

    /**
     * Représentation envoyée par l'API pour GET /types (liste)
     */
    public function testJsonEncodeList(): void {
        $list = array(new Type('carabiner', 1), new Type('rope', 2));
        $this->assertJsonStringEqualsJsonString(
            '[{"id":1,"name":"carabiner"},{"id":2,"name":"rope"}]',
            json_encode($list)
        );
    }

}
