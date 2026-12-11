# NEXUS GAMES

Giselle Gomes da Silva

## Descrição do sistema

A Nexus Games é um sistema web de venda de jogos e consoles. O objetivo é oferecer ao cliente uma vitrine online onde ele pode conhecer as ofertas, escolher o que deseja, montar um carrinho e finalizar a compra, recebendo um número de protocolo como comprovante. O sistema permite realizar:

* Consulte o catálogo de jogos, com imagem, descrição, gênero e preço.
* Cadastrar-se e acessar o sistema com usuário e senha.
* Jogos no carrinho, controle a quantidade, adicione e remova itens.
* Finalize a compra escolhendo a forma de pagamento e obtendo o protocolo.

## Principais funcionalidades

* **Vitrine de jogos:** os jogos são carregados do banco de dados, sem necessidade de alteração do código para incluir ou mudar um produto.
* **Cadastro e login:** os dados pessoais (nome, CPF e CEP) ficam separados dos dados de acesso (usuário e senha criptografada).
* **Carrinho de compras:** cada usuário tem seu carrinho salvo no banco, com a quantidade de cada jogo. O preço não é repetido no carrinho, pois é lido na tabela de produtos.
* **Finalização da compra:** cadastre a venda, seus itens, a forma de pagamento (cartão de crédito, PIX ou boleto), o total e o protocolo.

## Informações que precisam ser armazenadas

* **usuarios:** Código, nome completo, CPF (único), CEP, e-mail (único) e dados de verificação do e-mail (confirmado, token em hash, validade).
* **login_usuario:** Código do usuário, nome de usuário (único) e senha em md5. Não guarda CPF.
* **produtos:** Código, nome, preço, descrição, imagem.
* **carrinho:** Código, usuário, jogo e quantidade. Não guarda preço.
* **vendas:** Protocolo, usuário, dados e hora, forma de pagamento e total da compra.

## Modelo Entidade Relacionamento:

![Modelo Conceitual](MODELO_CONCEITUAL.png)

## Modelo Lógico:

![Modelo Lógico](MODELO_LOGICO.png)


## SQL para criação do banco de dados:

CREATE DATABASE IF NOT EXISTS nexus_games;
USE nexus_games;

CREATE TABLE usuarios (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    cep VARCHAR(9) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    email_verificado TINYINT(1) NOT NULL DEFAULT 0,
    token_verificacao VARCHAR(64),
    token_expira DATETIME,
    ultimo_envio DATETIME
);

CREATE TABLE login_usuario (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    conta VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(64) NOT NULL,
    CONSTRAINT fk_login_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(Id) ON DELETE CASCADE
);

CREATE TABLE produtos (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255)
);

CREATE TABLE carrinho (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_carrinho_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(Id) ON DELETE CASCADE,
    CONSTRAINT fk_carrinho_produto FOREIGN KEY (produto_id) REFERENCES produtos(Id) ON DELETE CASCADE
);

CREATE TABLE vendas (
    protocolo INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    compras TEXT,
    pagamento VARCHAR(50),
    total DECIMAL(10,2),
    data_venda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vendas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(Id)
);
