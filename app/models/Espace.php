<?php

class Espace
{
    public function __construct(private PDO $pdo){
    }
    public function tous()
    {
        $requete = $this->pdo->query('SELECT id, nom, capacite, tarif_horaire, equipements
                                            FROM espaces
                                            ORDER BY nom');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
    public function tarifHoraireMax()
    {
        $requete = $this->pdo->query('SELECT COALESCE(MAX(tarif_horaire), 0) FROM espaces');
        return $requete->fetchColumn();
    }

    public function capaciteMax()
    {
        $requete = $this->pdo->query('SELECT MAX(capacite) FROM espaces');
        return max(1, (int) $requete->fetchColumn());
    }
}
