<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function index()
    {
        $session = session();

        if ($session->get('is_logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $email = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');
        $role = trim((string) $this->request->getPost('role'));

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Completa correo y contraseña.');
        }

        $allowedRoles = ['Admin', 'Maestro', 'Empleado', 'Estudiante'];

        if ($role !== '' && ! in_array($role, $allowedRoles, true)) {
            return redirect()->back()->withInput()->with('error', 'Rol no válido.');
        }

        $db = db_connect();
        $user = $db->table('usuarios u')
            ->select('u.usuario_id, u.email, u.password_hash, u.estado, r.nombre_rol')
            ->join('roles r', 'r.rol_id = u.rol_id', 'left')
            ->where('u.email', $email)
            ->get()
            ->getRowArray();

        if (! $user || empty($user['password_hash']) || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Credenciales incorrectas.');
        }

        $actualRole = (string) ($user['nombre_rol'] ?? '');

        // Trust the role selected by the user in the form when provided.
        $sessionRole = $role !== '' ? $role : $actualRole;

        // Ensure the effective role is valid.
        if ($sessionRole === '' || ! in_array($sessionRole, $allowedRoles, true)) {
            return redirect()->back()->withInput()->with('error', 'El usuario no tiene un rol válido asignado.');
        }

        // We no longer enforce that the selected role must match the DB role.
        $impersonate = false;

        session()->set([
            'is_logged_in' => true,
            'user_email' => $user['email'],
            // user_role is the role the session will act as (may be assumed by Admin)
            'user_role' => $sessionRole,
            'user_db_role' => $actualRole,
            'admin_impersonate' => $impersonate,
        ]);

        $perfilId = $this->resolvePerfilId($email, $sessionRole);
        if ($perfilId !== null) {
            session()->set('perfil_id', $perfilId);
        }

        session()->set('user_display_name', $this->resolveUserDisplayNameFromDatabase($email, $impersonate ? $actualRole : $sessionRole));

        return match ($actualRole) {
            'Admin' => redirect()->to(base_url('dashboard?role=admin')),
            'Maestro' => redirect()->to(base_url('dashboard?role=maestro')),
            'Empleado' => redirect()->to(base_url('dashboard?role=empleado')),
            default => redirect()->to(base_url('dashboard?role=estudiante')),
        };
    }

    private function resolvePerfilId(string $email, string $role): ?int
    {
        try {
            $db = db_connect();

            return match ($role) {
                'Estudiante' => (int) ($db->table('usuarios u')
                    ->select('e.estudiante_id')
                    ->join('estudiantes e', 'e.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['estudiante_id'] ?? 0) ?: null,
                'Maestro' => (int) ($db->table('usuarios u')
                    ->select('m.maestro_id')
                    ->join('maestros m', 'm.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['maestro_id'] ?? 0) ?: null,
                'Empleado' => (int) ($db->table('usuarios u')
                    ->select('p.empleado_id')
                    ->join('personal_administrativo p', 'p.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['empleado_id'] ?? 0) ?: null,
                default => null,
            };
        } catch (\Throwable) {
            return null;
        }
    }

    public function logout()
    {
        // Remove any leftover flashdata that could influence redirects
        $sess = session();
        foreach (['error', 'success', 'reset_link'] as $k) {
            if ($sess->getFlashdata($k) !== null) {
                $sess->remove($k);
            }
        }

        // Destroy full session and redirect to login explicitly
        $sess->destroy();

        return redirect()->to(base_url('login'));
    }

    public function forgotPassword(): string
    {
        return view('auth/forgot_password');
    }

    public function sendPasswordReset()
    {
        $email = (string) $this->request->getPost('email');

        if ($email === '') {
            return redirect()->back()->withInput()->with('error', 'Ingresa tu correo.');
        }

        $db = db_connect();
        $user = $db->table('usuarios')->where('email', $email)->get()->getRowArray();

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'No existe un usuario registrado con ese correo.');
        }

        // Build a simple reset URL that opens the reset form (no verification code per request)
        $registeredEmail = (string) $user['email'];
        $resetUrl = base_url('reset-password?email=' . urlencode($registeredEmail));

        $subject = 'Recuperar contraseña - Tutor IA';
        $message = "Hola,\n\nPara restablecer tu contraseña haz clic en el siguiente enlace:\n\n{$resetUrl}\n\nSi no solicitaste esto, ignora este correo.";

        $emailService = \Config\Services::email();
        $emailService->setTo($registeredEmail);
        $emailService->setFrom(env('email.fromEmail', 'no-reply@localhost'), env('email.fromName', 'Tutor IA'));
        $emailService->setSubject($subject);
        $emailService->setMessage($message);

        try {
            $sent = $emailService->send();
        } catch (\Throwable $e) {
            $sent = false;
            log_message('error', 'Error al enviar email de recuperación: ' . $e->getMessage());
        }

        if (! $sent) {
            // If mail can't be sent (dev env), log and expose link via flashdata for testing.
            log_message('info', 'Password reset link for ' . $registeredEmail . ': ' . $resetUrl);
            session()->setFlashdata('error', 'No se pudo enviar el correo. Revisa la configuración SMTP/Mail del servidor.');
            session()->setFlashdata('reset_link', $resetUrl);
        } else {
            session()->setFlashdata('success', 'Se ha enviado un correo con instrucciones para recuperar tu contraseña.');
        }

        return redirect()->to(base_url('login'));
    }

    public function resetPassword()
    {
        $email = (string) $this->request->getGet('email');

        if ($email === '') {
            return redirect()->to(base_url('login'))->with('error', 'Falta el correo electrónico.');
        }

        return view('auth/reset_password', ['email' => $email]);
    }

    public function updatePassword()
    {
        $email = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        if ($email === '' || $password === '' || $passwordConfirm === '') {
            return redirect()->back()->withInput()->with('error', 'Completa todos los campos.');
        }

        if ($password !== $passwordConfirm) {
            return redirect()->back()->withInput()->with('error', 'Las contraseñas no coinciden.');
        }

        if (mb_strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'La contraseña debe tener al menos 6 caracteres.');
        }

        $db = db_connect();
        $builder = $db->table('usuarios');
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $builder->where('email', $email)->update(['password_hash' => $hashed]);

        session()->setFlashdata('success', 'Contraseña restablecida correctamente. Puedes iniciar sesión.');

        return redirect()->to(base_url('login'));
    }
}