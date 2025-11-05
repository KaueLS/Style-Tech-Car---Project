<?php

/**
 * Classe Helper (Estática)
 * Contém funções utilitárias que podem ser chamadas em qualquer lugar do projeto.
 * Atende ao requisito: Funções (e Classe para organização)
 */
class Helper {

    /**
     * Função para redirecionar o usuário para uma URL.
     * @param string $url O caminho para onde o usuário será enviado.
     */
    public static function redirecionar($url) {
        // Usa a função de cabeçalho (header) para redirecionamento
        header("Location: " . $url);
        exit();
    }

    /**
     * Função para verificar se a requisição é do tipo POST.
     * Atende ao requisito: Realização de requisições via POST/GET
     * @return bool
     */
    public static function isPostRequest() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Função para sanitizar (limpar) uma string de caracteres indesejados.
     * Não estava na lista, mas é útil antes de exibir dados do DB.
     * @param string $string
     * @return string
     */
    public static function sanitizarString($string) {
        // Remove tags HTML e PHP para segurança básica
        return strip_tags($string);
    }

    /**
     * Função para exibir mensagens de erro ou sucesso na tela (usando sessão).
     * @param string $tipo 'sucesso' ou 'erro'
     * @param string $mensagem A mensagem a ser exibida.
     */
    public static function setMensagem($tipo, $mensagem) {
        // Antes de usar isso, inicie a sessão no topo do seu arquivo PHP: session_start();
        $_SESSION['mensagem_' . $tipo] = self::sanitizarString($mensagem);
    }

    /**
     * Função para mostrar e limpar a mensagem de sessão.
     * @param string $tipo 'sucesso' ou 'erro'
     * @return string O HTML da mensagem ou string vazia.
     */
    public static function mostrarMensagem($tipo) {
        $chave = 'mensagem_' . $tipo;
        
        // Verifica se a variável de sessão existe
        if (isset($_SESSION[$chave])) {
            $mensagem = $_SESSION[$chave];
            
            // Limpa a mensagem da sessão para que não apareça novamente
            unset($_SESSION[$chave]);
            
            // Retorna a mensagem formatada (pode ser estilizado com CSS no Front-end)
            $classe_css = ($tipo == 'erro') ? 'alerta-erro' : 'alerta-sucesso';
            return "<div class='{$classe_css}'>" . $mensagem . "</div>";
        }
        
        return "";
    }
}
?>