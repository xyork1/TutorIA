<?php

namespace App\Controllers;

use Throwable;

class ProfileController extends BaseController
{
    public function index()
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        // Admin can inspect other users' profiles by passing ?usuario_id=NN
        $readonly = false;
        $formAction = base_url('profile/update');

        $requestedUsuarioId = $this->request->getGet('usuario_id');
        if ($requestedUsuarioId !== null && session()->get('user_role') === 'Admin') {
            $profile = $this->loadProfileByUsuarioId((int) $requestedUsuarioId);
            if ($profile === null) {
                return redirect()->to(base_url('dashboard'))->with('error', 'No se encontró el perfil solicitado.');
            }
            // Render in read-only mode for Admin viewing others
            $readonly = true;
            $formAction = '#';
        } else {
            $profile = $this->loadProfile();
            if ($profile === null) {
                return redirect()->to(base_url('dashboard'))->with('error', 'No se pudo cargar tu información de perfil.');
            }
        }

        return view('profile/index', [
            'profile' => $profile,
            'role' => $profile['nombre_rol'] ?? session()->get('user_role'),
            'formAction' => $formAction,
            'readonly' => $readonly,
        ]);
    }

    private function loadProfileByUsuarioId(int $usuarioId): ?array
    {
        try {
            $db = db_connect();

            $user = $db->table('usuarios u')
                ->select('u.usuario_id, u.email, u.estado, u.fecha_creacion, u.foto_perfil_url, r.nombre_rol')
                ->join('roles r', 'r.rol_id = u.rol_id', 'left')
                ->where('u.usuario_id', $usuarioId)
                ->get()
                ->getRowArray();

            if (! $user) {
                return null;
            }

            $profile = $user;
            $profile['perfil_id'] = null;

            $role = (string) ($user['nombre_rol'] ?? '');

            if ($role === 'Estudiante') {
                $student = $db->table('estudiantes e')
                    ->select('e.*')
                    ->where('e.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $student) {
                    return null;
                }

                $profile = array_merge($profile, $student);
                $profile['perfil_id'] = (int) $student['estudiante_id'];
            } elseif ($role === 'Maestro') {
                $teacher = $db->table('maestros m')
                    ->select('m.*')
                    ->where('m.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $teacher) {
                    return null;
                }

                $profile = array_merge($profile, $teacher);
                $profile['perfil_id'] = (int) $teacher['maestro_id'];
            } elseif ($role === 'Empleado') {
                $employee = $db->table('personal_administrativo p')
                    ->select('p.*')
                    ->where('p.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $employee) {
                    return null;
                }

                $profile = array_merge($profile, $employee);
                $profile['perfil_id'] = (int) $employee['empleado_id'];
            }

            return $profile;
        } catch (\Throwable) {
            return null;
        }
    }

    public function update()
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $profile = $this->loadProfile();

        if ($profile === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'No se pudo cargar tu información de perfil.');
        }

        // If the request is only uploading a profile photo (from the small form),
        // handle it separately so we don't require the other profile fields.
        $file = $this->request->getFile('foto_perfil');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                if (! $file->isValid()) {
                    return redirect()->back()->withInput()->with('error', 'Archivo de imagen no válido.');
                }

                // Enforce maximum size 2MB
                $maxBytes = 2 * 1024 * 1024;
                if ($file->getSize() > $maxBytes) {
                    return redirect()->back()->withInput()->with('error', 'La imagen no debe pesar más de 2MB.');
                }

                // Enforce image MIME type
                $mime = $file->getMimeType();
                if (! str_starts_with((string) $mime, 'image/')) {
                    return redirect()->back()->withInput()->with('error', 'Solo se permiten archivos de imagen.');
                }

                $targetDir = FCPATH . 'uploads/profile/';
                if (! is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }

                // remove previous file if exists
                if (! empty($profile['foto_perfil_url'])) {
                    $oldPath = FCPATH . $profile['foto_perfil_url'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $newName = $file->getRandomName();
                $file->move($targetDir, $newName);

                $db = db_connect();
                $db->table('usuarios')
                    ->where('usuario_id', (int) $profile['usuario_id'])
                    ->update(['foto_perfil_url' => 'uploads/profile/' . $newName]);

                session()->set('user_photo', 'uploads/profile/' . $newName);

                return redirect()->to(base_url('profile'))->with('success', 'Foto de perfil actualizada.');
            } catch (\Throwable $t) {
                return redirect()->back()->withInput()->with('error', 'Error al subir la imagen: ' . $t->getMessage());
            }
        }

        $role = (string) session()->get('user_role');
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'permit_empty|min_length[8]',
        ];

        if ($role === 'Estudiante') {
            $rules['codigo_estudiantil'] = 'required|min_length[3]|max_length[20]';
            $rules['nombre'] = 'required|min_length[2]|max_length[100]';
            $rules['apellido'] = 'required|min_length[2]|max_length[100]';
            $rules['fecha_nacimiento'] = 'permit_empty|valid_date[Y-m-d]';
            $rules['estado_academico'] = 'required|in_list[Activo,Riesgo,Prueba,Inactivo]';
        }

        if ($role === 'Maestro' || $role === 'Empleado') {
            $rules['documento_identidad'] = 'required|min_length[4]|max_length[20]';
            $rules['nombre'] = 'required|min_length[2]|max_length[100]';
            $rules['apellido'] = 'required|min_length[2]|max_length[100]';
        }

        if ($role === 'Maestro') {
            $rules['especialidad'] = 'permit_empty|max_length[150]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Revisa los campos del formulario.');
        }

        try {
            $db = db_connect();
            $db->transStart();

            $userData = [
                'email' => $this->request->getPost('email'),
            ];

            if ((string) $this->request->getPost('password') !== '') {
                $userData['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT);
            }

            // Handle profile photo upload if provided
            $file = $this->request->getFile('foto_perfil');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                // Enforce maximum size 2MB
                $maxBytes = 2 * 1024 * 1024;
                if ($file->getSize() > $maxBytes) {
                    return redirect()->back()->withInput()->with('error', 'La imagen no debe pesar más de 2MB.');
                }

                // Enforce image MIME type
                $mime = $file->getMimeType();
                if (! str_starts_with((string) $mime, 'image/')) {
                    return redirect()->back()->withInput()->with('error', 'Solo se permiten archivos de imagen.');
                }

                $targetDir = FCPATH . 'uploads/profile/';
                if (! is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                // remove previous file if exists
                if (! empty($profile['foto_perfil_url'])) {
                    $oldPath = FCPATH . $profile['foto_perfil_url'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $newName = $file->getRandomName();
                $file->move($targetDir, $newName);
                $userData['foto_perfil_url'] = 'uploads/profile/' . $newName;
                // update session with new photo path
                session()->set('user_photo', $userData['foto_perfil_url']);
            }

            $db->table('usuarios')
                ->where('usuario_id', (int) $profile['usuario_id'])
                ->update($userData);

            if ($role === 'Estudiante') {
                $db->table('estudiantes')
                    ->where('estudiante_id', (int) $profile['perfil_id'])
                    ->update([
                        'codigo_estudiantil' => $this->request->getPost('codigo_estudiantil'),
                        'nombre' => $this->request->getPost('nombre'),
                        'apellido' => $this->request->getPost('apellido'),
                        'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento') ?: null,
                        'estado_academico' => $this->request->getPost('estado_academico') ?: 'Activo',
                    ]);
            } elseif ($role === 'Maestro') {
                $db->table('maestros')
                    ->where('maestro_id', (int) $profile['perfil_id'])
                    ->update([
                        'documento_identidad' => $this->request->getPost('documento_identidad'),
                        'nombre' => $this->request->getPost('nombre'),
                        'apellido' => $this->request->getPost('apellido'),
                        'especialidad' => $this->request->getPost('especialidad'),
                    ]);
            } elseif ($role === 'Empleado') {
                $db->table('personal_administrativo')
                    ->where('empleado_id', (int) $profile['perfil_id'])
                    ->update([
                        'documento_identidad' => $this->request->getPost('documento_identidad'),
                        'nombre' => $this->request->getPost('nombre'),
                        'apellido' => $this->request->getPost('apellido'),
                    ]);
            }

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new \RuntimeException('No se pudo actualizar el perfil.');
            }

            session()->set('user_email', $this->request->getPost('email'));
            session()->set('user_display_name', $this->resolveUserDisplayNameFromDatabase((string) $this->request->getPost('email'), $role));

            return redirect()->to(base_url('profile'))->with('success', 'Perfil actualizado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    private function loadProfile(): ?array
    {
        $email = (string) session()->get('user_email');
        $role = (string) session()->get('user_role');

        if ($email === '' || $role === '') {
            return null;
        }

        try {
            $db = db_connect();

            $user = $db->table('usuarios u')
                ->select('u.usuario_id, u.email, u.estado, u.fecha_creacion, u.foto_perfil_url, r.nombre_rol')
                ->join('roles r', 'r.rol_id = u.rol_id', 'left')
                ->where('u.email', $email)
                ->where('r.nombre_rol', $role)
                ->get()
                ->getRowArray();

            if (! $user) {
                return null;
            }

            $profile = $user;
            $profile['perfil_id'] = null;

            if ($role === 'Admin') {
                // Admin has no separate entity table; use the usuario record directly.
                return $profile;
            }

            if ($role === 'Estudiante') {
                $student = $db->table('estudiantes e')
                    ->select('e.*')
                    ->where('e.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $student) {
                    return null;
                }

                $profile = array_merge($profile, $student);
                $profile['perfil_id'] = (int) $student['estudiante_id'];
            } elseif ($role === 'Maestro') {
                $teacher = $db->table('maestros m')
                    ->select('m.*')
                    ->where('m.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $teacher) {
                    return null;
                }

                $profile = array_merge($profile, $teacher);
                $profile['perfil_id'] = (int) $teacher['maestro_id'];
            } elseif ($role === 'Empleado') {
                $employee = $db->table('personal_administrativo p')
                    ->select('p.*')
                    ->where('p.usuario_id', (int) $user['usuario_id'])
                    ->get()
                    ->getRowArray();

                if (! $employee) {
                    return null;
                }

                $profile = array_merge($profile, $employee);
                $profile['perfil_id'] = (int) $employee['empleado_id'];
            }

            return $profile;
        } catch (Throwable) {
            return null;
        }
    }
}
