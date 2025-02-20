# Top Bar de Acessibilidade

Este plugin adiciona uma top bar de acessibilidade no header do tema Astra, facilitando a navegação para usuários com necessidades especiais. Através de links de acesso rápido e opções de personalização, o plugin melhora a usabilidade e a experiência dos visitantes.

---

## Recursos

- **Barra de Navegação de Acessibilidade:**  
  Exibe uma top bar fixa com links para acesso direto a diferentes seções da página, como conteúdo, menu, busca, rodapé e página de contato.

- **Acesso Rápido com Teclas de Atalho:**  
  Cada link possui um atributo `accesskey`, permitindo a navegação utilizando atalhos do teclado.

- **Integração com Shortcodes:**  
  Incorpora funcionalidades adicionais por meio de shortcodes, como troca de tema (modo claro/escuro) e redimensionamento de fonte.

- **Compatibilidade:**  
  Desenvolvido especificamente para ser utilizado com o tema Astra, garantindo uma integração perfeita na área do header.

---

## Instalação

1. **Upload do Plugin:**  
   - Copie a pasta do plugin para o diretório `/wp-content/plugins/` do seu site WordPress.

2. **Ativação:**  
   - No painel administrativo do WordPress, acesse **Plugins > Plugins Instalados** e ative o plugin "Top Bar de Acessibilidade".

3. **Configuração:**  
   - Após a ativação, o plugin adicionará automaticamente a top bar de acessibilidade no header do tema Astra.  
   - Certifique-se de que o tema Astra esteja ativo e que o hook `astra_header_before` seja executado corretamente.

---

## Como Funciona

- **Inclusão da Top Bar:**  
  A função `add_top_bar()` é acionada pelo hook `astra_header_before`, garantindo que a barra seja exibida antes do conteúdo do header do tema Astra.

- **Markup e Estilos:**  
  A barra utiliza classes do Bootstrap e estilos inline para garantir uma apresentação consistente e responsiva. Ela é exibida somente em telas maiores (d-none d-lg-block) e possui uma borda inferior destacada.

- **Shortcodes para Funcionalidades Extras:**  
  São utilizados os shortcodes `[darkmysite]` e `[wpavefrsz-resizer]` para implementar recursos de troca de tema e redimensionamento de fonte, respectivamente.

---

## Requisitos

- WordPress 4.0 ou superior.
- Tema Astra ativo.
- Plugins adicionais para shortcodes (caso os shortcodes `[darkmysite]` e `[wpavefrsz-resizer]` não estejam disponíveis nativamente).

---

## Contribuições

Contribuições são sempre bem-vindas! Se desejar melhorar o plugin, sinta-se à vontade para:
- Enviar pull requests.
- Reportar issues ou sugestões no repositório do plugin.

---

## Licença

Distribuído sob a licença GPL. Consulte o arquivo de licença para mais detalhes.

---

## Autor

**Sergio Alexandre de Carvalho**

Desenvolvido para promover a acessibilidade e melhorar a experiência do usuário no WordPress, integrando recursos essenciais para uma navegação mais inclusiva.
