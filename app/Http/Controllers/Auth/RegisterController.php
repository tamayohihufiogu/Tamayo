<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
     |--------------------------------------------------------------------------
     | Register Controller
     |--------------------------------------------------------------------------
     |
     | This controller handles the registration of new users as well as their
     | validation and creation. By default this controller uses a trait to
     | provide this functionality without requiring any additional code.
     |
     */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Handle a registration request for the application.
     * Sobrescrito para manejar errores de duplicación de manera amigable.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(\Illuminate\Http\Request $request)
    {
        try {
            $this->validator($request->all())->validate();

            event(new \Illuminate\Auth\Events\Registered($user = $this->create($request->all())));

            $this->guard()->login($user);

            if ($response = $this->registered($request, $user)) {
                return $response;
            }

            return $request->wantsJson()
                ? new \Illuminate\Http\JsonResponse([], 201)
                : redirect($this->redirectPath());
        }
        catch (\Illuminate\Database\QueryException $e) {
            // Capturar error de duplicación de email (código 23000 es SQLSTATE para integrity constraint violation)
            if ($e->getCode() == 23000 || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                // Determinar qué campo está duplicado
                $field = 'email';
                $message = 'Este email ya está registrado. Por favor, usa otro email o intenta iniciar sesión.';

                if (strpos($e->getMessage(), 'users_email_unique') !== false ||
                strpos($e->getMessage(), 'email') !== false) {
                    $field = 'email';
                    $message = 'Este email ya está registrado. Por favor, usa otro email o intenta iniciar sesión.';
                }

                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors([
                    $field => $message
                ]);
            }

            // Para otros errores de base de datos, mostrar mensaje genérico
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                'email' => 'Ocurrió un error al procesar tu registro. Por favor, intenta nuevamente.'
            ]);
        }
        catch (\Exception $e) {
            // Capturar cualquier otra excepción
            \Illuminate\Support\Facades\Log::error('Error en registro de usuario', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                'email' => 'Ocurrió un error inesperado. Por favor, intenta nuevamente.'
            ]);
        }
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
