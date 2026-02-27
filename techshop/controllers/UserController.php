<?php

class UserController
{
    public function register(): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrfToken()) {
                $errors[] = 'Jeton de sécurité invalide.';
            }

            $nom    = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $pass   = $_POST['password'] ?? '';
            $pass2  = $_POST['password_confirm'] ?? '';

            if (empty($nom))    $errors[] = 'Le nom est obligatoire.';
            if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Adresse email invalide.';
            }
            if (strlen($pass) < 6)    $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            if ($pass !== $pass2)      $errors[] = 'Les mots de passe ne correspondent pas.';

            if (empty($errors) && User::findByEmail($email)) {
                $errors[] = 'Cette adresse email est déjà utilisée.';
            }

            if (empty($errors)) {
                User::create($nom, $prenom, $email, $pass);
                setFlash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                redirect('user', 'login');
                return;
            }
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/register.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function login(): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrfToken()) {
                $errors[] = 'Jeton de sécurité invalide.';
            }

            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';

            if (empty($errors)) {
                $user = User::authenticate($email, $pass);
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'     => $user['id'],
                        'nom'    => $user['nom'],
                        'prenom' => $user['prenom'],
                        'email'  => $user['email'],
                        'role'   => $user['role'],
                    ];
                    setFlash('success', 'Connexion réussie. Bienvenue, ' . $user['prenom'] . ' !');
                    redirect('home');
                    return;
                }
                $errors[] = 'Email ou mot de passe incorrect.';
            }
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/login.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        setFlash('success', 'Vous avez été déconnecté.');
        redirect('home');
    }

    public function profile(): void
    {
        requireLogin();

        $user = User::find($_SESSION['user']['id']);
        if (!$user) {
            setFlash('danger', 'Compte introuvable.');
            redirect('home');
            return;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrfToken()) {
                $errors[] = 'Jeton de sécurité invalide.';
            }

            $nom    = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email'] ?? '');

            if (empty($nom)) {
                $errors[] = 'Le nom est obligatoire.';
            }
            if (empty($prenom)) {
                $errors[] = 'Le prénom est obligatoire.';
            }
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Adresse email invalide.';
            }

            if (empty($errors) && $email !== $user['email']) {
                $existing = User::findByEmail($email);
                if ($existing && (int) $existing['id'] !== (int) $user['id']) {
                    $errors[] = 'Cette adresse email est déjà utilisée.';
                }
            }

            if (empty($errors)) {
                User::updateProfile((int) $user['id'], $nom, $prenom, $email);

                $_SESSION['user']['nom'] = $nom;
                $_SESSION['user']['prenom'] = $prenom;
                $_SESSION['user']['email'] = $email;

                $user = User::find($_SESSION['user']['id']);
                setFlash('success', 'Votre compte a été mis à jour.');
                redirect('user', 'profile');
                return;
            }
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/profile.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function changePassword(): void
    {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken()) {
            setFlash('danger', 'Requête invalide.');
            redirect('user', 'profile');
            return;
        }

        $user = User::find((int) $_SESSION['user']['id']);
        if (!$user) {
            setFlash('danger', 'Compte introuvable.');
            redirect('home');
            return;
        }

        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $new2 = $_POST['new_password_confirm'] ?? '';

        if (!password_verify($current, $user['mot_de_passe'])) {
            setFlash('danger', 'Mot de passe actuel incorrect.');
            redirect('user', 'profile');
            return;
        }

        if (strlen($new) < 6) {
            setFlash('danger', 'Le nouveau mot de passe doit contenir au moins 6 caractères.');
            redirect('user', 'profile');
            return;
        }

        if ($new !== $new2) {
            setFlash('danger', 'La confirmation du nouveau mot de passe ne correspond pas.');
            redirect('user', 'profile');
            return;
        }

        if (password_verify($new, $user['mot_de_passe'])) {
            setFlash('danger', 'Le nouveau mot de passe doit être différent de l’ancien.');
            redirect('user', 'profile');
            return;
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        User::updatePassword((int) $user['id'], $hash);

        setFlash('success', 'Mot de passe mis à jour avec succès.');
        redirect('user', 'profile');
    }

    public function orders(): void
    {
        requireLogin();
        $orders = Order::findByUser($_SESSION['user']['id']);

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/orders.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function addresses(): void
    {
        requireLogin();
        $addresses = Address::findByUser($_SESSION['user']['id']);

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/addresses.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function addressForm(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);
        $address = null;
        if ($id > 0) {
            $address = Address::find($id);
            if (!$address || (int) $address['id_utilisateur'] !== (int) $_SESSION['user']['id']) {
                setFlash('danger', 'Adresse introuvable.');
                redirect('user', 'addresses');
                return;
            }
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/address_form.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function addressSave(): void
    {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken()) {
            setFlash('danger', 'Requête invalide.');
            redirect('user', 'addresses');
            return;
        }

        $id         = (int) ($_POST['id'] ?? 0);
        $nom        = trim($_POST['nom'] ?? '');
        $rue        = trim($_POST['rue'] ?? '');
        $complement = trim($_POST['complement'] ?? '');
        $cp         = trim($_POST['code_postal'] ?? '');
        $ville      = trim($_POST['ville'] ?? '');
        $pays       = trim($_POST['pays'] ?? '');

        $errors = [];
        if (empty($nom))  $errors[] = 'Le libellé (ex: Maison, Bureau) est obligatoire.';
        if (empty($rue))  $errors[] = 'La rue est obligatoire.';
        if (empty($cp))   $errors[] = 'Le code postal est obligatoire.';
        if (empty($ville)) $errors[] = 'La ville est obligatoire.';
        if (empty($pays)) $errors[] = 'Le pays est obligatoire.';

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('user', 'address_form', $id ? ['id' => $id] : []);
            return;
        }

        $userId = (int) $_SESSION['user']['id'];
        if ($id > 0) {
            $existing = Address::find($id);
            if (!$existing || (int) $existing['id_utilisateur'] !== $userId) {
                setFlash('danger', 'Adresse introuvable.');
                redirect('user', 'addresses');
                return;
            }
            Address::update($id, $userId, $nom, $rue, $complement ?: null, $cp, $ville, $pays);
            setFlash('success', 'Adresse mise à jour.');
        } else {
            Address::create($userId, $nom, $rue, $complement ?: null, $cp, $ville, $pays);
            setFlash('success', 'Adresse ajoutée.');
        }

        redirect('user', 'addresses');
    }

    public function addressDelete(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            Address::delete($id, (int) $_SESSION['user']['id']);
            setFlash('success', 'Adresse supprimée.');
        }

        redirect('user', 'addresses');
    }

    public function orderDetail(): void
    {
        requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $order = Order::find($id);

        if (!$order || $order['id_utilisateur'] !== $_SESSION['user']['id']) {
            setFlash('danger', 'Commande introuvable.');
            redirect('user', 'orders');
            return;
        }

        $lines = OrderLine::findByOrder($id);

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/user/order_detail.php';
        require BASE_PATH . '/views/layout/footer.php';
    }
}
