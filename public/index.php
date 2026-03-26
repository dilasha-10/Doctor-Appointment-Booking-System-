<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/PatientController.php';
require_once __DIR__ . '/../app/controllers/DoctorController.php';

use Jenssegers\Blade\Blade;

$blade = new Blade(__DIR__ . '/../views', __DIR__ . '/../cache');

//  Helpers
function render($blade, $view, $data = []) {
    echo $blade->render($view, $data);
    exit;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function request_is($path) {
    return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === $path;
}

// ── Current request
$uri    = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];
// Routes
// Home
if ($uri === '/')                             { redirect('/categories'); }

//  Auth (Dev 1)
if ($uri === '/login'           && $method === 'GET')  { render($blade, 'pages.login');          }
if ($uri === '/login'           && $method === 'POST') { login_post($blade);                     }
if ($uri === '/signup'          && $method === 'GET')  { render($blade, 'pages.signup');         }
if ($uri === '/signup'          && $method === 'POST') { signup_post($blade);                    }
if ($uri === '/forgot-password' && $method === 'GET')  { render($blade, 'pages.forgot-password');}
if ($uri === '/forgot-password' && $method === 'POST') { forgot_password_post($blade);           }
if ($uri === '/logout'          && $method === 'GET')  { logout();                               }

//  Patient pages (Dev 3)
if ($uri === '/categories'      && $method === 'GET')  { categories_page($blade);                }
if ($uri === '/dashboard'       && $method === 'GET')  { dashboard_page($blade);                 }
if ($uri === '/booking/confirm' && $method === 'GET')  { booking_confirm_page($blade);           }

//  Doctor pages (Dev 2)
if ($uri === '/doctor/dashboard' && $method === 'GET') { doctor_dashboard_page($blade);          }
if ($uri === '/doctor/profile'   && $method === 'GET') { doctor_profile_page($blade);            }

//  API routes
if ($uri === '/api/categories'   && $method === 'GET') { api_get_categories();                   }
if ($uri === '/api/doctors'      && $method === 'GET') { api_get_doctors();                      }
if ($uri === '/api/appointments' && $method === 'POST'){ api_book_appointment();                 }

// Dynamic API routes
if (preg_match('#^/api/appointments/(\d+)/cancel$#',     $uri, $m) && $method === 'PATCH') { api_cancel_appointment($m[1]);     }
if (preg_match('#^/api/appointments/(\d+)/reschedule$#', $uri, $m) && $method === 'POST')  { api_reschedule_appointment($m[1]); }

// 404
http_response_code(404);
echo $blade->render('pages.404');