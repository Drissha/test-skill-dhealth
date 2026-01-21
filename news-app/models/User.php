<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'users';
    }

    /* =========================
     * AUTHENTICATION
     * ========================= */

    public static function findIdentity($id)
    {
        return static::findOne([
            'id' => $id,
            'status' => 10
        ]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByEmail($email)
    {
        return static::findOne([
            'email' => $email,
            'status' => 10
        ]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(
            $password,
            $this->password_hash
        );
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Cek apakah akun sedang dikunci
     */
    public function isLocked()
    {
        return $this->locked_until !== null && strtotime($this->locked_until) > time();
    }

    /**
     * Catat kegagalan login
     */
    public function recordFailedLogin()
    {
        $this->failed_login_attempts++;

        if ($this->failed_login_attempts >= 5) {
            $this->locked_until = date('Y-m-d H:i:s', strtotime('+5 minutes'));
            $this->failed_login_attempts = 0; // reset setelah lock
        }

        return $this->save(true);
    }

    /**
     * Reset jika login berhasil
     */
    public function resetLoginAttempts()
    {
        $this->failed_login_attempts = 0;
        $this->locked_until = null;
        $this->save(false);
    }


    /* =========================
     * IDENTITY INTERFACE
     * ========================= */

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    /* =========================
     * VALIDATION RULES (GII)
     * ========================= */

    public function rules()
    {
        return [
            [['username', 'email', 'password_hash'], 'required'],
            [['full_name'], 'string', 'max' => 100],
            [['tahun_lahir'], 'string', 'max' => 4],
            ['email', 'email'],
            [['status'], 'integer'],
            [['created_at', 'update_at'], 'safe'],
            [['username'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['failed_login_attempts'], 'integer'],
            [['locked_until'], 'safe'],
        ];
    }


   public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'full_name' => 'Nama Lengkap',
            'email' => 'Email',
            'tahun_lahir' => 'Tahun Lahir',
            'password_hash' => 'Password Hash',
            'auth_key' => 'Auth Key',
            'status' => 'Status',
            'created_at' => 'Created At',
            'update_at' => 'Update At',
            'failed_login_attempts' => 'Failed Login Attempts',
            'locked_until' => 'Locked Until',
        ];
    }

}
