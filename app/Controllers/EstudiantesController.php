<?php

namespace App\Controllers;

use RuntimeException;
use Throwable;

class EstudiantesController extends BaseController
{
    public function index(): string
    {
        return view('estudiantes/index', [
            'students' => $this->fetchStudents(),
            'periods' => $this->fetchPeriods(),
        ]);
    }

    public function create(): string
    {
        return view('estudiantes/form', [
            'student' => $this->emptyStudent(),
            'formAction' => base_url('estudiantes/guardar'),
            'pageTitle' => 'Nuevo estudiante',
            'buttonLabel' => 'Guardar estudiante',
            'isEdit' => false,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->studentRules(true))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $db->transStart();

            $userId = $this->insertUser($db, [
                'email' => $this->request->getPost('email'),
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
                'rol_id' => $this->getRoleId('Estudiante'),
                'estado' => 1,
            ]);

            $db->table('Estudiantes')->insert([
                'usuario_id' => $userId,
                'codigo_estudiantil' => $this->request->getPost('codigo_estudiantil'),
                'nombre' => $this->request->getPost('nombre'),
                'apellido' => $this->request->getPost('apellido'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento') ?: null,
                'estado_academico' => $this->request->getPost('estado_academico') ?: 'Activo',
            ]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo guardar el estudiante.');
            }

            return redirect()->to(base_url('estudiantes'))->with('success', 'Estudiante creado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function edit(int $id)
    {
        $student = $this->findStudent($id);

        if ($student === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'No se encontró el estudiante.');
        }

        $db = db_connect();

        return view('estudiantes/form', [
            'student' => $student,
            'formAction' => base_url('estudiantes/actualizar/' . $id),
            'pageTitle' => 'Editar estudiante',
            'buttonLabel' => 'Actualizar estudiante',
            'isEdit' => true,
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->studentRules(false))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $student = $this->findStudent($id);

            if ($student === null) {
                return redirect()->to(base_url('estudiantes'))->with('error', 'No se encontró el estudiante.');
            }

            $db->transStart();

            $userData = [
                'email' => $this->request->getPost('email'),
            ];

            if ((string) $this->request->getPost('password') !== '') {
                $userData['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT);
            }

            $db->table('Usuarios')
                ->where('usuario_id', (int) $student['usuario_id'])
                ->update($userData);

            $db->table('Estudiantes')
                ->where('estudiante_id', $id)
                ->update([
                    'codigo_estudiantil' => $this->request->getPost('codigo_estudiantil'),
                    'nombre' => $this->request->getPost('nombre'),
                    'apellido' => $this->request->getPost('apellido'),
                    'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento') ?: null,
                    'estado_academico' => $this->request->getPost('estado_academico') ?: 'Activo',
                ]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo actualizar el estudiante.');
            }

            return redirect()->to(base_url('estudiantes'))->with('success', 'Estudiante actualizado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $db = db_connect();
            $student = $this->findStudent($id);

            if ($student === null) {
                return redirect()->to(base_url('estudiantes'))->with('error', 'No se encontró el estudiante.');
            }

            $db->transStart();

            $db->table('Usuarios')
                ->where('usuario_id', (int) $student['usuario_id'])
                ->update(['estado' => 0]);

            $db->table('Estudiantes')
                ->where('estudiante_id', $id)
                ->update(['estado_academico' => 'Inactivo']);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo inactivar el estudiante.');
            }

            return redirect()->to(base_url('estudiantes'))->with('success', 'Estudiante inactivado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->to(base_url('estudiantes'))->with('error', $throwable->getMessage());
        }
    }

    private function studentRules(bool $isCreate): array
    {
        $rules = [
            'email' => 'required|valid_email',
            'codigo_estudiantil' => 'required|min_length[3]|max_length[20]',
            'nombre' => 'required|min_length[2]|max_length[100]',
            'apellido' => 'required|min_length[2]|max_length[100]',
            'fecha_nacimiento' => 'permit_empty|valid_date[Y-m-d]',
            'estado_academico' => 'required|in_list[Activo,Riesgo,Prueba,Inactivo]',
        ];

        $rules['password'] = $isCreate ? 'required|min_length[8]' : 'permit_empty|min_length[8]';

        return $rules;
    }

    private function fetchStudents(): array
    {
        try {
            $db = db_connect();

            return $db->table('Estudiantes e')
                ->select('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido, e.fecha_nacimiento, e.estado_academico, u.email, u.estado as usuario_estado')
                ->join('Usuarios u', 'u.usuario_id = e.usuario_id', 'left')
                ->orderBy('e.estudiante_id', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
            return [
                [
                    'estudiante_id' => 1,
                    'codigo_estudiantil' => 'EST-001',
                    'nombre' => 'Ana',
                    'apellido' => 'Pérez',
                    'fecha_nacimiento' => '2007-05-14',
                    'estado_academico' => 'Activo',
                    'email' => 'ana.perez@demo.com',
                    'usuario_estado' => 1,
                ],
                [
                    'estudiante_id' => 2,
                    'codigo_estudiantil' => 'EST-002',
                    'nombre' => 'Luis',
                    'apellido' => 'Gómez',
                    'fecha_nacimiento' => '2006-08-21',
                    'estado_academico' => 'Riesgo',
                    'email' => 'luis.gomez@demo.com',
                    'usuario_estado' => 1,
                ],
            ];
        }
    }

    private function fetchPeriods(): array
    {
        try {
            $db = db_connect();

            return $db->table('periodos_academicos')
                ->select('periodo_id, nombre_periodo, fecha_inicio, fecha_fin')
                ->orderBy('periodo_id', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
            return [];
        }
    }

    private function findStudent(int $id): ?array
    {
        try {
            $db = db_connect();

            $student = $db->table('Estudiantes e')
                ->select('e.*, u.email, u.usuario_id, u.estado as usuario_estado')
                ->join('Usuarios u', 'u.usuario_id = e.usuario_id', 'left')
                ->where('e.estudiante_id', $id)
                ->get()
                ->getRowArray();

            return $student ?: null;
        } catch (Throwable) {
            foreach ($this->fetchStudents() as $student) {
                if ((int) $student['estudiante_id'] === $id) {
                    $student['usuario_id'] = $id;

                    return $student;
                }
            }

            return null;
        }
    }

    private function emptyStudent(): array
    {
        return [
            'email' => '',
            'codigo_estudiantil' => '',
            'nombre' => '',
            'apellido' => '',
            'fecha_nacimiento' => '',
            'estado_academico' => 'Activo',
        ];
    }

    private function getRoleId(string $roleName): int
    {
        try {
            $db = db_connect();
            $role = $db->table('Roles')->select('rol_id')->where('nombre_rol', $roleName)->get()->getRowArray();

            return (int) ($role['rol_id'] ?? 3);
        } catch (Throwable) {
            return 3;
        }
    }

    private function insertUser($db, array $data): int
    {
        $db->table('Usuarios')->insert($data);

        return (int) $db->insertID();
    }
}