<?php

declare(strict_types=1);

class Titulo
{
    private PDO \$db;
    private ?string \$idTitulo = null;
    private string \$titulo = '';
    private string \$tipo = '';
    private string \$idPub = '';
    private ?float \$precio = null;
    private ?float \$avance = null;
    private ?int \$totalVentas = null;
    private string $notas = '';
    private string \$fechaPub = '';
    private string \$contrato = '1';

    public function __construct(PDO \$db)
    {
        $this->db =$db;
    }

    public function getIdTitulo(): ?string
    {
        return \$this->idTitulo;
    }

    public function getTitulo(): string
    {
        return \$this->titulo;
    }

    public function getPublicadores(): array
    {
        \$sql = "SELECT id_pub, nombre_pub, ciudad, estado
                FROM publicadores
                ORDER BY nombre_pub ASC";
        $stmt =$this->db->prepare($sql);$stmt->execute();
        return \$stmt->fetchAll();
    }

    public function getAll(): array
    {
        \$sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub,
                       t.precio, t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt =$this->db->prepare($sql);$stmt->execute();
        return \$stmt->fetchAll();
    }

    public function getById(string \$id): ?array
    {
        \$sql = "SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                FROM titulos
                WHERE id_titulo = :id
                LIMIT 1";
        $stmt =$this->db->prepare($sql);$stmt->bindValue(':id', trim($id), PDO::PARAM_STR);$stmt->execute();
        $row =$stmt->fetch();
        return \$row ?: null;
    }

    public function create(array \$datos): bool
    {
        $this->hidratar($datos, true);

        \$sql = "INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        \$stmt = $this->db->prepare($sql);

        return \$stmt->execute([
            ':id_titulo' => \$this->idTitulo,
            ':titulo' => \$this->titulo,
            ':tipo' => \$this->tipo,
            ':id_pub' => \$this->idPub,
            ':precio' => \$this->precio,
            ':avance' => \$this->avance,
            ':total_ventas' => \$this->totalVentas,
            ':notas' => \$this->notas,
            ':fecha_pub' => \$this->fechaPub,
            ':contrato' => \$this->contrato,
        ]);
    }

    public function update(string $id, array$datos): bool
    {
        $this->idTitulo = substr(strtoupper(trim($id)), 0, 6);
        $this->hidratar($datos, false);

        \$sql = "UPDATE titulos
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo";
        \$stmt = $this->db->prepare($sql);

        return \$stmt->execute([
            ':id_titulo' => \$this->idTitulo,
            ':titulo' => \$this->titulo,
            ':tipo' => \$this->tipo,
            ':id_pub' => \$this->idPub,
            ':precio' => \$this->precio,
            ':avance' => \$this->avance,
            ':total_ventas' => \$this->totalVentas,
            ':notas' => \$this->notas,
            ':fecha_pub' => \$this->fechaPub,
            ':contrato' => \$this->contrato,
        ]);
    }

    public function delete(string \$id): bool
    {
        $idClean = substr(strtoupper(trim($id)), 0, 6);
        if (\$idClean === '') {
            throw new InvalidArgumentException('ID de título inválido.');
        }

        \$sql = "DELETE FROM titulos WHERE id_titulo = :id";
        \$stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id',$idClean, PDO::PARAM_STR);
        return \$stmt->execute();
    }

    private function hidratar(array $datos, bool$requiereId): void
    {
        $id = substr(strtoupper(trim((string) ($datos['id_titulo'] ?? ''))), 0, 6);
        $titulo = trim((string) ($datos['titulo'] ?? ''));
        $tipo = substr(trim((string) ($datos['tipo'] ?? 'UNDECIDED')), 0, 15);
        $idPub = substr(trim((string) ($datos['id_pub'] ?? '')), 0, 4);

        if ($requiereId &&$id === '') {
            throw new InvalidArgumentException('El ID del título es obligatorio.');
        }
        if (\$titulo === '') {
            throw new InvalidArgumentException('El nombre del título no puede estar vacío.');
        }
        if (\$idPub === '') {
            throw new InvalidArgumentException('Debe seleccionar una editorial.');
        }

        $precioRaw =$datos['precio'] ?? null;
        $precio = ($precioRaw === '' || $precioRaw === null) ? null : (float) $precioRaw;
        if ($precio !== null &&$precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        $avanceRaw =$datos['avance'] ?? null;
        $avance = ($avanceRaw === '' || $avanceRaw === null) ? null : (float) $avanceRaw;
        if ($avance !== null &&$avance < 0) {
            throw new InvalidArgumentException('El avance no puede ser negativo.');
        }

        $ventasRaw =$datos['total_ventas'] ?? null;
        $ventas = ($ventasRaw === '' || $ventasRaw === null) ? null : (int) $ventasRaw;
        if ($ventas !== null &&$ventas < 0) {
            throw new InvalidArgumentException('El total de ventas no puede ser negativo.');
        }

        $notas = substr(trim((string) (\$datos['notas'] ?? '')), 0, 255);
        $fechaRaw = trim((string) ($datos['fecha_pub'] ?? ''));
        if ($fechaRaw === '') {$fechaPub = date('Y-m-d H:i:s');
        } else {
            \$ts = strtotime($fechaRaw);$fechaPub = $ts ? date('Y-m-d H:i:s', $ts) : date('Y-m-d H:i:s');
        }

        $contrato = ((string) ($datos['contrato'] ?? '1')) === '0' ? '0' : '1';

        if (\$requiereId) {
            $this->idTitulo =$id;
        }
        \$this->titulo = substr($titulo, 0, 60);$this->tipo = $tipo !== '' ?$tipo : 'UNDECIDED';
        $this->idPub =$idPub;
        $this->precio =$precio;
        $this->avance =$avance;
        $this->totalVentas =$ventas;
        \$this->notas = $notas;
        $this->fechaPub =$fechaPub;
        $this->contrato =$contrato;
    }
}