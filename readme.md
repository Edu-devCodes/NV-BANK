# 🏦 NV-BANK

Sistema bancário virtual desenvolvido em PHP e MySQL com foco em segurança, autenticação, transferências financeiras e prevenção a fraudes.

---

## 📖 Sobre o Projeto

O NV-BANK foi meu primeiro grande projeto independente como desenvolvedor.

A ideia surgiu quando comecei a estudar mais profundamente aplicações web, segurança e funcionamento interno dos sistemas. Em vez de focar apenas na interface, decidi criar algo que me obrigasse a entender como um sistema financeiro funciona por trás das telas.

Durante o desenvolvimento, implementei autenticação, gerenciamento de usuários, controle de saldo, transferências, logs de atividades e diversas camadas de segurança.

Embora a interface tenha sido criada durante minha fase inicial de aprendizado e não represente meu padrão atual de desenvolvimento frontend, o projeto continua sendo um dos mais importantes da minha trajetória por representar um grande avanço técnico e de conhecimento.

---

## 🔺 A Trindade dos Projetos

O NV-BANK faz parte de uma arquitetura maior idealizada para funcionar em conjunto.

### 🏦 NV-BANK

Sistema financeiro responsável por usuários, saldos, transferências e operações bancárias.

### 🤖 NV-Antifraude

API inteligente responsável por analisar transações e tentativas de login em tempo real.

O sistema utiliza informações como:

- Valor da transação
- Horário da operação
- Frequência de transações
- Histórico de IP
- Dispositivo utilizado

Com base nesses dados, a IA calcula o risco da operação e pode aprovar ou bloquear automaticamente uma transação.

### 🛒 Marketplace (Em Desenvolvimento)

Projeto de marketplace planejado para utilizar o NV-BANK como gateway de pagamentos.

O objetivo é criar um ecossistema onde:

```txt
Marketplace
     ↓
 NV-BANK
     ↓
NV-Antifraude
```

permitindo transações seguras analisadas automaticamente pela camada antifraude.

---

## ✨ Funcionalidades

- Cadastro de usuários
- Sistema de login
- Autenticação JWT
- Controle de saldo
- Transferências entre usuários
- Histórico de transações
- Sistema de mensagens
- Painel administrativo
- Registro de logs
- Integração com API antifraude
- Verificação de IPs conhecidos
- Verificação de dispositivos conhecidos
- Rate Limiting
- Proteção contra SQL Injection utilizando PDO e Prepared Statements

---

## 🤖 Integração com NV-Antifraude

Antes da conclusão de uma transferência, o sistema envia informações para a API NV-Antifraude.

### Dados analisados

- Valor da transação
- Horário
- Frequência de operações recentes
- Histórico de IP
- Histórico de dispositivo

### Fluxo

```txt
Usuário
   ↓
Solicita transferência
   ↓
Validações locais
   ↓
NV-Antifraude
   ↓
Análise de risco
   ↓
Aprova ou bloqueia
```

---

## 🔒 Segurança

O projeto foi desenvolvido com foco em proteção de dados e integridade das operações.

### Recursos implementados

- JWT Authentication
- Prepared Statements (PDO)
- Proteção contra SQL Injection
- Rate Limiting
- Validação de IP
- Validação de dispositivos
- Logs de atividades
- Integração com sistema antifraude
- Controle de acesso administrativo

---

## 🏗 Tecnologias Utilizadas

### Backend

- PHP
- MySQL
- Composer
- JWT
- Dotenv

### Segurança

- Firebase PHP JWT
- PDO
- Prepared Statements

### Integrações

- NV-Antifraude API

---

## 📸 Demonstração

### Tela de Login

![Login](./github-assets/NV-BANK/login.png)

### Dashboard

![Dashboard](./github-assets/NV-BANK/dashboard-real.png)

### Painel Administrativo

![Admin](./github-assets/NV-BANK/admin-dashboard.png)

### Transferências

![Transferencias](./github-assets/NV-BANK/transactions-history.png)

---

## 🚀 Instalação

### Pré-requisitos

- XAMPP (Apache + MySQL)
- PHP 8+
- Composer
- NV-Antifraude configurado e em execução

---

### 1. Clone o projeto

```bash
git clone https://github.com/Edu-devCodes/NV-BANK.git
```

---

### 2. Instale as dependências

```bash
composer install
```

---

### 3. Mova o projeto para o XAMPP

Copie a pasta do projeto para:

```txt
xampp/htdocs/NV-BANK
```

---

### 4. Crie o banco de dados

No phpMyAdmin, crie um banco chamado:

```sql
nova-bank
```

---

### 5. Importe a estrutura do banco

Importe o arquivo:

```txt
database/nova-bank.sql
```

### Criar usuário administrador

Após importar o banco, registre um usuário normalmente e altere o campo `tipo_usuario` para `admin`.

Exemplo:

```sql
UPDATE usuarios
SET tipo_usuario = 'admin'
WHERE id = 1;

---

### 6. Configure as variáveis de ambiente

Crie um arquivo:

```txt
src/.env
```

Utilize o arquivo `.env.example` como base:


⚠️ A variável `JWT_SECRET` deve possuir o mesmo valor configurado no projeto NV-Antifraude.

---

### 7. Configure o NV-Antifraude

O NV-BANK depende da API NV-Antifraude para realizar análises de login e transações.

Baixe e configure o projeto:

🔗 Repositório:
https://github.com/Edu-devCodes/NV-antifraude

Após a configuração e dentro da pasta server, inicie a API:

```bash
node server.js
```

A API deverá estar disponível em:

```txt
http://localhost:5000
```
---

### 8. Inicie o XAMPP

Ative:

- Apache
- MySQL

---

### 9. Execute o projeto

Acesse:

```txt
http://localhost/NV-BANK/public/login.html
```

---

## ⚠️ Observação

Este projeto foi desenvolvido originalmente como estudo de arquitetura backend, segurança de aplicações e integração entre sistemas.

Por esse motivo, algumas decisões de interface e organização visual refletem meu nível de experiência na época do desenvolvimento.

Atualmente, eu implementaria diversas melhorias visuais e estruturais, mas mantive o projeto próximo de sua versão original por representar um marco importante na minha evolução como desenvolvedor.

---

## 📚 Aprendizados

Durante o desenvolvimento deste projeto aprendi conceitos importantes relacionados a:

- Segurança em aplicações web
- Autenticação JWT
- Integração entre APIs
- Sistemas financeiros
- Consistência em transações
- Modelagem de banco de dados
- Controle de acesso
- Arquitetura backend
- Boas práticas com PDO

---

## 🚧 Melhorias Futuras

- Interface mais moderna
- Sistema de notificações em tempo real
- Autenticação 2FA
- Dashboard administrativo avançado
- Aprendizado contínuo da IA antifraude
- Gateway de pagamentos para integração com marketplace

---

## 👨‍💻 Autor

**Eduardo Souza**

Backend Developer apaixonado por arquitetura de software, segurança de aplicações e desenvolvimento de sistemas.

GitHub:
https://github.com/Edu-devCodes

LinkedIn:
https://www.linkedin.com/in/eduardo-souza-582a2a389

---

⭐ Se este projeto foi interessante para você, considere deixar uma estrela no repositório.