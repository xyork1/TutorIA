<?php

namespace App\Controllers;

use RuntimeException;
use Throwable;

class EmpleadosController extends BaseController
{
    public function index()
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        return view('empleados/index', [
            'employees' => $this->fetchEmployees(),
        ]);
    }

    public function create()
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        return view('empleados/form', [
            'employee' => $this->emptyEmployee(),
            'formAction' => base_url('empleados/guardar'),
            'pageTitle' => 'Nuevo empleado',
            'buttonLabel' => 'Guardar empleado',
            'isEdit' => false,
        ]);
    }

    public function store()
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        if (! $this->validate($this->employeeRules(true))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $db->transStart();

            $userId = $this->insertUser($db, [
                'email' => $this->request->getPost('email'),
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
                'rol_id' => $this->getRoleId('Empleado'),
                'estado' => 1,
            ]);

            $db->table('personal_administrativo')->insert([
                'usuario_id' => $userId,
                'documento_identidad' => $this->request->getPost('documento_identidad'),
                'nombre' => $this->request->getPost('nombre'),
                'apellido' => $this->request->getPost('apellido'),
            ]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo guardar el empleado.');
            }

            return redirect()->to(base_url('empleados'))->with('success', 'Empleado creado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function edit(int $id)
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        $employee = $this->findEmployee($id);

        if ($employee === null) {
            return redirect()->to(base_url('empleados'))->with('error', 'No se encontró el empleado.');
        }

        return view('empleados/form', [
            'employee' => $employee,
            'formAction' => base_url('empleados/actualizar/' . $id),
            'pageTitle' => 'Editar empleado',
            'buttonLabel' => 'Actualizar empleado',
            'isEdit' => true,
        ]);
    }

    public function update(int $id)
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        if (! $this->validate($this->employeeRules(false))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $employee = $this->findEmployee($id);

            if ($employee === null) {
                return redirect()->to(base_url('empleados'))->with('error', 'No se encontró el empleado.');
            }

            $db->transStart();

            $userData = [
                'email' => $this->request->getPost('email'),
            ];

            if ((string) $this->request->getPost('password') !== '') {
                $userData['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT);
            }

            $db->table('usuarios')
                ->where('usuario_id', (int) $employee['usuario_id'])
                ->update($userData);

            $db->table('personal_administrativo')
                ->where('empleado_id', $id)
                ->update([
                    'documento_identidad' => $this->request->getPost('documento_identidad'),
                    'nombre' => $this->request->getPost('nombre'),
                    'apellido' => $this->request->getPost('apellido'),
                ]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo actualizar el empleado.');
            }

            return redirect()->to(base_url('empleados'))->with('success', 'Empleado actualizado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function delete(int $id)
    {
        if (session()->get('user_role') !== 'Admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }
        try {
            $db = db_connect();
            $employee = $this->findEmployee($id);

            if ($employee === null) {
                return redirect()->to(base_url('empleados'))->with('error', 'No se encontró el empleado.');
            }

            $db->transStart();

            // Inactivar el usuario asociado; no borrar el registro administrativo
            $db->table('usuarios')
                ->where('usuario_id', (int) $employee['usuario_id'])
                ->update(['estado' => 0]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo inactivar/eliminar el empleado.');
            }

            return redirect()->to(base_url('empleados'))->with('success', 'Empleado inactivado/eliminado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->to(base_url('empleados'))->with('error', $throwable->getMessage());
        }
    }

    private function employeeRules(bool $isCreate): array
    {
        $rules = [
            'email' => 'required|valid_email',
            'documento_identidad' => 'required|min_length[4]|max_length[20]',
            'nombre' => 'required|min_length[2]|max_length[100]',
            'apellido' => 'required|min_length[2]|max_length[100]',
        ];

        $rules['password'] = $isCreate ? 'required|min_length[8]' : 'permit_empty|min_length[8]';

        return $rules;
    }

    private function fetchEmployees(): array
    {
        try {
            $db = db_connect();

            return $db->table('personal_administrativo p')
                ->select('p.empleado_id, p.documento_identidad, p.nombre, p.apellido, u.email, u.estado as usuario_estado')
                ->join('usuarios u', 'u.usuario_id = p.usuario_id', 'left')
                ->orderBy('p.empleado_id', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
            return [];
        }
    }

    private function findEmployee(int $id): ?array
    {
        try {
            $db = db_connect();

            $employee = $db->table('personal_administrativo p')
                ->select('p.*, u.email, u.usuario_id, u.estado as usuario_estado')
                ->join('usuarios u', 'u.usuario_id = p.usuario_id', 'left')
                ->where('p.empleado_id', $id)
                ->get()
                ->getRowArray();

            return $employee ?: null;
        } catch (Throwable) {
            return null;
        }
    }

    private function emptyEmployee(): array
    {
        return [
            'email' => '',
            'documento_identidad' => '',
            'nombre' => '',
            'apellido' => '',
        ];
    }

    private function getRoleId(string $roleName): int
    {
        try {
            $db = db_connect();
            $role = $db->table('roles')->select('rol_id')->where('nombre_rol', $roleName)->get()->getRowArray();

            return (int) ($role['rol_id'] ?? 4);
        } catch (Throwable) {
            return 4;
        }
    }

    private function insertUser($db, array $data): int
    {
        $db->table('usuarios')->insert($data);

        return (int) $db->insertID();
    }
}
