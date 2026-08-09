# Hospital Management System

A web-based hospital management system I built in March 2024 during my Database Laboratory course, using PHP with MySQL and Bootstrap.

## Features

- **Doctors** — Full CRUD with specialty assignment
- **Nurses** — Full CRUD with role/function assignment and work shift
- **Patients** — Registration with complete address and contact info
- **Specialties** — Register and manage medical specialties linked to doctors
- **Roles** — Register and manage nursing functions linked to nurses

## Tech Stack

- PHP 7+ (MySQLi)
- MySQL / MariaDB
- Bootstrap 5
- HTML5

## Project Structure

```
├── database/
│   └── schema.sql           # Database schema (all tables)
├── view/
│   └── nav.php               # Shared navigation bar
├── conexao.php                # Database connection
├── index.php                  # Home page
├── tela_medico.php            # Doctor registration form
├── alter_medico.php           # List all doctors
├── edit_medico.php            # Edit doctor
├── del_medico.php             # Delete doctor
├── cad_enfermeiro.php         # Nurse registration form
├── alterar_enfermeiro.php     # List all nurses
├── edit_enfermeiro.php        # Edit nurse
├── del_enfermeiro.php         # Delete nurse
├── tela_paciente.php          # Patient registration form
├── consulta_paciente.php      # List patients
├── cad_especialidade.php      # Register specialty
├── consulta_especialidade.php # List specialties
├── alterar_especialidade.php  # Edit specialty
├── excluir_especialidade.php  # Delete specialty
├── cad_funcao.php             # Register nursing role
├── consulta_funcao.php        # List roles
├── alterar_funcao.php         # Edit role
└── excluir_funcao.php         # Delete role
```

## Database Setup

1. Make sure MySQL/MariaDB is running
2. Run the schema script to create the database and tables:

```bash
mysql -u root -p < database/schema.sql
```

## How to Run

1. Clone this repository into your web server directory (e.g. `htdocs` for XAMPP)
2. Update `conexao.php` with your database credentials if needed
3. Import the database schema as shown above
4. Access `http://localhost/hospital-management-php` in your browser
