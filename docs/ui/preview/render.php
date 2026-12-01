<?php
/**
 * Prévia das telas reais (Blade) sem precisar do Laravel instalado.
 *
 * Usa o compilador e a fábrica de views do próprio laravel/framework (clonado do GitHub)
 * com dados fictícios e gera um HTML por tela. Serve só para o Claude conferir o visual.
 *
 * Uso: FW=/caminho/laravel-framework/src/Illuminate php docs/ui/preview/render.php <pasta-de-saida>
 */

namespace {
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);

$fw = getenv('FW') ?: die("Defina FW=/caminho/framework/src/Illuminate\n");
$out = $argv[1] ?? __DIR__ . '/out';
$root = dirname(__DIR__, 3);
$public = $root . '/public';

/* ---------- autoload mínimo do monorepo do framework ---------- */
foreach (['array_find' => 'foreach ($a as $k => $v) { if ($f($v, $k)) return $v; } return null;',
          'array_find_key' => 'foreach ($a as $k => $v) { if ($f($v, $k)) return $k; } return null;',
          'array_any' => 'foreach ($a as $k => $v) { if ($f($v, $k)) return true; } return false;',
          'array_last' => 'return $a ? $a[array_key_last($a)] : null;',
          'array_first' => 'return $a ? $a[array_key_first($a)] : null;',
          'array_all' => 'foreach ($a as $k => $v) { if (!$f($v, $k)) return false; } return true;'] as $n => $corpo) {
    if (!function_exists($n)) { eval("function $n(array \$a, ?callable \$f = null) { $corpo }"); }
}
foreach (['mb_ucfirst' => 'return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);', 'mb_lcfirst' => 'return mb_strtolower(mb_substr($s, 0, 1)) . mb_substr($s, 1);'] as $n => $corpo) {
    if (!function_exists($n)) { eval("function $n(string \$s) { $corpo }"); }
}
$psr = dirname($fw, 3);
spl_autoload_register(function ($class) use ($psr) {
    foreach (['Psr\\Container\\' => 'container', 'Psr\\SimpleCache\\' => 'simple-cache', 'Psr\\Log\\' => 'log'] as $ns => $dir) {
        if (strncmp($class, $ns, strlen($ns)) === 0) {
            $f = "$psr/$dir/src/" . str_replace('\\', '/', substr($class, strlen($ns))) . '.php';
            if (is_file($f)) { require $f; }
        }
    }
});
spl_autoload_register(function ($class) use ($fw) {
    if (strncmp($class, 'Illuminate\\', 11) !== 0) {
        return;
    }
    $parts = explode('\\', substr($class, 11));
    $seg = array_shift($parts);
    $rel = implode('/', $parts) . '.php';
    $pacotes = [
        'Support' => ['Support', 'Collections', 'Macroable', 'Conditionable', 'Reflection'],
    ][$seg] ?? [$seg];
    foreach ($pacotes as $pacote) {
        $arquivo = "$fw/$pacote/$rel";
        if (is_file($arquivo)) {
            require $arquivo;
            return;
        }
    }
});
foreach (['Support/helpers.php', 'Support/functions.php', 'Collections/helpers.php', 'Collections/functions.php'] as $h) {
    if (is_file("$fw/$h")) {
        require_once "$fw/$h";
    }
}

}

/* ---------- stubs dos helpers e classes do app ---------- */
namespace App\Models {
    class OrdemServico
    {
        public const STATUS = ['aberta' => 'Aberta', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluída', 'cancelada' => 'Cancelada'];
    }
    class Aparelho
    {
        public const TIPOS = ['celular' => 'Celular', 'tablet' => 'Tablet', 'notebook' => 'Notebook', 'outro' => 'Outro'];
    }
}

namespace {
    use Illuminate\Support\HtmlString;

    class Route
    {
        public static function has($nome) { return true; }
    }
    class FakeRequest
    {
        public static string $atual = '';
        public function routeIs(...$padroes) { foreach ($padroes as $p) { if (fnmatch($p, self::$atual)) return true; } return false; }
    }
    class FakePage implements IteratorAggregate, Countable
    {
        public function __construct(public array $items, public ?int $total = null) {}
        public function total(): int { return $this->total ?? count($this->items); }
        public function isEmpty(): bool { return count($this->items) === 0; }
        public function getIterator(): Traversable { return new ArrayIterator($this->items); }
        public function count(): int { return count($this->items); }
        public function links($view = null)
        {
            return new HtmlString('<nav class="mt-3 d-flex justify-content-between align-items-center"><span class="muted small">Mostrando 1 a ' . count($this->items) . '</span><ul class="pagination mb-0"><li class="page-item disabled"><span class="page-link">&lsaquo;</span></li><li class="page-item active"><span class="page-link">1</span></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">&rsaquo;</a></li></ul></nav>');
        }
    }

    $GLOBALS['__flash'] = [];
    $GLOBALS['__old'] = [];
    $GLOBALS['__public'] = '';

    function route($nome, $params = null) { return '#' . $nome; }
    function asset($caminho) { return 'file://' . $GLOBALS['__public'] . '/' . ltrim($caminho, '/'); }
    function public_path($caminho = '') { return $GLOBALS['__public'] . '/' . ltrim($caminho, '/'); }
    function old($chave = null, $padrao = null) { return $GLOBALS['__old'][$chave] ?? $padrao; }
    function session($chave = null) { return $GLOBALS['__flash'][$chave] ?? null; }
    function request() { return new FakeRequest(); }
    function method_field($m) { return new HtmlString('<input type="hidden" name="_method" value="' . $m . '">'); }
    function csrf_token() { return 'preview'; }
    function csrf_field() { return new HtmlString('<input type="hidden" name="_token" value="preview">'); }
    function now() { return new DateTimeImmutable('2026-12-01'); }
    function url($c = '') { return '#' . $c; }
}

namespace {
    use Illuminate\Container\Container;
    use Illuminate\Events\Dispatcher;
    use Illuminate\Filesystem\Filesystem;
    use Illuminate\Support\HtmlString;
    use Illuminate\Support\MessageBag;
    use Illuminate\Support\ViewErrorBag;
    use Illuminate\View\Compilers\BladeCompiler;
    use Illuminate\View\Engines\CompilerEngine;
    use Illuminate\View\Engines\EngineResolver;
    use Illuminate\View\Engines\PhpEngine;
    use Illuminate\View\Factory;
    use Illuminate\View\FileViewFinder;

    $GLOBALS['__public'] = $public;

    $files = new Filesystem();
    $cache = sys_get_temp_dir() . '/bancada-blade-cache';
    $files->ensureDirectoryExists($cache);
    $compiler = new BladeCompiler($files, $cache);
    $resolver = new EngineResolver();
    $resolver->register('blade', fn () => new CompilerEngine($compiler, $files));
    $resolver->register('php', fn () => new PhpEngine($files));
    $container = new Container();
    Container::setInstance($container);
    $factory = new Factory($resolver, new FileViewFinder($files, [$root . '/resources/views']), new Dispatcher($container));
    $factory->setContainer($container);
    $container->instance(\Illuminate\Contracts\View\Factory::class, $factory);
    $container->instance('view', $factory);
    $container->instance(\Illuminate\Contracts\Foundation\Application::class, new class { public function getNamespace() { return 'App\\'; } });
    $container->instance('blade.compiler', $compiler);

    function obj(array $a) { return (object) $a; }
    function dt($s) { return new DateTimeImmutable($s); }

    /* ---------- dados fictícios ---------- */
    $joao = obj(['id' => 1, 'nome' => 'João Silva', 'cpf' => '111.111.111-11', 'telefone' => '(33) 99999-0001', 'email' => 'joao@email.com', 'endereco' => 'Rua das Flores, 100', 'exists' => true]);
    $maria = obj(['id' => 2, 'nome' => 'Maria Souza', 'cpf' => '222.222.222-22', 'telefone' => '(33) 99999-0002', 'email' => 'maria@email.com', 'endereco' => 'Av. Central, 250', 'exists' => true]);
    $carlos = obj(['id' => 3, 'nome' => 'Carlos Pereira', 'cpf' => '333.333.333-33', 'telefone' => '(33) 99999-0003', 'email' => null, 'endereco' => null, 'exists' => true]);
    $clientes = [$joao, $maria, $carlos];

    $iphone = obj(['id' => 1, 'cliente_id' => 1, 'cliente' => $joao, 'tipo' => 'celular', 'marca' => 'Apple', 'modelo' => 'iPhone 11', 'imei_serie' => '356938035643809', 'cor' => 'Preto', 'exists' => true]);
    $galaxy = obj(['id' => 2, 'cliente_id' => 2, 'cliente' => $maria, 'tipo' => 'celular', 'marca' => 'Samsung', 'modelo' => 'Galaxy A54', 'imei_serie' => '490154203237518', 'cor' => 'Verde', 'exists' => true]);
    $dell = obj(['id' => 3, 'cliente_id' => 3, 'cliente' => $carlos, 'tipo' => 'notebook', 'marca' => 'Dell', 'modelo' => 'Inspiron 15', 'imei_serie' => 'DL-8842-A1', 'cor' => 'Prata', 'exists' => true]);
    $aparelhos = [$iphone, $galaxy, $dell];

    $tela = obj(['id' => 1, 'nome' => 'Troca de tela', 'descricao' => 'Substituição do display e touch', 'preco' => 350.0, 'exists' => true]);
    $bateria = obj(['id' => 2, 'nome' => 'Troca de bateria', 'descricao' => 'Bateria nova com garantia', 'preco' => 120.0, 'exists' => true]);
    $formata = obj(['id' => 3, 'nome' => 'Formatação e backup', 'descricao' => null, 'preco' => 80.0, 'exists' => true]);
    $servicos = [$tela, $bateria, $formata];

    $pedro = obj(['id' => 1, 'nome' => 'Pedro Almeida', 'telefone' => '(33) 98888-0001', 'especialidade' => 'Hardware e telas', 'exists' => true]);
    $ana = obj(['id' => 2, 'nome' => 'Ana Ribeiro', 'telefone' => '(33) 98888-0002', 'especialidade' => 'Software e baterias', 'exists' => true]);
    $tecnicos = [$pedro, $ana];

    $item = fn ($s, $q) => (object) ((array) $s + ['pivot' => obj(['quantidade' => $q, 'preco_unitario' => $s->preco])]);
    $mkOrdem = function ($id, $cli, $apa, $tec, $status, $entrada, $conclusao, $obs, array $itens) use ($item) {
        $itens = array_map(fn ($p) => $item($p[0], $p[1]), $itens);
        $total = array_sum(array_map(fn ($i) => $i->pivot->quantidade * $i->pivot->preco_unitario, $itens));
        return obj([
            'id' => $id, 'cliente' => $cli, 'cliente_id' => $cli->id, 'aparelho' => $apa, 'aparelho_id' => $apa->id,
            'tecnico' => $tec, 'tecnico_id' => $tec->id, 'status' => $status,
            'status_texto' => \App\Models\OrdemServico::STATUS[$status], 'data_entrada' => dt($entrada),
            'data_conclusao' => $conclusao ? dt($conclusao) : null, 'observacoes' => $obs,
            'servicos' => collect($itens), 'valor_total' => (float) $total, 'exists' => true,
        ]);
    };
    $os1 = $mkOrdem(12, $joao, $iphone, $pedro, 'em_andamento', '2026-11-27', null, "Tela trincada e bateria descarregando rápido.\nCliente pediu urgência.", [[$tela, 1], [$bateria, 1]]);
    $os2 = $mkOrdem(11, $maria, $galaxy, $ana, 'aberta', '2026-11-27', null, 'Aparelho lento e travando.', [[$formata, 1]]);
    $os3 = $mkOrdem(10, $carlos, $dell, $pedro, 'concluida', '2026-11-20', '2026-11-21', null, [[$formata, 1], [$bateria, 2]]);
    $os4 = $mkOrdem(9, $joao, $iphone, $ana, 'cancelada', '2026-11-18', null, null, [[$tela, 1]]);
    $ordens = [$os1, $os2, $os3, $os4];

    $novo = fn (array $campos) => obj($campos + ['exists' => false]);
    $aparelhosJson = collect($aparelhos)->map(fn ($a) => ['id' => $a->id, 'cliente_id' => $a->cliente_id, 'rotulo' => "{$a->marca} {$a->modelo} (" . \App\Models\Aparelho::TIPOS[$a->tipo] . ')'])->values();

    $erros = function (array $mensagens) {
        $bag = new ViewErrorBag();
        $bag->put('default', new MessageBag($mensagens));
        return $bag;
    };

    /* ---------- telas: [arquivo => [view, rota atual, dados, flash, old, erros]] ---------- */
    $telas = [
        'home' => ['home', 'home', ['totais' => ['clientes' => 3, 'aparelhos' => 3, 'servicos' => 3, 'tecnicos' => 2], 'porStatus' => collect(['aberta' => 1, 'em_andamento' => 1, 'concluida' => 1, 'cancelada' => 1]), 'totalOrdens' => 4, 'ultimas' => collect($ordens), 'ultima' => $os1]],
        'home-vazio' => ['home', 'home', ['totais' => ['clientes' => 0, 'aparelhos' => 0, 'servicos' => 0, 'tecnicos' => 0], 'porStatus' => collect(), 'totalOrdens' => 0, 'ultimas' => collect(), 'ultima' => null]],
        'home-concluida' => ['home', 'home', ['totais' => ['clientes' => 3, 'aparelhos' => 3, 'servicos' => 3, 'tecnicos' => 2], 'porStatus' => collect(['concluida' => 1]), 'totalOrdens' => 1, 'ultimas' => collect([$os3]), 'ultima' => $os3]],
        'clientes-index' => ['clientes.index', 'clientes.index', ['clientes' => new FakePage($clientes, 8), 'busca' => null], ['sucesso' => 'Cliente cadastrado com sucesso!']],
        'clientes-vazio' => ['clientes.index', 'clientes.index', ['clientes' => new FakePage([]), 'busca' => null]],
        'clientes-busca' => ['clientes.index', 'clientes.index', ['clientes' => new FakePage([]), 'busca' => 'Zé']],
        'clientes-form' => ['clientes.form', 'clientes.create', ['cliente' => $novo(['nome' => null, 'cpf' => null, 'telefone' => null, 'email' => null, 'endereco' => null])], [], ['nome' => '', 'cpf' => '111.111.111-11', 'email' => 'joao@'], ['nome' => ['O campo nome é obrigatório.'], 'cpf' => ['O valor do campo cpf já está sendo utilizado.'], 'email' => ['O campo email deve ser um endereço de e-mail válido.']]],
        'aparelhos-index' => ['aparelhos.index', 'aparelhos.index', ['aparelhos' => new FakePage($aparelhos, 11), 'busca' => null]],
        'aparelhos-busca' => ['aparelhos.index', 'aparelhos.index', ['aparelhos' => new FakePage([]), 'busca' => 'xiaomi']],
        'servicos-vazio' => ['servicos.index', 'servicos.index', ['servicos' => new FakePage([]), 'busca' => null]],
        'aparelhos-form' => ['aparelhos.form', 'aparelhos.edit', ['aparelho' => $galaxy, 'clientes' => $clientes, 'tipos' => \App\Models\Aparelho::TIPOS]],
        'aparelhos-novo' => ['aparelhos.form', 'aparelhos.create', ['aparelho' => $novo(['cliente_id' => null, 'tipo' => null, 'marca' => null, 'modelo' => null, 'imei_serie' => null, 'cor' => null]), 'clientes' => $clientes, 'tipos' => \App\Models\Aparelho::TIPOS], [], ['cliente_id' => '', 'tipo' => 'notebook', 'marca' => 'Dell', 'imei_serie' => '490154203237518'], ['cliente_id' => ['O campo cliente é obrigatório.'], 'modelo' => ['O campo modelo é obrigatório.'], 'imei_serie' => ['Já existe um aparelho com este IMEI ou número de série.']]],
        'aparelhos-semclientes' => ['aparelhos.form', 'aparelhos.create', ['aparelho' => $novo(['cliente_id' => null, 'tipo' => null, 'marca' => null, 'modelo' => null, 'imei_serie' => null, 'cor' => null]), 'clientes' => [], 'tipos' => \App\Models\Aparelho::TIPOS]],
        'servicos-novo' => ['servicos.form', 'servicos.create', ['servico' => $novo(['nome' => null, 'preco' => null, 'descricao' => null])], [], ['nome' => 'Troca de conector', 'preco' => '-5'], ['preco' => ['O campo preço deve ser no mínimo 0.']]],
        'servicos-index' => ['servicos.index', 'servicos.index', ['servicos' => new FakePage($servicos), 'busca' => null], ['erro' => 'Não é possível excluir: o serviço está vinculado a uma ordem de serviço.']],
        'servicos-form' => ['servicos.form', 'servicos.edit', ['servico' => $tela]],
        'tecnicos-index' => ['tecnicos.index', 'tecnicos.index', ['tecnicos' => new FakePage($tecnicos), 'busca' => null]],
        'tecnicos-form' => ['tecnicos.form', 'tecnicos.create', ['tecnico' => $novo(['nome' => null, 'telefone' => null, 'especialidade' => null])]],
        'ordens-index' => ['ordens.index', 'ordens.index', ['ordens' => new FakePage($ordens, 23), 'status' => null]],
        'ordens-filtro' => ['ordens.index', 'ordens.index', ['ordens' => new FakePage([]), 'status' => 'concluida']],
        'ordens-vazio' => ['ordens.index', 'ordens.index', ['ordens' => new FakePage([]), 'status' => null]],
        'ordens-show-concluida' => ['ordens.show', 'ordens.show', ['ordem' => $os3]],
        'ordens-show-cancelada' => ['ordens.show', 'ordens.show', ['ordem' => $os4]],
        'ordens-novo' => ['ordens.form', 'ordens.create', ['ordem' => $novo(['cliente_id' => null, 'aparelho_id' => null, 'tecnico_id' => null, 'status' => 'aberta', 'data_entrada' => dt('2026-12-01'), 'data_conclusao' => null, 'observacoes' => null, 'servicos' => collect()]), 'clientes' => collect($clientes), 'tecnicos' => collect($tecnicos), 'servicos' => collect($servicos), 'aparelhos' => $aparelhosJson], [], ['cliente_id' => '1', 'itens' => [['servico_id' => '', 'quantidade' => 1]]], ['aparelho_id' => ['O campo aparelho é obrigatório.'], 'itens.0.servico_id' => ['Escolha um serviço.']]],
        'ordens-show' => ['ordens.show', 'ordens.show', ['ordem' => $os1]],
        'ordens-form' => ['ordens.form', 'ordens.edit', ['ordem' => $os1, 'clientes' => collect($clientes), 'tecnicos' => collect($tecnicos), 'servicos' => collect($servicos), 'aparelhos' => $aparelhosJson]],
    ];

    @mkdir($out, 0777, true);
    foreach ($telas as $arquivo => $t) {
        [$view, $rota, $dados] = $t;
        $GLOBALS['__flash'] = $t[3] ?? [];
        $GLOBALS['__old'] = $t[4] ?? [];
        FakeRequest::$atual = $rota;
        $factory->share('errors', isset($t[5]) ? $erros($t[5]) : new ViewErrorBag());
        try {
            file_put_contents("$out/$arquivo.html", $factory->make($view, $dados)->render());
            echo "ok    $arquivo\n";
        } catch (Throwable $e) {
            echo "ERRO  $arquivo: " . get_class($e) . ': ' . $e->getMessage() . "\n";
        }
    }
}
