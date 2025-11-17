<?php

class Materiala
{
    public $id;
    public $izena;
    public $stocka;
    public $stock_minimoa;

    public function __construct($id = null, $izena = null, $stocka = null, $stock_minimoa = null)
    {
        $this->id = $id;
        $this->izena = $izena;
        $this->stocka = $stocka;
        $this->stock_minimoa = $stock_minimoa;
    }
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getIzena() { return $this->izena; }
    public function setIzena($izena) { $this->izena = $izena; }

    public function getStocka() { return $this->stocka; }
    public function setStocka($stocka) { $this->stocka = $stocka; }

    public function getStock_minimoa() { return $this->stock_minimoa; }
    public function setStock_minimoa($stock_minimoa) { $this->stock_minimoa = $stock_minimoa; }

    public static function ikusiMaterialak($conn)
    {
        $materialak = [];
        $sql = "SELECT * FROM materialak";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $materiala = new Materiala(
                    $row['id'],
                    $row['izena'],
                    $row['stocka'],
                    $row['stock_minimoa']
                );
                $materialak[] = $materiala;
            }
        }
        return $materialak;
    }

    public static function ezabatu($conn, $id){
        $stmt = $conn->prepare("DELETE FROM materialak WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea materiala ezabatzean: " . $stmt->error);
            return false;
        }
    }

    public static function ikusiMateriala($conn, $id)
    {
        $materialak = [];
        $stmt = $conn->prepare("SELECT * FROM materialak WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $materiala = new Materiala(
                        $row['id'],
                        $row['izena'],
                        $row['stocka'],
                        $row['stock_minimoa']
                    );
                    $materialak[] = $materiala;
                }
        }
        return $materialak;
    }

    public static function eguneratu($conn, $id, $izena, $stocka, $stock_minimoa){
        $stmt = $conn->prepare("UPDATE materialak SET izena = ?, stocka = ?, stock_minimoa = ? WHERE id = ?;");
        $stmt->bind_param("siii", $izena, $stocka, $stock_minimoa, $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea materiala eguneratzean: " . $stmt->error);
            return false;
        }
    }
}
?>
