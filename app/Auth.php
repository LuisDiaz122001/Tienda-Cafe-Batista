<?php
// app/Auth.php
class Auth
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register(string $name, string $email, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, email, password, rol, creado_at) VALUES (:name, :email, :pass, 'cliente', NOW())");
        return $stmt->execute(['name' => $name, 'email' => $email, 'pass' => $hash]);
    }

    public function login(string $email, string $password): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updateProfile(int $id, string $nombre, string $email, ?string $telefono, ?string $direccion, ?string $ciudad, ?string $pais): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET nombre = :nombre, email = :email, telefono = :telefono, direccion = :direccion, ciudad = :ciudad, pais = :pais WHERE id = :id"
        );

        return $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'direccion' => $direccion,
            'ciudad' => $ciudad,
            'pais' => $pais,
            'id' => $id,
        ]);
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        $user = $this->getById($id);
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return false;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
        return $stmt->execute(['password' => $newHash, 'id' => $id]);
    }

    public static function requireAdmin(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['rol'] ?? '') !== 'admin') {
            header('Location: /index.php');
            exit;
        }
    }
}
