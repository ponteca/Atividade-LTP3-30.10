<?php

// Classe base
class Pessoa {
    protected $nome;
    protected $idade;

    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function exibirDados() {
        echo "Nome: {$this->nome}, Idade: {$this->idade}\n";
    }
}

// Servidor herda de Pessoa
class Servidor extends Pessoa {
    protected $salario;
    protected $funcao;

    public function __construct($nome, $idade, $salario, $funcao) {
        parent::__construct($nome, $idade);
        $this->salario = $salario;
        $this->funcao = $funcao;
    }

    public function exibirDados() {
        parent::exibirDados();
        echo "Salário: R$ {$this->salario}, Função: {$this->funcao}\n";}
}

// Professor herda de Servidor
class Professor extends Servidor {
    private $curso;

    public function __construct($nome, $idade, $salario, $funcao, $curso) {
        parent::__construct($nome, $idade, $salario, $funcao);
        $this->curso = $curso;
    }

    public function exibirDados() {
        parent::exibirDados();
        echo "Curso: {$this->curso}\n";
    }
}

// Aluno herda de Pessoa
class Aluno extends Pessoa {
    private $curso;
    private $matricula;

    public function __construct($nome, $idade, $curso, $matricula) {
        parent::__construct($nome, $idade);
        $this->curso = $curso;
        $this->matricula = $matricula;
    }

    public function exibirDados() {
        parent::exibirDados();
        echo "Curso: {$this->curso}, Matricula: {$this->matricula}\n";
    }
}

// Visitante herda de Pessoa
class Visitante extends Pessoa {
    // Nenhum atributo extra
}

// Testando
$prof = new Professor("João", 40, 5000, "Professor","Matemática");
$servidor = new Servidor("Carlos", 35, 3000, "Contador");
$aluno = new Aluno("Maria", 20, "Matemática", "000000");
$visitante = new Visitante("Ana", 28);

$prof->exibirDados();
echo "-----------------\n";
$servidor->exibirDados();
echo "-----------------\n";
$aluno->exibirDados();
echo "-----------------\n";
$visitante->exibirDados();

?>
