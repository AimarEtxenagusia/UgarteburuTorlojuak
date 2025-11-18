<?php

class Pieza
{
    public $id;
    public $izena;
    public $stocka;
    public $prezioa;
    public $argazkia;

    public function __construct($id = null, $izena = null, $stocka = null, $prezioa = null, $argazkia = null)
    {
        $this->id       = $id;
        $this->izena    = $izena;
        $this->stocka   = $stocka;
        $this->prezioa  = $prezioa;
        $this->argazkia = $argazkia;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }

    public function getIzena()
    {
        return $this->izena;
    }
    public function setIzena($izena)
    {
        $this->izena = $izena;
    }

    public function getStocka()
    {
        return $this->stocka;
    }
    public function setStocka($stocka)
    {
        $this->stocka = $stocka;
    }

    public function getPrezioa()
    {
        return $this->prezioa;
    }
    public function setPrezioa($prezioa)
    {
        $this->prezioa = $prezioa;
    }
    public function getArgazkia()
    {
        return $this->argazkia;
    }
    public function setArgazkia($argazkia)
    {
        $this->argazkia = $argazkia;
    }

    public static function ikusiPiezak($conn)
    {
        $piezak = [];
        $sql    = "SELECT * FROM piezak";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $pieza = new Pieza(
                    $row['id'],
                    $row['izena'],
                    $row['stocka'],
                    $row['prezioa'],
                    $row['argazkia']
                );
                $piezak[] = $pieza;
            }
        }
        return $piezak;
    }

    public static function ezabatuPieza($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM piezak WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea piezak ezabatzean: " . $stmt->error);
            return false;
        }
    }

    public static function kalkulatuPrezioa($conn, $id, $kantitatea): float
    {
        $prezioa = 0.0;

        $stmt = $conn->prepare("SELECT prezioa FROM piezak WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row     = $result->fetch_assoc();
            $prezioa = (float) $row["prezioa"];
        }

        return $prezioa * (int) $kantitatea;
    }
    public static function identifikatuPieza($conn, $pieza): int
    {
        $stmt = $conn->prepare("SELECT id FROM piezak WHERE izena = ?");
        $stmt->bind_param("s", $pieza);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row     = $result->fetch_assoc();
            $id = (int) $row["id"];
        }

        return $id;
    }
}
