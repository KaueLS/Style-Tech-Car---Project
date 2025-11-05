<?php
 
require_once 'Conexao.php';
 
/**
 * Classe CarroEstilizado
 * Representa a tabela carro_estilizado (Carros à venda).
 */
class CarroEstilizado {
    // ATRIBUTOS PRIVADOS (Encapsulamento)
    private $id_carro_est;
    private $marca;
    private $modelo;
    private $ano;
    private $tema_estilo;
    private $descricao;
    private $valor;
    private $imagem_url;
    private $disponivel;
 
    private $pdo;
 

 
    // --- GETTERS E SETTERS ---
    // (Incluir todos os getters e setters aqui, seguindo o padrão da classe Usuario)
    public function getIdCarroEst() { return $this->id_carro_est; }
    public function setIdCarroEst($id) { $this->id_carro_est = $id; }
 
    public function getMarca() { return $this->marca; }
    public function setMarca($marca) { $this->marca = $marca; }
 
    // ... Outros getters e setters ...
 
 
    // --- FUNÇÕES DE CRUD ---
 
    /** LISTAGEM (READ) - Lista todos os carros disponíveis para venda */
    public function listarDisponiveis() {
        // Exemplo de listagem com filtro
        $sql = "SELECT * FROM carro_estilizado WHERE disponivel = 1 ORDER BY valor DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
    /** INCLUSÃO (CREATE) - Adiciona um carro estilizado para venda */
    public function inserir() {
        $sql = "INSERT INTO carro_estilizado (marca, modelo, ano, tema_estilo, descricao, valor, imagem_url, disponivel)
                VALUES (:marca, :modelo, :ano, :tema_estilo, :descricao, :valor, :imagem_url, :disponivel)";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':marca', $this->marca);
            $stmt->bindValue(':modelo', $this->modelo);
            $stmt->bindValue(':ano', $this->ano);
            $stmt->bindValue(':tema_estilo', $this->tema_estilo);
            $stmt->bindValue(':descricao', $this->descricao);
            $stmt->bindValue(':valor', $this->valor);
            $stmt->bindValue(':imagem_url', $this->imagem_url);
            $stmt->bindValue(':disponivel', $this->disponivel);
            return $stmt->execute();
        } catch (PDOException $e) { return false; }
    }
 
    /** EXCLUSÃO (DELETE) - Remove um carro da vitrine */
    public function excluir() {
        $sql = "DELETE FROM carro_estilizado WHERE id_carro_est = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $this->id_carro_est);
            return $stmt->execute();
        } catch (PDOException $e) { return false; }
    }
   
    // TODO: Adicionar o método 'atualizar()' para Alteração
}
?>