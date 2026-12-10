# Contexto persistente do projeto

## Projeto

- Site institucional em PHP da Black Conteúdo Criativo.
- Entrada principal: `index.php`.
- Arquivos auxiliares: `include/`.
- Estilos: `style/sass/` e CSS compilado em `style/css/style.css`.

## Google Tag Manager

- O contêiner `GTM-NMJ5PBSJ` está instalado na home e nas páginas internas, com snippets compartilhados em `include/gtm-head.php` e `include/gtm-body.php`.
- O script padrão do GTM está no início do `<head>`.
- O fallback `<noscript>` com iframe está imediatamente após a abertura do `<body>`.
- A sintaxe PHP foi validada com `php -l index.php` e não apresentou erros.
- A integração só estará ativa no site público depois que o arquivo atualizado for enviado ao servidor.

## Google Analytics existente

- Foi confirmado no JavaScript público do contêiner GTM publicado que a propriedade `G-CZS88LNDE4` já está configurada nele. O código atual não tem snippet direto de configuração do GA4.
- Manter a configuração da tag Google pelo GTM. Não adicionar outro comando `config` ou carregamento direto do GA4 nas páginas.
- `include/analytics-events.js` envia os eventos novos usando comandos `gtag('event', ...)` na mesma `dataLayer`, com `send_to: G-CZS88LNDE4`. A configuração da propriedade e as visualizações continuam sendo feitas pela tag do GTM.
- Eventos novos: `select_client`, `portfolio_click`, `video_start`, `video_progress` (25, 50 e 75) e `video_complete`. Incluem o cliente, o serviço ou o título/URL do vídeo conforme aplicável. Os vídeos têm uma marcação de início e conclusão por carregamento, sem repetir ao pausar e retomar.
- Os eventos existentes `whatsapp_click` e `lead_form_submit` continuam usando os acionadores publicados do GTM. O GTM transforma `lead_form_submit` em `generate_lead`. Não encaminhar novamente esses mesmos eventos pelo helper para evitar duplicação.
- Foi verificado no Chrome que home, Sobre, Projetos, Contato, catálogo e as páginas de Design, Fotografia, Sites e Vídeos carregam um único GTM e geram um único `page_view` para `G-CZS88LNDE4`, incluindo o parâmetro `servico` na URL. Também foram capturados os eventos de seleção de cliente, início, progresso e conclusão de reprodução real. Pausar e retomar não repete `video_start`.

## Próximos passos

1. Publicar o código atualizado no servidor.
2. No Google Tag Manager, abrir o contêiner e clicar em **Visualizar**.
3. Conectar a URL pública pelo Tag Assistant.
4. Confirmar que `GTM-NMJ5PBSJ` foi detectado e que as tags disparam corretamente.
5. Testar no GA4 usando os relatórios **Tempo real** ou **DebugView**.
6. As alterações atuais reutilizam a configuração publicada do GTM. Publicar uma nova versão do contêiner somente quando houver alterações nele.
7. Após publicar os arquivos no servidor, confirmar os eventos de WhatsApp, portfólio e vídeos nos relatórios do GA4. Os testes locais interceptam os envios ao Analytics para evitar contabilizar visitas de teste.
8. Para relatórios por cliente e serviço, cadastrar no GA4 as dimensões personalizadas de escopo de evento `client_name` e `service_name`. Esse cadastro ainda está pendente. Os parâmetros já são enviados pelo código.

## Ponto salvo sobre GTM e Analytics

- O usuário foi orientado de que as atualizações atuais dependem da publicação dos arquivos do site. A configuração publicada do GTM já atende a implementação e não exige uma nova versão do contêiner nesta etapa.
- A publicação no servidor e a confirmação dos eventos em produção ainda não foram realizadas nesta sessão. A validação disponível é local, com interceptação dos envios para o Analytics.
- Foram validados também o evento `portfolio_click`, seu serviço e destino, e o evento existente `whatsapp_click`, com um envio por clique testado.
- Ao retomar, continuar a partir da publicação e validação em produção e, se o usuário solicitar os relatórios segmentados, configurar as dimensões personalizadas no painel do GA4.

## Orientação para futuras sessões

- Antes de alterar a integração, verificar se o GA4 já foi configurado dentro do GTM.
- Preservar alterações existentes do usuário e validar o PHP depois de editar `index.php`.

## Etapa atual do portfólio — 8 de dezembro de 2026

- O usuário pediu para guardar este ponto e retomar a página de Produção de Vídeos.
- Os vídeos são Reels verticais. O usuário pretende cadastrar cerca de três por cliente, com até 20 vídeos no total.
- Foi proposta uma vitrine por cliente, com capas 9:16, três Reels por linha no desktop e reprodução no clique. A aparência acompanha os cartões pretos com detalhe rosa usados no portfólio.
- A abordagem proposta é receber os MP4, preparar versões otimizadas e capas, e hospedar os vídeos junto ao site. Carregar inicialmente as capas e iniciar o carregamento do vídeo quando o visitante clicar. Conferir tamanho dos arquivos e capacidade da hospedagem antes de concluir essa implementação.
- O usuário compartilhou uma pasta do Mega para testar quatro clientes. Foram encontrados nove MOV: três da Casa Gabi, três do Master Escritórios e três da Óptica Solares. A pasta `Luiz-Psicologo` estava vazia. A inclusão desse quarto cliente depende do envio dos vídeos.
- A página de Reels usa `include/videos.php` como catálogo, incluído em `include/servicos.php`, e o componente `include/portfolio-videos.php`. Os MP4 ficam em `videos/<cliente>/` e as capas WebP em `img/videos/<cliente>/`.
- O player abre em modal Bootstrap por `include/portfolio-videos.js`, carrega o MP4 apenas no clique, pausa ao fechar e libera o arquivo ao terminar de fechar. Os cartões são agrupados por cliente, com grade `col-lg-4 col-md-6` e capa 9:16.
- A página tem seletor de clientes no topo e exibe somente os três vídeos do cliente selecionado. Casa Gabi é a seleção inicial. Os botões mostram o cliente ativo em rosa e funcionam com teclado. A seleção também funciona se o player Bootstrap não estiver disponível. Sem JavaScript, todos os grupos ficam acessíveis.
- As versões para o site usam MP4 H.264/AAC em 720 × 1280, com reprodução progressiva. Os MOV originais foram baixados para uma pasta temporária, fora do projeto. Os títulos iniciais foram baseados nos nomes dos arquivos enviados.
- Os nove vídeos foram otimizados de aproximadamente 974 MB para 148 MB no total. Foram testados no Chrome: carregamento inicial apenas de capas, reprodução e busca nos nove vídeos, fechamento e liberação do player, além da grade no desktop, tablet e celular. PHP e JavaScript foram validados.
- Próxima etapa: cadastrar os vídeos do Luiz quando forem fornecidos e verificar espaço e tráfego da hospedagem antes da publicação. Para publicar esta vitrine, incluir as pastas `videos/` e `img/videos/`, além do código atualizado.

## Portfólio implementado nesta sessão

- A home tem pílulas de serviços entre Sobre e Clientes, geradas pelo catálogo. Fundo branco, pílulas pretas, ícone e nome, hover rosa com subida de 3 px e transição ease-in-out.
- Design para redes sociais tem nove clientes com logos e links do Instagram. Grade `col-lg-3 col-md-6`, cartões pretos com borda rosa no topo, títulos menores e botão compacto “Instagram” alinhado à direita. Luize Hess está sem descrição. MTI e Óptica Solares usam preenchimento da capa.
- Fotografia tem três galerias Pixieset com capas públicas e links públicos verificados sem login: Chá de Fralda da Sara, Os Bitous – Feira do Empreendedor/SE e Ensaio Adv. Nathalie Marques. Grade `col-lg-4 col-md-6`. São cartões com links cadastrados, sem sincronização automática. Links administrativos do Pixieset não devem entrar na vitrine pública.
- Criação de sites tem quatro projetos: Dra. Emily Ricaldi, Dra. Diandra Carvalhal, Coop Humanizar e Psicóloga Raquel Valença. As capas são capturas WebP da primeira dobra, salvas em `img/sites/`, com link no cartão e botão “Visitar site”. Grade `col-md-6`. As capturas precisam ser atualizadas caso os sites mudem.
- Os cartões de Design, Fotografia e Sites compartilham `.trabalho-card` em `style/sass/sections/_services.scss`. Compilar alterações Sass para `style/css/style.css` e seu mapa.
- O menu hambúrguer foi corrigido removendo as classes utilitárias que forçavam texto e borda brancos. O ícone passa a preto quando o menu está sobre fundo branco.
- O usuário autorizou testes recorrentes no navegador. Uma aprovação foi salva para um comando específico que abre o Chrome headless com o perfil temporário `black-browser-test-profile`. Reutilizar a regra existente quando aplicável.
- Há alterações locais e arquivos novos acumulados nesta sessão. Preservar esse trabalho ao retomar.
