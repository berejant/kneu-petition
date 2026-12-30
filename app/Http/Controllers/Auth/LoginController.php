<?php

namespace Kneu\Petition\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Kneu\Petition\Http\Controllers\Controller;
use Kneu\Petition\User;
use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Kneu\Provider as KneuProvider;
use SocialiteProviders\Manager\OAuth2\User as KneuUser;

class LoginController extends Controller implements HasMiddleware
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    public static function middleware(): array
    {
        return [
            new Middleware('guest', except: ['logout']),
        ];
    }

    /**
     * @return KneuProvider
     */
    protected function getProvider()
    {
        // KNEU_REDIRECT_URI може бути не задано або зібрано як "${APP_URL}/login/complete"
        // з APP_URL, що закінчується на "/", тож прибираємо подвійні слеші у шляху
        $redirectUri = preg_replace('~(?<!:)/{2,}~', '/', config('services.kneu.redirect') ?: route('login.complete'));

        return Socialite::driver('kneu')->redirectUrl($redirectUri);
    }

    public function login(Request $request)
    {
        $request->session()->put('url.intended', url()->previous());

        return $this->getProvider()->redirect();
    }

    public function loginComplete(Request $request)
    {
        /** @var KneuUser $kneuUser */
        $kneuUser = $this->getProvider()->user();

        /** @var User $user */
        $user = User::findOrNew($kneuUser->id);
        $user->fill($kneuUser->getRaw());
        $user->saveOrFail();

        Auth::login($user);

        $request->session()->put('userName', $user->getName());

        return redirect()->intended($this->redirectTo);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->flush();

        $request->session()->regenerate();

        return $this->getProvider()->logoutRedirect(url()->previous());
    }

}
