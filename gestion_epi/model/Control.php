<?php
namespace model;


/**
 * Represents a material control.
 */
class Control implements \JsonSerializable
{
    private int $idUser;
    private int $idMaterial;
    private string $date;
    private string $report;
    private bool $isExceptional;

    /**
     * Control constructor.
     *
     * @param int $id_user Controller identifier
     * @param int $id_material Material identifier
     * @param string $date Control date
     * @param string $report Control report
     * @param bool $is_exceptional Exceptional control
     */
    public function __construct(
        int $id_user,
        int $id_material,
        string $date,
        string $report,
        bool $is_exceptional = false
    ) {
        $this->idUser = $id_user;
        $this->idMaterial = $id_material;
        $this->date = $date;
        $this->report = $report;
        $this->isExceptional = $is_exceptional;
    }

    public function getIdUser(): int
    {
        return $this->idUser;
    }

    public function getIdMaterial(): int
    {
        return $this->idMaterial;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getReport(): string
    {
        return $this->report;
    }

    public function getIsExceptional(): bool
    {
        return $this->isExceptional;
    }

    public function setReport(string $report): void
    {
        $this->report = $report;
    }

    public function setIsExceptional(bool $is_exceptional): void
    {
        $this->isExceptional = $is_exceptional;
    }

    /**
     * Returns the control data for JSON serialization.
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'id_user' => $this->idUser,
            'id_material' => $this->idMaterial,
            'date' => $this->date,
            'report' => $this->report,
            'is_exceptional' => $this->isExceptional
        ];
    }
}
