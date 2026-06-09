<?php

class UserModel
{
    /**
     * ユーザーデータ保存先
     */
    private static string $file = 'user.json';

    /**
     * JSONからユーザー一覧を取得
     */
    private static function loadUsers(): array
    {
        if (!file_exists(self::$file)) {
            return [];
        }

        $json = file_get_contents(self::$file);

        $users = json_decode($json, true);

        return $users ?? [];
    }

    /**
     * JSONへ保存
     */
    private static function saveUsers(array $users): bool
    {
        $json = json_encode(
            $users,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        return file_put_contents(self::$file, $json) !== false;
    }

    /**
     * メールアドレスで検索
     */
    public static function findByEmail(string $email): ?array
    {
        $users = self::loadUsers();

        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }

        return null;
    }

    /**
     * 新規登録
     */
    public static function register(
        string $username,
        string $email,
        string $password
    ): array {

        // ユーザー名
        if (empty($username)) {
            return [
                'success' => false,
                'message' => 'ユーザー名を入力してください'
            ];
        }

        // メール
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'メールアドレス形式が正しくありません'
            ];
        }

        // パスワード
        if (strlen($password) < 6) {
            return [
                'success' => false,
                'message' => 'パスワードは6文字以上にしてください'
            ];
        }

        // 重複チェック
        if (self::findByEmail($email)) {
            return [
                'success' => false,
                'message' => '既に登録されているメールアドレスです'
            ];
        }

        $users = self::loadUsers();

        $users[] = [
            'id' => uniqid(),
            'username' => $username,
            'email' => $email,

            // ハッシュ化して保存
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),

            'created_at' => date('Y-m-d H:i:s')
        ];

        self::saveUsers($users);

        return [
            'success' => true,
            'message' => '登録完了'
        ];
    }

    /**
     * ログイン認証
     */
    public static function authenticate(
        string $email,
        string $password
    ): ?array {

        $user = self::findByEmail($email);

        if (!$user) {
            return null;
        }

        if (!password_verify(
            $password,
            $user['password']
        )) {
            return null;
        }

        // パスワードは返さない
        unset($user['password']);

        return $user;
    }
}