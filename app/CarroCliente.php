<?php
 
require_once 'Conexao.php';
 
/**
 * Classe CarroCliente
 * Representa a tabela carro_cliente (Carros dos clientes para customização).
 */
class CarroCliente {
    // ATRIBUTOS PRIVADOS (Encapsulamento)
    private $id_carro_cli;
    private $id_usuario; // Chave estrangeira
    private $marca;
    private $modelo;
    private $ano;
    private $cor;
 
    private $pdo;
 

    // --- GETTERS E SETTERS ---
    // (Incluir todos os getters e setters aqui)
    public function getIdCarroCli() { return $this->id_carro_cli; }
    public function setIdCarroCli($id) { $this->id_carro_cli = $id; }
 
    public function getIdUsuario() { return $this->id_usuario; }
    public function setIdUsuario($id_usuario) { $this->id_usuario = $id_usuario; }
 
    // ... Outros getters e setters ...
 
 
    // --- FUNÇÕES DE CRUD ---
 
    /** INCLUSÃO (CREATE) - Cadastra um carro do cliente para customização */
    public function inserir() {
        $sql = "INSERT INTO carro_cliente (id_usuario, marca, modelo, ano, cor)
                VALUES (:id_usuario, :marca, :modelo, :ano, :cor)";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id_usuario', $this->id_usuario);
            $stmt->bindValue(':marca', $this->marca);
            $stmt->bindValue(':modelo', $this->modelo);
            $stmt->bindValue(':ano', $this->ano);
            $stmt->bindValue(':cor', $this->cor);
            return $stmt->execute();
        } catch (PDOException $e) { return false; }
    }
 
    /** LISTAGEM (READ) - Lista todos os carros de um cliente específico */
    public function listarPorUsuario($id_usuario) {
        $sql = "SELECT * FROM carro_cliente WHERE id_usuario = :id_usuario ORDER BY modelo ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id_usuario', $id_usuario);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
    /** EXCLUSÃO (DELETE) - Remove um carro do cliente */
    public function excluir() {
        $sql = "DELETE FROM carro_cliente WHERE id_carro_cli = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $this->id_carro_cli);
            return $stmt->execute();
        } catch (PDOException $e) { return false; }
    }
   
    // TODO: Adicionar o método 'atualizar()' para Alteração
}
?>