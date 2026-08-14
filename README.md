# 🚀 Desafio Estágio PHP - Laravel (Transações Financeiras)

Este projeto foi desenvolvido como parte de um desafio técnico para uma vaga de estágio em PHP com Laravel. Trata-se de um sistema web (CRUD) para gerenciamento de transações financeiras, contemplando autenticação de usuários, validação de formulários, upload de arquivos e exclusão lógica de registros no banco de dados.

## 📋 Funcionalidades Atendidas

- [x] **Autenticação:** Sistema de login simples protegido (acesso restrito a usuários cadastrados).
- [x] **Listagem (Read):** Tabela contendo todas as transações, exibindo Data/Hora e Valor, com layout responsivo.
- [x] **Visualização Detalhada:** Modal/Página para exibir todos os dados de uma transação específica, incluindo link para abrir o comprovante.
- [x] **Cadastro (Create):** Formulário de registro com campos validados, incluindo upload de documento (PDF, JPG, PNG).
- [x] **Edição (Update):** Formulário preenchido dinamicamente para alteração de informações e atualização de status (Em processamento, Aprovada, Negada).
- [x] **Exclusão (Delete):** Ação com alerta de confirmação em JavaScript e exclusão lógica nativa (*Soft Deletes*) no banco de dados.

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8+ com Framework Laravel
- **Frontend:** Laravel Blade, Tailwind CSS e Alpine.js (via pacote Laravel Breeze)
- **Banco de Dados:** MySQL
- **Gerenciador de Pacotes:** Composer (PHP) e NPM (Node.js)

---

## ⚙️ Como executar o projeto localmente

Siga o passo a passo abaixo para clonar e rodar o projeto em sua máquina.

### Pré-requisitos
Certifique-se de ter instalado em sua máquina:
* PHP (e um servidor local como XAMPP ou Laragon)
* Composer
* Node.js e NPM
* MySQL

### Passo 1: Clonar o repositório
```bash
git clone [https://github.com/fabianoborges/desafiotecnico.git](https://github.com/fabianoborges/desafiotecnico.git)
cd desafiotecnico
```

### Passo 2: Instalar as dependências do PHP e do Node
```bash
composer install
npm install
npm run build
```

### Passo 3: Configurar o ambiente (.env)
Faça uma cópia do arquivo de ambiente de exemplo:
```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure a conexão com o seu banco de dados MySQL local. (Exemplo padrão XAMPP):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=transacoes_financeiras
DB_USERNAME=root
DB_PASSWORD=
```

Gere a chave de segurança da aplicação:
```bash
php artisan key:generate
```

### Passo 4: Criar o banco de dados e popular as tabelas
Certifique-se de criar um banco de dados chamado `transacoes_financeiras` no seu MySQL (via phpMyAdmin ou terminal). Em seguida, rode as migrações e o seeder para criar as tabelas e o usuário padrão:
```bash
php artisan migrate --seed
```

### Passo 5: Criar o link simbólico para os uploads
Como o sistema permite o upload de comprovantes em PDF/Imagens, é necessário criar o atalho para a pasta pública:
```bash
php artisan storage:link
```

### Passo 6: Iniciar o servidor
Ligue o servidor embutido do Laravel:
```bash
php artisan serve
```

Acesse no seu navegador: `http://localhost:8000`

---

## 🔐 Acesso ao Sistema (Usuário de Teste)

Para testar o sistema, utilize as credenciais abaixo (geradas automaticamente pelo DatabaseSeeder):

* **E-mail:** `estagio@teste.com`
* **Senha:** `senha123`

---

## 🎥 Demonstração em Vídeo

[Clique aqui para assistir ao vídeo de demonstração do sistema funcionando](https://youtu.be/TbTi0euBIHI)
