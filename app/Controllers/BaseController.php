<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    protected $helpers = ['url', 'form'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');

        $this->syncAuthenticatedUserDisplayName();
    }

    protected function syncAuthenticatedUserDisplayName(): void
    {
        $session = session();

        if (! $session->get('is_logged_in')) {
            return;
        }

        $email = (string) $session->get('user_email');
        $role = (string) $session->get('user_role');
        $realRole = (string) ($session->get('user_db_role') ?: $role);
        $impersonating = (bool) $session->get('admin_impersonate');

        if ($email === '' || $role === '') {
            return;
        }

        $displayName = $this->resolveUserDisplayNameFromDatabase($email, $impersonating ? $realRole : $role);

        if ($displayName !== '') {
            $session->set('user_display_name', $displayName);
        }
    }

    protected function resolveUserDisplayNameFromDatabase(string $email, string $role): string
    {
        try {
            $db = db_connect();

            return match ($role) {
                'Estudiante' => (string) ($db->table('usuarios u')
                    ->select("TRIM(CONCAT(e.nombre, ' ', e.apellido)) AS nombre_completo", false)
                    ->join('estudiantes e', 'e.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['nombre_completo'] ?? ''),
                'Maestro' => (string) ($db->table('usuarios u')
                    ->select("TRIM(CONCAT(m.nombre, ' ', m.apellido)) AS nombre_completo", false)
                    ->join('maestros m', 'm.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['nombre_completo'] ?? ''),
                'Empleado' => (string) ($db->table('usuarios u')
                    ->select("TRIM(CONCAT(p.nombre, ' ', p.apellido)) AS nombre_completo", false)
                    ->join('personal_administrativo p', 'p.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', $email)
                    ->get()
                    ->getRowArray()['nombre_completo'] ?? ''),
                default => 'Administrador',
            };
        } catch (\Throwable) {
            return '';
        }
    }
}
