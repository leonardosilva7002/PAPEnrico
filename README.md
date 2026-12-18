# ObscureCult — Loja Streetwear (PAP)

## Login do gestor (muda a password no menu "Password")
- Email: `admin@loja.pt`
- Password: `Admin123!`
## Expansão (novas páginas)
- Cliente: `sobre`, `contactos`, `faq`, `blog`/`post`, `recuperar`/`redefinir` (password), `perfil`, `moradas`, `favoritos`, `encomenda.php?id=` (detalhe/fatura imprimível), `privacidade`, `termos`, `trocas`, `404`.
- Admin: `cupoes`, `utilizadores`, `mensagens`, `blog` + dashboard com vendas por mês e mais vendidos.
- Cupões de exemplo: `BEMVINDO10` (10%) e `MENOS5` (5 € acima de 30 €).
- Dados da loja (email, morada, mapa) em `config.php`. Recuperar password: em local o link aparece no ecrã (`RESET_MOSTRAR_LINK`).
- `.htaccess` define a página 404; se mudares a pasta do projeto, ajusta o caminho do `ErrorDocument`.
