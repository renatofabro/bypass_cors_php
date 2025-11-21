# 🔓 CORS Proxy PHP

## 📋 Contexto

Baseado em desafios reais de desenvolvimento frontend que enfrentei ao integrar aplicações web com APIs externas e servidores locais. Durante projetos corporativos, me deparei repetidamente com bloqueios de CORS que impediam a comunicação entre diferentes origens, especialmente em ambientes de desenvolvimento.

## ❌ O Problema

Ao desenvolver aplicações frontend modernas (React, Vue, Angular), é comum precisar consumir APIs hospedadas em diferentes domínios ou portas. No entanto:

- **Bloqueios de CORS** impediam requisições cross-origin durante o desenvolvimento
- **APIs legadas** não possuíam headers CORS configurados adequadamente
- **Ambientes de teste** exigiam soluções rápidas sem modificar código backend
- **Configuração de CORS no servidor** nem sempre era viável ou estava sob nosso controle
- **Ferramentas pesadas** como plugins de navegador ou proxies complexos adicionavam overhead desnecessário

Trabalhar com APIs locais (localhost:8787) ou servidores remotos sem CORS habilitado se tornava um bloqueio no desenvolvimento, gerando retrabalho e atrasos.

## ✅ A Solução

Desenvolvi este **microserviço PHP leve e eficiente** para atuar como proxy intermediário, adicionando automaticamente os headers CORS necessários a qualquer requisição. A solução:

- ✨ **Plug-and-play**: Basta subir o arquivo PHP em qualquer servidor
- 🔒 **Seguro**: Validação de URLs e whitelist de hosts permitidos
- 🚀 **Performático**: Implementação minimalista com zero dependências
- 🔄 **Suporte completo**: GET, POST, PUT, DELETE, OPTIONS
- 📦 **Headers inteligentes**: Repassa automaticamente Authorization, Content-Type
- 🛡️ **Tratamento de erros**: Respostas JSON estruturadas para debugging
- ⚡ **SSL flexível**: Suporta certificados auto-assinados em ambientes de dev

### Como Funciona

```bash
# Requisição original bloqueada por CORS
https://seu-frontend.com -> http://localhost:8787/api/data ❌

# Com o proxy
https://seu-frontend.com -> cors-proxy.php?url=http://localhost:8787/api/data ✅
```

### Exemplo de Uso

```javascript
// JavaScript/Fetch
fetch('https://seu-servidor.com/cors-proxy.php?url=http://localhost:8787/health')
  .then(response => response.json())
  .then(data => console.log(data));

// Axios
axios.get('https://seu-servidor.com/cors-proxy.php', {
  params: { url: 'http://localhost:8787/api/users' }
});

// Com autenticação
fetch('https://seu-servidor.com/cors-proxy.php?url=http://api.example.com/data', {
  headers: {
    'Authorization': 'Bearer seu-token-aqui'
  }
});
```

## 🛠️ Tech Stack

- **PHP 7.4+** - Linguagem core sem dependências externas
- **file_get_contents()** - Cliente HTTP nativo do PHP
- **stream_context_create()** - Configuração de requisições HTTP/HTTPS
- **JSON encoding/decoding** - Respostas estruturadas
- **SSL/TLS support** - Suporte a certificados auto-assinados

## 🚀 Deploy

### Requisitos
- PHP 7.4 ou superior
- Servidor web (Apache, Nginx, PHP built-in server)
- Extensão `openssl` habilitada (para HTTPS)

### Instalação

```bash
# Clone o repositório
git clone https://github.com/seu-usuario/bypass_cors_php.git
cd bypass_cors_php

# Opção 1: PHP Built-in Server (desenvolvimento)
php -S localhost:8080

# Opção 2: Apache/Nginx
# Copie cors-proxy.php para seu diretório web
cp cors-proxy.php /var/www/html/
```

### Configuração de Segurança

Por padrão, o proxy aceita qualquer host. Para produção, **descomente e configure** a whitelist de hosts no código:

```php
$allowed_hosts = [
    'localhost',
    '127.0.0.1',
    'api.seudominio.com',
    // Adicione apenas hosts confiáveis
];
```

## 📊 Features

| Feature | Status |
|---------|--------|
| ✅ GET, POST, PUT, DELETE | Implementado |
| ✅ Preflight (OPTIONS) | Implementado |
| ✅ Headers customizados | Implementado |
| ✅ Validação de URL | Implementado |
| ✅ Whitelist de hosts | Implementado |
| ✅ SSL/TLS support | Implementado |
| ✅ Tratamento de erros | Implementado |
| ⏳ Rate limiting | Planejado |
| ⏳ Cache de respostas | Planejado |
| ⏳ Logs de auditoria | Planejado |

## ⚠️ Avisos de Segurança

> **🔒 USO EM DESENVOLVIMENTO**: Este proxy é ideal para ambientes de desenvolvimento e testes. Para produção:
> - Sempre configure a whitelist de hosts
> - Implemente autenticação
> - Adicione rate limiting
> - Monitore logs de acesso
> - Considere usar serviços de proxy profissionais para aplicações críticas

## 🤝 Contribuindo

Contribuições são bem-vindas! Sinta-se à vontade para:

1. Fazer fork do projeto
2. Criar uma branch para sua feature (`git checkout -b feature/NovaFeature`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova feature'`)
4. Push para a branch (`git push origin feature/NovaFeature`)
5. Abrir um Pull Request

## 📝 Licença

Este projeto é de código aberto e está disponível sob a [MIT License](LICENSE).

## 👨‍💻 Autor

Desenvolvido para resolver problemas reais de integração frontend/backend em ambientes corporativos.

---

**💡 Dica**: Use este proxy apenas em ambientes controlados. Para APIs públicas, sempre prefira configurar CORS adequadamente no servidor de origem.