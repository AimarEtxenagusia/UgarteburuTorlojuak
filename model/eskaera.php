<?php

class Eskaera
{
    public $id;
    public $erabiltzailea;
    public $pieza;
    public $kantitatea;

    public $prezioTotala;

    public function __construct($id = null, $erabiltzailea = null, $pieza = null, $kantitatea = null, $prezioTotala = null)
    {
        $this->id            = $id;
        $this->erabiltzailea = $erabiltzailea;
        $this->pieza         = $pieza;
        $this->kantitatea    = $kantitatea;
        $this->prezioTotala  = $prezioTotala;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }

    public function getErabiltzailea()
    {
        return $this->erabiltzailea;
    }
    public function setErabiltzailea($erabiltzailea)
    {
        $this->erabiltzailea = $erabiltzailea;
    }

    public function getPieza()
    {
        return $this->pieza;
    }
    public function setPieza($pieza)
    {
        $this->pieza = $pieza;
    }

    public function getKantitatea()
    {
        return $this->kantitatea;
    }
    public function setKantitatea($kantitatea)
    {
        $this->kantitatea = $kantitatea;
    }

    public function getPrezioTotala()
    {
        return $this->prezioTotala;
    }
    public function setPrezioTotala($prezioTotala)
    {
        $this->prezioTotala = $prezioTotala;
    }
    public static function ikusiEskaerak($conn)
    {
        $eskaerak = [];
        $sql      = "SELECT * FROM eskaerak";
        $result   = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $eskaera = new Eskaera(
                    $row['id'],
                    $row['erabiltzailea'],
                    $row['pieza'],
                    $row['kantitatea'],
                    $row['prezioTotala']
                );
                $eskaerak[] = $eskaera;
            }
        }
        return $eskaerak;
    }
    public static function erosketa($conn, $erabiltzailea, $pieza, $kantitatea, $prezioTotala)
    {
        $stmt = $conn->prepare("INSERT INTO eskaerak(erabiltzailea, pieza, kantitatea, prezioTotala) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssid", $erabiltzailea, $pieza, $kantitatea, $prezioTotala);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea eskaera sortzean: " . $stmt->error);
            return false;
        }
    }

    public static function stockaEzabatu($conn, $pieza_id, $kantitatea)
    {
        $stmt = $conn->prepare("UPDATE piezak SET stocka = stocka - ? WHERE id = ?;");
        $stmt->bind_param("ii", $kantitatea, $pieza_id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea stocka ezabatzean: " . $stmt->error);
            return false;
        }
    }

    public static function itzuliStockera($conn, $pieza_id, $pieza, $kantitatea)
    {
        $stmt = $conn->prepare("UPDATE piezak SET stocka = stocka + ? WHERE id = ?;");
        $stmt->bind_param("ii", $kantitatea, $pieza_id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea stocka gehitzean: " . $stmt->error);
            return false;
        }
    }

    public static function ezabatu($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM eskaerak WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea eskaera ezabatzean: " . $stmt->error);
            return false;
        }
    }
}
