<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles the login form submission, 
     * validating the provided email and password. 
     * If the credentials are valid, the user is logged in and redirected to the home page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->hasValue('submit')) {
            $email = trim((string) $request->value('email'));
            $password = (string) $request->value('password');

            $logged = $this->app->getAuthenticator()->login($email, $password);
            if ($logged) {
                return $this->redirect($this->url('home.index'));
            }
        }

        $message = $logged === false ? 'Nesprávny e-mail alebo heslo.' : null;
        return $this->html(compact('message'));
    }

    /**
     * Summary of register
     * 
     * This action handles the registration of a new user. It processes the registration form submission, 
     * validating the input fields such as name, surname, email, and password. If the input is valid and the email is not already registered, 
     * it creates a new user record in the database, hashes the password, and logs in the user automatically.
     * @param Request $request
     * @return ViewResponse|\Framework\Http\Responses\RedirectResponse
     */
    public function register(Request $request): Response
    {
        $message = null;

        if ($request->hasValue('submit')) {
            $name = trim((string) $request->value('name'));
            $surname = trim((string) $request->value('surname'));
            $email = trim((string) $request->value('email'));
            $password = (string) $request->value('password');

            $isValidEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && preg_match('#@(?:[a-z0-9-]+\.)?(uniza\.sk|example\.com)$#i', $email) === 1;
            if ($name === '' || $surname === '' || !$isValidEmail || strlen($password) < 6) {
                $message = 'Vyplň meno, priezvisko, platný e-mail a heslo (min. 6 znakov).';
            } elseif (!empty(User::getAll('email = ?', [$email]))) {
                $message = 'Tento e-mail je už zaregistrovaný.';
            } else {
                $user = new User();
                $user->setName($name);
                $user->setSurname($surname);
                $user->setEmail($email);
                $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
                $user->setRole('user');
                $user->save();

                $this->app->getAuthenticator()->login($email, $password);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}
