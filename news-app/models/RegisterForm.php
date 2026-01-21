<?php

namespace app\models;

use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public $full_name;
    public $email;
    public $birth_year;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['full_name', 'email', 'birth_year', 'password', 'password_repeat'], 'required'],

            ['email', 'email'],
            ['email', 'unique', 'targetClass' => Users::class, 'message' => 'Email sudah digunakan'],

            ['full_name', 'string', 'min' => 3, 'max' => 100],

            ['birth_year', 'integer', 'min' => 1900, 'max' => date('Y')],

            [
                'password',
                'match',
                'pattern' => '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{12,}$/',
                'message' => 'Password minimal 12 karakter, mengandung 1 huruf kapital, 1 angka, dan 1 simbol'
            ],

            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'full_name' => 'Nama Lengkap',
            'email' => 'Email',
            'birth_year' => 'Tahun Lahir',
            'password' => 'Password',
            'password_repeat' => 'Ulangi Password',
        ];
    }

    public function register()
    {
        if (!$this->validate()) {
            return false;
        }

        $user = new User();
        $user->username = strtolower(str_replace(' ', '.', $this->full_name));
        $user->full_name = $this->full_name;
        $user->email = $this->email;
        $user->tahun_lahir = $this->birth_year;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = 10;

        return $user->save();
    }

}
