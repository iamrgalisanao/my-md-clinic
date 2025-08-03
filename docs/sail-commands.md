# Laravel Sail Aliases for Medical Clinic Management System

## Installation Instructions

Add these aliases to your shell configuration file (`~/.zshrc`, `~/.bashrc`, or `~/.bash_profile`):

```bash
# Laravel Sail Aliases for Medical Clinic Management
alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'
alias sup='sail up -d'
alias sdown='sail down'
alias sartisan='sail artisan'
alias scomposer='sail composer'
alias snpm='sail npm'
alias stest='sail test'
alias stinker='sail tinker'
alias sphp='sail php'
alias smysql='sail mysql'
alias sredis='sail redis'
```

## Usage Commands

### Docker Environment
- `sup` - Start all services in detached mode
- `sdown` - Stop all services
- `sail ps` - Show running containers
- `sail logs` - View application logs

### Laravel Commands
- `sartisan migrate` - Run database migrations
- `sartisan migrate:fresh --seed` - Fresh migrations with seeders
- `sartisan test` - Run PHPUnit tests
- `sartisan tinker` - Start Laravel Tinker REPL
- `sartisan telescope:install` - Install Laravel Telescope

### Package Management
- `scomposer install` - Install PHP dependencies
- `scomposer require package-name` - Add new PHP package
- `snpm install` - Install Node.js dependencies
- `snpm run dev` - Start Vite development server
- `snpm run build` - Build production assets

### Database Operations
- `smysql` - Connect to MySQL CLI
- `sartisan db:seed` - Run database seeders
- `sartisan migrate:status` - Check migration status

### Development Tools
- `stest` - Run PHPUnit test suite
- `stest --filter TestName` - Run specific test
- `sail debug` - Start with Xdebug enabled
- `sail shell` - Access container shell

### Services Access
- **Application**: http://localhost
- **Telescope**: http://localhost/telescope
- **MailHog**: http://localhost:8025
- **MySQL**: localhost:3306
- **Redis**: localhost:6379

## Configuration

After adding aliases, reload your shell:
```bash
source ~/.zshrc  # or ~/.bashrc
```

## First Time Setup

1. Start the environment: `sup`
2. Install dependencies: `scomposer install`
3. Generate app key: `sartisan key:generate`
4. Run migrations: `sartisan migrate`
5. Install Telescope: `sartisan telescope:install`
6. Access application at http://localhost
