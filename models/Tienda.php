<?php

declare(strict_types=1);

class Tienda
{
    private PDO \$db;
    private ?string \$idTienda = null;
    private string \$nombreTienda = '';
    private string \$direccTienda = '';
    private string \$ciudad = '';
    private string \$estado = '';
    private string \$pais = 'USA';
    private string \$codPostal = '';
    private string \$terminos = 'Net 30';

    public function __construct(PDO \$db)
    {
        $this->db =$db;
    }

    public function getIdTienda(): ?string
    {
        return \$this->idTienda;
    }

    public function getNombreTienda(): string
    {
        return \$this->nombreTienda;
    }

    public function getAll(): array
    {
        \$sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                ORDER BY nombre_tienda ASC";
        $stmt =$this->db->prepare($sql);$stmt->execute();
        return \$stmt->fetchAll();
    }

    public function getById(string \$id): ?array
    {
        \$sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                WHERE id_tienda = :id
                LIMIT 1";
        $stmt =$this->db->prepare($sql);$stmt->bindValue(':id', trim($id), PDO::PARAM_STR);$stmt->execute();
        $row =$stmt->fetch();
        return \$row ?: null;
    }

    public function create(array \$datos): bool
    {
        $this->hidratar($datos, true);

        \$sql = "INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        \$stmt = $this->db->prepare($sql);

        return \$stmt->execute([
            ':id_tienda' => \$this->idTienda,
            ':nombre_tienda' => \$this->nombreTienda,
            ':direcc_tienda' => \$this->direccTienda,
            ':ciudad' => \$this->ciudad,
            ':estado' => \$this->estado,
            ':pais' => \$this->pais,
            ':cod_postal' => \$this->codPostal,
            ':terminos' => \$this->terminos,
        ]);
    }

    public function update(string $id, array$datos): bool
    {
        $this->idTienda = substr(trim($id), 0, 4);
        $this->hidratar($datos, false);

        \$sql = "UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda";
        \$stmt = $this->db->prepare($sql);

        return \$stmt->execute([
            ':id_tienda' => \$this->idTienda,
            ':nombre_tienda' => \$this->nombreTienda,
            ':direcc_tienda' => \$this->direccTienda,
            ':ciudad' => \$this->ciudad,
            ':estado' => \$this->estado,
            ':pais' => \$this->pais,
            ':cod_postal' => \$this->codPostal,
            ':terminos' => \$this->terminos,
        ]);
    }

    public function delete(string \$id): bool
    {
        $idClean = substr(trim($id), 0, 4);
        if (\$idClean === '') {
            throw new InvalidArgumentException('ID de tienda inválido.');
        }

        \$sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        \$stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id',$idClean, PDO::PARAM_STR);
        return \$stmt->execute();
    }

    private function hidratar(array $datos, bool$requiereId): void
    {
        $id = substr(trim((string) ($datos['id_tienda'] ?? '')), 0, 4);
        $nombre = trim((string) ($datos['nombre_tienda'] ?? ''));
        $direccion = trim((string) ($datos['direcc_tienda'] ?? ''));
        $ciudad = trim((string) ($datos['ciudad'] ?? ''));
        $estado = strtoupper(substr(trim((string) ($datos['estado'] ?? '')), 0, 2));
        $pais = strtoupper(substr(trim((string) ($datos['pais'] ?? 'USA')), 0, 3));
        $codPostal = substr(trim((string) ($datos['cod_postal'] ?? '')), 0, 5);
        $terminos = substr(trim((string) ($datos['terminos'] ?? 'Net 30')), 0, 6);

        if ($requiereId &&$id === '') {
            throw new InvalidArgumentException('El ID de la tienda es obligatorio.');
        }
        if (\$nombre === '') {
            throw new InvalidArgumentException('El nombre de la tienda no puede estar vacío.');
        }
        if ($direccion === '' \vert{}\vert{}$ciudad === '') {
            throw new InvalidArgumentException('La dirección y la ciudad son obligatorias.');
        }

        if (\$requiereId) {
            $this->idTienda =$id;
        }
        $this->nombreTienda = substr($nombre, 0, 40);
        $this->direccTienda = substr($direccion, 0, 40);
        $this->ciudad = substr($ciudad, 0, 15);
        $this->estado =$estado !== '' ? $estado : 'NA';$this->pais = $pais !== '' ?$pais : 'USA';
        $this->codPostal =$codPostal;
        \$this->terminos = $terminos !== '' ?$terminos : 'Net 30';
    }
}