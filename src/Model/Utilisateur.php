
<?php
class Utilisateur {
    private int $id;
    private string $motDePasse;
    private string $nom;
    private string $prenom;
    private string $email;
    private bool $estEntreprise;
    private bool $admin;
    private ?int $idEntreprise;

    public function __construct(
        int $id,
        string $motDePasse,
        string $nom,
        string $prenom,
        string $email,
        bool $estEntreprise,
        bool $admin,
        ?int $idEntreprise
    ) {
        $this->id = $id;
        $this->motDePasse = $motDePasse;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->estEntreprise = $estEntreprise;
        $this->admin = $admin;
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
            (bool)$ligne['ADMIN'],
            isset($ligne['ID_2']) ? (int)$ligne['ID_2'] : null
        );
    }

    public function getMotDePasse(): string {
        return $this->motDePasse;
    }

    public function versSession(): array {
        return [
            'ID' => $this->id,
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Email' => $this->email,
            'Est_Entreprise' => $this->estEntreprise,
            'ADMIN' => $this->admin,
            'ID_2' => $this->idEntreprise
        ];
    }
}
