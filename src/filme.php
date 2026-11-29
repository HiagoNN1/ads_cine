<?php 

declare(strict_types=1);

/**
 * Classe: Filme
 * Responsável: Ana Clara (RA 2026106090014)
 * Descrição: foi feito a classe filme do cinema DS Cine. Guarda os dados do filme
 * (título, gênero, duração, classificação, sinopse, idioma e formato) e a lista
 * de sessões em que ele é exibido. Valida título e duração antes de gravar.
 */


class Filme{
    private string $titulo;
    private string $genero;
    private int $duracao;
    private string $classificacao;
    private string $sinopse;
    private string $idioma;
    private string $formato;
    private array $sessoes = [];

    public function __construct(string $titulo, string $genero, int $duracao, string $classificacao, string $sinopse, 
    string $idioma, string $formato){
    
        $this->setTitulo($titulo);
        $this->setGenero($genero);
        $this->setDuracao($duracao);
        $this->setClassificacao($classificacao);
        $this->setSinopse($sinopse);
        $this->setIdioma($idioma);
        $this->setFormato($formato);
    }

    public function adicionarSessao(Sessao $sessao): void{
        $this->sessoes[] = $sessao;
    }  
    /**
     * @return Sessao[]
    */
    public function getSessoes(): array{
        return $this->sessoes;
    }

    public function getTitulo(): string{
        return $this->titulo;
    }
    public function getGenero(): string{
        return $this->genero;
    }
    public function getDuracao(): int{
        return $this->duracao;
    }
    public function getClassificacao(): string{
        return $this->classificacao;
    }
    public function getSinopse(): string{
        return $this->sinopse;
    }
    public function getIdioma(): string{
        return $this->idioma;
    }
    public function getFormato(): string{
        return $this->formato;
    }

    public function setTitulo(string $titulo): void{
        if (trim($titulo) === ""){
          throw new InvalidArgumentException("O título do filme não pode ser vazio.");
        }
        $this->titulo = $titulo;
    }
    public function setGenero(string $genero): void{
        $this->genero = $genero;
    }
        
    public function setDuracao(int $duracao): void{
        if ($duracao <= 0) {
        
            throw new InvalidArgumentException("A duração deve ser maior que zero.");
        }
        $this->duracao = $duracao;
    }
    
    public function setClassificacao(string $classificacao): void{
        $this->classificacao = $classificacao;
    }
    public function setSinopse(string $sinopse): void{
        $this->sinopse = $sinopse;
    }
    public function setIdioma(string $idioma): void{
        $this->idioma = $idioma;
    }
    public function setFormato(string $formato): void{
        $this->formato = $formato;
    }

}
