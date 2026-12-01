<?php
// Un objet Utilisateur représente un compte de la table Utilisateur.
class Utilisateur {
    private int $id;
    private string $motDePasse;
    private string $nom;
    private string $prenom;
    private string $email;
    private bool $estEntreprise;
    private ?int $idEntreprise;

    public function __construct(int $id, string $motDePasse, string $nom, string $prenom, string $email, bool $estEntreprise, ?int $idEntreprise) {
        $this->id = $id;
        $this->motDePasse = $motDePasse;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->estEntreprise = $estEntreprise;
        $this->idEntreprise = $idEntreprise;
    }

    public static function fromLigne(array $ligne): self {
        return new self(
            (int)$ligne['ID'],
            $ligne['MDP'],
            $ligne['Nom'] ?? '',
            $ligne['Prénom'] ?? '',
            $ligne['Email'],
            (bool)$ligne['Est_Entreprise'],
            isset($ligne['ID_2']) ? (int)$ligne['ID_2'] : null
        );
    }

    public function getMotDePasse(): string { return $this->motDePasse; }


    // Les informations utiles sont conservées en session, pas le hash du mot de passe.
    public function versSession(): array {
        return [
            'ID' => $this->id,
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Email' => $this->email,
            'Est_Entreprise' => $this->estEntreprise,
            'ID_2' => $this->idEntreprise
        ];
    }
}
