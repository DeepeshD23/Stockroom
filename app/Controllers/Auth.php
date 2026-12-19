<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        return $this->identity ? redirect()->to('/') : $this->page('login', 'Sign in');
    }

    public function login()
    {
        $key = 'login_' . hash('sha256', $this->request->getIPAddress());
        if (! service('throttler')->check($key, 12, 60)) {
            return $this->error('login', 'Too many attempts. Please wait a minute and try again.');
        }

        $user = $this->db->table('users')->where(['username' => $this->field('username'), 'active' => 1])
            ->get()->getRowArray();
        $password = $this->request->getPost('password');
        if (! $user || ! is_string($password) || strlen($password) > 72 || ! password_verify($password, $user['password_hash'])) {
            return $this->error('login', 'Incorrect username or password, or account disabled.');
        }

        session()->regenerate(true);
        service('security')->generateHash();
        session()->set(['user_id' => $user['id'], 'version' => $user['session_version']]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }

    public function account()
    {
        return $this->page('account', 'My account');
    }

    public function password()
    {
        $id = $this->identity->user['id'];
        $user = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        $current = $this->request->getPost('current');
        $new = $this->request->getPost('password');
        if (! is_string($current) || ! password_verify($current, $user['password_hash'])) {
            return $this->error('account', 'Current password is incorrect.');
        }
        if (! is_string($new) || strlen($new) < 8 || strlen($new) > 72 || str_contains($new, "\0")
            || $new !== $this->request->getPost('confirm') || $new === $current) {
            return $this->error('account', 'Use a different password of 8–72 bytes and confirm it correctly.');
        }

        $this->db->table('users')->where(['id' => $id, 'session_version' => session('version')])
            ->set('session_version', 'session_version + 1', false)
            ->update(['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        if ($this->db->affectedRows() !== 1) {
            return $this->error('account', 'Password could not be saved.');
        }

        session()->remove(['user_id', 'version']);
        session()->regenerate(true);

        return redirect()->to('login')->with('success', 'Password changed. Sign in with your new password.');
    }
}
