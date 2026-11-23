# Contexto persistente do projeto

## Projeto

- Site institucional em PHP da Black Conteúdo Criativo.
- Entrada principal: `index.php`.
- Arquivos auxiliares: `include/`.
- Estilos: `style/sass/` e CSS compilado em `style/css/style.css`.

## Google Tag Manager

- O contêiner `GTM-NMJ5PBSJ` foi instalado em `index.php`.
- O script padrão do GTM está no início do `<head>`.
- O fallback `<noscript>` com iframe está imediatamente após a abertura do `<body>`.
- A sintaxe PHP foi validada com `php -l index.php` e não apresentou erros.
- A integração só estará ativa no site público depois que o arquivo atualizado for enviado ao servidor.

## Google Analytics existente

- O site já tinha o Google Analytics `G-CZS88LNDE4` instalado diretamente em `index.php`.
- Essa instalação foi mantida para não interromper a medição.
- Se `G-CZS88LNDE4` também estiver configurado dentro do GTM, remover o snippet direto de GA4 para evitar visualizações e eventos duplicados.

## Próximos passos

1. Publicar o código atualizado no servidor.
2. No Google Tag Manager, abrir o contêiner e clicar em **Visualizar**.
3. Conectar a URL pública pelo Tag Assistant.
4. Confirmar que `GTM-NMJ5PBSJ` foi detectado e que as tags disparam corretamente.
5. Testar no GA4 usando os relatórios **Tempo real** ou **DebugView**.
6. No GTM, clicar em **Enviar** e publicar uma nova versão do contêiner.
7. Configurar e testar eventos relevantes: clique no WhatsApp, envio de formulário, clique no Instagram e outros botões de contato.

## Orientação para futuras sessões

- Antes de alterar a integração, verificar se o GA4 já foi configurado dentro do GTM.
- Preservar alterações existentes do usuário e validar o PHP depois de editar `index.php`.
