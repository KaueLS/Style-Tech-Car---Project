<?php

/**
 * Classe Helper (Estática)
 * Contém funções utilitárias que podem ser chamadas em qualquer lugar do projeto.
 */
class Helper
{

    /**
     * Função para redirecionar o usuário para uma URL.
     * @param string $url O caminho para onde o usuário será enviado.
     */
    public static function redirecionar($url)
    {
        header("Location: " . $url);
        exit();
    }

    /**
     * Função para verificar se a requisição é do tipo POST.
     * @return bool
     */
    public static function isPostRequest()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Função para sanitizar (limpar) uma string de caracteres indesejados.
     * @param string $string
     * @return string
     */
    public static function sanitizarString($string)
    {
        return strip_tags($string);
    }

    // --- FUNÇÕES DE MENSAGEM CORRIGIDAS (Compatíveis com o Controller) ---

    /**
     * Salva uma mensagem na sessão para ser exibida na próxima página.
     * (CORREÇÃO: Garante que a sessão esteja iniciada)
     * (CORREÇÃO: Usa uma $chave específica, como 'erro_login' ou 'sucesso_cadastro')
     * * @param string $chave O nome da chave da sessão (ex: 'erro_login')
     * @param string $mensagem A mensagem a ser salva.
     */
    public static function definirMensagem($chave, $mensagem)
    {
        // Garante que a sessão esteja sempre iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION[$chave] = self::sanitizarString($mensagem);
    }

    /**
     * Pega e limpa uma mensagem da sessão.
     * (Esta função é usada no seu login.php para PEGAR a mensagem de erro)
     *
     * @param string $chave A chave da mensagem (ex: 'erro_login')
     * @return string A mensagem, ou string vazia.
     */
    public static function pegarMensagem($chave)
    {
        // Garante que a sessão esteja sempre iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $mensagem = $_SESSION[$chave] ?? ''; // Pega a mensagem
        unset($_SESSION[$chave]); // Limpa a mensagem da sessão

        return $mensagem;
    }
}
?>