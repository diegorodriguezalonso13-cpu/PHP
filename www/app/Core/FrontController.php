<?php

namespace Com\Daw2\Core;

use Com\Daw2\Controllers\CategoriaController;
use Com\Daw2\Controllers\EjerciciosController;
use Com\Daw2\Controllers\PreferenciasController;
use Com\Daw2\Controllers\UsuarioSistemaController;
use Steampixel\Route;

class FrontController
{
    public static function main()
    {
        session_start();
        if (!empty($_SESSION['usuario'])) {
            Route::add(
                '/',
                function () {
                    $controlador = new \Com\Daw2\Controllers\InicioController();
                    $controlador->index();
                },
                'get'
            );
            Route::add(
                '/ejercicio1-strings',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio1Strings();
                },
                'get'
            );
            Route::add(
                '/ejercicio1-cuadrado',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio1cuadrado();
                },
                'get'
            );
            Route::add(
                '/ejercicio2-trabajo',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio2trabajo();
                },
                'get'
            );
            Route::add(
                '/ejercicio3-rectangulo',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio3rectangulo();
                },
                'get'
            );
            Route::add(
                '/ejercicio4-alumno',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio4alumno();
                },
                'get'
            );
            Route::add(
                '/ejercicio5-hotel',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio5hotel();
                },
                'get'
            );
            Route::add(
                '/ejercicio6-circulo',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio6circulo();
                },
                'get'
            );
            Route::add(
                '/ejercicio7-transformar',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio7transformar();
                },
                'get'
            );
            Route::add(
                '/ejercicio8-cifras',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio8cifras();
                },
                'get'
            );
            Route::add(
                '/ejercicio9-cadena',
                function () {
                    $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                    $controlador->ejercicio9cadena();
                },
                'get'
            );
            if (str_contains($_SESSION['permisos']['proveedores'], 'r')) {
                Route::add(
                    '/proveedores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->prepStmt4();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['proveedores'], 'w')) {
                Route::add(
                    '/proveedores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->nuevoProveedor();
                    },
                    'get'
                );
                Route::add(
                    '/proveedores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->doNuevoProveedor();
                    },
                    'post'
                );
                Route::add(
                    '/proveedores/edit/(^[ABEFGHJNW0-9\p{L}]{9}$)',
                    function ($cif) {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->editProveedor($cif);
                    },
                    'get'
                );
                Route::add(
                    '/proveedores/edit/(^[ABEFGHJNW0-9\p{L}]{9}$)',
                    function ($cif) {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->doEditProveedor($cif);
                    },
                    'post'
                );
            }
            if (str_contains($_SESSION['permisos']['proveedores'], 'd')) {
                Route::add(
                    '/proveedores/delete/(^[ABEFGHJNW0-9\p{L}]{9}$)',
                    function ($cif) {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->deleteProveedor($cif);
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['operadores'], 'r')) {
                Route::add(
                    '/ejercicioIf1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf1();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf2();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf3',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf3();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf4',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf4();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf5',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf5();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf6',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf6();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIf7',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicioIf7();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicioIterativo1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicio1();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicio1();
                    },
                    'post'
                );
                Route::add(
                    '/ejercicioIterativo2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicioIterativo2();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicioIterativo2();
                    },
                    'post'
                );
                Route::add(
                    '/ejercicioIterativo3',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicioIterativo3();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo3',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicioIterativo3();
                    },
                    'post'
                );
                Route::add(
                    '/ejercicioIterativo4',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->ejercicioIterativo4();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo4',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->doEjercicioIterativo4();
                    },
                    'post'
                );
                Route::add(
                    '/ejercicioIterativo5',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->ejercicioIterativo5();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo5',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->doEjercicioIterativo5();
                    },
                    'post'
                );
                Route::add(
                    '/ejercicioIterativo8',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->ejercicioIterativo8();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicioIterativo8',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\RegularesController();
                        $controlador->doEjercicioIterativo8();
                    },
                    'post'
                );

                Route::add(
                    '/TrabajadorController',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->testDb();
                    },
                    'get'
                );
                Route::add(
                    '/consultas1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->consultas1();
                    },
                    'get'
                );
                Route::add(
                    '/consultas2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->consultas2();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['trabajadores'], 'r')) {
                Route::add(
                    '/preparedStatement1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->prepStmt1();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['trabajadores'], 'w')) {
                Route::add(
                    '/preparedStatement1/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->nuevoTrabajdor();
                    },
                    'get'
                );
                Route::add(
                    '/preparedStatement1/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->doNuevoTrabajador();
                    },
                    'post'
                );
                Route::add(
                    '/preparedStatement1/edit/([\p{L}0-9_]{4,50})',
                    function ($username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->editTrabajador($username);
                    },
                    'get'
                );
                Route::add(
                    '/preparedStatement1/edit/([\p{L}0-9_]{4,50})',
                    function ($username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->doEditTrabajador($username);
                    },
                    'post'
                );
            }
            if (str_contains($_SESSION['permisos']['trabajadores'], 'd')) {
                Route::add(
                    '/preparedStatement1/delete/([\p{L}0-9_]{4,50})',
                    function ($username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->deleteTrabajador($username);
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'r')) {
                Route::add(
                    '/usuariosSistema',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->prepStmt2();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'w')) {
                Route::add(
                    '/usuariosSistema/edit/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->editUsuario((int)$id);
                    },
                    'get'
                );
                Route::add(
                    '/usuariosSistema/edit/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->doEditUsuario((int)$id);
                    },
                    'post'
                );
                Route::add(
                    '/usuariosSistema/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->nuevoUsuario();
                    },
                    'get'
                );
                Route::add(
                    '/usuariosSistema/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->doNuevoUsuario();
                    },
                    'post'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'd')) {
                Route::add(
                    '/usuariosSistema/delete/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosController();
                        $controlador->deleteUsuario((int)$id);
                    },
                    'get'
                );
            }
            Route::add(
                '/productos',
                function () {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->prepStmt3();
                },
                'get'
            );
            Route::add(
                '/productos/new',
                function () {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->nuevoProducto();
                },
                'get'
            );
            Route::add(
                '/productos/new',
                function () {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->doNuevoProducto();
                },
                'post'
            );
            Route::add(
                '/productos/edit/([0-9]+)',
                function ($id) {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->editarProducto((int)$id);
                },
                'get'
            );
            Route::add(
                '/productos/edit/([0-9]+)',
                function ($id) {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->doEditarProducto((int)$id);
                },
                'post'
            );
            Route::add(
                '/productos/delete/([0-9]+)',
                function ($id) {
                    $controlador = new \Com\Daw2\Controllers\ProductosController();
                    $controlador->eliminarProducto((int)$id);
                },
                'get'
            );
            Route::add(
                '/logout',
                function () {
                    $controlador = new \Com\Daw2\Controllers\UsuariosController();
                    $controlador->logout();
                },
                'get'
            );
            Route::add(
                '/tema',
                function () {
                    $controlador = new \Com\Daw2\Controllers\TemaController();
                    $controlador->tema();
                },
                'get'
            );
            Route::add(
                '/tema',
                function () {
                    $controlador = new \Com\Daw2\Controllers\TemaController();
                    $controlador->guardarTema();
                },
                'post'
            );
            Route::pathNotFound(
                function () {
                    $controller = new \Com\Daw2\Controllers\ErroresController();
                    $controller->error404();
                }
            );
            Route::methodNotAllowed(
                function () {
                    $controller = new \Com\Daw2\Controllers\ErroresController();
                    $controller->error405();
                }
            );
        } else {
            Route::add(
                '/login',
                function () {
                    $controlador = new \Com\Daw2\Controllers\UsuariosController();
                    $controlador->login();
                },
                'get'
            );
            Route::add(
                '/login',
                function () {
                    $controlador = new \Com\Daw2\Controllers\UsuariosController();
                    $controlador->nosequeLogin();
                },
                'post'
            );
            Route::pathNotFound(
                function () {
                    header("Location: /login");
                }
            );
            Route::methodNotAllowed(
                function () {
                    $controller = new \Com\Daw2\Controllers\ErroresController();
                    $controller->error405();
                }
            );
        }

        Route::add(
            '/demo-proveedores',
            function () {
                $controlador = new \Com\Daw2\Controllers\InicioController();
                $controlador->demo();
            },
            'get'
        );

        Route::run();
    }
}
