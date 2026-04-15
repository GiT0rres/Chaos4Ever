
---

# 📌 Chaos4Ever

> Plataforma web com autenticação de usuários desenvolvida em Laravel e hospedada na nuvem.

---

## 📖 Sobre o Projeto

O **Chaos4Ever** é uma aplicação web construída com o framework **Laravel**, focada em fornecer um sistema sólido de autenticação de usuários. A aplicação permite o registro e acesso seguro, servindo como base para sistemas maiores que exigem controle de usuários.

A plataforma está hospedada em ambiente cloud, garantindo alta disponibilidade, segurança e facilidade de escalabilidade.

🔗 **Acesse o sistema:**
[https://chaos4ever-main-degmwt.free.laravel.cloud/register](https://chaos4ever-main-degmwt.free.laravel.cloud/register)

---

## ✨ Funcionalidades

* 🔐 Cadastro de usuários
* 🔑 Autenticação (login/logout)
* 🛡️ Proteção contra CSRF
* 🔒 Armazenamento seguro de senhas (hash)
* 🌐 Interface web responsiva
* ☁️ Deploy em ambiente cloud

---

## 🧰 Tecnologias Utilizadas

| Tecnologia       | Descrição           |
| ---------------- | ------------------- |
| PHP              | Linguagem principal |
| Laravel          | Framework backend   |
| Blade            | Template engine     |
| SQLite           | Banco de dados      |
| Laravel Cloud    | Hospedagem e deploy |

---

## 🚀 Como Utilizar

### 1. Cadastro

Acesse a página de registro e preencha os dados:

* Nome
* Email
* Senha
* Confirmação de senha

### 2. Autenticação

Após o cadastro, utilize suas credenciais para acessar o sistema.

---

## ⚙️ Ambiente de Desenvolvimento

### Pré-requisitos

* PHP >= 8.3
* Composer
* Banco de dados (SQLite)

---

### 🔧 Instalação

```bash
# Clone o repositório
git clone <URL_DO_REPOSITORIO>

# Acesse o diretório
cd chaos4ever

# Instale as dependências
composer install

# Configure o ambiente
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate

# Configure o banco no .env

# Execute as migrations
php artisan migrate

# Inicie o servidor
php artisan serve
```

---

## 📁 Estrutura do Projeto

```
app/            # Lógica da aplicação
routes/         # Definição de rotas
resources/      # Views (Blade), CSS, JS
database/       # Migrations e seeders
public/         # Arquivos públicos
```

---

## 🔐 Segurança

O projeto segue boas práticas de segurança do Laravel:

* Hash de senhas com **bcrypt**
* Proteção contra **CSRF**
* Validação de dados no backend
* Uso de **HTTPS**

---

## ☁️ Deploy

A aplicação está hospedada na **Laravel Cloud**, oferecendo:

* Deploy contínuo
* Escalabilidade automática
* Gerenciamento simplificado
* Infraestrutura otimizada

---

## 📈 Melhorias Futuras

* 📧 Verificação de email
* 🔁 Recuperação de senha
* 📊 Dashboard administrativo
* 🔗 Integração com APIs externas
* 🔐 Login social (Google, GitHub)

---

## 🤝 Contribuição

Contribuições são bem-vindas!

1. Faça um fork do projeto
2. Crie uma branch (`feature/minha-feature`)
3. Commit suas mudanças
4. Abra um Pull Request

---

## 📄 Licença

Este projeto está sob a licença MIT.
Sinta-se livre para usar e modificar.

```
pra rodar:
abra 2 terminais, em cada um rode o comando respectivo:

php artisan serve --host=localhost
npm run dev

versão do Laravel que ta rodando isso: 12.54.0
versão do vite que ta rodando isso: 7.3.1

```
