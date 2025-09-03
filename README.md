# 📁 Sistema de Cadastro de Clientes

Projeto desenvolvido como parte da disciplina de Programação Web,
utilizando tecnologias modernas para criar um sistema completo de
gerenciamento de clientes.

## 🛠 Tecnologias Utilizadas

-   **HTML5 & CSS3** --- Estrutura e estilo das páginas\
-   **Bootstrap** --- Framework responsivo para layout moderno\
-   **PHP** --- Lógica de backend e integração com o banco de dados\
-   **MySQL** --- Armazenamento dos dados dos clientes\
-   **Apache** --- Servidor local para execução do projeto (via XAMPP ou
    similar)

## 📋 Funcionalidades

### ✅ Cadastro de Clientes

-   Formulário com campos obrigatórios (nome, cpf, e-mail, , data de nascimento.)\
-   Validação de dados no frontend e backend\
-   Inserção dos dados no banco de forma segura

### 📄 Listagem de Clientes

-   Exibição dos clientes cadastrados em tabela\
-   Botões para editar ou excluir cada cliente\
-   Interface amigável e responsiva

### ✏️ Edição de Clientes

-   Formulário pré-preenchido com os dados atuais\
-   Atualização dos dados no banco após submissão

### 🗑️ Exclusão de Clientes

-   Confirmação antes da exclusão\
-   Remoção definitiva do registro no banco de dados

## 🗃 Estrutura do Banco de Dados

``` sql
CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telefone VARCHAR(20),
  data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🚀 Como Executar o Projeto

1.  Clone o repositório:

    ``` bash
    git clone https://github.com/AlexSantos18/PHP.git
    ```
    

2.  Importe o banco de dados `clientes.sql` no MySQL\

3.  Configure o servidor Apache (XAMPP ou similar)\

4.  Acesse o sistema via navegador:

        http://localhost/meu-projeto/

## 📚 Objetivo Acadêmico

Este projeto tem como finalidade aplicar os conceitos de desenvolvimento
web aprendidos em sala de aula, integrando frontend, backend e banco de
dados em um sistema funcional e escalável.
