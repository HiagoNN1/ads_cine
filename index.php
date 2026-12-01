<?php
/**
 * Main: index.php
 * Responsável: Ana Clara (RA 2026106090024)
 * Responsável: Ana Clara (RA 2026106090014)
 *  Descrição: arquivo principal do sistema ADS Cine. Permite cadastrar filmes, salas e sessões, 
 * comprar ingressos e reembolsar pedidos. Utiliza sessões para armazenar dados temporários.
 */


foreach (['exceptions/CinemaException', 'exceptions/AssentoOcupadoException', 'exceptions/SessaoLotadaException',
          'Assento', 'Filme', 'Sala', 'Sessao', 'Ingresso', 'IngressoInteira', 'IngressoMeia', 'Pagamento', 'Pedido'] as $c) {
    require_once __DIR__ . "/src/$c.php";
}


class PagamentoSimulado extends Pagamento {
    public function processarPagamento() { $this->status = 'aprovado'; }
}

session_start(); 
$S = &$_SESSION;
$S += ['filmes' => [], 'salas' => [], 'sessoes' => [], 'pedidos' => []];
function h($t) { return htmlspecialchars((string)$t); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['acao'];
    try {
        if ($a === 'filme') {
            $S['filmes'][] = new Filme($_POST['titulo'], $_POST['genero'], (int)$_POST['duracao'], $_POST['classif'], '-', 'Dublado', '2D');
            $msg = 'Filme cadastrado!';
        }
        if ($a === 'sala') {
            $f = (int)$_POST['fileiras']; $p = (int)$_POST['porfileira'];
            $sala = new Sala((int)$_POST['numero'], $f * $p);
            for ($i = 0; $i < $f; $i++) {
                for ($j = 1; $j <= $p; $j++) {
                    $sala->adicionarAssento(new Assento(chr(65 + $i), $j, ($i == $f - 1 && $f > 1) ? 'VIP' : 'Regular'));
                }
            }
            $S['salas'][] = $sala;
            $msg = 'Sala cadastrada!';
        }
        if ($a === 'sessao') {
            $filme = $S['filmes'][$_POST['filme']];
            $sessao = new Sessao($_POST['horario'], (float)str_replace(',', '.', $_POST['preco']), $filme, $S['salas'][$_POST['sala']]);
            $filme->adicionarSessao($sessao);
            $S['sessoes'][] = $sessao;
            $msg = 'Sessão criada!';
        }
        if ($a === 'comprar') {
            $sessao = $S['sessoes'][$_POST['sessao']];
            $assento = null;
            foreach ($sessao->getSala()->getAssentos() as $x) {
                if ($x->getFileira() . $x->getNumero() === strtoupper(trim($_POST['assento']))) { $assento = $x; }
            }
            if ($assento === null) { throw new InvalidArgumentException('Esse assento não existe na sala.'); }

            $ingresso = ($_POST['tipo'] === 'meia') ? new IngressoMeia($sessao, $assento) : new IngressoInteira($sessao, $assento);
            $pedido = new Pedido(count($S['pedidos']) + 1, [$ingresso]);
            $pagamento = new PagamentoSimulado($pedido->calcularTotal());
            $pedido->definirPagamento($pagamento);
            $pagamento->processarPagamento();
            $pedido->setStatus('Pago');
            $S['pedidos'][] = $pedido;
            $msg = $pagamento->gerarRecibo() . ' QR: ' . $ingresso->getCodigoQr();
        }
        if ($a === 'reembolsar') {
            $pedido = $S['pedidos'][$_POST['pedido']];
            $pedido->getItens()[0]->reembolsar();
            $pedido->setStatus('Reembolsado');
            $msg = 'Ingresso reembolsado e assento liberado.';
        }
        if ($a === 'exemplo') {
            $f = new Filme('Interestelar', 'Ficção', 169, '10', '-', 'Dublado', '2D');
            $sala = new Sala(1, 12);
            for ($i = 0; $i < 3; $i++) {
                for ($j = 1; $j <= 4; $j++) { $sala->adicionarAssento(new Assento(chr(65 + $i), $j, $i == 2 ? 'VIP' : 'Regular')); }
            }
            $sessao = new Sessao('05/12/2026 19:00', 30.0, $f, $sala);
            $f->adicionarSessao($sessao);
            $S['filmes'][] = $f; $S['salas'][] = $sala; $S['sessoes'][] = $sessao;
            $msg = 'Dados de exemplo carregados!';
        }
        if ($a === 'limpar') {
            $S = ['filmes' => [], 'salas' => [], 'sessoes' => [], 'pedidos' => []];
            $msg = 'Tudo limpo.';
        }
    } catch (AssentoOcupadoException | SessaoLotadaException $e) {
        $msg = 'Não foi possível vender (' . get_class($e) . '): ' . $e->getMessage();
    } catch (CinemaException $e) {
        $msg = 'Erro do sistema (' . get_class($e) . '): ' . $e->getMessage();
    } catch (Throwable $e) {
        $msg = 'Erro: ' . $e->getMessage();
    }
    $S['msg'] = $msg ?? '';
    header('Location: ' . $_SERVER['PHP_SELF']);   
    exit;
}

$msg = $S['msg'] ?? '';
unset($S['msg']);
?>
<!doctype html>
<meta charset="utf-8">
<title>ADS Cine</title>
<style>
  body { font-family: sans-serif; max-width: 760px; margin: 20px auto; padding: 0 10px; }
  fieldset { margin-bottom: 14px; } input, select, button { margin: 3px; }
  .x { color: #c00; text-decoration: line-through; }
</style>

<h1>🎬 ADS Cine</h1>
<?php if ($msg) { echo '<p style="background:#ffc;padding:8px"><b>' . h($msg) . '</b></p>'; } ?>

<form method="post">
  <input type="hidden" name="acao" value="exemplo"><button>Carregar dados de exemplo</button>
</form>
<form method="post">
  <input type="hidden" name="acao" value="limpar"><button>Limpar tudo</button>
</form>

<fieldset><legend>1. Cadastrar filme</legend>
  <form method="post"><input type="hidden" name="acao" value="filme">
    <input name="titulo" placeholder="Título"> <input name="genero" placeholder="Gênero">
    <input name="duracao" type="number" placeholder="Duração (min)"> <input name="classif" placeholder="Classificação">
    <button>Cadastrar</button>
  </form>
</fieldset>

<fieldset><legend>2. Cadastrar sala</legend>
  <form method="post"><input type="hidden" name="acao" value="sala">
    <input name="numero" type="number" placeholder="Nº da sala"> <input name="fileiras" type="number" placeholder="Fileiras">
    <input name="porfileira" type="number" placeholder="Assentos por fileira">
    <button>Cadastrar</button>
  </form>
</fieldset>

<fieldset><legend>3. Criar sessão</legend>
  <?php if (!$S['filmes'] || !$S['salas']) { ?>
    <p>Cadastre pelo menos um filme e uma sala primeiro.</p>
  <?php } else { ?>
  <form method="post"><input type="hidden" name="acao" value="sessao">
    <select name="filme"><?php foreach ($S['filmes'] as $i => $f) { echo "<option value=$i>" . h($f->getTitulo()) . '</option>'; } ?></select>
    <select name="sala"><?php foreach ($S['salas'] as $i => $s) { echo "<option value=$i>Sala " . $s->getNumeroDaSala() . '</option>'; } ?></select>
    <input name="horario" placeholder="05/12/2026 19:00"> <input name="preco" placeholder="Preço (30,00)">
    <button>Criar</button>
  </form>
  <?php } ?>
</fieldset>

<fieldset><legend>4. Sessões e assentos (riscado = ocupado)</legend>
  <?php if (!$S['sessoes']) { echo '<p>Nenhuma sessão ainda.</p>'; } ?>
  <?php foreach ($S['sessoes'] as $i => $s) {
      echo '<p><b>#' . $i . ' ' . h($s->getFilme()->getTitulo()) . '</b> | Sala ' . $s->getSala()->getNumeroDaSala()
         . ' | ' . h($s->getDataHorarioInicio()) . ' | R$ ' . number_format($s->getPrecoBase(), 2, ',', '.')
         . ' | ' . $s->getTotalVendidos() . '/' . $s->getSala()->getCapacidade() . ($s->estaLotada() ? ' (LOTADA)' : '') . '<br>';
      $ant = '';
      foreach ($s->getSala()->getAssentos() as $x) {
          if ($x->getFileira() !== $ant) { echo '<br>'; $ant = $x->getFileira(); }
          $nome = $x->getFileira() . $x->getNumero() . ($x->getTipo() === 'VIP' ? '*' : '');
          echo $s->assentoOcupado($x) ? "<span class='x'>$nome</span> " : "$nome ";
      }
      echo '</p>';
  } ?>
  <small>* = assento VIP</small>
</fieldset>

<fieldset><legend>5. Comprar ingresso (cria pedido e paga)</legend>
  <?php if (!$S['sessoes']) { ?>
    <p>Crie uma sessão primeiro.</p>
  <?php } else { ?>
  <form method="post"><input type="hidden" name="acao" value="comprar">
    <select name="sessao"><?php foreach ($S['sessoes'] as $i => $s) { echo "<option value=$i>#$i " . h($s->getFilme()->getTitulo()) . ' - ' . h($s->getDataHorarioInicio()) . '</option>'; } ?></select>
    <input name="assento" placeholder="Assento (ex.: A1)" size="14">
    <select name="tipo"><option value="inteira">Inteira</option><option value="meia">Meia</option></select>
    <button>Comprar</button>
  </form>
  <?php } ?>
</fieldset>

<fieldset><legend>6. Pedidos</legend>
  <?php if (!$S['pedidos']) { echo '<p>Nenhum pedido ainda.</p>'; } ?>
  <?php foreach ($S['pedidos'] as $i => $p) {
      $ing = $p->getItens()[0];
      echo '<form method="post"><input type="hidden" name="acao" value="reembolsar"><input type="hidden" name="pedido" value="' . $i . '">'
         . 'Pedido #' . $p->getId() . ' | ' . h($p->getStatus()) . ' | ' . $ing->getTipo() . ' | '
         . h($ing->getSessao()->getFilme()->getTitulo()) . ' | assento ' . h($ing->getAssento())
         . ' | R$ ' . number_format($ing->calcularPreco(), 2, ',', '.') . ' | QR ' . $ing->getCodigoQr() . ' ';
      if ($p->getStatus() === 'Pago') { echo '<button>Reembolsar</button>'; }
      echo '</form>';
  } ?>
</fieldset>

<fieldset><legend>7. Polimorfismo e membro estático</legend>
  <?php
  $todos = [];
  foreach ($S['pedidos'] as $p) { foreach ($p->getItens() as $ing) { $todos[] = $ing; } }
  if (!$todos) { echo '<p>Compre um ingresso para ver o cálculo de cada tipo.</p>'; }
  foreach ($todos as $ing) {
      echo h(get_class($ing)) . ' (' . $ing->getTipo() . ') &rarr; calcularPreco() = R$ '
         . number_format($ing->calcularPreco(), 2, ',', '.') . ' [' . h($ing->getStatus()) . ']<br>';
  } ?>
  <p>Ingressos emitidos: <b><?= count($todos) ?></b> |
     Percentual da meia (constante <code>IngressoMeia::PERCENTUAL_MEIA</code>): <b><?= IngressoMeia::PERCENTUAL_MEIA * 100 ?>%</b></p>
</fieldset>
