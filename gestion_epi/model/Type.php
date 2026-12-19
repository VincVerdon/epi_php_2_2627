<?php
namespace model;


/**
 * Classe métier représentant les types de matériel (type)
 * Exemples : mousqueton, corde, casque...
 *
 * @brief Type de matériel d'EPI, identifié par un id et un nom
 * @author Samson HOUNDEGLA
 * @version 20261216
 */
class Type implements \JsonSerializable {
    
    /** @var int|null identifiant en base (null tant que non enregistré) */
    private ?int $id;
    
    /** @var string|null nom du type */
    private ?string $name;
    
    
    /**
     * Constructeur d'un type
     * @param string|null $name nom du type
     * @param int|null $id identifiant du type (null pour un nouveau type)
     */
    public function __construct(?string $name=null, ?int $id=null) {
        $this->id = $id;
        $this->name = $name;
    }
    
    
    /**
     * ToString d'un type
     * @return string
     */
    public function __toString() {
        return 'name = ' . $this->name;
    }
    
    /**
     * Fournit la représentation JSON d'un type
     * Clés produites : id, name
     * @see 'JsonSerializable::jsonSerialize()
     * @return array tableau associatif id / name
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize() {
        $res = array(
            'id' => $this->id,
            'name' => $this->name
        );
        return $res;
    }
    
    
    /**
     * @return int|null identifiant du type
     */
    public function getId()
    {
        return $this->id;
    }
    
    /**
     * @param int $id identifiant du type
     */
    public function setId($id)
    {
        $this->id = $id;
    }
    
    
    /**
     * @return string|null nom du type
     */
    public function getName()
    {
        return $this->name;
    }
    
    /**
     * @param string $name nom du type
     */
    public function setName($name)
    {
        $this->name = $name;
    }
    
}
