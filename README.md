# 🎬 ADS Cine — Sistema de Cinema em PHP

Projeto em equipe, desenvolvido em PHP com orientação a objetos, que simula o funcionamento básico de um cinema: cadastro de filmes, salas e sessões, venda de ingressos (inteira e meia), pedidos e pagamentos.

O projeto acompanha dois menus de teste para ver todas as classes funcionando juntas: um no terminal e outro no navegador.

---

## 📁 Estrutura do projeto

```
ads_cine/
├── index.php            # Menu interativo de teste (terminal)
└── src/
    ├── Assento.php
    ├── Filme.php
    ├── Sala.php
    ├── Sessao.php
    ├── Ingresso.php         # classe abstrata
    ├── IngressoInteira.php
    ├── IngressoMeia.php
    ├── Pagamento.php        # classe abstrata
    ├── Pedido.php
    └── exceptions/
        ├── CinemaException.php
        ├── AssentoOcupadoException.php
        └── SessaoLotadaException.php
```

---

## 🧩 Classes

| Classe | Responsabilidade | Autoria |
|---|---|---|
| `Assento` | Representa um assento da sala (fileira, número e tipo: Regular ou VIP) | Diego |
| `Pagamento` | Classe abstrata com o valor e o status do pagamento | Diego |
| `Filme` | Dados do filme (título, sinopse, gênero, duração, classificação, idioma e formato) e suas sessões | Clara |
| `Sala` | Número, capacidade, recursos (ex.: 3D) e a lista de assentos | Manu |
| `Sessao` | Horário, preço base, filme, sala e controle dos assentos vendidos | Hiago |
| `Ingresso` | Classe abstrata: código QR, status, sessão e assento | Hiago |
| `IngressoInteira` / `IngressoMeia` | Cálculo do preço do ingresso (meia-entrada paga metade) | Hiago |
| `Pedido` | Agrupa os ingressos e o pagamento de uma compra | Anna Buarque |

### Exceções

Todas herdam de `CinemaException`:

- `AssentoOcupadoException`: tentativa de vender um assento já vendido na sessão.
- `SessaoLotadaException`: tentativa de vender ingresso para uma sessão sem lugares.
- `PedidoVazioException` (em `Pedido.php`): tentativa de calcular o total de um pedido sem ingressos.

---

## 🔗 Como as classes se relacionam

```mermaid
classDiagram
    Filme "1" --> "*" Sessao
    Sala "1" --> "*" Sessao
    Sala "1" --> "*" Assento
    Sessao "1" --> "*" Ingresso
    Ingresso"1" --> "1" Assento
    Pedido "1" --> "*" Ingresso
    Pedido "1" --> "1" Pagamento
    Ingresso <|-- IngressoInteira
    Ingresso <|-- IngressoMeia
```

---

## 📏 Regras de negócio

- Um mesmo assento não pode ser vendido duas vezes na mesma sessão.
- Quando todos os lugares de uma sessão são vendidos, ela fica lotada.
- Ingresso **meia** custa 50% do preço base da sessão; **inteira** custa o preço base.
- Um ingresso reembolsado libera o assento para uma nova venda.
- Um pedido precisa ter ao menos um ingresso para ser pago.

---

## ▶️ Como executar

**Requisitos:** PHP 7.4 ou superior (recomendado PHP 8+). Não é necessário banco de dados nem Composer.

### Menu no terminal

funciona no **XAMPP**: copie a pasta do projeto para `htdocs` e acesse `http://localhost/ads_cine-master/ads_cine-master/index.php`.

> Os dados do menu web ficam apenas na sessão do navegador (não há banco de dados).

> Como `Pagamento` é uma classe abstrata e ainda não existe uma forma de pagamento concreta no projeto, os menus usam uma classe de teste chamada `PagamentoSimulado`, definida dentro de `index.php` e `web.php`.

---

## 👥 Equipe

- Diego
- Clara
- Hiago
- Manu
- Anna Buarque

Projeto desenvolvido em equipe, com versionamento pelo GitHub.
