08/10 - BONAAAA que trabalho é esse man AAAAAAAAAA 
aliás esse trabalho é da Nathália

Só pra constar sobre as migrations peguei no site oficial- https://laravel.com/docs/12.x/migrations#generating-migrations
A migration de clientes já existia então só vou alterar o que precisar 
Agora a model de clientes 
Models e Migrations para Clientes e Produtos
Configuração do banco MySQL (sempre foi e será root) vimos na aula
Estrutura de tabelas com campos básicos

ViaCEP
Formulário de cadastro estilizado com Bootstrap
Integração com ViaCEP para preenchimento automático de endereço
Validei os campos únicos 
Testes com Tinker (processo esquisito mas depois que pega é bom)

ADM
Listagem de clientes cadastrados
Cadastro de produtos com upload de imagens
Exibição de produtos na área pública
Dashboard administrativo

Framework PHP
Banco de dados MySQL
Bootstrap 5 para estilização
JavaScript para Integração ViaCEP
Storage System para Upload de imagens

Configuração Inicial do Projeto
composer create-project laravel/laravel gestao_empresarial
cd gestao_empresarial


Models e Migrations
Criação dos models e migrations para clientes e produtos:


php artisan make:model Cliente -m
php artisan make:model Produto -m


Estrutura da tabela clientes:
- nome, sobrenome, cpf (unico), email (unico)
- cep, logradouro, bairro, cidade, uf

Estrutura da tabela produtos:
nome, descricao, preco, imagem 

Implementação do ViaCEP
Integração com a API ViaCEP para preenchimento automático de endereço ao digitar o CEP.

Área Administrativa
Desenvolvimento das views para:
Listagem de clientes (`/admin/clientes`)
Cadastro de produtos (`/admin/produtos/create`)
Dashboard administrativo

Upload de Imagens
Implementação do sistema de upload usando o Storage do Laravel com storage:link.

Fontes de Pesquisa e Referências

Documentação Oficial
 Laravel Documentation - Eloquent ORM
    https://laravel.com/docs/10.x/eloquent
    Como criar Models e trabalhar com banco de dados

 Laravel Documentation - Migrations
    https://laravel.com/docs/10.x/migrations
    Estruturação e criação de tabelas no banco

 Laravel Documentation - Validation
   https://laravel.com/docs/10.x/validation
   Regras de validação como unique, required, email

 Laravel Documentation - File Storage
    https://laravel.com/docs/10.x/filesystem
    Implementação de upload de arquivos e storage link


 ViaCEP - WebService gratuito
   https://viacep.com.br/
   Documentação da API REST para consulta de CEPs
   Implementação em JavaScript para preenchimento automático

 Frontend e Estilização
 Bootstrap 5 Documentation
   https://getbootstrap.com/docs/5.3/forms/overview/
   Estilização de formulários com classes como form-control, mb-3

 Bootstrap 5 Tables
   https://getbootstrap.com/docs/5.3/content/tables/
   Classes para tabelas: table-striped, table-hover

Tutoriais e Exemplos Práticos
 Laravel Daily - Upload Files
   https://laraveldaily.com/post/laravel-upload-file-store-public-disk
   Implementação de upload de imagens

 DigitalOcean - Laravel Storage
   https://www.digitalocean.com/community/tutorials/how-to-set-up-a-laravel-application-with-nginx-on-ubuntu-20-04-pt
   Configuração de storage 

 
Laravel Tinker
    https://laravel.com/docs/10.x/artisan#tinker
    Para testar models e interagir com o banco via CLI



Como Executar o Projeto

1. Clone o repositório
bash
git clone [https://github.com/NatiPaluch/gestaoEmpresarial.git]
cd gestao_empresarial


2. Instale as dependências
bash
composer install


3. Configure o ambiente
bash
cp .env.example .env
php artisan key:generate


4. Configure o banco de dados no .env
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestao_empresarial
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

5. Execute as migrations
bash
php artisan migrate


6. Configure o storage link
bash
php artisan storage:link

7. Execute o servidor
bash
php artisan serve

Projeto acadêmico desenvolvido para fins educacionais, então sem pressão em galera (eu fingindo que alguem vai ver isso além do bona)