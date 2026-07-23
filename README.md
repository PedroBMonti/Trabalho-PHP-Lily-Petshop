## Autor

**João Pedro Bohrer Monti**

Curso: Sistemas para Internet

Disciplina: POO Web 1

Universidade Federal de Santa Maria - UFSM

---
# Trabalho PHP - Lily Petshop

Aluno: João Pedro Bohrer Monti

Projeto desenvolvido para a disciplina de **Programação Web em PHP**.

O sistema representa um Pet Shop e permite que usuários cadastrados realizem o gerenciamento de seus próprios pets.

## Objetivo

O objetivo do trabalho é desenvolver uma aplicação web em PHP integrada a um banco de dados MySQL, utilizando autenticação de usuários, sessões, chave estrangeira e operações de CRUD.

## Funcionalidades

- Cadastro de usuários
- Login e logout
- Senha armazenada de forma criptografada
- Controle de acesso por sessão
- Exibição do nome do usuário logado
- Cadastro de pets
- Listagem dos pets do usuário
- Edição de pets
- Exclusão de pets
- Máscara de telefone utilizando JavaScript/jQuery
- Associação dos pets ao usuário por chave estrangeira

Cada usuário pode visualizar, editar e excluir somente os pets que cadastrou.

## Banco de dados

O sistema utiliza duas tabelas principais:

### Usuário

- Código do usuário
- Nome
- Senha

### Pet

- Código do pet
- Nome do pet
- Telefone
- Código do usuário

O campo de código do usuário na tabela de pets é utilizado como chave estrangeira, relacionando cada pet ao usuário responsável pelo cadastro.

## Tecnologias utilizadas

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- jQuery
- Bootstrap
- PDO
- XAMPP

## Operações disponíveis

O sistema implementa as quatro operações básicas de um CRUD:

- Create: cadastro de pets
- Read: listagem dos pets
- Update: edição dos dados
- Delete: exclusão dos registros

## Como executar

1. Instale e abra o XAMPP.
2. Inicie os serviços Apache e MySQL.
3. Coloque a pasta do projeto dentro de:

```text
C:\xampp\htdocs
